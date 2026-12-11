<?php defined('ROOT_PATH') or exit; $head_title = 'Services · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php'; ?>
    <?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if (!$rows): ?><p class="empty">No pages imported yet. Run tools/import-pages.php once.</p><?php endif; ?>
    <?php foreach ($services as $cat => $svc): ?>
      <h2><?= e($svc['title']) ?></h2>
      <table><tbody>
        <?php foreach ($rows as $r): if (!str_starts_with($r['path'], "services/$cat/")) continue; ?>
          <tr>
            <td><a href="<?= e(url('admin/pages/' . $r['id'])) ?>"><?= $r['path'] === "services/$cat/" ? 'Group page: ' : '' ?><?= e($r['h1']) ?></a></td>
            <td>/<?= e($r['path']) ?></td>
            <td><?= $r['status'] === 'draft' ? 'Not live' : ($r['has_draft'] ? 'Draft waiting' : 'Published') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody></table>
    <?php endforeach; ?>

    <h2>Add a service</h2>
    <form method="post" action="<?= e(url('admin/services')) ?>" class="editor">
      <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
      <fieldset>
        <label>Service group<select name="cat"><?php foreach ($services as $cat => $svc): ?><option value="<?= e($cat) ?>"><?= e($svc['title']) ?></option><?php endforeach; ?></select></label>
        <label>Service name<input type="text" name="name" maxlength="80" required><small>The page address is made from this name.</small></label>
        <label>Use the photos of
          <select name="image">
            <?php foreach ($services as $svc): foreach ($svc['items'] as [$label, $href]): if (!is_file(ROOT_PATH . '/assets/img/svc-' . basename($href) . '-banner.webp')) continue; ?>
              <option value="<?= e(basename($href)) ?>"><?= e($label) ?></option>
            <?php endforeach; endforeach; ?>
          </select>
          <small>For now the new page shows the photos of the service chosen above.</small>
        </label>
        <div><button type="submit">Create draft</button></div>
      </fieldset>
    </form>
  </main>
</body>
</html>
