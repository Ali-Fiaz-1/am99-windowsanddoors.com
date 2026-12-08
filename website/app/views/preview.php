<?php defined('ROOT_PATH') or exit; $head_title = 'Preview · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php'; ?>
    <p><a href="<?= e(url('admin/pages/' . $record['id'])) ?>">← Back to the editor</a> · This is your draft. Visitors do not see it.</p>
    <div class="bar"><button type="button" class="quiet" data-size="wide">Desktop</button><button type="button" class="quiet" data-size="phone">Phone</button></div>
    <iframe class="preview wide" src="<?= e($src) ?>" title="Draft preview"></iframe>
  </main>
  <script src="<?= e(asset('js/admin.js')) ?>"></script>
</body>
</html>
