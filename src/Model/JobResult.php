<?php
namespace App\Model;
use App\Core\DB;
use PDO;

class JobResult {
    private PDO $pdo;
    public function __construct() { $this->pdo = DB::pdo(); }

    public function byJob(int $jobId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM job_results WHERE job_id = ? ORDER BY id DESC");
        $stmt->execute([$jobId]);
        return $stmt->fetchAll();
    }
    public function attach(int $jobId, string $filePath): int {
        $stmt = $this->pdo->prepare("INSERT INTO job_results (job_id, file_path) VALUES (?, ?)");
        $stmt->execute([$jobId, $filePath]);
        return (int)$this->pdo->lastInsertId();
    }
}
