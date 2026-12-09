<?php defined('ROOT_PATH') or exit; $head_title = 'Suggestions · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php';
$self = url('admin/suggestions'); $token = '<input type="hidden" name="csrf" value="' . e(admin_csrf()) . '">';
$names = [1 => 'High', 2 => 'Medium', 3 => 'Low']; ?>
    <p class="note">Advice only. Nothing here changes your website. “Fix” opens the right place; “Dismiss” hides a suggestion you have decided to ignore.</p>
    <p>
      <?php foreach ([0 => 'All', 1 => 'High', 2 => 'Medium', 3 => 'Low'] as $k => $l): ?><a href="<?= e($self . ($k ? '?priority=' . $k : '')) ?>"<?= $k === $priority ? ' aria-current="true"' : '' ?>><?= e($l) ?> (<?= (int) $counts[$k] ?>)</a> · <?php endforeach; ?>
      <a href="<?= e($self . '?dismissed=1') ?>"<?= $showDismissed ? ' aria-current="true"' : '' ?>>Dismissed (<?= (int) $counts['hidden'] ?>)</a>
    </p>
    <?php if (!$list): ?><p class="empty">Nothing to show here.</p><?php else: ?>
      <ul class="medialist">
        <?php foreach ($list as $s): ?>
          <li class="enq">
            <div class="mediabody">
              <strong><span class="prio p<?= (int) $s['prio'] ?>"><?= e($names[$s['prio']]) ?></span> <?= e($s['page']) ?></strong>
              <p><?= e($s['problem']) ?></p>
              <small>Why it matters: <?= e($s['why']) ?></small>
              <form method="post" action="<?= e($self . ($showDismissed ? '?dismissed=1' : '')) ?>" class="inline">
                <?= $token ?><input type="hidden" name="action" value="<?= $s['dismissed'] ? 'restore' : 'dismiss' ?>"><input type="hidden" name="id" value="<?= e($s['id']) ?>">
                <a class="btn-link" href="<?= e(url('admin/' . $s['fix'])) ?>"><?= e($s['fixLabel']) ?></a>
                <button type="submit" class="quiet"><?= $s['dismissed'] ? 'Show again' : 'Dismiss' ?></button>
              </form>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <h2>Local SEO checklist</h2>
    <p class="note">These happen outside the website, so tick each one yourself when it is done.</p>
    <form method="post" action="<?= e($self) ?>">
      <?= $token ?><input type="hidden" name="action" value="checklist">
      <?php foreach (LOCAL_CHECKLIST as $id => $text): ?>
        <label class="check"><input type="checkbox" name="done[]" value="<?= e($id) ?>"<?= in_array($id, $ticked, true) ? ' checked' : '' ?>> <?= e($text) ?></label>
      <?php endforeach; ?>
      <div><button type="submit">Save checklist</button></div>
    </form>
  </main>
</body>
</html>
