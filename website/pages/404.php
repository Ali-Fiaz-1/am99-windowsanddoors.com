<?php defined("ROOT_PATH") or exit;
if (http_response_code() === 404) notfound_log();
$page_title = 'Page Not Found | AM99 Windows & Doors';
$page_desc  = 'The page you were looking for could not be found.';
$body_class = 'page-404';
require ROOT_PATH . '/includes/header.php';
?>
<section class="relative isolate flex min-h-[100svh] items-center overflow-hidden bg-ink-900 text-white">
  <div class="absolute inset-0 -z-20"><?= media('page-projects-banner', ['class' => 'h-full w-full object-cover opacity-40 img-grade', 'eager' => true]) ?></div>
  <div class="absolute inset-0 -z-10 bg-gradient-to-b from-ink-900/70 to-ink-900"></div>
  <div class="container pt-24 text-center">
    <p class="page-mark !text-[clamp(7rem,28vw,20rem)]" aria-hidden="true">404</p>
    <div class="liquid mx-auto -mt-6 max-w-xl rounded-[1.75rem] p-8">
      <h1 class="text-3xl font-light md:text-4xl">This page isn't here.</h1>
      <p class="mt-3 text-white/65">The link may be old or mistyped. Try one of these instead.</p>
      <div class="mt-7 flex flex-wrap justify-center gap-3">
        <a href="<?= e(url()) ?>" class="btn btn-gold"><span>Back to Home</span></a>
        <a href="<?= e(url('services/')) ?>" class="btn btn-ghost-light"><span>Our Services</span></a>
        <a href="<?= e(url('contact-us/')) ?>" class="btn btn-ghost-light"><span>Contact Us</span></a>
      </div>
    </div>
  </div>
</section>
<?php require ROOT_PATH . '/includes/footer.php';
