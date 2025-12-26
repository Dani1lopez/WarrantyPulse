<?php
/**
 * Contact Form View
 * 
 * @var array $errors Field-keyed error messages
 * @var array $old Previous form values
 */

use App\Core\Csrf;
use App\Core\View;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - WarrantyPulse</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="container">
        <h1>Contacto</h1>

        <?php if (!empty($errors)): ?>
        <div class="errors-box">
            <strong>Por favor corrige los siguientes errores:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= View::e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="/contact">
            <?= Csrf::input() ?>

            <div class="form-group">
                <label for="name">Nombre</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    maxlength="120" 
                    required
                    value="<?= View::e($old['name'] ?? '') ?>"
                    class="<?= isset($errors['name']) ? 'error-input' : '' ?>"
                >
                <?php if (isset($errors['name'])): ?>
                    <div class="error-msg"><?= View::e($errors['name']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    maxlength="254" 
                    required
                    value="<?= View::e($old['email'] ?? '') ?>"
                    class="<?= isset($errors['email']) ? 'error-input' : '' ?>"
                >
                <?php if (isset($errors['email'])): ?>
                    <div class="error-msg"><?= View::e($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="message">Mensaje</label>
                <textarea 
                    id="message" 
                    name="message" 
                    rows="6" 
                    required
                    class="<?= isset($errors['message']) ? 'error-input' : '' ?>"
                ><?= View::e($old['message'] ?? '') ?></textarea>
                <?php if (isset($errors['message'])): ?>
                    <div class="error-msg"><?= View::e($errors['message']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn--primary">Enviar mensaje</button>
        </form>

        <p class="text-muted" style="margin-top: 1.5rem;">
            <a href="/">← Volver al inicio</a>
        </p>
    </div>
</body>
</html>
