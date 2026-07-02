<?php
/**
 * Cierre de sesion
 */
require_once __DIR__ . '/config/init.php';
Auth::logout();
guardar_mensaje_flash('Sesion cerrada exitosamente.', 'success');
redirect(BASE_URL . '/index.php');
