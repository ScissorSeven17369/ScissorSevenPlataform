<?php
/**
 * AJAX - Mark episode as completed
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();

if (!esta_logueado()) {
    http_response_code(401);
    exit;
}

$episodio_id = (int)($_POST['episodio_id'] ?? 0);
if ($episodio_id) {
    $episodioModel = new Episodio();
    $episodioModel->marcarCompletado($_SESSION['usuario_id'], $episodio_id);
}
