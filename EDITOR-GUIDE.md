# AM99 Dashboard: short editor guide

Sign in at `/admin` with the one account made for you. After 5 wrong tries you are locked out for 15 minutes. You are signed out after 60 minutes of doing nothing. Lost the password? Your developer resets it from the command line (`tools/set-admin.php`); it is never sent by email or chat.

## The golden rules
- **Nothing changes on the website until you press Publish** (pages, posts) or **Save to website** (lists, menus, settings). Draft, autosave and Preview are safe.
- A page cannot be published without an H1, SEO title, meta description and alt text on its pictures.
- Never write reviews, figures, certificates or areas that are not real.

## Pages
1. **Pages**: every address on the site. Click one to edit.
2. The editor has five tabs: **Content**, **URL & Parent**, **SEO**, **Social**, **Advanced**.
3. **Preview** opens the draft the way visitors will see it (valid for 15 minutes). **Publish** makes it live. **Schedule** publishes at a time you choose (Lahore time). **Earlier versions** lets you restore an old copy.
4. SEO tab: title (60 characters fits), description (110 to 160), focus keyword, canonical, hide from Google (noindex).
5. Changing an address makes a 301 redirect automatically, children included. Deleting a page needs a place to send visitors, or “Gone”.
6. New pages: **Pages > Create a page**. Services have their own screen (**Services**); blog posts have **Blog**.

## Blog
**Blog > Write a new post**, then fill in the summary, date, categories, featured picture and services mentioned. Heading 2 builds the “In this article” list. Publish or schedule like any page.

## Media
- **Add a picture**: JPG, PNG or WebP up to 8 MB. It is turned into a small WebP and renamed safely. Alt text is required.
- **Alt text** can be changed for every picture. Use the **Missing alt text** filter to find gaps.
- **Replace this picture** keeps the same place on the site. The old file is saved in `storage/backups/media`.
- **Logo and icons**: PNG only, same shape as the current one.

## Shared content (saves live)
Settings (phone, address, social, Analytics IDs), Menus, Blocks (counters, why-us, brands), FAQs (a question can also be placed on other pages), Testimonials (a review shows only when “real client, permission received” is ticked), Projects. Each has **Undo last save** and **Reset to original**.

## Redirects & 404s
Add 301 (moved for good), 302 (short time) or 410 (gone). A redirect cannot start at a live page or end at another redirect. The 404 list shows addresses people asked for that do not exist: choose **Redirect**, **Gone** or **Ignore**. CSV import/export is there for bulk work.

## SEO tools
Title ending, default description and share picture, Google and Bing codes, extra `robots.txt` lines, and **Ask search engines not to list the website** (leave it on only while building). `/admin` and `/api` are always blocked. The **Link report** checks every link; run it after big changes.

## Enquiries
Messages from the quote form. Set each to New, Contacted or Closed. **Download all as CSV** for a spreadsheet.

## Area pages
Each area is a draft and hidden from Google until you decide. Write real, different text for each area; the page warns you when it looks copied from another. Publish the **Areas** list page only when at least one area is ready.

## Suggestions
Advice only. **Fix** opens the right place. **Dismiss** hides one you have decided to ignore. The local SEO checklist (Google Business Profile, reviews, directories) is yours to tick.

## If something looks wrong
Open **Activity** to see what changed and when. Page versions can be restored from the page. Lists have **Undo**. For anything else, contact your developer.
