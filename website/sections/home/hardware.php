<?php defined("ROOT_PATH") or exit;
/* Hardware-only panel for the service pages that don't show the uPVC brands. */
$brand_groups = [['title' => 'International hardware', 'note' => 'Locks, handles & mechanisms', 'set' => $HARDWARE]];
$brand_id     = 'hardware';
$brand_head   = ['label' => 'Hardware', 'index' => 'International partners', 'title' => 'International hardware brands we trust', 'intro' => 'Locks, handles and window mechanisms from respected European and Asian manufacturers, for smooth operation, security and durability.', 'dark' => true];
require ROOT_PATH . '/partials/brands.php';
