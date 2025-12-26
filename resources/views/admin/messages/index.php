<?php
/**
 * Admin Messages Index View
 * 
 * @var array $messages List of messages from database
 * @var string|null $userEmail Current user email
 * @var string|null $success Success flash message
 * @var string|null $error Error flash message
 */

use App\Core\Csrf;
use App\Core\View;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajes - Admin - WarrantyPulse</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="container container--wide">
        <header class="admin-header">
            <h1>📬 Mensajes de Contacto</h1>
            <nav class="admin-nav">
                <span class="text-muted">👤 <?= View::e($userEmail ?? 'Admin') ?></span>
                <a href="/">🏠 Inicio</a>
                <form method="POST" action="/logout" style="display:inline;">
                    <?= Csrf::input() ?>
                    <button type="submit" class="btn btn--sm btn--secondary">Cerrar Sesión</button>
                </form>
            </nav>
        </header>

        <?php if (!empty($success)): ?>
        <div class="flash flash--success">
            <?= View::e($success) ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
        <div class="flash flash--error">
            <?= View::e($error) ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <?php if (empty($messages)): ?>
                <div class="empty">
                    <p>No hay mensajes todavía.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Estado</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr class="<?= $msg['is_read'] ? '' : 'unread' ?>">
                                <td>
                                    <?php if ($msg['is_read']): ?>
                                        <span class="badge badge--read">Leído</span>
                                    <?php else: ?>
                                        <span class="badge badge--unread">Nuevo</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= View::e($msg['name']) ?></td>
                                <td><?= View::e($msg['email']) ?></td>
                                <td class="message-preview" title="<?= View::e($msg['message']) ?>">
                                    <?= View::e($msg['message']) ?>
                                </td>
                                <td class="date"><?= View::e($msg['created_at']) ?></td>
                                <td class="actions">
                                    <?php if (!$msg['is_read']): ?>
                                        <form method="POST" action="/admin/messages/<?= (int)$msg['id'] ?>/read" style="display:inline;">
                                            <input type="hidden" name="_method" value="PATCH">
                                            <?= Csrf::input() ?>
                                            <button type="submit" class="btn btn--primary btn--sm" title="Marcar como leído">✓ Leído</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="/admin/messages/<?= (int)$msg['id'] ?>" style="display:inline;" onsubmit="return confirm('¿Eliminar este mensaje?');">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <?= Csrf::input() ?>
                                        <button type="submit" class="btn btn--danger btn--sm" title="Eliminar">🗑</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
