<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'gaussjo1_admin286'); // Cambiar por tu usuario de la DB
define('DB_PASSWORD', 'ClaiM//2025z');     // Cambiar por tu contraseña de la DB
define('DB_NAME', 'gaussjo1_acuerdo286');  // Nombre de la DB

// Conexión a la base de datos
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar la conexión
if($link === false){
    die("ERROR: No se pudo conectar a la base de datos. " . mysqli_connect_error());
}

// ***************************************************************
// *** AÑADIR ESTO: FORZAR UTF-8 DESPUÉS DE LA CONEXIÓN ***
// ***************************************************************
if (!mysqli_set_charset($link, "utf8mb4")) {
    // utf8mb4 es preferido; si falla, usar utf8
    mysqli_set_charset($link, "utf8"); 
}
// ***************************************************************
?>