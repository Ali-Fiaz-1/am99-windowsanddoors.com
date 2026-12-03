# AM99 Windows & Doors — What We Did (easy summary)

_For the next Claude account. Technical details are in `HANDOFF.md`; this file is the quick story._

## The project in one line
We rebuilt the AM99 Windows & Doors website (Lahore) in PHP + Tailwind + GSAP, with a modern iPhone-style "liquid glass" design,
following the fluid.glass reference, using the client's content doc, images and logo. **It is live** at
**https://dear-lawngreen-pigeon-65.hostingersite.com/**

Source code: `D:\AM99\website\`  ·  Latest build zip: `D:\AM99\AM99-website-upload-v2.zip`

## What we built (all done and live)
- **30 pages:** Home, About, Services, 3 category pages (Windows & Doors / Glass Work / Other Installations),
  16 individual service pages, Projects, Blog + 4 articles, Contact, FAQs, and a 404 page.
- **Homepage sections:** hero slider, about, scrolling service ticker, services, why choose us, 4-step process,
  stats, projects, Google-style reviews, FAQs, blog, contact form with map. ("Areas" skipped on purpose.)
- **Look & feel:** warm paper + charcoal + the logo's gold; iOS-style frosted glass on the header, menus, cards, buttons and forms;
  smooth scroll and reveal animations; lazy-loaded images; works from 360px phones to 1920px screens.
- **Header & menus:** floating glass header with a big Services mega-menu; mobile menu with grouped service cards (as the client showed).
- **Loader:** a misted-glass window — the logo gets wiped clear as the page loads, then the mist clears. Moving between pages mists/clears again.
- **Quote form** on every page (service pre-selected on service pages), spam-protected; saves enquiries on the server.
- **Extras:** WhatsApp button, back-to-top, project photo viewer, project filter, FAQ search, blog category filter + article table of contents,
  SEO (titles, descriptions, sitemap, robots.txt, schema), security (private folders blocked).

## What the client/user asked us to change along the way (all done)
- Only the white + gold logo is used; no "branch" wording.
- Removed: the big "AM99" outline text (hero, banners, footer), the "Part of AM99 Group of Companies" footer line,
  the gold cursor circle, the sliding-door loader, and the experimental "bending header on scroll" (it looked like stair-steps).
- Fixed: hover photo on Projects sticking on screen; Services menu text showing through (more blur); uneven gaps between dark panels;
  empty space on the Services page; a hero button being clipped on small phones; a long button pushing a page wider than a phone screen.
- Restyled: header "Get a Quote" button as a realistic brass pill.

## How we checked it
Every page, link and image; every screen width from 360 to 1920px (and the boss's iPhone 16 Pro Max size 440×956); spacing between sections;
the quote form, menus, FAQ, slider, filters and photo viewer; security of private files. Live site re-checked after upload — all 30 pages and
162 files load, HTTPS works, speed is good (about 0.5s to first byte).

## Where it is hosted
Hostinger, uploaded over SSH with the saved connection **`pexdel`** into
`~/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html`.
⚠️ That Hostinger account holds ~50 other clients' sites — **only ever touch that one domain's folder.**

## What is still open
1. **Database + email for enquiries — not finished.** The user must create a MySQL database in Hostinger hPanel, then run
   `ssh -t pexdel "bash ~/domains/dear-lawngreen-pigeon-65.hostingersite.com/setup-db.sh"` and type the details (the password stays
   out of chat). Then test an enquiry, check the email arrives, delete the test row.
   Until then, enquiries are saved to a protected log file on the server (nothing is lost) — check it for real enquiries.
2. **Live Google reviews** (optional): needs a Google Places API key + the business Place ID. Today the site shows 3 placeholder reviews.
3. **Client to confirm:** the stats (500 / 1,200 / 450 / 20) and the reviews, which were copied from the old site.
4. **Check the Google Map shows** on the live Contact page (couldn't be confirmed in the preview).
5. **Ask the user:** the About page still mentions "AM99 Group" in two places — remove those too?

## Tips for the next session
- Always test phones at **440×956**.
- Never ask the user to paste passwords into chat.
- Follow the user's design taste: modern, glass, smooth, not cluttered; short plain updates; they approve by example screenshots.
- Read `HANDOFF.md` for deploy steps, file map, design rules and gotchas.
