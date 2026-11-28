# HANDOFF

## Current Task
Complete portfolio redesign (v7 — "executive editorial"). The client rejected two earlier directions
(original navy/gold template look, then a bold Awwwards-style condensed-display design) and asked for
understated, professional, agency-grade design suitable for executives and premium clients — plus a
multi-page structure (one page per nav item instead of a single index.php with anchors).

## Status
Solved. Redesign shipped and verified in headless Chrome at desktop (1440), tablet (768), and true
mobile (390 via iframe — note: headless Chrome enforces a ~500px minimum window width, so narrow
captures need the iframe trick in scratchpad/mobile_frame.html).

## Architecture
- `includes/header.php` / `includes/footer.php` — shared partials (nav, menu, footer, scripts).
  Pages set `$pageTitle`, `$pageDesc`, `$activeNav`, optional `$headExtra` before requiring header.
- Pages: `index.php` (home overview), `about.php` (bio + credentials + stats + services + testimonials),
  `journey.php` (timeline), `ventures.php` (ventures + LTD-U program), `books.php` (both books),
  `blog.php` (Journal) + `post.php`, `contact.php` (form + FAQ), `zibrah-code.php`, `gni.php`.
- `assets/css/style.css?v=7` — design system: ivory `#FAF9F6`, ink `#14181B`, bronze accent `#96793D`;
  Newsreader (serif headings) + Instrument Sans (body); hairline rules; gentle reveal animations only.
  NO ITALICS anywhere (client request): a global `em, i, cite, blockquote { font-style: normal; }`
  rule enforces uniform roman type — don't reintroduce italic accents.
- `assets/js/main.js?v=7` — vanilla JS: nav solid/hide, mobile menu, IntersectionObserver reveals,
  FAQ accordion, back-to-top. Alpine.js and Lucide dependencies were removed from public pages.
- `contact_submit.php` — unchanged validation contract; redirects now target `contact.php#contact-form`.
- Fixed: PDO DSN now sets `charset=utf8mb4`; DB `settings.book2_title` repaired to "ZIBRAH CODE™".

## Content rules (client mandate)
All content comes from the existing DB (settings, work_items, services, testimonials, timeline_items,
faqs, blog_posts) — never invent projects/stats/testimonials. `assets/Front page.png` is the real
ZIBRAH CODE cover; The 13th Professional uses a CSS typographic cover. Timeline rows 3–5 have
"[PLACEHOLDER YEAR — please correct]" notes in the DB; render strips them (journey.php `$cleanNote`)
but the year labels still show "—" until real years are entered in the admin.

## Finishing touches added (2026-08-04)
- `404.php` + `.htaccess` (ErrorDocument, includes/ blocked, asset caching). NOTE: on production
  (domain root) change `.htaccess` to `ErrorDocument 404 /404.php`.
- SEO: per-page canonical + Open Graph in `includes/header.php` (pages may override via `$canonical`
  / `$ogType`); `sitemap.php` (static pages + blog posts, referenced by `robots.txt`); Book schema on
  books.php, Organization schema on ventures.php. Production origin lives in `SITE_URL` (config.php).
- Favicons: generated "IG" monogram — assets/favicon-32/64/512.png + apple-touch-icon.png.
- Contact notifications: contact_submit.php now emails getSetting('contact_email') on each submission
  (header-injection-safe, fail-soft via @mail — silently skipped on local XAMPP with no mail server;
  works on typical production hosting, verify after deploy).

## Admin CMS rebuilt (2026-08-04)
- Shared partials: `admin/includes/admin-auth.php` (config + session + auth guard, emits NO output so
  POST handlers can still redirect) and `admin-header.php` / `admin-footer.php` (shell, sidebar, topbar).
  Pages set `$adminPage`, `$adminTitle`, `$adminSub`, `$adminActions` then require the header.
  IMPORTANT ordering: require `admin-auth.php` first, run handlers/redirects, THEN require `admin-header.php`.
- `assets/css/admin.css` — one stylesheet on the public site's tokens (ivory/ink/bronze, Newsreader +
  Instrument Sans). Replaced ~305 lines of inline `<style>` duplicated across 13 files. Sidebar now
  collapses behind a Menu button under 900px (the old admin was unusable on phones).
- Behaviour preserved: every SQL query, form field name, and redirect target is unchanged.

### Bugs found and fixed during the rebuild
- **Journal was unusable**: `edit_blog.php` wrote to a non-existent `image_url` column, so *every* post
  save threw a fatal PDOException — that is why `blog_posts` was empty. Field removed (the public design
  shows no post images). If featured images are wanted later, both a DB column and a design slot are needed.
- Slugs: now trimmed of leading/trailing dashes and de-duplicated (`-2`, `-3`) — `slug` is UNIQUE, so two
  similar titles previously aborted the save. Empty titles are rejected with an inline message.
- `settings.php` mass-assignment: the old `foreach ($_POST as $k=>$v) setSetting($k,$v)` wrote ANY posted
  key into the settings table. Saving is now restricted to a whitelist (the `$settingGroups` array, which
  also drives the form). Verified: an injected key is ignored.
- Escaped `$_SESSION['admin_username']` on the dashboard (was echoed raw).
- Added editable fields that existed in the DB but had no UI: `contact_web`, `footer_text`.

### Known gaps in admin (NOT fixed — deliberate, needs a decision)
- **No CSRF tokens** on any admin form, and delete/toggle actions are GET links. A logged-in admin who
  visits a hostile page could be made to delete content. Fixing means converting those links to POST
  forms + a token check in every handler.
- No login rate-limiting / lockout on repeated failed passwords.
- `work_items.sort_order` and `blog_posts.author` have no UI (ventures always sort by an unset column).

## Version control (2026-11-28)
- Pushed to https://github.com/leviGatimu/ibrahim_portoflio (PUBLIC repo, branch `main`).
- SECRETS live only in `includes/db.php` (GITIGNORED, uploaded to the server by hand). `config.php` is
  committed and `require`s it, failing with a clear message if it's missing. New servers/clones: copy
  `includes/db.example.php` to `includes/db.php` and fill in credentials. Never commit db.php.
- Also ignored: `.claude/`, `ibrahim (2).zip` (redundant older copy of the site).
- `reset.php` removed from the repo (commit ff8ba47) and gitignored; kept locally for local recovery.
  It still exists in the first commit's history. STILL TODO: delete it from the live server.
- Credentials are kept OUTSIDE the project in `..\ibrahim2-SECRETS.txt` (never move it into the web root).
- `db.sql`'s admin hash is for "password" (its comment wrongly says admin123).

## Running locally (2026-11-28)
- `C:\xampp\php\php -S 127.0.0.1:8090 -t .` from the project root (port 8000 is taken by another process).
  Serve THIS folder — `C:\xampp\htdocs\ibrahim2` is a separate, diverged copy.
- Start MariaDB from XAMPP first. Local DB `ybeqkcet_ibrahim` + user of the same name mirror production so
  config.php works unchanged; data was copied from the local `ibrahim` DB.
- XAMPP's `mysql.db` grants table was corrupt (Aria checksum) and was repaired; its 6 old rows were
  unrecoverable. Raw backup of the pre-repair files is in the session scratchpad (mysql-systable-backup).

## What remains
- [ ] Client to supply real years for timeline items 3–5 (admin → Timeline; a warning banner on that
      page now lists how many are outstanding).
- [ ] Decide whether to add CSRF protection + POST deletes to admin (see gaps above).
- [ ] media_items table empty; no Speaking & Media page exists yet (add one when content arrives).
- [ ] Optional: settings has no social_linkedin / social_instagram / contact_phone — footer shows them
      automatically once added.

## Recently Completed
- Initial commit + push to GitHub, credentials kept out of the public repo.
- v7 executive-editorial redesign across all 9 public pages, multi-page nav structure.
- utf8mb4 connection fix + trademark repair; removed dead `image_url` column references in blog/post.
