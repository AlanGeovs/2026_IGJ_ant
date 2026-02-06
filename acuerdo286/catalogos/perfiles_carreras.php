<?php
// Incluye la conexión a la BD y la cabecera
require_once '../includes/config.php';
require_once '../includes/_header.php'; 

// ***************************************************************
// *** 1. VERIFICACIÓN DE ROLES Y PERMISOS ***
// ***************************************************************
$role = $_SESSION["role"] ?? null;
$es_administrador = ($role === "administrador");
$es_acuerdo286 = ($role === "acuerdo286");

// Si no es administrador ni acuerdo286, redirigir
if (!$es_administrador && !$es_acuerdo286) {
    header("location: /acuerdo286/index.php"); 
    exit;
}

$general_msg = "";
$nombre_err = ""; 
$perfil_id = null; 
$nombre_perfil = "";
$perfil_activo = 1; // Por defecto, es activo (1)

// ***************************************************************
// *** 2. LÓGICA DE PROCESAMIENTO (CREATE/UPDATE/DELETE) ***
// ***************************************************************

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $action = $_POST['action'] ?? '';
    
    // --- LÓGICA DE ELIMINACIÓN (SOLO ADMINISTRADOR) ---
    if ($action === 'delete' && $es_administrador) {
        $id_a_eliminar = $_POST['id_perfil'] ?? 0;
        
        // Se recomienda DESACTIVAR en lugar de eliminar, pero se usa DELETE para seguir el formato.
        $sql_delete = "DELETE FROM cat_perfiles WHERE id = ?"; 
        if ($stmt = mysqli_prepare($link, $sql_delete)) {
            mysqli_stmt_bind_param($stmt, "i", $id_a_eliminar);
            if (mysqli_stmt_execute($stmt)) {
                $general_msg = "<div class='alert alert-success'>✅ Perfil (Carrera) eliminado con éxito.</div>";
            } else {
                $general_msg = "<div class='alert alert-danger'>❌ Error al intentar eliminar el perfil.</div>";
            }
            mysqli_stmt_close($stmt);
        }
        
    // --- LÓGICA DE AGREGAR/EDITAR (ADMINISTRADOR y ACUERDO286) ---
    } elseif ($action === 'create' || $action === 'update') {
        
        $nombre_perfil = strtoupper(trim($_POST['nombre_perfil'] ?? '')); // Convertir a mayúsculas
        $perfil_id = (int)($_POST['perfil_id'] ?? 0);
        // 🔄 ¡MODIFICADO! Capturar el valor del <select>. El valor será 1 o 0.
        $perfil_activo = (int)($_POST['activo'] ?? 0); 

        $has_error = false;

        // Validación simple
        if (empty($nombre_perfil)) {
            $nombre_err = "El nombre del Perfil/Carrera es obligatorio.";
            $has_error = true;
        }

        if (!$has_error) {
            if ($action === 'create') {
                $sql = "INSERT INTO cat_perfiles (nombre_perfil, activo) VALUES (?, ?)";
                $msg_success = "✅ Perfil agregado con éxito.";
                $msg_error = "❌ Error al agregar el perfil.";
            } else { // update
                $sql = "UPDATE cat_perfiles SET nombre_perfil = ?, activo = ? WHERE id = ?";
                $msg_success = "✅ Perfil actualizado con éxito.";
                $msg_error = "❌ Error al actualizar el perfil.";
            }
            
            if ($stmt = mysqli_prepare($link, $sql)) {
                if ($action === 'create') {
                    // Parámetros: s (nombre_perfil), i (activo)
                    mysqli_stmt_bind_param($stmt, "si", $nombre_perfil, $perfil_activo);
                } else {
                    // Parámetros: s (nombre_perfil), i (activo), i (perfil_id)
                    mysqli_stmt_bind_param($stmt, "sii", $nombre_perfil, $perfil_activo, $perfil_id);
                }
                
                if (mysqli_stmt_execute($stmt)) {
                    $general_msg = "<div class='alert alert-success'>$msg_success</div>";
                    if ($action === 'create') {
                        // Limpiar campos después de una creación exitosa
                        $nombre_perfil = "";
                        $perfil_activo = 1; 
                    }
                } else {
                    $general_msg = "<div class='alert alert-danger'>$msg_error (" . mysqli_error($link) . ")</div>";
                }
                mysqli_stmt_close($stmt);
            }
        } else {
             $general_msg = "<div class='alert alert-warning'>⚠️ Por favor, corrige los errores en el formulario.</div>";
        }
    }
}


// ***************************************************************
// *** 3. LÓGICA DE LECTURA DE DATOS (READ) y PAGINACIÓN ***
// ***************************************************************

// A. Llenar formulario de EDICIÓN
if (isset($_GET['edit_id']) && is_numeric($_GET['edit_id'])) {
    $perfil_id = (int)$_GET['edit_id'];
    $sql_select = "SELECT nombre_perfil, activo, fecha_creacion FROM cat_perfiles WHERE id = ?"; 
    
    if ($stmt = mysqli_prepare($link, $sql_select)) {
        mysqli_stmt_bind_param($stmt, "i", $perfil_id);
        mysqli_stmt_execute($stmt);
        // Bindear también el campo 'activo'
        mysqli_stmt_bind_result($stmt, $nombre_perfil, $perfil_activo, $fecha_creacion);
        
        if (mysqli_stmt_fetch($stmt)) {
            // Datos cargados para edición
        } else {
            $general_msg = "<div class='alert alert-warning'>Perfil a editar no encontrado.</div>";
            $perfil_id = null;
        }
        mysqli_stmt_close($stmt);
    }
}

// B. Lógica de Búsqueda
$search_query = $_GET['search'] ?? '';
$search_condition = '';
$search_params = [];
$search_param_types = '';

if (!empty($search_query)) {
    $search_condition = " WHERE LOWER(nombre_perfil) LIKE ?";
    $search_params[] = '%' . strtolower($search_query) . '%';
    $search_param_types = 's';
}

// C. Lógica de Paginación
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 1. Contar el total de registros (con filtro de búsqueda si existe)
$sql_count = "SELECT COUNT(id) AS total FROM cat_perfiles" . $search_condition;
$total_rows = 0;

if ($search_condition) {
    if ($stmt_count = mysqli_prepare($link, $sql_count)) {
        mysqli_stmt_bind_param($stmt_count, $search_param_types, ...$search_params);
        mysqli_stmt_execute($stmt_count);
        $result_count = mysqli_stmt_get_result($stmt_count);
        $total_rows = mysqli_fetch_assoc($result_count)['total'];
        mysqli_stmt_close($stmt_count);
    }
} else {
    $result_count = mysqli_query($link, $sql_count);
    $total_rows = mysqli_fetch_assoc($result_count)['total'];
}

$total_pages = ceil($total_rows / $limit);

// 2. Obtener los resultados para la página actual (con filtro y límites)
$perfiles = [];
$sql_select_all = "SELECT id, nombre_perfil, activo, fecha_creacion FROM cat_perfiles" 
    . $search_condition 
    . " ORDER BY nombre_perfil ASC LIMIT ? OFFSET ?";

// Añadir parámetros de paginación
$all_params = array_merge($search_params, [$limit, $offset]);
$all_param_types = $search_param_types . 'ii'; // 'ii' por los INTs de LIMIT y OFFSET

if ($stmt_all = mysqli_prepare($link, $sql_select_all)) {
    mysqli_stmt_bind_param($stmt_all, $all_param_types, ...$all_params);
    mysqli_stmt_execute($stmt_all);
    $result_all = mysqli_stmt_get_result($stmt_all);

    while ($row = mysqli_fetch_assoc($result_all)) {
        $perfiles[] = $row;
    }
    mysqli_stmt_close($stmt_all);
}

?>

<div class="container my-5">
    <h2 class="mb-4 text-academia-dark">🎓 Gestión de Catálogo de Perfiles (Carreras)</h2>
    <p class="text-muted">Administración de las carreras disponibles para el registro de alumnos 286.</p>

    <?php echo $general_msg; ?>

    <div class="card shadow-lg mb-5">
        <div class="card-header bg-<?php echo ($perfil_id) ? 'warning' : 'success'; ?> text-white">
            <h5 class="mb-0"><?php echo ($perfil_id) ? '✏️ Editar Perfil (ID: ' . $perfil_id . ')' : '➕ Agregar Nuevo Perfil/Carrera'; ?></h5>
        </div>
        <div class="card-body">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                
                <input type="hidden" name="action" value="<?php echo ($perfil_id) ? 'update' : 'create'; ?>">
                <input type="hidden" name="perfil_id" value="<?php echo htmlspecialchars($perfil_id); ?>">

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="nombre_perfil">Nombre del Perfil/Carrera <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_perfil" id="nombre_perfil" class="form-control <?php echo (!empty($nombre_err)) ? 'is-invalid' : ''; ?>" 
                                value="<?php echo htmlspecialchars($nombre_perfil); ?>" 
                                style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()"
                                required>
                            <span class="invalid-feedback"><?php echo $nombre_err; ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="activo">Estado</label>
                            <select name="activo" id="activo" class="form-control">
                                <option value="1" <?php echo ($perfil_activo == 1) ? 'selected' : ''; ?>>✅ Activo</option>
                                <option value="0" <?php echo ($perfil_activo == 0) ? 'selected' : ''; ?>>❌ Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3 text-center">
                    <button type="submit" class="btn btn-lg btn-<?php echo ($perfil_id) ? 'warning' : 'success'; ?>">
                        💾 <?php echo ($perfil_id) ? 'Actualizar Perfil' : 'Guardar Nuevo Perfil'; ?>
                    </button>
                    <?php if ($perfil_id): ?>
                        <a href="perfiles_carreras.php" class="btn btn-lg btn-secondary ml-3">Cancelar Edición</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    
    <h4 class="mb-3 text-academia-dark">Lista de Perfiles/Carreras Registrados (<?php echo $total_rows; ?> en total)</h4>

    <div class="row mb-3">
        <div class="col-md-6">
            <form action="perfiles_carreras.php" method="GET" class="form-inline">
                <div class="input-group w-100">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por Nombre de Perfil..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                        <?php if (!empty($search_query)): ?>
                        <a href="perfiles_carreras.php" class="btn btn-secondary">Limpiar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($perfiles)): ?>
        <div class="alert alert-info">No se encontraron perfiles/carreras.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="bg-academia text-white">
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Perfil (Carrera)</th>
                        <th>Activo</th>
                        <th>Fecha de Creación</th> 
                        <th style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($perfiles as $perf): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($perf['id']); ?></td>
                        <td><?php echo htmlspecialchars($perf['nombre_perfil']); ?></td>
                        <td>
                            <?php if ($perf['activo'] == 1): ?>
                                <span class="badge badge-success">✅ Activo</span>
                            <?php else: ?>
                                <span class="badge badge-danger">❌ Inactivo</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($perf['fecha_creacion']); ?></td> 
                        <td>
                            <a href="perfiles_carreras.php?edit_id=<?php echo $perf['id']; ?>" class="btn btn-sm btn-info" title="Editar">
                                ✏️
                            </a>
                            
                            <?php if ($es_administrador): ?>
                            <button type="button" class="btn btn-sm btn-danger ml-1" data-toggle="modal" data-target="#deleteModal" data-id="<?php echo $perf['id']; ?>" title="Eliminar">
                                🗑️
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <nav aria-label="Paginación de perfiles">
            <ul class="pagination justify-content-center">
                
                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="perfiles_carreras.php?page=<?php echo $page - 1; ?><?php echo (!empty($search_query)) ? '&search=' . urlencode($search_query) : ''; ?>">Anterior</a>
                </li>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php 
                        // Lógica simple para mostrar un rango limitado de páginas
                        if ($i > $page - 3 && $i < $page + 3) {
                    ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="perfiles_carreras.php?page=<?php echo $i; ?><?php echo (!empty($search_query)) ? '&search=' . urlencode($search_query) : ''; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php 
                        } elseif ($i == 1 || $i == $total_pages) {
                            // Mostrar la primera y la última página con puntos suspensivos si es necesario
                            if ($i == 1 && $page > 4) {
                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                            }
                            if ($i == $total_pages && $page < $total_pages - 3) {
                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                            }
                        }
                    ?>
                <?php endfor; ?>
                
                <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="perfiles_carreras.php?page=<?php echo $page + 1; ?><?php echo (!empty($search_query)) ? '&search=' . urlencode($search_query) : ''; ?>">Siguiente</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php if ($es_administrador): ?>
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                ¿Está seguro de que desea **eliminar permanentemente** este perfil? Esta acción es irreversible y solo puede ser realizada por un Administrador.
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="post" action="perfiles_carreras.php">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id_perfil" id="id_perfil_to_delete"> 
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Script para pasar el ID al modal de eliminación
    $('#deleteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); 
        var perfilId = button.data('id'); 
        var modal = $(this);
        
        modal.find('#id_perfil_to_delete').val(perfilId);
    });
</script>
<?php endif; ?>
<?php 
mysqli_close($link);
require_once '../includes/_footer.php'; 
?>