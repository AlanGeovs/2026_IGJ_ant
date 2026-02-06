<?php
// CRÍTICO: Iniciar la sesión al principio. 
// A veces _header.php lo hace, pero es más seguro hacerlo aquí si _header.php no lo garantiza.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../../includes/config.php';
require_once '../../includes/_header.php'; 

// ====================================================================
// 1. VERIFICACIÓN DE ACCESO
// ====================================================================

// Si el usuario no ha iniciado sesión o no tiene el rol 'alumno', redirigir.
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "alumno") {
    // Redirigir a la página de inicio/login
    header("location: /acuerdo286/index.php"); 
    exit;
}

// ====================================================================
// 2. OBTENER DATOS DEL ALUMNO
// ====================================================================

// El nombre de usuario es su folio de identificación
$folio_alumno = $_SESSION["username"] ?? null;
$alumno_data = null;
$error_message = "";

// Verificar que tenemos un folio para buscar
if (!$folio_alumno) {
    $error_message = "Error de sesión: No se encontró el folio de identificación del alumno.";
} else {
    // Consulta para obtener los datos completos del alumno
    // Usamos la tabla 'alumnos286' basada en tu código anterior
    $sql = "SELECT * FROM alumnos286 WHERE folio_identificacion = ?";
    
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $folio_alumno);
        
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) == 1) {
                $alumno_data = mysqli_fetch_assoc($result);
            } else {
                $error_message = "Error en la base de datos: No se encontró un registro con el folio " . htmlspecialchars($folio_alumno) . ".";
            }
        } else {
            $error_message = "Error al ejecutar la consulta: " . mysqli_error($link);
        }
        mysqli_stmt_close($stmt);
    } else {
        $error_message = "Error al preparar la consulta: " . mysqli_error($link);
    }
}

// Si la pantalla sigue en blanco, el error es en config.php o _header.php
// o en la ruta de los require_once.
?>

<div class="container my-5">
    <h2 class="mb-4 text-academia-dark">👤 Bienvenid@, Alumn@!</h2>
    
    <div class="alert alert-info">
        Este es tu panel personal. Solo puedes ver tu propia información y documentos.
    </div>

    <?php if ($error_message): ?>
    <div class="alert alert-danger">
        <strong>¡Error!</strong> <?php echo $error_message; ?>
    </div>

    <?php elseif ($alumno_data): ?>
    <div class="card shadow-lg">
        <div class="card-header bg-academia text-white">
            <h5 class="mb-0">Datos Personales y Académicos</h5>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Nombre Completo:</dt>
                <dd class="col-sm-9"><?php echo htmlspecialchars($alumno_data['nombres'] . ' ' . $alumno_data['primer_apellido'] . ' ' . $alumno_data['segundo_apellido']); ?></dd>

                <dt class="col-sm-3">Folio de Identificación:</dt>
                <dd class="col-sm-9"><?php echo htmlspecialchars($alumno_data['folio_identificacion']); ?></dd>
                
                <dt class="col-sm-3">CURP:</dt>
                <dd class="col-sm-9"><?php echo htmlspecialchars($alumno_data['curp']); ?></dd>

                <dt class="col-sm-3">Nivel/Perfil:</dt>
                <dd class="col-sm-9"><?php echo htmlspecialchars($alumno_data['nivel'] . ' en ' . $alumno_data['perfil']); ?></dd>
                
                <dt class="col-sm-3">Email:</dt>
                <dd class="col-sm-9"><?php echo htmlspecialchars($alumno_data['email']); ?></dd>
                
                <dt class="col-sm-3">Teléfono:</dt>
                <dd class="col-sm-9"><?php echo htmlspecialchars($alumno_data['telefono_principal']); ?></dd>
            </dl>
        </div>
    </div>
    
    <?php else: ?>
    <div class="alert alert-danger">No se pudieron cargar tus datos. Contacta al administrador. (El folio de tu usuario es <?php echo htmlspecialchars($folio_alumno ?? 'DESCONOCIDO'); ?>)</div>
    <?php endif; ?>
</div>

<?php 
mysqli_close($link);
require_once '../../includes/_footer.php'; 
?>