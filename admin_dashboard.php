<?php

require_once 'funciones.php';
require_once 'database.php';
ensureSession();

$user = getCurrentUser();
if (!$user || $user['rol'] !== 'administracion') {
    redirectTo('index.php');
}

include 'header.php';
?>
<div class="container my-4">
    <h2>Dashboard Administrador</h2>
    <ul class="list-group">
        <li class="list-group-item"><a href="admin_usuarios.php">Gestionar Usuarios</a></li>
        <li class="list-group-item"><a href="admin_categorias.php">Gestionar Categorías</a></li>
        <li class="list-group-item"><a href="gestion_articulos.php">Gestionar Artículos</a></li>
        <li class="list-group-item"><a href="procesar_pedidos.php">Procesar Pedidos</a></li>
        <li class="list-group-item"><a href="admin_informes.php">Informes</a></li>
    </ul>
</div>
<?php include 'footer.php'; ?>
