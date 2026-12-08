<?php defined('ROOT_PATH') or exit; ?>
<body class="shell">
  <header class="top">
    <strong>AM99 Dashboard</strong>
    <a href="<?= e(url()) ?>" target="_blank" rel="noopener">View site</a>
    <span class="who"><?= e($user) ?></span>
    <form method="post" action="<?= e(url('admin/logout')) ?>">
      <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
      <button type="submit">Log out</button>
    </form>
  </header>
  <nav aria-label="Dashboard">
    <?php foreach (ADMIN_MENU as $slug => [$label]): ?>
      <a href="<?= e(url('admin/' . $slug)) ?>"<?= $slug === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <main>
    <h1><?= e($title) ?></h1>
