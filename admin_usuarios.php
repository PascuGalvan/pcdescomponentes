<?php

require_once 'funciones.php';
require_once 'database.php';
ensureSession();

$currentUser = getCurrentUser();
if (!$currentUser || $currentUser['rol'] !== 'administracion') {
    redirectTo('index.php');
}


$dni = "";
$nombre = "";
$apellidos = "";
$email = "";
$telefono = "";
$direccion = "";
$localidad = "";
$provincia = "";
$rol = "cliente"; 
$activo = 1;
$clave = "";
$clave_confirm = "";


$errores = [
    'dni' => '',
    'nombre' => '',
    'apellidos' => '',
    'email' => '',
    'telefono' => '',
    'clave' => ''
];
$mensaje = "";
$accion = $_GET['accion'] ?? "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accionForm = $_POST['accion'] ?? "";
    
    if ($accionForm === 'crear') {
       
        $dni = strtoupper(trim($_POST['dni'] ?? ""));
        $nombre = trim($_POST['nombre'] ?? "");
        $apellidos = trim($_POST['apellidos'] ?? "");
        $email = trim($_POST['email'] ?? "");
        $telefono = trim($_POST['telefono'] ?? "");
        $direccion = trim($_POST['direccion'] ?? "");
        $localidad = trim($_POST['localidad'] ?? "");
        $provincia = trim($_POST['provincia'] ?? "");
        $rol = trim($_POST['rol'] ?? "cliente");
        $activo = isset($_POST['activo']) ? 1 : 0;
        $clave = trim($_POST['clave'] ?? "");
        $clave_confirm = trim($_POST['clave_confirm'] ?? "");

        // Validar DNI
        $nifError = "";
        if (!validateNIF($dni, $nifError)) {
            $errores['dni'] = $nifError;
        }
        // Validar nombre y apellidos
        if (empty($nombre)) {
            $errores['nombre'] = "El nombre es obligatorio.";
        }
        if (empty($apellidos)) {
            $errores['apellidos'] = "Los apellidos son obligatorios.";
        }
        // Validar email
        $emailError = "";
        if (!validateEmail($email, $emailError)) {
            $errores['email'] = $emailError;
        }
        // Validar teléfono (si se ingresa)
        if (!empty($telefono)) {
            $phoneError = "";
            if (!validatePhone($telefono, $phoneError)) {
                $errores['telefono'] = $phoneError;
            }
        }
        // Validar contraseña y confirmación (obligatorios para crear)
        if (empty($clave)) {
            $errores['clave'] = "La contraseña es obligatoria.";
        } elseif ($clave !== $clave_confirm) {
            $errores['clave'] = "Las contraseñas no coinciden.";
        }
        // Comprobar duplicados en DNI y email
        $stmtDni = $pdo->prepare("SELECT 1 FROM usuarios WHERE dni = :dni");
        $stmtDni->execute(['dni' => $dni]);
        if ($stmtDni->fetch()) {
            $errores['dni'] = "El DNI ya está registrado.";
        }
        $stmtEmail = $pdo->prepare("SELECT 1 FROM usuarios WHERE email = :email");
        $stmtEmail->execute(['email' => $email]);
        if ($stmtEmail->fetch()) {
            $errores['email'] = "El email ya está registrado.";
        }
        
        // Si no hay errores, insertar el nuevo usuario
        if (empty(array_filter($errores))) {
            $hashedPass = password_hash($clave, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("
                INSERT INTO usuarios 
                (dni, nombre, apellidos, email, telefono, direccion, localidad, provincia, rol, activo, clave)
                VALUES (:dni, :nombre, :apellidos, :email, :telefono, :direccion, :localidad, :provincia, :rol, :activo, :clave)
            ");
            if ($stmt->execute([
                'dni' => $dni,
                'nombre' => $nombre,
                'apellidos' => $apellidos,
                'email' => $email,
                'telefono' => $telefono,
                'direccion' => $direccion,
                'localidad' => $localidad,
                'provincia' => $provincia,
                'rol' => $rol,
                'activo' => $activo,
                'clave' => $hashedPass
            ])) {
                $mensaje = "Usuario creado correctamente.";
                // Limpiar campos
                $dni = $nombre = $apellidos = $email = $telefono = $direccion = $localidad = $provincia = "";
                $rol = "cliente";
                $activo = 1;
                $clave = $clave_confirm = "";
            } else {
                $errores['general'] = "Error al crear el usuario.";
            }
        }
    } elseif ($accionForm === 'editar') {
        
        $dni = strtoupper(trim($_POST['dni'] ?? ""));
        $nombre = trim($_POST['nombre'] ?? "");
        $apellidos = trim($_POST['apellidos'] ?? "");
        $email = trim($_POST['email'] ?? "");
        $telefono = trim($_POST['telefono'] ?? "");
        $direccion = trim($_POST['direccion'] ?? "");
        $localidad = trim($_POST['localidad'] ?? "");
        $provincia = trim($_POST['provincia'] ?? "");
        $rol = trim($_POST['rol'] ?? "cliente");
        $activo = isset($_POST['activo']) ? 1 : 0;
        
      
        if (empty($nombre)) {
            $errores['nombre'] = "El nombre es obligatorio.";
        }
        if (empty($apellidos)) {
            $errores['apellidos'] = "Los apellidos son obligatorios.";
        }
        $emailError = "";
        if (!validateEmail($email, $emailError)) {
            $errores['email'] = $emailError;
        }
        if (!empty($telefono)) {
            $phoneError = "";
            if (!validatePhone($telefono, $phoneError)) {
                $errores['telefono'] = $phoneError;
            }
        }
        
        if (empty(array_filter($errores))) {
            $stmt = $pdo->prepare("
                UPDATE usuarios 
                SET nombre = :nombre, 
                    apellidos = :apellidos, 
                    email = :email, 
                    telefono = :telefono, 
                    direccion = :direccion, 
                    localidad = :localidad, 
                    provincia = :provincia, 
                    rol = :rol, 
                    activo = :activo
                WHERE dni = :dni
            ");
            if ($stmt->execute([
                'nombre' => $nombre,
                'apellidos' => $apellidos,
                'email' => $email,
                'telefono' => $telefono,
                'direccion' => $direccion,
                'localidad' => $localidad,
                'provincia' => $provincia,
                'rol' => $rol,
                'activo' => $activo,
                'dni' => $dni
            ])) {
                $mensaje = "Usuario actualizado correctamente.";
            } else {
                $errores['general'] = "Error al actualizar el usuario.";
            }
        }
    } elseif ($accionForm === 'borrar') {
        $dni = strtoupper(trim($_POST['dni'] ?? ""));
        if ($dni === $currentUser['dni']) {
            $mensaje = "No puedes borrar tu propio usuario.";
        } else {
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE dni = :dni");
            if ($stmt->execute(['dni' => $dni])) {
                $mensaje = "Usuario eliminado correctamente.";
            } else {
                $errores['general'] = "Error al borrar el usuario.";
            }
        }
    }
}


$busqueda = $_GET['busqueda'] ?? "";
$sql = "SELECT * FROM usuarios WHERE dni LIKE :b OR nombre LIKE :b OR apellidos LIKE :b OR email LIKE :b ORDER BY dni";
$stmt = $pdo->prepare($sql);
$stmt->execute(['b' => "%" . $busqueda . "%"]);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>
<div class="container my-4">
    <h2>Gestionar Usuarios</h2>
    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <!-- Formulario de búsqueda -->
    <form method="get" class="mb-3">
        <input type="text" name="busqueda" value="<?= htmlspecialchars($busqueda) ?>" placeholder="Buscar usuario" class="form-control">
        <button type="submit" class="btn btn-sm btn-secondary mt-2">Buscar</button>
        <a href="admin_usuarios.php" class="btn btn-sm btn-info mt-2">Limpiar</a>
    </form>

    <!-- Listado de usuarios -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>DNI</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Localidad</th>
                <th>Provincia</th>
                <th>Rol</th>
                <th>Activo</th>
                <th>Último Login</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['dni']) ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['apellidos']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['telefono']) ?></td>
                    <td><?= htmlspecialchars($u['direccion']) ?></td>
                    <td><?= htmlspecialchars($u['localidad']) ?></td>
                    <td><?= htmlspecialchars($u['provincia']) ?></td>
                    <td><?= htmlspecialchars($u['rol']) ?></td>
                    <td><?= $u['activo'] ? 'Sí' : 'No' ?></td>
                    <td><?= htmlspecialchars($u['ultima_fecha_acceso'] ?? '-') ?></td>
                    <td>
                        <a href="admin_usuarios.php?accion=editar&dni=<?= urlencode($u['dni']) ?>" class="btn btn-sm btn-warning">Editar</a>
                        <?php if ($u['dni'] !== $currentUser['dni']): ?>
                            <a href="admin_usuarios.php?accion=borrar&dni=<?= urlencode($u['dni']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de borrar este usuario?');">Borrar</a>
                        <?php else: ?>
                            <span class="text-muted">No borrar</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Formulario para editar o crear usuario -->
    <?php if ($accion === 'editar' && !empty($_GET['dni'])):
        $stmtE = $pdo->prepare("SELECT * FROM usuarios WHERE dni = :dni");
        $stmtE->execute(['dni' => $_GET['dni']]);
        $dato = $stmtE->fetch(PDO::FETCH_ASSOC);
        if (!$dato):
            echo "<p>Usuario no encontrado.</p>";
        else:
    ?>
            <h3>Editar Usuario</h3>
            <form action="admin_usuarios.php" method="post">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="dni" value="<?= htmlspecialchars($dato['dni']) ?>">
                <div class="mb-2">
                    <label>DNI</label>
                    <input type="text" value="<?= htmlspecialchars($dato['dni']) ?>" class="form-control" readonly>
                </div>
                <div class="mb-2">
                    <label>Nombre</label>
                    <input type="text" name="nombre" value="<?= htmlspecialchars($dato['nombre']) ?>" class="form-control <?= isset($errores['nombre']) && $errores['nombre'] ? 'is-invalid' : '' ?>" required>
                    <?php if (isset($errores['nombre']) && $errores['nombre']): ?>
                        <div class="text-danger small"><?= htmlspecialchars($errores['nombre']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-2">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" value="<?= htmlspecialchars($dato['apellidos']) ?>" class="form-control <?= isset($errores['apellidos']) && $errores['apellidos'] ? 'is-invalid' : '' ?>" required>
                    <?php if (isset($errores['apellidos']) && $errores['apellidos']): ?>
                        <div class="text-danger small"><?= htmlspecialchars($errores['apellidos']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-2">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($dato['email']) ?>" class="form-control <?= isset($errores['email']) && $errores['email'] ? 'is-invalid' : '' ?>" required>
                    <?php if (isset($errores['email']) && $errores['email']): ?>
                        <div class="text-danger small"><?= htmlspecialchars($errores['email']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-2">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" value="<?= htmlspecialchars($dato['telefono']) ?>" class="form-control <?= isset($errores['telefono']) && $errores['telefono'] ? 'is-invalid' : '' ?>">
                    <?php if (isset($errores['telefono']) && $errores['telefono']): ?>
                        <div class="text-danger small"><?= htmlspecialchars($errores['telefono']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="mb-2">
                    <label>Dirección</label>
                    <input type="text" name="direccion" value="<?= htmlspecialchars($dato['direccion']) ?>" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Localidad</label>
                    <input type="text" name="localidad" value="<?= htmlspecialchars($dato['localidad']) ?>" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Provincia</label>
                    <input type="text" name="provincia" value="<?= htmlspecialchars($dato['provincia']) ?>" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Rol</label>
                    <select name="rol" class="form-select">
                        <option value="cliente" <?= $dato['rol']=='cliente' ? 'selected' : '' ?>>Cliente</option>
                        <option value="administracion" <?= $dato['rol']=='administracion' ? 'selected' : '' ?>>Administración</option>
                        <option value="compras" <?= $dato['rol']=='compras' ? 'selected' : '' ?>>Compras</option>
                        <option value="almacen" <?= $dato['rol']=='almacen' ? 'selected' : '' ?>>Almacén</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label>Activo</label>
                    <select name="activo" class="form-select">
                        <option value="1" <?= $dato['activo'] ? 'selected' : '' ?>>Sí</option>
                        <option value="0" <?= !$dato['activo'] ? 'selected' : '' ?>>No</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Guardar Cambios</button>
                <a href="admin_usuarios.php" class="btn btn-secondary">Cancelar</a>
            </form>
    <?php 
        endif;
    elseif ($accion === 'borrar' && !empty($_GET['dni'])):
    ?>
        <h3>Borrar Usuario</h3>
        <p>¿Estás seguro de eliminar al usuario con DNI <?= htmlspecialchars($_GET['dni']) ?>?</p>
        <form action="admin_usuarios.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="dni" value="<?= htmlspecialchars($_GET['dni']) ?>">
            <button type="submit" class="btn btn-danger">Sí, borrar</button>
            <a href="admin_usuarios.php" class="btn btn-secondary">Cancelar</a>
        </form>
    <?php else: ?>
        <h3>Crear Usuario</h3>
        <form action="admin_usuarios.php" method="post">
            <input type="hidden" name="accion" value="crear">
            <div class="mb-2">
                <label>DNI</label>
                <input type="text" name="dni" class="form-control <?= isset($errores['dni']) && $errores['dni'] ? 'is-invalid' : '' ?>" required>
                <?php if (isset($errores['dni']) && $errores['dni']): ?>
                    <div class="text-danger small"><?= htmlspecialchars($errores['dni']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-2">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control <?= isset($errores['nombre']) && $errores['nombre'] ? 'is-invalid' : '' ?>" required>
                <?php if (isset($errores['nombre']) && $errores['nombre']): ?>
                    <div class="text-danger small"><?= htmlspecialchars($errores['nombre']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-2">
                <label>Apellidos</label>
                <input type="text" name="apellidos" class="form-control <?= isset($errores['apellidos']) && $errores['apellidos'] ? 'is-invalid' : '' ?>" required>
                <?php if (isset($errores['apellidos']) && $errores['apellidos']): ?>
                    <div class="text-danger small"><?= htmlspecialchars($errores['apellidos']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-2">
                <label>Email</label>
                <input type="email" name="email" class="form-control <?= isset($errores['email']) && $errores['email'] ? 'is-invalid' : '' ?>" required>
                <?php if (isset($errores['email']) && $errores['email']): ?>
                    <div class="text-danger small"><?= htmlspecialchars($errores['email']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-2">
                <label>Teléfono</label>
                <input type="text" name="telefono" class="form-control <?= isset($errores['telefono']) && $errores['telefono'] ? 'is-invalid' : '' ?>">
                <?php if (isset($errores['telefono']) && $errores['telefono']): ?>
                    <div class="text-danger small"><?= htmlspecialchars($errores['telefono']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-2">
                <label>Dirección</label>
                <input type="text" name="direccion" class="form-control">
            </div>
            <div class="mb-2">
                <label>Localidad</label>
                <input type="text" name="localidad" class="form-control">
            </div>
            <div class="mb-2">
                <label>Provincia</label>
                <input type="text" name="provincia" class="form-control">
            </div>
            <div class="mb-2">
                <label>Rol</label>
                <select name="rol" class="form-select">
                    <option value="cliente" selected>Cliente</option>
                    <option value="administracion">Administración</option>
                    <option value="compras">Compras</option>
                    <option value="almacen">Almacén</option>
                </select>
            </div>
            <!-- Campos para contraseña y confirmación -->
            <div class="mb-2">
                <label>Contraseña</label>
                <input type="password" name="clave" class="form-control <?= isset($errores['clave']) && $errores['clave'] ? 'is-invalid' : '' ?>" required>
                <?php if (isset($errores['clave']) && $errores['clave']): ?>
                    <div class="text-danger small"><?= htmlspecialchars($errores['clave']) ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-2">
                <label>Confirmar Contraseña</label>
                <input type="password" name="clave_confirm" class="form-control <?= isset($errores['clave']) && $errores['clave'] ? 'is-invalid' : '' ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Crear</button>
        </form>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
