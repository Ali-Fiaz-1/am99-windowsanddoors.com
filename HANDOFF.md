# AM99 Windows & Doors — Project Handoff

> Written 2026-11-26 for the next Claude session (second account). Read this fully before doing anything.
> Everything here was verified at the time of writing; re-check live state before relying on it.
> **Updated 2026-11-30:** see §0 first (newest work). Where §0 conflicts with later sections, §0 wins.

---

## 0b. Admin dashboard (2026-12-08) - newest

Brief: D:\Deepfake Detector\docs\guides-AM99-prompt.md (six phases; report with screenshots after each and WAIT for the user). Plan approved 2026-12-08.
**Phase 2a done locally (2026-12-08):** pages + revisions tables, Pages list and editor (H1, SEO, social, draft, publish, restore); public site reads storage/published-pages.json (never the DB); tools/import-pages.php <site-url> fills the table (run once after deploy; exclude the local published-pages.json from the zip). **Phase 2b done (2026-12-08):** section edit/reorder/hide for the 16 service pages (app/sections.php) and add-service on the Services screen (new service borrows another service's photos; starts not live). **Phase 2c-1 done (2026-12-08):** text edit + section reorder/hide for home, about and the 3 group pages (includes/texts.php holds the built-in wording; tx() reads published text). **Phase 2c-2 done:** services hub, projects, blog index, contact, FAQs editable too (26 of 30 pages). Blog posts now have a small in-house rich text editor (app/richtext.php cleans on the server), so all 30 pages have content editing. **Still to do in Phase 2:** (older list follows) sections for the other 14 pages (home, about, services hub, category pages, projects, blog + posts, contact, FAQs), rich text, create/duplicate/trash, URL change with 301, preview, autosave, schedule. The "16 specialist services" figure on the home hero is still fixed text.
**Phase 1 done locally, not deployed, not committed:** single-admin login at /admin (code in website/app/, routed by index.php), tables in database/admin.sql, account script tools/set-admin.php.
Local DB: XAMPP MySQL data is corrupt (do not touch it); this project uses its own data folder D:\AM99\_localdb on port 3399 (website/includes/config.local.php, local only):
`C:
mpp\mysql\bin\mysqld.exe --no-defaults --basedir=C:/xampp/mysql --datadir=D:/AM99/_localdb --port=3399 --bind-address=127.0.0.1 --console`
Deploying: also exclude the local storage/sessions folder; upload tools/set-admin.php beside public_html (not inside it).
Open questions to the user: are testimonials and counters real; keep/nofollow Pexdel link; enquiry notification email.

**Phase 2 complete locally (2026-12-08):** address changes with 301 (children move too; redirects point at the page, so no chains), create/duplicate/trash/restore for dashboard-made pages (410 or redirect), preview (storage/preview, 15 min), autosave, scheduling (published on the first visit after the time; Asia/Karachi). Deploy: also exclude local storage/preview and storage/backups. This supersedes the "still to do in Phase 2" notes above. Next: Phase 3, only when the user says so.

**Phase 3a done locally (2026-12-08, uncommitted):** Settings, Menus, Blocks, FAQs, Testimonials, Projects screens (includes/collections.php, app/lists.php; save = live at once, with undo/reset). Testimonials show only when ticked, but only after the user first saves that screen. Fixed: editable text could break out of JSON-LD script blocks (JSON_HEX_TAG). **Phase 3b still to do:** Media (upload, WebP sizes, alt, where used, missing-alt report, logo, favicon), Blog (new posts, categories, featured image, schedule), shared FAQ placement on any page, services mega-menu/footer service column editing.

## 0a. Speed & cleanup pass (2026-12-06) — newest, read before §0

Goal: faster loading and a leaner project **with no visual or animation change** (client-approved design). Verified by diffing the rendered HTML of all 30 pages before/after: only the home hero markup changed, as listed below.

**What changed in `website/`**
- **No PHP session any more.** `session_start()` made every page send `Set-Cookie` + `Cache-Control: no-store` (live headers showed `x-hcdn-cache-status: DYNAMIC`, ~0.5 s TTFB), so neither the Hostinger CDN nor browsers could cache pages.
  The contact form now uses a stateless signed token (`csrf_token()` / `csrf_valid()` in `includes/functions.php`, secret auto-created in `storage/.form-secret` or `'secret'` in `config.local.php`) and a per-IP 30 s rate limit (`storage/rate-*.stamp`). `index.php` sends `Cache-Control: public, s-maxage=300` for plain page views and `private, no-cache` when there is a query string.
- `img()` reads image sizes from `content/media.json` (no file read per image); `asset()` memoises its `filemtime`.
- Home hero: the tiny 56 px service tiles and 79 px slide thumbnails now use new `*-thumb.webp` files (~9 KB instead of 45–108 KB). Slides 2–3 (`data-src`/`data-srcset` in `sections/home/hero.php`) and the project hover photos are fetched just after the page `load` event (`assets/js/main.js`) instead of competing with first paint. First-screen image weight on the home page: ~810 KB → ~370 KB.
- `.htaccess`: caching/compression also for `text/javascript`, SVG, ICO, WOFF2.
- Removed dead code: unused hero/footer "wordmark" + `hero-progress` CSS, `scrollcue` keyframes, `data-hero-mark`/`data-foot-mark` JS, `mail` icon, unused images (`contact-bg*`, `icon-512.png`).
- Removed from the project folder: superseded zips v2–v8, `_stage*`, `_incoming*`, temp files, `AM99-Website-Images.rar`, `WHAT-WE-DID.md`, `IMAGE-PROMPTS.md`, and the `_backup-img*` originals (all still in git history: `git show 5f78517:_backup-img/<file>`; prompt packs likewise).

**Not done yet (needs the user's OK — it downloads files):** self-host GSAP, ScrollTrigger, Lenis and the Geist fonts instead of cdnjs/unpkg/Google Fonts. Those four third-party origins are the biggest remaining slowdown (first-visit loader and `load` wait on them).
**Not deployed yet:** this pass exists locally and in git only. After deploying, check `curl -sI <site>/` shows no `Set-Cookie` and look at `x-hcdn-cache-status`; also submit one real test enquiry on the live site and delete it.

## 0. LATEST UPDATE (2026-11-27 → 2026-11-30)

**Live site is current:** https://dear-lawngreen-pigeon-65.hostingersite.com/ (client calls it **"Option B"**, it is **finalised/approved by the client**).
Latest deployed build = `D:\AM99\AM99-website-upload-v9.zip`; live files were md5-checked identical to `D:\AM99\website` (CSS, brands partial, flags).
Last full crawl of the live site: **NO ISSUES**. Previous zips v2–v8 are superseded.

### What was done since the original handoff
1. **Owner name removed everywhere** (About "Leadership" card → "Our Promise"; sentence reworded in `content/pages.json` + `tools/am99-web-content.md`).
2. **Client image upgrade (41 AI-generated photos, supplied by the user from ChatGPT Pro as WebP zips in `C:\Users\itsal\Downloads\`)**.
   The client said earlier photos were theirs only to resize; we were then free to use better imagery. Replaced:
   - 3 main service images `svc-windows-doors`, `svc-glass-work`, `svc-other-installations` (+ `card-*` copies), `home-banner` (stats background),
     banners `page-services|contact|blog|about|projects|faqs-banner`, 3 category banners `cat-*-banner`, hero slides `hero-1..3` (+`-sm`, `-m` phone crop 576×720),
     4 blog cards, About/home images (`page-about-intro`, `about-arched-interior`, `about-medical-complex`, `gallery-gold-grid`, `gallery-residential-entrance`),
     and `svc-<slug>-banner` + `-feature` for all 16 inner service pages (each cropped from one 16:9 or 1:1 source).
   - **Kept as real client photos:** all `proj-*`, the other `gallery-*` images, `video-poster`/entrance-door video, `proj-glazed-residence-wide` (file kept, no longer used by stats).
   - Pipeline used: a throw-away PHP GD script (center-crop → WebP q82; banners 1280×720 + `-sm` 720w; portraits 960×1280; blog 1200×675), then it rewrites `content/media.json`
     (`name => [w,h,alt]`) with new alt text. Home hero captions were reworded to neutral text ("Dark-Framed Glazing", "Arched Window Design", "Gridded uPVC Windows")
     because the slides are no longer real projects. Originals of the replaced photos are in git history (`git show 5f78517:_backup-img/<file>`, also `_backup-img2`, `_backup-img3`).
   - The ChatGPT prompt packs (`IMAGE-PROMPTS.md`) are in the same commit; later batches were pasted in chat.
   - FAQs now has its own banner (`page-faqs-banner`; `pages/faqs.php` + the loader mapping in `includes/content.php`).
   - ⚠ `gallery-gold-grid` and `gallery-residential-entrance` also appear in the Projects "Installation gallery" (otherwise real photos) — they are now generated images. Tell the user if the client wants only real photos there (originals in `_backup-img2`).
3. **Partner brands (client request, 2026-11-28):** `includes/data.php` has `$BRANDS` (uPVC profiles: VEKA, aluplast = Germany; Deceuninck = Belgium; Wintech, Winer, AŞAŞPEN = Turkey)
   and `$HARDWARE` (Winkhaus, Roto = Germany; Giesse = Italy; Kinlong = China). Rendered by `partials/brands.php` (dark glass panel, 2 groups, round SVG flags from `includes/flags.php` `flag_svg()`),
   on the home page (`sections/home/brands.php`, after "Why"), the uPVC service page (both groups), and Aluminium + Main Entrance Doors pages (hardware only, `sections/home/hardware.php`).
   **Logos:** not supplied yet → brand names shown as wordmarks. Drop files named `veka|aluplast|deceuninck|wintech|winer|asaspen|winkhaus|roto|giesse|kinlong` (.svg/.png/.webp) into `website/assets/img/brands/` and they show automatically on a white plate.
   **Client must confirm** the spelling "Winer" and "AŞAŞPEN/Asaşpen". Check any wording before shipping.
4. **Header "ears" fixed:** the glass sheen pseudo-elements (`.liquid::after`, `.btn-3d::before`) used a half-height box with full pill radius → pointed corners. Now full-size, `border-radius: inherit`, gradient fades out.
5. **3D tactile buttons everywhere + card depth (2026-11-28):** `src/input.css` — every `.btn` variant is a raised pill (`btn-gold` brass, `btn-ink` obsidian satin, `btn-ghost-light` frosted glass, `btn-ghost-dark` pearl);
   hover lifts, active presses, old colour-sweep `::after` removed. `.card-3d` utility (lit rim + layered shadows + hover lift) added to service/post/explore/review cards, service lists, FAQ/why figures.
   `.liquid`/`.liquid-light` shadows deepened. Note: elements that also use `data-reveal` only get the shadow change on hover (GSAP inline transform overrides the CSS lift).
6. **Option A (the other build)** — the fluid.glass-style site in `D:\AM99-01` (live at https://adaptive-antiquewhite-woodpecker-85.hostingersite.com/, client calls it "Option A") was built, QA'd and deployed earlier.
   Client replied "Complete the 1st one asap" but the user then said **dear-lawngreen is the one finalised by the client**. Open there: a one-line fix to `assets/js/main.js` (form reset leaves the service label overlapping) is made locally and in
   `D:\AM99-01\AM99-option-b-final.zip` but **NOT uploaded**; a QA test enquiry sits in that server's `storage/enquiries.log`. See `D:\AM99-01\README-FIRST.md` / `OPTION-B-HANDOFF.md`. Do not write to that domain without the user's explicit OK.

### Still open (updated priority list — supersedes §3)
1. **MySQL + notify email for the enquiry form — still NOT done** (neither domain has `includes/config.local.php`). Same procedure as §3.1; user types the DB password into `setup-db.sh` themselves.
2. **Brand logo files** + spelling confirmation (see 3 above).
3. Google reviews (API key + Place ID), stats/review sign-off, Lighthouse + 4× CPU throttle on a normal PC (not run — this laptop is too slow/noisy).
4. About page still says "AM99 Group" in two places (question to the user never answered).
5. The client's Google Doc still contains the owner name sentence.
6. Optional: replace the real-photo gallery slots, or sub-service photos, if the client objects to generated imagery. The generated images are illustrative; keep real `proj-*` photos for anything captioned as a real project.

### Deploy recipe that works now (use this, not the older one in §6 step 2–4)
1. `cd D:\AM99\website && npm run build`
2. PowerShell: `robocopy 'D:\AM99\website' $stage /E /XD node_modules src .claude /XF package.json package-lock.json tailwind.config.js .gitignore config.local.php enquiries.log google-reviews.json .form-secret rate-*.stamp`, then
   `Push-Location $stage; & "$env:SystemRoot\System32\tar.exe" -a -c -f 'D:\AM99\AM99-website-upload-vN.zip' *` — **use the full `System32\tar.exe` path; Git Bash `tar` is first on PATH and fails on `D:\` ("Cannot connect to D: resolve failed")**.
3. Bash: `scp -o BatchMode=yes <zip> pexdel:domains/dear-lawngreen-pigeon-65.hostingersite.com/` then
   `ssh pexdel 'cd ~/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html && unzip -oq ../<zip> && find . -type d -exec chmod 755 {} + && find . -type f -exec chmod 644 {} + && chmod -R 775 storage'`
   — **single-quote the remote command**; double quotes make Git Bash expand `~` locally (it did once and the unzip silently didn't run).
4. Verify: key pages 200, a changed asset's `Content-Length` matches local, private paths (`/includes/*.php`) 404, then `php tools/qa-crawl.php https://dear-lawngreen-pigeon-65.hostingersite.com`
   (takes >2 min — run it in the background and read the output file). Assets use `?v=mtime`, so the CDN picks up changes.

### New gotchas from this stretch
- Browser pane + lazy images/animations: screenshots of banners can be blank/dark because `loading=lazy` images and GSAP reveals haven't run. Force: set `img.loading='eager'`, add `is-in` to `[data-reveal],[data-mask],[data-clip],[data-split]`, remove `#loader`. Not a bug.
- Big multi-line Bash heredocs containing quotes can break the shell parse; use the Write/Edit tools for PHP/CSS files.
- The image generator MCP ran out of credits (818 credits per image) — that is why the user generates images in ChatGPT and sends WebP zips.
- Temporary folders (`_incoming*`, `_stage*`, `_sheet*`, `_crawl*`, …) were deleted on 2026-12-06; `.gitignore` keeps any new ones out of git.
- The user's EOD-style report format (for the agency): short numbered sections of past-tense bullets; one was written for 2026-11-28.

---

## 1. What this project is

Rebuild of the **AM99 Windows & Doors** website (Lahore, Pakistan — aluminium/uPVC windows & doors, glass work, installations).
The client is "AM99 Group of Companies (Pvt.) Ltd." The person you are working with builds this for the client under
**Systematic IT Solutions**. Their boss uses an **iPhone 16 Pro Max (viewport 440×956)** — **always test that size**.

- **Stack:** PHP 8 (no framework), compiled Tailwind CSS 3.4, GSAP 3.12.5 + ScrollTrigger + Lenis (CDN), MySQL (for enquiries only).
- **Reference design:** https://fluid.glass/ (warm paper + charcoal, mono labels, big light headings), restyled with the AM99 gold.
- **Staging/old site used for structure & menu:** https://mediumblue-coyote-487421.hostingersite.com/ (WordPress/Elementor).
- **Content source:** Google Doc "AM99 Web Content" (id `1CobLd8zKQeYmxCLPMu73l0EOfBtowmwR2fM5k0HFvo0`); exported copy at `tools/am99-web-content.md`.
- **LIVE SITE:** https://dear-lawngreen-pigeon-65.hostingersite.com/  (deployed 2026-11-26, verified working).

## 2. Current status (what is DONE)

- All **30 pages built and deployed**: Home, About, Services, 3 category pages, 16 service pages, Projects, Blog (+4 articles), Contact, FAQs, 404.
- Glass-door → replaced by **misted-glass loader** (first visit: logo wiped clear as page loads, gold frame, drips; later pages: mist clears in CSS).
- **iOS-style "liquid glass"** UI across header, menus, cards, buttons, forms, lightbox.
- Quote form works live (saves to a protected log file, see §6 for MySQL).
- Full QA passed: every page, 360–1920px widths, spacing, tap targets, forms, menus, filters, lightbox, FAQ, slider, security.
- Live site verified: 30/30 pages 200, 162/162 assets 200, HTTPS redirect, private files blocked, gzip + 1-year cache + security headers.

## 3. What is LEFT TO DO (priority order)

1. **Finish the MySQL + email setup (in progress, NOT done).**
   - `includes/config.local.php` does **not** exist on the server yet. The user was to create a MySQL DB in Hostinger hPanel
     (Databases → Management) and run the setup script, but it had not completed when this handoff was written.
   - The script is already on the server (outside web root): `~/domains/dear-lawngreen-pigeon-65.hostingersite.com/setup-db.sh`
     (source: `tools/setup-db.sh`). It prompts for DB name / user / password (hidden) / notify email, tests the connection,
     creates the `enquiries` table, and writes `includes/config.local.php` (chmod 600). Run by the user:
     `ssh -t pexdel "bash ~/domains/dear-lawngreen-pigeon-65.hostingersite.com/setup-db.sh"`
   - **Never ask the user to paste the DB password into chat.** Let them type it into that script.
   - After it succeeds: submit a real test enquiry on the live site, confirm the row in MySQL, confirm the notification email
     arrives (ask the user — you cannot read their inbox; `mail()` is available on the server), then **delete the test row**.
     If email does not arrive, switch to authenticated SMTP via Hostinger mailbox settings.
   - Until configured, enquiries are appended to `public_html/storage/enquiries.log` (blocked from web) — none are lost.
     **Check that log for real enquiries before/after enabling MySQL** and tell the user.
2. **Google reviews (optional):** needs a Google Cloud API key (Places API (New)) + the business **Place ID**, put in
   `config.local.php` under `'google' => ['api_key'=>..., 'place_id'=>...]`. Until then the 3 fallback reviews from the old site show.
   They look like placeholders — client should provide real ones.
3. **Client sign-off needed:** stats (500 / 1,200 / 450 / 20 — copied from old site), the 3 testimonials, project tags
   (kept to what is visible in photos), blog articles (copied from staging; their stock photos replaced with our own images).
4. **Confirm Google Map renders on the live Contact page** (it could not render inside the preview pane; frame/URL are correct).
5. **Favicon:** `/favicon.ico` plain URL returned a cached CDN 404 right after deploy; a real file exists at the site root and serves
   with a cache-bust. Should clear by itself — recheck.
6. Optional polish ideas the user hasn't asked for: self-host GSAP/Lenis/fonts instead of CDNs; real DB-backed admin to view enquiries.

## 4. Things the user explicitly asked for / rejected (respect these)

- **Logo:** only the white + gold logo (`D:\AM99\AM99-Windows-and-Door-Footer.png` → `website/assets/img/logo-am99.png`). No other logo.
- Footer must **not** say "branch". The footer's "Part of AM99 Group of Companies…" line was **removed** at the user's request.
- **Removed on request** (do not re-add): giant "AM99" outline text in hero/footer and the outline word behind every inner-page banner,
  the custom gold cursor ring, the scroll-"bend" effect on the header (tried SVG filter → stair-steps, tried vector path → abandoned;
  header is the plain rounded glass capsule), sliding-door loader (replaced by misted glass).
- About page still mentions "AM99 Group" in 2 places (story paragraph from the content doc + a "Part of AM99 Group" card in the
  leadership section). User was offered removal of these and has **not** answered — ask before changing.
- Mobile menu mirrors the client's screenshot: grouped service cards (Windows and Doors / Glass Work / Other Installations).
- "Areas" section intentionally skipped.
- **The owner's name must not appear anywhere on the site** (removed 2026-11-27 at the user's request: the "Leadership" owner card on About
  is gone — that section is now "Our Promise" — and the doc sentence "Under the leadership of …" was reworded to "The company continues…"
  in `content/pages.json` and `tools/am99-web-content.md`). If you re-export the Google Doc, remove that sentence there too or re-apply it.
- Header "Get a Quote" button: realistic brass-pill style (user rejected the first plastic 3D version).
- Heavy animation is fine but must be smooth; lazy-load images; keep it fast. Design should look modern and premium.
- Services mega-menu must be well blurred (text behind must not show through) — already fixed; don't break it.
- Project hover-photo must never stick on screen (fixed: pointer position checked on scroll/move/leave).

## 5. Project layout

```
D:\AM99\
  HANDOFF.md, CLAUDE.md          ← this file + pointer
  AM99-website-upload-v9.zip     ← latest deployed build (see §0 for the deploy recipe). v2–v8 and AM99-website-upload.zip = OLD, ignore.
  AM99-Website-Images\           ← client media pack (webp + Image_Placement.csv with alt text) + a 2.6 MB entrance-door MP4
  Client\                        ← client's raw photos
  tools\                         ← build-content.php, prep-inner-images.php, qa-crawl.php, setup-db.sh, am99-web-content.md
  .claude\launch.json            ← preview server config "am99-php" (php -S 127.0.0.1:8099 -t website website/index.php)
  website\                       ← THE SITE (source of truth)
    index.php                    ← front controller/router (dev server needs index.php as router arg)
    .htaccess                    ← rewrite to index.php, blocks private dirs, cache/gzip/security headers
    includes\  config.php (settings), config.local.php (server-only, NOT in zip), data.php (menu/services/FAQs/stats/posts/projects),
               content.php (router + content layer), functions.php (img(), icon(), url()...), header.php, footer.php, google_reviews.php
    pages\     home, about, services, category, service, projects, blog, post, contact, faqs, 404, sitemap, robots
    partials\  page-hero, section-head, why, process, faq, service-card, post-card, explore, cta-band
    sections\home\  hero, about, ticker, services, why, process, stats, projects, reviews, faq, insights, contact
                    (contact.php is the reusable quote section used on every page)
    content\   pages.json (parsed from the doc), media.json (image sizes + alt text), posts\*.html (blog bodies)
    api\contact.php   ← form handler (CSRF, honeypot, validation, MySQL, log fallback, optional email)
    database\schema.sql, storage\ (log, google cache; web-blocked)
    assets\css\app.css (BUILT), assets\js\main.js (all motion/interactions), assets\img (webp + "-sm" 720w variants, logo, favicons), assets\video
    src\input.css (Tailwind source + all custom CSS), tailwind.config.js, package.json
```

Every folder with internal files has its own `.htaccess` deny, and every internal PHP file starts with
`defined("ROOT_PATH") or exit;` (belt and braces — the PHP dev server ignores .htaccess, Apache/LiteSpeed honours it).

## 6. Hosting & deployment (IMPORTANT — read the warning)

- **SSH:** saved alias **`pexdel`** in `C:\Users\itsal\.ssh\config` → host 147.93.23.47, port 65002, user `u705161774`, key auth
  (`~/.ssh/hostinger_pexdel`). Use `ssh -o BatchMode=yes pexdel '...'` and `scp`. No rsync on this machine. `unzip` exists on the server.
- ⚠️ **That Hostinger account hosts ~50 unrelated client domains.** `~/public_html` is a **symlink to a different site (organicrankers.com)**.
  **Only ever write inside** `~/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html`. Never touch other domain folders,
  never read other sites' configs. Backups live in `~/domains/dear-lawngreen-pigeon-65.hostingersite.com/_backup/` (outside web root:
  original Hostinger `default.php` + the deployed zip).
- Web server is LiteSpeed behind Hostinger's CDN (`hcdn`); `.htaccess` is honoured. Server PHP 8.5, has mbstring, pdo_mysql, mysqli, curl.
- **Redeploy procedure** (what was done):
  1. `cd D:\AM99\website && npm run build` (rebuilds `assets/css/app.css`).
  2. Build zip (PowerShell, forward-slash paths via tar so Linux unzips cleanly): copy `website` to a staging folder with
     `robocopy /E /XD node_modules src .claude /XF package.json package-lock.json tailwind.config.js .gitignore config.local.php enquiries.log google-reviews.json`,
     then `tar.exe -a -c -f D:\AM99\AM99-website-upload-v2.zip *` from inside the staging folder.
  3. `scp D:\AM99\AM99-website-upload-v2.zip pexdel:domains/dear-lawngreen-pigeon-65.hostingersite.com/_deploy.zip`
  4. `ssh pexdel` → `unzip -oq _deploy.zip -d public_html`, then chmod dirs 755 / files 644 (`storage` 755).
     `config.local.php` is excluded from the zip so redeploys never overwrite it. `favicon.ico` was uploaded separately (exists on server).
  5. Verify: `php tools/qa-crawl.php https://dear-lawngreen-pigeon-65.hostingersite.com` (slow remotely — it also takes long; parallel curl
     of the sitemap URLs + `/assets/*` is faster) and do a visual check.
- If the user later moves to their own domain: set `'base_url'` only if in a subfolder; the sitemap/robots use the request host automatically.

## 7. Local development & testing

- Preview server: tool `preview_start` with name `am99-php` → http://localhost:8099 (needs `index.php` router arg — already in launch.json).
- Rebuild CSS after changing classes/CSS: `cd website && npm run build` (Tailwind CLI; `npm run dev` watches).
- Windows PHP is `C:\xampp\php\php.exe` (PHP 8.2.12 local). **Git Bash `/tmp` is not visible to Windows PHP** — use real Windows-style paths.
- The Browser pane **pauses animation frames/timers when hidden**, so screenshots can show mid-animation or stale frames.
  To inspect a finished state, force reveals in JS:
  `document.querySelectorAll('[data-reveal],.split-line>span,[data-hero-fade]').forEach(e=>{e.style.opacity=1;e.style.transform='none'})`
  and hide `#loader`. Don't mistake that throttling for a bug (several false alarms happened).
- `sessionStorage.clear()` + reload to see the first-visit loader again (`am99-intro` flag).
- **QA tools:** `php tools/qa-crawl.php http://127.0.0.1:8099` (links/assets/anchors/titles/H1/alt/dupes). Responsive audit was done with an
  in-browser iframe script at widths 360/390/430/440/768/1024/1440/1920 (checks real overflow ignoring intentionally clipped areas,
  clipped text, tap targets). Note `html{overflow-x:clip}` hides page-level `scrollWidth` — measure element rects instead.
- A safety check blocks some `rm`/delete-style shell commands; use simple explicit paths (`rm -f /exact/path`) and avoid fancy compound ones.

## 8. Content pipeline

- Edit copy for the 16 service pages / categories / services / about in the Google Doc → export as Markdown to `tools/am99-web-content.md`
  → `php tools/build-content.php` (writes `website/content/pages.json`).
- Images: `php tools/prep-inner-images.php` copies/optimises from `AM99-Website-Images` into `website/assets/img` (+`-sm.webp`) and writes
  `content/media.json` (dimensions + alt text from the client's `Image_Placement.csv`).
- Menu, home copy, FAQs, stats, projects, blog post list, "related services": `website/includes/data.php`.
- Blog article bodies: `website/content/posts/{slug}.html`.
- The doc's "Windows and Doors" section is actually uPVC copy; the Windows & Doors **category page** therefore uses the Services-page
  section copy (same as staging does). Don't "fix" this without asking.
- Project filter shows only categories that have client photos (All / Windows and Doors / Glass Work). Staging's other filters used stock photos — intentionally not copied.

## 9. Design system (so new work matches)

- **Colours:** ink `#14181C` (dark), paper `#F2EFEA` / paper-2 `#E9E4DC`, gold `#D6B15B` (logo gold; 600 `#B8913C`, 700 `#94732B`), slate dusk tones.
- **Fonts:** Geist (body/headings, weights 300–600), Geist Mono (labels, uppercase, wide tracking) via Google Fonts.
- **Glass classes (src/input.css):** `.liquid` (on photos/dark), `.liquid-deep` (menus/panels), `.liquid-light` (on paper), `.liquid-chip`, `.glass-pill`, `.glass-sheen`.
  Buttons: `.btn` + `.btn-gold|.btn-ink|.btn-ghost-light|.btn-ghost-dark|.btn-3d`.
- **Dark sections are inset rounded panels** (`mx-2 my-2 rounded-[1.75rem] md:mx-4 md:my-4 md:rounded-[2.5rem]`) so gaps match side margins.
  Don't stack two same-coloured full-bleed sections (creates a huge empty band) — alternate paper / paper-2.
- **Motion:** content is hidden for reveal only when JS+GSAP are present (`html.anim-ready`), so it degrades gracefully. Reveal via
  `data-reveal`, `data-split` (word mask), `data-clip`, `data-parallax`, `data-fill`, `data-count`. Respect `prefers-reduced-motion`.
- Arch ("window") image frames: `.arch` + `.arch-line`. Avoid any `grid` without explicit columns overflowing: base rule
  `.grid{grid-template-columns:minmax(0,1fr)}` prevents long nowrap labels from widening the page on phones. Keep `.btn` labels short.

## 10. Known gotchas learned the hard way

- A CSS `filter` on an element makes it a "backdrop root": child `backdrop-filter` stops seeing the page. That is why the header uses a separate
  `.hdr-glass` blur layer and why SVG-filter effects on the header were abandoned.
- `feDisplacementMap` moves whole pixels → stair-stepped edges at DPR 1. Don't use it for subtle smooth bends.
- GSAP overrides CSS `transform`; for elements centred with transforms use the separate `translate:` property.
- Form redirect target `return` is validated (`^/[A-Za-z0-9/_-]*$`, no `//`) to avoid open redirects.
- The PHP built-in server ignores `.htaccess`, so "private" folders look reachable locally — on Hostinger they are blocked (verified 404/403).

## 11. First steps for the next session

1. Read this file; then `ssh -o BatchMode=yes pexdel 'ls -A ~/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html/includes'`
   — if `config.local.php` is listed, the DB setup finished; otherwise continue §3 item 1.
2. Check `storage/enquiries.log` on the server for any real enquiries captured meanwhile.
3. Ask the user which of §3 they want next. Keep replies plain-language; the user is a developer/agency owner who prefers short, concrete updates.
