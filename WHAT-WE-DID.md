# AM99 Windows & Doors — what has been done (summary for the next Claude account)

Written 2026-12-09. Read this first, then `HANDOFF.md` (older project history, deploy recipe, rules) and the brief
`D:\Deepfake Detector\docs\guides\1-AM99-prompt.md` (the dashboard specification the user gave).

## The project in two lines
Client site for AM99 Windows & Doors (Lahore): custom PHP 8 + compiled Tailwind + GSAP. Design is **client-approved and final** — do not change how it looks.
Live (staging domain): https://dear-lawngreen-pigeon-65.hostingersite.com/ (deploy over SSH alias `pexdel`, only into that site's folder; that server account hosts ~50 unrelated sites).
**UPDATE: build v10 (all phases) was deployed to this staging site on 2026-12-09 (backup of the previous code: ~/domains/<site>/_backup/public_html-before-v10-20261209.tgz). The staging MySQL database u705161774_am99 exists, config.local.php was written by tools/setup-db.sh, and import-pages.php loaded the 30 pages. Creating the admin account on the server (tools/set-admin.php, typed by the user; Hostinger disables shell_exec so typing is visible) was in progress. The real domain is not live.**

## Where the user stands
- GitHub: private repo `Ali-Fiaz-1/AM99-website`. The user asked for everything (Blog, Media, Phases 4-6) to be committed and pushed on 2026-12-09.
- The user has created their own local admin account (never ask for or store their password).
- The user wants: *commit, then continue*. They stopped me while I was starting **Media**, and then showed the empty **Blog** screen. Next step is to build **Blog**, then **Media** (see "Next").

## UPDATE 2026-12-09 (later): Blog, Media and Phases 4–6 built locally, NOT committed, NOT deployed
All six phases of the brief now exist locally. Tested from the command line (the assistant cannot sign in); the user still has to click through each screen once while signed in.
- **Phase 3b:** Blog (`app/views/blog.php`, `post_*` in `manage.php`/`richtext.php`, `published_add_posts`), Media (`app/media.php`; changes live in settings row `media` so deploys cannot lose them), shared FAQ placement (`faq_more`, `faq_for_page()` in footer).
- **Phase 4:** Redirects & 404s (`app/redirects.php`; 404 log is the file `storage/404.log`, so visitors never touch the DB), SEO tools (settings key `seo`: title ending, default description/share image, verification codes, robots extras, discourage search engines; `og:image` is now a full URL), Link report (`app/links.php`, CLI `tools/link-report.php`; web button needs a server that can answer two requests at once, PHP's built-in server cannot). Sitemap still has no image entries.
- **Phase 5:** Enquiries (`app/enquiries.php`, statuses new/contacted/closed, `database/admin.sql` also creates the table), Area pages (`app/areas.php`, custom pages with `body.area`, hub `/areas/`, drafts + noindex, copy check), Suggestions + Overview (`app/suggestions.php`; link-opportunity and breadcrumb checks not built).
- **Phase 6:** all 30 URLs compared with the pre-dashboard build (`4221c29`): status, title, description, H1, canonical, robots, JSON-LD identical. Every admin URL signed out redirects to login; POSTs without a token get 403. Login SQL injection, malicious uploads (PHP/SVG/GIF disguised as images are rejected; a PNG with PHP appended is re-encoded clean), rich-text and stored XSS in all new screens, and the quote form all passed. No horizontal scroll at 440 px on six pages. Editor guide: `EDITOR-GUIDE.md`.
- **Not tested:** anything on Hostinger (staging trial still needed), email notification (no address set), real browser uploads, the screens while signed in.
- Test data was removed after each test; nothing from testing is left in the database.

## 1. Speed and cleanup (done, committed)
- Removed the PHP session cookie from public pages (it made every page `no-store`, so the CDN/browsers could not cache). The contact form uses a stateless signed token (`csrf_token()` / `csrf_valid()` in `includes/functions.php`) and a per-IP 30 s limit.
- Cache header: plain page views are `public, s-maxage=300`; anything with a query string is `private`.
- Small `*-thumb.webp` images for the home hero tiles; hero slides 2–3 and project hover photos load after page load; image sizes read from `content/media.json`.
- Deleted old zips, staging/temp folders and redundant notes. Old image backups are in git history (`git show 5f78517:_backup-img/<file>`).
- **Not done (needs the user's OK because it downloads files):** self-hosting GSAP, ScrollTrigger, Lenis and the Geist fonts. They still load from cdnjs/unpkg/Google Fonts and are the biggest remaining slowdown.

## 2. Admin dashboard at `/admin` (built locally, phases from the user's brief)
Code lives in `website/app/` (blocked from the web). `index.php` sends every `/admin…` URL to `app/admin.php`, which checks the login on the server first.

**Phase 1 — login (done).** One account only (table `admin_user`, Argon2id). Lock after 5 wrong tries for 15 min (per IP and per username), CSRF on every POST, cookie HttpOnly+Secure+SameSite=Strict scoped to `/admin`, new session ID on login, 60-min idle timeout, noindex, blocked in robots.txt.
Create/reset the account (also the lost-password route): `C:\xampp\php\php.exe D:\AM99\tools\set-admin.php` (command line only; on the server, upload it beside `public_html`).

**Phase 2 — pages and services (done).**
- Table `pages` holds every URL's H1, SEO title, description, canonical, noindex/nofollow, sitemap flag, social tags; `revisions` keeps earlier versions. Imported once from the live-looking site with `php tools/import-pages.php http://localhost:8099` (safe to repeat, never overwrites).
- Public pages read `storage/published-pages.json` (written on publish) — **public requests never touch the database.**
- Editors: five tabs (Content, URL & Parent, SEO, Social, Advanced — Advanced is still empty), draft/publish/discard/restore, autosave, preview (temporary file in `storage/preview`, 15 min), scheduling (published on the first visit after the time, Lahore time), address change with automatic 301 (children move too; redirects point at pages so there are no chains), create/duplicate/trash/restore for dashboard-made pages (410 or redirect target).
- Section editing (text, show/hide, reorder) for all 30 pages: 16 service pages (`app/sections.php`), home/about/group pages/services/projects/blog/contact/FAQs (`includes/texts.php`, `tx()`), blog posts and new pages via an in-house rich text editor (`app/richtext.php` cleans HTML on the server). New services can be added; they borrow another service's photos until Media exists.
- Verified: the HTML of all 30 pages was identical before and after (ignoring spacing, character encoding, `?v=` file versions, form token, random flag IDs).

**Phase 3a — shared content (done, committed).** Screens Settings, Menus, Blocks, FAQs, Testimonials, Projects (`includes/collections.php`, `app/lists.php`). Saving is live at once; each has Undo and Reset. Settings include GA4/GTM IDs (nothing is output until set). Table `settings`.

## 3. Things the user must still decide
1. **Testimonials** ("Ahmed R.", "Sana K.", "Bilal M.") are copied from the old site and unconfirmed; they are still shown. After the user first saves the Testimonials screen, only ticked ones show. Ask whether they are real; never invent reviews, ratings, counts, certifications or areas.
2. **Counters** (500 / 1,200 / 450 / 20) are also unconfirmed.
3. **"Design & Developed by Pexdel" footer link:** keep? nofollow?
4. **Email address** that should receive enquiries. The live site has no database and no notification email set up, so enquiries are not stored or emailed there today (setup script: `tools/setup-db.sh`; the user types the DB password themselves).
5. `robots.txt` on live shows `Disallow: /` for Googlebot. That text is **not** in our code (ours allows everything); it is almost certainly Hostinger's temporary-domain setting — recheck on the real domain.

## 4. Next steps (in order)
1. **Phase 3b — Blog screen** (currently shows "built in phase 3"): list posts; create/edit with title, summary, date, categories, featured image; draft/publish/schedule; trash. Plan: reuse the `pages` table (`type = post`, post details in `body`), merge into `$POSTS` at start-up like services are merged (`published_add_services` in `includes/published.php`).
2. **Phase 3b — Media screen:** upload (JPG/PNG/WebP, re-encode to WebP with GD, small sizes, safe names `up-…`), alt text, replace (back up the old file), where-used list, missing-alt report, logo and favicon. A first draft was not saved — nothing exists yet. Alt overrides should apply inside `img()` when the template passes a non-empty alt.
3. Smaller Phase 3 items: place one FAQ on any page; edit the services dropdown/footer service links from Menus.
4. **Phase 4:** SEO tools, redirects screen, 404 log, robots/sitemap settings, link report, the Advanced tab, add BreadcrumbList/Service schema, full `og:image` URL, fix 10 long titles and 21 cut-off descriptions (**user approves the new wording**).
5. **Phase 5:** Suggestions, area pages (template only, drafts, noindex), Enquiries, privacy-policy draft page.
6. **Phase 6:** testing and a short editor guide.
After every phase: short report with screenshots, then wait for the user's go-ahead. Do not deploy, commit or push unless asked.

## 5. How to run it locally (Windows)
- XAMPP's own MySQL is **corrupt — do not start or repair it** (it holds the user's other databases).
- This project has its own database folder `D:\AM99\_localdb` (git-ignored). Start it (leave running):
  `C:\xampp\mysql\bin\mysqld.exe --no-defaults --basedir=C:/xampp/mysql --datadir=D:/AM99/_localdb --port=3399 --bind-address=127.0.0.1 --console`
  Local settings are in `website/includes/config.local.php` (port 3399, git-ignored, never uploaded).
- Site: use the preview server named `am99-php` (`.claude/launch.json`, php -S on port 8099), then open http://localhost:8099/ and /admin.
- Tables are created by `database/admin.sql` (MariaDB syntax; run by `set-admin.php` and `import-pages.php`).
- Always test mobile at 440×956.

## 6. Deploy notes (when the user asks)
Follow the recipe in `HANDOFF.md` §0 and also: exclude local `storage/` runtime files (`published-pages.json`, `sessions`, `preview`, `backups`, `.form-secret`, rate stamps, logs) and `config.local.php`; upload `tools/set-admin.php` and `tools/import-pages.php` beside `public_html` (not inside); create a MySQL database in hPanel (the user types the password into `setup-db.sh`), run `set-admin.php`, then `import-pages.php` against the live address. Never touch other sites on that server. None of the dashboard has run on Hostinger yet — recommend a staging trial and testing redirects there. Replacing built-in images from the dashboard (once Media exists) would be overwritten by a later deploy of local images.

## 7. Rules that always apply
Keep design, wording, URLs (trailing slash), titles, descriptions and schema unchanged unless the user approves. All SEO tags in server-rendered HTML. PDO prepared statements, no framework, no new paid service. No default or hard-coded passwords; never ask for passwords in chat. Never invent reviews, ratings, counts, certifications, logos, partnerships, prices or areas. Missing content is marked placeholder and kept noindex.
