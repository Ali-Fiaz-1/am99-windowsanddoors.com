# AM99 Windows & Doors

**Read `HANDOFF.md` in this folder first.** It has the full project state, what is done, what is left,
hosting/deploy instructions (including a warning about the shared Hostinger account), design rules,
and things the user has explicitly rejected.

Quick facts:
- Site source: `website/` (PHP + compiled Tailwind + GSAP). Live: https://dear-lawngreen-pigeon-65.hostingersite.com/
- Deploy over the saved SSH alias `pexdel` — only into `~/domains/dear-lawngreen-pigeon-65.hostingersite.com/public_html`.
  That server account hosts ~50 other unrelated sites; never touch them.
- Always test mobile at 440×956 (the boss's iPhone 16 Pro Max).
- Never ask the user to paste passwords into chat (DB setup uses `tools/setup-db.sh` on the server).
