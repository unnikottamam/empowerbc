/**
 * Lightbox — image zoom modal.
 *
 * Two entry points:
 *  1. `.zoom-img` — any image given this class gets a hover zoom-icon overlay;
 *     clicking opens the lightbox. Use `data-full="<url>"` to specify a
 *     higher-res source; falls back to the img src.
 *  2. `.project-gallery-wrap` — every slide image gets the overlay; clicking
 *     opens the lightbox with prev / next navigation across all slides.
 */

// ── Inline SVG icons ──────────────────────────────────────────────────────────

const SVG_ZOOM = `<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <circle cx="11" cy="11" r="8"/>
  <line x1="21" y1="21" x2="16.65" y2="16.65"/>
  <line x1="11" y1="8" x2="11" y2="14"/>
  <line x1="8" y1="11" x2="14" y2="11"/>
</svg>`;

const SVG_CLOSE = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <line x1="18" y1="6" x2="6" y2="18"/>
  <line x1="6" y1="6" x2="18" y2="18"/>
</svg>`;

const SVG_PREV = `<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <polyline points="15 18 9 12 15 6"/>
</svg>`;

const SVG_NEXT = `<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <polyline points="9 18 15 12 9 6"/>
</svg>`;

// ── State ─────────────────────────────────────────────────────────────────────

let modalEl              = null;
let currentGallery       = [];  // [{ src, alt }]
let currentIndex         = 0;

// ── Modal (singleton) ─────────────────────────────────────────────────────────

function getOrCreateModal() {
	if ( modalEl ) return modalEl;

	modalEl = document.createElement( 'div' );
	modalEl.className = 'empower-lightbox';
	modalEl.setAttribute( 'role',       'dialog' );
	modalEl.setAttribute( 'aria-modal', 'true' );
	modalEl.setAttribute( 'aria-label', 'Image viewer' );
	modalEl.hidden = true;

	modalEl.innerHTML = `
		<div class="empower-lightbox__backdrop"></div>
		<button class="empower-lightbox__close" type="button" aria-label="Close lightbox">${ SVG_CLOSE }</button>
		<button class="empower-lightbox__nav empower-lightbox__prev" type="button" aria-label="Previous image">${ SVG_PREV }</button>
		<button class="empower-lightbox__nav empower-lightbox__next" type="button" aria-label="Next image">${ SVG_NEXT }</button>
		<div class="empower-lightbox__stage">
			<img class="empower-lightbox__img" src="" alt="" draggable="false">
		</div>
		<div class="empower-lightbox__footer">
			<p  class="empower-lightbox__caption"></p>
			<span class="empower-lightbox__counter"></span>
		</div>
	`;

	document.body.appendChild( modalEl );

	modalEl.querySelector( '.empower-lightbox__backdrop' ).addEventListener( 'click', closeLightbox );
	modalEl.querySelector( '.empower-lightbox__close'    ).addEventListener( 'click', closeLightbox );
	modalEl.querySelector( '.empower-lightbox__prev'     ).addEventListener( 'click', showPrev );
	modalEl.querySelector( '.empower-lightbox__next'     ).addEventListener( 'click', showNext );

	return modalEl;
}

// ── Open / close ──────────────────────────────────────────────────────────────

function openLightbox( gallery, index ) {
	const modal   = getOrCreateModal();
	currentGallery = gallery;
	currentIndex   = index;

	renderSlide();

	modal.hidden = false;
	document.body.style.overflow = 'hidden';
	modal.querySelector( '.empower-lightbox__close' ).focus();
}

function closeLightbox() {
	if ( ! modalEl ) return;
	modalEl.hidden = true;
	document.body.style.overflow = '';
	// Blank src so the old image doesn't flash next time
	const img = modalEl.querySelector( '.empower-lightbox__img' );
	if ( img ) img.src = '';
}

// ── Navigation ────────────────────────────────────────────────────────────────

function showPrev() {
	if ( currentGallery.length <= 1 ) return;
	currentIndex = ( currentIndex - 1 + currentGallery.length ) % currentGallery.length;
	renderSlide();
}

function showNext() {
	if ( currentGallery.length <= 1 ) return;
	currentIndex = ( currentIndex + 1 ) % currentGallery.length;
	renderSlide();
}

function renderSlide() {
	const modal   = getOrCreateModal();
	const item    = currentGallery[ currentIndex ];
	const multi   = currentGallery.length > 1;

	const img      = modal.querySelector( '.empower-lightbox__img' );
	const caption  = modal.querySelector( '.empower-lightbox__caption' );
	const counter  = modal.querySelector( '.empower-lightbox__counter' );
	const prevBtn  = modal.querySelector( '.empower-lightbox__prev' );
	const nextBtn  = modal.querySelector( '.empower-lightbox__next' );

	img.src = '';          // force repaint for loading indicator
	img.src = item.src;
	img.alt = item.alt;

	caption.textContent = item.alt;
	caption.hidden      = ! item.alt;

	counter.textContent = multi ? `${ currentIndex + 1 } / ${ currentGallery.length }` : '';
	counter.hidden      = ! multi;

	prevBtn.hidden = ! multi;
	nextBtn.hidden = ! multi;
}

// ── Wrap helper ───────────────────────────────────────────────────────────────

function wrapWithZoomOverlay( img, classes = '' ) {
	const wrap = document.createElement( 'span' );
	wrap.className = ( 'zoom-img-wrap ' + classes ).trim();

	const icon = document.createElement( 'span' );
	icon.className = 'zoom-img-icon';
	icon.setAttribute( 'aria-hidden', 'true' );
	icon.innerHTML = SVG_ZOOM;

	img.parentNode.insertBefore( wrap, img );
	wrap.appendChild( img );
	wrap.appendChild( icon );

	return wrap;
}

// ── Init: standalone .zoom-img images ────────────────────────────────────────

function initZoomImages() {
	document.querySelectorAll( '.zoom-img:not([data-zoom-init])' ).forEach( ( img ) => {
		img.setAttribute( 'data-zoom-init', '1' );

		const wrap = wrapWithZoomOverlay( img );

		wrap.addEventListener( 'click', () => {
			const src = img.dataset.full || img.currentSrc || img.src;
			const alt = img.alt || '';
			openLightbox( [ { src, alt } ], 0 );
		} );
	} );
}

// ── Init: project gallery slides ─────────────────────────────────────────────

function initGalleryZoom() {
	document.querySelectorAll( '.project-gallery-wrap:not([data-gallery-zoom-init])' ).forEach( ( gallery ) => {
		gallery.setAttribute( 'data-gallery-zoom-init', '1' );

		const slides  = Array.from( gallery.querySelectorAll( '.splide__slide' ) );
		const images  = slides.map( ( slide ) => {
			const img = slide.querySelector( 'img' );
			return {
				src: img?.dataset.full || img?.currentSrc || img?.src || '',
				alt: img?.alt || '',
			};
		} );

		slides.forEach( ( slide, index ) => {
			const img = slide.querySelector( 'img' );
			if ( ! img ) return;

			const wrap = wrapWithZoomOverlay( img, 'zoom-img-wrap--fill' );

			wrap.addEventListener( 'click', () => {
				openLightbox( images, index );
			} );
		} );
	} );
}

// ── Boot ──────────────────────────────────────────────────────────────────────

function init() {
	initZoomImages();
	initGalleryZoom();
}

document.addEventListener( 'DOMContentLoaded', init );

document.addEventListener( 'keydown', ( e ) => {
	if ( ! modalEl || modalEl.hidden ) return;
	if ( e.key === 'Escape'      ) closeLightbox();
	if ( e.key === 'ArrowLeft'   ) showPrev();
	if ( e.key === 'ArrowRight'  ) showNext();
} );

if ( window.acf ) {
	window.acf.addAction( 'render_block_preview', init );
}
