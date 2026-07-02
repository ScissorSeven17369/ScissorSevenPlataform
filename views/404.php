<?php
/**
 * Pagina 404
 */
require_once __DIR__ . '/../config/init.php';
Auth::intentarRecordarSesion();
$titulo = 'Pagina no encontrada';

require_once INCLUDES_PATH . 'header.php';
?>
<div class="empty-state" style="min-height:60vh;display:flex;flex-direction:column;align-items:center;justify-content:center;">
    <i class="fas fa-exclamation-triangle" style="font-size:5rem;"></i>
    <h1 style="font-size:4rem;font-weight:800;margin:16px 0;">404</h1>
    <h3>Pagina no encontrada</h3>
    <p style="margin-bottom:24px;">La pagina que buscas no existe o ha sido movida.</p>
    <a href="<?= BASE_URL ?>" class="btn btn-primary">Volver al Inicio</a>
</div>
<?php require_once INCLUDES_PATH . 'footer.php'; ?>
