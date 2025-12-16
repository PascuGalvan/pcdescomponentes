<?php

function ensureSession() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
        $_SESSION['last_activity'] = time();
    }
}


function getRandomImages($folder = 'uploads', $count = 2) {
    $files = array_diff(scandir($folder), array('.', '..'));
    $images = [];
    foreach ($files as $file) {
        if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
            $images[] = $file;
        }
    }
    if (count($images) < $count) {
        $count = count($images);
    }
    $selected = [];
    if ($count > 0) {
        $keys = array_rand($images, $count);
        if (!is_array($keys)) {
            $selected[] = $images[$keys];
        } else {
            foreach ($keys as $key) {
                $selected[] = $images[$key];
            }
        }
    }
    return $selected;
}


function getCurrentUser() {
    ensureSession();
    return $_SESSION['user'] ?? null;
}


function isLoggedIn() {
    return getCurrentUser() !== null;
}
function logoutUser() {
    ensureSession();
    unset($_SESSION['user']);
}

function setCurrentUser($user) {
    ensureSession();
    $_SESSION['user'] = $user;
}


function redirectTo($url) {
    header("Location: $url");
    exit;
}

function validateNIF($nif, &$errorMsg) {
    $errorMsg = "";
    $nif = strtoupper(trim($nif));
    if (strlen($nif) !== 9) {
        $errorMsg = "El NIF debe constar de 9 caracteres";
        return false;
    }
    $numero = substr($nif, 0, 8);
    $letra = substr($nif, -1);
    for ($i = 0; $i < 8; $i++) {
        $codAscii = ord($numero[$i]);
        if ($codAscii < 48 || $codAscii > 57) {
            $errorMsg = "Los 8 primeros caracteres deben ser dígitos.";
            return false;
        }
    }
    $asciiLetra = ord($letra);
    if ($asciiLetra < 65 || $asciiLetra > 90) {
        $errorMsg = "La letra final del NIF no es válida.";
        return false;
    }
    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
    $indice = intval($numero) % 23;
    $letraCorrecta = $letras[$indice];
    if ($letra !== $letraCorrecta) {
        $errorMsg = "NIF no válido. La letra correcta sería: $letraCorrecta";
        return false;
    }
    return true;
}

function validatePhone($phone, &$errorMsg) {
    $errorMsg = "";
    $phone = trim($phone);
    if (empty($phone)) {
        $errorMsg = "El teléfono no puede estar vacío.";
        return false;
    }
    if (!preg_match('/^[0-9]{1,9}$/', $phone)) {
        $errorMsg = "Debe tener hasta 9 dígitos numéricos (0-9).";
        return false;
    }
    return true;
}

function validateEmail($email, &$errorMsg) {
    $errorMsg = "";
    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "El formato del email no es válido.";
        return false;
    }
    return true;
}


function insertarLineaPedido(PDO $pdo, $dniUsuario, $codigoArticulo, $cantidad = 1)
{
    
    $stmtPed = $pdo->prepare('
        SELECT * 
        FROM pedidos
        WHERE codUsuario = :u
          AND estado = "sinfinalizar"
        LIMIT 1
    ');
    $stmtPed->execute(['u' => $dniUsuario]);
    $pedidoBD = $stmtPed->fetch(PDO::FETCH_ASSOC);

    $idPedido = null;
    if (!$pedidoBD) {
        
        $stmtNew = $pdo->prepare('
            INSERT INTO pedidos (fecha, total, estado, codUsuario)
            VALUES (NOW(), 0, "sinfinalizar", :u)
        ');
        $stmtNew->execute(['u' => $dniUsuario]);
        $idPedido = $pdo->lastInsertId();
    } else {
        $idPedido = $pedidoBD['idPedido'];
    }

    
    $stmtArt = $pdo->prepare('
        SELECT * 
        FROM articulos 
        WHERE codigo = :c 
          AND activo = 1
    ');
    $stmtArt->execute(['c' => $codigoArticulo]);
    $art = $stmtArt->fetch(PDO::FETCH_ASSOC);

    if (!$art) {
        
        return; 
    }

   
    $stmtLP = $pdo->prepare('
        SELECT * 
        FROM lineapedido
        WHERE numPedido = :np
          AND codArticulo = :ca
    ');
    $stmtLP->execute(['np' => $idPedido, 'ca' => $codigoArticulo]);
    $linea = $stmtLP->fetch(PDO::FETCH_ASSOC);

    if ($linea) {
       
        $nuevaCantidad = $linea['cantidad'] + $cantidad;
        $stmtUpd = $pdo->prepare('
            UPDATE lineapedido
            SET cantidad = :cnt
            WHERE numPedido = :np 
              AND codArticulo = :ca
        ');
        $stmtUpd->execute([
            'cnt' => $nuevaCantidad,
            'np'  => $idPedido,
            'ca'  => $codigoArticulo
        ]);
    } else {
        
        $stmtMax = $pdo->prepare('
            SELECT MAX(numLinea) as m
            FROM lineapedido
            WHERE numPedido = :np
        ');
        $stmtMax->execute(['np' => $idPedido]);
        $mx = $stmtMax->fetch(PDO::FETCH_ASSOC);
        $numLinea = $mx['m'] ? $mx['m'] + 1 : 1;

        $stmtIns = $pdo->prepare('
            INSERT INTO lineapedido(numPedido, numLinea, codArticulo, cantidad, precio)
            VALUES (:np, :nl, :ca, :cnt, :pr)
        ');
        $stmtIns->execute([
            'np'  => $idPedido,
            'nl'  => $numLinea,
            'ca'  => $codigoArticulo,
            'cnt' => $cantidad,
            'pr'  => $art['precio']
        ]);
    }

   
    $stmtSum = $pdo->prepare('
        SELECT SUM(cantidad * precio) as t
        FROM lineapedido
        WHERE numPedido = :np
    ');
    $stmtSum->execute(['np' => $idPedido]);
    $nuevoTotal = $stmtSum->fetchColumn() ?? 0;

    
    $stmtUp = $pdo->prepare('
        UPDATE pedidos 
        SET total = :t
        WHERE idPedido = :id
    ');
    $stmtUp->execute([
        't'  => $nuevoTotal,
        'id' => $idPedido
    ]);
}
