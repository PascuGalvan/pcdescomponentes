<?php
require_once 'funciones.php';
ensureSession();
require_once 'database.php';

$user = getCurrentUser();
$numArticulos=0;
$sumaTotal=0;

if ($user) {
    
    $stmtPed = $pdo->prepare('
        SELECT * FROM pedidos
        WHERE codUsuario=:u
          AND estado="sinfinalizar"
        LIMIT 1
    ');
    $stmtPed->execute(['u'=>$user['dni']]);
    $pedidoBD = $stmtPed->fetch(PDO::FETCH_ASSOC);
    if ($pedidoBD) {
        $sumaTotal = $pedidoBD['total'];
        $idPedido  = $pedidoBD['idPedido'];

        $stmtSum = $pdo->prepare('
            SELECT SUM(cantidad) as totalCant
            FROM lineapedido
            WHERE numPedido=:np
        ');
        $stmtSum->execute(['np'=>$idPedido]);
        $numArticulos = (int)$stmtSum->fetchColumn();
    }
} else {
    // Sesión
    if(!empty($_SESSION['cesta'])){
        foreach($_SESSION['cesta'] as $cod=>$cant){
            $numArticulos += $cant;
            $stmtArt = $pdo->prepare('SELECT precio FROM articulos WHERE codigo=:c');
            $stmtArt->execute(['c'=>$cod]);
            $row = $stmtArt->fetch(PDO::FETCH_ASSOC);
            if($row){
                $sumaTotal += $row['precio']*$cant;
            }
        }
    }
}
?>
<div class="bg-light p-3 mb-4">
    <h5>Tu Cesta</h5>
    <?php if($numArticulos>0): ?>
        <p><strong>Artículos:</strong> <?= $numArticulos ?></p>
        <p><strong>Total:</strong> <?= number_format($sumaTotal,2) ?> €</p>
        <a href="cesta.php" class="btn btn-success w-100">Ver Cesta</a>
    <?php else: ?>
        <p>No tienes productos en tu cesta.</p>
    <?php endif; ?>
</div>
