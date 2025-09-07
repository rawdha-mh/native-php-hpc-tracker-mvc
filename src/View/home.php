<?php ob_start(); ?>
<div class="card">
  <h1>Willkommen zum HPC Job & Experiment Tracker</h1>
  <p class="muted">Natives PHP mit MVC-inspirierter Struktur: Router, Controller, Models, CSRF, PDO, Uploads, JSON API.</p>
  <ul>
    <li><a href="/jobs">Jobs ansehen</a></li>
    <li><a href="/api/jobs">API: /api/jobs</a></li>
  </ul>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
