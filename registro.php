<?php
require_once 'funciones.php';
ensureSession();
require 'database.php';
include 'header.php';

$errores = [
    'dni'       => '',
    'nombre'    => '',
    'apellidos' => '',
    'email'     => '',
    'telefono'  => '',
    'clave'     => ''
];
$mensaje = "";


$dni       = "";
$nombre    = "";
$apellidos = "";
$email     = "";
$telefono  = "";
$direccion = "";
$localidad = "";
$provincia = "";
$clave     = "";
$claveConfirm = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $dni       = trim($_POST['dni'] ?? '');
    $nombre    = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $localidad = trim($_POST['localidad'] ?? '');
    $provincia = trim($_POST['provincia'] ?? '');
    $clave     = trim($_POST['clave'] ?? '');
    $claveConfirm = trim($_POST['clave_confirm'] ?? '');

    
    $nifError = '';
    if (!validateNIF($dni, $nifError)) {
        $errores['dni'] = $nifError;
    }

    if (empty($nombre)) {
        $errores['nombre'] = "El campo Nombre es obligatorio.";
    }

    if (empty($apellidos)) {
        $errores['apellidos'] = "El campo Apellidos es obligatorio.";
    }

    // Validar email
    $mailError = '';
    if (!validateEmail($email, $mailError)) {
        $errores['email'] = $mailError;
    }

    // Validar teléfono
    $telError = '';
    if (!validatePhone($telefono, $telError)) {
        $errores['telefono'] = $telError;
    }

    // Validar contraseña
    if (empty($clave)) {
        $errores['clave'] = "La contraseña no puede estar vacía.";
    } elseif ($clave !== $claveConfirm) {
        $errores['clave'] = "Las contraseñas no coinciden.";
    }

    // Comprobar si DNI está duplicado
    $stmtDni = $pdo->prepare('SELECT 1 FROM usuarios WHERE dni = :dni');
    $stmtDni->execute(['dni' => $dni]);
    if ($stmtDni->fetch()) {
        $errores['dni'] = "El DNI ya está registrado.";
    }

    // Comprobar si email está duplicado
    $stmtEmail = $pdo->prepare('SELECT 1 FROM usuarios WHERE email = :email');
    $stmtEmail->execute(['email' => $email]);
    if ($stmtEmail->fetch()) {
        $errores['email'] = "El email ya está registrado.";
    }

    // Si no hay errores, insertamos
    $hayErrores = array_filter($errores); // Si está vacío, no hay errores
    if (!$hayErrores) {
        try {
            $hashedPass = password_hash($clave, PASSWORD_BCRYPT);

            $sql = 'INSERT INTO usuarios 
                    (dni, nombre, apellidos, email, telefono, direccion, localidad, provincia, clave) 
                    VALUES 
                    (:dni, :nombre, :apellidos, :email, :telefono, :direccion, :localidad, :provincia, :clave)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'dni'       => strtoupper($dni),
                'nombre'    => $nombre,
                'apellidos' => $apellidos,
                'email'     => $email,
                'telefono'  => $telefono,
                'direccion' => $direccion,
                'localidad' => $localidad,
                'provincia' => $provincia,
                'clave'     => $hashedPass
            ]);

            $mensaje = "Registro exitoso. Ahora puedes iniciar sesión.";
        } catch (PDOException $e) {
            $errores['dni'] = "Error al registrar usuario: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sección Izquierda: Categorías -->
        <div class="col-md-2 sidebar-left d-none d-md-block">
            <?php include 'seccion_categorias.php'; ?>
        </div>

        <!-- Sección Central: Registro -->
        <div class="col-md-8 main-content">
            <h2 class="my-4">Registro de Usuario</h2>

            <?php if ($mensaje): ?>
                <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
                <a href="index.php" class="btn btn-primary">Ir a Inicio</a>
            <?php else: ?>
                <form action="registro.php" method="post">
                    <div class="row mb-3">
                        <!-- DNI -->
                        <div class="col-md-6">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" 
                                   id="dni" 
                                   name="dni"
                                   class="form-control <?= $errores['dni'] ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($dni) ?>">
                            <?php if ($errores['dni']): ?>
                                <div class="text-danger small"><?= htmlspecialchars($errores['dni']) ?></div>
                            <?php endif; ?>
                        </div>
                        <!-- Nombre -->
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
                    </div>

                    <div class="row mb-3">
                        <!-- Apellidos -->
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
                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" 
                                   id="email" 
                                   name="email"
                                   class="form-control <?= $errores['email'] ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($email) ?>">
                            <?php if ($errores['email']): ?>
                                <div class="text-danger small"><?= htmlspecialchars($errores['email']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <!-- Teléfono -->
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
                        <!-- Dirección -->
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
                        <!-- Localidad -->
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
                        <!-- Contraseña -->
                        <div class="col-md-6">
                            <label for="clave" class="form-label">Contraseña</label>
                            <input type="password"
                                   id="clave"
                                   name="clave"
                                   class="form-control <?= $errores['clave'] ? 'is-invalid' : '' ?>">
                        </div>
                        <!-- Repetir contraseña -->
                        <div class="col-md-6">
                            <label for="clave_confirm" class="form-label">Confirmar Contraseña</label>
                            <input type="password"
                                   id="clave_confirm"
                                   name="clave_confirm"
                                   class="form-control <?= $errores['clave'] ? 'is-invalid' : '' ?>">
                            <?php if ($errores['clave']): ?>
                                <div class="text-danger small"><?= htmlspecialchars($errores['clave']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Registrar</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="col-md-2 sidebar-right d-none d-md-block">
            <?php include 'seccion_login.php'; ?>
            <?php include 'seccion_cesta.php'; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
