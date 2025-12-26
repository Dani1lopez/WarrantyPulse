<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    private const KEY = '_csrf';

    public static function token(): string
    {
        if(empty($_SESSION[self::KEY]) || !is_string($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::KEY];
    }

    public static function input(): string
    {
        $t = self::token();
        return '<input type="hidden" name="_token" value="'.htmlspecialchars($t, ENT_QUOTES, 'UTF-8'). '">';
    }

    public static function requireValidFromPost(): void
    {
        $token = $_POST['_token'] ?? '';
        $sess = $_SESSION[self::KEY] ?? '';

        if(!is_string($sess) || !is_string($token) || $token === '' || !hash_equals($sess, $token)) {
            http_response_code(419);
            echo '<h1>419</h1><p>CSRF token mismatch</p>';
            exit;
        }
    }
}