<?php
require_once 'funciones.php';
ensureSession();
require 'database.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo'])) {
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    
    if (!isset($_SESSION['cesta'])) {
        $_SESSION['cesta'] = [];
    }

   
    if (isset($_SESSION['cesta'][$codigo])) {
        
        $_SESSION['cesta'][$codigo]['cantidad'] += 1;
    } else {
        
        $_SESSION['cesta'][$codigo] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => 1
        ];
    }
}


header('Location: cesta.php');
exit;