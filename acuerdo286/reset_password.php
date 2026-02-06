<?php
// reset_password.php

require_once 'includes/config.php'; // Asegúrate de que esta ruta sea correcta

$token = $_GET['token'] ?? '';
$user_id = null;
$general_msg = "";
$password_err = $confirm_password_err = "";

// 1. Validar el token y la expiración
if (empty($token)) {
    $general_msg = "<div class='alert alert-danger'>❌ Token de recuperación no encontrado.</div>";
} else {
    // Buscar usuario por token y verificar si no ha expirado
    // Utilizamos NOW() para verificar que la fecha de expiración sea mayor a la hora actual
    $sql = "SELECT id FROM users WHERE token = ? AND token_expires > NOW()";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $token);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) == 1) {
            mysqli_stmt_bind_result($stmt, $user_id);
            mysqli_stmt_fetch($stmt);
        } else {
            $general_msg = "<div class='alert alert-danger'>❌ El enlace de recuperación es inválido o ha expirado. Por favor, solicita uno nuevo.</div>";
        }
        mysqli_stmt_close($stmt);
    }
}

// 2. Procesar el formulario de nueva contraseña
if ($_SERVER["REQUEST_METHOD"] == "POST" && $user_id) {
    
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validación de contraseñas
    if (empty($new_password)) {
        $password_err = "Por favor, ingresa una nueva contraseña.";
    } elseif (strlen($new_password) < 6) {
        $password_err = "La contraseña debe tener al menos 6 caracteres.";
    }

    if (empty($confirm_password)) {
        $confirm_password_err = "Por favor, confirma la contraseña.";
    } elseif ($new_password !== $confirm_password) {
        $confirm_password_err = "Las contraseñas no coinciden.";
    }

    if (empty($password_err) && empty($confirm_password_err)) {
        
        // 3. Actualizar la contraseña y limpiar el token
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $null_token = NULL; // Usar NULL para limpiar el token en la BD
        
        // Limpiamos el token y la fecha de expiración para evitar reuso
        $sql_update = "UPDATE users SET password = ?, token = ?, token_expires = NULL WHERE id = ?";
        
        if ($stmt_update = mysqli_prepare($link, $sql_update)) {
            mysqli_stmt_bind_param($stmt_update, "ssi", $hashed_password, $null_token, $user_id);
            if (mysqli_stmt_execute($stmt_update)) {
                $general_msg = "<div class='alert alert-success'>🎉 Contraseña restablecida con éxito. ¡Ya puedes iniciar sesión!</div>";
                $user_id = null; // Desactivar el formulario de contraseña
            } else {
                $general_msg = "<div class='alert alert-danger'>❌ Error al actualizar la contraseña. Inténtalo de nuevo.</div>";
            }
            mysqli_stmt_close($stmt_update);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css">
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-lg-5 col-md-8 col-sm-10">
        <div class="card shadow-lg p-4">
            <h2 class="text-center mb-4">Establecer Nueva Contraseña</h2>
            
            <?php echo $general_msg; ?>

            <?php if ($user_id): // Mostrar formulario solo si el token es válido ?>
                <form action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>" method="post">
                    
                    <div class="form-group">
                        <label>Nueva Contraseña</label>
                        <input type="password" name="new_password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" required>
                        <span class="invalid-feedback"><?php echo $password_err; ?></span>
                    </div>
                    
                    <div class="form-group mt-3">
                        <label>Confirmar Contraseña</label>
                        <input type="password" name="confirm_password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>" required>
                        <span class="invalid-feedback"><?php echo $confirm_password_err; ?></span>
                    </div>
                    
                    <div class="form-group mt-4">
                        <input type="submit" class="btn btn-warning btn-block" value="Restablecer Contraseña">
                    </div>
                </form>
            <?php endif; ?>
            
            <div class="text-center mt-3">
                <a href="index">Volver al inicio de sesión</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
<?php mysqli_close($link); ?>