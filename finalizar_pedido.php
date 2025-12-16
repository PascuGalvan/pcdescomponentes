<?php
require_once 'funciones.php';
ensureSession();
require_once 'database.php';


$user = getCurrentUser();
if (!$user) {
    header('Location: cesta.php');
    exit;
}


$stmt = $pdo->prepare('
    SELECT * 
    FROM pedidos
    WHERE codUsuario = :u
      AND estado = "sinfinalizar"
    LIMIT 1
');
$stmt->execute(['u' => $user['dni']]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    header('Location: cesta.php');
    exit;
}

$idPedido = $pedido['idPedido'];
$total = $pedido['total']; 

$mensajeExito = "";
$mensajeError = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['forma_pago'])) {
        $mensajeError = "Debes seleccionar una forma de pago.";
    } else {
        $forma = $_POST['forma_pago'];
        if ($forma === 'paypal' || $forma === 'bizum') {
            $stmtUp = $pdo->prepare('UPDATE pedidos SET estado = "pagado" WHERE idPedido = :id');
            $stmtUp->execute(['id' => $idPedido]);
            $mensajeExito = "¡Pago completado con éxito mediante $forma!";
        } elseif ($forma === 'transferencia') {
            $stmtUp = $pdo->prepare('UPDATE pedidos SET estado = "pagado" WHERE idPedido = :id');
            $stmtUp->execute(['id' => $idPedido]);
            $mensajeExito = "Hemos recibido tu justificante de pago. Pedido completado.";
        } elseif ($forma === 'tarjeta') {
            $stripeSecretKey = getenv('STRIPE_SECRET_KEY') ?: 'sk_test_YOUR_TEST_KEY_HERE';
            if ($stripeSecretKey === 'sk_test_YOUR_TEST_KEY_HERE') {
                $mensajeError = "Configura la clave secreta de Stripe en las variables de entorno.";
            } else {
                require_once __DIR__ . '/stripe/vendor/autoload.php';
                \Stripe\Stripe::setApiKey($stripeSecretKey);
                $montoCentavos = (int)($total * 100);
                $YOUR_DOMAIN = 'http://pcdescomponentes.free.nf';
                try {
                    $checkout_session = \Stripe\Checkout\Session::create([
                        'payment_method_types' => ['card'],
                        'line_items' => [[
                            'price_data' => [
                                'currency' => 'eur',
                                'product_data' => [
                                    'name' => "Pedido #$idPedido",
                                ],
                                'unit_amount' => $montoCentavos,
                            ],
                            'quantity' => 1,
                        ]],
                        'mode' => 'payment',
                        'success_url' => $YOUR_DOMAIN . '/finalizar_pedido.php?success=1&id=' . $idPedido,
                        'cancel_url'  => $YOUR_DOMAIN . '/finalizar_pedido.php?cancel=1&id=' . $idPedido,
                    ]);
                    header('Location: ' . $checkout_session->url);
                    exit;
                } catch (\Stripe\Exception\ApiErrorException $e) {
                    $mensajeError = "Error al conectar con Stripe: " . $e->getMessage();
                }
            }
        }
    }
}

if (isset($_GET['success']) && $_GET['success'] == 1 && isset($_GET['id'])) {
    $stmt = $pdo->prepare('UPDATE pedidos SET estado = "pagado" WHERE idPedido = :id');
    $stmt->execute(['id' => $_GET['id']]);
    $mensajeExito = "¡Stripe ha confirmado tu pago con éxito!";
}
if (isset($_GET['cancel'])) {
    $mensajeError = "Se canceló el proceso de pago en Stripe.";
}

include 'header.php';
?>
<div class="container my-4">
    <h2>Finalizar Pedido</h2>
    <p><strong>Pedido #<?= htmlspecialchars($idPedido) ?></strong></p>
    <p><strong>Total:</strong> <?= number_format($total, 2) ?> €</p>

    <?php if ($mensajeExito): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensajeExito) ?></div>
        <a href="pedidos.php" class="btn btn-success w-100 mt-2">Ver pedidos</a>
    <?php elseif ($mensajeError): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($mensajeError) ?></div>
    <?php endif; ?>

    <?php if (!$mensajeExito): ?>
    <form action="finalizar_pedido.php" method="post">
        <!-- Opciones de pago -->
        <h4>Selecciona el método de pago</h4>
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>PayPal</h5>
                        <img src="images/paypal-48.png" alt="PayPal" width="100">
                        <p class="small text-muted">Paga con tu cuenta de PayPal</p>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="forma_pago" value="paypal" id="paypalRadio">
                            <label class="form-check-label" for="paypalRadio">Seleccionar</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Tarjeta (Stripe)</h5>
                        <img src="images/visa-48.png" width="100" alt="">
                        <img src="images/mastercard-48.png" width="100" alt="">
                        <img src="images/amex-48.png" width="100" alt="">
                        <p class="small text-muted">Checkout con Stripe</p>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="forma_pago" value="tarjeta" id="tarjetaRadio">
                            <label class="form-check-label" for="tarjetaRadio">Seleccionar</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Bizum</h5>
                        <img src="images/bizum-48.png" width="100" alt="">
                        <p class="small text-muted">Pago inmediato (simulado)</p>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="forma_pago" value="bizum" id="bizumRadio">
                            <label class="form-check-label" for="bizumRadio">Seleccionar</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Transferencia</h5>
                        <img src="images/banco.png" width="100" alt="">
                        <p class="small text-muted">Te daremos datos bancarios</p>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="forma_pago" value="transferencia" id="transferRadio">
                            <label class="form-check-label" for="transferRadio">Seleccionar</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-3">Pagar</button>
    </form>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
