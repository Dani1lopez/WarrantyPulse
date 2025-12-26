<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

final class UserStore
{
    /**
     * Find a user by email.
     *
     * @param string $email
     * @return array|null User row or null if not found
     */
    public function findByEmail(string $email): ?array
    {
        $row = DB::run(
            "SELECT id, email, password_hash, created_at FROM users WHERE email = :email LIMIT 1",
            [':email' => $email]
        )->fetch();

        return is_array($row) ? $row : null;
    }

    /**
     * Create a new user.
     *
     * @param string $email
     * @param string $passwordHash Already hashed password
     * @return int New user ID
     */
    public function create(string $email, string $passwordHash): int
    {
        return (int) DB::run(
            "INSERT INTO users (email, password_hash) VALUES (:email, :password_hash) RETURNING id",
            [':email' => $email, ':password_hash' => $passwordHash]
        )->fetchColumn();
    }

    /**
     * Verify user credentials.
     *
     * @param string $email
     * @param string $password Plain text password
     * @return array|null User row (without password_hash) if valid, null otherwise
     */
    public function verify(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);

        if ($user === null) {
            // Timing attack protection: always run password_verify
            password_verify($password, '$2y$10$dummyhashtopreventtimingattacks');
            return null;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return null;
        }

        // Don't return the password hash
        unset($user['password_hash']);
        return $user;
    }
}
