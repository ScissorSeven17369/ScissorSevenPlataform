<?php
/**
 * Archivo de inicializacion
 * 
 * Carga todas las configuraciones, inicia la sesion,
 * y configura el manejo de errores.
 */

// - Cargar configuraciones
require_once __DIR__ . DIRECTORY_SEPARATOR . 'database.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'app.php';

// - Iniciar sesion si no esta iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// - Funciones globales
require_once INCLUDES_PATH . 'functions.php';
require_once INCLUDES_PATH . 'auth.php';

// - Manejo de errores en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// - Headers de seguridad
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

// - Cargar modelos automaticamente
spl_autoload_register(function ($clase) {
    $archivo = MODELS_PATH . $clase . '.php';
    if (file_exists($archivo)) {
        require_once $archivo;
    }
});
