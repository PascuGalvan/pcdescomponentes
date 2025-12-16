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
      <h3 class="mt-4 text-primary">Franquicias</h3>
      <p>¿Te gustaría formar parte de nuestra red de franquicias? En <strong>PCDESCOMPONENTES</strong> ofrecemos un modelo de negocio sólido, con soporte integral y formación continua para emprendedores apasionados.</p>
      <p>Contáctanos para obtener más información.</p>
      <p><strong>Teléfono:</strong> 666 111 222</p>
      <p><strong>Email:</strong> franquicias@pcdescomponentes.com</p>
    </div>
    
    <div class="col-md-2 d-none d-md-block">
      <?php include 'seccion_derecha.php'; ?>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
