<?php
require_once 'funciones.php';

ensureSession();

$imagenes = getRandomImages('uploads', 2);
?>
<div class="lateral-container">
    <?php foreach ($imagenes as $img): ?>
        <div class="section-container">
            <img src="uploads/<?php echo htmlspecialchars($img); ?>" alt="Imagen aleatoria" class="img-fixed">
        </div>
    <?php endforeach; ?>
</div>
