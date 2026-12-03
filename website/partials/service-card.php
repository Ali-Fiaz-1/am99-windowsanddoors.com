<?php defined("ROOT_PATH") or exit;
/**
 * Service card with image.
 * @var array $card  slug, title, desc?, cat_label?, num?, size? ('lg'|'md')
 */
$s = service_index()[$card['slug']];
$lg = ($card['size'] ?? 'md') === 'lg';
?>
<a href="<?= e(url($s['url'])) ?>" class="svc-tile group" data-reveal>
  <div class="card-3d relative overflow-hidden rounded-[1.25rem] <?= $lg ? 'aspect-[4/5]' : 'aspect-[4/3]' ?>">
    <?= media('svc-' . $card['slug'] . '-feature', ['class' => 'svc-tile-img h-full w-full object-cover', 'sizes' => '(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw']) ?>
    <span class="glass-sheen opacity-70"></span>
    <div class="absolute inset-x-3 top-3 flex items-center justify-between">
      <span class="liquid-chip"><?= e($card['cat_label'] ?? $GLOBALS['SERVICES'][$s['cat']]['title']) ?></span>
      <?php if (!empty($card['num'])): ?><span class="liquid-chip"><?= e($card['num']) ?></span><?php endif; ?>
    </div>
    <span class="liquid absolute bottom-3 right-3 grid h-11 w-11 place-items-center rounded-full text-white transition-transform duration-500 group-hover:rotate-45"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
  </div>
  <h3 class="mt-5 text-[1.5rem] font-light leading-tight tracking-tight transition-colors group-hover:text-gold-700"><?= e($card['title'] ?? $s['label']) ?></h3>
  <?php if (!empty($card['desc'])): ?><p class="mt-2.5 line-clamp-3 text-[0.9375rem] leading-relaxed text-ink/65"><?= e($card['desc']) ?></p><?php endif; ?>
  <span class="mt-4 inline-flex items-center gap-2 font-mono text-label uppercase text-ink/80"><span class="link-u">Explore service</span><?= icon('arrow', 'h-3.5 w-3.5 transition-transform group-hover:translate-x-1') ?></span>
</a>
