<?php
require_once '../../includes/config.php';
require_once '../../includes/paypal_config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// ====================================================================
// FUNCIONES DE UTILIDAD
// ====================================================================

/**
 * Registra el error de MySQL y detiene la ejecución del script.
 * @param mysqli_link $link La conexión MySQL.
 * @param string $contexto Mensaje para el log.
 * @param string $user_message Mensaje para el usuario.
 */
function log_db_error_and_exit($link, $contexto, $user_message) {
    $db_error = 'Código MySQL: ' . mysqli_errno($link) . ' - ' . mysqli_error($link);
    $final_message = "{$user_message} Contacte a soporte con este código: " . $db_error;
    
    error_log("FALLA EN LA BD ({$contexto}): " . $db_error); // Log en el servidor
    
    // Cierra la conexión antes de salir
    mysqli_close($link);
    
    echo json_encode(['success' => false, 'message' => $final_message]);
    exit;
}


// ====================================================================
// FUNCIONES PAYPAL (Omitidas por ser estables, pero incluidas para completitud)
// ====================================================================

/**
 * Obtiene el token de acceso de PayPal.
 */
function get_paypal_access_token() {
    $url = PAYPAL_API_BASE_URL . '/v1/oauth2/token';
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, PAYPAL_CLIENT_ID . ":" . PAYPAL_SECRET);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code != 200) {
        return false;
    }

    $data = json_decode($response, true);
    return $data['access_token'] ?? false;
}

/**
 * Captura una orden de PayPal.
 */
function capture_paypal_order($orderID, $token) {
    $url = PAYPAL_API_BASE_URL . "/v2/checkout/orders/$orderID/capture";
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $token",
        "Content-Type: application/json"
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code != 201) {
        $error_details = json_decode($response, true);
        
        return [
            'status' => 'ERROR', 
            'http_code' => $http_code, 
            'paypal_error' => $error_details 
        ];
    }

    return json_decode($response, true);
}


// ====================================================================
// INICIO DE LA LÓGICA DE PROCESAMIENTO
// ====================================================================

$folio_alumno = $_SESSION["username"] ?? null;
$error_response = ['success' => false, 'message' => ''];

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "alumno" || !$folio_alumno) {
    http_response_code(403);
    $error_response['message'] = 'Acceso denegado o sesión expirada.';
    echo json_encode($error_response);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$orderID = $data['orderID'] ?? null;
$concepto_key = $data['concepto'] ?? null;
$monto_pagado_esperado = $data['monto'] ?? null;

if (!$orderID || !$concepto_key || !$monto_pagado_esperado) {
    http_response_code(400);
    $error_response['message'] = 'Datos de pago incompletos o inválidos.';
    echo json_encode($error_response);
    exit;
}

// -------------------- PASO 1: OBTENER TOKEN Y CAPTURAR PAGO --------------------

$access_token = get_paypal_access_token();

if (!$access_token) {
    $error_response['message'] = 'Error de conexión con PayPal (no se pudo obtener el token).';
    echo json_encode($error_response);
    exit;
}

$paypal_details = capture_paypal_order($orderID, $access_token);

if (isset($paypal_details['status']) && $paypal_details['status'] === 'ERROR') {
    $http_code = $paypal_details['http_code'];
    $paypal_error_msg = $paypal_details['paypal_error']['message'] ?? 'Error desconocido de la API de PayPal.';
    
    // Si la orden ya está capturada o es un error 422, indicamos la sugerencia.
    $error_hint = (strpos($paypal_error_msg, 'ORDER_ALREADY_CAPTURED') !== false || $http_code == 422) 
                  ? ' Posiblemente el OrderID ya fue capturado.' : '';

    $error_response['message'] = "Error al capturar el pago en PayPal. Código HTTP: {$http_code}. Detalle: {$paypal_error_msg}{$error_hint}";
    error_log("FALLA EN CAPTURA DE PAYPAL - OrderID: {$orderID}, HTTP: {$http_code}, Detalle: " . json_encode($paypal_details['paypal_error'])); 

    echo json_encode($error_response);
    exit;
}

$capture_status = $paypal_details['status'] ?? '';
$capture_unit = $paypal_details['purchase_units'][0]['payments']['captures'][0] ?? null;

if ($capture_status !== 'COMPLETED' || !$capture_unit) {
    $error_response['message'] = 'El pago no se completó. Estado: ' . $capture_status;
    echo json_encode($error_response);
    exit;
}

$monto_capturado = $capture_unit['amount']['value'] ?? 0.00;

if (floatval($monto_capturado) != floatval($monto_pagado_esperado)) {
    $error_response['message'] = 'Error de validación de monto: capturado (' . $monto_capturado . ') no coincide con esperado.';
    echo json_encode($error_response);
    exit;
}

// -------------------- PASO 2: OBTENER ID INTERNO DEL ALUMNO --------------------

$alumno_id = null;
$sql_get_alumno_id = "SELECT id FROM alumnos286 WHERE folio_identificacion = ?";

if ($stmt_id = mysqli_prepare($link, $sql_get_alumno_id)) {
    mysqli_stmt_bind_param($stmt_id, "s", $folio_alumno);
    mysqli_stmt_execute($stmt_id);
    $result_id = mysqli_stmt_get_result($stmt_id);

    if ($result_id && mysqli_num_rows($result_id) == 1) {
        $row = mysqli_fetch_assoc($result_id);
        // Nos aseguramos de que sea un entero para la FK
        $alumno_id = (int)$row['id']; 
    }
    mysqli_stmt_close($stmt_id);
}

if (!$alumno_id || !is_int($alumno_id) || $alumno_id <= 0) {
    // Si el alumno_id es nulo, 0, o no un entero positivo, es un error
    $error_response['message'] = "Error interno: No se pudo verificar el ID del alumno {$folio_alumno} en la BD o el ID es inválido. Valor obtenido: " . var_export($alumno_id, true);
    error_log("FALLO DE LOOKUP DE ALUMNO - Folio: {$folio_alumno}, ID obtenido: " . var_export($alumno_id, true)); 
    echo json_encode($error_response);
    exit;
}

// *** LÍNEA CLAVE PARA DIAGNÓSTICO ***
error_log("DIAGNÓSTICO ID: El ID de alumno a insertar es: " . $alumno_id . " para el folio: " . $folio_alumno);
// **********************************

// -------------------- PASO 3: REGISTRAR PAGO Y ACTUALIZAR ESTADO --------------------

$sql_pagos = "INSERT INTO pagos (alumno_id, concepto, monto, estado, paypal_order_id, fecha_pago) 
             VALUES (?, ?, ?, 'COMPLETADO', ?, NOW())";

if ($stmt_pagos = mysqli_prepare($link, $sql_pagos)) {
    $concepto_full = ($concepto_key == 'teorica') ? 'Evaluación Teórica' : 'Evaluación Práctica';
    $param_monto = (string)$monto_pagado_esperado;

    // El primer parámetro es 'i' (integer) para alumno_id
    mysqli_stmt_bind_param($stmt_pagos, "isss", 
                           $alumno_id, 
                           $concepto_full, 
                           $param_monto, 
                           $orderID);

    if (!mysqli_stmt_execute($stmt_pagos)) {
        log_db_error_and_exit($link, "INSERCIÓN EN PAGOS", "Error al registrar el pago en la tabla 'pagos'.");
    }
    mysqli_stmt_close($stmt_pagos);

    // Actualizar estado en alumnos286
    $campo_actualizar = ($concepto_key == 'teorica') ? 'pago_teorica' : 'pago_practica';
    $sql_alumno = "UPDATE alumnos286 SET {$campo_actualizar} = 1 WHERE id = ?";

    if ($stmt_alumno = mysqli_prepare($link, $sql_alumno)) {
        mysqli_stmt_bind_param($stmt_alumno, "i", $alumno_id);

        if (mysqli_stmt_execute($stmt_alumno)) {
            // Éxito total
            echo json_encode(['success' => true, 'message' => 'Pago verificado y registrado con éxito.']);
        } else {
            // El pago se registró, pero falló la actualización del estado (DB Error)
            log_db_error_and_exit($link, "ACTUALIZACIÓN EN ALUMNO", "Pago registrado, pero Error al actualizar el estado del alumno.");
        }
        mysqli_stmt_close($stmt_alumno);
    } else {
        $error_response['message'] = 'Error al preparar consulta de actualización de estado.';
        error_log("FALLO DE PREPARACIÓN DE UPDATE: " . $error_response['message']);
        echo json_encode($error_response);
    }

} else {
    $error_response['message'] = 'Error al preparar la consulta de inserción de pagos.';
    error_log("FALLO DE PREPARACIÓN DE INSERT: " . $error_response['message']);
    echo json_encode($error_response);
}

// Cerramos la conexión solo si el script no ha salido antes
if ($link) {
    mysqli_close($link);
}
?>
