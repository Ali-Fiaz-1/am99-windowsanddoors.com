<?php defined('ROOT_PATH') or exit; $head_title = 'Redirects & 404s · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php';
$self = url('admin/redirects');
$token = '<input type="hidden" name="csrf" value="' . e(admin_csrf()) . '">';
$doneText = ['added' => 'Redirect saved. It works on the website straight away.', 'deleted' => 'Redirect removed.', 'imported' => 'Import finished.', 'dismissed' => 'Done.'];
$pick = function (string $name) use ($targets): string {
    $o = '<select name="' . $name . '" aria-label="Send visitors to"><option value="">Choose a page…</option><option value="home">Home page</option>';
    foreach ($targets as $t) if ($t['path'] !== '') $o .= '<option value="' . e($t['path']) . '">' . e($t['h1'] ?: '/' . $t['path']) . ' (/' . e($t['url_path'] ?? $t['path']) . ')</option>';
    return $o . '</select>';
};
?>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if ($done && isset($doneText[$done])): ?><p class="ok" role="status"><?= e($doneText[$done]) ?><?= $imported ? ' Added ' . (int) $imported[0] . '.' : '' ?></p><?php endif; ?>
    <?php if ($imported && $imported[1]): ?><p class="error" role="alert">Some lines were skipped: <?= e(implode(' ', $imported[1])) ?></p><?php endif; ?>

    <details class="sec new"<?= $error ? ' open' : '' ?>><summary>Add a redirect</summary>
      <form method="post" action="<?= e($self) ?>" class="editor">
        <?= $token ?><input type="hidden" name="action" value="add">
        <label>Old address (the one that no longer works)<input type="text" name="from" maxlength="190" placeholder="old-page/" required></label>
        <label>Type
          <select name="code"><option value="301">301 — moved for good (use this for most)</option><option value="302">302 — moved for a short time</option><option value="410">410 — gone, nothing replaces it</option></select>
        </label>
        <label>Send visitors to<?= $pick('to') ?></label>
        <label>…or to another website (full https:// address)<input type="text" name="to_url" maxlength="300" placeholder="https://"></label>
        <small>A redirect cannot start at a live page, and cannot point at another redirect, so there are no chains or loops. For 410 the target is ignored.</small>
        <div><button type="submit">Save redirect</button></div>
      </form>
    </details>

    <details class="sec new"><summary>Import or export (CSV)</summary>
      <form method="post" action="<?= e($self) ?>" enctype="multipart/form-data" class="editor">
        <?= $token ?><input type="hidden" name="action" value="import">
        <label>CSV file with the columns <code>from,to,code</code> (code is optional: 301, 302 or 410)<input type="file" name="csv" accept=".csv,text/csv,text/plain" required></label>
        <div><button type="submit">Import</button> <a href="<?= e($self) ?>?export=1">Download current redirects</a></div>
      </form>
    </details>

    <h2>Redirects</h2>
    <?php if (!$rules): ?><p class="empty">No redirects yet. Changing a page address adds one automatically.</p><?php else: ?>
      <table>
        <thead><tr><th>Old address</th><th>Goes to</th><th>Type</th><th>Made by</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($rules as $r): ?>
            <tr>
              <td>/<?= e($r['from_path']) ?></td>
              <td><?= e($r['shown']) ?></td>
              <td><?= (int) $r['code'] ?></td>
              <td><?= $r['owner_path'] === null ? 'You' : 'A deleted page' ?></td>
              <td><?php if ($r['owner_path'] === null): ?>
                <form method="post" action="<?= e($self) ?>"><?= $token ?><input type="hidden" name="action" value="delete"><input type="hidden" name="from" value="<?= e($r['from_path']) ?>"><button type="submit" class="quiet" data-confirm="Remove this redirect?">Remove</button></form>
              <?php else: ?>Restore the page to remove<?php endif; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <h2>Addresses people asked for that do not exist (404)</h2>
    <?php if (!$missing): ?><p class="empty">Nothing missing has been asked for yet.</p><?php else: ?>
      <table>
        <thead><tr><th>Address</th><th>Times</th><th>Last</th><th>Came from</th><th>Fix</th></tr></thead>
        <tbody>
          <?php foreach ($missing as $m): ?>
            <tr>
              <td><?= e($m['path']) ?></td>
              <td><?= (int) $m['hits'] ?></td>
              <td><?= e(date('j M, H:i', $m['last'])) ?></td>
              <td><?= e($m['ref'] ?: '—') ?></td>
              <td>
                <form method="post" action="<?= e($self) ?>" class="inline"><?= $token ?><input type="hidden" name="action" value="fix404"><input type="hidden" name="from" value="<?= e($m['path']) ?>">
                  <?= $pick('to') ?><button type="submit" name="code" value="301">Redirect</button><button type="submit" name="code" value="410" class="quiet">Gone</button>
                </form>
                <form method="post" action="<?= e($self) ?>"><?= $token ?><input type="hidden" name="action" value="dismiss"><input type="hidden" name="from" value="<?= e($m['path']) ?>"><button type="submit" class="quiet">Ignore</button></form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <form method="post" action="<?= e($self) ?>"><?= $token ?><input type="hidden" name="action" value="clear"><button type="submit" class="quiet" data-confirm="Clear the whole 404 list?">Clear the list</button></form>
    <?php endif; ?>
  </main>
</body>
</html>
