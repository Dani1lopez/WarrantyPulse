<?php
/**
 * Home Page View
 * 
 * @var string $app Application name
 */

use App\Core\View;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($app) ?> - Sistema de Garantías</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="container container--center">
        <h1>🛡️ <?= View::e($app) ?></h1>
        <p class="text-muted mb-2">Sistema de gestión de contactos y garantías</p>
        
        <nav class="home-nav">
            <a href="/contact" class="btn btn--primary">📬 Enviar Mensaje</a>
            <a href="/login" class="btn btn--secondary">🔐 Admin Login</a>
        </nav>
        
        <div class="home-info">
            <h2>Endpoints del Sistema</h2>
            <ul class="endpoint-list">
                <li><code>GET /contact</code> - Formulario de contacto</li>
                <li><code>POST /contact</code> - Enviar mensaje</li>
                <li><code>GET /admin/messages</code> - Panel de administración (protegido)</li>
                <li><code>GET /health</code> - Estado del servidor</li>
                <li><code>GET /db-health</code> - Estado de la base de datos</li>
            </ul>
        </div>
    </div>
</body>
</html>
