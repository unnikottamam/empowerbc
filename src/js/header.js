/**
 * Header scroll behaviour
 *
 * Adds `.is-scrolled` to `#site-header` whenever the page is not at the very
 * top. CSS uses this class to shrink the hanging logo smoothly.
 */
( function () {
	const header = document.getElementById( 'site-header' );
	if ( ! header ) return;

	let ticking = false;

	function update() {
		if ( window.scrollY > 10 ) {
			header.classList.add( 'is-scrolled' );
		} else {
			header.classList.remove( 'is-scrolled' );
		}
		ticking = false;
	}

	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			requestAnimationFrame( update );
			ticking = true;
		}
	}, { passive: true } );

	// Run once on load in case the page is already scrolled (e.g. browser restore).
	update();
} )();
