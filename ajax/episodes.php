<?php
/**
 * AJAX - Get episodes for season selector
 */
require_once __DIR__ . '/../config/init.php';

$temporada_id = (int)($_GET['temporada_id'] ?? 0);
if (!$temporada_id) {
    exit;
}

$episodioModel = new Episodio();
$episodios = $episodioModel->obtenerPorTemporada($temporada_id);

foreach ($episodios as $ep):
?>
<a href="<?= BASE_URL ?>/views/watch.php?id=<?= $ep['id'] ?>" class="episode-list-item">
    <div class="episode-list-num"><?= $ep['numero'] ?></div>
    <div class="episode-list-img">
        <?php if ($ep['miniatura']): ?>
            <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($ep['miniatura']) ?>" alt="">
        <?php endif; ?>
    </div>
    <div class="episode-list-info">
        <h4><?= h($ep['titulo']) ?></h4>
        <span><?= formatear_duracion($ep['duracion']) ?></span>
    </div>
</a>
<?php endforeach; ?>
