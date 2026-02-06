<?php
$host = '65.99.248.156';      // o la IP del servidor
$usuario = 'gaussjo1_Doom5566';
$contrasena = 'Adminroot**2025b';
$basedatos = 'gaussjo1_aplicategauss';

// Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $basedatos);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
echo "Conexión exitosa a la base de datos MySQL.";
$conn->close();
?>
