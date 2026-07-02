<?php
/**
 * Pagina de perfil de usuario
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();
requiere_autenticacion();

$usuarioModel = new Usuario();
$usuario = $usuarioModel->obtenerPorId($_SESSION['usuario_id']);

$error = '';
$exito = '';

// Actualizar perfil
if (es_post() && isset($_POST['update_profile'])) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $resultado = Auth::actualizarPerfil($_SESSION['usuario_id'], $_POST);
        if ($resultado['exito']) {
            $exito = $resultado['mensaje'];
            $usuario = $usuarioModel->obtenerPorId($_SESSION['usuario_id']);
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

// Cambiar contrasena
if (es_post() && isset($_POST['change_password'])) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $resultado = Auth::cambiarPassword(
            $_SESSION['usuario_id'],
            post('password_actual'),
            post('password_nueva')
        );
        if ($resultado['exito']) {
            $exito = $resultado['mensaje'];
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

// Subir avatar
if (es_post() && isset($_POST['upload_avatar']) && isset($_FILES['avatar'])) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $upload = new Upload(UPLOAD_AVATARS, ['jpg', 'jpeg', 'png', 'webp', 'gif'], MAX_IMAGE_SIZE);
        $resultado = $upload->subir($_FILES['avatar'], 'avatar_' . $_SESSION['usuario_id']);
        if ($resultado['exito']) {
            // Eliminar avatar anterior
            if ($usuario['avatar'] && $usuario['avatar'] !== 'default-avatar.png') {
                $upload->eliminar($usuario['avatar']);
            }
            $usuarioModel->actualizarAvatar($_SESSION['usuario_id'], $resultado['nombre']);
            $exito = 'Avatar actualizado.';
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

// Guardar configuracion
if (es_post() && isset($_POST['save_config'])) {
    if (verificar_token_csrf(post('csrf_token'))) {
        $usuarioModel->actualizarConfiguracion($_SESSION['usuario_id'], [
            'modo_oscuro' => isset($_POST['modo_oscuro']) ? 1 : 0,
            'autoplay' => isset($_POST['autoplay']) ? 1 : 0,
            'subtitulos' => isset($_POST['subtitulos']) ? 1 : 0,
            'idioma' => post('idioma', 'es')
        ]);
        $exito = 'Configuracion guardada.';
        // Recargar para aplicar modo oscuro
        echo '<meta http-equiv="refresh" content="1">';
    }
}

$config = $usuarioModel->obtenerConfiguracion($_SESSION['usuario_id']);
$favoritos = $usuarioModel->obtenerFavoritos($_SESSION['usuario_id']);
$historial = $usuarioModel->obtenerHistorial($_SESSION['usuario_id'], 10);

$titulo = 'Mi Perfil';
require_once INCLUDES_PATH . 'header.php';
?>

<div class="profile-container">
    <div class="profile-sidebar">
        <div class="profile-avatar-section">
            <div class="profile-avatar">
                <img src="<?= UPLOADS_URL ?>/avatars/<?= h($usuario['avatar'] ?? 'default-avatar.png') ?>" 
                     alt="Avatar" id="profileAvatar"
                     onerror="this.src='<?= IMG_URL ?>/default-avatar.png'">
                <form method="POST" action="" enctype="multipart/form-data" id="avatarForm">
                    <?= campo_csrf() ?>
                    <label for="avatarInput" class="avatar-upload-btn">
                        <i class="fas fa-camera"></i>
                    </label>
                    <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none">
                    <input type="hidden" name="upload_avatar" value="1">
                </form>
            </div>
            <h2><?= h($usuario['nombre']) ?></h2>
            <p class="profile-email"><?= h($usuario['email']) ?></p>
            <p class="profile-role"><?= h($usuario['rol_nombre']) ?></p>
            <p class="profile-date">Miembro desde <?= formatear_fecha($usuario['created_at']) ?></p>
        </div>

        <div class="profile-stats">
            <div class="profile-stat">
                <span class="stat-value"><?= count($favoritos) ?></span>
                <span class="stat-label">Favoritos</span>
            </div>
            <div class="profile-stat">
                <span class="stat-value"><?= count($historial) ?></span>
                <span class="stat-label">Vistos</span>
            </div>
        </div>
    </div>

    <div class="profile-content">
        <?php if ($error): ?>
            <div class="alert alert-error"><?= h($error) ?></div>
        <?php endif; ?>
        <?php if ($exito): ?>
            <div class="alert alert-success"><?= h($exito) ?></div>
        <?php endif; ?>

        <!-- Datos personales -->
        <section class="profile-section">
            <h3>Datos Personales</h3>
            <form method="POST" action="" class="profile-form">
                <?= campo_csrf() ?>
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" 
                               value="<?= h($usuario['nombre']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo Electronico</label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="<?= h($usuario['email']) ?>" required>
                    </div>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary">Guardar Cambios</button>
            </form>
        </section>

        <!-- Cambiar contrasena -->
        <section class="profile-section">
            <h3>Cambiar Contrasena</h3>
            <form method="POST" action="" class="profile-form">
                <?= campo_csrf() ?>
                <div class="form-row">
                    <div class="form-group">
                        <label for="password_actual">Contrasena Actual</label>
                        <input type="password" name="password_actual" id="password_actual" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password_nueva">Nueva Contrasena</label>
                        <input type="password" name="password_nueva" id="password_nueva" class="form-control" required minlength="6">
                    </div>
                </div>
                <button type="submit" name="change_password" class="btn btn-primary">Cambiar Contrasena</button>
            </form>
        </section>

        <!-- Configuracion -->
        <section class="profile-section">
            <h3>Configuracion</h3>
            <form method="POST" action="" class="profile-form">
                <?= campo_csrf() ?>
                <div class="form-checkboxes">
                    <label class="checkbox-label">
                        <input type="checkbox" name="modo_oscuro" value="1" <?= $config['modo_oscuro'] ? 'checked' : '' ?>>
                        <span>Modo Oscuro</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="autoplay" value="1" <?= $config['autoplay'] ? 'checked' : '' ?>>
                        <span>Reproduccion automatica</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="subtitulos" value="1" <?= $config['subtitulos'] ? 'checked' : '' ?>>
                        <span>Subtitulos por defecto</span>
                    </label>
                </div>
                <div class="form-group">
                    <label for="idioma">Idioma</label>
                    <select name="idioma" id="idioma" class="form-control">
                        <option value="es" <?= $config['idioma'] === 'es' ? 'selected' : '' ?>>Espanol</option>
                        <option value="en" <?= $config['idioma'] === 'en' ? 'selected' : '' ?>>English</option>
                        <option value="ja" <?= $config['idioma'] === 'ja' ? 'selected' : '' ?>>Japones</option>
                    </select>
                </div>
                <button type="submit" name="save_config" class="btn btn-primary">Guardar Configuracion</button>
            </form>
        </section>

        <!-- Favoritos -->
        <?php if (!empty($favoritos)): ?>
        <section class="profile-section">
            <h3>Mis Favoritos</h3>
            <div class="favorites-grid">
                <?php foreach (array_slice($favoritos, 0, 6) as $fav): ?>
                <a href="<?= BASE_URL ?>/views/watch.php?id=<?= $fav['episodio_id'] ?>" class="favorite-card">
                    <?php if ($fav['miniatura']): ?>
                        <img src="<?= UPLOADS_URL ?>/thumbnails/<?= h($fav['miniatura']) ?>" alt="">
                    <?php endif; ?>
                    <div class="favorite-card-info">
                        <h4><?= h($fav['titulo']) ?></h4>
                        <p><?= h($fav['temporada_nombre']) ?> · Ep. <?= $fav['numero'] ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php if (count($favoritos) > 6): ?>
                <a href="<?= BASE_URL ?>/views/favorites.php" class="btn btn-outline btn-sm">Ver todos (<?= count($favoritos) ?>)</a>
            <?php endif; ?>
        </section>
        <?php endif; ?>
    </div>
</div>

<?php require_once INCLUDES_PATH . 'footer.php'; ?>
