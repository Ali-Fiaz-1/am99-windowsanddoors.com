<?php defined("ROOT_PATH") or exit; /** @var array $SITE @var array $SERVICES */ ?>
<?php if (empty($GLOBALS['faq_rendered']) && ($__more = faq_for_page())) { $faq = ['title' => 'Questions about this page', 'items' => $__more, 'label' => 'FAQs']; require ROOT_PATH . '/partials/faq.php'; } ?>
</main>

<footer class="relative overflow-hidden bg-ink-900 text-white" id="siteFooter">
  <!-- CTA band -->
  <div class="container relative pt-20 md:pt-28">
    <div class="grid gap-10 border-b border-white/10 pb-16 md:grid-cols-12 md:pb-20">
      <div class="md:col-span-7">
        <span class="label text-white/60" data-reveal>Start your project</span>
        <h2 class="mt-6 text-h2 font-light text-balance" data-split>Every great installation begins with understanding your space.</h2>
      </div>
      <div class="flex flex-col justify-end gap-6 md:col-span-4 md:col-start-9" data-reveal>
        <p class="text-white/60">Share your requirements and our team will arrange measurements and help you choose the right materials before quoting.</p>
        <div class="flex flex-wrap gap-3">
          <a href="<?= e(url('contact-us/')) ?>" class="btn btn-gold"><span>Get a Free Quote</span><span class="arrow">→</span></a>
          <a href="<?= e($SITE['phone_href']) ?>" class="btn btn-ghost-light"><span><?= e($SITE['phone']) ?></span></a>
        </div>
      </div>
    </div>

    <!-- Columns -->
    <div class="grid gap-12 py-16 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">
      <div class="lg:col-span-4">
        <a href="<?= e(url()) ?>" aria-label="<?= e($SITE['name']) ?> — Home" class="inline-block">
          <img src="<?= e(asset('img/logo-am99.png')) ?>" alt="<?= e($SITE['name']) ?>" width="707" height="346" loading="lazy" decoding="async" class="h-20 w-auto">
        </a>
        <p class="mt-6 max-w-xs text-white/60"><?= e($SITE['tagline']) ?></p>
        <div class="mt-7 flex gap-3">
          <a href="<?= e($SITE['facebook']) ?>" target="_blank" rel="noopener" aria-label="AM99 on Facebook" class="grid h-11 w-11 place-items-center rounded-full border border-white/15 transition-colors hover:border-gold hover:bg-gold hover:text-ink"><?= icon('facebook', 'h-4 w-4') ?></a>
          <a href="<?= e($SITE['instagram']) ?>" target="_blank" rel="noopener" aria-label="AM99 on Instagram" class="grid h-11 w-11 place-items-center rounded-full border border-white/15 transition-colors hover:border-gold hover:bg-gold hover:text-ink"><?= icon('instagram', 'h-4 w-4') ?></a>
          <a href="<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp" class="grid h-11 w-11 place-items-center rounded-full border border-white/15 transition-colors hover:border-gold hover:bg-gold hover:text-ink"><?= icon('whatsapp', 'h-4 w-4') ?></a>
        </div>
      </div>

      <div class="lg:col-span-2">
        <h3 class="label mb-6 text-white/50">Quick Links</h3>
        <ul>
          <?php foreach ($FOOTER_LINKS as [$l, $h]): ?>
            <li><a class="foot-link" href="<?= e(url($h)) ?>"><?= e($l) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="lg:col-span-3">
        <h3 class="label mb-6 text-white/50">Our Services</h3>
        <ul>
          <li><a class="foot-link" href="<?= e(url('services/')) ?>">All Services</a></li>
          <?php foreach ($SERVICES as $svc): ?>
            <li><a class="foot-link" href="<?= e(url($svc['url'])) ?>"><?= e($svc['menu']) ?></a></li>
          <?php endforeach; ?>
          <li><a class="foot-link" href="<?= e(url('services/windows-and-doors/upvc-doors-and-windows/')) ?>">uPVC Doors &amp; Windows</a></li>
          <li><a class="foot-link" href="<?= e(url('services/windows-and-doors/aluminium-doors-and-windows/')) ?>">Aluminium Doors &amp; Windows</a></li>
        </ul>
      </div>

      <div class="lg:col-span-3">
        <h3 class="label mb-6 text-white/50">Contact Us</h3>
        <ul class="space-y-4 text-white/70">
          <li class="flex gap-3"><?= icon('pin', 'mt-0.5 h-5 w-5 shrink-0 text-gold') ?><a class="foot-link" href="<?= e($SITE['map_link']) ?>" target="_blank" rel="noopener"><?= e($SITE['address']) ?></a></li>
          <li class="flex gap-3"><?= icon('phone', 'mt-0.5 h-5 w-5 shrink-0 text-gold') ?><a class="foot-link" href="<?= e($SITE['phone_href']) ?>"><?= e($SITE['phone']) ?></a></li>
          <li class="flex gap-3"><?= icon('clock', 'mt-0.5 h-5 w-5 shrink-0 text-gold') ?><span class="text-[0.9375rem]"><?= e($SITE['hours']) ?></span></li>
        </ul>
        <a href="<?= e(url('contact-us/')) ?>" class="btn btn-ghost-light mt-7"><span>Get a Free Quote</span><span class="arrow">→</span></a>
      </div>
    </div>
  </div>

  <!-- Bottom bar -->
  <div class="relative border-t border-white/10 bg-ink-900">
    <div class="container flex flex-col items-center gap-2 pb-[calc(6rem+env(safe-area-inset-bottom))] pt-6 text-center text-[0.8125rem] text-white/55 md:pb-6">
      <p class="flex flex-col gap-1 md:block">
        <span>&copy; <?= date('Y') ?> <?= e($SITE['name']) ?>. All rights reserved.</span>
        <span class="mx-1.5 hidden text-white/25 md:inline">|</span>
        <span>Design &amp; Developed by <a href="<?= e($SITE['developer']['url']) ?>" target="_blank" rel="noopener" class="text-gold hover:underline"><?= e($SITE['developer']['name']) ?></a></span>
      </p>
    </div>
  </div>
</footer>

<!-- Floating actions -->
<a href="<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="Chat with AM99 on WhatsApp"
   id="waFab" class="safe-bottom fixed right-5 z-40 grid h-14 w-14 translate-y-4 place-items-center rounded-full bg-[#25D366] text-white opacity-0 shadow-lg shadow-black/20 transition-all duration-500 hover:scale-105 [&.is-on]:translate-y-0 [&.is-on]:opacity-100">
  <?= icon('whatsapp', 'h-7 w-7') ?>
</a>
<button type="button" id="toTop" aria-label="Back to top"
   class="safe-bottom fixed right-[84px] z-40 mb-1 grid h-12 w-12 translate-y-4 place-items-center rounded-full bg-gold text-ink opacity-0 shadow-lg transition-all duration-500 [&.is-on]:translate-y-0 [&.is-on]:opacity-100">
  <?= icon('up', 'h-5 w-5') ?>
</button>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
<script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js" defer></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
