<?php
/**
 * Pagina de registro de usuario
 */
require_once __DIR__ . '/../config/init.php';

if (esta_logueado()) {
    redirect(BASE_URL . '/index.php');
}

$error = '';
$exito = '';

if (es_post() && isset($_POST['register'])) {
    if ($_POST['password'] !== $_POST['password_confirm']) {
        $error = 'Las contrasenas no coinciden.';
    } else {
        $resultado = Auth::registrar($_POST);
        if ($resultado['exito']) {
            $exito = 'Cuenta creada exitosamente. Ahora puedes iniciar sesion.';
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

$titulo = 'Registrarse';
ob_start();
?>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Crear Cuenta</h1>
            <p>Unete a Scissor Seven Streaming</p>
        </div>

        <?php if ($error): ?>
            <div class="auth-error"><?= h($error) ?></div>
        <?php endif; ?>
        <?php if ($exito): ?>
            <div class="auth-success"><?= h($exito) ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="auth-form">
            <?= campo_csrf() ?>
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" 
                       value="<?= h($_POST['nombre'] ?? '') ?>" required 
                       placeholder="Tu nombre" minlength="2" maxlength="100">
            </div>
            <div class="form-group">
                <label for="email">Correo Electronico</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="<?= h($_POST['email'] ?? '') ?>" required 
                       placeholder="tu@email.com">
            </div>
            <div class="form-group">
                <label for="password">Contrasena</label>
                <input type="password" name="password" id="password" class="form-control" 
                       required placeholder="Minimo 6 caracteres" minlength="6">
            </div>
            <div class="form-group">
                <label for="password_confirm">Confirmar Contrasena</label>
                <input type="password" name="password_confirm" id="password_confirm" class="form-control" 
                       required placeholder="Repite la contrasena" minlength="6">
            </div>
            <button type="submit" name="register" class="btn btn-primary btn-block">Crear Cuenta</button>
        </form>

        <div class="auth-links">
            <a href="<?= BASE_URL ?>/views/login.php">Ya tengo cuenta</a>
        </div>
    </div>
</div>
<?php
$contenido = ob_get_clean();
require_once INCLUDES_PATH . 'header.php';
echo $contenido;
require_once INCLUDES_PATH . 'footer.php';
