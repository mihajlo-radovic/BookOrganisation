<?php
declare(strict_types=1);

function start_session(): void{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function xss(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never {
    header("Location: " . $path);
    exit;
}

function read_ini(string $path): array {
    $cfg = parse_ini_file($path, true, INI_SCANNER_TYPED);
    if ($cfg === false) {
        throw new RuntimeException("config.ini nije učitan");
    }
    return $cfg;
}

function base_path(): string {
    static $base = null;
    if ($base === null) {
        $cfg = read_ini(__DIR__ . '/../config.ini');
        $base = rtrim($cfg['app']['base_path'] ?? '/Projekat/public', '/');
    }
    return $base;
}

function url(string $path = ''): string {
    return base_path() . ($path ? '/' . ltrim($path, '/') : '');
}

function set_cookie(string $name, string $value): void {
    setcookie($name, $value);
}