<?php 
require_once 'funciones.php';
ensureSession();
require_once 'database.php';

$user = getCurrentUser();
$mensaje = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'add_to_cart') {
    $codigoArticulo = $_POST['codigo'] ?? null;
    if ($codigoArticulo) {
        if ($user) {
            insertarLineaPedido($pdo, $user['dni'], $codigoArticulo, 1);
        } else {
            if (!isset($_SESSION['cesta'])) {
                $_SESSION['cesta'] = [];
            }
            $_SESSION['cesta'][$codigoArticulo] = ($_SESSION['cesta'][$codigoArticulo] ?? 0) + 1;
        }
    }
}


$search = $_GET['search'] ?? '';
$categoriaSel = isset($_GET['categoria']) ? (int)$_GET['categoria'] : null;
$subSel = $_GET['sub'] ?? null;


$orden = $_GET['orden'] ?? '';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 6;
$offset = ($page - 1) * $limit;

$where = " WHERE 1 ";
$params = [];

if (!empty($search)) {
    $where .= " AND (nombre LIKE :s OR descripcion LIKE :s)";
    $params['s'] = '%' . $search . '%';
}
if ($categoriaSel) {
    if ($subSel === 'Todo' || $subSel === null) {
        $where .= " AND (categoria = :cat OR categoria IN (SELECT codigo FROM categorias WHERE codCategoriaPadre = :cat))";
        $params['cat'] = $categoriaSel;
    } elseif (is_numeric($subSel)) {
        $where .= " AND categoria = :sub";
        $params['sub'] = (int)$subSel;
    }
} else {
    if (empty($search)) {
        $where .= " AND descuento > 0 AND activo = 1";
    }
}

// Ordenar
$orderBy = "";
switch ($orden) {
    case 'az':
        $orderBy = " ORDER BY nombre ASC";
        break;
    case 'za':
        $orderBy = " ORDER BY nombre DESC";
        break;
    case 'precio_asc':
        $orderBy = " ORDER BY precio ASC";
        break;
    case 'precio_desc':
        $orderBy = " ORDER BY precio DESC";
        break;
    default:
        $orderBy = " ORDER BY codigo ASC";
        break;
}


$sqlCount = "SELECT COUNT(*) FROM articulos $where";
$stmtC = $pdo->prepare($sqlCount);
foreach ($params as $k => $v) {
    $stmtC->bindValue(':' . $k, $v);
}
$stmtC->execute();
$total = $stmtC->fetchColumn();
$totalPages = max(1, ceil($total / $limit));


$sqlArt = "SELECT * FROM articulos $where $orderBy LIMIT :lim OFFSET :off";
$stmtA = $pdo->prepare($sqlArt);
foreach ($params as $k => $v) {
    $stmtA->bindValue(':' . $k, $v);
}
$stmtA->bindValue(':lim', $limit, PDO::PARAM_INT);
$stmtA->bindValue(':off', $offset, PDO::PARAM_INT);
$stmtA->execute();
$articulos = $stmtA->fetchAll(PDO::FETCH_ASSOC);


$nombreCategoria = "";
if ($categoriaSel) {
    $stmtCat = $pdo->prepare("SELECT nombre FROM categorias WHERE codigo = :cat");
    $stmtCat->execute(['cat' => $categoriaSel]);
    $catData = $stmtCat->fetch(PDO::FETCH_ASSOC);
    if ($catData) {
        $nombreCategoria = $catData['nombre'];
    }
    if (!empty($subSel) && is_numeric($subSel) && $subSel !== "Todo") {
        $stmtSub = $pdo->prepare("SELECT nombre FROM categorias WHERE codigo = :sub");
        $stmtSub->execute(['sub' => $subSel]);
        $subData = $stmtSub->fetch(PDO::FETCH_ASSOC);
        if ($subData) {
            $nombreCategoria .= " -> " . $subData['nombre'];
        }
    }
}

include 'header.php';
?>
<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-2 d-none d-md-block">
            <?php include 'seccion_categorias.php'; ?>
        </div>
        <div class="col-md-8 main-content">
            <?php if ($mensaje): ?>
                <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

          
            <?php if (!empty($nombreCategoria)): ?>
                <h2 class="mb-4">Categoría: <?= htmlspecialchars($nombreCategoria) ?></h2>
            <?php else: ?>
                <h2 class="mb-4"><?= empty($search) ? 'Artículos en Promoción' : 'Listado de Artículos' ?></h2>
            <?php endif; ?>

            
            <form method="get" action="index.php" class="mb-3" style="margin-top:10px;">
                <?php
                
                foreach (['search', 'categoria', 'sub', 'page'] as $param) {
                    if (isset($_GET[$param])) {
                        echo '<input type="hidden" name="' . htmlspecialchars($param) . '" value="' . htmlspecialchars($_GET[$param]) . '">';
                    }
                }
                ?>
                <select name="orden" class="form-select" onchange="this.form.submit()">
                    <option value="">Ordenar por...</option>
                    <option value="az" <?= ($orden === 'az') ? 'selected' : '' ?>>Alfabético A–Z</option>
                    <option value="za" <?= ($orden === 'za') ? 'selected' : '' ?>>Alfabético Z–A</option>
                    <option value="precio_asc" <?= ($orden === 'precio_asc') ? 'selected' : '' ?>>Precio: Menor a Mayor</option>
                    <option value="precio_desc" <?= ($orden === 'precio_desc') ? 'selected' : '' ?>>Precio: Mayor a Menor</option>
                </select>
            </form>

            <div class="row">
                <?php if ($articulos): ?>
                    <?php foreach ($articulos as $a): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="<?= htmlspecialchars($a['imagen'] ?? 'placeholder.jpg') ?>"
                                     alt="<?= htmlspecialchars($a['nombre']) ?>"
                                     class="img-fluid mx-auto d-block"
                                     style="width:150px; height:150px; object-fit:cover; margin-top:10px;">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($a['nombre']) ?></h5>
                                    <p class="card-text"><?= htmlspecialchars(substr($a['descripcion'], 0, 60)) ?>...</p>
                                    <p><strong><?= number_format($a['precio'], 2) ?> €</strong></p>
                                    <?php if ((int)$a['activo'] === 1): ?>
                                        <form action="index.php?<?= http_build_query($_GET) ?>" method="post">
                                            <input type="hidden" name="accion" value="add_to_cart">
                                            <input type="hidden" name="codigo" value="<?= htmlspecialchars($a['codigo']) ?>">
                                            <button type="submit" class="btn btn-warning w-100">Añadir a la cesta</button>
                                        </form>
                                    <?php else: ?>
                                        <p class="text-danger fw-bold text-center">Sin stock</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No se encontraron artículos.</p>
                <?php endif; ?>
            </div>

            <!-- Paginación -->
            <?php if ($totalPages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPages; $i++):
                            $active = ($i == $page) ? 'active' : '';
                        ?>
                            <li class="page-item <?= $active ?>">
                                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>

        
        <div class="col-md-2 d-none d-md-block">
            <?php include 'seccion_login.php'; ?>
            <?php include 'seccion_cesta.php'; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
