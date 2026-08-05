<?php
// Nombre de la página activa para resaltar el menú (definido antes de incluir este archivo)
$paginaActual = $paginaActual ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($tituloPagina) ? htmlspecialchars($tituloPagina) . ' - Librería Online' : 'Librería Online' ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-book-half"></i> Librería Online
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'inicio' ? 'active fw-bold' : '' ?>" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'libros' ? 'active fw-bold' : '' ?>" href="libros.php">Libros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'autores' ? 'active fw-bold' : '' ?>" href="autores.php">Autores</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'contacto' ? 'active fw-bold' : '' ?>" href="contacto.php">Contacto</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5">
