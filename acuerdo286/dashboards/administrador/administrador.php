<?php 
require_once '../../includes/_header.php';
// Verificar si el usuario no es un administrador, redirigir
if($_SESSION["role"] != "administrador"){
    header("location: ../../logout");
    exit;
}
?>

<div class="container mt-5">
    <div class="alert alert-info" role="alert">
        <h4>¡Bienvenido, Administrador! 👋</h4>
        <p>Este es el panel principal para el rol de **Administrador**. Aquí puedes gestionar usuarios</p>
    </div>
</div>

<?php require_once '../../includes/_footer.php'; ?>