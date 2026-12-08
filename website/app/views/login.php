<?php defined('ROOT_PATH') or exit; $head_title = 'Sign in'; require __DIR__ . '/head.php'; ?>
<body class="center">
  <form method="post" action="<?= e(url('admin/login')) ?>" class="card">
    <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <label>Username<input type="text" name="username" autocomplete="username" autocapitalize="none" maxlength="60" required autofocus></label>
    <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
    <button type="submit">Sign in</button>
  </form>
</body>
</html>
