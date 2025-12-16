<?php

require_once 'funciones.php';
ensureSession();

$currentUser = getCurrentUser();
?>

<div class="bg-light p-3 mb-4">
    <h5>Inicia Sesión</h5>

    <?php if ($currentUser): ?>
        <p>Bienvenido, <?= htmlspecialchars($currentUser['nombre']) ?></p>
        <?php
            
            if (!empty($currentUser['ultima_fecha_acceso'])) {
                echo "<p><strong>Última conexión:</strong> " . htmlspecialchars($currentUser['ultima_fecha_acceso']) . "</p>";
            }
            
            $rol = $currentUser['rol'] ?? '';
            if (in_array($rol, ['administracion', 'compras', 'almacen'])) {
                echo "<p class='text-primary fw-bold'>Gestor " . htmlspecialchars($rol) . "</p>";
            }
        ?>

        <?php if ($rol === 'administracion'): ?>
            
            <a href="admin_dashboard.php" class="btn btn-dark btn-sm w-100 mb-2">
                Dashboard Administrador
            </a>
        <?php elseif ($rol === 'compras'): ?>
            <a href="gestion_articulos.php" class="btn btn-warning btn-sm w-100 mb-2">
                Gestion de Productos
            </a>
        <?php elseif ($rol === 'almacen'): ?>
            <a href="procesar_pedidos.php" class="btn btn-info btn-sm w-100 mb-2">
                Procesar Pedidos
            </a>
        <?php endif; ?>

       
        <a href="mi_cuenta.php" class="btn btn-primary btn-sm w-100 mb-2">Mi Cuenta</a>
        <a href="pedidos.php" class="btn btn-secondary btn-sm w-100 mb-2">Mis Pedidos</a>

        <form action="logout.php" method="post">
            <button type="submit" class="btn btn-danger btn-sm w-100">
                Cerrar Sesión
            </button>
        </form>
    <?php else: ?>
        
        <form action="procesar_login.php" method="post">
            <div class="mb-2">
                <input type="text" name="email" placeholder="Email" class="form-control">
            </div>
            <div class="mb-2">
                <input type="password" name="password" placeholder="Contraseña" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary btn-sm w-100">
                Iniciar Sesión
            </button>
        </form>
        <p class="mt-2">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
    <?php endif; ?>
</div>
