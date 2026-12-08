<?php defined('ROOT_PATH') or exit;
$c = $body['content'];
$text = function (string $name, string $label, string $value) {
    echo '<label>' . e($label) . '<input type="text" name="body[' . $name . ']" value="' . e($value) . '"></label>';
};
$area = function (string $name, string $label, string $value, int $rows = 4) {
    echo '<label>' . e($label) . '<textarea name="body[' . $name . ']" rows="' . $rows . '">' . e($value) . '</textarea></label>';
};
$pairs = function (string $name, array $items, string $a, string $b, string $la, string $lb) {
    foreach (array_merge($items, [[], []]) as $i => $it) {   // two blank rows to add more
        echo '<div class="pair"><label>' . e($la . ' ' . ($i + 1)) . '<input type="text" name="body[' . $name . '][' . $i . '][' . $a . ']" value="' . e($it[$a] ?? '') . '"></label>';
        echo '<label>' . e($lb) . '<textarea name="body[' . $name . '][' . $i . '][' . $b . ']" rows="2">' . e($it[$b] ?? '') . '</textarea></label></div>';
    }
};
?>
<?php $area('intro', 'Introduction (under the H1)', $c['intro'], 3) ?>

<p class="note">Sections in page order. Move them, or untick to hide. Empty a row to remove it.</p>
<div class="sections">
<?php foreach ($body['order'] as $key): ?>
  <details class="sec">
    <summary>
      <span><?= e(SERVICE_SECTIONS[$key]) ?></span>
      <span class="move"><button type="button" class="quiet" data-move="-1" aria-label="Move up">↑</button><button type="button" class="quiet" data-move="1" aria-label="Move down">↓</button></span>
    </summary>
    <input type="hidden" name="body[order][]" value="<?= e($key) ?>">
    <label class="check"><input type="checkbox" data-show<?= in_array($key, $body['hidden'], true) ? '' : ' checked' ?>> Show this section</label>
    <input type="hidden" name="body[hidden][]" value="<?= e($key) ?>"<?= in_array($key, $body['hidden'], true) ? '' : ' disabled' ?>>
    <?php
    switch ($key) {
        case 'overview':
            $text('overview_h2', 'Heading', $c['overview']['h2']);
            $area('overview_paras', 'Paragraphs (blank line between them)', implode("\n\n", $c['overview']['paras']), 10);
            $text('list_title', 'List heading', $c['overview']['list_title']);
            $area('list', 'List items (one per line)', implode("\n", $c['overview']['list']));
            break;
        case 'why':
            $text('why_h2', 'Heading', $c['why']['h2']);
            $pairs('why', $c['why']['items'], 't', 'd', 'Card title', 'Card text');
            break;
        case 'process':
            $text('process_h2', 'Heading (empty = automatic)', $c['process']['h2']);
            $area('process_intro', 'Introduction', $c['process']['intro'], 3);
            $pairs('steps', $c['process']['steps'], 't', 'd', 'Step', 'Description');
            break;
        case 'faq':
            $pairs('faq', $c['faq']['items'], 'q', 'a', 'Question', 'Answer');
            break;
        case 'cta':
            $text('cta_h2', 'Heading (empty = no call to action)', $c['cta']['h2']);
            $area('cta_paras', 'Paragraphs (blank line between them)', implode("\n\n", $c['cta']['paras']));
            break;
        default:
            echo '<p class="note">This section is built automatically; you can move or hide it.</p>';
    }
    ?>
  </details>
<?php endforeach; ?>
</div>
