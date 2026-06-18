<?php
declare(strict_types=1);
require_once __DIR__ . '/DataBase.php';

final class Repository{
    public static function search(?int $userId, string $query = '', string $sort = 'title'): array {
        $pdo = DataBase::pdo();
        $allowed = ['title','author','year','created_at'];
        if (!in_array($sort, $allowed, true)) {
            $sort = 'title';
        }
        $where = [];
        $params = [];
        if ($userId !== null) {
            $where[] = "user_id = :uid";
            $params[':uid'] = $userId;
        }
        if ($query !== '') {
            $where[] = "(title LIKE :q OR author LIKE :q OR isbn LIKE :q)";
            $params[':q'] = '%' . $query . '%';
        }
        $sql = "SELECT * FROM books";
        if ($where) {
            $sql = "SELECT * FROM books WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY " . $sort . " ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id, ?int $userId = null): ?array {
        $pdo = DataBase::pdo();
        $sql = "SELECT * FROM books WHERE id = :id";
        $params = [':id' => $id];
        if ($userId !== null) {
            $sql .= " AND user_id = :uid";
            $params[':uid'] = $userId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data, int $userId): bool {
        $pdo = DataBase::pdo();
        $sql = "INSERT INTO books(user_id,title,author,year,cover_url) 
                VALUES(:uid,:t,:a,:y,:c)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':uid'=>$userId,
            ':t'=>$data['title'] ?? '',
            ':a'=>$data['author'] ?? '',
            ':y'=>$data['year'] !== '' ? (int)$data['year'] : null,
            ':c'=>$data['cover_url'] ?? null,
        ]);
    }

    public static function delete(int $id, int $userId): bool {
        $pdo = DataBase::pdo();
        $stmt = $pdo->prepare("DELETE FROM books WHERE id=:id AND user_id=:uid");
        return $stmt->execute([':id'=>$id, ':uid'=>$userId]);
    }
}