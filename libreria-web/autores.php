<?php
require_once __DIR__ . '/config/database.php';

$tituloPagina = 'Autores';
$paginaActual = 'autores';

// Consulta con PDO: listado de autores
$sql = "SELECT id_autor, nombre, apellido, telefono, direccion, ciudad, estado, pais, cod_postal
        FROM autores
        ORDER BY apellido ASC, nombre ASC";

$stmt = $pdo->query($sql);
$autores = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-people-fill"></i> Listado de Autores</h1>
    <span class="badge bg-primary fs-6">Total: <?= count($autores) ?></span>
</div>

<?php if (count($autores) === 0): ?>
    <div class="alert alert-info">No hay autores registrados en este momento.</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($autores as $autor): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-person-badge text-primary"></i>
                            <?= htmlspecialchars(trim($autor['nombre'])) ?> <?= htmlspecialchars(trim($autor['apellido'])) ?>
                        </h5>
                        <p class="card-text mb-1">
                            <i class="bi bi-telephone"></i> <?= htmlspecialchars($autor['telefono']) ?>
                        </p>
                        <p class="card-text mb-1">
                            <i class="bi bi-geo-alt"></i>
                            <?= htmlspecialchars($autor['direccion']) ?>,
                            <?= htmlspecialchars($autor['ciudad']) ?>,
                            <?= htmlspecialchars($autor['estado']) ?>
                        </p>
                        <p class="card-text mb-0">
                            <i class="bi bi-flag"></i> <?= htmlspecialchars($autor['pais']) ?>
                            &mdash; C.P. <?= htmlspecialchars((string)$autor['cod_postal']) ?>
                        </p>
                    </div>
                    <div class="card-footer text-muted small">
                        ID: <?= htmlspecialchars($autor['id_autor']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
