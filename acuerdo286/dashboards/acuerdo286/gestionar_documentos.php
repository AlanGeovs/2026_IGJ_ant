<?php
// Incluye la conexión a la BD y la cabecera
require_once '../../includes/config.php';
require_once '../../includes/_header.php'; 

// Verifica los roles permitidos
if (!isset($_SESSION["role"]) || ($_SESSION["role"] != "acuerdo286" && $_SESSION["role"] != "administrador")) {
    header("location: /acuerdo286/index"); 
    exit;
}

// 1. Obtener ID del alumno
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location: ver_registros");
    exit;
}
$alumno_id = $_GET['id'];
$general_msg = "";

// 2. Obtener datos del alumno (folio y ruta)
$sql_select = "SELECT nombres, primer_apellido, folio_identificacion, ruta_documentos FROM alumnos286 WHERE id = ?";
$stmt_select = mysqli_prepare($link, $sql_select);
mysqli_stmt_bind_param($stmt_select, "i", $alumno_id);
mysqli_stmt_execute($stmt_select);
$result_select = mysqli_stmt_get_result($stmt_select);

if (mysqli_num_rows($result_select) == 0) {
    // Si el alumno no existe, detener y mostrar error.
    die("<div class='container my-5'><div class='alert alert-danger'>Alumno no encontrado.</div></div>");
}

$alumno = mysqli_fetch_assoc($result_select);
$folio = $alumno['folio_identificacion'];
$nombres = $alumno['nombres'] . ' ' . $alumno['primer_apellido'];

// Rutas de directorio
$base_dir_physical = $_SERVER['DOCUMENT_ROOT'] . '/acuerdo286/documentos_sustentantes_286/';
$alumno_dir_physical = $base_dir_physical . $folio . '/';
$alumno_dir_web = '/acuerdo286/documentos_sustentantes_286/' . $folio . '/';


// --- 3. Lógica de ELIMINACIÓN de Archivo ---
if (isset($_GET['delete_file'])) {
    $file_to_delete = basename($_GET['delete_file']); // Usar basename para prevenir ataques de path traversal
    $full_path = $alumno_dir_physical . $file_to_delete;

    if (file_exists($full_path)) {
        if (unlink($full_path)) {
            $general_msg = "<div class='alert alert-success'>✅ Documento '{$file_to_delete}' eliminado con éxito.</div>";
        } else {
            $general_msg = "<div class='alert alert-danger'>❌ Error al eliminar el archivo. Verifique permisos.</div>";
        }
    } else {
        $general_msg = "<div class='alert alert-warning'>⚠️ El archivo a eliminar no fue encontrado.</div>";
    }
    // Redirigir para limpiar el parámetro GET
    header("refresh:2; url=gestionar_documentos.php?id=" . $alumno_id);
}


// --- 4. Lógica de SUBIDA de Nuevo Archivo ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['documentos'])) {
    
    // Crear la carpeta si no existe
    if (!is_dir($alumno_dir_physical)) {
        if (!mkdir($alumno_dir_physical, 0777, true)) {
            $general_msg = "<div class='alert alert-danger'>❌ Error: No se pudo crear el directorio de documentos. Verifique permisos.</div>";
        }
    }

    if (is_dir($alumno_dir_physical)) {
        $uploaded_count = 0;
        $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];
        $max_size = 5 * 1024 * 1024; // 5MB

        foreach ($_FILES['documentos']['name'] as $key => $name) {
            $file_tmp = $_FILES['documentos']['tmp_name'][$key];
            $file_type = $_FILES['documentos']['type'][$key];
            $file_size = $_FILES['documentos']['size'][$key];

            if ($file_tmp != "" && $file_size <= $max_size) {
                if (in_array($file_type, $allowed_types)) {
                    
                    // *** INICIO DE LA CORRECCIÓN: SANITIZACIÓN DEL NOMBRE ***
                    // 1. Reemplazar espacios por guiones bajos
                    $sanitized_name = str_replace(' ', '_', $name);
                    // 2. Opcional: Eliminar caracteres que no sean letras, números, guiones o puntos
                    // $sanitized_name = preg_replace('/[^a-zA-Z0-9\-\_\.]/', '', $sanitized_name);
                    
                    $target_file = $alumno_dir_physical . basename($sanitized_name);
                    // *** FIN DE LA CORRECCIÓN ***
                    
                    // Sobreescribe si ya existe, puedes cambiar esta lógica si lo prefieres
                    if (move_uploaded_file($file_tmp, $target_file)) {
                        $uploaded_count++;
                    } else {
                        $general_msg = "<div class='alert alert-danger'>❌ Error al mover el archivo: " . htmlspecialchars($sanitized_name) . "</div>";
                    }
                } else {
                    $general_msg = "<div class='alert alert-warning'>⚠️ Archivo " . htmlspecialchars($name) . ": Tipo no permitido.</div>";
                }
            } else if ($file_size > $max_size) {
                $general_msg = "<div class='alert alert-warning'>⚠️ Archivo " . htmlspecialchars($name) . ": Excede el límite de 5MB.</div>";
            }
        }
        
        if ($uploaded_count > 0 && empty($general_msg)) {
             $general_msg = "<div class='alert alert-success'>✅ Se subieron {$uploaded_count} documentos nuevos con éxito.</div>";
        }
    }
}

// 5. Listar archivos actuales
$files = [];
if (is_dir($alumno_dir_physical)) {
    $all_files = glob($alumno_dir_physical . '*');
    if ($all_files !== false) {
        $files = $all_files;
    }
}
?>

<div class="container my-5">
    <h2 class="mb-4 text-academia-dark">📂 Gestión de documentos</h2>
    
    <div class="alert alert-info">
        Gestionando documentos para **<?php echo htmlspecialchars($nombres); ?>** (Folio: **<?php echo htmlspecialchars($folio); ?>**)
    </div>

    <?php echo $general_msg; ?>

    <div class="row">
        
        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    Subir nuevo documento
                </div>
                <div class="card-body">
                    <form action="gestionar_documentos.php?id=<?php echo $alumno_id; ?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="documentos">Seleccionar archivos</label>
                            <input type="file" name="documentos[]" class="form-control-file" id="documentos" multiple accept=".pdf" required>
                            <small class="form-text text-muted">Max. 5MB por archivo. Tipo: PDF</small>
                        </div>
                        <button type="submit" class="btn btn-success btn-block mt-3">Subir archivos</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    Documentos Existentes (<?php echo count($files); ?>)
                </div>
                <div class="card-body">
                    <?php if (count($files) > 0): ?>
                    <ul class="list-group">
                        <?php foreach ($files as $file_path): 
                            $file_name = basename($file_path);
                            $web_link = $alumno_dir_web . urlencode($file_name);
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <i class="fas fa-file-pdf"></i>
                                <?php echo htmlspecialchars($file_name); ?>
                            </span>
                            <div>
                                <a href="<?php echo $web_link; ?>" target="_blank" class="btn btn-sm btn-info text-white me-2">Ver</a>
                                
                                <a href="gestionar_documentos.php?id=<?php echo $alumno_id; ?>&delete_file=<?php echo urlencode($file_name); ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('¿Seguro que desea eliminar el archivo <?php echo htmlspecialchars($file_name); ?>? Esta acción es irreversible.');">
                                    Eliminar
                                </a>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <div class="alert alert-warning mb-0">No hay documentos cargados para este alumno.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4">
        <a href="modificar_alumno.php?id=<?php echo $alumno_id; ?>" class="btn btn-secondary">← Volver a Modificar Alumno</a>
    </div>

</div>

<?php 
mysqli_close($link);
require_once '../../includes/_footer.php'; 
?>

<script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>