<?php
namespace App\Model;
use App\Core\DB;
use PDO;

class User {
    private PDO $pdo;
    public function __construct() { $this->pdo = DB::pdo(); }

    public function findByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare("SELECT id, email, password_hash, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        return $u ?: null;
    }
    public function verifyCredentials(string $email, string $password): ?int {
        $u = $this->findByEmail($email);
        if ($u && password_verify($password, $u['password_hash'])) return (int)$u['id'];
        return null;
    }
}
