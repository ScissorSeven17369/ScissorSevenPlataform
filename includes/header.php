<?php
/**
 * Header de la aplicacion
 * 
 * Incluye la estructura HTML inicial, meta tags, estilos,
 * y la barra de navegacion principal.
 */
require_once __DIR__ . '/../config/init.php';

// Intentar recordar sesion via cookie
Auth::intentarRecordarSesion();

$usuario = null;
if (esta_logueado()) {
    $usuarioModel = new Usuario();
    $usuario = $usuarioModel->obtenerPorId($_SESSION['usuario_id']);
}

$config_usuario = null;
if ($usuario) {
    $config_usuario = $usuarioModel->obtenerConfiguracion($usuario['id']);
}

$modo_oscuro = $config_usuario['modo_oscuro'] ?? 0;
?><!DOCTYPE html>
<html lang="es" data-theme="<?= $modo_oscuro ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= SITE_DESCRIPTION ?>">
    <meta name="theme-color" content="#141414">
    <meta name="robots" content="index, follow">
    <title><?= isset($titulo) ? h($titulo) . ' | ' : '' ?><?= SITE_NAME ?></title>

    <!-- CSS -->
    <link rel="stylesheet" href="<?= CSS_URL ?>/style.css">
    <?php if ($modo_oscuro): ?>
    <link rel="stylesheet" href="<?= CSS_URL ?>/dark-mode.css">
    <?php endif; ?>

    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>var BASE_URL = '<?= BASE_URL ?>';</script>
</head>
<body>
    <!-- Notificaciones flash -->
    <?php $mensaje = mensaje_flash('success'); if ($mensaje): ?>
        <div class="notificacion notificacion-success">
            <i class="fas fa-check-circle"></i>
            <span><?= h($mensaje) ?></span>
            <button class="notificacion-cerrar" onclick="this.parentElement.remove()">&times;</button>
        </div>
    <?php endif; ?>
    <?php $mensaje = mensaje_flash('error'); if ($mensaje): ?>
        <div class="notificacion notificacion-error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= h($mensaje) ?></span>
            <button class="notificacion-cerrar" onclick="this.parentElement.remove()">&times;</button>
        </div>
    <?php endif; ?>
    <?php $mensaje = mensaje_flash('mensaje'); if ($mensaje): ?>
        <div class="notificacion notificacion-info">
            <i class="fas fa-info-circle"></i>
            <span><?= h($mensaje) ?></span>
            <button class="notificacion-cerrar" onclick="this.parentElement.remove()">&times;</button>
        </div>
    <?php endif; ?>

    <!-- Barra de navegacion -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?= BASE_URL ?>" class="navbar-logo">
                <img src="<?= IMG_URL ?>/logo.png" alt="Scissor Seven" onerror="this.parentElement.innerHTML='<h1>Scissor Seven</h1>'">
            </a>

            <button class="navbar-toggle" id="navbarToggle" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>

            <div class="navbar-menu" id="navbarMenu">
                <ul class="navbar-links">
                    <li><a href="<?= BASE_URL ?>" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">Inicio</a></li>
                    <li><a href="<?= BASE_URL ?>/views/seasons.php" class="<?= strpos($_SERVER['PHP_SELF'], 'seasons') ? 'active' : '' ?>">Temporadas</a></li>
                </ul>

                <div class="navbar-search">
                    <form action="<?= BASE_URL ?>/views/search.php" method="GET" id="searchForm" autocomplete="off">
                        <div class="search-box">
                            <input type="text" name="q" id="searchInput" placeholder="Buscar episodios..." required>
                            <button type="submit"><i class="fas fa-search"></i></button>
                            <div class="search-results" id="searchResults"></div>
                        </div>
                    </form>
                </div>

                <div class="navbar-user">
                    <?php if (esta_logueado()): ?>
                        <div class="user-dropdown">
                            <button class="user-dropdown-btn" id="userDropdownBtn">
                                <img src="<?= UPLOADS_URL ?>/avatars/<?= h($usuario['avatar'] ?? 'default-avatar.png') ?>" 
                                     alt="Avatar" class="user-avatar-sm" 
                                     onerror="this.src='<?= IMG_URL ?>/default-avatar.png'">
                                <span class="user-name"><?= h($_SESSION['usuario_nombre']) ?></span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="user-dropdown-menu" id="userDropdownMenu">
                                <a href="<?= BASE_URL ?>/views/profile.php"><i class="fas fa-user"></i> Mi Perfil</a>
                                <a href="<?= BASE_URL ?>/views/favorites.php"><i class="fas fa-heart"></i> Favoritos</a>
                                <a href="<?= BASE_URL ?>/views/history.php"><i class="fas fa-history"></i> Historial</a>
                                <?php if (es_admin()): ?>
                                    <div class="dropdown-divider"></div>
                                    <a href="<?= BASE_URL ?>/admin/dashboard.php"><i class="fas fa-cog"></i> Panel Admin</a>
                                <?php endif; ?>
                                <div class="dropdown-divider"></div>
                                <a href="<?= BASE_URL ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesion</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/views/login.php" class="btn btn-primary btn-sm">Iniciar Sesion</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Overlay para movil -->
    <div class="navbar-overlay" id="navbarOverlay"></div>

    <main class="main-content">
