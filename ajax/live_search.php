<?php
/**
 * AJAX - Live search
 */
require_once __DIR__ . '/../config/init.php';

header('Content-Type: application/json');

$termino = get('q', '');
if (strlen($termino) < 2) {
    echo json_encode([]);
    exit;
}

$episodioModel = new Episodio();
$resultados = $episodioModel->buscar($termino, 10);

$datos = array_map(function($item) {
    return [
        'id' => $item['id'],
        'titulo' => $item['titulo'],
        'numero' => $item['numero'],
        'miniatura' => $item['miniatura'],
        'temporada_numero' => $item['temporada_numero'],
        'temporada_nombre' => $item['temporada_nombre']
    ];
}, $resultados);

echo json_encode($datos);
