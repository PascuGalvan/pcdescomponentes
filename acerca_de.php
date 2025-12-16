<?php
require_once 'funciones.php';
ensureSession();
include 'header.php';
?>
<div class="container-fluid">
  <div class="row">
    <!-- Columna Izquierda: Sección lateral -->
    <div class="col-md-2 d-none d-md-block">
      <?php include 'seccion_izquierda.php'; ?>
    </div>
    <!-- Columna Central: Contenido principal -->
    <div class="col-md-8 main-content">
      <h3 class="mt-4 text-primary">Quiénes Somos</h3>
      <p>Bienvenido a <strong>PCDESCOMPONENTES</strong>, tu tienda virtual de informática. Nos especializamos en ofrecer productos de alta calidad y tecnología de vanguardia.</p>
      <p><strong>PCDESCOMPONENTES, S.A.L</strong></p>
      <p>Polígono Tres Cantos, Parcela 22</p>
      <p>28013 Alcobendas (Madrid)</p>
      <p>CIF A-032145356</p>
    </div>
    <!-- Columna Derecha: Sección lateral -->
    <div class="col-md-2 d-none d-md-block">
      <?php include 'seccion_derecha.php'; ?>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
