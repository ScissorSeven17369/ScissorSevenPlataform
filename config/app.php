<?php
/**
 * Configuracion general de la aplicacion
 * 
 * Define constantes globales para rutas, URLs, y configuraciones
 * del sistema de streaming.
 */

// - Rutas del sistema
define('BASE_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('CONFIG_PATH', BASE_PATH . 'config' . DIRECTORY_SEPARATOR);
define('CONTROLLERS_PATH', BASE_PATH . 'controllers' . DIRECTORY_SEPARATOR);
define('MODELS_PATH', BASE_PATH . 'models' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', BASE_PATH . 'views' . DIRECTORY_SEPARATOR);
define('INCLUDES_PATH', BASE_PATH . 'includes' . DIRECTORY_SEPARATOR);
define('ASSETS_PATH', BASE_PATH . 'assets' . DIRECTORY_SEPARATOR);
define('UPLOADS_PATH', BASE_PATH . 'uploads' . DIRECTORY_SEPARATOR);

// - URLs (auto-detect base URL)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
define('BASE_URL', $protocol . '://' . $host . $scriptDir);
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOADS_URL', BASE_URL . '/uploads');
define('CSS_URL', ASSETS_URL . '/css');
define('JS_URL', ASSETS_URL . '/js');
define('IMG_URL', ASSETS_URL . '/img');

// - Configuracion general
define('SITE_NAME', 'Scissor Seven');
define('SITE_DESCRIPTION', 'Plataforma de streaming dedicada a la serie Scissor Seven');
define('ITEMS_PER_PAGE', 20);
define('MAX_UPLOAD_SIZE', 500 * 1024 * 1024); // 500MB en bytes
define('SESSION_LIFETIME', 86400 * 30); // 30 dias

// - Configuracion de subida
define('ALLOWED_VIDEO_EXTENSIONS', ['mp4', 'webm', 'ogg']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp', 'gif']);
define('MAX_IMAGE_SIZE', 10 * 1024 * 1024); // 10MB

// - Directorios de subida
define('UPLOAD_VIDEOS', UPLOADS_PATH . 'videos' . DIRECTORY_SEPARATOR);
define('UPLOAD_POSTERS', UPLOADS_PATH . 'posters' . DIRECTORY_SEPARATOR);
define('UPLOAD_THUMBNAILS', UPLOADS_PATH . 'thumbnails' . DIRECTORY_SEPARATOR);
define('UPLOAD_BANNERS', UPLOADS_PATH . 'banners' . DIRECTORY_SEPARATOR);
define('UPLOAD_AVATARS', UPLOADS_PATH . 'avatars' . DIRECTORY_SEPARATOR);
define('UPLOAD_INTROS', UPLOADS_PATH . 'intros' . DIRECTORY_SEPARATOR);

// - Zona horaria
date_default_timezone_set('America/Argentina/Buenos_Aires');
