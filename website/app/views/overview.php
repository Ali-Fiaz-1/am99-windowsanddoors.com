<?php defined('ROOT_PATH') or exit; $head_title = 'Overview · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php'; ?>
    <div class="stats">
      <?php foreach ($cards as [$label, $n, $to]): ?><a class="stat" href="<?= e(url('admin/' . $to)) ?>"><b><?= (int) $n ?></b><?= e($label) ?></a><?php endforeach; ?>
    </div>
    <h2>Top suggestions</h2>
    <?php if (!$top): ?><p class="ok">Nothing urgent.</p><?php else: ?>
      <ul><?php foreach ($top as $s): ?><li><span class="prio p<?= (int) $s['prio'] ?>"><?= ['', 'High', 'Medium', 'Low'][$s['prio']] ?></span> <?= e($s['page']) ?>: <?= e($s['problem']) ?></li><?php endforeach; ?></ul>
      <p><a href="<?= e(url('admin/suggestions')) ?>">See all suggestions</a></p>
    <?php endif; ?>
    <?php if ($sinceReport): ?><p class="note">Link report last run <?= e($sinceReport) ?>.</p><?php endif; ?>
  </main>
</body>
</html>
