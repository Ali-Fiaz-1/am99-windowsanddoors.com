<?php defined("ROOT_PATH") or exit;
/** Blog index. */
$page_title = 'Blog | Window, Door & Glass Advice | AM99 Lahore';
$page_desc  = 'Advice on choosing, caring for and upgrading your windows, doors and glass in Lahore.';
$body_class = 'page-blog';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => 'News, Tips & Updates', 'intro' => 'Advice on choosing, caring for and upgrading your windows and doors.', 'image' => 'page-blog-banner', 'mark' => 'Journal', 'eyebrow' => 'Blog',
    'crumbs' => [['Home', ''], ['Blog', null]], 'compact' => true, 'facts' => false];
require ROOT_PATH . '/partials/page-hero.php';

$featured = $POSTS[0];
$cats = array_values(array_unique(array_merge(...array_map(fn($p) => $p['cats'], $POSTS))));
?>

<section class="relative bg-paper py-24 md:py-32">
  <div class="container">
    <!-- Featured -->
    <a href="<?= e(url($featured['url'])) ?>" class="group grid overflow-hidden rounded-[1.75rem] bg-ink text-white lg:grid-cols-12" data-reveal>
      <span class="relative block aspect-[16/10] overflow-hidden lg:col-span-7 lg:aspect-auto lg:min-h-[460px]">
        <?= media($featured['img'], ['alt' => $featured['title'], 'class' => 'absolute inset-0 h-full w-full object-cover transition-transform duration-[1.2s] ease-expo group-hover:scale-105', 'sizes' => '(min-width:1024px) 58vw, 100vw', 'eager' => true]) ?>
        <span class="glass-sheen"></span>
        <span class="liquid-chip absolute left-4 top-4">Featured</span>
      </span>
      <span class="relative flex flex-col justify-between gap-8 p-7 md:p-10 lg:col-span-5">
        <span class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-gold/15 blur-3xl"></span>
        <span class="relative">
          <span class="flex flex-wrap items-center gap-3 font-mono text-label uppercase text-white/55"><time datetime="<?= e($featured['iso']) ?>"><?= e($featured['date']) ?></time><span class="h-1 w-1 rounded-full bg-gold"></span><?= (int) $featured['read'] ?> min read</span>
          <span class="mt-5 block text-[clamp(1.9rem,3vw,2.75rem)] font-light leading-[1.08] tracking-tight"><?= e($featured['title']) ?></span>
          <span class="mt-4 block text-white/65"><?= e($featured['excerpt']) ?></span>
        </span>
        <span class="relative inline-flex items-center gap-2 font-mono text-label uppercase text-gold">Read the article <?= icon('arrow', 'h-3.5 w-3.5 transition-transform group-hover:translate-x-1') ?></span>
      </span>
    </a>

    <!-- Filter -->
    <div class="mt-16 flex flex-wrap items-center justify-between gap-6">
      <h2 class="text-[clamp(1.75rem,3vw,2.5rem)] font-light" data-reveal>All articles</h2>
      <div class="liquid-light inline-flex max-w-full gap-1 overflow-x-auto rounded-full p-1.5 no-scrollbar" role="tablist" data-reveal>
        <button type="button" class="proj-filter is-active shrink-0 rounded-full px-5 py-2.5 text-sm font-medium" data-post-filter="all">All</button>
        <?php foreach ($cats as $c): ?><button type="button" class="proj-filter shrink-0 rounded-full px-5 py-2.5 text-sm font-medium" data-post-filter="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach; ?>
      </div>
    </div>
    <div class="mt-10 grid gap-x-6 gap-y-14 md:grid-cols-2 lg:grid-cols-3" data-post-grid>
      <?php foreach ($POSTS as $post): ?>
        <div data-post-cats="<?= e(implode('|', $post['cats'])) ?>"><?php require ROOT_PATH . '/partials/post-card.php'; ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$quote = ['title' => 'Have a Question About Your Project?', 'intro' => 'Send us your questions or dimensions and our team will get back to you with advice and a free quote.', 'index' => 'Contact', 'source' => 'blog'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
