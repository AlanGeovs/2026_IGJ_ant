<?php
define('BASE_URL', 'https://gaussjordan.edu.mx/acuerdo286/'); 
// --- LÍNEAS DE DEPURACIÓN (TEMPORALES) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Aseguramos que la conexión a la base de datos se establezca primero.
require_once __DIR__ . "/includes/config.php";

// Iniciar sesión solo si no hay una sesión activa
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
 
// Verificar si el usuario ya está logueado, redirigirlo a su dashboard
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    if ($_SESSION["role"] == "administrador") {
        header("location: dashboards/administrador/administrador");
    } elseif ($_SESSION["role"] == "acuerdo286") {
        header("location: dashboards/acuerdo286/acuerdo286");
    } elseif ($_SESSION["role"] == "escolarizado") {
        header("location: dashboards/escolarizado/escolarizado");
    }
    exit;
}

// Definir variables y inicializar con valores vacíos
$username = $password = "";
$username_err = $password_err = $login_err = "";

// Procesar el formulario cuando se envía (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validar nombre de usuario
    if (empty(trim($_POST["username"]))) {
        $username_err = "Por favor, ingrese el nombre de usuario.";
    } else {
        $username = trim($_POST["username"]);
    }

    // Validar contraseña
    if (empty(trim($_POST["password"]))) {
        $password_err = "Por favor, ingrese la contraseña.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Si no hay errores, validar credenciales
    if (empty($username_err) && empty($password_err)) {
        $sql = "SELECT users.id, users.username, users.password, roles.role_name FROM users JOIN roles ON users.role_id = roles.id WHERE username = ?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = $username;

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $role);
                    if (mysqli_stmt_fetch($stmt)) {
                        // ¡IMPORTANTE! Usar password_verify() para comparar las contraseñas
                        if (password_verify($password, $hashed_password)) {
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            $_SESSION["role"] = $role;

                            if ($_SESSION["role"] == "administrador") {
                                header("location: dashboards/administrador/administrador");
                            } elseif ($_SESSION["role"] == "acuerdo286") {
                                header("location: dashboards/acuerdo286/acuerdo286");
                            } elseif ($_SESSION["role"] == "escolarizado") {
                                header("location: dashboards/escolarizado/escolarizado");
                            } elseif ($_SESSION["role"] == "alumno") {
                                header("location: dashboards/alumno/alumno");
                            }
                            exit;
                        } else {
                            $login_err = "Nombre de usuario o contraseña incorrectos.";
                        }
                    }
                } else {
                    $login_err = "Nombre de usuario o contraseña incorrectos.";
                }
            } else {
                $login_err = "¡Ups! Algo salió mal. Por favor, inténtelo de nuevo más tarde.";
            }

            mysqli_stmt_close($stmt);
        }
    }
    // Cerrar la conexión
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISET 286 | Inicio de Sesión</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light-custom">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <!-- Contenedor con position: relative para que la imagen de la esquina se posicione absolutamente dentro -->
        <div class="card p-4 shadow-lg position-relative" style="max-width: 400px; width: 100%;">

            <!-- NUEVA IMAGEN EN LA ESQUINA SUPERIOR DERECHA -->
            <!-- NOTA: Reemplaza 'img/image_eae8a6.png' con la ruta a tu nueva imagen -->
            <img src="img/ugj.webp" alt="ugj" 
                 style="position: absolute; top: 10px; right: 10px; width: 40px; height: 25px; z-index: 10;">
            <!-- FIN DE IMAGEN EN ESQUINA -->

            <!-- LOGO PRINCIPAL CENTRADO -->
            <center><img src="img/siset286.png" alt="siset286" width="90" height="80"><br>
                <font color="#822433" size="1">Sistema Integral de Seguimiento a Evaluaciones para Titulación 286</font></center><br>

            <h4 class="card-title text-center text-primary-custom mb-4"> Iniciar Sesión</h4>
            <p class="text-center text-muted">Por favor, ingrese sus credenciales.</p>
            
            <?php 
            if(!empty($login_err)){
                echo '<div class="alert alert-danger">' . htmlspecialchars($login_err) . '</div>';
            }     
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label>Nombre de Usuario</label>
                    <input type="text" name="username" class="form-control" value="">
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="form-group d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary-custom btn-block">Acceder</button>
                </div>

                <div class="text-center">
                    <a href="recuperar_password.php">¿Olvidaste tu contraseña?</a>
                </div>


            </form>
        </div>
    </div>
</body>
</html>