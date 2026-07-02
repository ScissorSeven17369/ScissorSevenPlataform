<?php
/**
 * Admin - Configuracion General
 */
require_once __DIR__ . '/../config/init.php';
requiere_admin();

$mensaje = '';

if (es_post() && isset($_POST['guardar'])) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $db = Database::obtenerInstancia();
        $configs = [
            'site_name' => post('site_name', SITE_NAME),
            'site_description' => post('site_description', ''),
            'items_per_page' => (int)post('items_per_page', 20),
            'max_upload_size' => (int)post('max_upload_size', 500),
            'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0'
        ];

        foreach ($configs as $clave => $valor) {
            $stmt = $db->preparar(
                "INSERT INTO configuracion (clave, valor) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE valor = ?"
            );
            $stmt->execute([$clave, $valor, $valor]);
        }
        $mensaje = 'Configuracion guardada.';
    }
}

// Obtener configuraciones actuales
$db = Database::obtenerInstancia();
$stmt = $db->preparar("SELECT * FROM configuracion");
$stmt->execute();
$configs = [];
foreach ($stmt->fetchAll() as $row) {
    $configs[$row['clave']] = $row['valor'];
}

$titulo = 'Configuracion';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Configuracion</h1>
    </div>

    <?php if ($mensaje): ?><div class="alert alert-success"><?= h($mensaje) ?></div><?php endif; ?>

    <div class="admin-form-card">
        <form method="POST" action="" class="admin-form">
            <?= campo_csrf() ?>
            <div class="form-group">
                <label>Nombre del Sitio</label>
                <input type="text" name="site_name" class="form-control" value="<?= h($configs['site_name'] ?? SITE_NAME) ?>">
            </div>
            <div class="form-group">
                <label>Descripcion del Sitio</label>
                <textarea name="site_description" class="form-control" rows="3"><?= h($configs['site_description'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Items por Pagina</label>
                    <input type="number" name="items_per_page" class="form-control" value="<?= $configs['items_per_page'] ?? 20 ?>" min="1">
                </div>
                <div class="form-group">
                    <label>Tamano Maximo de Subida (MB)</label>
                    <input type="number" name="max_upload_size" class="form-control" value="<?= $configs['max_upload_size'] ?? 500 ?>" min="1">
                </div>
            </div>
            <div class="form-checkbox">
                <label>
                    <input type="checkbox" name="maintenance_mode" value="1" <?= isset($configs['maintenance_mode']) && $configs['maintenance_mode'] === '1' ? 'checked' : '' ?>>
                    Modo Mantenimiento
                </label>
            </div>
            <div class="form-actions">
                <button type="submit" name="guardar" class="btn btn-primary">Guardar Configuracion</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
