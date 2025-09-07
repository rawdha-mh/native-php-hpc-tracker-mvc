<?php ob_start(); ?>
<div class="card">
  <h2>Job #<?php echo (int)$job['id']; ?> – <?php echo App\Core\View::e($job['title']); ?></h2>
  <p>Status: <strong><?php echo App\Core\View::e($job['status']); ?></strong></p>
  <p><?php echo nl2br(App\Core\View::e($job['description'] ?? '')); ?></p>

  <h3>Ergebnisse</h3>
  <ul>
    <?php foreach ($files as $f): ?>
    <li><a href="<?php echo App\Core\View::e($f['file_path']); ?>" target="_blank"><?php echo App\Core\View::e(basename($f['file_path'])); ?></a></li>
    <?php endforeach; ?>
  </ul>

  <h4>Datei hochladen</h4>
  <form method="post" enctype="multipart/form-data" action="/jobs/<?php echo (int)$job['id']; ?>/upload">
    <?php echo $csrf; ?>
    <input type="file" name="file" required>
    <button class="btn" type="submit">Upload</button>
  </form>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
