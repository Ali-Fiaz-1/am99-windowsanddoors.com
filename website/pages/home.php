<?php defined("ROOT_PATH") or exit;
$page_title   = 'Glass, Windows & Door Solutions in Lahore | AM99 Windows & Doors';
$page_desc    = 'AM99 designs, fabricates and installs custom aluminium and uPVC windows, doors, glass and partitions for homes and businesses in Lahore.';
$preload_hero = true;
$body_class   = 'page-home';
$GREVIEWS     = google_reviews(); // null until the Google API key + Place ID are configured

require ROOT_PATH . '/includes/header.php';

$SEC = [];
foreach (['hero', 'about', 'ticker', 'services', 'why', 'brands', 'process', 'stats', 'projects', 'reviews', 'faq', 'insights', 'contact'] as $section) {
    ob_start();
    require ROOT_PATH . '/sections/home/' . $section . '.php';
    $SEC[$section] = ob_get_clean();
}
echo $SEC['hero'];
unset($SEC['hero']);
print_sections($SEC);

require ROOT_PATH . '/includes/footer.php';
