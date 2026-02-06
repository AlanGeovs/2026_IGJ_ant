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
$institucion_id = null;
$nombre_institucion = "";
$activo = 1; // 💡 ¡NUEVO! Inicializar en 1 (Activo) por defecto.

// ***************************************************************
// *** 2. LÓGICA DE PROCESAMIENTO (CREATE/UPDATE/DELETE) ***
// ***************************************************************

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$action = $_POST['action'] ?? '';
// --- LÓGICA DE ELIMINACIÓN (SOLO ADMINISTRADOR) ---
if ($action === 'delete' && $es_administrador) {
$id_a_eliminar = $_POST['id_institucion'] ?? 0;
$sql_delete = "DELETE FROM cat_instituciones WHERE id = ?";
if ($stmt = mysqli_prepare($link, $sql_delete)) {
mysqli_stmt_bind_param($stmt, "i", $id_a_eliminar);
if (mysqli_stmt_execute($stmt)) {
$general_msg = "<div class='alert alert-success'>✅ Institución eliminada con éxito.</div>";
 } else {
$general_msg = "<div class='alert alert-danger'>❌ Error al intentar eliminar la institución.</div>";
 }
 mysqli_stmt_close($stmt);
}
// --- LÓGICA DE AGREGAR/EDITAR (ADMINISTRADOR y ACUERDO286) ---
} elseif ($action === 'create' || $action === 'update') {
 $nombre_institucion = trim($_POST['nombre_institucion'] ?? '');
$activo = (int)($_POST['activo'] ?? 0); // 💡 ¡NUEVO! Capturar el valor de 'activo'
$institucion_id = (int)($_POST['institucion_id'] ?? 0);
$has_error = false;

// Validación simple
if (empty($nombre_institucion)) {
 $nombre_err = "El nombre es obligatorio.";
 $has_error = true;
}

if (!$has_error) {
 if ($action === 'create') {
// 📝 ¡MODIFICADO! Incluir 'activo' en el INSERT
$sql = "INSERT INTO cat_instituciones (nombre_institucion, activo) VALUES (?, ?)";
$msg_success = "✅ Institución agregada con éxito.";
$msg_error = "❌ Error al agregar la institución.";
 } else { // update
// 📝 ¡MODIFICADO! Incluir 'activo' en el UPDATE
$sql = "UPDATE cat_instituciones SET nombre_institucion = ?, activo = ? WHERE id = ?";
$msg_success = "✅ Institución actualizada con éxito.";
$msg_error = "❌ Error al actualizar la institución.";
 }
 if ($stmt = mysqli_prepare($link, $sql)) {
if ($action === 'create') {
// 📝 ¡MODIFICADO! Añadir el parámetro 'i' (integer) para 'activo'
mysqli_stmt_bind_param($stmt, "si", $nombre_institucion, $activo);
} else {
// 📝 ¡MODIFICADO! Añadir el parámetro 'i' (integer) para 'activo' y cambiar el orden
mysqli_stmt_bind_param($stmt, "sii", $nombre_institucion, $activo, $institucion_id);
}
 if (mysqli_stmt_execute($stmt)) {
$general_msg = "<div class='alert alert-success'>$msg_success</div>";
if ($action === 'create') {
// Limpiar variables después de una creación exitosa
$nombre_institucion = "";
$activo = 1; // Dejar 'activo' como predeterminado (1) para el siguiente formulario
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
$institucion_id = (int)$_GET['edit_id'];
// 📝 ¡MODIFICADO! Seleccionar la columna 'activo'
$sql_select = "SELECT nombre_institucion, activo, fecha_creacion FROM cat_instituciones WHERE id = ?";
if ($stmt = mysqli_prepare($link, $sql_select)) {
mysqli_stmt_bind_param($stmt, "i", $institucion_id);
mysqli_stmt_execute($stmt);
// 📝 ¡MODIFICADO! Enlazar el resultado de 'activo'
mysqli_stmt_bind_result($stmt, $nombre_institucion, $activo, $fecha_creacion);
if (mysqli_stmt_fetch($stmt)) {
// Datos cargados para edición
} else {
$general_msg = "<div class='alert alert-warning'>Institución a editar no encontrada.</div>";
$institucion_id = null;
}
mysqli_stmt_close($stmt);
}
}

// B. Lógica de Búsqueda (Sin cambios en esta sección por la columna 'activo')
$search_query = $_GET['search'] ?? '';
$search_condition = '';
$search_params = [];
$search_param_types = '';

if (!empty($search_query)) {
// Usamos LIKE y LOWERE() para búsqueda insensible a mayúsculas/minúsculas
$search_condition = " WHERE LOWER(nombre_institucion) LIKE ?";
$search_params[] = '%' . strtolower($search_query) . '%';
$search_param_types = 's';
}

// C. Lógica de Paginación (Sin cambios en esta sección por la columna 'activo')
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 1. Contar el total de registros...
// ... (código de conteo sin cambios) ...

$sql_count = "SELECT COUNT(id) AS total FROM cat_instituciones" . $search_condition;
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
$instituciones = [];
// 📝 ¡MODIFICADO! Seleccionar la columna 'activo'
$sql_select_all = "SELECT id, nombre_institucion, activo, fecha_creacion FROM cat_instituciones"
. $search_condition
. " ORDER BY nombre_institucion ASC LIMIT ? OFFSET ?";

// Añadir parámetros de paginación
$all_params = array_merge($search_params, [$limit, $offset]);
$all_param_types = $search_param_types . 'ii'; // 'ii' por los INTs de LIMIT y OFFSET

if ($stmt_all = mysqli_prepare($link, $sql_select_all)) {
mysqli_stmt_bind_param($stmt_all, $all_param_types, ...$all_params);
mysqli_stmt_execute($stmt_all);
$result_all = mysqli_stmt_get_result($stmt_all);

while ($row = mysqli_fetch_assoc($result_all)) {
$instituciones[] = $row;
}
mysqli_stmt_close($stmt_all);
}

?>

<div class="container my-5">
<h2 class="mb-4 text-academia-dark">📚 Gestión de Catálogo de Instituciones</h2>

<?php echo $general_msg; ?>

<div class="card shadow-lg mb-5">
<div class="card-header bg-<?php echo ($institucion_id) ? 'warning' : 'success'; ?> text-white">
<h5 class="mb-0"><?php echo ($institucion_id) ? '✏️ Editar Institución (ID: ' . $institucion_id . ')' : '➕ Agregar Nueva Institución'; ?></h5>
</div>
<div class="card-body">
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
 <input type="hidden" name="action" value="<?php echo ($institucion_id) ? 'update' : 'create'; ?>">
<input type="hidden" name="institucion_id" value="<?php echo htmlspecialchars($institucion_id); ?>">

<div class="row">
<div class="col-md-8">
<div class="form-group">
<label for="nombre_institucion">Nombre de la Institución <span class="text-danger">*</span></label>
<input type="text" name="nombre_institucion" id="nombre_institucion" class="form-control <?php echo (!empty($nombre_err)) ? 'is-invalid' : ''; ?>"
value="<?php echo htmlspecialchars($nombre_institucion); ?>" required>
 <span class="invalid-feedback"><?php echo $nombre_err; ?></span>
</div>
</div>
                    <div class="col-md-4">
<div class="form-group">
 <label for="activo">Estado</label>
 <select name="activo" id="activo" class="form-control">
<option value="1" <?php echo ($activo == 1) ? 'selected' : ''; ?>>✅ Activo</option>
<option value="0" <?php echo ($activo == 0) ? 'selected' : ''; ?>>❌ Inactivo</option>
 </select>
</div>
</div>
</div>

<div class="form-group mt-3 text-center">
<button type="submit" class="btn btn-lg btn-<?php echo ($institucion_id) ? 'warning' : 'success'; ?>">
💾 <?php echo ($institucion_id) ? 'Actualizar Institución' : 'Guardar Nueva Institución'; ?>
</button>
<?php if ($institucion_id): ?>
<a href="instituciones.php" class="btn btn-lg btn-secondary ml-3">Cancelar Edición</a>
<?php endif; ?>
</div>
</form>
</div>
</div>
<h4 class="mb-3 text-academia-dark">Lista de Instituciones Registradas (<?php echo $total_rows; ?> en total)</h4>

<div class="row mb-3">
<div class="col-md-6">
<form action="instituciones.php" method="GET" class="form-inline">
<div class="input-group w-100">
<input type="text" name="search" class="form-control" placeholder="Buscar por Nombre de Institución..." value="<?php echo htmlspecialchars($search_query); ?>">
<div class="input-group-append">
<button class="btn btn-primary" type="submit">Buscar</button>
<?php if (!empty($search_query)): ?>
<a href="instituciones.php" class="btn btn-secondary">Limpiar</a>
<?php endif; ?>
</div>
</div>
</form>
</div>
</div>

<?php if (empty($instituciones)): ?>
<div class="alert alert-info">No se encontraron instituciones.</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="bg-academia text-white">
<tr>
<th>ID</th>
<th>Nombre de la Institución</th>
                        <th>Estado</th> 
<th>Fecha de Creación</th>
<th style="width: 150px;">Acciones</th>
</tr>
</thead>
<tbody>
<?php foreach ($instituciones as $inst): ?>
<tr>
<td><?php echo htmlspecialchars($inst['id']); ?></td>
<td><?php echo htmlspecialchars($inst['nombre_institucion']); ?></td>
                        <td>
                            <?php if ($inst['activo'] == 1): ?>
                                <span class="badge badge-success">✅ Activo</span>
                            <?php else: ?>
                                <span class="badge badge-danger">❌ Inactivo</span>
                            <?php endif; ?>
                        </td>
<td><?php echo htmlspecialchars($inst['fecha_creacion']); ?></td>
<td>
 <a href="instituciones.php?edit_id=<?php echo $inst['id']; ?>" class="btn btn-sm btn-info" title="Editar">
✏️
 </a>
 <?php if ($es_administrador): ?>
<button type="button" class="btn btn-sm btn-danger ml-1" data-toggle="modal" data-target="#deleteModal" data-id="<?php echo $inst['id']; ?>" title="Eliminar">
🗑️
</button>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<nav aria-label="Paginación de instituciones">
<ul class="pagination justify-content-center">
<li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
<a class="page-link" href="instituciones.php?page=<?php echo $page - 1; ?><?php echo (!empty($search_query)) ? '&search=' . urlencode($search_query) : ''; ?>">Anterior</a>
</li>
<?php for ($i = 1; $i <= $total_pages; $i++): ?>
<?php
// Lógica simple para mostrar un rango limitado de páginas
if ($i > $page - 3 && $i < $page + 3) {
?>
<li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
<a class="page-link" href="instituciones.php?page=<?php echo $i; ?><?php echo (!empty($search_query)) ? '&search=' . urlencode($search_query) : ''; ?>"><?php echo $i; ?></a>
</li>
<?php
} elseif ($i == 1 || $i == $total_pages) {
// Mostrar la primera y la última página
$ellipsis_side = ($i == 1) ? 'start' : 'end';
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
<a class="page-link" href="instituciones.php?page=<?php echo $page + 1; ?><?php echo (!empty($search_query)) ? '&search=' . urlencode($search_query) : ''; ?>">Siguiente</a>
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
¿Está seguro de que desea eliminar esta institución? Esta acción es irreversible y solo puede ser realizada por un Administrador.
</div>
<div class="modal-footer">
<form id="deleteForm" method="post" action="instituciones.php">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id_institucion" id="id_institucion_to_delete">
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
var institucionId = button.data('id');
var modal = $(this);
modal.find('#id_institucion_to_delete').val(institucionId);
});
</script>
<?php endif; ?>
<?php
mysqli_close($link);
require_once '../includes/_footer.php';
?>