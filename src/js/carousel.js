/**
 * Banner Carousel — Splide.js initialisation
 *
 * Runs on DOMContentLoaded (front-end) and on ACF block preview renders
 * (block editor). The `.is-initialized` guard prevents double-mounting.
 */

import Splide from '@splidejs/splide';

/**
 * Mount every un-initialised .empower-carousel element on the page.
 */
function initCarousels() {
  document.querySelectorAll( '.empower-carousel:not(.is-initialized)' ).forEach( ( el ) => {
    const autoplay    = el.dataset.autoplay === 'true';
    const interval    = parseInt( el.dataset.interval, 10 ) || 5000;
    const showArrows  = el.dataset.arrows !== 'false';
    const showDots    = el.dataset.dots   !== 'false';
    const perPage     = parseInt( el.dataset.perPage, 10 ) || 1;
    const gap         = el.dataset.gap || '2rem';
    const focus       = el.dataset.focus || 0;

    new Splide( el, {
      type        : 'loop',
      focus       : focus,
      trimSpace   : focus === 'center' ? false : true,
      autoplay    : autoplay,
      interval    : interval,
      pauseOnHover: true,
      arrows      : showArrows,
      pagination  : showDots,
      speed       : 600,
      easing      : 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
      perPage     : perPage,
      perMove     : 1,
      gap         : gap,
      breakpoints : {
        1024: {
          perPage: perPage > 1 ? 2 : 1,
          gap: '1.5rem',
        },
        768: {
          perPage: 1,
          gap: '1rem',
        },
      },
      // Let CSS (align-items:stretch on the list) control height — do not
      // let Splide override it with a calculated fixedHeight.
      heightRatio : 0,
    } ).mount();

    el.classList.add( 'is-initialized' );
  } );
}

// Front-end boot
document.addEventListener( 'DOMContentLoaded', initCarousels );

// Block editor: re-run after every ACF block preview render
if ( typeof window !== 'undefined' && window.acf ) {
  window.acf.addAction( 'render_block_preview', initCarousels );
}
