/**
 * Empower Theme — Color Palette
 *
 * SINGLE SOURCE OF TRUTH for all theme colors.
 *
 * Consumed by:
 *  • tailwind.config.js   — generates Tailwind utility classes
 *  • tailwind.config.js   — plugin emits :root { --color-* } CSS custom properties
 *
 * WCAG contrast ratios (against white #FFFFFF) are noted for each color.
 * AA requires ≥ 4.5:1 for normal text, ≥ 3:1 for large text / UI components.
 * AAA requires ≥ 7:1.
 *
 * Rule of thumb:
 *  - Use the base color for decorative UI (borders, icons, accents).
 *  - Use the *-dark variant for text on light backgrounds.
 *  - Use the *-light variant as a tinted background.
 */

module.exports = {
  // ── Brand: Primary (Green/Teal) ─────────────────────────────
  primary:         '#0A7C71',
  'primary-dark':  '#07334A',
  'primary-light': '#0A7C71',

  // ── Brand: Secondary (Light Blue) ─────────────────────────
  secondary:       '#0B91D1',
  'secondary-dark': '#07334A',
  'secondary-light': '#0B91D1',

  // ── Brand: Accent (Orange/Yellow) ──────────────────────────────
  accent:          '#F39B2E',
  'accent-dark':   '#07334A',
  'accent-light':  '#F39B2E',

  // ── Semantic ──────────────────────
  success:         '#0A7C71',
  'success-dark':  '#07334A',
  'success-light': '#0A7C71',

  danger:          '#F39B2E',
  'danger-dark':   '#07334A',
  'danger-light':  '#F39B2E',

  warning:         '#F39B2E',
  'warning-dark':  '#07334A',
  'warning-light': '#F39B2E',

  info:            '#0B91D1',
  'info-dark':     '#07334A',
  'info-light':    '#0B91D1',

  // ── Neutrals ────────────────────────────────────────────────
  light:           '#ffffff',
  'light-dark':    '#0B91D1',
  dark:            '#07334A',
  'dark-light':    '#0B91D1',
  muted:           '#0B91D1',
  'muted-dark':    '#07334A',
};
