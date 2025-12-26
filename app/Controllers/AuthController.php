<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Response;
use App\Middleware\AuthMiddleware;
use App\Models\UserStore;

final class AuthController
{
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 600; // 10 minutes

    private UserStore $userStore;

    public function __construct()
    {
        $this->userStore = new UserStore();
    }

    /**
     * Display login form.
     */
    public function showLogin(array $params = []): array
    {
        // If already logged in, redirect to admin
        if (AuthMiddleware::check()) {
            return Response::redirect('/admin/messages');
        }

        return Response::view('auth/login', [
            'error' => Flash::get('error'),
            'success' => Flash::get('success'),
        ]);
    }

    /**
     * Process login form submission.
     */
    public function login(array $params = []): array
    {
        // If already logged in, redirect to admin
        if (AuthMiddleware::check()) {
            return Response::redirect('/admin/messages');
        }

        // Validate CSRF token
        Csrf::requireValidFromPost();

        // Check rate limiting
        if ($this->isRateLimited()) {
            Flash::set('error', 'Demasiados intentos fallidos. Por favor espera 10 minutos.');
            return Response::redirect('/login');
        }

        // Read and sanitize input
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        // Basic validation
        if ($email === '' || $password === '') {
            $this->recordFailedAttempt();
            Flash::set('error', 'Email y contraseña son obligatorios.');
            return Response::redirect('/login');
        }

        // Verify credentials
        $user = $this->userStore->verify($email, $password);

        if ($user === null) {
            $this->recordFailedAttempt();
            Flash::set('error', 'Credenciales inválidas.');
            return Response::redirect('/login');
        }

        // Clear rate limiting on successful login
        $this->clearRateLimiting();

        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);

        // Store user info in session
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['logged_in_at'] = time();

        Flash::set('success', '¡Bienvenido!');
        return Response::redirect('/admin/messages');
    }

    /**
     * Process logout.
     */
    public function logout(array $params = []): array
    {
        // Validate CSRF token
        Csrf::requireValidFromPost();

        // Clear session data
        $_SESSION = [];

        // Destroy the session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Destroy the session
        session_destroy();

        // Start a new session for flash message
        session_start();
        Flash::set('success', 'Sesión cerrada correctamente.');

        return Response::redirect('/login');
    }

    /**
     * Check if user is rate limited.
     */
    private function isRateLimited(): bool
    {
        $attempts = $_SESSION['login_attempts'] ?? [];

        if (empty($attempts)) {
            return false;
        }

        // Remove attempts older than lockout period
        $cutoff = time() - self::LOCKOUT_SECONDS;
        $attempts = array_filter($attempts, fn($t) => $t > $cutoff);
        $_SESSION['login_attempts'] = $attempts;

        return count($attempts) >= self::MAX_LOGIN_ATTEMPTS;
    }

    /**
     * Record a failed login attempt.
     */
    private function recordFailedAttempt(): void
    {
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = [];
        }

        $_SESSION['login_attempts'][] = time();
    }

    /**
     * Clear rate limiting after successful login.
     */
    private function clearRateLimiting(): void
    {
        unset($_SESSION['login_attempts']);
    }
}
