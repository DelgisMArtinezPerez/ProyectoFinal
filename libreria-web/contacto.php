<?php
require_once __DIR__ . '/config/database.php';

$tituloPagina = 'Contacto';
$paginaActual = 'contacto';

$mensaje = '';
$tipoMensaje = ''; // success | danger
$nombre = $correo = $asunto = $comentario = '';

// Procesar el formulario cuando se envía por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre     = trim($_POST['nombre'] ?? '');
    $correo     = trim($_POST['correo'] ?? '');
    $asunto     = trim($_POST['asunto'] ?? '');
    $comentario = trim($_POST['comentario'] ?? '');

    $errores = [];

    if ($nombre === '') {
        $errores[] = 'El nombre es obligatorio.';
    }
    if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Debes ingresar un correo electrónico válido.';
    }
    if ($asunto === '') {
        $errores[] = 'El asunto es obligatorio.';
    }
    if ($comentario === '') {
        $errores[] = 'El comentario no puede estar vacío.';
    }

    if (empty($errores)) {
        try {
            $sql = "INSERT INTO contacto (fecha, nombre, correo, asunto, comentario)
                    VALUES (NOW(), :nombre, :correo, :asunto, :comentario)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre'     => $nombre,
                ':correo'     => $correo,
                ':asunto'     => $asunto,
                ':comentario' => $comentario,
            ]);

            $mensaje = '¡Gracias! Tu mensaje fue enviado correctamente. Te responderemos pronto.';
            $tipoMensaje = 'success';

            // Limpiar los campos tras un envío exitoso
            $nombre = $correo = $asunto = $comentario = '';
        } catch (PDOException $e) {
            $mensaje = 'Ocurrió un error al guardar tu mensaje. Intenta de nuevo más tarde.';
            $tipoMensaje = 'danger';
        }
    } else {
        $mensaje = implode(' ', $errores);
        $tipoMensaje = 'danger';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="mb-4"><i class="bi bi-envelope-fill"></i> Contáctanos</h1>
        <p class="text-muted">¿Tienes alguna pregunta sobre nuestros libros o autores? Escríbenos.</p>

        <?php if ($mensaje !== ''): ?>
            <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($mensaje) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="contacto.php" class="card shadow-sm p-4" novalidate>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" class="form-control" id="nombre" name="nombre"
                       value="<?= htmlspecialchars($nombre) ?>" required>
            </div>

            <div class="mb-3">
                <label for="correo" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" id="correo" name="correo"
                       value="<?= htmlspecialchars($correo) ?>" required>
            </div>

            <div class="mb-3">
                <label for="asunto" class="form-label">Asunto</label>
                <input type="text" class="form-control" id="asunto" name="asunto"
                       value="<?= htmlspecialchars($asunto) ?>" required>
            </div>

            <div class="mb-3">
                <label for="comentario" class="form-label">Comentario</label>
                <textarea class="form-control" id="comentario" name="comentario" rows="5" required><?= htmlspecialchars($comentario) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-send-fill"></i> Enviar mensaje
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
