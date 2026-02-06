<?php
// Incluye la conexión a la BD y la cabecera
require_once '../../includes/config.php'; 
require_once '../../includes/_header.php'; 

// Verifica los roles permitidos (Acuerdo 286 o Administrador)
if (!isset($_SESSION["role"]) || ($_SESSION["role"] != "acuerdo286" && $_SESSION["role"] != "administrador")) {
    header("location: /acuerdo286/index"); 
    exit;
}

// --- CONFIGURACIÓN DE PAGINACIÓN ---
$registros_por_pagina = 10;
$pagina_actual = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// --- CONFIGURACIÓN DE BÚSQUEDA ---
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$where_clause = "";
$search_params = [];
$search_types = "";

if (!empty($search_term)) {
    // Buscar por Folio o Nombre(s) o Apellidos
    $where_clause = " WHERE folio_identificacion LIKE ? OR nombres LIKE ? OR primer_apellido LIKE ?";
    $search_term_like = '%' . $search_term . '%';
    $search_params = [$search_term_like, $search_term_like, $search_term_like];
    $search_types = "sss";
}

// --- 1. CONSULTA PARA OBTENER EL NÚMERO TOTAL DE REGISTROS (Para la paginación) ---
$sql_count = "SELECT COUNT(*) FROM alumnos286" . $where_clause;
$stmt_count = mysqli_prepare($link, $sql_count);

if ($search_types) {
    mysqli_stmt_bind_param($stmt_count, $search_types, ...$search_params);
}

mysqli_stmt_execute($stmt_count);
$result_count = mysqli_stmt_get_result($stmt_count);
$total_registros = mysqli_fetch_row($result_count)[0];
$total_paginas = ceil($total_registros / $registros_por_pagina);
mysqli_stmt_close($stmt_count);


// --- 2. CONSULTA PARA OBTENER LOS REGISTROS DE LA PÁGINA ACTUAL ---
$sql_data = "SELECT folio_identificacion, nombres, primer_apellido, perfil, id FROM alumnos286" . $where_clause . " ORDER BY fecha_registro DESC LIMIT ? OFFSET ?";
$stmt_data = mysqli_prepare($link, $sql_data);

// Parámetros para la consulta principal: primero los de búsqueda, luego los de paginación
$data_params_array = array_merge($search_params, [$registros_por_pagina, $offset]);
$data_types = $search_types . "ii"; // Añade 'i' (integer) para LIMIT y OFFSET

// *** INICIO DE LA CORRECCIÓN ***
// mysqli_stmt_bind_param requiere los argumentos por referencia.
// Para hacerlo dinámicamente, creamos un array que contenga la variable de tipo 
// y luego las referencias de los parámetros.

// 1. Crear un array para almacenar las referencias
$bind_params = [];
$bind_params[] = $data_types; // El primer elemento es la cadena de tipos ('sssi', 'sii', 'ii', etc.)

// 2. Llenar el array con referencias a los valores
for ($i = 0; $i < count($data_params_array); $i++) {
    $bind_params[] = &$data_params_array[$i];
}

// 3. Llamar a mysqli_stmt_bind_param usando call_user_func_array con referencias
// Esta línea reemplaza la que causaba el error
call_user_func_array('mysqli_stmt_bind_param', array_merge([$stmt_data], $bind_params)); 
// *** FIN DE LA CORRECCIÓN ***

mysqli_stmt_execute($stmt_data);
$result_data = mysqli_stmt_get_result($stmt_data);
?>

<div class="container my-5">
    <h2 class="mb-4 text-academia-dark">📋 Ver registros de sustentantes</h2>
    
    <div class="card shadow">
        <div class="card-body">
            
            <form method="GET" action="ver_registros.php" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por Folio, Nombre o Apellido..." value="<?php echo htmlspecialchars($search_term); ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                        <?php if (!empty($search_term)): ?>
                            <a href="ver_registros.php" class="btn btn-secondary">Limpiar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>

            <?php if ($total_registros > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>Folio</th>
                            <th>Nombre(s)</th>
                            <th>Primer Apellido</th>
                            <th>Perfil</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result_data)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['folio_identificacion']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombres']); ?></td>
                            <td><?php echo htmlspecialchars($row['primer_apellido']); ?></td>
                            <td><?php echo htmlspecialchars($row['perfil']); ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#detailModal" data-id="<?php echo $row['id']; ?>">
                                    Ver Completo
                                </button>
                                
                                <a href="modificar_sustentante.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white">
                                    Modificar
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <nav>
                <ul class="pagination justify-content-center">
                    <?php if ($pagina_actual > 1): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?php echo $pagina_actual - 1; ?><?php echo !empty($search_term) ? '&search=' . urlencode($search_term) : ''; ?>">Anterior</a></li>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                        <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search_term) ? '&search=' . urlencode($search_term) : ''; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($pagina_actual < $total_paginas): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?php echo $pagina_actual + 1; ?><?php echo !empty($search_term) ? '&search=' . urlencode($search_term) : ''; ?>">Siguiente</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <?php else: ?>
                <div class="alert alert-warning">No se encontraron registros de sustentantes <?php echo !empty($search_term) ? 'con el criterio de búsqueda.' : 'en la base de datos.'; ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-academia text-white">
                <h5 class="modal-title" id="detailModalLabel">Detalles completos del sustentante</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Cargando datos...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php 
mysqli_free_result($result_data);
mysqli_stmt_close($stmt_data);
mysqli_close($link);
require_once '../../includes/_footer.php'; 
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var detailModal = document.getElementById('detailModal');
        detailModal.addEventListener('show.bs.modal', function (event) {
            // Botón que disparó el modal
            var button = event.relatedTarget;
            // Extraer información de los atributos data-*
            var alumnoId = button.getAttribute('data-id');
            var modalBody = detailModal.querySelector('.modal-body');

            // Mostrar mensaje de carga
            modalBody.innerHTML = '<p class="text-center">Cargando datos del sustentante...</p>';

            // Hacer la petición AJAX
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    modalBody.innerHTML = xhr.responseText;
                } else if (xhr.readyState === 4) {
                     modalBody.innerHTML = '<div class="alert alert-danger">Error al cargar los datos. Intente de nuevo.</div>';
                }
            };
            
            // Apunta al nuevo archivo que crearás para procesar la solicitud AJAX
            xhr.open('GET', 'fetch_sustentante_details.php?id=' + alumnoId, true);
            xhr.send();
        });
    });
</script>   