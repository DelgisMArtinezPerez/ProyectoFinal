<?php
require_once __DIR__ . '/config/database.php';

$tituloPagina = 'Libros';
$paginaActual = 'libros';

// Traducción de los tipos de libro (columna "tipo" en inglés en la BD original)
$tiposEnEspanol = [
    'business'      => 'Negocios',
    'mod_cook'      => 'Cocina Moderna',
    'popular_comp'  => 'Computación Popular',
    'psychology'    => 'Psicología',
    'trad_cook'     => 'Cocina Tradicional',
    'UNDECIDED'     => 'Sin definir',
];

// Consulta con PDO: listado de libros con el nombre de su editorial
$sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.total_ventas, t.fecha_pub,
               p.nombre_pub
        FROM titulos t
        LEFT JOIN publicadores p ON t.id_pub = p.id_pub
        ORDER BY t.titulo ASC";

$stmt = $pdo->query($sql);
$libros = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-journal-bookmark-fill"></i> Listado de Libros</h1>
    <span class="badge bg-primary fs-6">Total: <?= count($libros) ?></span>
</div>

<?php if (count($libros) === 0): ?>
    <div class="alert alert-info">No hay libros disponibles en este momento.</div>
<?php else: ?>
    <div class="table-responsive shadow-sm">
        <table class="table table-striped table-hover align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Código</th>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th>Fecha de publicación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($libros as $libro): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($libro['id_titulo']) ?></span></td>
                        <td><?= htmlspecialchars($libro['titulo']) ?></td>
                        <td><?= htmlspecialchars($tiposEnEspanol[$libro['tipo']] ?? $libro['tipo']) ?></td>
                        <td><?= htmlspecialchars($libro['nombre_pub'] ?? 'Sin editorial') ?></td>
                        <td>
                            <?= $libro['precio'] !== null ? '$' . number_format((float)$libro['precio'], 2) : 'N/D' ?>
                        </td>
                        <td><?= $libro['total_ventas'] !== null ? (int)$libro['total_ventas'] : 0 ?></td>
                        <td><?= $libro['fecha_pub'] ? date('d/m/Y', strtotime($libro['fecha_pub'])) : 'N/D' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
