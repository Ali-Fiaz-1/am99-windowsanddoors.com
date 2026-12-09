<?php
/**
 * Site content. Copy comes from the AM99 Web Content doc and the current site.
 * Items marked "CONFIRM" are carried over from the current site and need client sign-off.
 */
declare(strict_types=1);
defined("ROOT_PATH") or exit;

$SITE = [
    'name'        => 'AM99 Windows & Doors',
    'parent'      => 'AM99 Group of Companies (Pvt.) Ltd.',
    'tagline'     => 'Made-to-measure windows and doors — designed, fabricated and installed in Lahore.',
    'phone'       => '0322 4593283',
    'phone_href'  => 'tel:+923224593283',
    'whatsapp'    => 'https://wa.me/923224593283',
    'address'     => 'AM99 Office, AR Complex, Near NetSol, Service Lane, Ring Road, Lahore',
    'hours'       => 'Monday to Saturday, 9:00 AM to 6:00 PM',
    'facebook'    => 'https://www.facebook.com/am99windowsanddoors/',
    'instagram'   => 'https://www.instagram.com/am99windowsanddoors/',
    'map_embed'   => 'https://maps.google.com/maps?q=AM99%20Office%2C%20AR%20Complex%2C%20Near%20NetSol%2C%20Service%20Lane%2C%20Ring%20Road%2C%20Lahore&t=m&z=15&output=embed&iwloc=near',
    'map_link'    => 'https://www.google.com/maps/search/?api=1&query=AM99%20Office%2C%20AR%20Complex%2C%20Near%20NetSol%2C%20Ring%20Road%2C%20Lahore',
    'email'       => '',
    'ga4'         => '',
    'gtm'         => '',
    'developer'   => ['name' => 'Pexdel', 'url' => 'https://pexdel.com/'],
];

/** Service tree — drives the mega menu, mobile menu, services section, footer and form. */
$SERVICES = [
    'windows-and-doors' => [
        'title' => 'Windows & Doors',
        'menu'  => 'Windows and Doors',
        'url'   => 'services/windows-and-doors/',
        'image' => 'svc-windows-doors',
        'alt'   => 'Living room with floor-to-ceiling black-framed sliding glass doors opening onto a garden terrace',
        'items' => [
            ['Aluminium Doors & Windows', 'services/windows-and-doors/aluminium-doors-and-windows/'],
            ['Thermal Break Aluminium Doors & Windows', 'services/windows-and-doors/aluminium-doors-and-windows-thermal-break-system/'],
            ['uPVC Doors & Windows', 'services/windows-and-doors/upvc-doors-and-windows/'],
            ['Main Entrance Doors', 'services/windows-and-doors/main-entrance-doors/'],
        ],
    ],
    'glass-work' => [
        'title' => 'Glass Work',
        'menu'  => 'Glass Work',
        'url'   => 'services/glass-work/',
        'image' => 'svc-glass-work',
        'alt'   => 'Commercial lobby with a frameless glass entrance and glass staircase balustrade',
        'items' => [
            ['Double Glazed Glass', 'services/glass-work/double-glazed-glass/'],
            ['Laminated Glass', 'services/glass-work/laminated-glass/'],
            ['Decorative Glass', 'services/glass-work/decorative-glass/'],
            ['Mirror Glass', 'services/glass-work/mirror-glass/'],
            ['Stained Glass Panels', 'services/glass-work/stained-glass-panels/'],
            ['Curtain Wall Glazing', 'services/glass-work/curtain-wall-glazing/'],
        ],
    ],
    'other-installations' => [
        'title' => 'Other Installations',
        'menu'  => 'Other Installations',
        'url'   => 'services/other-installations/',
        'image' => 'svc-other-installations',
        'alt'   => 'Glass-roof conservatory with slim black frames and a garden lounge',
        'items' => [
            ['Construction Services', 'services/other-installations/construction-service/'],
            ['Conservatories & Sunrooms', 'services/other-installations/conservatories-sunrooms/'],
            ['Skylights & Domes', 'services/other-installations/skylights-domes/'],
            ['Office Internal Partitions', 'services/other-installations/office-internal-partitions/'],
            ['Glass & Metal Railings', 'services/other-installations/railings/'],
            ['Shower Cabins', 'services/other-installations/shower-cabins/'],
        ],
    ],
];

$FOOTER_LINKS = [['Home', ''], ['About Us', 'about-us/'], ['Services', 'services/'], ['Projects', 'projects/'], ['Blog', 'blog/'], ['FAQs', 'faqs/'], ['Contact Us', 'contact-us/']];

$NAV = [
    ['Home', ''],
    ['About Us', 'about-us/'],
    ['Services', 'services/', 'mega' => true],
    ['Projects', 'projects/'],
    ['Blog', 'blog/'],
    ['Contact Us', 'contact-us/'],
];

$TICKER = [
    'Aluminium Doors & Windows', 'Thermal Break Aluminium', 'uPVC Doors & Windows', 'Main Entrance Doors',
    'Double Glazed Glass', 'Laminated Glass', 'Decorative Glass', 'Mirror Glass', 'Curtain Wall Glazing',
    'Office Internal Partitions', 'Glass & Metal Railings', 'Shower Cabins',
];

$ABOUT_POINTS = [
    'Tailored to Your Space',
    'Residential & Commercial Expertise',
    'Wide Range of Materials',
    'Complete Project Assistance',
];

$WHY = [
    ['design',  'Custom Design', "We tailor designs, materials, finishes, and configurations to match your property's requirements and architectural style."],
    ['fabric',  'In-House Fabrication', 'Our fabrication process focuses on accurate dimensions, suitable materials, and attention to detail at every stage.'],
    ['install', 'Skilled Installers', 'Our installation team works with care to achieve proper fitting, alignment, sealing, and finishing.'],
    ['support', 'Dedicated Support', 'We keep communication straightforward and provide project assistance from the initial consultation through installation and follow-up.'],
];

$PROCESS = [
    ['01', 'Consultation', 'Tell us about your space, style and budget — at our office or on call.'],
    ['02', 'Site Measurement', 'We measure every opening accurately so each frame fits perfectly.'],
    ['03', 'Fabrication', 'Your windows and doors are built to your exact sizes and specifications.'],
    ['04', 'Installation & Support', 'Our team installs, seals and finishes — and stays available after.'],
];

// CONFIRM: figures carried over from the current site's counters.
$STATS = [
    [500, '+', 'Projects Completed'],
    [1200, '+', 'Windows Installed'],
    [450, '+', 'Happy Clients'],
    [20, '+', 'Years of Experience'],
];

$PROJECTS = [
    ['Contemporary Glazed Residence', 'proj-glazed-residence', 'Residential', ['Windows', 'Glazed Doors'], 'Dusk exterior of a modern residence with extensive dark-framed glazing'],
    ['Residence with Arched Windows', 'proj-arched-residence', 'Residential', ['Arched Windows', 'Façade'], 'Beige residential elevation with multiple white arched windows'],
    ['AM99 Medical & Health Complex', 'proj-medical-complex', 'Commercial', ['Windows', 'Façade Glazing'], 'AM99 Medical & Health Complex façade with a grid of office windows'],
    ['Commercial Glass Entrance', 'proj-glass-entrance', 'Commercial', ['Glass Doors', 'Entrance'], 'Exterior face of commercial double glass entrance doors'],
    ['Residential Window Installation', 'proj-residential-install', 'Residential', ['Windows', 'Installation'], 'Cream house exterior with white windows and a boundary wall'],
];

// CONFIRM: reviews carried over from the current site — replace with real Google reviews.
$REVIEWS = [
    ['The team measured everything carefully and the new windows fit perfectly. The house is noticeably quieter and cooler now.', 'Ahmed R.', 'Homeowner, Lahore'],
    ['Professional from the first visit to the final clean-up. Our sliding doors look great and run smoothly.', 'Sana K.', 'Homeowner, Lahore'],
    ['They fitted aluminium windows across our office floor on schedule and kept the site tidy throughout.', 'Bilal M.', 'Office Manager, Lahore'],
];

$FAQS = [
    ['What glass and aluminium services does AM99 provide in Lahore?', 'AM99 provides a range of glass, aluminium, uPVC, window, and door solutions in Lahore. Services include double-glazed glass, laminated glass, decorative mirrors, aluminium windows, uPVC doors, curtain wall glazing, glass partitions, shower cabins, skylights, and other architectural installations.'],
    ['What is the difference between aluminium and uPVC windows?', 'Aluminium windows are known for their structural strength, slim frame profiles, and modern appearance. uPVC windows offer good thermal and acoustic insulation, along with relatively low maintenance requirements. The right choice depends on your building design, budget, ventilation needs, and insulation preferences.'],
    ['Are double-glazed windows suitable for homes in Lahore?', 'Yes. Double-glazed windows can be a useful option for Lahore homes because they help reduce heat transfer and outside noise when properly specified and installed. They can improve indoor comfort, particularly in properties exposed to traffic noise and outdoor temperature changes.'],
    ['Can glass partitions be installed in offices and commercial buildings?', 'Yes. Glass partitions are commonly used in offices, meeting rooms, reception areas, and commercial interiors. They help create separate workspaces while allowing natural light to pass through, making them a practical alternative to many solid partition systems.'],
    ['Does AM99 provide custom-sized glass, windows, and doors?', 'AM99 offers project-specific solutions based on the dimensions and requirements of each space. Site measurements help determine the appropriate sizes, materials, and specifications for windows, doors, glass panels, and other installations.'],
    ['How do I get a quotation for glass or window installation in Lahore?', 'You can contact AM99 and explain the type of installation you need, your property location, and any design preferences. Our team can discuss your requirements, arrange the necessary measurements, and help determine the suitable materials and project specifications before providing a quotation.'],
    ["Does AM99 handle both residential and commercial installation projects?", "AM99's range of glass, window, door, and architectural solutions is suitable for different types of properties, including houses, apartments, offices, retail spaces, and commercial buildings. The recommended system depends on the project's design, dimensions, and functional requirements."],
];

// Blog posts — bodies live in content/posts/{slug}.html (copy from the current site).
$POSTS = [
    ['title' => 'How to Choose the Right Windows for Your Lahore Home', 'excerpt' => 'A practical guide to picking window styles, frames and glass that suit Lahore weather, your budget and the way you live.', 'date' => 'November 20, 2026', 'iso' => '2026-11-20', 'img' => 'blog-choose-windows', 'slug' => 'how-to-choose-the-right-windows-for-your-home', 'cats' => ['Guides', 'Windows'], 'read' => 3, 'related' => ['Aluminium Doors & Windows', 'uPVC Doors & Windows', 'Double Glazed Glass']],
    ['title' => 'uPVC vs Aluminium Windows: Which One Is Better?', 'excerpt' => 'Both materials are popular for good reasons. Here is how uPVC and aluminium compare on insulation, strength, upkeep and style.', 'date' => 'November 18, 2026', 'iso' => '2026-11-18', 'img' => 'blog-upvc-vs-aluminium', 'slug' => 'upvc-vs-aluminium-windows-which-is-better', 'cats' => ['Guides', 'Windows'], 'read' => 3, 'related' => ['uPVC Doors & Windows', 'Aluminium Doors & Windows', 'Thermal Break Aluminium Doors & Windows']],
    ['title' => '5 Signs Your Main Entrance Door Needs Replacing', 'excerpt' => 'Sticking, drafts, worn locks and more. Here are five clear signs it may be time to replace your main entrance door.', 'date' => 'November 15, 2026', 'iso' => '2026-11-15', 'img' => 'blog-entrance-door', 'slug' => 'signs-your-main-entrance-door-needs-replacing', 'cats' => ['Doors', 'Guides'], 'read' => 2, 'related' => ['Main Entrance Doors', 'Decorative Glass', 'Laminated Glass']],
    ['title' => 'Why Double Glazed Glass Is Worth the Investment', 'excerpt' => 'Double glazing improves comfort, reduces noise and helps keep indoor temperatures steady. Here is what to know before you upgrade.', 'date' => 'November 12, 2026', 'iso' => '2026-11-12', 'img' => 'blog-double-glazed', 'slug' => 'why-double-glazed-glass-is-worth-the-investment', 'cats' => ['Glass Work', 'Guides'], 'read' => 3, 'related' => ['Double Glazed Glass', 'uPVC Doors & Windows', 'Thermal Break Aluminium Doors & Windows']],
];
foreach ($POSTS as &$p) { $p['url'] = 'blog/' . $p['slug'] . '/'; } unset($p);

// FAQs page (from the current site's FAQs page)
$SEO = ['discourage' => false, 'title_suffix' => '', 'default_desc' => '', 'default_share' => '', 'google_verify' => '', 'bing_verify' => '', 'robots_extra' => ''];
$FAQ_MORE = [];   // questions the dashboard places on other pages: [question, answer, [page addresses]]
$FAQ_PAGE = [
    ['Which window and door systems do you offer?', 'We work with uPVC and aluminium systems for windows, sliding doors and entrance doors, with single or double glazing. We’ll recommend the right option for your space and budget.'],
    ['Do you visit the site for measurements?', 'Yes. Book a visit and our team will measure on site so every frame is made to fit your openings.'],
    ['How long does installation take?', 'It depends on the number of openings and the system you choose. We confirm a clear timeline with your quote.'],
    ['Do you take on commercial projects?', 'Yes. Alongside homes, we supply and install windows and doors for offices and commercial buildings.'],
    ['How do I get a quote?', 'Call us on 0322 4593283 or send the form below with your requirements, and our team will get back to you.'],
    ['Do you manufacture the windows and doors yourselves?', 'Yes. We are manufacturers and fabricators of customised UPVC and Aluminium windows and doors.'],
    ['What is double glazing?', 'Two panes of glass separated by a sealed gap, which helps slow heat and sound.'],
    ['What is a thermal break?', 'It is an insulating barrier built into the aluminium profile that slows heat moving between outside and inside.'],
    ['Which areas do you serve?', 'We work in Lahore.'],
    ['What are your working hours?', 'Monday to Saturday, 9:00 AM to 6:00 PM.'],
    ['How long have you been in business?', 'We have 20 years of experience in the business.'],
];

// "Other services you may need" per service page (from the current site)
$RELATED = [
    'aluminium-doors-and-windows' => ['Double Glazed Glass', 'Curtain Wall Glazing', 'Office Internal Partitions'],
    'aluminium-doors-and-windows-thermal-break-system' => ['Double Glazed Glass', 'Laminated Glass', 'Conservatories & Sunrooms'],
    'upvc-doors-and-windows' => ['Double Glazed Glass', 'Decorative Glass', 'Conservatories & Sunrooms'],
    'main-entrance-doors' => ['Decorative Glass', 'Laminated Glass', 'Glass & Metal Railings'],
    'double-glazed-glass' => ['uPVC Doors & Windows', 'Thermal Break Aluminium Doors & Windows', 'Conservatories & Sunrooms'],
    'laminated-glass' => ['Main Entrance Doors', 'Glass & Metal Railings', 'Skylights & Domes'],
    'decorative-glass' => ['Main Entrance Doors', 'Shower Cabins', 'Office Internal Partitions'],
    'mirror-glass' => ['Shower Cabins', 'Office Internal Partitions', 'Aluminium Doors & Windows'],
    'stained-glass-panels' => ['Main Entrance Doors', 'Conservatories & Sunrooms', 'Skylights & Domes'],
    'curtain-wall-glazing' => ['Thermal Break Aluminium Doors & Windows', 'Office Internal Partitions', 'Construction Services'],
    'construction-service' => ['Aluminium Doors & Windows', 'Curtain Wall Glazing', 'uPVC Doors & Windows'],
    'conservatories-sunrooms' => ['Double Glazed Glass', 'Thermal Break Aluminium Doors & Windows', 'uPVC Doors & Windows'],
    'skylights-domes' => ['Laminated Glass', 'Double Glazed Glass', 'Aluminium Doors & Windows'],
    'office-internal-partitions' => ['Laminated Glass', 'Aluminium Doors & Windows', 'Curtain Wall Glazing'],
    'railings' => ['Laminated Glass', 'Main Entrance Doors', 'Curtain Wall Glazing'],
    'shower-cabins' => ['Mirror Glass', 'Laminated Glass', 'Decorative Glass'],
];

// Projects page — client photographs only. Categories follow the current site's gallery tags.
$PROJECT_LIST = [
    ['Contemporary Glazed Residence', 'Residential', ['windows-and-doors'], ['proj-glazed-residence', 'proj-glazed-residence-wide'], 'Dusk exterior of a modern residence with extensive dark-framed glazing'],
    ['Residence with Arched Windows', 'Residential', ['windows-and-doors'], ['proj-arched-residence', 'proj-arched-residence-2'], 'Beige residential elevation with multiple white arched windows'],
    ['AM99 Medical & Health Complex', 'Commercial', ['windows-and-doors'], ['proj-medical-complex', 'proj-medical-complex-2'], 'AM99 Medical & Health Complex façade with a grid of windows'],
    ['Commercial Glass Entrance', 'Commercial', ['windows-and-doors', 'glass-work'], ['proj-glass-entrance', 'proj-glass-entrance-2', 'proj-glass-entrance-interior'], 'Commercial double glass entrance doors with fixed side glazing', 'video'],
    ['Residential Window Installation', 'Residential', ['windows-and-doors'], ['proj-residential-install', 'proj-residential-install-2'], 'Cream house exterior with white windows and a boundary wall'],
];
$PROJECT_GALLERY = ['gallery-arched-interior', 'gallery-gold-grid', 'gallery-interior-casement', 'gallery-residential-entrance', 'gallery-side-elevation', 'gallery-stone-facade', 'gallery-white-facade', 'gallery-white-gridded'];

/* uPVC profile systems AM99 works with (client supplied 2026-11-28).
   Drop official logo files at assets/img/brands/<key>.svg (or .png/.webp) and they show automatically;
   until then the brand name is shown as a wordmark. "winer" spelling still to be confirmed by the client. */
$BRANDS = [
    ['key' => 'veka',      'name' => 'VEKA',      'country' => 'Germany', 'code' => 'DE'],
    ['key' => 'aluplast',  'name' => 'aluplast',  'country' => 'Germany', 'code' => 'DE'],
    ['key' => 'deceuninck','name' => 'Deceuninck','country' => 'Belgium', 'code' => 'BE'],
    ['key' => 'wintech',   'name' => 'Wintech',   'country' => 'Turkey',  'code' => 'TR'],
    ['key' => 'winer',     'name' => 'Winer',     'country' => 'Turkey',  'code' => 'TR'],
    ['key' => 'asaspen',   'name' => 'AŞAŞPEN',   'country' => 'Turkey',  'code' => 'TR'],
];

/* International hardware brands (client supplied 2026-11-28). Logos: assets/img/brands/<key>.svg|png|webp */
$HARDWARE = [
    ['key' => 'winkhaus', 'name' => 'Winkhaus', 'country' => 'Germany', 'code' => 'DE'],
    ['key' => 'roto',     'name' => 'Roto',     'country' => 'Germany', 'code' => 'DE'],
    ['key' => 'giesse',   'name' => 'Giesse',   'country' => 'Italy',   'code' => 'IT'],
    ['key' => 'kinlong',  'name' => 'Kinlong',  'country' => 'China',   'code' => 'CN'],
];
