/**
 * Parallax effect for background images.
 */
function initParallax() {
  const elements = document.querySelectorAll( '.org-parallax-bg' );
  if ( elements.length === 0 ) return;

  window.addEventListener( 'scroll', function() {
    const scrolled = window.pageYOffset;
    elements.forEach( el => {
      // Move the background slower than the scroll
      el.style.backgroundPositionY = `calc(50% + ${scrolled * 0.3}px)`;
    } );
  } );
}

document.addEventListener( 'DOMContentLoaded', initParallax );

// Support for block editor preview if needed
if ( typeof window !== 'undefined' && window.acf ) {
  window.acf.addAction( 'render_block_preview', initParallax );
}
