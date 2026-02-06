<?php
// Incluye la cabecera, la conexión a la BD y verifica la sesión
require_once '../../includes/config.php';
require_once '../../includes/_header.php'; 

// VERIFICACIÓN CRÍTICA DE ROL
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "administrador") {
    header("location: /acuerdo286/index");
    exit;
}

// Inicialización de variables de error
$username = $password = $confirm_password = $email = $role = "";
$username_err = $password_err = $confirm_password_err = $email_err = $role_err = $general_err = "";

// LÓGICA DE PROCESAMIENTO (simplificada, requiere conexión a BD)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Validar nombre de usuario (ejemplo: no vacío)
    if (empty(trim($_POST["username"]))) {
        $username_err = "Ingrese un nombre de usuario.";
    } else {
        $username = trim($_POST["username"]);
    }
    
    // 2. Validar contraseña
    if (empty(trim($_POST["password"]))) {
        $password_err = "Ingrese una contraseña.";
    } else {
        $password = trim($_POST["password"]);
    }

    // 1. Validar nombre de usuario (ejemplo: no vacío)
    if (empty(trim($_POST["email"]))) {
        $email_err = "Ingrese un email.";
    } else {
        $email = trim($_POST["email"]);
    }
    
    // 3. Validar rol
    if (empty($_POST["role"])) {
        $role_err = "Seleccione un rol.";
    } else {
        $role = $_POST["role"];
        // Aquí debes mapear el nombre del rol a su ID (1, 2, 3) en tu tabla 'roles'
        $role_id = ($role == 'administrador') ? 1 : (($role == 'acuerdo286') ? 2 : 3);
    }

    // 4. Si no hay errores, insertar en la base de datos
    if (empty($username_err) && empty($password_err) && empty($email_err) && empty($role_err)) {
        
        // **IMPORTANTE**: Usa password_hash() para seguridad (no MD5)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
        
        // Consulta SQL para insertar el nuevo usuario
        $sql = "INSERT INTO users (username, password, email, role_id) VALUES (?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sssi", $param_username, $param_password, $param_email, $param_role_id);
            
            $param_username = $username;
            $param_password = $hashed_password;
            $param_email = $email;
            $param_role_id = $role_id;
            
            if (mysqli_stmt_execute($stmt)) {
                $general_err = "<div class='alert alert-success'>Usuario '{$username}' creado con éxito como '{$role}'.</div>";
                // Limpiar variables después del registro exitoso
                $username = $password = $role = "";
            } else {
                $general_err = "<div class='alert alert-danger'>Error al crear el usuario. ¿El nombre de usuario ya existe?</div>";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<div class="container my-5">
    <div class="card shadow-lg border-0" style="max-width: 500px; margin: 0 auto;">
        <div class="card-header bg-academia text-white py-3">
            <h4 class="mb-0">➕ Agregar Nuevo Usuario</h4>
        </div>
        <div class="card-body">
            
            <?php echo $general_err; ?>
<?php //echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>
            <form action="agregar_usuario" method="post">
                
                <div class="form-group">
                    <label>Nombre de Usuario</label>
                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>">
                    <span class="text-danger"><?php echo $username_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" required>
                    <span class="help-block"><?php // Muestra error de email si existe ?></span>
                </div>
                
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control">
                    <span class="text-danger"><?php echo $password_err; ?></span>
                </div>

                <div class="form-group">
                    <label>Asignar Rol <span class="text-danger">*</span></label>
                    <select name="role" class="form-control">
                        <option value="">Seleccione un Rol</option>
                        <option value="administrador" <?php echo ($role == 'administrador') ? 'selected' : ''; ?>>Administrador</option>
                        <option value="acuerdo286" <?php echo ($role == 'acuerdo286') ? 'selected' : ''; ?>>Acuerdo 286</option>
                        <option value="escolarizado" <?php echo ($role == 'escolarizado') ? 'selected' : ''; ?>>Escolarizado</option>
                    </select>
                    <span class="text-danger"><?php echo $role_err; ?></span>
                </div>

                <div class="form-group text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-block">Crear Usuario</button>
                    <a href="administrador" class="btn btn-secondary btn-block mt-2">Volver al Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/_footer.php'; ?>