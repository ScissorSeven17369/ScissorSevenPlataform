<?php
/**
 * AJAX - Handle likes/dislikes
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();

header('Content-Type: application/json');

if (!esta_logueado()) {
    echo json_encode(['exito' => false, 'mensaje' => 'Debes iniciar sesion.']);
    exit;
}

$episodio_id = (int)($_POST['episodio_id'] ?? 0);
$tipo = $_POST['tipo'] ?? '';

if (!$episodio_id || !in_array($tipo, ['like', 'dislike'])) {
    echo json_encode(['exito' => false, 'mensaje' => 'Datos invalidos.']);
    exit;
}

$episodioModel = new Episodio();
$resultado = $episodioModel->procesarVoto($episodio_id, $_SESSION['usuario_id'], $tipo);

if ($resultado['exito']) {
    $episodio = $episodioModel->obtenerPorId($episodio_id);
    $resultado['likes'] = $episodio['likes'];
    $resultado['dislikes'] = $episodio['dislikes'];

    // Determinar el voto actual
    $voto = $episodioModel->obtenerVotoUsuario($episodio_id, $_SESSION['usuario_id']);
    $resultado['voto_actual'] = $voto ? $voto['tipo'] : null;
}

echo json_encode($resultado);
