<?php
// NOTA: Este script no debe incluir _header.php ni _footer.php
require_once '../../includes/config.php'; 

// Función para determinar el estado de pago y la clase de Bootstrap
function get_pago_status($value) {
    // Añadimos text-white para asegurar que el texto sea visible y no blanco/gris claro por defecto
    if ($value == 1) {
        // PAGADO (Fondo Verde, Texto Blanco)
        return '<span class="badge badge-success bg-success">PAGADO</span>'; 
    }
    // PENDIENTE (Fondo Naranja, Texto Blanco)
    return '<span class="badge badge-warning bg-warning">PENDIENTE</span>'; 
}

// Permitir el acceso solo a usuarios logueados y con el rol adecuado (seguridad para AJAX)
session_start();
if (!isset($_SESSION["role"]) || ($_SESSION["role"] != "acuerdo286" && $_SESSION["role"] != "administrador")) {
    http_response_code(403); // Prohibido
    echo "Acceso denegado.";
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $alumno_id = $_GET['id'];
    
    // Consulta para obtener TODOS los detalles del alumno
    $sql = "SELECT * FROM alumnos286 WHERE id = ?";
    
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $alumno_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($alumno = mysqli_fetch_assoc($result)) {
            
            // Aplicar la función de estado de pago a los campos
            $pago_teorica_status = get_pago_status($alumno['pago_teorica']);
            $pago_practica_status = get_pago_status($alumno['pago_practica']);
            
            // Generar el HTML con los detalles
            echo '<dl class="row">';
            
            // Datos Personales
            echo '<dt class="col-sm-4">Folio de Identificación:</dt><dd class="col-sm-8">' . htmlspecialchars($alumno['folio_identificacion']) . '</dd>';
            echo '<dt class="col-sm-4">Nombre Completo:</dt><dd class="col-sm-8">' . htmlspecialchars($alumno['nombres'] . ' ' . $alumno['primer_apellido'] . ' ' . $alumno['segundo_apellido']) . '</dd>';
            echo '<dt class="col-sm-4">CURP:</dt><dd class="col-sm-8">' . htmlspecialchars($alumno['curp']) . '</dd>';
            
            // Datos de Pago (NUEVOS)
            echo '<dt class="col-sm-4 mt-3">Pago Teórica:</dt><dd class="col-sm-8 mt-3">' . $pago_teorica_status . '</dd>';
            echo '<dt class="col-sm-4">Pago Práctica:</dt><dd class="col-sm-8">' . $pago_practica_status . '</dd>';
            
            // Datos Académicos
            echo '<dt class="col-sm-4 mt-3">Nivel:</dt><dd class="col-sm-8 mt-3">' . htmlspecialchars($alumno['nivel']) . '</dd>';
            echo '<dt class="col-sm-4">Perfil (Carrera):</dt><dd class="col-sm-8">' . htmlspecialchars($alumno['perfil']) . '</dd>';
            
            // Datos de Contacto
            echo '<dt class="col-sm-4 mt-3">Teléfono Principal:</dt><dd class="col-sm-8 mt-3">' . htmlspecialchars($alumno['telefono_principal']) . '</dd>';
            echo '<dt class="col-sm-4">Teléfono Secundario:</dt><dd class="col-sm-8">' . htmlspecialchars($alumno['telefono_secundario']) . '</dd>';
            echo '<dt class="col-sm-4">Email:</dt><dd class="col-sm-8">' . htmlspecialchars($alumno['email']) . '</dd>';
            
            // Documentos
            $ruta_fisica = $_SERVER['DOCUMENT_ROOT'] . $alumno['ruta_documentos'];
            $files = glob($ruta_fisica . '*'); // Obtener todos los archivos en la carpeta

            echo '<dt class="col-sm-4 mt-3">Documentos:</dt><dd class="col-sm-8 mt-3">';
            if (!empty($alumno['ruta_documentos']) && is_dir($ruta_fisica) && count($files) > 0) {
                echo '<ul>';
                foreach ($files as $file) {
                    $file_name = basename($file);
                    
                    // *** CORRECCIÓN CRÍTICA: Cambiar $link por $file_link o $doc_url ***
                    $file_link = htmlspecialchars($alumno['ruta_documentos'] . $file_name); 
                    
                    echo '<li><a href="' . $file_link . '" target="_blank">' . $file_name . '</a></li>';
                }
                echo '</ul>';
            } else {
                echo '<span class="text-warning">Sin documentos cargados o carpeta vacía.</span>';
            }
            echo '</dd>';
            
            echo '</dl>';
        } else {
            echo '<div class="alert alert-danger">Registro de sustentante no encontrado.</div>';
        }
        mysqli_stmt_close($stmt);
    } else {
        echo '<div class="alert alert-danger">Error de consulta a la base de datos.</div>';
    }
    mysqli_close($link);
} else {
    echo '<div class="alert alert-warning">Folio de sustentante no especificado o inválido.</div>';
}
?>
