<?php
/**
 * Login View
 * 
 * @var string|null $error Error message
 * @var string|null $success Success message
 */

use App\Core\Csrf;
use App\Core\View;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WarrantyPulse Admin</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="container">
        <h1>🔐 Admin Login</h1>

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

        <form method="POST" action="/login">
            <?= Csrf::input() ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    maxlength="254" 
                    required
                    autocomplete="email"
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn btn--primary">Iniciar Sesión</button>
        </form>

        <p class="text-muted" style="margin-top: 1.5rem;">
            <a href="/">← Volver al inicio</a>
        </p>
    </div>
</body>
</html>
