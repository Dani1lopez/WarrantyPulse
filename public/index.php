<?php

declare(strict_types=1);

require_once __DIR__ .'/../vendor/autoload.php';

// Configure secure session settings BEFORE session_start()
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', '1');
}

session_start();

use App\Controllers\AuthController;
use App\Controllers\ContactController;
use App\Controllers\HomeController;
use App\Controllers\MessageController;
use App\Core\DB;
use App\Core\Env;
use App\Core\Response;
use App\Core\Router;

define('BASE_PATH',dirname(__DIR__));

Env::load(BASE_PATH);


//Router + rutas
$router = new Router();

//Home
$router->get('/',[HomeController::class, 'index']);

//Auth
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

//Contacto
$router->get('/contact', [ContactController::class, 'show']);
$router->post('/contact', [ContactController::class, 'store']);

//Admin mensajes
$router->get('/admin/messages', [MessageController::class, 'index']);

$router->patch('/admin/messages/{id}/read', [MessageController::class, 'markRead']);
$router->delete('/admin/messages/{id}',[MessageController::class, 'destroy']);

//Endpoint de prueba
$router->get('/health', function(array $params = []){
    return Response::json(['status' => 'ok']);
});

//Endpoint de DB health
$router->get('/db-health', function (array $params = []){
    $ok = (int) DB::pdo()->query('SELECT 1')->fetchColumn();
    return Response::json(['db' => $ok === 1 ? 'ok' : 'fail']);
});


//Dispatch
$response = $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

//Emitir respuesta
Response::send($response);