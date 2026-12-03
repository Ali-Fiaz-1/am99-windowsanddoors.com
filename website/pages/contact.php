<?php defined("ROOT_PATH") or exit;
/** Contact Us. */
$page_title = 'Contact AM99 Windows & Doors | Lahore';
$page_desc  = 'Call, message or visit the AM99 office on Ring Road, Lahore. Monday to Saturday, 9:00 AM to 6:00 PM.';
$body_class = 'page-contact';
require ROOT_PATH . '/includes/header.php';

$hero = ['title' => 'Contact Us', 'intro' => 'Call, message or visit our Lahore office and our team will get back to you.', 'image' => 'page-contact-banner', 'mark' => 'Contact', 'eyebrow' => 'Get in touch',
    'crumbs' => [['Home', ''], ['Contact Us', null]], 'compact' => true, 'cta' => 'Send a Request', 'cta_url' => 'contact-us/#contact'];
require ROOT_PATH . '/partials/page-hero.php';

$cards = [
    ['pin', 'Visit Our Office', $SITE['address'], $SITE['map_link'], 'Get directions', true],
    ['phone', 'Call Us', $SITE['phone'], $SITE['phone_href'], 'Call now', false],
    ['whatsapp', 'WhatsApp', 'Message us on WhatsApp', $SITE['whatsapp'], 'Start chat', true],
    ['clock', 'Opening Hours', $SITE['hours'], null, '', false],
];
?>

<section class="relative bg-paper py-24 md:py-32">
  <div class="container">
    <?php $sh = ['label' => 'Get in Touch', 'title' => 'We Would Love to Hear From You', 'intro' => 'Whether it is a single window or a full building, tell us about your project — by phone, WhatsApp, or a visit to our office.']; require ROOT_PATH . '/partials/section-head.php'; ?>

    <div class="mt-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($cards as [$ic, $t, $v, $href, $act, $ext]): ?>
        <<?= $href ? 'a href="' . e($href) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '') : 'div' ?> class="liquid-light group flex flex-col rounded-[1.5rem] p-6 <?= $href ? 'transition-transform duration-500 hover:-translate-y-1' : '' ?>" data-reveal>
          <span class="grid h-14 w-14 place-items-center rounded-full bg-ink text-gold"><?= icon($ic, 'h-6 w-6') ?></span>
          <span class="mt-8 font-mono text-[0.625rem] uppercase tracking-[0.16em] text-ink/50"><?= e($t) ?></span>
          <span class="mt-2 text-lg leading-snug"><?= e($v) ?></span>
          <?php if ($act): ?><span class="mt-auto inline-flex items-center gap-2 pt-6 font-mono text-label uppercase text-gold-700"><?= e($act) ?> <?= icon('arrow', 'h-3.5 w-3.5 transition-transform group-hover:translate-x-1') ?></span><?php endif; ?>
        </<?= $href ? 'a' : 'div' ?>>
      <?php endforeach; ?>
    </div>

    <!-- Map -->
    <div class="relative mt-6 overflow-hidden rounded-[1.75rem]" data-reveal>
      <div class="aspect-[4/5] w-full bg-paper-3 sm:aspect-[16/8]" data-map="<?= e($SITE['map_embed']) ?>" data-map-title="Map showing AM99 Office, AR Complex, Ring Road, Lahore" data-map-light>
        <div class="flex h-full items-center justify-center font-mono text-label uppercase text-ink/40">Loading map…</div>
      </div>
      <div class="liquid absolute inset-x-3 bottom-3 flex flex-wrap items-center justify-between gap-4 rounded-[1.25rem] p-4 pl-5 text-white sm:left-auto sm:right-4 sm:top-4 sm:bottom-auto sm:w-[360px] sm:flex-col sm:items-start" style="background-color: rgba(16,19,22,.6)">
        <span>
          <span class="flex items-center gap-2 font-mono text-[0.625rem] uppercase tracking-[0.14em] text-gold"><?= icon('google', 'h-4 w-4') ?> AM99 Office</span>
          <span class="mt-2 block text-sm text-white/80"><?= e($SITE['address']) ?></span>
        </span>
        <a href="<?= e($SITE['map_link']) ?>" target="_blank" rel="noopener" class="btn btn-gold"><span>Get Directions</span><span class="arrow">→</span></a>
      </div>
    </div>

    <!-- Follow -->
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-[1.5rem] bg-ink p-5 pl-7 text-white" data-reveal>
      <span class="label text-white/60">Follow Us</span>
      <span class="flex gap-2">
        <a href="<?= e($SITE['facebook']) ?>" target="_blank" rel="noopener" class="liquid grid h-12 w-12 place-items-center rounded-full hover:text-gold" aria-label="AM99 on Facebook"><?= icon('facebook', 'h-5 w-5') ?></a>
        <a href="<?= e($SITE['instagram']) ?>" target="_blank" rel="noopener" class="liquid grid h-12 w-12 place-items-center rounded-full hover:text-gold" aria-label="AM99 on Instagram"><?= icon('instagram', 'h-5 w-5') ?></a>
        <a href="<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" class="liquid grid h-12 w-12 place-items-center rounded-full hover:text-gold" aria-label="Chat on WhatsApp"><?= icon('whatsapp', 'h-5 w-5') ?></a>
      </span>
    </div>
  </div>
</section>

<?php
$quote = ['index' => 'Quote', 'source' => 'contact'];
require ROOT_PATH . '/sections/home/contact.php';
require ROOT_PATH . '/includes/footer.php';
