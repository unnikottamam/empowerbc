/**
 * Video Modal — opens a YouTube video in a lightbox modal on play-button click.
 *
 * Key constraint: iframes capture ALL pointer events within their bounds, so the
 * close button must live in a toolbar row ABOVE the iframe — never overlapping it.
 */

const MODAL_ID = 'empower-video-modal';
let   modalEl  = null;

// ── Build modal DOM (once) ────────────────────────────────────────────────────

function getOrCreateModal() {
	if ( modalEl ) return modalEl;

	modalEl = document.createElement( 'div' );
	modalEl.id        = MODAL_ID;
	modalEl.className = 'empower-video-modal';
	modalEl.setAttribute( 'role',       'dialog' );
	modalEl.setAttribute( 'aria-modal', 'true' );
	modalEl.setAttribute( 'aria-label', 'Video player' );
	modalEl.hidden = true;

	// Close button is absolute-positioned ABOVE __frame-wrap (top:-3rem right:0)
	// so it never overlaps the iframe element and always receives pointer events.
	modalEl.innerHTML = `
		<div class="empower-video-modal__backdrop"></div>
		<div class="empower-video-modal__inner">
			<button class="empower-video-modal__close" type="button" aria-label="Close video">
				<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
				  fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
				  stroke-linejoin="round" aria-hidden="true" style="pointer-events:none">
					<line x1="18" y1="6" x2="6" y2="18"/>
					<line x1="6" y1="6" x2="18" y2="18"/>
				</svg>
			</button>
			<div class="empower-video-modal__frame-wrap">
				<iframe
					class="empower-video-modal__iframe"
					frameborder="0"
					allow="autoplay; encrypted-media; fullscreen"
					allowfullscreen
					src=""
					title="YouTube video player"
				></iframe>
			</div>
		</div>
	`;

	document.body.appendChild( modalEl );

	// Direct listeners — more reliable than delegation for modal chrome
	modalEl.querySelector( '.empower-video-modal__backdrop' )
		.addEventListener( 'click', closeModal );

	modalEl.querySelector( '.empower-video-modal__close' )
		.addEventListener( 'click', closeModal );

	return modalEl;
}

// ── Open / Close ──────────────────────────────────────────────────────────────

function openModal( videoId ) {
	const modal  = getOrCreateModal();
	const iframe = modal.querySelector( '.empower-video-modal__iframe' );

	iframe.src = `https://www.youtube.com/embed/${ videoId }?autoplay=1&rel=0&modestbranding=1`;

	modal.hidden = false;
	document.body.style.overflow = 'hidden';
	modal.querySelector( '.empower-video-modal__close' )?.focus();
}

function closeModal() {
	if ( ! modalEl ) return;

	const iframe = modalEl.querySelector( '.empower-video-modal__iframe' );
	if ( iframe ) iframe.src = '';

	modalEl.hidden = true;
	document.body.style.overflow = '';
}

// ── Boot (document listeners registered once only) ────────────────────────────

let booted = false;

function init() {
	if ( booted ) return;
	booted = true;

	document.addEventListener( 'click', ( e ) => {
		const btn = e.target.closest( '.empower-video-play-btn' );
		if ( btn ) {
			const videoId = btn.dataset.videoId;
			if ( videoId ) openModal( videoId );
		}
	} );

	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' && modalEl && ! modalEl.hidden ) closeModal();
	} );
}

document.addEventListener( 'DOMContentLoaded', init );

if ( window.acf ) {
	window.acf.addAction( 'render_block_preview', init );
}
