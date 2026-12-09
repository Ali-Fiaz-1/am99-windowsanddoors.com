<?php defined('ROOT_PATH') or exit; $head_title = 'Enquiries · Dashboard'; require __DIR__ . '/head.php'; require __DIR__ . '/top.php';
$self = url('admin/enquiries'); ?>
    <?php if ($done): ?><p class="ok" role="status">Saved.</p><?php endif; ?>
    <?php if ($unsaved): ?><p class="error" role="alert"><?= (int) $unsaved ?> enquiries could not be saved in the database and were kept in storage/enquiries.log. Ask your developer to check the database.</p><?php endif; ?>
    <form method="get" action="<?= e($self) ?>" class="bar">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, phone, message" aria-label="Search enquiries">
      <select name="show" aria-label="Status">
        <option value="">All (<?= array_sum($counts) ?>)</option>
        <?php foreach (ENQUIRY_STATUS as $k => $l): ?><option value="<?= e($k) ?>"<?= $k === $show ? ' selected' : '' ?>><?= e($l) ?> (<?= (int) $counts[$k] ?>)</option><?php endforeach; ?>
      </select>
      <button type="submit">Show</button>
      <a href="<?= e($self) ?>?export=1">Download all as CSV</a>
    </form>
    <?php if (!$rows): ?><p class="empty">No enquiries yet.</p><?php else: ?>
      <ul class="medialist">
        <?php foreach ($rows as $r): ?>
          <li class="enq">
            <div class="mediabody">
              <strong><?= e($r['name']) ?> <small>· <?= e(date('j M Y, H:i', strtotime($r['created_at']))) ?></small></strong>
              <small><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $r['phone'])) ?>"><?= e($r['phone']) ?></a><?= $r['email'] ? ' · ' . e($r['email']) : '' ?><?= $r['service'] ? ' · ' . e($r['service']) : '' ?> · from <?= e($r['source']) ?></small>
              <p><?= nl2br(e((string) $r['message'])) ?: '(no message)' ?></p>
              <form method="post" action="<?= e($self) ?>" class="inline">
                <input type="hidden" name="csrf" value="<?= e(admin_csrf()) ?>"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                <select name="status" aria-label="Status"><?php foreach (ENQUIRY_STATUS as $k => $l): ?><option value="<?= e($k) ?>"<?= $k === $r['status'] ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
                <button type="submit">Save status</button>
              </form>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php if (count($rows) === 300): ?><p class="note">Showing the newest 300. Download the CSV for everything.</p><?php endif; ?>
    <?php endif; ?>
  </main>
</body>
</html>
