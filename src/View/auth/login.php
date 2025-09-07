<?php ob_start(); ?>
<div class="card">
  <h2>Login</h2>
  <?php if (!empty($error)): ?><p style="color:#b00020"><?php echo App\Core\View::e($error); ?></p><?php endif; ?>
  <form method="post" action="/login">
    <?php echo $csrf; ?>
    <label>E-Mail</label><br>
    <input type="email" name="email" required><br><br>
    <label>Passwort</label><br>
    <input type="password" name="password" required><br><br>
    <button class="btn primary" type="submit">Einloggen</button>
  </form>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>
