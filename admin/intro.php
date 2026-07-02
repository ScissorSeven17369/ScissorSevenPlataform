<?php
/**
 * Admin - Gestion de Intro Personalizada
 */
require_once __DIR__ . '/../config/init.php';
requiere_admin();

$introModel = new Intro();
$upload = new Upload(UPLOAD_INTROS, ['mp4', 'webm', 'ogg', 'jpg', 'jpeg', 'png', 'webp', 'mp3', 'wav'], MAX_UPLOAD_SIZE);

$mensaje = '';

if (es_post() && isset($_POST['guardar'])) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $datos = [
            'activo' => isset($_POST['activo']) ? 1 : 0,
            'duracion' => (int)post('duracion', 0),
            'skip_tiempo' => (int)post('skip_tiempo', 5)
        ];

        if (isset($_FILES['video_intro']) && $_FILES['video_intro']['error'] === UPLOAD_ERR_OK) {
            $r = $upload->subir($_FILES['video_intro'], 'intro_video');
            if ($r['exito']) $datos['video_intro'] = $r['nombre'];
        }
        if (isset($_FILES['imagen_intro']) && $_FILES['imagen_intro']['error'] === UPLOAD_ERR_OK) {
            $r = $upload->subir($_FILES['imagen_intro'], 'intro_img');
            if ($r['exito']) $datos['imagen_intro'] = $r['nombre'];
        }
        if (isset($_FILES['audio_intro']) && $_FILES['audio_intro']['error'] === UPLOAD_ERR_OK) {
            $r = $upload->subir($_FILES['audio_intro'], 'intro_audio');
            if ($r['exito']) $datos['audio_intro'] = $r['nombre'];
        }

        if ($introModel->guardar($datos)) {
            $mensaje = 'Intro actualizada exitosamente.';
        }
    }
}

$intro = $introModel->obtener();
$titulo = 'Intro Personalizada';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Intro Personalizada</h1>
    </div>

    <?php if ($mensaje): ?><div class="alert alert-success"><?= h($mensaje) ?></div><?php endif; ?>

    <div class="admin-form-card">
        <p>La intro se reproducira antes de cada episodio. Los usuarios podran saltarla despues de algunos segundos.</p>
        <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
            <?= campo_csrf() ?>
            <div class="form-checkbox" style="margin-bottom:20px;">
                <label>
                    <input type="checkbox" name="activo" value="1" <?= $intro && $intro['activo'] ? 'checked' : '' ?>>
                    <strong>Activar Intro</strong>
                </label>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Video Intro (MP4)</label>
                    <input type="file" name="video_intro" accept=".mp4,.webm,.ogg" class="form-control-file">
                    <?php if ($intro && $intro['video_intro']): ?>
                        <p class="file-info">Actual: <?= h($intro['video_intro']) ?></p>
                        <video src="<?= UPLOADS_URL ?>/intros/<?= h($intro['video_intro']) ?>" controls style="max-width:300px;margin-top:10px;"></video>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Imagen Intro</label>
                    <input type="file" name="imagen_intro" accept="image/*" class="form-control-file">
                    <?php if ($intro && $intro['imagen_intro']): ?>
                        <p class="file-info">Actual: <?= h($intro['imagen_intro']) ?></p>
                        <img src="<?= UPLOADS_URL ?>/intros/<?= h($intro['imagen_intro']) ?>" class="preview-img" style="max-width:200px;margin-top:10px;">
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Duracion (segundos)</label>
                    <input type="number" name="duracion" class="form-control" 
                           value="<?= $intro ? (int)$intro['duracion'] : 0 ?>" min="0">
                </div>
                <div class="form-group">
                    <label>Mostrar boton "Saltar" despues de (segundos)</label>
                    <input type="number" name="skip_tiempo" class="form-control" 
                           value="<?= $intro ? (int)$intro['skip_tiempo'] : 5 ?>" min="1" max="30">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="guardar" class="btn btn-primary">Guardar Intro</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
