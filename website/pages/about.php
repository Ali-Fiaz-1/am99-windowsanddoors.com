<?php defined("ROOT_PATH") or exit;
/** About Us — "About us" section of the content doc. */
$A = $CONTENT['about'];
$page_title = 'About AM99 | 20 Years of Glass, Window & Door Solutions in Lahore';
$page_desc  = mb_strimwidth($A['intro'], 0, 158, '…');
$body_class = 'page-about';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => $A['title'], 'intro' => $A['intro'], 'image' => 'page-about-banner','eyebrow' => '20 years of experience',
    'crumbs' => [['Home', ''], ['About Us', null]]];
require ROOT_PATH . '/partials/page-hero.php';

$P = $A['paras']; // 0 idea, 1 experience, 2 today, 3 group+leader, 4 lahore, 5 success
?>

<!-- Story -->
<section class="relative bg-paper py-24 md:py-32">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60"><span class="label" data-reveal>Our Story</span><span class="ml-auto font-mono text-label uppercase" data-reveal>Since 20 years</span></div>
    <h2 class="mx-auto mt-14 max-w-5xl text-center text-h2 font-light text-balance md:mt-20" data-fill><?= fill_words($A['h2']) ?></h2>

    <div class="mt-20 grid gap-14 md:mt-24 lg:grid-cols-12 lg:gap-10">
      <div class="lg:col-span-5">
        <div class="lg:sticky lg:top-32">
          <div class="grid grid-cols-12 items-end gap-3 sm:gap-4">
            <div class="relative col-span-7 aspect-[3/4]" data-clip>
              <div class="arch absolute inset-0 overflow-hidden"><?= media('page-about-intro', ['class' => 'h-full w-full object-cover', 'sizes' => '(min-width:1024px) 24vw, 58vw']) ?><span class="glass-sheen"></span></div>
              <span class="arch arch-line"></span>
            </div>
            <div class="col-span-5 flex flex-col gap-3 sm:gap-4">
              <div class="relative grid aspect-square place-items-center rounded-full bg-ink text-white shadow-xl" data-reveal>
                <svg class="seal-ring absolute inset-0 h-full w-full text-gold" viewBox="0 0 200 200" aria-hidden="true"><defs><path id="sealPathA" d="M100,100 m-80,0 a80,80 0 1,1 160,0 a80,80 0 1,1 -160,0"/></defs><text font-size="12.5" fill="currentColor" font-family="Geist Mono, monospace" textLength="498" lengthAdjust="spacing"><textPath href="#sealPathA">AM99 GROUP ✦ WINDOWS ✦ DOORS ✦ GLASS ✦ LAHORE ✦</textPath></text></svg>
                <div class="text-center"><p class="text-[clamp(1.6rem,3vw,2.4rem)] font-light leading-none"><span data-count="20">20</span><span class="text-gold">+</span></p><p class="mt-1 font-mono text-[0.5625rem] uppercase tracking-[0.14em] text-white/60">Years</p></div>
              </div>
              <div class="relative aspect-[3/4]" data-clip>
                <div class="arch absolute inset-0 overflow-hidden"><?= media('about-arched-interior', ['alt' => 'Pair of white arched windows in a bright cream room', 'class' => 'h-full w-full object-cover object-[62%_50%]', 'sizes' => '20vw']) ?><span class="glass-sheen"></span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="lg:col-span-6 lg:col-start-7">
        <p class="text-[clamp(1.35rem,2.2vw,1.75rem)] font-light leading-snug" data-reveal><?= e($P[0]) ?></p>
        <?php foreach (array_slice($P, 1, 2) as $p): ?><p class="mt-6 text-ink/70" data-reveal><?= e($p) ?></p><?php endforeach; ?>
        <blockquote class="liquid-light mt-10 rounded-[1.5rem] p-6 md:p-8" data-reveal>
          <p class="text-ink/75"><?= e($P[3]) ?></p>
        </blockquote>
        <?php foreach (array_slice($P, 4) as $p): ?><p class="mt-6 text-ink/70" data-reveal><?= e($p) ?></p><?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Promise + group -->
<section class="relative mx-2 my-2 overflow-hidden rounded-[1.75rem] bg-ink py-20 text-white md:mx-4 md:my-4 md:rounded-[2.5rem] md:py-28">
  <div class="absolute inset-0 bg-[radial-gradient(70%_70%_at_100%_0%,rgba(214,177,91,.16),transparent_60%),radial-gradient(60%_60%_at_0%_100%,rgba(91,107,120,.45),transparent_60%)]"></div>
  <div class="container relative">
    <div class="grid items-center gap-12 lg:grid-cols-12">
      <div class="lg:col-span-6">
        <span class="label text-gold" data-reveal>Our Promise</span>
        <p class="mt-8 text-[clamp(1.9rem,3.6vw,3.25rem)] font-light leading-[1.08] tracking-tight text-balance" data-split><?= e($A['tagline']) ?></p>
      </div>
      <div class="lg:col-span-5 lg:col-start-8">
        <div class="liquid rounded-[1.75rem] p-3" data-reveal>
          <div class="relative aspect-[4/3] overflow-hidden rounded-[1.4rem]"><?= media('proj-medical-complex', ['class' => 'h-full w-full object-cover', 'sizes' => '(min-width:1024px) 40vw, 100vw']) ?><span class="glass-sheen"></span></div>
          <div class="p-4 pt-5">
            <span class="font-mono text-[0.625rem] uppercase tracking-[0.14em] text-gold">Part of</span>
            <p class="mt-2 text-xl font-light"><?= e($SITE['parent']) ?></p>
            <p class="mt-2 text-sm text-white/60">All projects undertaken by AM99 Group contribute to and enhance the portfolio, experience, and credibility of AM99 Windows and Doors.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require ROOT_PATH . '/sections/home/stats.php'; ?>

<?php
$why = ['title' => 'Thoughtful Design. Quality Workmanship. Professional Installation.', 'intro' => 'Choosing the right glass and window company matters. AM99 focuses on practical solutions, careful execution, and dependable project assistance to help bring your ideas to life.',
    'items' => array_map(fn($w) => ['t' => $w[1], 'd' => $w[2], 'icon' => $w[0]], $WHY), 'index' => 'The AM99 difference'];
require ROOT_PATH . '/partials/why.php';

$explore = ['title' => 'Complete Glass, Window & Door Solutions Under One Roof', 'label' => 'What We Do'];
require ROOT_PATH . '/partials/explore.php';

$quote = ['index' => 'Contact', 'source' => 'about'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
