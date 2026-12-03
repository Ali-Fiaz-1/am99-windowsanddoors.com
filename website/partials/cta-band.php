<?php defined("ROOT_PATH") or exit;
/**
 * Image CTA band in a glass card.
 * @var array $cta  title, paras [], image, button?, url?
 */
?>
<section class="relative px-2 py-4 md:px-4">
  <div class="relative isolate overflow-hidden rounded-[1.75rem] text-white md:rounded-[2.5rem]">
    <div class="absolute inset-0 -z-10"><?= media($cta['image'], ['class' => 'h-[120%] w-full object-cover img-grade', 'sizes' => '100vw', 'attrs' => 'data-parallax="-12"']) ?></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink-900/90 via-ink-900/60 to-ink-900/20"></div>
    <div class="container py-20 md:py-28">
      <div class="liquid max-w-2xl rounded-[1.75rem] p-7 md:p-10" data-reveal>
        <span class="label text-gold">Start your project</span>
        <h2 class="mt-5 text-[clamp(1.9rem,3.6vw,3.25rem)] font-light leading-[1.05] tracking-tight text-balance"><?= e($cta['title']) ?></h2>
        <?php foreach ($cta['paras'] as $p): ?><p class="mt-4 text-white/75"><?= e($p) ?></p><?php endforeach; ?>
        <div class="mt-8 flex flex-wrap gap-3">
          <a href="#contact" class="btn btn-gold"><span><?= e($cta['button'] ?? 'Request a Quote') ?></span><span class="arrow">→</span></a>
          <a href="<?= e($GLOBALS['SITE']['whatsapp']) ?>" target="_blank" rel="noopener" class="btn btn-ghost-light"><span><?= icon('whatsapp', 'h-4 w-4') ?></span><span>WhatsApp</span></a>
        </div>
      </div>
    </div>
  </div>
</section>
