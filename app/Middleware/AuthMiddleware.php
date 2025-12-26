<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Response;

final class AuthMiddleware
{
    /**
     * Check if user is authenticated.
     *
     * @return bool
     */
    public static function check(): bool
    {
        return isset($_SESSION['user_id']) && is_int($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
    }

    /**
     * Get the authenticated user ID.
     *
     * @return int|null
     */
    public static function userId(): ?int
    {
        return self::check() ? (int) $_SESSION['user_id'] : null;
    }

    /**
     * Get the authenticated user email.
     *
     * @return string|null
     */
    public static function userEmail(): ?string
    {
        return self::check() ? ($_SESSION['user_email'] ?? null) : null;
    }

    /**
     * Require authentication. Returns redirect response if not authenticated.
     *
     * @return array|null Redirect response or null if authenticated
     */
    public static function requireAuth(): ?array
    {
        if (!self::check()) {
            return Response::redirect('/login');
        }
        return null;
    }
}
