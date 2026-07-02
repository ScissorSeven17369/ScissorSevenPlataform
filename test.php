<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>PHP Version: " . PHP_VERSION . "</h2>";

echo "<h3>Extensiones:</h3>";
echo "PDO: " . (extension_loaded('pdo') ? 'OK' : 'NO') . "<br>";
echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? 'OK' : 'NO') . "<br>";
echo "GD: " . (extension_loaded('gd') ? 'OK' : 'NO') . "<br>";

echo "<h3>Probando config:</h3>";
try {
    require_once __DIR__ . '/config/database.php';
    $db = Database::obtenerInstancia();
    echo "Conexion DB: OK<br>";
} catch (Exception $e) {
    echo "Error DB: " . $e->getMessage() . "<br>";
}

echo "<h3>Probando carga de archivos:</h3>";
$files = [
    'config/database.php',
    'config/app.php',
    'config/init.php',
    'includes/functions.php',
    'includes/auth.php',
    'includes/header.php',
    'models/Usuario.php',
    'models/Temporada.php',
    'models/Episodio.php',
];
foreach ($files as $f) {
    $path = __DIR__ . '/' . $f;
    echo $f . ": " . (file_exists($path) ? 'OK' : 'NO EXISTE') . "<br>";
}

echo "<h3>Probando init.php:</h3>";
try {
    require_once __DIR__ . '/config/init.php';
    echo "Init cargado correctamente<br>";
    echo "BASE_URL: " . BASE_URL . "<br>";
    echo "BASE_PATH: " . BASE_PATH . "<br>";
} catch (Exception $e) {
    echo "Error init: " . $e->getMessage() . "<br>";
}
