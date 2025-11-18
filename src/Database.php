<?php

namespace App;

use PDO;
use PDOException;

class Database
{
    private static PDO $connection;

    public static function boot(array $config): void
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset'] ?? 'utf8mb4'
        );

        try {
            self::$connection = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $exception) {
            exit('Erro ao conectar no banco: ' . $exception->getMessage());
        }
    }

    public static function connection(): PDO
    {
        return self::$connection;
    }
}
