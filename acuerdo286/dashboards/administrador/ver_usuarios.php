<?php
// Incluye la conexión a la BD y la cabecera
require_once '../../includes/config.php';
require_once '../../includes/_header.php';

// Verifica si el usuario actual es administrador (solo el administrador debe ver esto)
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "administrador") {
    header("location: /acuerdo286/index");
    exit;
}

// Inicializar arrays para almacenar los usuarios
$usuarios_admin = [];
$usuarios_alumno = [];

// ***************************************************************
// 1. CONSULTA PARA USUARIOS ADMINISTRATIVOS - SE AÑADE u.email
// ***************************************************************
$sql_admin = "SELECT u.id, u.username, u.email, r.role_name 
             FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE r.role_name IN ('administrador', 'acuerdo286', 'escolarizado') 
             ORDER BY r.role_name, u.username";

if ($result_admin = mysqli_query($link, $sql_admin)) {
    if (mysqli_num_rows($result_admin) > 0) {
        $usuarios_admin = mysqli_fetch_all($result_admin, MYSQLI_ASSOC);
        mysqli_free_result($result_admin);
    }
} else {
    die("ERROR: No se pudo ejecutar la consulta de usuarios administrativos. " . mysqli_error($link));
}


// ***************************************************************
// 2. CONSULTA PARA USUARIOS ALUMNOS - SE AÑADE u.email
// ***************************************************************
$sql_alumno = "SELECT u.id, u.username, u.email, r.role_name 
               FROM users u 
               JOIN roles r ON u.role_id = r.id 
               WHERE r.role_name = 'alumno' 
               ORDER BY u.username";

if ($result_alumno = mysqli_query($link, $sql_alumno)) {
    if (mysqli_num_rows($result_alumno) > 0) {
        $usuarios_alumno = mysqli_fetch_all($result_alumno, MYSQLI_ASSOC);
        mysqli_free_result($result_alumno);
    }
} else {
    die("ERROR: No se pudo ejecutar la consulta de usuarios alumnos. " . mysqli_error($link));
}
?>

<div class="container my-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-academia text-white py-3">
            <h4 class="mb-0"><i class="fas fa-users mr-2"></i> Gestión de Usuarios del Sistema</h4>
        </div>
        <div class="card-body">

            <a href="agregar_usuario" class="btn btn-success mb-4">
                <i class="fas fa-plus-circle"></i> Agregar Nuevo Usuario
            </a>

            <ul class="nav nav-tabs" id="userTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="admin-tab" data-toggle="tab" href="#admin" role="tab" aria-controls="admin" aria-selected="true">
                        <i class="fas fa-user-shield"></i> Usuarios Administrativos 
                        <span class="badge badge-secondary"><?php echo count($usuarios_admin); ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="alumno-tab" data-toggle="tab" href="#alumno" role="tab" aria-controls="alumno" aria-selected="false">
                        <i class="fas fa-graduation-cap"></i> Usuarios Alumnos 
                        <span class="badge badge-secondary"><?php echo count($usuarios_alumno); ?></span>
                    </a>
                </li>
            </ul>

            <div class="tab-content" id="userTabsContent">
                
                <div class="tab-pane fade show active" id="admin" role="tabpanel" aria-labelledby="admin-tab">
                    <h5 class="mt-4 mb-3">Usuarios con acceso total o parcial al panel de control.</h5>
                    <?php if (count($usuarios_admin) > 0): ?>
                        <div class="table-responsive">
                            <table id="tabla_admin" class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre de Usuario</th>
                                        <th>Email</th> <th>Rol Asignado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($usuarios_admin as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td> <td><?php echo htmlspecialchars($user['role_name']); ?></td>
                                        <td>
                                            <a href="modificar_usuario?id=<?php echo $user['id']; ?>" class="btn btn-info btn-sm">Modificar</a>
                                            <?php if ($user['role_name'] != 'administrador'): ?>
                                                <a href="eliminar_usuario?id=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar a este usuario?');">Eliminar</a>
                                            <?php else: ?>
                                                <button class="btn btn-secondary btn-sm" disabled>No se puede eliminar</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning mt-3">No hay usuarios administrativos registrados.</div>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="alumno" role="tabpanel" aria-labelledby="alumno-tab">
                    <h5 class="mt-4 mb-3">Usuarios de alumnos (acceso limitado a su propia información).</h5>
                    <?php if (count($usuarios_alumno) > 0): ?>
                        <div class="table-responsive">
                            <table id="tabla_alumno" class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Folio de Identificación (Usuario)</th>
                                        <th>Email</th> <th>Rol Asignado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($usuarios_alumno as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td> <td><?php echo htmlspecialchars($user['role_name']); ?></td>
                                        <td>
                                            <a href="modificar_usuario.php?id=<?php echo $user['id']; ?>" class="btn btn-info btn-sm">Modificar</a>
                                            <a href="eliminar_usuario.php?id=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar a este usuario?');">Eliminar</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning mt-3">No hay usuarios alumnos registrados.</div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php 
// Incluye el pie de página (incluyendo scripts de Bootstrap)
require_once '../../includes/_footer.php'; 
?>
<script>
    // Usamos una función anónima con jQuery para evitar conflictos de variables.
    (function($) {
        
        // 1. Función para inicializar DataTables con la configuración de paginación a 5
        function initializeDataTable(tableId) {
            
            // Destruir cualquier instancia existente de DataTables antes de inicializar
            if ($.fn.DataTable.isDataTable(tableId)) {
                // Si la tabla ya existe, solo la destruimos para recrearla con la nueva configuración.
                $(tableId).DataTable().destroy();
            }

            try {
                $(tableId).DataTable({
                    "language": {
                        // Carga la traducción al español
                        "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
                    },
                    "pageLength": 5, // <--- CORRECCIÓN CLAVE: Paginación a 5 registros
                    "lengthMenu": [ [5, 10, 25, -1], [5, 10, 25, "Todos"] ], // Opciones de paginación visibles
                    
                    // l: length (selector de 5/10/...), f: filter (búsqueda), t: table, i: info, p: pagination
                    "dom": 'lftip', 
                    
                    "paging": true,
                    "searching": true, 
                    "info": true,
                    "ordering": true,
                    "responsive": true,
                    "autoWidth": false
                });
                console.log('DataTables inicializada en:', tableId);
            } catch (e) {
                console.error('ERROR FATAL: DataTables falló en', tableId, e);
            }
        }

        // ==========================================================
        // Inicialización
        // ==========================================================

        // 1. Inicializa la tabla de Administradores (visible al cargar la página)
        // Damos un pequeño retraso para que el DOM de la tabla se haya renderizado.
        setTimeout(function() {
            initializeDataTable('#tabla_admin');
        }, 50);


        // 2. Inicializa la tabla de Alumnos al cambiar de pestaña
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr("href");
            
            if (target === '#alumno') {
                // Al cambiar a la pestaña de alumnos, inicializamos su tabla
                initializeDataTable('#tabla_alumno'); 
            }
            
            // Forzar el ajuste de columnas después del cambio de pestaña (es una buena práctica)
            setTimeout(function() {
                if ($.fn.DataTable.isDataTable(target)) {
                    $(target).DataTable().columns.adjust().draw();
                }
            }, 100);
        });

    })(jQuery); 
</script>