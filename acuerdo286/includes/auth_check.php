<?php
/**
 * auth_check.php
 * Archivo de verificación de autenticación.
 * * Se incluye al comienzo de cualquier página protegida.
 * - Inicia la sesión de PHP.
 * - Verifica si el usuario ha iniciado sesión.
 * - Si no está autenticado, lo redirige a la página de login.
 */

// 1. Iniciar la sesión de PHP si aún no se ha iniciado
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Verificar si el ID de usuario está establecido en la sesión
// Se asume que 'user_id' se establece durante un inicio de sesión exitoso.
if (!isset($_SESSION['user_id'])) {
    // 3. Si no hay sesión, redirigir al usuario a la página de login (o índice)
    
    // Necesitamos la ubicación de la página de login. 
    // Usamos el header Location para la redirección.
    // Asumimos que la página de login es 'index.php' y está en la raíz.
    
    // NOTA: Esta ruta ('/index.php') puede necesitar ajustarse si tu archivo de login
    // se encuentra en otra ubicación, o si tu servidor lo requiere.
    header('Location: /index.php');
    exit();
}

// Si la ejecución llega a este punto, el usuario está autenticado.

// Opcional: Si necesitas que el dashboard.php tenga el mismo nivel que index.php, 
// puedes redirigir aquí si el usuario está logueado pero intenta acceder a index.php
// Sin embargo, para auth_check, la función principal es solo proteger la página.

?>
