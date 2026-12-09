<?php defined('ROOT_PATH') or exit; ?>
<label>Introduction (under the H1)<textarea name="body[intro]" rows="3"><?= e($body['intro'] ?? '') ?></textarea></label>
<label>Banner photo
  <select name="body[image]">
    <?php foreach (glob(ROOT_PATH . '/assets/img/page-*-banner.webp') as $file): $n = basename($file, '.webp'); ?>
      <option value="<?= e($n) ?>"<?= $n === ($body['image'] ?? '') ? ' selected' : '' ?>><?= e($n) ?></option>
    <?php endforeach; ?>
  </select>
</label>
<?php require __DIR__ . '/rich-editor.php'; ?>
<?php if (!empty($body['area'])):
    $areas = array_filter(area_pages(), fn($p) => $p['id'] !== (int) $record['id']);
    [$same, $sameName] = area_most_similar(($body['intro'] ?? '') . ' ' . ($body['html'] ?? ''), (int) $record['id']);
    $projects = array_column(builtin('PROJECT_LIST'), 0);
?>
<fieldset class="post-details">
  <legend>This area</legend>
  <?php if ($same >= 0.4): ?><p class="error" role="alert">About <?= (int) round($same * 100) ?>% of this text matches the page for <?= e($sameName) ?>. Pages that copy each other with only the place name changed can hurt your rankings. Write something real about this area.</p><?php endif; ?>
  <p class="note">New area pages stay hidden from Google (noindex) until you turn that off on the SEO tab.</p>
  <div><strong>Services offered here</strong>
    <?php foreach (area_services() as $slug => $s): ?><label class="check"><input type="checkbox" name="body[services][]" value="<?= e($slug) ?>"<?= in_array($slug, $body['services'] ?? [], true) ? ' checked' : '' ?>> <?= e($s[0]) ?></label><?php endforeach; ?>
  </div>
  <div><strong>Projects done in this area</strong>
    <?php foreach ($projects as $t): ?><label class="check"><input type="checkbox" name="body[projects][]" value="<?= e($t) ?>"<?= in_array($t, $body['projects'] ?? [], true) ? ' checked' : '' ?>> <?= e($t) ?></label><?php endforeach; ?>
  </div>
  <div><strong>Questions people in this area ask</strong>
    <?php foreach (array_merge($body['faqs'] ?? [], [['', ''], ['', '']]) as $i => $f): ?>
      <label>Question<input type="text" name="body[faqs][<?= $i ?>][q]" value="<?= e($f[0]) ?>" maxlength="200"></label>
      <label>Answer<textarea name="body[faqs][<?= $i ?>][a]" rows="2" maxlength="1500"><?= e($f[1]) ?></textarea></label>
    <?php endforeach; ?>
  </div>
  <div><strong>Nearby areas</strong>
    <?php if (!$areas): ?><small>No other area pages yet.</small><?php endif; ?>
    <?php foreach ($areas as $p): ?><label class="check"><input type="checkbox" name="body[nearby][]" value="<?= e($p['path']) ?>"<?= in_array($p['path'], $body['nearby'] ?? [], true) ? ' checked' : '' ?>> <?= e($p['name']) ?></label><?php endforeach; ?>
  </div>
</fieldset>
<?php endif; ?>
