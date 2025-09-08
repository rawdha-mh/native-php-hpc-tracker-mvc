<?php
namespace App\Model;

use App\Core\DB;
use PDO;

class Experiment {
    private PDO $pdo;
    public function __construct() { $this->pdo = DB::pdo(); }

    public function all(int $limit=100): array {
        $st=$this->pdo->prepare("SELECT id,name,description,created_at FROM experiments ORDER BY id DESC LIMIT ?");
        $st->bindValue(1,$limit,PDO::PARAM_INT); $st->execute(); return $st->fetchAll();
    }

    public function listMetrics(): array {
        $st=$this->pdo->query("SELECT DISTINCT name FROM experiment_metrics ORDER BY name");
        return array_map(fn($r)=>$r['name'],$st->fetchAll());
    }

    public function metricSeries(array $ids,string $metric): array {
        if(!$ids) return [];
        $in=implode(',',array_fill(0,count($ids),'?'));
        $sql="SELECT e.id AS experiment_id,e.name AS experiment,m.step,m.value
              FROM experiment_metrics m JOIN experiments e ON e.id=m.experiment_id
              WHERE m.name=? AND m.experiment_id IN ($in)
              ORDER BY m.step ASC,e.id ASC";
        $st=$this->pdo->prepare($sql); $st->execute(array_merge([$metric],$ids));
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function exportRows(array $ids,string $metric): array {
        if(!$ids) return [];
        $in=implode(',',array_fill(0,count($ids),'?'));
        $sql="SELECT e.id AS experiment_id,e.name,m.name AS metric,m.step,m.value,m.ts
              FROM experiment_metrics m JOIN experiments e ON e.id=m.experiment_id
              WHERE m.name=? AND m.experiment_id IN ($in) ORDER BY e.id,m.step";
        $st=$this->pdo->prepare($sql); $st->execute(array_merge([$metric],$ids));
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
