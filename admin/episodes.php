<?php
/**
 * Admin - Gestion de Episodios
 */
require_once __DIR__ . '/../config/init.php';
requiere_admin();

$episodioModel = new Episodio();
$temporadaModel = new Temporada();

$upload_video = new Upload(UPLOAD_VIDEOS, ['mp4', 'webm', 'ogg'], MAX_UPLOAD_SIZE);
$upload_thumb = new Upload(UPLOAD_THUMBNAILS, ['jpg', 'jpeg', 'png', 'webp'], MAX_IMAGE_SIZE);
$upload_poster = new Upload(UPLOAD_POSTERS, ['jpg', 'jpeg', 'png', 'webp'], MAX_IMAGE_SIZE);

$mensaje = '';
$error = '';

// Crear episodio
if (isset($_GET['action']) && $_GET['action'] === 'create' && es_post() && isset($_POST['crear'])) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $video = null;
        $thumb = null;
        $poster = null;

        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $r = $upload_video->subir($_FILES['video']);
            if ($r['exito']) $video = $r['nombre'];
            else $error = $r['mensaje'];
        } else {
            $error = 'El archivo de video es obligatorio.';
        }
        if (isset($_FILES['miniatura']) && $_FILES['miniatura']['error'] === UPLOAD_ERR_OK) {
            $r = $upload_thumb->subir($_FILES['miniatura']);
            if ($r['exito']) $thumb = $r['nombre'];
        }
        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
            $r = $upload_poster->subir($_FILES['poster']);
            if ($r['exito']) $poster = $r['nombre'];
        }

        if ($video && !$error) {
            $id = $episodioModel->crear([
                'temporada_id' => (int)post('temporada_id'),
                'numero' => (int)post('numero'),
                'titulo' => post('titulo'),
                'sinopsis' => post_raw('sinopsis'),
                'poster' => $poster,
                'miniatura' => $thumb,
                'archivo_video' => $video,
                'duracion' => (int)post('duracion', 0),
                'fecha_publicacion' => post('fecha_publicacion', date('Y-m-d')),
                'estado' => post('estado', 'activo'),
                'orden' => (int)post('orden', 0),
                'idioma' => post('idioma', 'es'),
                'subtitulos' => isset($_POST['subtitulos']) ? 1 : 0
            ]);

            if ($id) {
                $mensaje = 'Episodio creado exitosamente.';
            } else {
                $error = 'Error al crear el episodio.';
            }
        }
    }
}

// Editar episodio
if (isset($_GET['action']) && $_GET['action'] === 'edit' && es_post() && isset($_POST['editar'])) {
    $id = (int)get('id');
    if (verificar_token_csrf(post('csrf_token'))) {
        $datos = [
            'temporada_id' => (int)post('temporada_id'),
            'numero' => (int)post('numero'),
            'titulo' => post('titulo'),
            'sinopsis' => post_raw('sinopsis'),
            'duracion' => (int)post('duracion', 0),
            'fecha_publicacion' => post('fecha_publicacion'),
            'estado' => post('estado', 'activo'),
            'orden' => (int)post('orden', 0),
            'idioma' => post('idioma', 'es'),
            'subtitulos' => isset($_POST['subtitulos']) ? 1 : 0
        ];

        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $r = $upload_video->subir($_FILES['video']);
            if ($r['exito']) $datos['archivo_video'] = $r['nombre'];
        }
        if (isset($_FILES['miniatura']) && $_FILES['miniatura']['error'] === UPLOAD_ERR_OK) {
            $r = $upload_thumb->subir($_FILES['miniatura']);
            if ($r['exito']) $datos['miniatura'] = $r['nombre'];
        }
        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
            $r = $upload_poster->subir($_FILES['poster']);
            if ($r['exito']) $datos['poster'] = $r['nombre'];
        }

        if ($episodioModel->actualizar($id, $datos)) {
            $mensaje = 'Episodio actualizado.';
        } else {
            $error = 'Error al actualizar.';
        }
    }
}

// Eliminar episodio
if (isset($_GET['action']) && $_GET['action'] === 'delete' && es_post()) {
    $id = (int)post('id');
    if (verificar_token_csrf(post('csrf_token'))) {
        if ($episodioModel->eliminar($id)) {
            $mensaje = 'Episodio eliminado.';
        } else {
            $error = 'Error al eliminar.';
        }
    }
}

$accion = get('action', 'list');
$episodio_edit = null;
if ($accion === 'edit') {
    $episodio_edit = $episodioModel->obtenerPorId((int)get('id'));
}

$filtro_temporada = (int)get('temporada_id');
$temporadas = $temporadaModel->obtenerTodas();

if ($filtro_temporada) {
    $episodios = $episodioModel->obtenerPorTemporada($filtro_temporada, 'todos');
} else {
    $episodios = $episodioModel->obtenerTodos(100);
}

$titulo = 'Gestion de Episodios';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Episodios</h1>
        <a href="?action=create" class="btn btn-primary">+ Nuevo Episodio</a>
    </div>

    <?php if ($mensaje): ?><div class="alert alert-success"><?= h($mensaje) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

    <!-- Filtro por temporada -->
    <div class="admin-filters">
        <form method="GET" action="">
            <select name="temporada_id" class="form-control" onchange="this.form.submit()">
                <option value="">Todas las temporadas</option>
                <?php foreach ($temporadas as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= $filtro_temporada === $t['id'] ? 'selected' : '' ?>>
                        <?= h($t['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php if ($accion === 'create' || ($accion === 'edit' && $episodio_edit)): ?>
        <div class="admin-form-card">
            <h2><?= $accion === 'create' ? 'Nuevo Episodio' : 'Editar Episodio' ?></h2>
            <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
                <?= campo_csrf() ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Titulo</label>
                        <input type="text" name="titulo" class="form-control" required
                               value="<?= $episodio_edit ? h($episodio_edit['titulo']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Temporada</label>
                        <select name="temporada_id" class="form-control" required>
                            <?php foreach ($temporadas as $t): ?>
                                <option value="<?= $t['id'] ?>" 
                                    <?= ($episodio_edit && $episodio_edit['temporada_id'] == $t['id']) ? 'selected' : '' ?>>
                                    <?= h($t['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Numero de Episodio</label>
                        <input type="number" name="numero" class="form-control" required
                               value="<?= $episodio_edit ? $episodio_edit['numero'] : '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Duracion (segundos)</label>
                        <input type="number" name="duracion" class="form-control"
                               value="<?= $episodio_edit ? $episodio_edit['duracion'] : '0' ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Fecha de Publicacion</label>
                        <input type="date" name="fecha_publicacion" class="form-control"
                               value="<?= $episodio_edit ? $episodio_edit['fecha_publicacion'] : date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label>Orden</label>
                        <input type="number" name="orden" class="form-control"
                               value="<?= $episodio_edit ? $episodio_edit['orden'] : '0' ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Idioma</label>
                        <select name="idioma" class="form-control">
                            <option value="es" <?= $episodio_edit && $episodio_edit['idioma'] === 'es' ? 'selected' : '' ?>>Espanol</option>
                            <option value="en" <?= $episodio_edit && $episodio_edit['idioma'] === 'en' ? 'selected' : '' ?>>English</option>
                            <option value="ja" <?= $episodio_edit && $episodio_edit['idioma'] === 'ja' ? 'selected' : '' ?>>Japones</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                            <option value="activo" <?= $episodio_edit && $episodio_edit['estado'] === 'activo' ? 'selected' : '' ?>>Activo</option>
                            <option value="inactivo" <?= $episodio_edit && $episodio_edit['estado'] === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Sinopsis</label>
                    <textarea name="sinopsis" class="form-control" rows="4"><?= $episodio_edit ? h($episodio_edit['sinopsis']) : '' ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Video (MP4)</label>
                        <input type="file" name="video" accept=".mp4,.webm,.ogg" class="form-control-file"
                               <?= $accion === 'create' ? 'required' : '' ?>>
                        <?php if ($episodio_edit && $episodio_edit['archivo_video']): ?>
                            <p class="file-info">Actual: <?= h($episodio_edit['archivo_video']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Miniatura</label>
                        <input type="file" name="miniatura" accept="image/*" class="form-control-file">
                        <?php if ($episodio_edit && $episodio_edit['miniatura']): ?>
                            <div><img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($episodio_edit['miniatura']) ?>" class="preview-img" style="max-width:150px;margin-top:5px;"></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Poster</label>
                    <input type="file" name="poster" accept="image/*" class="form-control-file">
                    <?php if ($episodio_edit && $episodio_edit['poster']): ?>
                        <div><img src="<?= UPLOADS_URL ?>/posters/<?= h($episodio_edit['poster']) ?>" class="preview-img" style="max-width:150px;margin-top:5px;"></div>
                    <?php endif; ?>
                </div>
                <div class="form-checkbox">
                    <label>
                        <input type="checkbox" name="subtitulos" value="1" <?= $episodio_edit && $episodio_edit['subtitulos'] ? 'checked' : '' ?>>
                        Tiene subtitulos
                    </label>
                </div>
                <div class="form-actions">
                    <button type="submit" name="<?= $accion === 'create' ? 'crear' : 'editar' ?>" class="btn btn-primary">
                        <?= $accion === 'create' ? 'Crear Episodio' : 'Guardar Cambios' ?>
                    </button>
                    <a href="episodes.php" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Miniatura</th>
                        <th>Titulo</th>
                        <th>Temp.</th>
                        <th>Ep.</th>
                        <th>Duracion</th>
                        <th>Visitas</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($episodios as $ep): ?>
                    <tr>
                        <td><?= $ep['id'] ?></td>
                        <td>
                            <?php if ($ep['miniatura']): ?>
                                <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($ep['miniatura']) ?>" class="table-thumb">
                            <?php endif; ?>
                        </td>
                        <td><?= h($ep['titulo']) ?></td>
                        <td><?= $ep['temporada_numero'] ?? $ep['temporada_id'] ?></td>
                        <td><?= $ep['numero'] ?></td>
                        <td><?= formatear_duracion($ep['duracion']) ?></td>
                        <td><?= formatear_numero($ep['visualizaciones']) ?></td>
                        <td><span class="badge badge-<?= $ep['estado'] === 'activo' ? 'success' : 'danger' ?>"><?= $ep['estado'] ?></span></td>
                        <td class="actions-cell">
                            <a href="episodes.php?action=edit&id=<?= $ep['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="episodes.php?action=delete" style="display:inline" onsubmit="return confirm('Eliminar este episodio?')">
                                <?= campo_csrf() ?>
                                <input type="hidden" name="id" value="<?= $ep['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                            <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $ep['id'] ?>" class="btn btn-sm btn-outline" target="_blank"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
