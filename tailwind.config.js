/** @type {import('tailwindcss').Config} */

// Single source of truth for all theme colors.
// This file also drives the :root { --color-* } CSS custom properties
// via the plugin below, so _variables.scss does NOT repeat the values.
const colors = require('./src/colors');

module.exports = {
  content: [
    './*.php',
    './**/*.php',
    './src/js/**/*.js',
    './src/scss/**/*.scss',
  ],
  theme: {
    extend: {
      colors,
      fontFamily: {
        sans:  ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        serif: ['Georgia', 'ui-serif', 'serif'],
        mono:  ['ui-monospace', 'SFMono-Regular', 'monospace'],
      },
      borderRadius: {
        DEFAULT: '0.375rem',
        lg:      '0.5rem',
        xl:      '0.75rem',
        '2xl':   '1rem',
      },
    },
  },
  plugins: [
    /**
     * Emit CSS custom properties for every theme color onto :root.
     * SCSS components reference these as var(--color-*) so hex values
     * only ever need changing in src/colors.js.
     */
    function ( { addBase } ) {
      const vars = {};
      Object.entries( colors ).forEach( ( [ key, val ] ) => {
        vars[ `--color-${ key }` ] = val;
      } );
      addBase( { ':root': vars } );
    },
  ],
};
