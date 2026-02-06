<?php
// CRÍTICO: Eliminamos el require de autoload de Composer ya que no funcionó la instalación.
// Ahora usaremos cURL para la comunicación directa con la API de Mercado Pago.

require_once '../../includes/config.php';
require_once '../../includes/mp_config.php'; // Incluir credenciales de Mercado Pago
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// --- Función para crear la preferencia usando cURL (sin SDK) ---
function createPreferenceWithCurl($payload, $accessToken) {
    // URL de la API de Mercado Pago para crear preferencias
    $url = "https://api.mercadopago.com/checkout/preferences";
    
    // Convertir el array de datos PHP a formato JSON
    $json_payload = json_encode($payload);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_payload);
    
    // *** AJUSTES CRÍTICOS PARA AMBIENTES LOCALES (XAMPP/LOCALHOST) ***
    // 1. Deshabilitar la verificación de certificados SSL (común que falle en localhost)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    // 2. Deshabilitar la verificación de Host SSL
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); 
    // 3. Establecer un timeout de 5 segundos. CRÍTICO si la red está bloqueada.
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // Timeout para establecer la conexión
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);        // Timeout para la ejecución total
    // *****************************************************************
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Content-Type: application/json",
        "Authorization: Bearer " . $accessToken // Autenticación con el Access Token
    ));
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    // Manejo básico de errores de cURL (si la conexión falló a nivel de red/servidor)
    if (curl_errno($ch)) {
        // Devuelve el error cURL exacto
        throw new \Exception("Error cURL de Conexión: " . curl_error($ch));
    }
    
    curl_close($ch);
    
    // Decodificar y verificar la respuesta
    $data = json_decode($response, true);
    
    if ($http_code != 201) {
        // La API de MP devolvió un error (ej. 400, 401, 500)
        $error_message = $data['message'] ?? 'Error desconocido al crear preferencia.';
        // Agregamos el status code para mayor detalle
        throw new \Exception("Fallo en la API de Mercado Pago (HTTP $http_code): " . $error_message); 
    }
    
    return $data;
}
// ---------------------------------------------------------------


$folio_alumno = $_SESSION["username"] ?? null;
$error_response = ['success' => false, 'message' => ''];

// --------------------------------------------------------------------------------
// CONFIGURACIÓN INICIAL DE MERCADO PAGO: El Access Token se usa en la función cURL
// --------------------------------------------------------------------------------
if (!defined('MP_ACCESS_TOKEN') || empty(MP_ACCESS_TOKEN)) {
    http_response_code(500); 
    echo json_encode(['success' => false, 'message' => 'Error de configuración: MP_ACCESS_TOKEN no definido.']);
    exit;
}


// ====================================================================
// 1. VERIFICACIÓN DE SESIÓN Y DATOS BÁSICOS
// ====================================================================
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "alumno" || !$folio_alumno) {
    http_response_code(403);
    $error_response['message'] = 'Acceso denegado o sesión expirada.';
    echo json_encode($error_response);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$concepto_key = $data['concepto'] ?? null;
$monto = $data['monto'] ?? null;

if (!$concepto_key || !$monto) {
    http_response_code(400);
    $error_response['message'] = 'Datos de pago incompletos o inválidos.';
    echo json_encode($error_response);
    exit;
}

$concepto_full = ($concepto_key == 'teorica') ? 'Evaluación Teórica' : 'Evaluación Práctica';
// Generar un ID único local para referenciar la orden en tu BD
$order_id_local = uniqid('MP-'); 

// ====================================================================
// 2. OBTENER ID INTERNO DEL ALUMNO
// ====================================================================
$alumno_id = null;
$sql_get_alumno_id = "SELECT id FROM alumnos286 WHERE folio_identificacion = ?";

if ($stmt_id = mysqli_prepare($link, $sql_get_alumno_id)) {
    mysqli_stmt_bind_param($stmt_id, "s", $folio_alumno);
    mysqli_stmt_execute($stmt_id);
    $result_id = mysqli_stmt_get_result($stmt_id);
    
    if (mysqli_num_rows($result_id) == 1) {
        $row = mysqli_fetch_assoc($result_id);
        $alumno_id = $row['id']; 
    }
    mysqli_stmt_close($stmt_id);
}

if (!$alumno_id) {
    $error_response['message'] = 'Error interno: No se pudo verificar el ID del alumno en la BD.';
    echo json_encode($error_response);
    exit;
}

// ====================================================================
// 3. REGISTRAR INTENCIÓN DE PAGO (ESTADO PENDIENTE)
// ====================================================================
$sql_pendiente = "INSERT INTO pagos (alumno_id, concepto, monto, estado, external_reference, fecha_pago) 
                   VALUES (?, ?, ?, 'PENDIENTE', ?, NOW())";

if ($stmt_pend = mysqli_prepare($link, $sql_pendiente)) {
    $param_monto = (float)$monto;
    mysqli_stmt_bind_param($stmt_pend, "isds", 
                           $alumno_id, 
                           $concepto_full, 
                           $param_monto, 
                           $order_id_local);
                           
    if (!mysqli_stmt_execute($stmt_pend)) {
        $error_response['message'] = 'Error al registrar la intención de pago PENDIENTE en la BD.';
        echo json_encode($error_response);
        mysqli_stmt_close($stmt_pend);
        exit;
    }
    mysqli_stmt_close($stmt_pend);
} else {
    $error_response['message'] = 'Error al preparar la consulta de registro PENDIENTE.';
    echo json_encode($error_response);
    exit;
}

// ====================================================================
// 4. CREAR PREFERENCIA DE PAGO CON MERCADO PAGO (usando cURL)
// ====================================================================

// Construir el payload (cuerpo) de la solicitud JSON
$payload = [
    'items' => [
        [
            'title' => $concepto_full . ' - Alumno: ' . $folio_alumno,
            'quantity' => 1,
            'unit_price' => (float)$monto,
            'currency_id' => 'MXN' // Asumiendo pesos mexicanos, ajusta si es necesario
        ]
    ],
    'back_urls' => [
        "success" => MP_BASE_URL . "?status=success&external_reference=" . $order_id_local . "&concepto=" . $concepto_key,
        "failure" => MP_BASE_URL . "?status=failure&external_reference=" . $order_id_local,
        "pending" => MP_BASE_URL . "?status=pending&external_reference=" . $order_id_local
    ],
    'auto_return' => "approved",
    'external_reference' => $order_id_local
];

try {
    // Llamar a la función cURL para crear la preferencia
    $mp_response = createPreferenceWithCurl($payload, MP_ACCESS_TOKEN);
    
    // Devolver la ID de preferencia para que el frontend inicie el checkout
    echo json_encode([
        'success' => true, 
        'preferenceId' => $mp_response['id'] // Obtenemos el ID de la respuesta
    ]);

} catch (\Exception $e) {
    // Si la preferencia falla, se debe eliminar el registro PENDIENTE de la BD
    $sql_delete = "DELETE FROM pagos WHERE external_reference = ?";
    if ($stmt_del = mysqli_prepare($link, $sql_delete)) {
        mysqli_stmt_bind_param($stmt_del, "s", $order_id_local);
        mysqli_stmt_execute($stmt_del);
        mysqli_stmt_close($stmt_del);
    }
    
    // Devolvemos el mensaje de error ESPECÍFICO de la excepción para depuración.
    $error_response['message'] = 'ERROR CRÍTICO: ' . $e->getMessage();
    http_response_code(500);
    echo json_encode($error_response);
}

mysqli_close($link);
?>
