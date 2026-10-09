/**
 * Document Library — per-block search filter + request-access modal with AJAX submission.
 *
 * Supports multiple Document Library blocks on the same page.
 * Each block's search is scoped to its own .doc-list.
 * The request-access modal is a page-level singleton.
 */

import { loadCaptcha, getCaptchaToken } from './captcha';

// ── Per-block search initialisation ──────────────────────────────────────────
// NOTE: We use style.display instead of element.hidden because .doc-item is
// in @layer components which overrides Tailwind's base [hidden]{display:none}.

function initDocumentLibraryBlocks() {
	document.querySelectorAll( '.empower-document-library:not([data-dl-init])' ).forEach( ( block ) => {
		block.setAttribute( 'data-dl-init', '1' );

		const list      = block.querySelector( '.doc-list' );
		const search    = block.querySelector( '.doc-search-input' );
		const noResults = block.querySelector( '.doc-no-results-msg' );

		if ( ! list || ! search ) return;

		const items = Array.from( list.querySelectorAll( '.doc-item' ) );

		search.addEventListener( 'input', () => {
			const q       = search.value.toLowerCase().trim();
			let   visible = 0;

			items.forEach( ( item ) => {
				const title   = ( item.querySelector( '.doc-item-title' )?.textContent   || '' ).toLowerCase();
				const summary = ( item.querySelector( '.doc-item-summary' )?.textContent || '' ).toLowerCase();
				const match   = ! q || title.includes( q ) || summary.includes( q );
				item.style.display = match ? '' : 'none';
				if ( match ) visible++;
			} );

			if ( noResults ) {
				noResults.style.display = ( visible === 0 && q ) ? '' : 'none';
			}
		} );
	} );
}

// ── Request Access Modal — singleton ─────────────────────────────────────────

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

const SVG_SUCCESS = `<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
  fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
  aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>`;

const SVG_ERROR = `<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
  fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
  aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/></svg>`;

let modalReady = false;

function initDocRequestModal() {
	if ( modalReady ) return;

	const modal = document.getElementById( 'doc-request-modal' );
	if ( ! modal ) return;

	modalReady = true;

	const form        = document.getElementById( 'doc-request-form' );
	const backdrop    = modal.querySelector( '.doc-modal-backdrop' );
	const closeBtn    = modal.querySelector( '.doc-modal-close' );
	const cancelBtn   = modal.querySelector( '.doc-modal-cancel' );
	const submitBtn   = modal.querySelector( '.doc-request-submit' );

	const docIdInput    = form?.querySelector( '[name="doc_id"]' );
	const docTitleInput = form?.querySelector( '[name="doc_title"]' );

	// ── Open / close ─────────────────────────────────────────────────────────

	function openModal( title, docId ) {
		if ( docIdInput )   docIdInput.value        = docId || '';
		if ( docTitleInput ) docTitleInput.value    = title || '';

		if ( form ) {
			form.reset();
			// Re-apply hidden field values (form.reset() clears them)
			if ( docIdInput )    docIdInput.value    = docId || '';
			if ( docTitleInput ) docTitleInput.value = title || '';
			// Clear any leftover validation state
			form.querySelectorAll( '.cf-field-error' ).forEach( ( el ) => ( el.textContent = '' ) );
			form.querySelectorAll( '.is-invalid' ).forEach( ( f ) => f.classList.remove( 'is-invalid' ) );
			hideAlert();
		}

		modal.hidden = false;
		document.body.style.overflow = 'hidden';
		// Focus first real input — skip hidden and off-screen honeypot (tabindex=-1)
		modal.querySelector( 'input:not([type="hidden"]):not([tabindex="-1"])' )?.focus();

		// Trigger reCAPTCHA load now that user has shown intent
		loadCaptcha();
	}

	function closeModal() {
		modal.hidden = true;
		document.body.style.overflow = '';
	}

	// ── Alert helpers ─────────────────────────────────────────────────────────

	function showAlert( type, message ) {
		let alertEl = form?.querySelector( '.cf-alert' );
		if ( ! alertEl ) {
			alertEl = document.createElement( 'div' );
			alertEl.className = 'cf-alert';
			alertEl.setAttribute( 'role', 'alert' );
			alertEl.setAttribute( 'aria-live', 'assertive' );
			const footer = form?.querySelector( '.doc-modal-footer' );
			footer ? form.insertBefore( alertEl, footer ) : form?.appendChild( alertEl );
		}
		alertEl.className = `cf-alert cf-alert--${ type }`;
		alertEl.innerHTML = `<span class="cf-alert__icon">${ type === 'success' ? SVG_SUCCESS : SVG_ERROR }</span>
<span class="cf-alert__text">${ message }</span>`;
		alertEl.hidden = false;
	}

	function hideAlert() {
		const alertEl = form?.querySelector( '.cf-alert' );
		if ( alertEl ) alertEl.hidden = true;
	}

	// ── Field validation ──────────────────────────────────────────────────────

	function showFieldError( field, message ) {
		const wrap = field.closest( '.contact-form-field' );
		if ( ! wrap ) return;
		let errEl = wrap.querySelector( '.cf-field-error' );
		if ( ! errEl ) {
			errEl = document.createElement( 'p' );
			errEl.className = 'cf-field-error';
			errEl.setAttribute( 'aria-live', 'polite' );
			wrap.appendChild( errEl );
		}
		errEl.textContent = message;
		field.classList.toggle( 'is-invalid', !! message );
		field.setAttribute( 'aria-invalid', message ? 'true' : 'false' );
	}

	function getFieldError( field ) {
		const value = field.value.trim();
		const label = field.closest( '.contact-form-field' )?.querySelector( '.form-label' );
		const name  = label?.childNodes[ 0 ]?.textContent?.trim() || 'This field';

		if ( field.hasAttribute( 'required' ) && ! value ) {
			return `${ name } is required.`;
		}
		if ( field.type === 'email' && value && ! EMAIL_RE.test( value ) ) {
			return 'Please enter a valid email address.';
		}
		if ( field.tagName === 'TEXTAREA' && field.hasAttribute( 'minlength' ) && value ) {
			const min = parseInt( field.getAttribute( 'minlength' ), 10 );
			if ( value.length < min ) {
				return `Please provide at least ${ min } characters — a little more detail helps us process your request faster.`;
			}
		}
		return '';
	}

	function validateForm() {
		let valid           = true;
		let firstErrEl      = null;

		form.querySelectorAll( 'input[required], textarea[required]' ).forEach( ( field ) => {
			const err = getFieldError( field );
			showFieldError( field, err );
			if ( err ) {
				valid = false;
				if ( ! firstErrEl ) {
					// Point to the error <p> so we can scroll it into view.
					firstErrEl = field.closest( '.contact-form-field' )
						?.querySelector( '.cf-field-error' );
				}
			}
		} );

		if ( firstErrEl ) {
			// Scroll the modal panel so the first error is visible, then focus its field.
			const panel = modal.querySelector( '.doc-modal-panel' );
			if ( panel ) panel.scrollTop = 0;
			firstErrEl.scrollIntoView( { block: 'nearest', behavior: 'smooth' } );
		}
		return valid;
	}

	// ── Event listeners ───────────────────────────────────────────────────────

	// Delegated click — catches buttons anywhere on the page.
	document.addEventListener( 'click', ( e ) => {
		const btn = e.target.closest( '.doc-request-btn' );
		if ( btn ) openModal( btn.dataset.docTitle || 'this document', btn.dataset.docId || '' );
	} );

	// Modal only closes via explicit close/cancel buttons — NOT backdrop click or Escape.
	closeBtn?.addEventListener( 'click', closeModal );
	cancelBtn?.addEventListener( 'click', closeModal );

	// Live validation as user types
	form?.addEventListener( 'input', ( e ) => {
		if ( e.target.matches( 'input[required], textarea[required]' ) ) {
			showFieldError( e.target, getFieldError( e.target ) );
		}
	} );

	// ── AJAX submit ───────────────────────────────────────────────────────────

	form?.addEventListener( 'submit', async ( e ) => {
		e.preventDefault();

		hideAlert();
		if ( ! validateForm() ) return;

		// Disable submit while in-flight
		const origLabel = submitBtn?.innerHTML;
		if ( submitBtn ) {
			submitBtn.disabled = true;
			submitBtn.innerHTML = '<span class="cf-spinner" aria-hidden="true"></span> Sending…';
		}

		try {
			const token = await getCaptchaToken( 'request_access' );
			const data  = new FormData( form );
			data.append( 'action',          'empower_request_access' );
			data.append( 'nonce',           window.empowerData?.requestAccessNonce || '' );
			data.append( 'recaptcha_token', token );

			const res  = await fetch( window.empowerData.ajaxUrl, { method: 'POST', body: data } );
			const json = await res.json();

			if ( json.success ) {
				showAlert( 'success', json.data?.message || 'Your request has been submitted. We will be in touch soon.' );
				form.reset();
				form.querySelectorAll( '.is-invalid' ).forEach( ( f ) => f.classList.remove( 'is-invalid' ) );
				form.querySelectorAll( '.cf-field-error' ).forEach( ( el ) => ( el.textContent = '' ) );
				// Auto-close after the user has a moment to read the message
				setTimeout( closeModal, 2800 );
			} else {
				const fieldErrors = json.data?.field_errors || {};
				Object.entries( fieldErrors ).forEach( ( [ name, msg ] ) => {
					const field = form.querySelector( `[name="${ name }"]` );
					if ( field ) showFieldError( field, msg );
				} );
				showAlert( 'error', json.data?.message || 'Something went wrong. Please try again.' );
			}
		} catch {
			showAlert( 'error', 'A network error occurred. Please check your connection and try again.' );
		} finally {
			if ( submitBtn ) {
				submitBtn.disabled = false;
				submitBtn.innerHTML = origLabel;
			}
		}
	} );
}

// ── Boot ──────────────────────────────────────────────────────────────────────

function init() {
	initDocumentLibraryBlocks();
	initDocRequestModal();
}

document.addEventListener( 'DOMContentLoaded', init );

// Re-run when ACF re-renders a block preview in the editor.
if ( window.acf ) {
	window.acf.addAction( 'render_block_preview', init );
}
