# AM99 Windows & Doors

**Read `WHAT-WE-DID.md` first (newest summary, 2026-12-09: speed pass + admin dashboard progress and next steps), then `HANDOFF.md`.**
**Read `HANDOFF.md` in this folder — start with its §0 "LATEST UPDATE" (newest work, current open items, working deploy recipe).** It has the full project state, what is done, what is left,
hosting/deploy instructions (including a warning about the shared Hostinger account), design rules,
and things the user has explicitly rejected.
Latest deployed build: `AM99-website-upload-v9.zip` (live = local, 2026-11-28). The dear-lawngreen site is client-approved ("Option B"); the other build in `D:\AM99-01` is "Option A".

Quick facts:
- Site source: `website/` (PHP + compiled Tailwind + GSAP). Live: https://dear-lawngreen-pigeon-65.hostingersite.com/
- Deploy over the saved SSH alias `pexdel` — only into `~/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html`.
  That server account hosts ~50 other unrelated sites; never touch them.
- Always test mobile at 440×956 (the boss's iPhone 16 Pro Max).
- Never ask the user to paste passwords into chat (DB setup uses `tools/setup-db.sh` on the server).
