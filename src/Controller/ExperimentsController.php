<?php
namespace App\Controller;
use App\Core\View;
use App\Model\Experiment;
use function \render;
final class ExperimentsController {
    private Experiment $exp;
    public function __construct(){ $this->exp = new Experiment(); }

    public function index(): void {
        $experiments = $this->exp->all();
        $metrics     = $this->exp->listMetrics();
        render('experiments/index', compact('experiments','metrics'));
    }

    public function compare(): void {
        $idsParam = $_GET['ids'] ?? [];
        $ids = is_array($idsParam) ? array_filter(array_map('intval',$idsParam))
                                   : array_filter(array_map('intval', explode(',', (string)$idsParam)));
        $metric = $_GET['metric'] ?? 'accuracy';
        if (!$ids) { http_response_code(400); echo 'ids required'; return; }
        $rows = $this->exp->metricSeries($ids,$metric);
        render('experiments/compare', compact('rows','metric','ids'));
    }

    public function export(): void {
        $ids = array_filter(array_map('intval', explode(',', $_GET['ids'] ?? '')));
        $metric = $_GET['metric'] ?? 'accuracy';
        $format = strtolower($_GET['format'] ?? 'csv');
        if (!$ids) { http_response_code(400); echo 'ids required'; return; }
        $rows = $this->exp->exportRows($ids,$metric);
        if ($format==='json'){ header('Content-Type: application/json'); echo json_encode($rows); return; }
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="export_'.$metric.'.csv"');
        $out=fopen('php://output','w');
        fputcsv($out,array_keys($rows[0] ?? ['experiment_id','name','metric','step','value','ts']));
        foreach($rows as $r) fputcsv($out,$r);
        fclose($out);
    }
}
