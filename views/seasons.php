<?php
/**
 * Pagina de temporadas
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();

$temporadaModel = new Temporada();
$episodioModel = new Episodio();

$temporada_id = (int)get('id');
$temporadas = $temporadaModel->obtenerActivas();

if ($temporada_id) {
    $temporada = $temporadaModel->obtenerPorId($temporada_id);
    if ($temporada) {
        $episodios = $episodioModel->obtenerPorTemporada($temporada_id);
    } else {
        redirect(BASE_URL . '/views/seasons.php');
    }
} else {
    $temporada = null;
    $episodios = [];
}

$titulo = $temporada ? h($temporada['nombre']) : 'Temporadas';
require_once INCLUDES_PATH . 'header.php';
?>

<div class="seasons-page">
    <?php if ($temporada): ?>
        <!-- Banner de temporada -->
        <div class="season-banner" 
             <?php if ($temporada['banner']): ?>
                 style="background-image: linear-gradient(to right, rgba(20,20,20,0.95), rgba(20,20,20,0.5)), url('<?= UPLOADS_URL ?>/banners/<?= h($temporada['banner']) ?>');"
             <?php else: ?>
                 style="background: linear-gradient(135deg, #1a1a2e, #16213e);"
             <?php endif; ?>
        >
            <div class="season-banner-content">
                <?php if ($temporada['poster']): ?>
                    <img src="<?= UPLOADS_URL ?>/posters/<?= h($temporada['poster']) ?>" alt="" class="season-poster">
                <?php endif; ?>
                <div class="season-banner-info">
                    <h1><?= h($temporada['nombre']) ?></h1>
                    <div class="season-meta">
                        <span><?= $temporada['total_episodios'] ?> Episodios</span>
                    </div>
                    <?php if ($temporada['descripcion']): ?>
                        <p><?= nl2br(h($temporada['descripcion'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Lista de episodios -->
        <div class="season-episodes">
            <h2>Episodios</h2>
            <?php if (!empty($episodios)): ?>
                <?php foreach ($episodios as $index => $ep): ?>
                <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $ep['id'] ?>" class="episode-row">
                    <span class="episode-row-num"><?= $ep['numero'] ?></span>
                    <div class="episode-row-img">
                        <?php if ($ep['miniatura']): ?>
                            <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($ep['miniatura']) ?>" alt="">
                        <?php else: ?>
                            <div class="episode-row-placeholder"><i class="fas fa-play"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="episode-row-info">
                        <h3><?= h($ep['titulo']) ?></h3>
                        <div class="episode-row-meta">
                            <span><?= formatear_duracion($ep['duracion']) ?></span>
                            <span><i class="fas fa-eye"></i> <?= formatear_numero($ep['visualizaciones']) ?></span>
                        </div>
                        <?php if ($ep['sinopsis']): ?>
                            <p><?= h(substr($ep['sinopsis'], 0, 200)) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="episode-row-action">
                        <i class="fas fa-play-circle"></i>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-episodes">No hay episodios disponibles en esta temporada.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <!-- Grid de temporadas -->
        <div class="seasons-grid-container">
            <h1>Todas las Temporadas</h1>
            <div class="seasons-grid seasons-grid-lg">
                <?php foreach ($temporadas as $t): ?>
                <a href="<?= BASE_URL ?>/views/seasons.php?id=<?= $t['id'] ?>" class="season-card season-card-lg">
                    <?php if ($t['poster']): ?>
                        <img src="<?= UPLOADS_URL ?>/posters/<?= h($t['poster']) ?>" alt="" class="season-card-img">
                    <?php else: ?>
                        <div class="season-card-placeholder">
                            <i class="fas fa-tv"></i>
                            <span><?= h($t['nombre']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="season-card-overlay">
                        <h3><?= h($t['nombre']) ?></h3>
                        <p><?= h($t['descripcion'] ? substr($t['descripcion'], 0, 100) : '') ?></p>
                        <span class="season-card-count"><?= $t['total_episodios'] ?> episodios</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once INCLUDES_PATH . 'footer.php'; ?>
