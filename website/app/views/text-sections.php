<?php defined('ROOT_PATH') or exit;
$defs = text_sections($kind);
$textField = function (string $key, array $def) use ($body) {
    [$label, $default] = $def;
    $value = $body['texts'][$key] ?? $default;
    echo '<label>' . e($label) . '<textarea name="body[texts][' . $key . ']" rows="' . (mb_strlen($default) > 90 ? 4 : 2) . '">' . e($value) . '</textarea></label>';
};
foreach ($defs['hero'][1] as $key => $def) $textField($key, $def);
$order = array_unique(array_merge($body['order'], array_diff(array_keys($defs), ['hero'])));
?>
<p class="note">Sections in page order. Move them, or untick to hide. An emptied box goes back to the original wording.</p>
<div class="sections">
<?php foreach ($order as $section): if (!isset($defs[$section])) continue; $hidden = in_array($section, $body['hidden'], true); ?>
  <details class="sec">
    <summary>
      <span><?= e($defs[$section][0]) ?></span>
      <span class="move"><button type="button" class="quiet" data-move="-1" aria-label="Move up">↑</button><button type="button" class="quiet" data-move="1" aria-label="Move down">↓</button></span>
    </summary>
    <input type="hidden" name="body[order][]" value="<?= e($section) ?>">
    <label class="check"><input type="checkbox" data-show<?= $hidden ? '' : ' checked' ?>> Show this section</label>
    <input type="hidden" name="body[hidden][]" value="<?= e($section) ?>"<?= $hidden ? '' : ' disabled' ?>>
    <?php foreach ($defs[$section][1] as $key => $def) $textField($key, $def); ?>
    <?php if (!$defs[$section][1]): ?><p class="note">The text of this section cannot be edited here yet; you can move or hide it.</p><?php endif; ?>
  </details>
<?php endforeach; ?>
</div>
