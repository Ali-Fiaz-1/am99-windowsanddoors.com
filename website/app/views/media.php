<?php defined('ROOT_PATH') or exit; $head_title = 'Media · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php';
$self = url('admin/media');
$token = '<input type="hidden" name="csrf" value="' . e(admin_csrf()) . '">';
$doneText = ['upload' => 'Picture added.', 'replace' => 'Picture replaced. The old one is kept in storage/backups/media.', 'alt' => 'Alt text saved.', 'brand' => 'Saved. Browsers can keep showing the old icon for a while.'];
?>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if ($done && isset($doneText[$done])): ?><p class="ok" role="status"><?= e($doneText[$done]) ?><?= $warn ? ' The shape is different from the old picture, so check the page: it may be cropped.' : '' ?></p><?php endif; ?>

    <details class="sec new"<?= $error ? ' open' : '' ?>><summary>Add a picture</summary>
      <form method="post" action="<?= e($self) ?>" enctype="multipart/form-data" class="editor">
        <?= $token ?><input type="hidden" name="action" value="upload">
        <label>Picture (JPG, PNG or WebP, up to 8 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required></label>
        <label>Alt text (what the picture shows, for people who cannot see it)<input type="text" name="alt" maxlength="200" required></label>
        <label>File name (optional)<input type="text" name="label" maxlength="40" placeholder="e.g. white-upvc-window"><small>Saved as a small WebP with a safe name starting “up-”.</small></label>
        <div><button type="submit">Upload</button></div>
      </form>
    </details>

    <details class="sec new"><summary>Logo and icons</summary>
      <div class="editor">
        <?php foreach (MEDIA_BRAND as $file => [$label, $w, $h, $rule]): ?>
          <form method="post" action="<?= e($self) ?>" enctype="multipart/form-data" class="brandrow">
            <?= $token ?><input type="hidden" name="action" value="brand"><input type="hidden" name="name" value="<?= e($file) ?>">
            <img src="<?= e(asset('img/' . $file)) ?>" alt="Current <?= e(strtolower($label)) ?>" class="brandimg" width="<?= $w > 120 ? 120 : $w ?>">
            <label><strong><?= e($label) ?></strong><small><?= e($rule) ?></small><input type="file" name="photo" accept="image/png" required></label>
            <div><button type="submit">Replace</button></div>
          </form>
        <?php endforeach; ?>
      </div>
    </details>

    <form method="get" action="<?= e($self) ?>" class="filter">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name or alt text" aria-label="Search pictures">
      <?php if ($show === 'missing'): ?><input type="hidden" name="show" value="missing"><?php endif; ?>
      <button type="submit">Search</button>
    </form>
    <p><a href="<?= e($self) ?>"<?= $show === 'all' ? ' aria-current="true"' : '' ?>>All pictures</a> ·
      <a href="<?= e($self) ?>?show=missing"<?= $show === 'missing' ? ' aria-current="true"' : '' ?>>Missing alt text (<?= (int) $missing ?>)</a></p>

    <?php if (!$items): ?><p class="empty"><?= $show === 'missing' ? 'Every picture has alt text.' : 'No pictures match.' ?></p><?php else: ?>
    <ul class="medialist">
      <?php foreach ($items as $i): $n = $i['name']; $where = $usage[$n] ?? []; ?>
        <li id="m-<?= e($n) ?>">
          <img src="<?= e(asset('img/' . $n . (is_file(ROOT_PATH . "/assets/img/$n-sm.webp") ? '-sm' : '') . '.webp')) ?>" alt="" width="160" loading="lazy" decoding="async">
          <div class="mediabody">
            <strong><?= e($n) ?></strong>
            <small><?= (int) $i['w'] ?> × <?= (int) $i['h'] ?> px · <?= (int) $i['kb'] ?> KB<?= $i['uploaded'] ? ' · added here' : '' ?></small>
            <form method="post" action="<?= e($self . ($show === 'missing' ? '?show=missing' : '')) ?>">
              <?= $token ?><input type="hidden" name="action" value="alt"><input type="hidden" name="name" value="<?= e($n) ?>">
              <label>Alt text<input type="text" name="alt" value="<?= e($i['alt']) ?>" maxlength="200"<?= $i['alt'] === '' ? ' class="missing" placeholder="Missing: describe this picture"' : '' ?>></label>
              <button type="submit">Save alt text</button>
            </form>
            <p class="used"><?= $where ? 'Used on: ' . e(implode(' · ', array_slice($where, 0, 8))) . (count($where) > 8 ? ' · and ' . (count($where) - 8) . ' more' : '') : 'Not used anywhere yet.' ?></p>
            <details><summary>Replace this picture</summary>
              <form method="post" action="<?= e($self) ?>" enctype="multipart/form-data" class="editor">
                <?= $token ?><input type="hidden" name="action" value="replace"><input type="hidden" name="name" value="<?= e($n) ?>">
                <label>New picture<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required></label>
                <small>Same name and place on the website. The old file is backed up first. Use the same shape (<?= (int) $i['w'] ?> × <?= (int) $i['h'] ?>).</small>
                <div><button type="submit">Replace</button></div>
              </form>
            </details>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </main>
</body>
</html>
