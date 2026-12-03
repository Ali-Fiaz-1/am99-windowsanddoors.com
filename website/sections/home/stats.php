<?php defined("ROOT_PATH") or exit; /** @var array $STATS */ ?>
<section class="relative isolate mx-2 my-2 overflow-hidden rounded-[1.75rem] bg-ink-900 py-20 text-white md:mx-4 md:my-4 md:rounded-[2.5rem] md:py-32" aria-label="AM99 in numbers">
  <div class="absolute inset-0 -z-10 overflow-hidden">
    <?= img('home-banner', '', ['class' => 'h-[130%] w-full object-cover opacity-35 img-grade', 'attrs' => 'data-parallax="-18"']) ?>
  </div>
  <div class="absolute inset-0 -z-10 bg-gradient-to-b from-ink-900 via-ink-900/40 to-ink-900"></div>
  <div class="container">
    <dl class="grid grid-cols-2 gap-y-14 lg:grid-cols-4">
      <?php foreach ($STATS as $i => [$num, $suf, $label]): ?>
        <div class="border-l border-white/15 pl-5 md:pl-8" data-reveal>
          <dd class="text-[clamp(3rem,7vw,6rem)] font-light leading-none tracking-tight">
            <span data-count="<?= (int) $num ?>"><?= number_format($num) ?></span><span class="text-gold"><?= e($suf) ?></span>
          </dd>
          <dt class="mt-4 font-mono text-label uppercase text-white/60"><?= e($label) ?></dt>
        </div>
      <?php endforeach; ?>
    </dl>
  </div>
</section>
