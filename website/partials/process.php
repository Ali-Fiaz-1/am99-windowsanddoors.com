<?php defined("ROOT_PATH") or exit;
/**
 * Four-step process with gold track.
 * @var array $proc  title, intro?, steps [[t, d]...], index?
 */
?>
<section class="relative bg-paper py-24 md:py-32">
  <div class="container">
    <?php $sh = ['label' => 'How It Works', 'index' => $proc['index'] ?? '', 'title' => $proc['title'], 'intro' => $proc['intro'] ?? '']; require __DIR__ . '/section-head.php'; ?>
    <div class="relative mt-16 md:mt-24" data-process>
      <div class="absolute left-[27px] top-0 h-full w-px bg-ink/15 md:left-0 md:top-[27px] md:h-px md:w-full">
        <i class="absolute inset-0 block origin-top scale-y-0 bg-gold md:origin-left md:scale-x-0 md:scale-y-100" data-process-line></i>
      </div>
      <ol class="relative grid gap-10 md:grid-cols-4 md:gap-6">
        <?php foreach ($proc['steps'] as $i => $st): ?>
          <li class="relative pl-20 md:pl-0" data-step>
            <span class="liquid-light absolute left-0 top-0 grid h-14 w-14 place-items-center rounded-full font-mono text-sm transition-colors duration-500 md:static" data-step-dot><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <h3 class="text-[1.375rem] font-light leading-snug md:mt-9"><?= e($st['t']) ?></h3>
            <p class="mt-3 max-w-xs text-[0.9375rem] leading-relaxed text-ink/65"><?= e($st['d']) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
