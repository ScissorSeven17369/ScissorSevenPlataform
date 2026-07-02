<?php
/**
 * AJAX - Save watch progress
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();

if (!esta_logueado()) {
    http_response_code(401);
    exit;
}

$episodio_id = (int)($_POST['episodio_id'] ?? 0);
$temporada_id = (int)($_POST['temporada_id'] ?? 0);
$tiempo = (int)($_POST['tiempo'] ?? 0);

if ($episodio_id && $temporada_id) {
    $episodioModel = new Episodio();
    $episodioModel->guardarProgreso($_SESSION['usuario_id'], $episodio_id, $temporada_id, $tiempo);
}
