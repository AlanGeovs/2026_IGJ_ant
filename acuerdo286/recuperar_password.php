<?php
// recuperar_password.php

// Asegúrate de que esta ruta sea correcta para tu conexión a BD y la configuración de correo
require_once 'includes/config.php';
require_once 'includes/mail_config.php'; 

// Función para generar un token único y seguro
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

$email = $email_err = $general_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Validar Email
    $email = trim($_POST["email"] ?? '');
    if (empty($email)) {
        $email_err = "Por favor, ingresa tu correo electrónico.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "El formato del correo es inválido.";
    }

    if (empty($email_err)) {
        
        // 2. Verificar si el email existe y obtener el ID
        $sql = "SELECT id FROM users WHERE email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {
                mysqli_stmt_bind_result($stmt, $user_id);
                mysqli_stmt_fetch($stmt);

                // 3. Generar Token y Fecha de Expiración (1 hora)
                $token = generateToken();
                $expires = date("Y-m-d H:i:s", time() + 3600); // Expira en 1 hora

                mysqli_stmt_close($stmt);

                // 4. Guardar Token en la BD
                $sql_update = "UPDATE users SET token = ?, token_expires = ? WHERE id = ?";
                if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                    mysqli_stmt_bind_param($stmt_update, "ssi", $token, $expires, $user_id);
                    mysqli_stmt_execute($stmt_update);
                    mysqli_stmt_close($stmt_update);
                    
                    // 5. Crear el Enlace de Recuperación
                    // Asegúrate de que esta URL base sea accesible externamente
                    $reset_url = "http://" . $_SERVER['HTTP_HOST'] . "/acuerdo286/reset_password.php?token=" . $token;

                    // 6. Enviar Correo Electrónico (USANDO PHPMailer)
                    $asunto = 'Restablecimiento de Contraseña - Sistema Academia';
                    $cuerpo_html = "
                        <h1>Restablecimiento de Contraseña</h1>
                        <p>Estimado usuario,</p>
                        <p>Hemos recibido una solicitud para restablecer la contraseña de su cuenta asociada a {$email}.</p>
                        <p>Haga clic en el siguiente enlace para continuar con el proceso:</p>
                        <p><a href='{$reset_url}' style='display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Restablecer mi Contraseña</a></p>
                        <p>Este enlace expirará en 1 hora.</p>
                        <p>Si usted no solicitó este cambio, ignore este correo. Su contraseña no será modificada.</p>
                        <p>Enlace directo: <a href='{$reset_url}'>{$reset_url}</a></p>
                    ";

                    if (enviarCorreoRecuperacion($email, $asunto, $cuerpo_html)) {
                        $general_msg = "<div class='alert alert-success'>✅ Se ha enviado un enlace de recuperación a tu correo electrónico. Por favor, revisa tu bandeja de entrada o carpeta de spam.</div>";
                    } else {
                        $general_msg = "<div class='alert alert-danger'>❌ Error al enviar el correo de recuperación. Por favor, contacta a soporte técnico.</div>";
                    }

                }

            } else {
                // Mensaje genérico para evitar dar pistas sobre correos existentes
                $general_msg = "<div class='alert alert-info'>Si el correo electrónico existe en nuestro sistema, se le enviará un enlace de recuperación.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    </head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-lg-5 col-md-8 col-sm-10">
        <div class="card shadow-lg p-4">
            <h2 class="text-center mb-4">Recuperar Contraseña</h2>
            <?php echo $general_msg; ?>
            <p class="text-center mb-4">Ingresa tu dirección de correo electrónico registrada para recibir un enlace de restablecimiento.</p>
            
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email); ?>" required>
                    <span class="invalid-feedback"><?php echo $email_err; ?></span>
                </div>
                
                <div class="form-group mt-4">
                    <input type="submit" class="btn btn-primary btn-block" value="Enviar Enlace de Recuperación">
                </div>
                
                <div class="text-center mt-3">
                    <a href="index">Volver al inicio de sesión</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
<?php mysqli_close($link); ?>