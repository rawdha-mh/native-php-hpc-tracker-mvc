<?php
namespace App\Model;
use App\Core\DB;
use PDO;

class Job {
    private PDO $pdo;
    public function __construct() { $this->pdo = DB::pdo(); }

    public function all(int $limit=50): array {
        $stmt = $this->pdo->prepare("SELECT id, title, status, created_at FROM jobs ORDER BY id DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function create(string $title, ?string $description, int $ownerId): int {
        $stmt = $this->pdo->prepare("INSERT INTO jobs (title, description, owner_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $description, $ownerId]);
        return (int)$this->pdo->lastInsertId();
    }
    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM jobs WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
