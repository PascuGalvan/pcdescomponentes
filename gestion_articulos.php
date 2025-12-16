<?php

require_once 'funciones.php';
require_once 'database.php';
require_once 'Articulo.php';
require_once 'Categorias.php';

ensureSession();

$user = getCurrentUser();
if (!$user || ($user['rol'] !== 'compras' && $user['rol'] !== 'administracion')) {
    redirectTo('index.php');
}


$modo = "crear";  
$codigo      = "";
$nombre      = "";
$descripcion = "";
$categoria   = "";
$precio      = "";
$descuento   = 0;
$activo      = 1;
$rutaImagen  = "";
$mensaje     = "";
$errores     = [];

// No se ha implementado la acción borrar pues podria ser un error fatal para la bbdd, lineas y pedidos
if (isset($_GET['accion']) && $_GET['accion'] === 'editar' && isset($_GET['codigo'])) {
    $codigoEditar = trim($_GET['codigo']);
    $stmtEdit = $pdo->prepare("SELECT * FROM articulos WHERE codigo = :codigo");
    $stmtEdit->execute(['codigo' => $codigoEditar]);
    $articuloEditar = $stmtEdit->fetch(PDO::FETCH_ASSOC);
    if ($articuloEditar) {
        $modo        = "editar";
        $codigo      = $articuloEditar['codigo'];
        $nombre      = $articuloEditar['nombre'];
        $descripcion = $articuloEditar['descripcion'];
        $categoria   = $articuloEditar['categoria'];
        $precio      = $articuloEditar['precio'];
        $descuento   = $articuloEditar['descuento'];
        $activo      = $articuloEditar['activo'];
        $rutaImagen  = $articuloEditar['imagen'];
    } else {
        $mensaje = "Artículo no encontrado para edición.";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $modoForm = $_POST['modo'] ?? 'crear';

   
    $codigo      = trim($_POST['codigo'] ?? '');
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $categoria   = trim($_POST['categoria'] ?? '');
    $precio      = trim($_POST['precio'] ?? '');
    $descuento   = trim($_POST['descuento'] ?? 0);
    $activo      = isset($_POST['activo']) ? 1 : 0;

    // Validaciones básicas
    if (!preg_match('/^ART\d{4}$/', $codigo)) {
        $errores[] = "El código debe tener el formato ARTxxxx (4 dígitos).";
    } else {
        if ($modoForm === 'crear') {
            // Verificar duplicado solo en modo creación
            $stmtC = $pdo->prepare('SELECT 1 FROM articulos WHERE codigo = :c');
            $stmtC->execute(['c' => $codigo]);
            if ($stmtC->fetch()) {
                $errores[] = "Ya existe un artículo con el código $codigo.";
            }
        }
    }
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio.";
    }
    if (!is_numeric($precio)) {
        $errores[] = "El precio debe ser un número.";
    }
    if (!is_numeric($descuento)) {
        $errores[] = "El descuento debe ser un número.";
    }

    // Subida de imagen (opcional)
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['imagen']['tmp_name'];
            $nombreFich = basename($_FILES['imagen']['name']);
            $destino = 'uploads/' . $nombreFich;
            if (move_uploaded_file($tmpName, $destino)) {
                $rutaImagen = $destino;
            } else {
                $errores[] = "Error al subir la imagen.";
            }
        } else {
            $errores[] = "Error al subir la imagen (código " . $_FILES['imagen']['error'] . ")";
        }
    }

    if (empty($errores)) {
        // Crear objeto Articulo
        $articuloObj = new Articulo(
            $codigo,
            $nombre,
            $descripcion,
            $categoria === '' ? null : $categoria,
            (float)$precio,
            (int)$descuento,
            $rutaImagen,  
            $activo
        );
        if ($modoForm === 'crear') {
            try {
                $articuloObj->insertar($pdo);
                $mensaje = "Artículo $codigo creado correctamente.";
                
                $codigo = Articulo::getNextCodigo($pdo);
                
                $nombre = "";
                $descripcion = "";
                $categoria = "";
                $precio = "";
                $descuento = 0;
                $activo = 1;
                $rutaImagen = "";
            } catch (Exception $e) {
                $errores[] = $e->getMessage();
            }
        } else { 
            
            try {
                $stmtUpd = $pdo->prepare('
                    UPDATE articulos 
                    SET nombre = :nombre,
                        descripcion = :descripcion,
                        categoria = :categoria,
                        precio = :precio,
                        descuento = :descuento,
                        imagen = :imagen,
                        activo = :activo
                    WHERE codigo = :codigo
                ');
                $stmtUpd->execute([
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'categoria' => ($categoria === '' ? null : $categoria),
                    'precio' => (float)$precio,
                    'descuento' => (int)$descuento,
                    'imagen' => $rutaImagen,
                    'activo' => $activo,
                    'codigo' => $codigo
                ]);
                $mensaje = "Artículo $codigo actualizado correctamente.";
                
                $modo = "crear";
                
                $codigo = Articulo::getNextCodigo($pdo);
                $nombre = "";
                $descripcion = "";
                $categoria = "";
                $precio = "";
                $descuento = 0;
                $activo = 1;
                $rutaImagen = "";
            } catch (Exception $e) {
                $errores[] = $e->getMessage();
            }
        }
    }
}


$stmtArt = $pdo->query('SELECT * FROM articulos ORDER BY codigo');
$articulos = $stmtArt->fetchAll(PDO::FETCH_ASSOC);


$listaCategorias = Categorias::getAll($pdo);


include 'header.php';
?>
<div class="container my-4">
    <h2>Gestionar Artículos</h2>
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

 
    <h3><?php echo ($modo === 'editar') ? 'Editar Artículo' : 'Crear Artículo'; ?></h3>
    <form action="gestion_articulos.php<?php echo ($modo === 'editar') ? '?accion=editar&codigo=' . urlencode($codigo) : ''; ?>" method="post" enctype="multipart/form-data">
      
        <?php if ($modo === 'editar'): ?>
            <input type="hidden" name="modo" value="editar">
        <?php endif; ?>
        <div class="row mb-3">
           
            <div class="col-md-4">
                <label for="codigo" class="form-label">Código (ARTxxxx)</label>
                <input type="text" name="codigo" id="codigo" class="form-control" value="<?= htmlspecialchars($codigo) ?>" required <?php echo ($modo === 'editar') ? 'readonly' : ''; ?>>
            </div>
            <div class="col-md-8">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" value="<?= htmlspecialchars($nombre) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            
            <div class="col-md-6">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea name="descripcion" id="descripcion" class="form-control" rows="4"><?= htmlspecialchars($descripcion) ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="categoria" class="form-label">Categoría</label>
                <select name="categoria" id="categoria" class="form-select">
                    <option value="">(Sin categoría)</option>
                    <?php foreach ($listaCategorias as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['codigo']) ?>" <?= ($cat['codigo'] == $categoria ? 'selected' : '') ?>>
                            <?= htmlspecialchars($cat['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="precio" class="form-label mt-3">Precio</label>
                <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="<?= htmlspecialchars($precio) ?>" required>

                <label for="descuento" class="form-label mt-3">Descuento (%)</label>
                <input type="number" name="descuento" id="descuento" class="form-control" value="<?= htmlspecialchars($descuento) ?>">
            </div>
        </div>
        <div class="row mb-3">
           
            <div class="col-md-6">
                <label for="imagen" class="form-label">Imagen (archivo)</label>
                <input type="file" name="imagen" id="imagen" class="form-control">
                <small class="text-muted">Se subirá a la carpeta "uploads/"</small>
                <?php if (!empty($rutaImagen)): ?>
                    <div class="mt-2">
                        <img src="<?= htmlspecialchars($rutaImagen) ?>" alt="Imagen del artículo" style="max-width: 80%; height: auto; border: 1px solid #ccc; padding: 5px;">
                    </div>
                <?php endif; ?>
            </div>
           
            <div class="col-md-6 d-flex align-items-center mt-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="activo" id="activo" <?= $activo ? 'checked' : '' ?>>
                    <label class="form-check-label" for="activo">Artículo activo</label>
                </div>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><?php echo ($modo === 'editar') ? 'Modificación' : 'Alta/Modificación'; ?></button>
            <button type="reset" class="btn btn-secondary" onclick="window.location.href='gestion_articulos.php';">Reset</button>
        </div>
    </form>

    <hr>

   
    <h3>Listado de Artículos</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articulos as $a): ?>
                <tr>
                    <td>
                        <?php if (!empty($a['imagen'])): ?>
                            <img src="<?= htmlspecialchars($a['imagen']) ?>" alt="Miniatura" style="width:50px; height:50px; object-fit:cover;">
                        <?php else: ?>
                            <span>Sin imagen</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($a['codigo']) ?></td>
                    <td><?= htmlspecialchars($a['nombre']) ?></td>
                    <td><?= number_format($a['precio'], 2) ?> €</td>
                    <td><?= $a['activo'] ? 'Sí' : 'No' ?></td>
                    <td>
                        <a href="gestion_articulos.php?accion=editar&codigo=<?= urlencode($a['codigo']) ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="gestion_articulos.php?accion=borrar&codigo=<?= urlencode($a['codigo']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de borrar este artículo? Esto puede afectar a pedidos existentes.');">Borrar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include 'footer.php'; ?>
