<?php use App\Core\View; ?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>HPC Tracker</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;margin:0;background:#f7f7f8;color:#111}
    header,main,footer{max-width:960px;margin:0 auto;padding:16px}
    nav a{margin-right:12px;text-decoration:none}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;box-shadow:0 1px 2px rgba(0,0,0,.04)}
    table{width:100%;border-collapse:collapse}
    th,td{border-bottom:1px solid #eee;padding:8px;text-align:left}
    .btn{display:inline-block;padding:8px 12px;border-radius:8px;border:1px solid #ddd;background:#fafafa}
    .btn.primary{background:#111;color:#fff;border-color:#111}
    .muted{color:#666}
    form{margin:0}
  </style>
</head>
<body>
<header>
  <nav>
    <a href="/">Start</a>
    <a href="/jobs">Jobs</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <form method="post" action="/logout" style="display:inline"><?php echo App\Core\Csrf::field(); ?><button class="btn">Logout</button></form>
    <?php else: ?>
      <a href="/login">Login</a>
    <?php endif; ?>
  </nav>
</header>
<main>
  <?php echo $content ?? ''; ?>
</main>
<footer class="muted">© <?php echo date('Y'); ?> HPC Tracker</footer>
</body>
</html>
