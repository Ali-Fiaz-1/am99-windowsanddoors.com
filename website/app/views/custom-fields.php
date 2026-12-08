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
