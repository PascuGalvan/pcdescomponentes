<?php
// procesar_pedidos.php
require_once 'funciones.php';
ensureSession();
require 'database.php';

$user = getCurrentUser();
if (!$user || ($user['rol'] !== 'almacen' && $user['rol'] !== 'administracion')) {
    redirectTo('index.php');
}


$estadoFiltro = $_GET['estado'] ?? '';
$busquedaCliente = $_GET['busqueda'] ?? '';


$sql = "SELECT p.*, u.nombre AS clienteNombre, u.email AS clienteEmail
        FROM pedidos p
        JOIN usuarios u ON p.codUsuario = u.dni
        WHERE 1=1";
$params = [];


if (!empty($estadoFiltro)) {
    $sql .= " AND p.estado = :estado";
    $params['estado'] = $estadoFiltro;
}

if (!empty($busquedaCliente)) {
    $sql .= " AND (u.nombre LIKE :busqueda OR u.email LIKE :busqueda)";
    $params['busqueda'] = '%' . $busquedaCliente . '%';
}

$sql .= " ORDER BY p.fecha DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);


$estadoEstilos = [
    'sinfinalizar' => 'background-color: #ffffff; color: #000000; padding: 3px 8px; border-radius: 4px;',
    'pagado'       => 'background-color: #28a745; color: #ffffff; padding: 3px 8px; border-radius: 4px;',
    'procesando'   => 'background-color: #007bff; color: #ffffff; padding: 3px 8px; border-radius: 4px;',
    'enviado'      => 'background-color: #dc3545; color: #ffffff; padding: 3px 8px; border-radius: 4px;'
];

include 'header.php';
?>
<div class="container my-4">
    <h3>Procesar Pedidos</h3>
    
    <form method="get" action="procesar_pedidos.php" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="sinfinalizar" <?= ($estadoFiltro === 'sinfinalizar') ? 'selected' : '' ?>>Sin Finalizar</option>
                    <option value="pagado" <?= ($estadoFiltro === 'pagado') ? 'selected' : '' ?>>Pagado</option>
                    <option value="procesando" <?= ($estadoFiltro === 'procesando') ? 'selected' : '' ?>>Procesando</option>
                    <option value="enviado" <?= ($estadoFiltro === 'enviado') ? 'selected' : '' ?>>Enviado</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="busqueda" value="<?= htmlspecialchars($busquedaCliente) ?>" placeholder="Buscar por cliente (nombre o email)" class="form-control">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </div>
    </form>

    <?php if (empty($pedidos)): ?>
        <p>No hay pedidos para mostrar.</p>
    <?php else: ?>
        <?php foreach ($pedidos as $pedido): ?>
            <div class="mb-3 border p-3 rounded">
                <div class="row">
                    <div class="col-md-8">
                        <p><strong>ID Pedido:</strong> <?= htmlspecialchars($pedido['idPedido']) ?></p>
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
                        <p><strong>Agencia:</strong> <?= htmlspecialchars($pedido['agencia'] ?? '-') ?></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Cliente:</strong> <?= htmlspecialchars($pedido['clienteNombre']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($pedido['clienteEmail']) ?></p>
                    </div>
                </div>
                
                <form action="procesar_pedidos.php" method="post" class="d-flex gap-2">
                    <input type="hidden" name="idPedido" value="<?= (int)$pedido['idPedido'] ?>">
                    <select name="nuevoEstado" class="form-select form-select-sm" style="width:auto;">
                        <option value="procesando">Procesando</option>
                        <option value="enviado">Enviado</option>
                    </select>
                    <button type="submit" class="btn btn-success btn-sm">Actualizar</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
