<?php
declare(strict_types=1);
require_once __DIR__ . '/DataBase.php';
require_once __DIR__ . '/helpers.php';

final class Authenticator{
    public static function user(): ?array {
        start_session();
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin(): array {
        $user = self::user();
        if (!$user) {
            redirect(url('login.php'));
        }
        return $user;
    }

    public static function register(string $username, string $email, string $password): bool {
        $pdo = DataBase::pdo();
        $sql = "INSERT INTO users(username,email,password_hash) VALUES(:u,:e,:p)";
        $stmt = $pdo->prepare($sql);
        $hash = password_hash($password, PASSWORD_BCRYPT);
        try {
            return $stmt->execute([':u' => $username, ':e' => $email, ':p' => $hash]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function login(string $email, string $password): bool {
        $pdo = DataBase::pdo();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :e LIMIT 1");
        $stmt->execute([':e' => $email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            start_session();
            $_SESSION['user'] = [
                'id' => (int)$user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
            ];
            return true;
        }
        return false;
    }

    public static function logout(): void {
        start_session();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '');
        }
        session_destroy();
    }
}