<?php
/**
 * Admin - Gestion de Comentarios
 */
require_once __DIR__ . '/../config/init.php';
requiere_admin();

$comentarioModel = new Comentario();

// Moderar comentarios
if (es_post()) {
    if (isset($_POST['aprobar'])) {
        $comentarioModel->aprobar((int)post('id'));
    }
    if (isset($_POST['rechazar'])) {
        $comentarioModel->rechazar((int)post('id'));
    }
    if (isset($_POST['eliminar'])) {
        $comentarioModel->eliminar((int)post('id'), 0, true);
    }
    redirect(BASE_URL . '/admin/comments.php');
}

$comentarios = $comentarioModel->obtenerTodos();
$reportados = $comentarioModel->obtenerReportados();

$titulo = 'Gestion de Comentarios';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Comentarios</h1>
    </div>

    <?php if (!empty($reportados)): ?>
    <div class="admin-section">
        <h2>Comentarios Reportados</h2>
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr><th>Usuario</th><th>Episodio</th><th>Comentario</th><th>Fecha</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportados as $c): ?>
                    <tr class="table-row-warning">
                        <td><?= h($c['usuario_nombre']) ?></td>
                        <td><?= h($c['episodio_titulo']) ?></td>
                        <td><?= h(substr($c['contenido'], 0, 100)) ?></td>
                        <td><?= formatear_fecha($c['created_at']) ?></td>
                        <td class="actions-cell">
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button type="submit" name="aprobar" class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
                                <button type="submit" name="rechazar" class="btn btn-sm btn-warning"><i class="fas fa-times"></i></button>
                                <button type="submit" name="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div class="admin-section">
        <h2>Todos los Comentarios</h2>
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr><th>Usuario</th><th>Episodio</th><th>Comentario</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($comentarios as $c): ?>
                    <tr>
                        <td><?= h($c['usuario_nombre']) ?></td>
                        <td><?= h($c['episodio_titulo']) ?></td>
                        <td><?= h(substr($c['contenido'], 0, 100)) ?></td>
                        <td><?= formatear_fecha($c['created_at']) ?></td>
                        <td>
                            <?php if ($c['reportado']): ?><span class="badge badge-warning">Reportado</span><?php endif; ?>
                            <?php if ($c['moderado'] == 1): ?><span class="badge badge-success">Aprobado</span><?php endif; ?>
                            <?php if ($c['moderado'] == 2): ?><span class="badge badge-danger">Rechazado</span><?php endif; ?>
                        </td>
                        <td class="actions-cell">
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button type="submit" name="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
