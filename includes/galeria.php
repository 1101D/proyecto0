<?php
/**
 * Galería de proyectos en grupos con título.
 * Necesita: $proyectos, $galeria y $pagina (1 = portafolio, 2+ = proyectos.php).
 */
$porPagina    = $galeria['espacios'];
$totalPaginas = max(2, (int) ceil(count($proyectos) / $porPagina)); // siempre existe la página 2
$lote         = array_slice($proyectos, ($pagina - 1) * $porPagina, $porPagina);
$grupos       = array_chunk(array_pad($lote, $porPagina, null), $galeria['por_grupo']);
$primerGrupo  = ($pagina - 1) * count($grupos);
?>
            <?php foreach ($grupos as $n => $grupo): ?>
            <div class="project-group<?= $n >= $galeria['grupos_visibles'] ? ' is-hidden" data-extra="' : '' ?>">
                <h3 class="group-title"><span><?= e($galeria['titulos'][$primerGrupo + $n] ?? 'Más proyectos') ?></span></h3>
                <div class="gallery-grid">
                    <?php foreach ($grupo as $proyecto): ?>
                    <?php if ($proyecto === null): ?>
                        <div class="project-slot" aria-hidden="true">
                            <span class="slot-icon">+</span>
                            <span>Próximo proyecto</span>
                        </div>
                    <?php else:
                        $enVivo = tieneEnlace($proyecto['demo']);
                    ?>
                            <article
                                class="project-card reveal <?= $enVivo ? 'is-live' : 'is-upcoming' ?>"
                                data-categoria="<?= e($proyecto['categoria']) ?>"
                                data-titulo="<?= e($proyecto['titulo']) ?>"
                                data-descripcion="<?= e($proyecto['descripcion']) ?>"
                                data-imagen="<?= e($proyecto['imagen']) ?>"
                                data-stack="<?= e(implode('|', $proyecto['stack'])) ?>"
                                data-demo="<?= e($proyecto['demo']) ?>"
                                data-repo="<?= e($proyecto['repo']) ?>"
                                <?php if (!empty($proyecto['demo_credenciales'])): ?>
                                    data-demo-email="<?= e($proyecto['demo_credenciales']['email']) ?>"
                                    data-demo-password="<?= e($proyecto['demo_credenciales']['password']) ?>"
                                <?php endif; ?>
                            >
                                <div class="project-thumb">
                                    <img src="<?= e($proyecto['imagen']) ?>" alt="<?= e($proyecto['titulo']) ?>" loading="lazy">
                                    <?php if ($enVivo): ?>
                                        <span class="project-live"><span class="pulse-dot"></span> En vivo</span>
                                    <?php endif; ?>
                                    <span class="project-status"><?= e($proyecto['estado']) ?></span>
                                </div>
                                <div class="project-body">
                                    <h3><?= e($proyecto['titulo']) ?></h3>
                                    <div class="project-details">
                                    <p><?= e($proyecto['descripcion']) ?></p>
                                    <ul class="stack-list">
                                        <?php foreach ($proyecto['stack'] as $tech): ?>
                                            <li><?= e($tech) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php if (!empty($proyecto['demo_credenciales'])): ?>
                                        <p class="demo-credentials">
                                            Demo: <code><?= e($proyecto['demo_credenciales']['email']) ?></code> / <code><?= e($proyecto['demo_credenciales']['password']) ?></code>
                                        </p>
                                    <?php endif; ?>
                                    <div class="project-links">
                                        <?php if ($enVivo): ?>
                                            <a class="link-primary" href="<?= e($proyecto['demo']) ?>" onclick="event.stopPropagation()" target="_blank" rel="noopener">Probar demo &rarr;</a>
                                        <?php endif; ?>
                                        <?php if (tieneEnlace($proyecto['repo'])): ?>
                                            <a href="<?= e($proyecto['repo']) ?>" onclick="event.stopPropagation()" target="_blank" rel="noopener">Código &rarr;</a>
                                        <?php endif; ?>
                                        <?php if (!$enVivo && !tieneEnlace($proyecto['repo'])): ?>
                                            <span class="soon">Próximamente</span>
                                        <?php endif; ?>
                                    </div>
                                    </div>
                                </div>
                            </article>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="ver-mas-wrap">
                <?php if (count($grupos) > $galeria['grupos_visibles']): ?>
                    <button type="button" class="btn ver-mas-btn" aria-expanded="false">Ver más proyectos &darr;</button>
                <?php endif; ?>
                <?php if ($pagina < $totalPaginas): ?>
                    <a class="btn btn-primary btn-glow otra-pagina-btn" href="proyectos.php?pagina=<?= $pagina + 1 ?>">
                        Ver <?= $porPagina ?> proyectos más &rarr;
                    </a>
                <?php endif; ?>
            </div>

