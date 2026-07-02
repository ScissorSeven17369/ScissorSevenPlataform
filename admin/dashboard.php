<?php
/**
 * Admin - Dashboard
 * Panel principal de administracion con estadisticas.
 */
require_once __DIR__ . '/../config/init.php';
requiere_admin();

$episodioModel = new Episodio();
$temporadaModel = new Temporada();
$comentarioModel = new Comentario();
$usuarioModel = new Usuario();
$favoritoModel = new Favorito();

$stats = [
    'usuarios' => $usuarioModel->contarUsuarios(),
    'usuarios_activos' => $usuarioModel->contarUsuariosActivos(),
    'temporadas' => $temporadaModel->contarTemporadas(),
    'episodios' => $episodioModel->contarEpisodios(),
    'episodios_activos' => $episodioModel->contarActivos(),
    'visualizaciones' => $episodioModel->contarVisualizaciones(),
    'comentarios' => $comentarioModel->contarComentarios(),
    'likes' => $episodioModel->contarLikes(),
    'favoritos' => $favoritoModel->contarFavoritos(),
];

// Espacio utilizado en uploads
$espacio_total = 0;
foreach (['videos', 'posters', 'thumbnails', 'banners', 'avatars', 'intros'] as $dir) {
    $path = UPLOADS_PATH . $dir;
    if (is_dir($path)) {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
        foreach ($files as $file) {
            if ($file->isFile()) {
                $espacio_total += $file->getSize();
            }
        }
    }
}

$titulo = 'Panel de Administracion';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Dashboard</h1>
        <p>Bienvenido, <?= h($_SESSION['usuario_nombre']) ?></p>
    </div>

    <div class="stats-grid">
        <div class="stat-card stat-card-blue">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $stats['usuarios'] ?></span>
                <span class="stat-label">Usuarios Registrados</span>
            </div>
            <div class="stat-sub"><?= $stats['usuarios_activos'] ?> activos hoy</div>
        </div>
        <div class="stat-card stat-card-green">
            <div class="stat-icon"><i class="fas fa-video"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $stats['episodios'] ?></span>
                <span class="stat-label">Episodios</span>
            </div>
            <div class="stat-sub"><?= $stats['episodios_activos'] ?> activos</div>
        </div>
        <div class="stat-card stat-card-purple">
            <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $stats['temporadas'] ?></span>
                <span class="stat-label">Temporadas</span>
            </div>
        </div>
        <div class="stat-card stat-card-orange">
            <div class="stat-icon"><i class="fas fa-eye"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= formatear_numero($stats['visualizaciones']) ?></span>
                <span class="stat-label">Visualizaciones</span>
            </div>
        </div>
        <div class="stat-card stat-card-red">
            <div class="stat-icon"><i class="fas fa-comments"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= $stats['comentarios'] ?></span>
                <span class="stat-label">Comentarios</span>
            </div>
        </div>
        <div class="stat-card stat-card-pink">
            <div class="stat-icon"><i class="fas fa-thumbs-up"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= formatear_numero($stats['likes']) ?></span>
                <span class="stat-label">Likes</span>
            </div>
        </div>
        <div class="stat-card stat-card-teal">
            <div class="stat-icon"><i class="fas fa-heart"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= formatear_numero($stats['favoritos']) ?></span>
                <span class="stat-label">Favoritos</span>
            </div>
        </div>
        <div class="stat-card stat-card-dark">
            <div class="stat-icon"><i class="fas fa-database"></i></div>
            <div class="stat-info">
                <span class="stat-number"><?= number_format($espacio_total / (1024 * 1024), 1) ?>MB</span>
                <span class="stat-label">Espacio Usado</span>
            </div>
        </div>
    </div>

    <!-- Acciones rapidas -->
    <div class="quick-actions">
        <h2>Acciones Rapidas</h2>
        <div class="actions-grid">
            <a href="<?= BASE_URL ?>/admin/episodes.php?action=create" class="action-card">
                <i class="fas fa-plus-circle"></i>
                <span>Nuevo Episodio</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/seasons.php?action=create" class="action-card">
                <i class="fas fa-plus-circle"></i>
                <span>Nueva Temporada</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/comments.php" class="action-card">
                <i class="fas fa-flag"></i>
                <span>Comentarios Reportados</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/settings.php" class="action-card">
                <i class="fas fa-cog"></i>
                <span>Configuracion</span>
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
