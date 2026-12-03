<?php defined("ROOT_PATH") or exit;
/** @var array $SITE @var array $SERVICES */
$sent = isset($_GET['sent']);
$quote = $quote ?? [];
$q_title = $quote['title'] ?? 'Request a Free Quote';
$q_intro = $quote['intro'] ?? 'Share a few details and our team will call you back to discuss your windows and doors.';
$q_service = $quote['service'] ?? '';
$q_index = $quote['index'] ?? '09 — Contact';
$q_source = $quote['source'] ?? 'home';
$formErr = isset($_GET['error']);
?>
<section class="relative isolate mx-2 my-2 overflow-hidden rounded-[1.75rem] bg-ink py-24 text-white md:mx-4 md:my-4 md:rounded-[2.5rem] md:py-36" id="contact">
  <div class="absolute inset-0 -z-10 bg-[radial-gradient(70%_60%_at_100%_0%,rgba(91,107,120,.5),transparent_60%),radial-gradient(50%_50%_at_0%_100%,rgba(214,177,91,.12),transparent_60%)]"></div>
  <div class="container">
    <div class="section-rule border-white/15 text-white/60">
      <span class="label" data-reveal>Get in Touch</span>
      <span class="ml-auto font-mono text-label uppercase" data-reveal><?= e($q_index) ?></span>
    </div>

    <div class="mt-14 grid gap-14 md:mt-20 lg:grid-cols-12 lg:gap-10">
      <!-- Info + map -->
      <div class="lg:col-span-5">
        <h2 class="text-h2 font-light" data-split><?= e($q_title) ?></h2>
        <p class="mt-6 max-w-md text-white/65" data-reveal><?= e($q_intro) ?></p>

        <ul class="mt-10 space-y-5" data-reveal>
          <li class="flex gap-4"><span class="liquid grid h-11 w-11 shrink-0 place-items-center rounded-full text-gold"><?= icon('pin', 'h-5 w-5') ?></span><span class="pt-2.5 text-white/80"><?= e($SITE['address']) ?></span></li>
          <li class="flex gap-4"><span class="liquid grid h-11 w-11 shrink-0 place-items-center rounded-full text-gold"><?= icon('phone', 'h-5 w-5') ?></span><a href="<?= e($SITE['phone_href']) ?>" class="link-u pt-2.5 text-white/80 hover:text-white"><?= e($SITE['phone']) ?></a></li>
          <li class="flex gap-4"><span class="liquid grid h-11 w-11 shrink-0 place-items-center rounded-full text-gold"><?= icon('clock', 'h-5 w-5') ?></span><span class="pt-2.5 text-white/80"><?= e($SITE['hours']) ?></span></li>
        </ul>
        <div class="mt-8 grid grid-cols-2 gap-3 sm:flex sm:flex-wrap" data-reveal>
          <a href="<?= e($SITE['whatsapp']) ?>" target="_blank" rel="noopener" class="btn border border-[#25D366]/40 text-white after:bg-[#25D366]"><span><?= icon('whatsapp', 'h-4 w-4') ?></span><span>WhatsApp</span></a>
          <a href="<?= e($SITE['phone_href']) ?>" class="btn btn-ghost-light"><span><?= icon('phone', 'h-4 w-4') ?></span><span>Call Now</span></a>
        </div>

        <!-- Google Business / map (iframe loads only when scrolled near) -->
        <div class="liquid relative mt-10 overflow-hidden rounded-[1.5rem]" data-reveal>
          <div class="aspect-[16/10] w-full" data-map="<?= e($SITE['map_embed']) ?>" data-map-title="Map showing AM99 Office, AR Complex, Ring Road, Lahore">
            <div class="flex h-full items-center justify-center font-mono text-label uppercase text-white/40">Loading map…</div>
          </div>
          <div class="flex items-center justify-between gap-4 border-t border-white/10 p-4">
            <span class="flex items-center gap-2 text-sm text-white/70"><?= icon('google', 'h-4 w-4') ?> Find us on Google</span>
            <a href="<?= e($SITE['map_link']) ?>" target="_blank" rel="noopener" class="link-u py-3 font-mono text-label uppercase text-gold">Get Directions →</a>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="lg:col-span-6 lg:col-start-7">
        <form action="<?= e(url('api/contact.php')) ?>" method="post" class="liquid rounded-[1.75rem] p-6 md:p-10" data-contact-form novalidate data-reveal>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="source" value="<?= e($q_source) ?>">
          <input type="hidden" name="return" value="<?= e(strtok($_SERVER['REQUEST_URI'] ?? '/', '?')) ?>">
          <div class="absolute -left-[9999px]" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <div class="grid gap-x-6 gap-y-7 sm:grid-cols-2">
            <div class="field sm:col-span-2">
              <input type="text" id="f-name" name="name" placeholder=" " required maxlength="120" autocomplete="name">
              <label for="f-name">Full Name *</label>
              <p class="err">Please enter your name.</p>
            </div>
            <div class="field">
              <input type="tel" id="f-phone" name="phone" placeholder=" " required maxlength="30" autocomplete="tel" inputmode="tel">
              <label for="f-phone">Phone *</label>
              <p class="err">Please enter a valid phone number.</p>
            </div>
            <div class="field">
              <input type="email" id="f-email" name="email" placeholder=" " maxlength="160" autocomplete="email">
              <label for="f-email">Email</label>
              <p class="err">Please enter a valid email address.</p>
            </div>
            <div class="field sm:col-span-2">
              <select id="f-service" name="service">
                <option value=""></option>
                <?php foreach ($SERVICES as $svc): ?>
                  <optgroup label="<?= e($svc['title']) ?>">
                    <?php foreach ($svc['items'] as [$label]): ?><option<?= $label === $q_service ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                  </optgroup>
                <?php endforeach; ?>
              </select>
              <label for="f-service">Service</label>
              <span class="pointer-events-none absolute right-0 top-7 text-white/50"><?= icon('chev', 'h-4 w-4') ?></span>
            </div>
            <div class="field sm:col-span-2">
              <textarea id="f-message" name="message" rows="4" placeholder=" " maxlength="3000" class="resize-none"></textarea>
              <label for="f-message">Message</label>
            </div>
          </div>

          <div class="mt-9 flex flex-wrap items-center justify-between gap-5">
            <p class="max-w-xs text-xs text-white/45">We only use your details to respond to your enquiry.</p>
            <button type="submit" class="btn btn-gold" data-submit><span data-submit-text>Send Request</span><span class="arrow">→</span></button>
          </div>

          <div class="mt-6 rounded-xl border px-4 py-3 text-sm <?= $sent ? 'border-gold/40 bg-gold/10 text-gold-300' : ($formErr ? 'border-red-400/40 bg-red-400/10 text-red-200' : 'hidden') ?>" data-form-status role="status" aria-live="polite">
            <?= $sent ? 'Thank you — your request has been received. Our team will call you back shortly.' : ($formErr ? 'Sorry, we could not send your request. Please call us on ' . e($SITE['phone']) . '.' : '') ?>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
