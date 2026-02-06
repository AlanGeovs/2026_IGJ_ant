<?php

require_once '../../includes/_header.php';
// Verificar si el usuario no es de tipo 'acuerdo286', redirigir
if($_SESSION["role"] != "acuerdo286"){
    header("location: logout");
    exit;
}
?>

<div class="container mt-5">
    <div class="alert alert-info" role="alert">
        <h4>¡Bienvenido, usuario de Acuerdo 286! 🎓</h4>
        <p>Este es el panel para el rol de **acuerdo286**. Aquí puedes acceder a los recursos para el control de los sustentantes del programa 286.</p>
    </div>
</div>

<?php require_once '../../includes/_footer.php'; ?>