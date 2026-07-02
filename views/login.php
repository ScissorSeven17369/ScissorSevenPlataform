<?php
/**
 * Pagina de inicio de sesion
 */
require_once __DIR__ . '/../config/init.php';

if (esta_logueado()) {
    redirect(BASE_URL . '/index.php');
}

$error = '';
if (es_post() && isset($_POST['login'])) {
    $email = post('email');
    $password = post('password');
    $recordar = isset($_POST['recordar']);

    $resultado = Auth::login($email, $password, $recordar);
    if ($resultado['exito']) {
        guardar_mensaje_flash('Bienvenido de vuelta!', 'success');
        redirect(BASE_URL . '/index.php');
    } else {
        $error = $resultado['mensaje'];
    }
}

$titulo = 'Iniciar Sesion';
ob_start();
?>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Iniciar Sesion</h1>
            <p>Bienvenido de vuelta a Scissor Seven</p>
        </div>

        <?php if ($error): ?>
            <div class="auth-error"><?= h($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="auth-form">
            <?= campo_csrf() ?>
            <div class="form-group">
                <label for="email">Correo Electronico</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="<?= h($_POST['email'] ?? '') ?>" required 
                       placeholder="tu@email.com">
            </div>
            <div class="form-group">
                <label for="password">Contrasena</label>
                <input type="password" name="password" id="password" class="form-control" 
                       required placeholder="Tu contrasena">
            </div>
            <div class="form-group form-checkbox">
                <label>
                    <input type="checkbox" name="recordar" value="1">
                    Recordar sesion
                </label>
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-block">Iniciar Sesion</button>
        </form>

        <div class="auth-links">
            <a href="<?= BASE_URL ?>/views/forgot-password.php">Olvide mi contrasena</a>
            <a href="<?= BASE_URL ?>/views/register.php">Crear cuenta</a>
        </div>
    </div>
</div>
<?php
$contenido = ob_get_clean();
require_once INCLUDES_PATH . 'header.php';
echo $contenido;
require_once INCLUDES_PATH . 'footer.php';
