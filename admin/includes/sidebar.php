<?php
/**
 * Admin - Sidebar
 */
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="sidebar-logo">
            <h2>Scissor Seven</h2>
            <span>Admin Panel</span>
        </a>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li><a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Dashboard
            </a></li>
            <li><a href="<?= BASE_URL ?>/admin/seasons.php" class="<?= strpos($_SERVER['PHP_SELF'], 'seasons') ? 'active' : '' ?>">
                <i class="fas fa-layer-group"></i> Temporadas
            </a></li>
            <li><a href="<?= BASE_URL ?>/admin/episodes.php" class="<?= strpos($_SERVER['PHP_SELF'], 'episodes') ? 'active' : '' ?>">
                <i class="fas fa-video"></i> Episodios
            </a></li>
            <li><a href="<?= BASE_URL ?>/admin/comments.php" class="<?= strpos($_SERVER['PHP_SELF'], 'comments') ? 'active' : '' ?>">
                <i class="fas fa-comments"></i> Comentarios
            </a></li>
            <li><a href="<?= BASE_URL ?>/admin/users.php" class="<?= strpos($_SERVER['PHP_SELF'], 'users') ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Usuarios
            </a></li>
            <li><a href="<?= BASE_URL ?>/admin/intro.php" class="<?= strpos($_SERVER['PHP_SELF'], 'intro') ? 'active' : '' ?>">
                <i class="fas fa-film"></i> Intro Personalizada
            </a></li>
            <li><a href="<?= BASE_URL ?>/admin/settings.php" class="<?= strpos($_SERVER['PHP_SELF'], 'settings') ? 'active' : '' ?>">
                <i class="fas fa-cog"></i> Configuracion
            </a></li>
        </ul>
    </nav>
    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>/index.php" class="sidebar-back">
            <i class="fas fa-arrow-left"></i> Volver al Sitio
        </a>
        <a href="<?= BASE_URL ?>/logout.php" class="sidebar-logout">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesion
        </a>
    </div>
</aside>
<div class="admin-main">
<button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
