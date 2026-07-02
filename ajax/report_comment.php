<?php
/**
 * AJAX - Report comment
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();

header('Content-Type: application/json');

if (!esta_logueado()) {
    echo json_encode(['exito' => false, 'mensaje' => 'Debes iniciar sesion.']);
    exit;
}

$comentario_id = (int)($_POST['comentario_id'] ?? 0);
if (!$comentario_id) {
    echo json_encode(['exito' => false, 'mensaje' => 'Datos invalidos.']);
    exit;
}

$comentarioModel = new Comentario();
$resultado = $comentarioModel->reportar($comentario_id);

echo json_encode(['exito' => $resultado, 'mensaje' => 'Comentario reportado. Gracias.']);
