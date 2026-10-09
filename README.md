# empowerbc

Custom WordPress theme (**empower**) for Empower Community Service Society — empowerbc.ca.

Underscores (`_s`) base + Tailwind CSS (via webpack/PostCSS) + ACF Pro.

## Build

```bash
npm install
npm run build     # production (minified)
npm run watch     # dev rebuild on save
```

Compiled assets are committed under `public/` so the theme renders on hosts without a build step.

## Structure

- `inc/` — theme modules: custom post types, ACF fields & options, AJAX handlers, leads module, anti-spam, shortcodes, etc.
- `template-parts/blocks/` — section partials (CPT/options-driven).
- `src/` — SCSS + JS sources (`src/colors.js` is the single source of truth for brand colors).
