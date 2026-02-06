<?php 
require_once '../../includes/_header.php';
// Verificar si el usuario no es de tipo 'escolarizado', redirigir
if($_SESSION["role"] != "escolarizado"){
    header("location: logout.php");
    exit;
}
?>

<div class="container mt-5">
    <div class="alert alert-info" role="alert">
        <h4>¡Bienvenido, usuario escolarizado! 🎒</h4>
        <p>Este es el panel para el rol de **escolarizado**. Accede a tus horarios y calificaciones.</p>
    </div>
</div>

<?php require_once '../../includes/_footer.php'; ?>