<?php
require_once 'funciones.php';
ensureSession();
require 'database.php';


if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit("Debes iniciar sesión para acceder a tus pedidos.");
}

$stmt_pedidos = $pdo->prepare('
    SELECT * 
    FROM pedidos 
    WHERE codUsuario = :codUsuario 
');
$stmt_pedidos->execute(['codUsuario' => $_SESSION['user']['dni']]);
$pedidos = $stmt_pedidos->fetchAll(PDO::FETCH_ASSOC);


$estadoEstilos = [
    'sinfinalizar' => 'background-color: #ffffff; color: #000000; padding: 3px 8px; border-radius: 4px;',
    'pagado'       => 'background-color: #28a745; color: #ffffff; padding: 3px 8px; border-radius: 4px;',
    'procesando'   => 'background-color: #007bff; color: #ffffff; padding: 3px 8px; border-radius: 4px;',
    'enviado'      => 'background-color: #dc3545; color: #ffffff; padding: 3px 8px; border-radius: 4px;'
];

include 'header.php';
?>
<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-2 sidebar-left d-none d-md-block">
            <?php include 'seccion_categorias.php'; ?>
        </div>
       
        <div class="col-md-8 main-content">
            <h2 class="my-4">Mis Pedidos</h2>
            <?php if (empty($pedidos)): ?>
                <p>No tienes pedidos registrados.</p>
                <a href="index.php" class="btn btn-primary">Volver a la tienda</a>
            <?php else: ?>
                <?php foreach ($pedidos as $pedido): ?>
                    <div class="mb-4 border p-3 rounded">
                        <h4>Pedido ID: <?= htmlspecialchars($pedido['idPedido']) ?></h4>
                        <p><strong>Fecha:</strong> <?= htmlspecialchars($pedido['fecha']) ?></p>
                        <p><strong>Total:</strong> <?= number_format($pedido['total'], 2) ?> €</p>
                        <p>
                            <strong>Estado:</strong>
                            <?php 
                                $estado = strtolower($pedido['estado']);
                                $estilo = $estadoEstilos[$estado] ?? "";
                            ?>
                            <span style="<?= $estilo ?>"><?= ucfirst(htmlspecialchars($pedido['estado'])) ?></span>
                        </p>
                        <p>
                            <strong>Agencia de Envío:</strong>
                            <?= htmlspecialchars($pedido['agencia'] ?? '-') ?>
                        </p>
                        <?php
                        $stmt_productos = $pdo->prepare('
                            SELECT lp.codArticulo, lp.cantidad, lp.precio, a.nombre 
                            FROM lineapedido lp 
                            INNER JOIN articulos a ON lp.codArticulo = a.codigo 
                            WHERE lp.numPedido = :numPedido
                        ');
                        $stmt_productos->execute(['numPedido' => $pedido['idPedido']]);
                        $productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);
                        ?>
                        <?php if (empty($productos)): ?>
                            <p class="text-danger">No hay productos registrados para este pedido.</p>
                        <?php else: ?>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th>Unidades</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($productos as $producto): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($producto['nombre']) ?></td>
                                            <td><?= number_format($producto['precio'], 2) ?> €</td>
                                            <td><?= htmlspecialchars($producto['cantidad']) ?></td>
                                            <td><?= number_format($producto['precio'] * $producto['cantidad'], 2) ?> €</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
     
        <div class="col-md-2 sidebar-right d-none d-md-block">
            <?php include 'seccion_login.php'; ?>
            <?php include 'seccion_cesta.php'; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
