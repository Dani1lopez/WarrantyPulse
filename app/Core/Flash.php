<?php
declare(strict_types=1);

namespace App\Core;

final class Flash
{
    private const KEY = '_flash';

    /**
     * Set a flash message.
     *
     * @param string $type Message type (success, error, info)
     * @param string $message The message content
     */
    public static function set(string $type, string $message): void
    {
        if (!isset($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = [];
        }
        $_SESSION[self::KEY][$type] = $message;
    }

    /**
     * Get and remove a flash message.
     *
     * @param string $type Message type
     * @return string|null The message or null if not set
     */
    public static function get(string $type): ?string
    {
        if (!isset($_SESSION[self::KEY][$type])) {
            return null;
        }

        $message = $_SESSION[self::KEY][$type];
        unset($_SESSION[self::KEY][$type]);
        return $message;
    }

    /**
     * Get all flash messages and clear them.
     *
     * @return array Associative array of type => message
     */
    public static function all(): array
    {
        if (!isset($_SESSION[self::KEY])) {
            return [];
        }

        $messages = $_SESSION[self::KEY];
        unset($_SESSION[self::KEY]);
        return $messages;
    }

    /**
     * Check if there are any flash messages.
     *
     * @return bool
     */
    public static function has(string $type): bool
    {
        return isset($_SESSION[self::KEY][$type]);
    }

    /**
     * Clear all flash messages.
     */
    public static function clear(): void
    {
        unset($_SESSION[self::KEY]);
    }
}
