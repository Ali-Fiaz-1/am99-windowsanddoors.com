# AM99 Windows & Doors — website

PHP 8 + Tailwind CSS (compiled) + GSAP/ScrollTrigger + Lenis smooth scroll. MySQL for enquiries.

## Structure
```
index.php                 Front controller: routes the URL to pages/*.php
includes/config.php       Settings (override in includes/config.local.php)
includes/data.php         All copy: services/menu, FAQs, stats, projects, reviews, posts
includes/header.php       <head>, top bar, desktop mega menu, mobile menu
includes/footer.php       CTA, columns, scripts
sections/home/*.php       One file per homepage section
api/contact.php           Quote form handler (signed token, honeypot, IP rate limit, validation → MySQL)
database/schema.sql       `enquiries` table
assets/css/app.css        Built Tailwind output (commit this)
assets/js/main.js         All motion and interactions
assets/img, assets/video  Optimised WebP images (+ "-sm" 720w and "-thumb" tiny versions), logo, favicons
src/input.css             Tailwind source and design tokens
```

## Pages & URLs
`index.php` is a front controller (Apache: `.htaccess` rewrite; dev server: pass `index.php` as router).
| URL | Template |
|---|---|
| `/` | `pages/home.php` |
| `/about-us/` · `/services/` · `/projects/` · `/blog/` · `/contact-us/` · `/faqs/` | `pages/*.php` |
| `/services/{category}/` | `pages/category.php` |
| `/services/{category}/{service}/` (16) | `pages/service.php` |
| `/blog/{slug}/` (4) | `pages/post.php` — bodies in `content/posts/*.html` |

Service, category, services and about copy comes from the AM99 Web Content doc, parsed into
`content/pages.json` by `../tools/build-content.php` (re-export the doc to `tools/am99-web-content.md` and re-run it).
Image alt text comes from the client's `Image_Placement.csv` via `../tools/prep-inner-images.php` → `content/media.json`.

## Local
```
npm install
npm run dev                       # rebuilds CSS on change
php -S 127.0.0.1:8099 -t . index.php   # router arg needed for clean URLs
```

## Deploy (Hostinger)
1. Run `npm run build`, then upload everything **except** `node_modules/` and `src/` (and any local `storage/.form-secret`, `storage/rate-*.stamp`, `storage/enquiries.log`) to `public_html/`.
2. In hPanel, create a MySQL database and user, then import `database/schema.sql` in phpMyAdmin (remove the first two lines if the DB already exists).
3. Copy `includes/config.local.example.php` to `includes/config.local.php` and fill in the DB credentials and `notify_email`.
4. If the DB is unreachable, enquiries go to `storage/enquiries.log` (blocked from the web by `.htaccess`).

## Google reviews (Google Business Profile)
The reviews section, the rating badge in the hero and the "Write a Review" button switch to live Google data once
`includes/config.local.php` has:
```php
'google' => ['api_key' => 'YOUR_KEY', 'place_id' => 'ChIJ...'],
```
1. In Google Cloud Console, enable **Places API (New)** and create an API key. Restrict it to that API, and to your server's IP if possible.
2. Find the Place ID for "AM99 Windows & Doors" with Google's Place ID Finder.
3. Reviews are cached in `storage/google-reviews.json` for 12 hours, so pages never wait on Google. Google returns up to 5 reviews.
Until it's configured, the site shows the fallback reviews from `includes/data.php`.

## Content to confirm with the client
- Stats (500 / 1,200 / 450 / 20) and the three testimonials were carried over from the current site — swap in real Google reviews.
- Project tags are kept to what is visible in the photos; add scope only once the client confirms it.
