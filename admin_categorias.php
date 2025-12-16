<?php

require_once 'funciones.php';
require_once 'database.php';
ensureSession();

$user = getCurrentUser();
if (!$user || $user['rol'] !== 'administracion') {
    redirectTo('index.php');
}

$mensaje = "";
$errores = [];
$accion = $_GET['accion'] ?? null;
$codigo = $_GET['codigo'] ?? null;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accionForm = $_POST['accion'] ?? null;
    if ($accionForm === 'editar') {
        $codigoEdit = trim($_POST['codigo'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $activo = isset($_POST['activo']) ? 1 : 0;
        if (empty($nombre)) {
            $errores[] = "El nombre es obligatorio.";
        }
        if (empty($errores)) {
            $stmt = $pdo->prepare("UPDATE categorias SET nombre = :nombre, activo = :activo WHERE codigo = :codigo");
            if ($stmt->execute(['nombre' => $nombre, 'activo' => $activo, 'codigo' => $codigoEdit])) {
                $mensaje = "Categoría actualizada correctamente.";
            }
        }
    } elseif ($accionForm === 'crear') {
        $codigoNuevo = trim($_POST['codigo'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        if (empty($codigoNuevo) || empty($nombre)) {
            $errores[] = "Código y nombre son obligatorios.";
        } else {
            $stmtDup = $pdo->prepare("SELECT 1 FROM categorias WHERE codigo = :c");
            $stmtDup->execute(['c' => $codigoNuevo]);
            if ($stmtDup->fetch()) {
                $errores[] = "Ya existe una categoría con ese código.";
            }
        }
        if (empty($errores)) {
            $stmt = $pdo->prepare("INSERT INTO categorias (codigo, nombre, activo) VALUES (:codigo, :nombre, 1)");
            if ($stmt->execute(['codigo' => $codigoNuevo, 'nombre' => $nombre])) {
                $mensaje = "Categoría creada correctamente.";
            }
        }
    }
}


$stmt = $pdo->query("SELECT * FROM categorias ORDER BY codigo, nombre");
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>
<div class="container my-4">
    <h2>Gestionar Categorías</h2>
    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>
    <?php if ($errores): ?>
        <div class="alert alert-danger">
            <?php foreach ($errores as $err): ?>
                <p><?= htmlspecialchars($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

   
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría Padre</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $cat): ?>
                <tr>
                    <td><?= htmlspecialchars($cat['codigo']) ?></td>
                    <td><?= htmlspecialchars($cat['nombre']) ?></td>
                    <td><?= htmlspecialchars($cat['codCategoriaPadre'] ?? '-') ?></td>
                    <td><?= $cat['activo'] ? 'Sí' : 'No' ?></td>
                    <td>
                        <a href="admin_categorias.php?accion=editar&codigo=<?= urlencode($cat['codigo']) ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="admin_categorias.php?accion=borrar&codigo=<?= urlencode($cat['codigo']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de borrar esta categoría?');">Borrar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    
    <h3>Modificar Categoría</h3>
    <form method="get" action="admin_categorias.php" class="mb-3">
        <div class="mb-2">
            <label for="categoriaSelect" class="form-label">Seleccione la Categoría</label>
            <select name="codigo" id="categoriaSelect" class="form-select" onchange="this.form.submit()">
                <option value="">-- Seleccione --</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= htmlspecialchars($cat['codigo']) ?>" <?= (isset($_GET['codigo']) && $_GET['codigo'] == $cat['codigo']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['codigo'] . " - " . $cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
    <?php
    if (isset($_GET['codigo']) && !empty($_GET['codigo'])) {
        $stmtE = $pdo->prepare("SELECT * FROM categorias WHERE codigo = :codigo");
        $stmtE->execute(['codigo' => $_GET['codigo']]);
        $dato = $stmtE->fetch(PDO::FETCH_ASSOC);
        if ($dato) {
            ?>
            <form action="admin_categorias.php" method="post">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="codigo" value="<?= htmlspecialchars($dato['codigo']) ?>">
                <div class="mb-2">
                    <label for="nombre" class="form-label">Nuevo Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="<?= htmlspecialchars($dato['nombre']) ?>" required>
                </div>
                <div class="form-check mb-2">
                    <input type="checkbox" name="activo" id="activo" class="form-check-input" <?= $dato['activo'] ? 'checked' : '' ?>>
                    <label for="activo" class="form-check-label">Activo</label>
                </div>
                <button type="submit" class="btn btn-success">Modificar</button>
            </form>
            <?php
        } else {
            echo "<p>Categoría no encontrada.</p>";
        }
    } else {
        echo "<p>Seleccione una categoría para modificar.</p>";
    }
    ?>

    <hr>

    
    <h3>Agregar Nueva Categoría</h3>
    <form action="admin_categorias.php" method="post">
        <div class="mb-2">
            <label for="nuevoCodigo" class="form-label">Código</label>
            <input type="number" name="codigo" id="nuevoCodigo" class="form-control" required>
        </div>
        <div class="mb-2">
            <label for="nuevoNombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nuevoNombre" class="form-control" required>
        </div>
        <input type="hidden" name="accion" value="crear">
        <button type="submit" class="btn btn-primary">Alta</button>
    </form>
</div>
<?php include 'footer.php'; ?>
