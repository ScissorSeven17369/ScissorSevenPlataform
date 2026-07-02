<?php
/**
 * Punto de entrada principal
 * Redirige a la pagina de inicio
 */

require_once __DIR__ . '/config/init.php';
Auth::intentarRecordarSesion();

// Cargar la vista principal
require_once __DIR__ . '/views/home.php';
