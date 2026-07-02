<?php
/**
 * Pagina de recuperacion de contrasena
 */
require_once __DIR__ . '/../config/init.php';

$titulo = 'Recuperar Contrasena';
$mensaje = '';

if (es_post() && isset($_POST['forgot'])) {
    $resultado = Auth::solicitarRecuperacion(post('email'));
    $mensaje = $resultado['mensaje'];
    $token = $resultado['token'] ?? null;
}

require_once INCLUDES_PATH . 'header.php';
?>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Recuperar Contrasena</h1>
            <p>Te enviaremos instrucciones para restablecer tu contrasena</p>
        </div>

        <?php if ($mensaje): ?>
            <div class="auth-success"><?= h($mensaje) ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="auth-form">
            <?= campo_csrf() ?>
            <div class="form-group">
                <label for="email">Correo Electronico</label>
                <input type="email" name="email" id="email" class="form-control" required 
                       placeholder="tu@email.com">
            </div>
            <button type="submit" name="forgot" class="btn btn-primary btn-block">Enviar Instrucciones</button>
        </form>

        <div class="auth-links">
            <a href="<?= BASE_URL ?>/views/login.php">Volver a Inicio de Sesion</a>
        </div>
    </div>
</div>
<?php require_once INCLUDES_PATH . 'footer.php'; ?>
