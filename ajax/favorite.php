<?php
/**
 * AJAX - Manage favorites
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();

header('Content-Type: application/json');

if (!esta_logueado()) {
    echo json_encode(['exito' => false, 'mensaje' => 'Debes iniciar sesion.']);
    exit;
}

$episodio_id = (int)($_POST['episodio_id'] ?? 0);
if (!$episodio_id) {
    echo json_encode(['exito' => false, 'mensaje' => 'Datos invalidos.']);
    exit;
}

$favoritoModel = new Favorito();
$es_favorito = $favoritoModel->estaEnFavoritos($_SESSION['usuario_id'], $episodio_id);

if ($es_favorito) {
    $resultado = $favoritoModel->eliminar($_SESSION['usuario_id'], $episodio_id);
    $resultado['mensaje'] = 'Eliminado de favoritos';
    $resultado['es_favorito'] = false;
} else {
    $resultado = $favoritoModel->agregar($_SESSION['usuario_id'], $episodio_id);
    $resultado['mensaje'] = 'Agregado a favoritos';
    $resultado['es_favorito'] = true;
}

echo json_encode($resultado);
