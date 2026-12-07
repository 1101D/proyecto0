<?php
declare(strict_types=1);

require __DIR__ . '/includes/base.php';

$categorias = [
    'todos'    => 'Todos',
    'webapp'   => 'Web Apps',
    'ecommerce' => 'E-commerce',
    'api'      => 'APIs',
];

$demosEnVivo = count(array_filter($proyectos, fn ($p) => tieneEnlace($p['demo'])));
$tecnologias = count(array_unique(array_merge(...array_column($proyectos, 'stack'))));

$roles = [
    $perfil['titulo'],
    'Apps web con Laravel',
    'APIs REST y apps móviles',
    'Desarrollo asistido por IA',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($perfil['nombre']) ?> · Portafolio</title>
<meta name="description" content="<?= e($perfil['resumen']) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="scroll-progress" aria-hidden="true"></div>

<header class="site-header">
    <nav class="navbar container">
        <a href="#inicio" class="logo">&lt;<span>Dev</span>/&gt;</a>
        <ul class="nav-links">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#sobre-mi">Sobre mí</a></li>
            <li><a href="#proyectos">Proyectos</a></li>
            <li><a href="#contacto" class="nav-cta">Contacto</a></li>
        </ul>
        <button class="nav-toggle" aria-label="Abrir menú">&#9776;</button>
    </nav>
</header>

<main>
    <section id="inicio" class="hero">
        <div class="hero-blobs" aria-hidden="true">
            <span class="blob blob-1"></span>
            <span class="blob blob-2"></span>
            <span class="blob blob-3"></span>
        </div>
        <div class="hero-inner container">
            <span class="tag"><span class="pulse-dot"></span> Disponible para nuevos proyectos</span>
            <p class="hello">Hola, soy</p>
            <h1 class="gradient-text"><?= e($perfil['nombre']) ?></h1>
            <p class="subtitle">
                <span class="typed" data-roles="<?= e(json_encode($roles, JSON_UNESCAPED_UNICODE)) ?>"><?= e($perfil['titulo']) ?></span><span class="caret" aria-hidden="true"></span>
            </p>
            <p class="summary"><?= e($perfil['resumen']) ?></p>
            <div class="hero-actions">
                <a href="#proyectos" class="btn btn-primary btn-glow">Ver proyectos en vivo &rarr;</a>
                <a href="#contacto" class="btn btn-outline">Contactar</a>
            </div>

            <dl class="stats">
                <div class="stat">
                    <dt class="stat-num" data-count="<?= $demosEnVivo ?>">0</dt>
                    <dd>demos en vivo</dd>
                </div>
                <div class="stat">
                    <dt class="stat-num" data-count="<?= $tecnologias ?>">0</dt>
                    <dd>tecnologías usadas</dd>
                </div>
                <div class="stat">
                    <dt class="stat-num" data-count="2">0</dt>
                    <dd>apps móviles Flutter</dd>
                </div>
            </dl>
        </div>
        <a href="#sobre-mi" class="scroll-hint" aria-label="Bajar"><span></span></a>
    </section>

    <section id="sobre-mi" class="section">
        <div class="container">
            <div class="section-heading reveal">
                <span class="eyebrow">Sobre mí</span>
                <h2>Cómo trabajo</h2>
            </div>

            <div class="about-text reveal">
                <?php foreach ($perfil['sobre_mi'] as $parrafo): ?>
                    <p><?= e($parrafo) ?></p>
                <?php endforeach; ?>
            </div>

            <h3 class="about-subheading reveal">Habilidades y tecnologías</h3>
            <div class="skills-grid reveal">
                <?php foreach ($perfil['habilidades'] as $habilidad): ?>
                    <span class="skill-badge"><?= e($habilidad) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="proyectos" class="section">
        <div class="container">
            <div class="section-heading reveal">
                <span class="eyebrow">Galería</span>
                <h2>Proyectos con Laravel</h2>
                <p>Una selección de proyectos construidos con Laravel y su ecosistema. Los marcados <strong>En vivo</strong> puedes probarlos ahora mismo.</p>
            </div>

            <div class="filters reveal">
                <?php foreach ($categorias as $clave => $etiqueta): ?>
                    <button
                        class="filter-btn <?= $clave === 'todos' ? 'active' : '' ?>"
                        data-filter="<?= e($clave) ?>"
                    ><?= e($etiqueta) ?></button>
                <?php endforeach; ?>
            </div>

            <?php $pagina = 1; require __DIR__ . '/includes/galeria.php'; ?>

            <p class="empty-state">No hay proyectos en esta categoría todavía.</p>
        </div>
    </section>

    <section id="contacto" class="section">
        <div class="container">
            <div class="contact-card reveal">
                <div class="section-heading">
                    <span class="eyebrow">Contacto</span>
                    <h2>¿Hablamos de tu <span class="gradient-text">proyecto</span>?</h2>
                    <p>Estoy disponible para trabajos freelance y oportunidades a tiempo completo.</p>
                </div>
                <div class="contact-actions">
                    <a class="btn btn-primary btn-glow" href="#" data-abrir-asistente>💬 Chatea con mi asistente</a>
                    <a class="btn btn-outline" href="mailto:<?= e($perfil['email']) ?>"><?= e($perfil['email']) ?></a>
                    <a class="btn btn-outline" href="<?= e($perfil['github']) ?>" target="_blank" rel="noopener">GitHub</a>
                    <a class="btn btn-outline" href="<?= e($perfil['linkedin']) ?>" target="_blank" rel="noopener">LinkedIn</a>
                </div>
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

<div class="asistente">
    <section class="asistente-panel" hidden aria-label="<?= e($asistente['nombre']) ?>">
        <header class="asistente-header">
            <span class="asistente-avatar" aria-hidden="true">🤖</span>
            <div>
                <strong><?= e($asistente['nombre']) ?></strong>
                <small><span class="pulse-dot"></span> En línea · responde al instante</small>
            </div>
            <button type="button" class="asistente-cerrar" aria-label="Cerrar chat">&times;</button>
        </header>
        <div class="asistente-mensajes" aria-live="polite"></div>
        <form class="asistente-input">
            <input type="text" placeholder="Escribe tu pregunta…" maxlength="200" aria-label="Escribe tu pregunta">
            <button type="submit" aria-label="Enviar">&#10148;</button>
        </form>
    </section>
    <button type="button" class="asistente-toggle" aria-expanded="false" aria-label="Abrir asistente">
        <span class="asistente-burbuja-invitacion">¿Tienes preguntas? 👋</span>
        <span class="icono-abrir" aria-hidden="true">💬</span>
        <span class="icono-cerrar" aria-hidden="true">&times;</span>
    </button>
</div>

<script type="application/json" id="asistente-data"><?= json_encode($asistente, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/asistente.js"></script>
</body>
</html>
