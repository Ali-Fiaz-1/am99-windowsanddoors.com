<?php defined('ROOT_PATH') or exit;
$html = ($body['html'] ?? '') ?: ($record['type'] === 'post' ? post_default($record['path']) : '');
$links = db()->query("SELECT path, h1 FROM pages WHERE status = 'published' ORDER BY path")->fetchAll();
?>
<?php if ($record['type'] === 'post'):
    global $SERVICES;
    $meta = post_meta($record['path'], $body);
    $allLabels = [];
    foreach ($SERVICES as $svc) foreach ($svc['items'] as [$label]) $allLabels[] = $label;
?>
<fieldset class="post-details">
  <legend>Post details</legend>
  <label>Summary (shown on cards and in search results)<textarea name="body[meta][excerpt]" rows="3" maxlength="300"><?= e($meta['excerpt']) ?></textarea></label>
  <label>Date<input type="date" name="body[meta][iso]" value="<?= e($meta['iso']) ?>"></label>
  <label>Categories (comma separated, up to 5)<input type="text" name="body[meta][cats]" value="<?= e(implode(', ', $meta['cats'])) ?>"></label>
  <label>Featured image
    <select name="body[meta][img]"><?php foreach (image_names() as $n): ?><option value="<?= e($n) ?>"<?= $n === $meta['img'] ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?></select>
  </label>
  <div><strong>Services mentioned</strong>
    <?php foreach ($allLabels as $label): ?><label class="check"><input type="checkbox" name="body[meta][related][]" value="<?= e($label) ?>"<?= in_array($label, $meta['related'], true) ? ' checked' : '' ?>> <?= e($label) ?></label><?php endforeach; ?>
  </div>
</fieldset>
<?php endif; ?>
<p class="note">Page text. On blog posts, Heading 2 builds the “In this article” list.</p>
<div class="rt-bar" hidden>
  <select data-block aria-label="Text style"><option value="">Style…</option><option value="p">Paragraph</option><option value="h2">Heading 2</option><option value="h3">Heading 3</option><option value="h4">Heading 4</option><option value="h5">Heading 5</option><option value="h6">Heading 6</option><option value="blockquote">Quote</option></select>
  <button type="button" class="quiet" data-cmd="bold"><b>B</b></button>
  <button type="button" class="quiet" data-cmd="italic"><i>I</i></button>
  <button type="button" class="quiet" data-cmd="insertUnorderedList">Bullets</button>
  <button type="button" class="quiet" data-cmd="insertOrderedList">Numbers</button>
  <button type="button" class="quiet" data-table>Table</button>
  <select data-link aria-label="Link to a page"><option value="">Link to a page…</option><?php foreach ($links as $l): ?><option value="<?= e(url($l['path'])) ?>"><?= e($l['h1']) ?></option><?php endforeach; ?></select>
  <button type="button" class="quiet" data-url>Web link</button>
  <button type="button" class="quiet" data-cmd="unlink">Remove link</button>
  <select data-image aria-label="Insert image"><option value="">Insert image…</option>
    <?php foreach (glob(ROOT_PATH . '/assets/img/*.webp') as $file): $name = basename($file, '.webp'); if (preg_match('/-(sm|m|thumb)$/', $name)) continue; ?>
      <option value="<?= e(asset('img/' . $name . '.webp')) ?>"><?= e($name) ?></option>
    <?php endforeach; ?>
  </select>
</div>
<div class="rt" data-rt contenteditable="true" role="textbox" aria-multiline="true" aria-label="Article text" hidden></div>
<label class="rt-source">Article HTML<textarea name="body[html]" rows="16" data-rt-source><?= e($html) ?></textarea></label>
