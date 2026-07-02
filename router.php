<?php
/**
 * Router principal
 * 
 * Redirige las peticiones segun la URL amigable.
 * Por ahora redirige a index.php como punto de entrada unico.
 */

$request = $_SERVER['REQUEST_URI'];
$base = dirname($_SERVER['SCRIPT_NAME']);

// Limpiar la URL
$path = str_replace($base, '', parse_url($request, PHP_URL_PATH));
$path = trim($path, '/');
$segments = $path ? explode('/', $path) : [];

// Enrutamiento simple
if (empty($segments[0])) {
    require_once __DIR__ . '/views/home.php';
} else {
    $page = $segments[0];
    $allowed_pages = [
        'login' => '/views/login.php',
        'register' => '/views/register.php',
        'logout' => '/logout.php',
        'forgot-password' => '/views/forgot-password.php',
        'reset-password' => '/views/reset-password.php',
        'profile' => '/views/profile.php',
        'watch' => '/views/watch.php',
        'seasons' => '/views/seasons.php',
        'season' => '/views/season.php',
        'search' => '/views/search.php',
        'favorites' => '/views/favorites.php',
        'history' => '/views/history.php',
        'admin' => '/admin/dashboard.php',
    ];

    if (isset($allowed_pages[$page])) {
        require_once __DIR__ . $allowed_pages[$page];
    } else {
        http_response_code(404);
        require_once __DIR__ . '/views/404.php';
    }
}
