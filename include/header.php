<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Danilo Tonato' ?></title>
    <!-- Estilos globales -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Iconos Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Fuente Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Fondo fijo de montaña con overlay oscuro -->
    <div class="fondo-montania"></div>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar glass">
        <div class="nav-brand">
            <i class="fas fa-mountain"></i>
            <span>Danilo Tonato</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Inicio</a></li>
            <li><a href="perfil.php">Sobre mí</a></li>
            <li><a href="catalogo.php">Catálogo</a></li>
            <li><a href="contacto.php" class="btn-contacto">Contacto</a></li>
        </ul>
    </nav>