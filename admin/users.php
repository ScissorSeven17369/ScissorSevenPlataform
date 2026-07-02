<?php
/**
 * Admin - Gestion de Usuarios
 */
require_once __DIR__ . '/../config/init.php';
requiere_admin();

$usuarioModel = new Usuario();

if (es_post() && isset($_POST['toggle_activo'])) {
    $db = Database::obtenerInstancia();
    $stmt = $db->preparar("UPDATE usuarios SET activo = IF(activo = 1, 0, 1) WHERE id = ?");
    $stmt->execute([(int)post('id')]);
    redirect(BASE_URL . '/admin/users.php');
}

$usuarios = $usuarioModel->obtenerTodos();

$titulo = 'Gestion de Usuarios';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="admin-content">
    <div class="admin-header">
        <h1>Usuarios</h1>
    </div>

    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Avatar</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Registro</th>
                    <th>Ultimo Acceso</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td>
                        <img src="<?= UPLOADS_URL ?>/avatars/<?= h($u['avatar']) ?>" class="table-avatar" 
                             onerror="this.src='<?= IMG_URL ?>/default-avatar.png'">
                    </td>
                    <td><?= h($u['nombre']) ?></td>
                    <td><?= h($u['email']) ?></td>
                    <td><span class="badge badge-<?= $u['rol_id'] == 1 ? 'primary' : 'secondary' ?>"><?= h($u['rol_nombre']) ?></span></td>
                    <td><?= formatear_fecha($u['created_at']) ?></td>
                    <td><?= $u['ultimo_acceso'] ? tiempo_transcurrido($u['ultimo_acceso']) : 'Nunca' ?></td>
                    <td>
                        <span class="badge badge-<?= $u['activo'] ? 'success' : 'danger' ?>">
                            <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button type="submit" name="toggle_activo" class="btn btn-sm btn-<?= $u['activo'] ? 'warning' : 'success' ?>">
                                    <?= $u['activo'] ? 'Desactivar' : 'Activar' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
