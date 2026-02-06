<?php
// Inicia la sesión si aún no se ha iniciado.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: text/html; charset=UTF-8');

// Definimos los roles que pueden ver el menú principal (incluyendo Catálogos)
$roles_menu_principal = ["administrador", "acuerdo286"]; 
$mostrar_menu_principal = isset($_SESSION["role"]) && in_array($_SESSION["role"], $roles_menu_principal);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="/acuerdo286/assets/css/bootstrap.css">
    <link rel="stylesheet" href="/acuerdo286/assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.25/datatables.min.css"/>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.25/datatables.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-academia">
    <div class="container-fluid">
        <img src="/acuerdo286/img/logo.webp" alt="Academia" width="50" height="50" class="d-inline-block align-text-top">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php
                // Muestra el menú solo si el rol es 'acuerdo286' o 'administrador'
                if ($mostrar_menu_principal) {
                ?>
                
                <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "administrador") { ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownAdminUsuarios" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16"><path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                    </svg>
                    Administrar usuarios
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownAdminUsuarios">
                        <li><a class="dropdown-item" href="/acuerdo286/dashboards/administrador/agregar_usuario">Alta de usuario</a></li>
                        <li><a class="dropdown-item" href="/acuerdo286/dashboards/administrador/ver_usuarios">Ver usuarios</a></li>
                    </ul>
                </li>
                <?php } ?>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownRegistro" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-add" viewBox="0 0 16 16"><path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4"/><path d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z"/></svg>
                        Registro de sustentante
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownRegistro">
                        <li><a class="dropdown-item" href="/acuerdo286/dashboards/acuerdo286/registrar_sustentante">Registrar sustentante</a></li>
                        <li><a class="dropdown-item" href="/acuerdo286/dashboards/acuerdo286/ver_registros"> Ver registros</a></li>
                    </ul>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownCatalogos" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-table" viewBox="0 0 16 16"><path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm15 2h-4v3h4zm0 4h-4v3h4zm0 4h-4v3h3a1 1 0 0 0 1-1zm-5 3v-3H6v3zm-5 0v-3H1v2a1 1 0 0 0 1 1zm-4-4h4V8H1zm0-4h4V4H1zm5-3v3h4V4zm4 4H6v3h4z"/>
                    </svg>
                    Catálogos
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownCatalogos">
                        <li><a class="dropdown-item" href="/acuerdo286/catalogos/instituciones">Instituciones</a></li>
                        <li><a class="dropdown-item" href="/acuerdo286/catalogos/perfiles_carreras">Perfiles (carreras)</a></li>
                    </ul>
                </li>
<!--
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownConsultas" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                    </svg>
                    Consultas
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownConsultas">
                        <li><a class="dropdown-item" href="#">Buscar por Nombre</a></li>
                        <li><a class="dropdown-item" href="#">Buscar por ID</a></li>
                    </ul>
                </li>
         -->       
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownResultados" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-text-fill" viewBox="0 0 16 16"><path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0M9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1M4.5 9a.5.5 0 0 1 0-1h7a.5.5 0 0 1 0 1zM4 10.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 1 0-1h4a.5.5 0 0 1 0 1z"/>
                    </svg>
                    Resultados
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownResultados">
                        <li><a class="dropdown-item" href="/acuerdo286/dashboards/acuerdo286/resultados_evaluacion">Gestión de evaluaciones</a></li>
                        <li><a class="dropdown-item" href="/acuerdo286/dashboards/acuerdo286/dictamen">Emisión de dictamen</a></li>
                    </ul>
                </li>
                
                <?php
                }
                ?>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'alumno'): ?>
<!--temporal desactivado                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/acuerdo286/dashboards/alumno/realizar_pago.php">
                                <i class="fas fa-credit-card"></i> Realización de Pago
                            </a>
                        </li>
                    </ul>-->
                <?php endif; ?>

            </ul>


            <ul class="navbar-nav">
                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-white-50">Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" href="/acuerdo286/logout">Cerrar Sesión</a>
                </li>
            </ul>
        </div>
    </div>
</nav>