<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

final class DataBase {
    private static ?PDO $pdo = null;

    public static function pdo(): PDO {
        if (self::$pdo === null) {
            $cfg = read_ini(__DIR__ . '/../config.ini');
            $dsn = "mysql:host=" . $cfg['database']['host'] . ";dbname=" . $cfg['database']['dbname'] . ";charset=utf8mb4";
            self::$pdo = new PDO($dsn, $cfg['database']['user'], $cfg['database']['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
}