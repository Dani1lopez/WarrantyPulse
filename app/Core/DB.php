<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class DB
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if(self::$pdo instanceof PDO) return self::$pdo;

        $host = Env::get('DB_HOST','127.0.0.1');
        $port = trim(Env::get('DB_PORT', '5433'));
        $db = Env::get('DB_NAME', 'warrantypulse');
        $user = Env::get('DB_USER', 'warrantypulse_user');
        $pass = Env::get('DB_PASS', '');

        $dsn = "pgsql:host={$host};port={$port};dbname={$db}";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            self::$pdo = new PDO($dsn, $user, $pass, $options);
            return self::$pdo;
        } catch (PDOException $e) {
            throw new PDOException('Database connection failed.', (int)$e->getCode(),$e);
        }
    }

    public static function run(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::run($sql, $params)->fetchAll() ?: [];
    }

    public static function fetchDone(string $sql, array $params = []): ?array
    {
        $row = self::run($sql, $params)->fetch();
        return is_array($row) ? $row : null;
    }

    public static function execute(string $sql, array $params = []): int
    {
        return self::run($sql, $params)->rowCount();
    }
}