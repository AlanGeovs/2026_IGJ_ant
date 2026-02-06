<?php
// Incluye la conexión a la BD y la cabecera
require_once '../../includes/config.php';
require_once '../../includes/_header.php'; 

// VERIFICACIÓN CRÍTICA DE ROL: Solo el administrador puede acceder
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "administrador") {
    header("location: /acuerdo286/index");
    exit;
}

// 1. Obtener el ID del usuario a modificar desde la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Si no hay ID o no es válido, redirigir a la lista de usuarios
    header("location: ver_usuarios");
    exit;
}

$user_id = $_GET['id'];
// AÑADIDO: $email para manejar el campo de correo
$username = $email = $role_id = $role_name = ""; 
$username_err = $email_err = $password_err = $general_msg = "";

// 2. Lógica para PROCESAR el formulario (si se envía por POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Obtener los datos del formulario
    $new_username = trim($_POST["username"]);
    $new_email = trim($_POST["email"]); // OBTENER EL CORREO
    $new_role_id = $_POST["role_id"];
    $new_password = trim($_POST["password"]);

    // Validar Nombre de Usuario
    if (empty($new_username)) {
        $username_err = "El nombre de usuario no puede estar vacío.";
    }

    // AÑADIDO: Validar Correo Electrónico
    if (empty($new_email)) {
        $email_err = "El correo electrónico no puede estar vacío.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "El formato del correo es inválido.";
    }
    
    // Si no hay errores de validación iniciales, verificar la unicidad del email y username
    if (empty($username_err) && empty($email_err)) {
        // Verificar unicidad de username y email excluyendo al usuario actual
        $sql_check = "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?";
        if ($stmt_check = mysqli_prepare($link, $sql_check)) {
            mysqli_stmt_bind_param($stmt_check, "ssi", $new_username, $new_email, $user_id);
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);

            if (mysqli_stmt_num_rows($stmt_check) > 0) {
                // Si el error es debido al nombre de usuario (asumiendo que email ya fue validado en el front)
                $username_err = "El nombre de usuario o el correo ya están en uso por otro usuario."; 
            }
            mysqli_stmt_close($stmt_check);
        }
    }

    // Preparar la consulta SQL para actualizar (incluyendo email)
    $sql = "UPDATE users SET username = ?, email = ?, role_id = ?";
    $params = array("ssi", $new_username, $new_email, $new_role_id); // Tipos: string, string, integer

    // Comprobar si se ha introducido una nueva contraseña
    if (!empty($new_password)) {
        if (strlen($new_password) < 6) {
            $password_err = "La contraseña debe tener al menos 6 caracteres.";
        } else {
            // Agregar la contraseña al SQL y a los parámetros
            $sql .= ", password = ?";
            $params[0] .= "s"; // Agregar 's' para el tipo de dato string (password)
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $params[] = $hashed_password;
        }
    }
    
    // Agregar la condición WHERE al final
    $sql .= " WHERE id = ?";
    $params[0] .= "i"; // Agregar 'i' para el tipo de dato integer (id)
    $params[] = $user_id; // El ID del usuario es el último parámetro

    // Si no hay errores de validación, ejecutar la actualización
    if (empty($username_err) && empty($email_err) && empty($password_err)) {
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            // La función call_user_func_array se usa para manejar un número variable de parámetros
            call_user_func_array('mysqli_stmt_bind_param', array_merge(array($stmt), $params));

            if (mysqli_stmt_execute($stmt)) {
                $general_msg = "<div class='alert alert-success'>✅ Usuario actualizado con éxito.</div>";
            } else {
                // Mensaje de error más genérico si la actualización falla por otras razones
                $general_msg = "<div class='alert alert-danger'>❌ Error al actualizar el usuario. Asegúrate de que el nombre o el correo no estén duplicados.</div>";
            }
            mysqli_stmt_close($stmt);
        }
    }
    
    // Forzar la recarga de los datos para mostrar los cambios en el formulario (si hay error, se muestran los datos nuevos para corrección)
    $user_id = $user_id;
}

// 3. Obtener los datos actuales del usuario (para mostrar en el formulario)
// MODIFICADO: Incluimos u.email en la consulta
$sql_select = "SELECT u.username, u.email, u.role_id, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?";
if ($stmt = mysqli_prepare($link, $sql_select)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        
        if (mysqli_stmt_num_rows($stmt) == 1) {
            // MODIFICADO: Incluimos $email en bind_result
            mysqli_stmt_bind_result($stmt, $username, $email, $role_id, $role_name);
            mysqli_stmt_fetch($stmt);
            
            // Obtener todos los roles disponibles para el select
            $roles_query = mysqli_query($link, "SELECT id, role_name FROM roles");
            $roles = mysqli_fetch_all($roles_query, MYSQLI_ASSOC);
            
        } else {
            // Usuario no encontrado
            $general_msg = "<div class='alert alert-danger'>Usuario no encontrado.</div>";
        }
    }
    mysqli_stmt_close($stmt);
}
?>

<div class="container my-5">
    <h2 class="mb-4 text-academia-dark">⚙️ Modificar Usuario: <?php echo htmlspecialchars($username); ?></h2>

    <div class="card shadow" style="max-width: 500px; margin: 0 auto;">
        <div class="card-body">
            
            <?php echo $general_msg; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $user_id; ?>" method="post">
                
                <input type="hidden" name="id" value="<?php echo $user_id; ?>">

                <div class="form-group">
                    <label>Nombre de Usuario</label>
                    <input type="text" name="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" 
                           value="<?php echo htmlspecialchars($username); ?>" required>
                    <span class="invalid-feedback"><?php echo $username_err; ?></span>
                </div>
                
                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" 
                           value="<?php echo htmlspecialchars($email); ?>" required>
                    <span class="invalid-feedback"><?php echo $email_err; ?></span>
                </div>
                
                <div class="form-group">
                    <label>Asignar Rol</label>
                    <select name="role_id" class="form-control" required>
                        <option value="">Seleccione un Rol</option>
                        <?php foreach ($roles as $role_row): ?>
                            <option value="<?php echo $role_row['id']; ?>" 
                                <?php echo ($role_row['id'] == $role_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($role_row['role_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nueva Contraseña (Dejar en blanco para NO cambiar)</label>
                    <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" 
                           placeholder="Mínimo 6 caracteres">
                    <span class="invalid-feedback"><?php echo $password_err; ?></span>
                </div>

                <div class="form-group text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-block">Guardar Cambios</button>
                    <a href="ver_usuarios" class="btn btn-secondary btn-block mt-2">Cancelar y Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
mysqli_close($link);
require_once '../../includes/_footer.php'; 
?>