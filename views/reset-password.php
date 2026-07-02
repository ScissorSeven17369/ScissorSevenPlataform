<?php
/**
 * Pagina de restablecer contrasena
 */
require_once __DIR__ . '/../config/init.php';

$titulo = 'Restablecer Contrasena';
$error = '';
$exito = '';
$token = get('token');

if (!$token) {
    redirect(BASE_URL . '/views/login.php');
}

if (es_post() && isset($_POST['reset'])) {
    $password = post('password');
    $password_confirm = post('password_confirm');

    if ($password !== $password_confirm) {
        $error = 'Las contrasenas no coinciden.';
    } else {
        $resultado = Auth::restablecerPassword($token, $password);
        if ($resultado['exito']) {
            $exito = 'Contrasena actualizada. Redirigiendo al inicio de sesion...';
            echo '<meta http-equiv="refresh" content="3;url=' . BASE_URL . '/views/login.php">';
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

require_once INCLUDES_PATH . 'header.php';
?>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Nueva Contrasena</h1>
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
                <label for="password">Nueva Contrasena</label>
                <input type="password" name="password" id="password" class="form-control" 
                       required minlength="6" placeholder="Minimo 6 caracteres">
            </div>
            <div class="form-group">
                <label for="password_confirm">Confirmar Contrasena</label>
                <input type="password" name="password_confirm" id="password_confirm" class="form-control" 
                       required minlength="6" placeholder="Repite la contrasena">
            </div>
            <button type="submit" name="reset" class="btn btn-primary btn-block">Restablecer Contrasena</button>
        </form>
    </div>
</div>
<?php require_once INCLUDES_PATH . 'footer.php'; ?>
