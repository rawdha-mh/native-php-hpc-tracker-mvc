<link rel="stylesheet" href="/css/home.css">

<div class="container">
  <section class="hero">
    <div class="hero__content">
      <h1 class="hero__title">Willkommen zum HPC Job &amp; Experiment Tracker</h1>
      <p class="hero__subtitle">
        Verwalte Jobs, vergleiche Experimente und exportiere Metriken – alles an einem Ort.
      </p>

      <div class="actions">
        <a class="btn primary" href="/jobs">Jobs ansehen</a>
        <a class="btn ghost" href="/experiments">Experiments</a>
        <a class="btn ghost" href="/api/jobs">API</a>
        <?php if (function_exists('is_logged_in') ? is_logged_in() : !empty($_SESSION['user_id'])): ?>
    <form action="/logout" method="post" style="display:inline;">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <button type="submit" class="btn ghost">Logout</button>
    </form>
  <?php else: ?>
      <a class="btn ghost" href="/login">Login</a>
  <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="card">
    <h2 style="margin:0 0 6px;">Schnellstart</h2>
    <ul style="margin:8px 0 0 18px;">
      <li><a href="/jobs">Jobs ansehen</a></li>
      <li><a href="/api/jobs">API: /api/jobs</a></li>
      <li><a href="/experiments">Experiments</a></li>
    </ul>
  </section>
</div>
