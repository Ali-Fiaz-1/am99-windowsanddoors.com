<?php defined('ROOT_PATH') or exit; $head_title = 'Area pages · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php';
$self = url('admin/areas'); $token = '<input type="hidden" name="csrf" value="' . e(admin_csrf()) . '">'; ?>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <p class="note">Every new area page starts as a draft and hidden from Google. Nothing is published until you do it. Write real, different content for each area: Google can penalise location pages that are copies of each other.</p>

    <details class="sec new"<?= $error ? ' open' : '' ?>><summary>Add an area</summary>
      <form method="post" action="<?= e($self) ?>" class="editor">
        <?= $token ?><input type="hidden" name="action" value="create">
        <label>Area name<input type="text" name="name" maxlength="80" required></label>
        <label>Address ending (optional)<input type="text" name="address" maxlength="60" placeholder="gulberg"><small>It will be /areas/…/</small></label>
        <div><button type="submit">Create draft</button></div>
      </form>
    </details>

    <h2>Areas page (the list of all areas)</h2>
    <?php if ($hub): ?>
      <p><a href="<?= e(url('admin/pages/' . $hub['id'])) ?>"><?= e($hub['h1']) ?></a> · <?= $hub['status'] === 'published' ? 'Published' : 'Not live' ?></p>
    <?php else: ?>
      <form method="post" action="<?= e($self) ?>"><?= $token ?><input type="hidden" name="action" value="hub"><button type="submit">Create the areas page (draft)</button></form>
    <?php endif; ?>

    <h2>Areas</h2>
    <?php if (!$areas): ?><p class="empty">No area pages yet.</p><?php else: ?>
      <table>
        <thead><tr><th>Area</th><th>Address</th><th>Status</th><th>Google</th><th>Copy check</th></tr></thead>
        <tbody>
          <?php foreach ($areas as $a): ?>
            <tr>
              <td><a href="<?= e(url('admin/pages/' . $a['id'])) ?>"><?= e($a['name']) ?></a></td>
              <td>/<?= e($a['path']) ?></td>
              <td><?= $a['status'] === 'published' ? ($a['has_draft'] ? 'Draft waiting' : 'Published') : 'Not live' ?></td>
              <td><?= $a['noindex'] ? 'Hidden (noindex)' : 'Allowed' ?></td>
              <td><?= $a['same'] >= 0.4 ? '<span class="missing">' . (int) round($a['same'] * 100) . '% like ' . e($a['same_name']) . '</span>' : 'OK' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>
