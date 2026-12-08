<?php defined('ROOT_PATH') or exit; $head_title = $title . ' · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php'; ?>
    <?php if ($rows !== null): ?>
      <table>
        <thead><tr><th>When</th><th>What</th><th>IP address</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr><td><?= e($r['created_at']) ?></td><td><?= e($r['action']) ?></td><td><?= e($r['ip'] ?? '') ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php elseif ($phase !== null): ?>
      <p class="empty">Nothing here yet. This screen is built in phase <?= (int) $phase ?>.</p>
    <?php else: ?>
      <p class="empty">There is no dashboard screen at this address.</p>
    <?php endif; ?>
  </main>
</body>
</html>
