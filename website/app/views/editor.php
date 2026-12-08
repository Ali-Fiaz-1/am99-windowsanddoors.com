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
    <p><a href="<?= e(url('admin/pages')) ?>">← All pages</a> · <a href="<?= e(url($record['path'])) ?>" target="_blank" rel="noopener">Open on the website</a><?= $hasDraft ? ' · <strong>You are editing an unpublished draft</strong>' : '' ?></p>
    <?php if ($done): ?><p class="ok" role="status"><?= e($done) ?></p><?php endif; ?>
    <?php if ($problems): ?><div class="error" role="alert">Not published. <?= e(implode(' ', $problems)) ?></div><?php endif; ?>

    <form method="post" action="<?= e(url('admin/pages/' . $record['id'])) ?>" id="editor" class="editor">
      <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
      <div class="tabs" role="tablist"></div>

      <fieldset data-tab="Content">
        <?php $field('h1', 'H1 (main heading)') ?>
        <?php if ($isPost): require __DIR__ . '/rich-editor.php'; elseif ($kind !== null): require __DIR__ . '/text-sections.php'; elseif ($body !== null): require __DIR__ . '/service-sections.php'; else: ?>
          <p class="note">Section editing for this kind of page is not built yet.</p>
        <?php endif; ?>
      </fieldset>

      <fieldset data-tab="URL &amp; Parent">
        <label>Address<input type="text" value="/<?= e($record['path']) ?>" readonly></label>
        <p class="note">Changing an address (with an automatic 301 redirect) is the next part of Phase 2.</p>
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
        <p class="note">Custom JSON-LD and head code come in a later part.</p>
      </fieldset>

      <div class="actions">
        <button type="submit" name="action" value="draft">Save draft</button>
        <button type="submit" name="action" value="publish" class="primary">Publish</button>
        <?php if ($isNew && $record['status'] === 'published'): ?><button type="submit" name="action" value="unpublish" class="quiet">Unpublish</button><?php endif; ?>
        <?php if ($record['draft'] !== null): ?><button type="submit" name="action" value="discard" class="quiet">Discard draft</button><?php endif; ?>
      </div>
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
