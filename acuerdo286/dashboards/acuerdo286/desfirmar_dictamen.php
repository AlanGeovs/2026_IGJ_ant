<?php
// 1. INICIO DE SESIÓN Y SEGURIDAD
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Incluye configuración de la base de datos
require_once '../../includes/config.php';

// Variable para la conexión (asumimos que $link está definido en config.php)
global $link;

// Asegura que SOLO el rol 'administrador' pueda acceder a este script
$allowed_roles = ['administrador'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    // Redirigir si el rol no está autorizado
    header("Location: /acuerdo286/dashboards/");
    exit;
}

// 2. LÓGICA DE DESFIRMADO

if (isset($_GET['folio']) && $_GET['folio'] !== '') {
    // Sanitizar el Folio de Identificación
    $folio = mysqli_real_escape_string($link, trim($_GET['folio']));
    
    // El nuevo estado debe ser GENERADO para permitir firmar de nuevo o re-generar.
    $nuevo_estado = 'PENDIENTE'; 
    $message = '';
    $status = 'error';

    // 3. Consulta de Actualización
    // Solo actualiza si el estado actual es 'FIRMADO'
    $sql_update = "
        UPDATE resultados_evaluacion 
        SET estado_dictamen = '{$nuevo_estado}' 
        WHERE folio_identificacion = '{$folio}' AND estado_dictamen = 'FIRMADO'
    ";

    if (mysqli_query($link, $sql_update)) {
        if (mysqli_affected_rows($link) > 0) {
            $status = 'success';
            $message = "¡El dictamen con Folio <strong>{$folio}</strong> ha sido desfirmado exitosamente! El estado ahora es 'PENDIENTE'.";
        } else {
            // Esto sucede si el dictamen no estaba en estado 'FIRMADO'
            $message = "Error: El dictamen con Folio {$folio} no estaba en estado 'FIRMADO' o no existe. No se realizó ninguna acción.";
        }
    } else {
        $message = "ERROR de base de datos al intentar desfirmar el dictamen: " . mysqli_error($link);
        error_log("Error al desfirmar dictamen: " . $message);
    }
    
    // Cierra la conexión
    if (isset($link) && is_object($link)) {
        mysqli_close($link);
    }

    // 4. Redirigir de vuelta a dictamen.php con el mensaje de estado
    // Usamos urlencode para que el mensaje se transmita correctamente.
    header("Location: dictamen?status={$status}&message=" . urlencode($message));
    exit;

} else {
    // Si no se proporciona un folio, redirigir con un error
    header("Location: dictamen?status=error&message=" . urlencode("Error: Folio de identificación no proporcionado para desfirmar."));
    exit;
}
?>