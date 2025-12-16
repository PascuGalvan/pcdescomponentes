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
      <h2 class="mt-4 text-primary">Política de Devoluciones</h2>
      <p>Aceptamos devoluciones en el plazo de 24 a 72 horas desde la recepción del pedido.</p>
      <p>Los gastos de devolución correrán a cargo del comprador, salvo en casos de productos defectuosos o errores en el envío.</p>
      <p>La garantía de nuestros productos es de 2 años. Consulta nuestros términos y condiciones para más información.</p>
    </div>
    
    <div class="col-md-2 d-none d-md-block">
      <?php include 'seccion_derecha.php'; ?>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
