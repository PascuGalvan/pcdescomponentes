<?php

require_once 'database.php';
require_once 'funciones.php';
ensureSession();

$stmt = $pdo->prepare('
    SELECT * FROM categorias 
    WHERE codCategoriaPadre IS NULL 
      AND activo=1
');
$stmt->execute();
$cats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<form action="index.php" method="get" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" placeholder="Buscar artículos..." class="form-control">
        <button type="submit" class="btn btn-secondary">Buscar</button>
    </div>
</form>

<div class="accordion" id="catsAccordion">
    <?php foreach($cats as $index=>$cat): ?>
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading<?= $index ?>">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#collapse<?= $index ?>"
                        aria-expanded="false" aria-controls="collapse<?= $index ?>">
                    <?= htmlspecialchars($cat['nombre']) ?>
                </button>
            </h2>
            <div id="collapse<?= $index ?>" class="accordion-collapse collapse">
                <div class="accordion-body">
                    <ul class="list-unstyled">
                        <li>
                            <a href="index.php?categoria=<?= urlencode($cat['codigo']) ?>&sub=Todo">
                                Mostrar Todo
                            </a>
                        </li>
                        <?php
                        $stmtSub = $pdo->prepare('
                            SELECT * FROM categorias
                            WHERE codCategoriaPadre=:padre
                              AND activo=1
                        ');
                        $stmtSub->execute(['padre'=>$cat['codigo']]);
                        $subs = $stmtSub->fetchAll(PDO::FETCH_ASSOC);

                        foreach($subs as $s): ?>
                            <li>
                                <a href="index.php?categoria=<?= urlencode($cat['codigo']) ?>&sub=<?= urlencode($s['codigo']) ?>">
                                    <?= htmlspecialchars($s['nombre']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
