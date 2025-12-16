<?php

require_once 'database.php';
require_once 'funciones.php';
ensureSession();

$user = getCurrentUser();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? null;
    $codigoArt = $_POST['codigo'] ?? null;

    
    if ($user) {
       
        $stmtPed = $pdo->prepare('
            SELECT * FROM pedidos
            WHERE codUsuario = :u 
              AND estado = "sinfinalizar"
            LIMIT 1
        ');
        $stmtPed->execute(['u' => $user['dni']]);
        $pedidoBD = $stmtPed->fetch(PDO::FETCH_ASSOC);
        if ($pedidoBD) {
            $idPedido = $pedidoBD['idPedido'];
            if ($accion === 'eliminar_articulo' && $codigoArt) {
                $stmtDel = $pdo->prepare('
                    DELETE FROM lineapedido
                    WHERE numPedido = :np
                      AND codArticulo = :ca
                ');
                $stmtDel->execute(['np' => $idPedido, 'ca' => $codigoArt]);
            } elseif ($accion === 'actualizar_cantidad' && $codigoArt) {
                $nuevaCant = (int)($_POST['cantidad'] ?? 1);
                if ($nuevaCant < 1) { $nuevaCant = 1; }
                $stmtUpd = $pdo->prepare('
                    UPDATE lineapedido
                    SET cantidad = :cnt
                    WHERE numPedido = :np
                      AND codArticulo = :ca
                ');
                $stmtUpd->execute([
                    'cnt' => $nuevaCant,
                    'np'  => $idPedido,
                    'ca'  => $codigoArt
                ]);
            } elseif ($accion === 'actualizar_envio') {
               
                $envio = $_POST['envio'] ?? null;
                
                $costosEnvio = [
                    'seur'    => 5.95,
                    'mrw'     => 6.95,
                    'correos' => 4.95
                ];
                if ($envio && isset($costosEnvio[$envio])) {
                    $envioCosto = $costosEnvio[$envio];
                    
                    $nuevoTotal = $pedidoBD['total'] + $envioCosto;
                    $stmtEnv = $pdo->prepare('
                        UPDATE pedidos
                        SET total = :total, agencia = :envio
                        WHERE idPedido = :id
                    ');
                    $stmtEnv->execute([
                        'total' => $nuevoTotal,
                        'envio' => $envio,
                        'id'    => $idPedido
                    ]);
                }
            }
            
            $stmtSum = $pdo->prepare('
                SELECT SUM(cantidad * precio) as t
                FROM lineapedido
                WHERE numPedido = :np
            ');
            $stmtSum->execute(['np' => $idPedido]);
            $totalCalc = $stmtSum->fetchColumn() ?? 0;
          
            if (!empty($pedidoBD['agencia'])) {
                $costosEnvio = [
                    'seur'    => 5.95,
                    'mrw'     => 6.95,
                    'correos' => 4.95
                ];
                $envioCosto = $costosEnvio[$pedidoBD['agencia']] ?? 0;
                $totalCalc += $envioCosto;
            }
           
            $stmtUpT = $pdo->prepare('
                UPDATE pedidos
                SET total = :total
                WHERE idPedido = :id
            ');
            $stmtUpT->execute([
                'total' => $totalCalc,
                'id'    => $idPedido
            ]);
        }
    } else {
        
        if ($accion && $codigoArt) {
            if ($accion === 'eliminar_articulo') {
                unset($_SESSION['cesta'][$codigoArt]);
            } elseif ($accion === 'actualizar_cantidad') {
                $nuevaCant = (int)($_POST['cantidad'] ?? 1);
                if ($nuevaCant < 1) { $nuevaCant = 1; }
                $_SESSION['cesta'][$codigoArt] = $nuevaCant;
            } elseif ($accion === 'actualizar_envio') {
                
                $envio = $_POST['envio'] ?? null;
                $costosEnvio = [
                    'seur'    => 5.95,
                    'mrw'     => 6.95,
                    'correos' => 4.95
                ];
                if ($envio && isset($costosEnvio[$envio])) {
                    $_SESSION['envio'] = [
                        'agencia' => $envio,
                        'costo' => $costosEnvio[$envio]
                    ];
                }
            }
        }
    }
    header('Location: cesta.php');
    exit;
}

include 'header.php';
?>
<div class="container-fluid">
    <div class="row">
       
        <div class="col-md-2 d-none d-md-block">
            
        </div>
        
        <div class="col-md-8 main-content">
            <?php
            if (!$user) {
                
                if (empty($_SESSION['cesta'])) {
                    echo '<p>No tienes productos en tu cesta.</p>';
                    echo '<a href="index.php" class="btn btn-primary">Volver a la tienda</a>';
                } else {
                    echo '<h2>Tu Cesta (Sesión)</h2>';
                    echo '<table class="table table-striped">';
                    echo '<thead><tr><th>Artículo</th><th>Cantidad</th><th></th></tr></thead>';
                    echo '<tbody>';
                    foreach ($_SESSION['cesta'] as $cod => $cant) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($cod) . '</td>';
                        echo '<td>
                            <form action="cesta.php" method="post" class="d-inline">
                                <input type="hidden" name="accion" value="actualizar_cantidad">
                                <input type="hidden" name="codigo" value="' . htmlspecialchars($cod) . '">
                                <input type="number" name="cantidad" value="' . $cant . '" min="1" style="width:60px;">
                                <button type="submit" class="btn btn-info btn-sm">Actualizar</button>
                            </form>
                        </td>';
                        echo '<td>
                            <form action="cesta.php" method="post" class="d-inline">
                                <input type="hidden" name="accion" value="eliminar_articulo">
                                <input type="hidden" name="codigo" value="' . htmlspecialchars($cod) . '">
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table>';
                    echo '<p class="alert alert-warning">Debes iniciar sesión para finalizar tu pedido.</p>';
                }
            } else {
                // Mostrar cesta del pedido en BD
                $stmtPed = $pdo->prepare('
                    SELECT * FROM pedidos
                    WHERE codUsuario = :u
                      AND estado = "sinfinalizar"
                    LIMIT 1
                ');
                $stmtPed->execute(['u' => $user['dni']]);
                $pedidoBD = $stmtPed->fetch(PDO::FETCH_ASSOC);
                if (!$pedidoBD) {
                    echo '<p>No tienes productos en tu cesta.</p>';
                    echo '<a href="index.php" class="btn btn-primary">Volver a la tienda</a>';
                } else {
                    $idPedido = $pedidoBD['idPedido'];
                    $total = $pedidoBD['total'];

                    $stmtLin = $pdo->prepare('
                        SELECT lp.*, a.nombre
                        FROM lineapedido lp
                        JOIN articulos a ON lp.codArticulo = a.codigo
                        WHERE lp.numPedido = :np
                    ');
                    $stmtLin->execute(['np' => $idPedido]);
                    $lineas = $stmtLin->fetchAll(PDO::FETCH_ASSOC);

                    if (!$lineas) {
                        echo '<p>No tienes productos en tu cesta.</p>';
                        echo '<a href="index.php" class="btn btn-primary">Volver</a>';
                    } else {
                        echo '<h2>Tu Cesta (Logueado)</h2>';
                        echo '<table class="table table-striped">';
                        echo '<thead><tr>
                                <th>Artículo</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <th>Subtotal</th>
                                <th></th>
                              </tr></thead><tbody>';
                        foreach ($lineas as $l) {
                            $subtotal = $l['precio'] * $l['cantidad'];
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($l['nombre']) . '</td>';
                            echo '<td>
                                <form action="cesta.php" method="post" class="d-inline">
                                    <input type="hidden" name="accion" value="actualizar_cantidad">
                                    <input type="hidden" name="codigo" value="' . htmlspecialchars($l['codArticulo']) . '">
                                    <input type="number" name="cantidad" value="' . $l['cantidad'] . '" min="1" style="width:60px;">
                                    <button type="submit" class="btn btn-info btn-sm">Actualizar</button>
                                </form>
                              </td>';
                            echo '<td>' . number_format($l['precio'], 2) . ' €</td>';
                            echo '<td>' . number_format($subtotal, 2) . ' €</td>';
                            echo '<td>
                                <form action="cesta.php" method="post" class="d-inline">
                                    <input type="hidden" name="accion" value="eliminar_articulo">
                                    <input type="hidden" name="codigo" value="' . htmlspecialchars($l['codArticulo']) . '">
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                              </td>';
                            echo '</tr>';
                        }
                        echo '<tr>
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td colspan="2"><strong>' . number_format($total, 2) . ' €</strong></td>
                          </tr>';
                        echo '</tbody></table>';
                        
                        // Formulario para actualizar el método de envío
                        ?>
                        <h4>Selecciona el método de envío</h4>
                        <form action="cesta.php" method="post" class="mb-3">
                            <input type="hidden" name="accion" value="actualizar_envio">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>Seur</h5>
                                          
                                            <p class="small text-muted">5,95 €</p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="envio" value="seur" id="envioSeur" data-cost="5.95" <?= (isset($pedidoBD['agencia']) && $pedidoBD['agencia'] === 'seur') ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="envioSeur">Seleccionar</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>MRW</h5>
                                           
                                            <p class="small text-muted">6,95 €</p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="envio" value="mrw" id="envioMrw" data-cost="6.95" <?= (isset($pedidoBD['agencia']) && $pedidoBD['agencia'] === 'mrw') ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="envioMrw">Seleccionar</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>Correos</h5>
                                           
                                            <p class="small text-muted">4,95 €</p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="envio" value="correos" id="envioCorreos" data-cost="4.95" <?= (isset($pedidoBD['agencia']) && $pedidoBD['agencia'] === 'correos') ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="envioCorreos">Seleccionar</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-secondary mt-2">Actualizar Envío</button>
                        </form>
                        <?php
                       
                        echo '<a href="finalizar_pedido.php" class="btn btn-success w-100">Finalizar Pedido</a>';
                    }
                }
            }
            ?>
        </div>
      
        <div class="col-md-2 d-none d-md-block">
            <?php include 'seccion_login.php'; ?>
            <?php include 'seccion_cesta.php'; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
