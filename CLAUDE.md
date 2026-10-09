# CLAUDE.md — empower theme (empowerbc.ca)

Guidance for Claude Code when working in this repository.

## Resume this work
- **Claude Code session ID:** `568f0553-8b2d-49dc-8636-870ca5e135f3`
  Resume with: `claude --resume 568f0553-8b2d-49dc-8636-870ca5e135f3`
- Repo: `git@github.com:unnikottamam/empowerbc.git` (branch `main`). This repo is the **theme only** (`wp-content/themes/empower`).

## What this is
Custom WordPress theme **empower** for **Empower Community Service Society** (empowerbc.ca), a Surrey, BC nonprofit. Underscores (`_s`) base + **Tailwind** (via webpack/PostCSS) + **ACF Pro**. Live host is **Bluehost** (`website_3a1567fc`, SHELL DISABLED — SFTP + wp-admin + Remote MySQL only).

## Local dev
- WP root: `~/sites/empowerbc.ca/site_files` ; served by Apache at `http://empowerbc.test` and `http://localhost:8002`.
- Local DB `empowerbc_local` (user `empower`). Local `wp-config.php` is LOCAL-ONLY (local creds, dynamic `WP_HOME`/`WP_SITEURL` from HTTP_HOST, Redis disabled) — **never deploy wp-config to live.**
- wp-admin: `unni_dev`.

## Build
```bash
npm install
npm run build     # production (minified)
npm run watch     # rebuild on save (watches .php for Tailwind JIT)
```
Compiled `public/css/app.css` + `public/js/app.js` are **committed** (Bluehost can't build). Assets are cache-busted by `filemtime` via `empower_asset_version()` in `functions.php` — so a rebuild auto-busts the browser cache (no hard refresh needed).

## Architecture & conventions
- Two historical style systems; **System A ("org-"** classes + `session.scss`) is canonical. All templates use `get_header('section')`/`get_footer('section')`.
- **Colors:** single source of truth is `src/colors.js` → the Tailwind plugin emits `:root{--color-*}`. `session.scss` `--org-*` vars alias `--color-*`. Don't hardcode brand hex.
- **Icons:** `empower_icon($name, $class, $extra)` (`inc/icons.php`) → `<i data-lucide>` swapped to inline SVG by `src/js/icons.js` `createIcons`. **Only icons imported in `src/js/icons.js` render — add the import before using a new name.** ACF icon-picker choices come from `empower_icon_choices()` which lives in **`inc/blocks.php`** (do NOT redeclare it elsewhere). Per-wrapper SVG sizing is in `src/scss/_icons.scss`.
- Section content is CPT/ACF-options driven (partials in `template-parts/blocks/`); `testimonials.php` is the reference dynamic partial.

## Key modules (`inc/`)
- `custom-post-types.php` — CPTs: `testimonial`, `programs`, `events`(+`event_category`), `team_member`, `faq`, `empower_lead` (private leads), `program_registration` (private).
- `acf-fields.php` — ACF field groups for CPTs (incl. program: tag/content/image/`program_is_weekly`/`program_weekly_day`/`program_weekly_start_time`/`program_weekly_end_time`/`program_registration_enabled`).
- `acf-options.php` — Site Settings options page: social, contact (incl. `grocery_donation_address`), reCAPTCHA keys, footer, and repeaters: `slider_slides`, `impact_stats`, `impact_areas`, `core_values`, `donate_tiers`, `support_cards`, `approach_pillars`.
- `leads.php` — `empower_lead` CPT + `empower_record_lead()` (captures full $POST). Admin list + detail meta box.
- `ajax.php` — form handlers (contact block, generic `empower_submit_form` [contact/mentor/mentee/volunteer/donate], document `empower_request_access`). Each records a lead + emails admin + sends a submitter confirmation.
- `program-registration.php` — `program_registration` CPT, `empower_program_register` AJAX handler, grouped-by-ISO-week admin view. Weekly session date = `empower_weekly_session_date()` (upcoming occurrence of `program_weekly_day`, default Thu); reference `EMP-YYYY-XXXX`; dedup by email OR phone per program (per week for weekly). Spam: nonce + honeypot + per-IP rate-limit + time-trap (`_ts`<3s) + reCAPTCHA v3 (gated on ACF keys).
- `emails.php` — reusable branded HTML email builder (`empower_email_shell`, `empower_email_detail_rows`, `empower_send_html`) used for all submitter confirmations.
- `anti-spam.php` — disables comments/trackbacks sitewide, removes Comments admin menu, etc.

## Gotchas (learned the hard way)
- **Capability trap:** a private CPT must map only PLURAL/primitive caps to `manage_options` and keep `create_posts => do_not_allow`; NEVER map the singular meta caps (`edit_post`/`read_post`/`delete_post`) to an existing primitive cap — it registers that cap as a post meta-cap globally and locks admins out of all Settings. See `empower_lead`/`program_registration`.
- **`empower_icon_choices()` already exists in `inc/blocks.php`** — reuse, don't redeclare (a duplicate fataled the whole site once).
- **ACF `default_value` is not returned by `get_field()` until saved** — apply code fallbacks (e.g. weekday `?: 4`, times `?: '5:00 pm'/'8:00 pm'`).
- `.org-program-badge` and `.org-tag` base styles were originally scoped under a parent; global versions are in `_program-single.scss`.

## Deploy to live (Bluehost, no shell)
1. `npm run build`, commit, push.
2. Zip the theme (exclude `node_modules`/`.git`), SFTP to live, extract over `wp-content/themes/empower` via cPanel File Manager (atomic; back up first).
3. New CMS content/options/media do NOT travel with the theme — run a one-time seeder (see session history: `mu-plugins/empower-seed.php`, guarded, idempotent, imports images from `public/images/`) by loading wp-admin, then delete it.
4. WP Mail SMTP: install + set mailer **Other SMTP** (smtp.gmail.com:587 TLS) + From email + Gmail App Password.
5. Never overwrite live `wp-config.php`.
