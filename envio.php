<?php
require_once 'funciones.php';
ensureSession();
include 'header.php';
?>
<div class="container-fluid">
    <div class="row">
       
        <div class="col-md-2 d-none d-md-block">
            <?php include 'seccion_izquierda.php'; ?>
        </div>
     
        <div class="col-md-8 main-content">
            <h2 class="mt-4 text-primary">Envío</h2>
            <p>Ofrecemos envío nacional en un plazo de 24 a 48 horas mediante mensajería urgente.</p>
            <p><strong>Costos de envío:</strong></p>
            <ul>
                <li><strong>Seur:</strong> 5,95 €</li>
                <li><strong>MRW:</strong> 6,95 €</li>
                <li><strong>Correos:</strong> 4,95 €</li>
            </ul>
            <p>También tienes la opción de recoger tu pedido en tienda sin coste adicional.</p>
        </div>
        
        <div class="col-md-2 d-none d-md-block">
            <?php include 'seccion_derecha.php'; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
