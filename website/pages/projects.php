<?php defined("ROOT_PATH") or exit;
/** Projects — client photographs only, with category filter and a glass lightbox. */
$page_title = 'Our Projects | Window, Door & Glass Installations in Lahore | AM99';
$page_desc  = 'A look at the windows, doors and glass work AM99 designs, fabricates and installs for homes and businesses in Lahore.';
$body_class = 'page-projects';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => 'Our Projects', 'intro' => 'A look at the windows, doors and glass work we design, fabricate and install.', 'image' => 'page-projects-banner', 'mark' => 'Projects', 'eyebrow' => 'Selected work',
    'crumbs' => [['Home', ''], ['Projects', null]], 'compact' => true];
require ROOT_PATH . '/partials/page-hero.php';

$used = array_unique(array_merge(...array_map(fn($p) => $p[2], $PROJECT_LIST)));
$filters = array_merge(['all' => 'All'], array_intersect_key(array_map(fn($s) => $s['menu'], $SERVICES), array_flip($used)));
?>

<section class="relative bg-paper py-24 md:py-32">
  <div class="container">
    <?php $sh = ['label' => 'Our Projects', 'index' => count($PROJECT_LIST) . ' projects', 'title' => 'Recent Window & Door Installations', 'intro' => 'All projects undertaken by AM99 Group will contribute to and enhance the portfolio, experience, and credibility of AM99 Windows and Doors.']; require ROOT_PATH . '/partials/section-head.php'; ?>

    <!-- Filter -->
    <div class="liquid-light mt-12 inline-flex max-w-full gap-1 overflow-x-auto rounded-full p-1.5 no-scrollbar" role="tablist" aria-label="Filter projects" data-reveal>
      <?php foreach ($filters as $k => $label): ?>
        <button type="button" role="tab" class="proj-filter shrink-0 rounded-full px-5 py-2.5 text-sm font-medium transition-colors <?= $k === 'all' ? 'is-active' : '' ?>" data-filter="<?= e($k) ?>" aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>

    <!-- Project grid -->
    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-12" data-proj-grid>
      <?php foreach ($PROJECT_LIST as $i => [$name, $type, $cats, $imgs, $alt]):
          $video = ($PROJECT_LIST[$i][5] ?? '') === 'video';
          $span = [0 => 'lg:col-span-7', 1 => 'lg:col-span-5', 2 => 'lg:col-span-5', 3 => 'lg:col-span-7', 4 => 'lg:col-span-12'][$i] ?? 'lg:col-span-6';
          $group = 'p' . $i; ?>
        <article class="proj-card group <?= $span ?>" data-cats="<?= e(implode(' ', $cats)) ?>" data-reveal>
          <a href="<?= e(asset('img/' . $imgs[0] . '.webp')) ?>" class="relative block overflow-hidden rounded-[1.5rem]" data-lightbox="<?= e($group) ?>" data-caption="<?= e($name) ?>" aria-label="View photos of <?= e($name) ?>">
            <?= media($imgs[0], ['alt' => $alt, 'class' => 'aspect-[16/11] w-full object-cover transition-transform duration-[1.2s] ease-expo group-hover:scale-105 ' . ($i === 4 ? 'lg:aspect-[21/8]' : ''), 'sizes' => '(min-width:1024px) 60vw, 100vw']) ?>
            <span class="glass-sheen opacity-60"></span>
            <span class="absolute inset-x-3 top-3 flex justify-between">
              <span class="liquid-chip"><?= e($type) ?></span>
              <span class="liquid-chip"><?= count($imgs) ?> photos<?= $video ? ' · video' : '' ?></span>
            </span>
            <span class="liquid absolute inset-x-3 bottom-3 flex items-center justify-between gap-4 rounded-[1.25rem] p-4 pl-5 text-white">
              <span>
                <span class="block text-[1.375rem] font-light leading-tight"><?= e($name) ?></span>
                <span class="mt-1 block font-mono text-[0.625rem] uppercase tracking-[0.14em] text-white/60">Lahore · <?= e(implode(' · ', array_map(fn($c) => $SERVICES[$c]['menu'], $cats))) ?></span>
              </span>
              <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white/15 transition-transform duration-500 group-hover:rotate-45"><?= icon('arrow-ur', 'h-4 w-4') ?></span>
            </span>
          </a>
          <?php foreach (array_slice($imgs, 1) as $extra): ?>
            <a href="<?= e(asset('img/' . $extra . '.webp')) ?>" class="hidden" data-lightbox="<?= e($group) ?>" data-caption="<?= e($name) ?>" aria-hidden="true" tabindex="-1"></a>
          <?php endforeach; ?>
          <?php if ($video): ?>
            <button type="button" class="btn btn-ghost-dark mt-4" data-video-open="<?= e(asset('video/glass-entrance.mp4')) ?>" data-video-poster="<?= e(asset('img/video-poster.webp')) ?>">
              <span><?= icon('play', 'h-4 w-4 fill-current') ?></span><span>Watch the door in operation</span>
            </button>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Installation gallery -->
<section class="relative mx-2 my-2 overflow-hidden rounded-[1.75rem] bg-ink py-20 text-white md:mx-4 md:my-4 md:rounded-[2.5rem] md:py-28">
  <div class="absolute inset-0 bg-[radial-gradient(70%_60%_at_0%_0%,rgba(91,107,120,.45),transparent_60%)]"></div>
  <div class="container relative">
    <?php $sh = ['label' => 'On Site', 'index' => count($PROJECT_GALLERY) . ' photos', 'title' => 'From the Installation Gallery', 'intro' => 'Windows, entrances and details photographed by our team on site across Lahore.', 'dark' => true]; require ROOT_PATH . '/partials/section-head.php'; ?>
    <div class="mt-14 columns-2 gap-3 md:columns-3 md:gap-4 lg:columns-4">
      <?php foreach ($PROJECT_GALLERY as $g): ?>
        <a href="<?= e(asset('img/' . $g . '.webp')) ?>" class="group relative mb-3 block break-inside-avoid overflow-hidden rounded-[1.25rem] md:mb-4" data-lightbox="gallery" data-caption="<?= e(media_alt($g)) ?>" data-reveal>
          <?= media($g, ['class' => 'w-full transition-transform duration-[1.2s] ease-expo group-hover:scale-105', 'sizes' => '(min-width:1024px) 25vw, 50vw']) ?>
          <span class="glass-sheen opacity-50"></span>
          <span class="liquid absolute bottom-2 right-2 grid h-9 w-9 place-items-center rounded-full opacity-0 transition-opacity group-hover:opacity-100"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$explore = [];
require ROOT_PATH . '/partials/explore.php';

$quote = ['title' => 'Planning a Project?', 'intro' => 'Tell us what you need and our team will get back to you with a free quote.', 'index' => 'Contact', 'source' => 'projects'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
