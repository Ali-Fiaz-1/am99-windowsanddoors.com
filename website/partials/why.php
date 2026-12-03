<?php defined("ROOT_PATH") or exit;
/**
 * "Why choose" panel — dark inset glass panel.
 * @var array $why  label?, index?, title, intro?, items [[t, d, icon?]...]
 */
$items = $why['items'];
$cols = count($items) === 4 ? 'md:grid-cols-2 xl:grid-cols-4' : 'md:grid-cols-3';
$icons = ['design', 'fabric', 'install', 'support'];
?>
<section class="relative isolate mx-2 my-2 overflow-hidden rounded-[1.75rem] bg-ink py-20 text-white md:mx-4 md:my-4 md:rounded-[2.5rem] md:py-28">
  <div class="absolute inset-0 -z-10 bg-[radial-gradient(80%_70%_at_0%_0%,rgba(91,107,120,.45),transparent_60%),radial-gradient(60%_60%_at_100%_100%,rgba(214,177,91,.12),transparent_60%)]"></div>
  <div class="pointer-events-none absolute -right-24 top-10 -z-10 h-80 w-80 rounded-full bg-gold/10 blur-3xl" aria-hidden="true"></div>
  <div class="container">
    <?php $sh = ['label' => $why['label'] ?? 'Why Choose Us', 'index' => $why['index'] ?? '', 'title' => $why['title'], 'intro' => $why['intro'] ?? '', 'dark' => true]; require __DIR__ . '/section-head.php'; ?>
    <div class="mt-14 grid gap-4 md:mt-20 <?= $cols ?> md:gap-5">
      <?php foreach ($items as $i => $it): ?>
        <article class="why-card flex flex-col" data-reveal>
          <div class="flex items-start justify-between">
            <span class="grid h-14 w-14 place-items-center rounded-full border border-gold/40 bg-gold/10 text-gold"><?= icon($it['icon'] ?? $icons[$i % 4], 'h-6 w-6') ?></span>
            <span class="font-mono text-[2.5rem] font-light leading-none text-white/10"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          </div>
          <h3 class="mt-10 text-[1.5rem] font-light leading-tight"><?= e($it['t']) ?></h3>
          <p class="mt-3 text-[0.9375rem] leading-relaxed text-white/60"><?= e($it['d']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
