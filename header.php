<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Virtual - PcDescomponentes</title>
    <link href="https://fonts.cdnfonts.com/css/elianto" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orestbida/cookieconsent@3.1.0/dist/cookieconsent.css">
</head>
<body>
    <script type="module" src="cookieconsent-config.js"></script>
    <!-- Barra superior -->
    <div class="bg-light py-2 border-bottom">
        <div class="container d-flex justify-content-end gap-3">
            <a href="?lang=es" class="text-dark text-decoration-none">Español</a>
            <a href="?lang=en" class="text-dark text-decoration-none">English</a>
            <a href="#" class="text-dark text-decoration-none"><i class="bi bi-person"></i></a>
        </div>
    </div>

    <!-- Header -->
    <header class="py-3 bg-light shadow-sm">
        <div class="container d-flex align-items-center">
            <img src="images/pngegg.png" alt="Logotipo" width="100" height="100" class="me-3">
            <div>
                <h1 class="display-5" style="font-family: 'Elianto', sans-serif;">PcDescomponentes</h1>
                <p class="lead">Tenemos el componente que no necesitas</p>
            </div>
        </div>
    </header>

    <!-- Menú de navegación -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="acerca_de.php">Acerca De</a></li>
                    <li class="nav-item"><a class="nav-link" href="franquicias.php">Franquicias</a></li>
                    <li class="nav-item"><a class="nav-link" href="envio.php">Envío</a></li>
                    <li class="nav-item"><a class="nav-link" href="politica_devoluciones.php">Política de devoluciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>
