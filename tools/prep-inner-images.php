<?php
/**
 * Copies inner-page media into website/assets/img with clean names, creates 720w "-sm" variants,
 * and writes website/content/media.json (name => [w, h, alt]) using alt text from Image_Placement.csv.
 * Run: php tools/prep-inner-images.php
 */
$src = 'D:/AM99/AM99-Website-Images/AM99_Website_Media/';
$dst = 'D:/AM99/website/assets/img/';

$svc = [
    'aluminium-doors-and-windows' => 'Windows_and_Doors/Aluminium_Doors_and_Windows',
    'aluminium-doors-and-windows-thermal-break-system' => 'Windows_and_Doors/Thermal_Break_Aluminium',
    'upvc-doors-and-windows' => 'Windows_and_Doors/uPVC_Doors_and_Windows',
    'main-entrance-doors' => 'Windows_and_Doors/Main_Entrance_Doors',
    'double-glazed-glass' => 'Glass_Work/Double_Glazed_Glass',
    'laminated-glass' => 'Glass_Work/Laminated_Glass',
    'decorative-glass' => 'Glass_Work/Decorative_Glass',
    'mirror-glass' => 'Glass_Work/Mirror_Glass',
    'stained-glass-panels' => 'Glass_Work/Stained_Glass_Panels',
    'curtain-wall-glazing' => 'Glass_Work/Curtain_Wall_Glazing',
    'construction-service' => 'Other_Installations/Construction_Services',
    'conservatories-sunrooms' => 'Other_Installations/Custom_Conservatories_and_Sunrooms',
    'skylights-domes' => 'Other_Installations/Skylights_and_Glass_Domes',
    'office-internal-partitions' => 'Other_Installations/Office_Internal_Partitions',
    'railings' => 'Other_Installations/Custom_Glass_and_Metal_Railings',
    'shower-cabins' => 'Other_Installations/Custom_Glass_Shower_Cabins',
];
$map = [];
foreach ($svc as $slug => $base) {
    $map['svc-' . $slug . '-banner'] = '03_Inner_Service_Pages/' . $base . '_Banner_BG';
    $map['svc-' . $slug . '-feature'] = '03_Inner_Service_Pages/' . $base . '_Feature';
}
$map += [
    'cat-windows-and-doors-banner' => '03_Inner_Service_Pages/Windows_and_Doors_Banner_BG',
    'cat-glass-work-banner' => '03_Inner_Service_Pages/Glass_Work_Banner_BG',
    'cat-other-installations-banner' => '03_Inner_Service_Pages/Other_Installations_Banner_BG',
    'page-about-banner' => '02_Main_Pages/About_Us_Banner_BG',
    'page-about-intro' => '02_Main_Pages/About_Us_Company_Intro_Image',
    'page-blog-banner' => '02_Main_Pages/Blog_Banner_BG',
    'page-contact-banner' => '02_Main_Pages/Contact_Us_Banner_BG',
    'page-projects-banner' => '02_Main_Pages/Projects_Banner_BG',
    'page-services-banner' => '02_Main_Pages/Services_Banner_BG',
    'card-windows-and-doors' => '02_Main_Pages/Services_Windows_and_Doors_Card',
    'card-glass-work' => '02_Main_Pages/Services_Glass_Work_Card',
    'card-other-installations' => '02_Main_Pages/Services_Other_Installations_Card',
    'blog-double-glazed' => '05_Blog_Articles/Blog_Double_Glazed_Glass_Feature',
    'proj-medical-complex-2' => '04_Projects/Project_AM99_Medical_Health_Complex_Gallery_01',
    'proj-glass-entrance-2' => '04_Projects/Project_Commercial_Glass_Entrance_Gallery_01',
    'proj-arched-residence-2' => '04_Projects/Project_Residence_with_Arched_Windows_Gallery_01',
    'proj-residential-install-2' => '04_Projects/Project_Residential_Window_Installation_Gallery_01',
    'gallery-arched-interior' => '04_Projects/Project_Gallery_Arched_Interior_Windows',
    'gallery-interior-casement' => '04_Projects/Project_Gallery_Interior_Casement_Window',
    'gallery-side-elevation' => '04_Projects/Project_Gallery_Side_Elevation_Window',
    'gallery-stone-facade' => '04_Projects/Project_Gallery_Stone_Facade_Window',
    'gallery-white-facade' => '04_Projects/Project_Gallery_White_Facade_Window',
    'gallery-white-gridded' => '04_Projects/Project_Gallery_White_Gridded_Window',
    'gallery-gold-grid' => '04_Projects/Project_Gallery_Gold_Grid_Window',
    'gallery-residential-entrance' => '04_Projects/Project_Gallery_Residential_Entrance',
    'proj-glazed-residence' => '04_Projects/Project_Contemporary_Glazed_Residence_Cover',
    'proj-glazed-residence-wide' => '04_Projects/Project_Contemporary_Glazed_Residence_Gallery_01',
    'proj-arched-residence' => '04_Projects/Project_Residence_with_Arched_Windows_Cover',
    'proj-medical-complex' => '04_Projects/Project_AM99_Medical_Health_Complex_Cover',
    'proj-glass-entrance' => '04_Projects/Project_Commercial_Glass_Entrance_Cover',
    'proj-glass-entrance-interior' => '04_Projects/Project_Commercial_Glass_Entrance_Gallery_02',
    'proj-residential-install' => '04_Projects/Project_Residential_Window_Installation_Cover',
    'video-poster' => '04_Projects/Project_Commercial_Glass_Entrance_Video_Poster',
    'blog-choose-windows' => '05_Blog_Articles/Blog_Choose_Windows_for_Lahore_Home_Feature',
    'blog-upvc-vs-aluminium' => '05_Blog_Articles/Blog_uPVC_vs_Aluminium_Feature',
    'blog-entrance-door' => '05_Blog_Articles/Blog_Main_Entrance_Door_Replacement_Feature',
];

// alt text from the client's placement sheet (column "Image alt text"), keyed by file stem
$alts = [];
if (($fh = fopen($src . 'Image_Placement.csv', 'r')) !== false) {
    $head = fgetcsv($fh);
    $fi = array_search('File', $head); $ai = array_search('Image alt text', $head);
    while (($row = fgetcsv($fh)) !== false) {
        if (!isset($row[$fi])) continue;
        $stem = preg_replace('/\.(jpg|jpeg|png|webp|mp4)$/i', '', $row[$fi]);
        if (!empty($row[$ai]) && empty($alts[$stem])) $alts[$stem] = $row[$ai];
    }
    fclose($fh);
}

$media = is_file('D:/AM99/website/content/media.json') ? json_decode(file_get_contents('D:/AM99/website/content/media.json'), true) : [];
$missing = [];
foreach ($map as $name => $stem) {
    $file = $src . $stem . '.webp';
    if (!is_file($file)) { $missing[] = $stem; continue; }
    $im = imagecreatefromwebp($file);
    $w = imagesx($im); $h = imagesy($im);
    copy($file, $dst . $name . '.webp');
    if ($w > 760) {
        $nw = 720; $nh = (int) round($h * $nw / $w);
        $sm = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($sm, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagewebp($sm, $dst . $name . '-sm.webp', 74);
    }
    $media[$name] = [$w, $h, $alts[$stem] ?? ''];
}
file_put_contents('D:/AM99/website/content/media.json', json_encode($media, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
echo count($map) - count($missing), " images prepared\n";
if ($missing) echo "MISSING: ", implode(', ', $missing), "\n";
$noalt = array_keys(array_filter($media, fn($m) => $m[2] === ''));
if ($noalt) echo "No alt in sheet: ", implode(', ', $noalt), "\n";
