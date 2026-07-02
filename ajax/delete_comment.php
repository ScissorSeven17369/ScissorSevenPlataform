<?php
/**
 * AJAX - Delete comment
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
$resultado = $comentarioModel->eliminar(
    $comentario_id,
    $_SESSION['usuario_id'],
    es_admin()
);

echo json_encode(['exito' => $resultado, 'mensaje' => $resultado ? 'Comentario eliminado' : 'No tienes permisos']);
