<?php
/**
 * Pagina de historial del usuario
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();
requiere_autenticacion();

$usuarioModel = new Usuario();
$historial = $usuarioModel->obtenerHistorial($_SESSION['usuario_id']);

$titulo = 'Mi Historial';
require_once INCLUDES_PATH . 'header.php';
?>

<div class="history-page">
    <div class="page-header">
        <h1>Historial de Visualizacion</h1>
        <?php if (!empty($historial)): ?>
            <span><?= count($historial) ?> episodios</span>
        <?php endif; ?>
    </div>

    <?php if (!empty($historial)): ?>
    <div class="history-list">
        <?php foreach ($historial as $h): ?>
        <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $h['episodio_id'] ?>" class="history-item">
            <div class="history-item-img">
                <?php if ($h['miniatura']): ?>
                    <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($h['miniatura']) ?>" alt="">
                <?php else: ?>
                    <div class="history-placeholder"><i class="fas fa-history"></i></div>
                <?php endif; ?>
            </div>
            <div class="history-item-info">
                <h3><?= h($h['titulo']) ?></h3>
                <p class="history-item-meta">
                    <?= h($h['temporada_nombre']) ?> · Episodio <?= $h['numero'] ?> · <?= formatear_duracion($h['duracion']) ?>
                </p>
                <span class="history-item-date">Visto <?= tiempo_transcurrido($h['created_at']) ?></span>
            </div>
            <div class="history-item-action">
                <i class="fas fa-play-circle"></i>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-history"></i>
        <h3>No hay historial</h3>
        <p>Los episodios que veas apareceran aqui.</p>
        <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">Ver Episodios</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once INCLUDES_PATH . 'footer.php'; ?>
