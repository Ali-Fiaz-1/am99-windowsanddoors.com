<?php defined("ROOT_PATH") or exit;
/**
 * Section header: rule + label + index, then heading and optional intro side by side.
 * @var array $sh  label, index?, title, intro?, dark? (bool), align? ('split'|'stack')
 */
$dark = !empty($sh['dark']);
?>
<div class="section-rule <?= $dark ? 'border-white/15 text-white/60' : 'border-ink/15 text-ink/60' ?>">
  <span class="label" data-reveal><?= e($sh['label']) ?></span>
  <?php if (!empty($sh['index'])): ?><span class="ml-auto font-mono text-label uppercase" data-reveal><?= e($sh['index']) ?></span><?php endif; ?>
</div>
<div class="mt-12 grid gap-7 md:mt-16 lg:grid-cols-12 lg:gap-8">
  <h2 class="text-h2 font-light text-balance <?= ($sh['align'] ?? 'split') === 'stack' ? 'lg:col-span-9' : 'lg:col-span-7' ?>" data-split><?= e($sh['title']) ?></h2>
  <?php if (!empty($sh['intro'])): ?>
    <p class="self-end <?= $dark ? 'text-white/65' : 'text-ink/70' ?> <?= ($sh['align'] ?? 'split') === 'stack' ? 'max-w-2xl lg:col-span-8' : 'lg:col-span-4 lg:col-start-9' ?>" data-reveal><?= e($sh['intro']) ?></p>
  <?php endif; ?>
</div>
