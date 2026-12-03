<?php defined("ROOT_PATH") or exit; /** @var array $FAQS @var array $SITE */ ?>
<section class="relative bg-paper py-24 md:py-36" id="faqs">
  <div class="container">
    <div class="section-rule border-ink/15 text-ink/60">
      <span class="label" data-reveal>FAQs</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal>07 — Good to know</span>
    </div>

    <div class="mt-14 grid gap-14 md:mt-20 lg:grid-cols-12 lg:gap-10">
      <div class="lg:col-span-4">
        <div class="lg:sticky lg:top-28">
          <h2 class="text-h2 font-light text-balance" data-split>Answers to Common Questions</h2>
          <p class="mt-6 text-ink/65" data-reveal>Planning new windows or doors? Here are the questions we hear most often. Still unsure? Our team is one call away.</p>
          <div class="mt-8 flex flex-wrap gap-3" data-reveal>
            <a href="<?= e($SITE['phone_href']) ?>" class="btn btn-ink"><span><?= icon('phone', 'h-4 w-4') ?></span><span><?= e($SITE['phone']) ?></span></a>
            <a href="<?= e(url('faqs/')) ?>" class="btn btn-ghost-dark"><span>View All FAQs</span></a>
          </div>
          <div class="card-3d mt-12 hidden overflow-hidden rounded-[1.25rem] lg:block" data-clip>
            <?= img('gallery-gold-grid', 'White window with a decorative gold grid set in a stone-tiled wall', ['class' => 'aspect-[4/3] w-full object-cover', 'sizes' => '33vw']) ?>
          </div>
        </div>
      </div>

      <div class="lg:col-span-7 lg:col-start-6" data-faq>
        <?php foreach ($FAQS as $i => [$q, $a]): ?>
          <div class="faq-item <?= $i === 0 ? 'is-open' : '' ?>" data-reveal>
            <h3>
              <button type="button" class="faq-btn" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $i ?>" id="faq-q-<?= $i ?>">
                <span class="flex gap-5"><span class="mt-1.5 font-mono text-label text-gold-600"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span><span><?= e($q) ?></span></span>
                <span class="faq-icon" aria-hidden="true"></span>
              </button>
            </h3>
            <div class="faq-panel" id="faq-<?= $i ?>" role="region" aria-labelledby="faq-q-<?= $i ?>" <?= $i === 0 ? 'style="height:auto"' : '' ?>>
              <p class="max-w-2xl pb-7 pl-11 text-ink/70"><?= e($a) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <script type="application/ld+json"><?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'FAQPage',
      'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $FAQS),
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</section>
