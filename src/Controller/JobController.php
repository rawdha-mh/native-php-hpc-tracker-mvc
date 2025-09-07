<?php
namespace App\Controller;
use App\Core\{View, Csrf, Auth};
use App\Model\{Job, JobResult};

final class JobController {
    private Job $jobs;
    private JobResult $results;

    public function __construct() {
        $this->jobs = new Job();
        $this->results = new JobResult();
    }

    private function guard(): void {
        if (!Auth::check()) { header('Location: /login'); exit; }
    }

    public function index(): string {
        $this->guard();
        $jobs = $this->jobs->all(50);
        return View::render('jobs/index', ['jobs' => $jobs]);
    }

    public function createForm(): string {
        $this->guard();
        return View::render('jobs/create', ['csrf' => Csrf::field()]);
    }

    public function store(): string {
        $this->guard();
        Csrf::verify();
        $title = trim($_POST['title'] ?? '');
        $desc  = trim($_POST['description'] ?? '');
        if ($title === '') { http_response_code(422); return "Titel ist erforderlich"; }
        $this->jobs->create($title, $desc, (int)$_SESSION['user_id']);
        header('Location: /jobs'); return '';
    }

    public function show(array $params): string {
        $this->guard();
        $id = (int)($params['id'] ?? 0);
        $job = $this->jobs->find($id);
        if (!$job) { http_response_code(404); return "Job nicht gefunden"; }
        $files = $this->results->byJob($id);
        return View::render('jobs/show', ['job' => $job, 'files' => $files, 'csrf' => Csrf::field()]);
    }

    public function uploadResult(array $params): string
    {
    $this->guard();
    Csrf::verify();
    $id = (int)($params['id'] ?? 0);

    // --- Limits & allowlist ---
    $MAX_BYTES = 20 * 1024 * 1024; // 20 MB (match Nginx client_max_body_size)
    $ALLOWED_MIME = [
        'text/plain',
        'application/pdf',
        'image/png',
        'image/jpeg',
    ];

    // --- Basic upload presence/health ---
    if (
        !isset($_FILES['file']) ||
        !is_uploaded_file($_FILES['file']['tmp_name'] ?? '') ||
        ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
    ) {
        http_response_code(400);
        return 'Upload fehlgeschlagen';
    }

    // --- Size guard ---
    $size = (int)($_FILES['file']['size'] ?? 0);
    if ($size <= 0 || $size > $MAX_BYTES) {
        http_response_code(422);
        return 'Datei ist zu groß (max. 20 MB)';
    }

    // --- MIME guard (server-side, don’t trust browser) ---
    $finfo = new \finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($_FILES['file']['tmp_name']) ?: 'application/octet-stream';
    if (!in_array($mime, $ALLOWED_MIME, true)) {
        http_response_code(422);
        return 'Dateityp nicht erlaubt';
    }

    // --- Safe unique filename (keep extension) ---
    $orig   = basename($_FILES['file']['name']);
    $safe   = preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig) ?: 'file';
    $ext    = strtolower(pathinfo($safe, PATHINFO_EXTENSION));
    $rand   = bin2hex(random_bytes(6));
    $destName = sprintf('%d_%s%s', time(), $rand, $ext ? ('.' . $ext) : '');

    // --- Move to uploads dir (absolute path) ---
    $targetDir = __DIR__ . '/../../public/uploads';
    @mkdir($targetDir, 0777, true);
    $dest = $targetDir . '/' . $destName;

    if (!move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        http_response_code(500);
        return 'Konnte Datei nicht verschieben';
    }

    // Make sure it’s readable by Nginx, not executable
    @chmod($dest, 0644);

    // Public URL Nginx will serve
    $publicUrl = '/uploads/' . $destName;

    // Store URL in DB (associate with this job)
    $this->results->attach($id, $publicUrl);

    // ---- Redirect (PRG) to the job detail page: /jobs/<id> ----
    $redirectUrl = '/jobs/' . $id;

    // If anything was buffered, discard it so headers can be sent cleanly
    if (function_exists('ob_get_length') && ob_get_length()) {
        @ob_end_clean();
    }

    // Try to send the HTTP redirect header
    http_response_code(303);
    @header('Location: ' . $redirectUrl);

    // Always return a tiny HTML fallback that triggers a client-side redirect too
    return '<!doctype html>
        <html lang="en">
        <head>
        <meta charset="utf-8">
        <title>Redirecting…</title>
        <meta http-equiv="refresh" content="0; url=' . htmlspecialchars($redirectUrl, ENT_QUOTES) . '">
        <script>location.replace(' . json_encode($redirectUrl) . ');</script>
        </head>
        <body>
        <p>Weiter zu <a href="' . htmlspecialchars($redirectUrl, ENT_QUOTES) . '">Job</a>…</p>
        </body>
        </html>';
    }


    public function apiList(): string {
        header('Content-Type: application/json');
        $jobs = $this->jobs->all(100);
        return json_encode(['data' => $jobs], JSON_PRETTY_PRINT);
    }
}
