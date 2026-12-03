<?php defined("ROOT_PATH") or exit; /** @var array $TICKER */ ?>
<section class="relative overflow-hidden border-y border-white/10 bg-ink py-7 text-white md:py-10" aria-label="Our specialities">
  <div class="marquee" data-marquee>
    <?php for ($r = 0; $r < 2; $r++): ?>
      <div class="flex shrink-0 items-center" <?= $r ? 'aria-hidden="true"' : '' ?>>
        <?php foreach ($TICKER as $t): ?>
          <span class="px-6 text-[clamp(1.5rem,3.4vw,2.75rem)] font-light tracking-tight md:px-10"><?= e($t) ?></span>
          <span class="text-gold text-xl md:text-2xl" aria-hidden="true">✦</span>
        <?php endforeach; ?>
      </div>
    <?php endfor; ?>
  </div>
</section>
