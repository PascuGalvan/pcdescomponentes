<?php


require_once 'database.php';
require_once 'funciones.php';
ensureSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = :e');
    $stmt->execute(['e' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['clave'])) {
        
        $now = date('Y-m-d H:i:s');
        $stmtUpd = $pdo->prepare('UPDATE usuarios SET ultima_fecha_acceso = :now WHERE dni = :dni');
        $stmtUpd->execute(['now' => $now, 'dni' => $user['dni']]);
        
        $user['ultima_fecha_acceso'] = $now;
        setCurrentUser($user);

       
        if (!empty($_SESSION['cesta'])) {
            foreach ($_SESSION['cesta'] as $cod => $cant) {
                insertarLineaPedido($pdo, $user['dni'], $cod, $cant);
            }
            unset($_SESSION['cesta']);
        }

        
        if ($user['rol'] === 'administracion') {
            header('Location: admin_dashboard.php');
        } else {
            header('Location: index.php');
        }
        exit;
    } else {
        header('Location: index.php?error_login=1');
        exit;
    }
}
?>
