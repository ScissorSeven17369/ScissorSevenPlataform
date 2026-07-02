<?php
/**
 * Pagina de favoritos del usuario
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();
requiere_autenticacion();

$favoritoModel = new Favorito();
$favoritos = $favoritoModel->obtenerPorUsuario($_SESSION['usuario_id']);

$titulo = 'Mis Favoritos';
require_once INCLUDES_PATH . 'header.php';
?>

<div class="favorites-page">
    <div class="page-header">
        <h1>Mis Favoritos</h1>
        <?php if (!empty($favoritos)): ?>
            <span><?= count($favoritos) ?> episodios</span>
        <?php endif; ?>
    </div>

    <?php if (!empty($favoritos)): ?>
    <div class="episode-grid">
        <?php foreach ($favoritos as $fav): ?>
        <div class="episode-card" data-fav-id="<?= $fav['episodio_id'] ?>">
            <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $fav['episodio_id'] ?>">
                <div class="episode-card-img">
                    <?php if ($fav['miniatura']): ?>
                        <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($fav['miniatura']) ?>" alt="" loading="lazy">
                    <?php else: ?>
                        <div class="episode-card-placeholder"><i class="fas fa-heart"></i></div>
                    <?php endif; ?>
                    <div class="episode-card-overlay"><i class="fas fa-play"></i></div>
                    <span class="episode-card-duration"><?= formatear_duracion($fav['duracion']) ?></span>
                </div>
                <div class="episode-card-body">
                    <h3 class="episode-card-title"><?= h($fav['titulo']) ?></h3>
                    <p class="episode-card-meta">
                        <?= h($fav['temporada_nombre']) ?> · Ep. <?= $fav['numero'] ?>
                    </p>
                    <div class="episode-card-stats">
                        <span><i class="fas fa-eye"></i> <?= formatear_numero($fav['visualizaciones']) ?></span>
                    </div>
                </div>
            </a>
            <button class="btn btn-sm btn-outline remove-fav" data-episodio="<?= $fav['episodio_id'] ?>">
                <i class="fas fa-trash"></i> Quitar
            </button>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-heart"></i>
        <h3>No tienes favoritos</h3>
        <p>Agrega episodios a tu lista de favoritos para verlos despues.</p>
        <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">Explorar Episodios</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once INCLUDES_PATH . 'footer.php'; ?>
