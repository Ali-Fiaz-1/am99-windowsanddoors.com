<?php defined('ROOT_PATH') or exit; $head_title = 'Link report · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php'; ?>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if ($done): ?><p class="ok" role="status">The check is finished.</p><?php endif; ?>
    <form method="post" action="<?= e(url('admin/links')) ?>">
      <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
      <p class="note">Visits every live page and checks each link to another page on this website. It takes about a minute. Links to other websites are not checked.</p>
      <button type="submit" class="primary">Check all links now</button>
    </form>
    <?php if (!$report): ?><p class="empty">The check has not been run yet.</p><?php else: ?>
      <p>Last check: <?= e(date('j M Y, H:i', $report['at'])) ?> · <?= (int) $report['pages'] ?> pages · <?= (int) $report['links'] ?> different links.</p>
      <?php if ($report['errors']): ?><h2>Pages that did not load</h2><ul><?php foreach ($report['errors'] as $x): ?><li><?= e($x['page']) ?> answered <?= (int) $x['status'] ?></li><?php endforeach; ?></ul><?php endif; ?>

      <h2>Broken links (<?= count($report['broken']) ?>)</h2>
      <?php if (!$report['broken']): ?><p class="ok">No broken links.</p><?php else: ?>
        <table><thead><tr><th>Link</th><th>Answer</th><th>Found on</th></tr></thead><tbody>
          <?php foreach ($report['broken'] as $b): ?><tr><td><?= e($b['to']) ?></td><td><?= (int) $b['status'] ?: 'no answer' ?></td><td><?= e(implode(', ', $b['from'])) ?></td></tr><?php endforeach; ?>
        </tbody></table>
      <?php endif; ?>

      <h2>Links to a redirected address (<?= count($report['redirected']) ?>)</h2>
      <?php if (!$report['redirected']): ?><p class="ok">None.</p><?php else: ?>
        <p class="note">These work, but visitors take an extra step. Change the link to the new address.</p>
        <table><thead><tr><th>Link</th><th>Goes to</th><th>Found on</th></tr></thead><tbody>
          <?php foreach ($report['redirected'] as $b): ?><tr><td><?= e($b['to']) ?></td><td><?= e($b['goes']) ?><?= $b['chain'] ? ' (and then redirects again)' : '' ?></td><td><?= e(implode(', ', $b['from'])) ?></td></tr><?php endforeach; ?>
        </tbody></table>
      <?php endif; ?>

      <h2>Pages no other page links to (<?= count($report['orphans']) ?>)</h2>
      <?php if (!$report['orphans']): ?><p class="ok">Every page is linked from somewhere.</p><?php else: ?>
        <ul><?php foreach ($report['orphans'] as $o): ?><li><?= e($o['name']) ?> — <?= e($o['page']) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>
</body>
</html>
