<?php defined('ROOT_PATH') or exit; $head_title = 'Pages · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php'; ?>
    <form method="get" action="<?= e(url('admin/pages')) ?>" class="bar">
      <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search pages" aria-label="Search pages">
      <select name="show" aria-label="Filter">
        <?php foreach (['' => 'All pages', 'draft' => 'Has a draft', 'noindex' => 'Hidden from Google', 'long' => 'Title or description too long', 'trash' => 'Trash'] as $v => $l): ?>
          <option value="<?= e($v) ?>"<?= $v === $filter ? ' selected' : '' ?>><?= e($l) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Show</button>
    </form>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <details class="sec new"><summary>Create a page</summary>
      <form method="post" action="<?= e(url('admin/pages')) ?>" class="editor">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
        <label>Page name<input type="text" name="name" maxlength="120" required></label>
        <label>Address (optional)<input type="text" name="address" maxlength="180" placeholder="privacy-policy"></label>
        <div><button type="submit">Create draft</button></div>
      </form>
    </details>
    <?php if (!$list): ?>
      <p class="empty"><?= $search === '' && $filter === '' ? 'No pages imported yet. Run tools/import-pages.php once.' : 'No pages match.' ?></p>
    <?php else: ?>
      <p><?= count($list) ?> pages</p>
      <table>
        <thead><tr><th>Page</th><th>Address</th><th>Title</th><th>Description</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($list as $r): $depth = $r['path'] === '' ? 0 : substr_count($r['path'], '/') - 1; $t = mb_strlen($r['seo_title']); $d = mb_strlen($r['meta_desc']); ?>
            <tr>
              <td class="d<?= (int) $depth ?>"><a href="<?= e(url('admin/pages/' . $r['id'])) ?>"><?= e($r['h1']) ?></a></td>
              <td>/<?= e($r['url_path'] ?? $r['path']) ?></td>
              <td<?= $t > 60 ? ' class="over"' : '' ?>><?= $t ?></td>
              <td<?= $d > 160 ? ' class="over"' : '' ?>><?= $d ?></td>
              <td><?= $r['publish_at'] ? 'Scheduled. ' : '' ?><?= $r['status'] === 'trash' ? 'In trash' : ($r['status'] === 'draft' ? 'Not live' : ($r['has_draft'] ? 'Draft waiting' : 'Published')) ?><?= $r['noindex'] ? ', noindex' : '' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>
