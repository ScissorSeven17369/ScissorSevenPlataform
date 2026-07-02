<?php
/**
 * Punto de entrada principal
 * 
 * Carga la configuracion inicial y la pagina principal.
 */

require_once __DIR__ . '/config/init.php';
Auth::intentarRecordarSesion();

$titulo = 'Inicio';
$scripts_adicionales = ['player.js'];

// Obtener datos para la pagina principal
$episodioModel = new Episodio();
$temporadaModel = new Temporada();

$ultimos_episodios = $episodioModel->obtenerRecientes(12);
$populares = $episodioModel->obtenerPopulares(10);
$recomendados = $episodioModel->obtenerRecomendados(10);
$temporadas = $temporadaModel->obtenerActivas();
$primer_episodio = !empty($ultimos_episodios) ? $ultimos_episodios[0] : null;
$continuar_viendo = [];

if (esta_logueado()) {
    $usuarioModel = new Usuario();
    $continuar_viendo = $usuarioModel->obtenerContinuarViendo($_SESSION['usuario_id']);
}

require_once INCLUDES_PATH . 'header.php';
?>

<!-- Banner principal -->
<section class="hero-banner" 
    <?php if ($primer_episodio && $primer_episodio['poster']): ?>
        style="background-image: linear-gradient(to right, rgba(20,20,20,0.95) 0%, rgba(20,20,20,0.7) 50%, rgba(20,20,20,0.3) 100%), url('<?= UPLOADS_URL ?>/posters/<?= h($primer_episodio['poster']) ?>');"
    <?php else: ?>
        style="background: linear-gradient(135deg, #141414 0%, #1a1a2e 50%, #16213e 100%);"
    <?php endif; ?>
>
    <div class="hero-content">
        <div class="hero-badge">Nuevo Episodio</div>
        <h1 class="hero-title">
            <?php if ($primer_episodio): ?>
                <?= h($primer_episodio['titulo']) ?>
            <?php else: ?>
                Bienvenido a Scissor Seven
            <?php endif; ?>
        </h1>
        <?php if ($primer_episodio): ?>
            <div class="hero-meta">
                <span class="hero-season">Temporada <?= h($primer_episodio['temporada_numero'] ?? '') ?></span>
                <span class="hero-episode">Episodio <?= h($primer_episodio['numero']) ?></span>
                <span class="hero-duration"><?= formatear_duracion($primer_episodio['duracion']) ?></span>
            </div>
            <p class="hero-synopsis"><?= h(substr($primer_episodio['sinopsis'] ?? 'Disfruta de la temporada mas reciente de Scissor Seven.', 0, 300)) ?></p>
        <?php else: ?>
            <p class="hero-synopsis">Disfruta de todos los episodios de Scissor Seven. Una serie de animacion china que sigue las aventuras de Seven, un peleador que trabaja como barbero.</p>
        <?php endif; ?>
        <div class="hero-actions">
            <?php if ($primer_episodio): ?>
                <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $primer_episodio['id'] ?>" class="btn btn-hero btn-primary">
                    <i class="fas fa-play"></i> Ver Ahora
                </a>
            <?php endif; ?>
            <?php if (!empty($continuar_viendo)): ?>
                <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $continuar_viendo[0]['episodio_id'] ?>" class="btn btn-hero btn-secondary">
                    <i class="fas fa-play-circle"></i> Continuar Viendo
                </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/views/seasons.php" class="btn btn-hero btn-outline">
                <i class="fas fa-list"></i> Explorar Temporadas
            </a>
        </div>
    </div>
</section>

<!-- Contenido principal -->
<div class="content-container">

    <!-- Continuar viendo -->
    <?php if (!empty($continuar_viendo)): ?>
    <section class="content-section">
        <div class="section-header">
            <h2 class="section-title">Continuar Viendo</h2>
            <a href="<?= BASE_URL ?>/views/history.php" class="section-link">Ver todo</a>
        </div>
        <div class="episode-carousel">
            <button class="carousel-btn carousel-prev" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button>
            <div class="carousel-track">
                <?php foreach ($continuar_viendo as $item): ?>
                <div class="episode-card">
                    <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $item['episodio_id'] ?>">
                        <div class="episode-card-img">
                            <?php if ($item['miniatura']): ?>
                                <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($item['miniatura']) ?>" 
                                     alt="<?= h($item['titulo']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="episode-card-placeholder">
                                    <i class="fas fa-play-circle"></i>
                                </div>
                            <?php endif; ?>
                            <div class="episode-card-overlay">
                                <i class="fas fa-play"></i>
                            </div>
                            <div class="episode-card-progress">
                                <div class="progress-bar" style="width: <?= $item['tiempo_video'] > 0 ? min(100, ($item['tiempo_video'] / ($item['duracion'] ?: 1)) * 100) : 0 ?>%"></div>
                            </div>
                        </div>
                        <div class="episode-card-info">
                            <h4><?= h($item['titulo']) ?></h4>
                            <p><?= h($item['temporada_nombre']) ?> · Ep. <?= $item['numero'] ?></p>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-btn carousel-next" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button>
        </div>
    </section>
    <?php endif; ?>

    <!-- Ultimos episodios -->
    <section class="content-section">
        <div class="section-header">
            <h2 class="section-title">Ultimos Episodios</h2>
            <a href="<?= BASE_URL ?>/views/seasons.php" class="section-link">Ver todos</a>
        </div>
        <div class="episode-grid">
            <?php foreach ($ultimos_episodios as $episodio): ?>
            <div class="episode-card episode-card-lg">
                <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $episodio['id'] ?>">
                    <div class="episode-card-img">
                        <?php if ($episodio['miniatura']): ?>
                            <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($episodio['miniatura']) ?>" 
                                 alt="<?= h($episodio['titulo']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="episode-card-placeholder">
                                <i class="fas fa-film"></i>
                            </div>
                        <?php endif; ?>
                        <div class="episode-card-overlay">
                            <i class="fas fa-play"></i>
                        </div>
                        <span class="episode-card-duration"><?= formatear_duracion($episodio['duracion']) ?></span>
                    </div>
                    <div class="episode-card-body">
                        <h3 class="episode-card-title"><?= h($episodio['titulo']) ?></h3>
                        <p class="episode-card-meta">
                            Temp. <?= $episodio['temporada_numero'] ?> · Ep. <?= $episodio['numero'] ?>
                        </p>
                        <?php if ($episodio['sinopsis']): ?>
                            <p class="episode-card-desc"><?= h(substr($episodio['sinopsis'], 0, 100)) ?>...</p>
                        <?php endif; ?>
                        <div class="episode-card-stats">
                            <span><i class="fas fa-eye"></i> <?= formatear_numero($episodio['visualizaciones']) ?></span>
                            <span><i class="fas fa-heart"></i> <?= formatear_numero($episodio['likes']) ?></span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Episodios populares -->
    <?php if (!empty($populares)): ?>
    <section class="content-section">
        <div class="section-header">
            <h2 class="section-title">Episodios Populares</h2>
        </div>
        <div class="episode-carousel">
            <button class="carousel-btn carousel-prev" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button>
            <div class="carousel-track">
                <?php $rank = 0; ?>
                <?php foreach ($populares as $item): $rank++; ?>
                <div class="episode-card">
                    <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $item['id'] ?>">
                        <div class="episode-card-img">
                            <?php if ($item['miniatura']): ?>
                                <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($item['miniatura']) ?>" 
                                     alt="<?= h($item['titulo']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="episode-card-placeholder">
                                    <i class="fas fa-fire"></i>
                                </div>
                            <?php endif; ?>
                            <div class="episode-card-rank"><?= $rank ?></div>
                            <div class="episode-card-overlay">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="episode-card-info">
                            <h4><?= h($item['titulo']) ?></h4>
                            <p>Temp. <?= $item['temporada_numero'] ?> · Ep. <?= $item['numero'] ?></p>
                            <span class="episode-card-views"><i class="fas fa-eye"></i> <?= formatear_numero($item['visualizaciones']) ?></span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-btn carousel-next" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button>
        </div>
    </section>
    <?php endif; ?>

    <!-- Temporadas -->
    <?php if (!empty($temporadas)): ?>
    <section class="content-section">
        <div class="section-header">
            <h2 class="section-title">Temporadas</h2>
            <a href="<?= BASE_URL ?>/views/seasons.php" class="section-link">Ver todas</a>
        </div>
        <div class="seasons-grid">
            <?php foreach ($temporadas as $temporada): ?>
            <a href="<?= BASE_URL ?>/views/seasons.php?id=<?= $temporada['id'] ?>" class="season-card">
                <?php if ($temporada['poster']): ?>
                    <img src="<?= UPLOADS_URL ?>/posters/<?= h($temporada['poster']) ?>" 
                         alt="<?= h($temporada['nombre']) ?>" loading="lazy"
                         class="season-card-img">
                <?php else: ?>
                    <div class="season-card-placeholder">
                        <i class="fas fa-tv"></i>
                        <span><?= h($temporada['nombre']) ?></span>
                    </div>
                <?php endif; ?>
                <div class="season-card-overlay">
                    <h3><?= h($temporada['nombre']) ?></h3>
                    <span class="season-card-count"><?= $temporada['total_episodios'] ?> episodios</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Recomendados -->
    <?php if (!empty($recomendados)): ?>
    <section class="content-section">
        <div class="section-header">
            <h2 class="section-title">Recomendados para Ti</h2>
        </div>
        <div class="episode-carousel">
            <button class="carousel-btn carousel-prev" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button>
            <div class="carousel-track">
                <?php foreach ($recomendados as $item): ?>
                <div class="episode-card">
                    <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $item['id'] ?>">
                        <div class="episode-card-img">
                            <?php if ($item['miniatura']): ?>
                                <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($item['miniatura']) ?>" 
                                     alt="<?= h($item['titulo']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="episode-card-placeholder">
                                    <i class="fas fa-star"></i>
                                </div>
                            <?php endif; ?>
                            <div class="episode-card-overlay">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="episode-card-info">
                            <h4><?= h($item['titulo']) ?></h4>
                            <p>Temp. <?= $item['temporada_numero'] ?> · Ep. <?= $item['numero'] ?></p>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-btn carousel-next" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php require_once INCLUDES_PATH . 'footer.php'; ?>
