<?php defined('ROOT_PATH') or exit; $head_title = 'Blog · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php'; ?>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <details class="sec new"<?= $error ? ' open' : '' ?>><summary>Write a new post</summary>
      <form method="post" action="<?= e(url('admin/blog')) ?>" class="editor">
        <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
        <label>Title<input type="text" name="title" maxlength="120" required></label>
        <label>Address ending (optional)<input type="text" name="address" maxlength="80" placeholder="my-new-post"><small>It will be /blog/…/</small></label>
        <div><button type="submit">Create draft</button></div>
      </form>
    </details>
    <p><a href="<?= e(url('admin/blog')) ?>">Posts</a> · <a href="<?= e(url('admin/blog')) ?>?show=trash">Trash</a></p>
    <?php if (!$posts): ?><p class="empty">No posts here.</p><?php else: ?>
      <table>
        <thead><tr><th>Post</th><th>Date</th><th>Address</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($posts as $r): ?>
            <tr>
              <td><a href="<?= e(url('admin/pages/' . $r['id'])) ?>"><?= e($r['h1']) ?></a></td>
              <td><?= e($r['date']) ?></td>
              <td>/<?= e($r['url_path'] ?? $r['path']) ?></td>
              <td><?= $r['publish_at'] ? 'Scheduled. ' : '' ?><?= $r['status'] === 'trash' ? 'In trash' : ($r['status'] === 'draft' ? 'Not live' : ($r['has_draft'] ? 'Draft waiting' : 'Published')) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>
