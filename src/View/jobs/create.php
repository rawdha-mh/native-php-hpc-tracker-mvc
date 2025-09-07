<?php ob_start(); ?>
<div class="card">
  <h2>Job anlegen</h2>
  <form method="post" action="/jobs">
    <?php echo $csrf; ?>
    <label>Titel</label><br>
    <input type="text" name="title" required><br><br>
    <label>Beschreibung</label><br>
    <textarea name="description" rows="4" cols="50"></textarea><br><br>
    <button class="btn primary" type="submit">Speichern</button>
  </form>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
