<?php
declare(strict_types=1);

require __DIR__ . '/includes/base.php';

// Página 2 en adelante de la galería (la página 1 está en el portafolio).
$totalPaginas = max(2, (int) ceil(count($proyectos) / $galeria['espacios']));
$pagina = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT) ?: 2;

if ($pagina < 2) {
    header('Location: index.php#proyectos');
    exit;
}
if ($pagina > $totalPaginas) {
    header('Location: proyectos.php?pagina=' . $totalPaginas);
    exit;
}

$anterior = $pagina === 2 ? 'index.php#proyectos' : 'proyectos.php?pagina=' . ($pagina - 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Más proyectos · Página <?= $pagina ?> · <?= e($perfil['nombre']) ?></title>
<meta name="description" content="Más proyectos de <?= e($perfil['nombre']) ?>.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="scroll-progress" aria-hidden="true"></div>

<header class="site-header">
    <nav class="navbar container">
        <a href="index.php" class="logo">&lt;<span>Dev</span>/&gt;</a>
        <ul class="nav-links">
            <li><a href="index.php">&larr; Volver al portafolio</a></li>
            <li><a href="index.php#contacto" class="nav-cta">Contacto</a></li>
        </ul>
    </nav>
</header>

<main>
    <section id="proyectos" class="section pagina-proyectos">
        <div class="container">
            <div class="section-heading reveal">
                <span class="eyebrow">Galería · Página <?= $pagina ?> de <?= $totalPaginas ?></span>
                <h2>Más proyectos</h2>
                <p>Otros <?= $galeria['espacios'] ?> espacios con más trabajos. Pasa el mouse sobre un proyecto para ver sus detalles.</p>
            </div>

            <?php require __DIR__ . '/includes/galeria.php'; ?>

            <div class="paginacion">
                <a class="btn ver-mas-btn" href="<?= e($anterior) ?>">&larr; <?= $pagina === 2 ? 'Volver al portafolio' : 'Página anterior' ?></a>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container">
        &copy; <?= date('Y') ?> <?= e($perfil['nombre']) ?>. Hecho con Laravel, PHP y mucho café.
    </div>
</footer>

<?php require __DIR__ . '/includes/modal.php'; ?>

<script src="assets/js/main.js"></script>
</body>
</html>
