<?php
/**
 * Admin - Gestion de Temporadas
 */
require_once __DIR__ . '/../config/init.php';
requiere_admin();

$temporadaModel = new Temporada();
$upload = new Upload(UPLOAD_POSTERS, ['jpg', 'jpeg', 'png', 'webp'], MAX_IMAGE_SIZE);
$upload_banner = new Upload(UPLOAD_BANNERS, ['jpg', 'jpeg', 'png', 'webp'], MAX_IMAGE_SIZE);

$mensaje = '';
$error = '';

// Crear temporada
if (isset($_GET['action']) && $_GET['action'] === 'create' && es_post() && isset($_POST['crear'])) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $poster = null;
        $banner = null;

        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
            $r = $upload->subir($_FILES['poster']);
            if ($r['exito']) $poster = $r['nombre'];
        }
        if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
            $r = $upload_banner->subir($_FILES['banner']);
            if ($r['exito']) $banner = $r['nombre'];
        }

        $id = $temporadaModel->crear([
            'nombre' => post('nombre'),
            'numero' => (int)post('numero'),
            'descripcion' => post_raw('descripcion'),
            'poster' => $poster,
            'banner' => $banner,
            'estado' => post('estado', 'activo'),
            'orden' => (int)post('orden', 0)
        ]);

        if ($id) {
            $mensaje = 'Temporada creada exitosamente.';
        } else {
            $error = 'Error al crear la temporada.';
        }
    }
}

// Editar temporada
if (isset($_GET['action']) && $_GET['action'] === 'edit' && es_post() && isset($_POST['editar'])) {
    $id = (int)get('id');
    if (verificar_token_csrf(post('csrf_token'))) {
        $datos = [
            'nombre' => post('nombre'),
            'numero' => (int)post('numero'),
            'descripcion' => post_raw('descripcion'),
            'estado' => post('estado', 'activo'),
            'orden' => (int)post('orden', 0)
        ];

        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
            $r = $upload->subir($_FILES['poster']);
            if ($r['exito']) $datos['poster'] = $r['nombre'];
        }
        if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
            $r = $upload_banner->subir($_FILES['banner']);
            if ($r['exito']) $datos['banner'] = $r['nombre'];
        }

        if ($temporadaModel->actualizar($id, $datos)) {
            $mensaje = 'Temporada actualizada.';
        } else {
            $error = 'Error al actualizar.';
        }
    }
}

// Eliminar temporada
if (isset($_GET['action']) && $_GET['action'] === 'delete' && es_post()) {
    $id = (int)post('id');
    if (verificar_token_csrf(post('csrf_token'))) {
        if ($temporadaModel->eliminar($id)) {
            $mensaje = 'Temporada eliminada.';
        } else {
            $error = 'Error al eliminar.';
        }
    }
}

$accion = get('action', 'list');
$temporada_edit = null;
if ($accion === 'edit') {
    $temporada_edit = $temporadaModel->obtenerPorId((int)get('id'));
}
$temporadas = $temporadaModel->obtenerTodas();

$titulo = 'Gestion de Temporadas';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Temporadas</h1>
        <a href="?action=create" class="btn btn-primary">+ Nueva Temporada</a>
    </div>

    <?php if ($mensaje): ?><div class="alert alert-success"><?= h($mensaje) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

    <?php if ($accion === 'create' || ($accion === 'edit' && $temporada_edit)): ?>
        <div class="admin-form-card">
            <h2><?= $accion === 'create' ? 'Nueva Temporada' : 'Editar Temporada' ?></h2>
            <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
                <?= campo_csrf() ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required
                               value="<?= $temporada_edit ? h($temporada_edit['nombre']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Numero</label>
                        <input type="number" name="numero" class="form-control" required
                               value="<?= $temporada_edit ? $temporada_edit['numero'] : '' ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Orden</label>
                        <input type="number" name="orden" class="form-control"
                               value="<?= $temporada_edit ? $temporada_edit['orden'] : '0' ?>">
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                            <option value="activo" <?= $temporada_edit && $temporada_edit['estado'] === 'activo' ? 'selected' : '' ?>>Activo</option>
                            <option value="inactivo" <?= $temporada_edit && $temporada_edit['estado'] === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Descripcion</label>
                    <textarea name="descripcion" class="form-control" rows="4"><?= $temporada_edit ? h($temporada_edit['descripcion']) : '' ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Poster</label>
                        <input type="file" name="poster" accept="image/*" class="form-control-file">
                        <?php if ($temporada_edit && $temporada_edit['poster']): ?>
                            <img src="<?= UPLOADS_URL ?>/posters/<?= h($temporada_edit['poster']) ?>" class="preview-img" style="max-width:150px;margin-top:10px;">
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Banner</label>
                        <input type="file" name="banner" accept="image/*" class="form-control-file">
                        <?php if ($temporada_edit && $temporada_edit['banner']): ?>
                            <img src="<?= UPLOADS_URL ?>/banners/<?= h($temporada_edit['banner']) ?>" class="preview-img" style="max-width:300px;margin-top:10px;">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" name="<?= $accion === 'create' ? 'crear' : 'editar' ?>" class="btn btn-primary">
                        <?= $accion === 'create' ? 'Crear Temporada' : 'Guardar Cambios' ?>
                    </button>
                    <a href="seasons.php" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Numero</th>
                        <th>Orden</th>
                        <th>Episodios</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($temporadas as $t): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><?= h($t['nombre']) ?></td>
                        <td><?= $t['numero'] ?></td>
                        <td><?= $t['orden'] ?></td>
                        <td><?= $t['total_episodios'] ?></td>
                        <td><span class="badge badge-<?= $t['estado'] === 'activo' ? 'success' : 'danger' ?>"><?= $t['estado'] ?></span></td>
                        <td class="actions-cell">
                            <a href="seasons.php?action=edit&id=<?= $t['id'] ?>" class="btn btn-sm btn-primary" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="seasons.php?action=delete" style="display:inline" onsubmit="return confirm('Eliminar esta temporada?')">
                                <?= campo_csrf() ?>
                                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <a href="episodes.php?temporada_id=<?= $t['id'] ?>" class="btn btn-sm btn-outline" title="Ver episodios">
                                <i class="fas fa-list"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
