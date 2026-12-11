<?php defined('ROOT_PATH') or exit; $head_title = $title . ' · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php';
$field = function (string $name, string $label, int $limit = 0, bool $long = false, string $help = '') use ($data) {
    $max = PAGE_FIELDS[$name];
    $count = $limit ? ' data-limit="' . $limit . '"' : '';
    echo '<label>' . e($label);
    echo $long
        ? '<textarea name="' . $name . '" rows="3" maxlength="' . $max . '"' . $count . '>' . e((string) $data[$name]) . '</textarea>'
        : '<input type="text" name="' . $name . '" value="' . e((string) $data[$name]) . '" maxlength="' . $max . '"' . $count . '>';
    if ($help !== '') echo '<small>' . e($help) . '</small>';
    echo '</label>';
};
$check = function (string $name, string $label) use ($data) {
    echo '<label class="check"><input type="checkbox" name="' . $name . '" value="1"' . ($data[$name] ? ' checked' : '') . '> ' . e($label) . '</label>';
};
?>
    <p><a href="<?= e(url('admin/pages')) ?>">← All pages</a> · <?php if ($record['status'] === 'published'): ?><a href="<?= e(url($record['path'])) ?>" target="_blank" rel="noopener">Open on the website</a><?php else: ?>Not on the website<?php endif; ?><?= $hasDraft ? ' · <strong>You are editing an unpublished draft</strong>' : '' ?></p>
    <?php if ($done): ?><p class="ok" role="status"><?= e($done) ?></p><?php endif; ?>
    <?php if ($problems): ?><div class="error" role="alert"><?= e(implode(' ', $problems)) ?></div><?php endif; ?>

    <form method="post" action="<?= e(url('admin/pages/' . $record['id'])) ?>" id="editor" class="editor">
      <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
      <div class="tabs" role="tablist"></div>

      <fieldset data-tab="Content">
        <?php $field('h1', 'H1 (main heading)') ?>
        <?php if ($isCustom): require __DIR__ . '/custom-fields.php'; elseif ($isPost): require __DIR__ . '/rich-editor.php'; elseif ($kind !== null): require __DIR__ . '/text-sections.php'; elseif ($body !== null): require __DIR__ . '/service-sections.php'; else: ?>
          <p class="note">The sections of this kind of page cannot be edited here yet.</p>
        <?php endif; ?>
      </fieldset>

      <fieldset data-tab="URL &amp; Parent">
        <label>Current address<input type="text" value="/<?= e(address_of($record)) ?>" readonly data-address></label>
        <?php if ($record['path'] !== '' && $record['status'] !== 'trash'): ?>
          <label>New address (the part after the domain, including the parent)<input type="text" name="address" value="<?= e(address_of($record)) ?>" maxlength="180"></label>
          <p class="note">Takes effect at once. The old address redirects (301) to the new one, and pages beneath it move too. Changing addresses can affect search rankings.</p>
          <div><button type="submit" name="action" value="address" data-confirm="Change the address now?">Change address</button></div>
        <?php else: ?><p class="note">This address cannot be changed.</p><?php endif; ?>
      </fieldset>

      <fieldset data-tab="SEO">
        <div class="google" aria-label="Google result preview">
          <span class="g-url"></span><span class="g-title"></span><span class="g-desc"></span>
        </div>
        <?php $field('seo_title', 'SEO title', 60); $field('meta_desc', 'Meta description', 160, true); $field('focus_keyword', 'Focus keyword'); ?>
        <?php $field('canonical', 'Canonical address', 0, false, 'Leave empty to use the page’s own address.'); ?>
        <?php $check('noindex', 'Hide from search engines (noindex)'); $check('nofollow', 'Do not follow links (nofollow)'); $check('in_sitemap', 'Include in the sitemap'); ?>
      </fieldset>

      <fieldset data-tab="Social">
        <?php $field('og_title', 'Share title', 0, false, 'Empty = SEO title.'); $field('og_desc', 'Share description', 0, true, 'Empty = meta description.'); $field('og_image', 'Share image (full https:// address)', 0, false, 'Empty = the site default.'); ?>
        <p class="note">Used by Facebook, WhatsApp and X (Twitter).</p>
      </fieldset>

      <fieldset data-tab="Advanced">
        <p class="note">Custom structured data (JSON-LD) and extra head code are not available yet.</p>
      </fieldset>

      <?php $own = page_is_own($record); ?>
      <div class="actions">
        <?php if ($record['status'] === 'trash'): ?>
          <button type="submit" name="action" value="untrash">Restore from trash</button>
        <?php else: ?>
          <button type="submit" name="action" value="draft">Save draft</button>
          <button type="submit" name="action" value="preview">Preview</button>
          <button type="submit" name="action" value="publish" class="primary">Publish</button>
          <?php if (($isNew || $isCustom) && $record['status'] === 'published'): ?><button type="submit" name="action" value="unpublish" class="quiet">Unpublish</button><?php endif; ?>
          <?php if ($record['draft'] !== null): ?><button type="submit" name="action" value="discard" class="quiet">Discard draft</button><?php endif; ?>
          <?php if ($own): ?><button type="submit" name="action" value="duplicate" class="quiet">Duplicate</button><?php endif; ?>
          <span class="saved" role="status"></span>
        <?php endif; ?>
      </div>
      <?php if ($record['status'] !== 'trash'): ?>
        <div class="bar">
          <?php if ($record['publish_at']): ?>
            <span>Scheduled for <?= e((new DateTime('@' . $record['publish_at']))->setTimezone(new DateTimeZone('Asia/Karachi'))->format('j M Y, H:i')) ?> (Lahore time)</span>
            <button type="submit" name="action" value="unschedule" class="quiet">Cancel schedule</button>
          <?php else: ?>
            <input type="datetime-local" name="publish_at" aria-label="Publish at (Lahore time)">
            <button type="submit" name="action" value="schedule" class="quiet">Schedule (Lahore time)</button>
          <?php endif; ?>
        </div>
        <?php if ($own): ?>
          <div class="bar">
            <select name="target" aria-label="After deleting, visitors go to">
              <option value="">After deleting…</option>
              <option value="410">Show “Gone” (410)</option>
              <?php foreach ($targets as $t): if ($t['path'] === $record['path']) continue; ?><option value="<?= e($t['path'] ?: 'home') ?>">Redirect to: <?= e($t['h1']) ?></option><?php endforeach; ?>
            </select>
            <button type="submit" name="action" value="trash" class="quiet" data-confirm="Move this page to the trash?">Move to trash</button>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </form>

    <h2>Earlier versions</h2>
    <?php if (!$revisions): ?>
      <p class="note">None yet. A copy is kept each time you publish.</p>
    <?php else: ?>
      <?php foreach ($revisions as $rev): $old = json_decode($rev['data'], true) ?: []; ?>
        <form method="post" action="<?= e(url('admin/pages/' . $record['id'])) ?>" class="rev">
          <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
          <input type="hidden" name="revision" value="<?= (int) $rev['id'] ?>">
          <span>Replaced <?= e($rev['created_at']) ?>: “<?= e((string) ($old['seo_title'] ?? '')) ?>”</span>
          <button type="submit" name="action" value="restore" class="quiet">Restore</button>
        </form>
      <?php endforeach; ?>
    <?php endif; ?>
  </main>
  <script src="<?= e(asset('js/admin.js')) ?>"></script>
</body>
</html>
