<?php
/**
 * Pagina de busqueda
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();

$termino = get('q', '');
$resultados = [];

if ($termino) {
    $episodioModel = new Episodio();
    $resultados = $episodioModel->buscar($termino);
}

$titulo = $termino ? "Buscar: " . h($termino) : "Buscar";
require_once INCLUDES_PATH . 'header.php';
?>

<div class="search-page">
    <div class="search-page-header">
        <h1>Buscar Episodios</h1>
        <form action="" method="GET" class="search-page-form">
            <div class="search-page-box">
                <input type="text" name="q" class="form-control form-control-lg" 
                       placeholder="Buscar por titulo, temporada, numero..." 
                       value="<?= h($termino) ?>" autofocus>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Buscar</button>
            </div>
        </form>
    </div>

    <?php if ($termino): ?>
        <div class="search-results-count">
            <?php if (count($resultados) > 0): ?>
                <p>Se encontraron <?= count($resultados) ?> resultado(s) para "<strong><?= h($termino) ?></strong>"</p>
            <?php else: ?>
                <p>No se encontraron resultados para "<strong><?= h($termino) ?></strong>"</p>
            <?php endif; ?>
        </div>

        <?php if (!empty($resultados)): ?>
        <div class="search-results-list">
            <?php foreach ($resultados as $ep): ?>
            <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $ep['id'] ?>" class="search-result-item">
                <div class="search-result-img">
                    <?php if ($ep['miniatura']): ?>
                        <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($ep['miniatura']) ?>" alt="">
                    <?php else: ?>
                        <div class="search-result-placeholder"><i class="fas fa-film"></i></div>
                    <?php endif; ?>
                </div>
                <div class="search-result-info">
                    <h3><?= h($ep['titulo']) ?></h3>
                    <p class="search-result-meta">
                        <?= h($ep['temporada_nombre']) ?> · Episodio <?= $ep['numero'] ?> · <?= formatear_duracion($ep['duracion']) ?>
                    </p>
                    <?php if ($ep['sinopsis']): ?>
                        <p class="search-result-desc"><?= h(substr($ep['sinopsis'], 0, 150)) ?></p>
                    <?php endif; ?>
                    <span class="search-result-views"><i class="fas fa-eye"></i> <?= formatear_numero($ep['visualizaciones']) ?> visualizaciones</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="search-page-empty">
            <i class="fas fa-search"></i>
            <p>Ingresa un termino de busqueda para encontrar episodios</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once INCLUDES_PATH . 'footer.php'; ?>
