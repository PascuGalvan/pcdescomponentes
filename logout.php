<?php
require_once 'funciones.php';
ensureSession();

logoutUser();
header('Location: index.php');
exit;
