<?php ob_start(); ?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center">
    <h2>Jobs</h2>
    <a class="btn primary" href="/jobs/create">Neuer Job</a>
  </div>
  <table>
    <thead><tr><th>ID</th><th>Titel</th><th>Status</th><th>Erstellt</th></tr></thead>
    <tbody>
      <?php foreach ($jobs as $j): ?>
        <tr>
          <td><?php echo (int)$j['id']; ?></td>
          <td><a href="/jobs/<?php echo (int)$j['id']; ?>"><?php echo App\Core\View::e($j['title']); ?></a></td>
          <td><?php echo App\Core\View::e($j['status']); ?></td>
          <td><?php echo App\Core\View::e($j['created_at']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
