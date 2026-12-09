<?php defined('ROOT_PATH') or exit; $head_title = $title . ' · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php';
global $SERVICES;
$images = image_names();
$input = function (string $name, string $label, string $type, $v) use ($images, $SERVICES) {
    $n = e($name);
    if ($type === 'check' || $type === 'video') {
        echo '<label class="check"><input type="checkbox" name="' . $n . '" value="1"' . ($v ? ' checked' : '') . '> ' . e($label) . '</label>';
        return;
    }
    if ($type === 'cats') {
        echo '<div><strong>' . e($label) . '</strong>';
        foreach ($SERVICES as $k => $svc) echo '<label class="check"><input type="checkbox" name="' . $n . '[]" value="' . e($k) . '"' . (in_array($k, (array) $v, true) ? ' checked' : '') . '> ' . e($svc['menu']) . '</label>';
        echo '</div>';
        return;
    }
    echo '<label>' . e($label);
    if ($type === 'long' || $type === 'lines') echo '<textarea name="' . $n . '" rows="' . ($type === 'lines' ? 6 : 3) . '">' . e((string) $v) . '</textarea>';
    elseif ($type === 'icon' || $type === 'image') {
        echo '<select name="' . $n . '">' . ($type === 'image' ? '<option value="">Choose…</option>' : '');
        foreach ($type === 'icon' ? ICON_CHOICES : $images as $o) echo '<option value="' . e($o) . '"' . ($o === $v ? ' selected' : '') . '>' . e($o) . '</option>';
        echo '</select>';
    } else {
        $shown = is_array($v) ? implode(', ', $v) : (string) $v;
        echo '<input type="text" name="' . $n . '" value="' . e($shown) . '"' . ($type === 'images' ? ' list="photo-names"' : '') . '>';
        if ($type === 'images') echo '<small>Photo names, comma separated.</small>';
    }
    echo '</label>';
};
?>
    <datalist id="photo-names"><?php foreach ($images as $i): ?><option value="<?= e($i) ?>"><?php endforeach; ?></datalist>
    <?php if ($done): ?><p class="ok" role="status"><?= e($done) ?></p><?php endif; ?>
    <?php if ($problems): ?><p class="error" role="alert">Not saved. <?= e(implode(' ', $problems)) ?></p><?php endif; ?>
    <p class="note">Saving here changes the website straight away.</p>
    <?php foreach ($sets as $key => $set): [, $label, , $shape, $columns] = $set['def']; ?>
      <details class="sec new"<?= count($sets) === 1 || $set['open'] ? ' open' : '' ?>>
        <summary><span><?= e($label) ?></span></summary>
        <?php if ($key === 'reviews' && !$set['saved']): ?><p class="error">These three came from the old site and are on the website now. Once you save, only testimonials ticked “Real client, permission received” are shown.</p><?php endif; ?>
        <form method="post" action="<?= e(url('admin/' . $page)) ?>" class="editor">
          <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>">
          <input type="hidden" name="set" value="<?= e($key) ?>">
          <?php if ($shape === 'map'): ?>
            <fieldset><?php foreach ($columns as $f => [$l, $type]) $input("v[$f]", $l, $type, $set['value'][$f] ?? ''); ?></fieldset>
          <?php else: ?>
            <div class="sections">
              <?php $rows = array_values($set['value']); foreach (array_merge($rows, [null, null]) as $i => $row): ?>
                <div class="sec row">
                  <div class="rowhead"><span><?= $row === null ? 'New row (leave empty to skip)' : 'Row ' . ($i + 1) ?></span>
                    <span class="move"><button type="button" class="quiet" data-move="-1" aria-label="Move up">↑</button><button type="button" class="quiet" data-move="1" aria-label="Move down">↓</button></span></div>
                  <?php foreach ($columns as $f => [$l, $type]) $input("v[$i][$f]", $l, $type, $row === null ? '' : ($shape === 'values' ? $row : ($row[$f] ?? ''))); ?>
                </div>
              <?php endforeach; ?>
            </div>
            <p class="note">Clear a row’s text to remove it.</p>
          <?php endif; ?>
          <div class="actions">
            <button type="submit" name="action" value="save" class="primary">Save to website</button>
            <?php if ($set['saved']): ?>
              <button type="submit" name="action" value="undo" class="quiet">Undo last save</button>
              <button type="submit" name="action" value="reset" class="quiet" data-confirm="Go back to the original content?">Reset to original</button>
            <?php endif; ?>
          </div>
        </form>
      </details>
    <?php endforeach; ?>
  </main>
  <script src="<?= e(asset('js/admin.js')) ?>"></script>
</body>
</html>
