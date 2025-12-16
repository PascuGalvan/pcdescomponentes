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
      <h2 class="mt-4 text-primary">Contacto</h2>
      <p>Si tienes dudas o necesitas información, contáctanos:</p>
      <p><strong>Teléfono Atención al Cliente:</strong> 666 111 222</p>
      <p><strong>Soporte Técnico:</strong> 666 111 223</p>
      <p><strong>Email:</strong> info@pcdescomponentes.com</p>
      <p>Síguenos en nuestras redes sociales para estar al día con nuestras novedades.</p>
    </div>
    
    <div class="col-md-2 d-none d-md-block">
      <?php include 'seccion_derecha.php'; ?>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
