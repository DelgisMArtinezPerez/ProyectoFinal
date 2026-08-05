<?php
require_once __DIR__ . '/config/database.php';

$tituloPagina = 'Inicio';
$paginaActual = 'inicio';

// Pequeñas estadísticas para la portada
try {
    $totalLibros  = $pdo->query('SELECT COUNT(*) FROM titulos')->fetchColumn();
    $totalAutores = $pdo->query('SELECT COUNT(*) FROM autores')->fetchColumn();
    $totalEditoriales = $pdo->query('SELECT COUNT(*) FROM publicadores')->fetchColumn();
} catch (PDOException $e) {
    $totalLibros = $totalAutores = $totalEditoriales = 0;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="p-5 mb-4 bg-primary text-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold"><i class="bi bi-book-half"></i> Bienvenido a la Librería Online</h1>
    <p class="fs-5 col-md-8 mx-auto">
        Consulta nuestro catálogo de libros disponibles, conoce a los autores
        y contáctanos si tienes alguna pregunta.
    </p>
</div>

<div class="row g-4 text-center mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-journal-bookmark-fill fs-1 text-primary"></i>
                <h2 class="mt-2"><?= (int)$totalLibros ?></h2>
                <p class="text-muted mb-0">Libros disponibles</p>
                <a href="libros.php" class="btn btn-outline-primary btn-sm mt-3">Ver libros</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-people-fill fs-1 text-primary"></i>
                <h2 class="mt-2"><?= (int)$totalAutores ?></h2>
                <p class="text-muted mb-0">Autores registrados</p>
                <a href="autores.php" class="btn btn-outline-primary btn-sm mt-3">Ver autores</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-building-fill fs-1 text-primary"></i>
                <h2 class="mt-2"><?= (int)$totalEditoriales ?></h2>
                <p class="text-muted mb-0">Editoriales</p>
                <a href="contacto.php" class="btn btn-outline-primary btn-sm mt-3">Contáctanos</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
