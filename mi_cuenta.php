<?php
require_once 'funciones.php';
ensureSession();
require 'database.php';


$currUser = getCurrentUser();
if (!$currUser) {
    redirectTo('index.php');
}

// Buscar en BD info completa por DNI
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE dni = :dni');
$stmt->execute(['dni' => $currUser['dni']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    
    redirectTo('logout.php');
}


$nombre    = $user['nombre'] ?? '';
$apellidos = $user['apellidos'] ?? '';
$email     = $user['email'] ?? '';
$dni       = $user['dni'] ?? '';
$telefono  = $user['telefono'] ?? '';
$direccion = $user['direccion'] ?? '';
$localidad = $user['localidad'] ?? '';
$provincia = $user['provincia'] ?? '';


$errores = [
    'nombre'    => '',
    'apellidos' => '',
    'telefono'  => '',
    'password'  => ''
];
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    $nombre     = trim($_POST['nombre'] ?? '');
    $apellidos  = trim($_POST['apellidos'] ?? '');
    $telefono   = trim($_POST['telefono'] ?? '');
    $direccion  = trim($_POST['direccion'] ?? '');
    $localidad  = trim($_POST['localidad'] ?? '');
    $provincia  = trim($_POST['provincia'] ?? '');
    $password   = trim($_POST['password'] ?? '');
    $passRepeat = trim($_POST['confirm_password'] ?? '');

    // Validaciones sencillas
    if (empty($nombre)) {
        $errores['nombre'] = "El nombre no puede estar vacío.";
    }
    if (empty($apellidos)) {
        $errores['apellidos'] = "Los apellidos no pueden estar vacíos.";
    }

    // Validar teléfono solo si no está vacío
    if (!empty($telefono)) {
        // Usar la función validatePhone
        $phoneError = '';
        if (!validatePhone($telefono, $phoneError)) {
            $errores['telefono'] = $phoneError; 
        }
    }

    // Validamos la contraseña solo si se ha introducido algo
    if (!empty($password) || !empty($passRepeat)) {
        if ($password !== $passRepeat) {
            $errores['password'] = "Las contraseñas no coinciden.";
        }
    }

    // Comprobamos si hay errores
    $hayErrores = array_filter($errores); // Devuelve un array con los errores no vacíos

    if (empty($hayErrores)) {
        // Actualizar en la BD
        $params = [
            'nombre'    => $nombre,
            'apellidos' => $apellidos,
            'telefono'  => $telefono,
            'direccion' => $direccion,
            'localidad' => $localidad,
            'provincia' => $provincia,
            'dni'       => $dni
        ];

        $sql = 'UPDATE usuarios 
                SET nombre = :nombre, 
                    apellidos = :apellidos,
                    telefono = :telefono,
                    direccion = :direccion,
                    localidad = :localidad,
                    provincia = :provincia';

        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql .= ', clave = :clave';
            $params['clave'] = $hashed;
        }
        $sql .= ' WHERE dni = :dni';

        $stmtUp = $pdo->prepare($sql);
        $stmtUp->execute($params);

        // Volver a cargar en sesión
        $stmtSel = $pdo->prepare('SELECT * FROM usuarios WHERE dni = :dni');
        $stmtSel->execute(['dni' => $dni]);
        setCurrentUser($stmtSel->fetch(PDO::FETCH_ASSOC));

        $mensaje = "Tus datos se han actualizado correctamente.";
    }
}

// Incluir el header y maquetar
include 'header.php';
?>

<div class="container-fluid">
    <div class="row">
      
        <div class="col-md-2 sidebar-left d-none d-md-block">
            <?php include 'seccion_categorias.php'; ?>
        </div>

        
        <div class="col-md-8 main-content">
            <h2 class="my-4">Mi Cuenta</h2>

            
            <?php if ($mensaje): ?>
                <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

            <form action="mi_cuenta.php" method="post">
                <div class="row mb-3">
                   
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" 
                               id="nombre" 
                               name="nombre" 
                               class="form-control <?= $errores['nombre'] ? 'is-invalid' : '' ?>"
                               value="<?= htmlspecialchars($nombre) ?>">
                        <?php if ($errores['nombre']): ?>
                            <div class="text-danger small"><?= htmlspecialchars($errores['nombre']) ?></div>
                        <?php endif; ?>
                    </div>
                   
                    <div class="col-md-6">
                        <label for="apellidos" class="form-label">Apellidos</label>
                        <input type="text" 
                               id="apellidos" 
                               name="apellidos" 
                               class="form-control <?= $errores['apellidos'] ? 'is-invalid' : '' ?>"
                               value="<?= htmlspecialchars($apellidos) ?>">
                        <?php if ($errores['apellidos']): ?>
                            <div class="text-danger small"><?= htmlspecialchars($errores['apellidos']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row mb-3">
                    
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" 
                               id="email" 
                               class="form-control" 
                               value="<?= htmlspecialchars($email) ?>"
                               readonly
                               title="No se puede modificar">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="dni" class="form-label">DNI</label>
                        <input type="text" 
                               id="dni" 
                               class="form-control" 
                               value="<?= htmlspecialchars($dni) ?>"
                               readonly
                               title="No se puede modificar">
                    </div>
                </div>

                <div class="row mb-3">
                   
                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" 
                               id="telefono" 
                               name="telefono"
                               class="form-control <?= $errores['telefono'] ? 'is-invalid' : '' ?>"
                               value="<?= htmlspecialchars($telefono) ?>">
                        <?php if ($errores['telefono']): ?>
                            <div class="text-danger small"><?= htmlspecialchars($errores['telefono']) ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" 
                               id="direccion" 
                               name="direccion" 
                               class="form-control"
                               value="<?= htmlspecialchars($direccion) ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    
                    <div class="col-md-6">
                        <label for="localidad" class="form-label">Localidad</label>
                        <input type="text" 
                               id="localidad" 
                               name="localidad" 
                               class="form-control"
                               value="<?= htmlspecialchars($localidad) ?>">
                    </div>
                    <!-- Provincia -->
                    <div class="col-md-6">
                        <label for="provincia" class="form-label">Provincia</label>
                        <input type="text" 
                               id="provincia" 
                               name="provincia" 
                               class="form-control"
                               value="<?= htmlspecialchars($provincia) ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <!-- Nueva contraseña -->
                    <div class="col-md-6">
                        <label for="password" class="form-label">Nueva Contraseña</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control <?= $errores['password'] ? 'is-invalid' : '' ?>"
                               placeholder="Dejar en blanco si no deseas cambiarla">
                    </div>
                    <!-- Repetir contraseña -->
                    <div class="col-md-6">
                        <label for="confirm_password" class="form-label">Confirmar Nueva Contraseña</label>
                        <input type="password"
                               id="confirm_password"
                               name="confirm_password"
                               class="form-control <?= $errores['password'] ? 'is-invalid' : '' ?>"
                               placeholder="Repite la nueva contraseña">
                        <?php if ($errores['password']): ?>
                            <div class="text-danger small"><?= htmlspecialchars($errores['password']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="index.php" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>

        
        <div class="col-md-2 sidebar-right d-none d-md-block">
            <?php include 'seccion_login.php'; ?>
            <?php include 'seccion_cesta.php'; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
