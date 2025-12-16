<?php

require_once 'funciones.php';
require_once 'database.php';
ensureSession();

$user = getCurrentUser();
if (!$user || $user['rol'] !== 'administracion') {
    redirectTo('index.php');
}

$tipoInforme = $_GET['tipo'] ?? null;

include 'header.php';
?>
<div class="container my-4">
    <h2>Informes / Reportes</h2>

    <form method="get" action="admin_informes.php" class="mb-3">
        <select name="tipo" class="form-select w-auto d-inline-block">
            <option value="">Seleccione un informe</option>
            <option value="usuariosAltasBajas" <?= ($tipoInforme === 'usuariosAltasBajas') ? 'selected' : '' ?>>Altas/Bajas de Usuarios</option>
            <option value="articulosAltasBajas" <?= ($tipoInforme === 'articulosAltasBajas') ? 'selected' : '' ?>>Altas/Bajas de Artículos</option>
            <option value="estadisticasPedidos" <?= ($tipoInforme === 'estadisticasPedidos') ? 'selected' : '' ?>>Estadísticas de Pedidos</option>
            <option value="productosMasVendidos" <?= ($tipoInforme === 'productosMasVendidos') ? 'selected' : '' ?>>Productos Más Vendidos</option>
            <option value="ventasMes" <?= ($tipoInforme === 'ventasMes') ? 'selected' : '' ?>>Ventas del Mes</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Ver Informe</button>
    </form>
    <hr>
    <?php
    if ($tipoInforme === 'usuariosAltasBajas') {
        echo "<h3>Informe de Altas/Bajas de Usuarios</h3>";
        $stmt = $pdo->query("SELECT COUNT(*) AS total_usuarios FROM usuarios");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Total de usuarios: " . htmlspecialchars($data['total_usuarios']) . "</p>";
    } elseif ($tipoInforme === 'articulosAltasBajas') {
        echo "<h3>Informe de Altas/Bajas de Artículos</h3>";
        $stmt = $pdo->query("SELECT COUNT(*) AS total_articulos FROM articulos");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Total de artículos: " . htmlspecialchars($data['total_articulos']) . "</p>";
    } elseif ($tipoInforme === 'estadisticasPedidos') {
        echo "<h3>Estadísticas de Pedidos</h3>";
        $stmt = $pdo->query("SELECT COUNT(*) AS total_pedidos FROM pedidos");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Total de pedidos: " . htmlspecialchars($data['total_pedidos']) . "</p>";
    } elseif ($tipoInforme === 'productosMasVendidos') {
        echo "<h3>Productos Más Vendidos</h3>";
        $stmt = $pdo->query("
            SELECT lp.codArticulo, SUM(lp.cantidad) AS total_vendido, a.nombre 
            FROM lineapedido lp 
            JOIN articulos a ON lp.codArticulo = a.codigo 
            GROUP BY lp.codArticulo 
            ORDER BY total_vendido DESC 
            LIMIT 10
        ");
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($productos) {
            echo "<table class='table table-striped'><thead><tr><th>Producto</th><th>Cantidad Vendida</th></tr></thead><tbody>";
            foreach ($productos as $prod) {
                echo "<tr><td>" . htmlspecialchars($prod['nombre']) . "</td><td>" . htmlspecialchars($prod['total_vendido']) . "</td></tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>No hay datos para mostrar.</p>";
        }
    } elseif ($tipoInforme === 'ventasMes') {
        echo "<h3>Ventas del Mes</h3>";
        $stmt = $pdo->prepare("
            SELECT SUM(total) AS ingresos 
            FROM pedidos 
            WHERE MONTH(fecha) = MONTH(CURRENT_DATE()) 
              AND YEAR(fecha) = YEAR(CURRENT_DATE()) 
              AND estado = 'pagado'
        ");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Ingresos del mes: " . number_format($data['ingresos'] ?? 0, 2) . " €</p>";
    } else {
        echo "<p>Seleccione un informe para ver los datos.</p>";
    }
    ?>
</div>
<?php include 'footer.php'; ?>
