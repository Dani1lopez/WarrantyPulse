<?php 

declare(strict_types=1);

namespace App\Core;

use Dotenv\Dotenv;

final class Env
{
    //Es una flag para evitar cargar el .env más de una vez
    private static bool $loaded = false;

    public static function load(string $projectRoot): void
    {
        if(self::$loaded)return;

        Dotenv::createImmutable($projectRoot)->safeLoad();//safeLoad te permite que la app funcione igual, si no existe el .env no revienta
        self::$loaded = true;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        //busca en varios sitios y si no hay valor real devuelve el default
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if($value === false || $value === null || $value === '') return $default;
        return (string) $value;
    }
}