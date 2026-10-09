/**
 * Generic Form Handler — AJAX submission with reCAPTCHA v3 lazy-load
 */

import { loadCaptcha, getCaptchaToken } from './captcha';

// ── Custom Selects ─────────────────────────────────────────────────────────────

function initCustomSelects( form ) {
	const selects = form.querySelectorAll( 'select' );
	selects.forEach( ( select ) => {
		if ( select.dataset.customized ) return;
		select.dataset.customized = 'true';

		const wrapper = document.createElement( 'div' );
		wrapper.className = 'custom-select-wrapper';
		
		const trigger = document.createElement( 'div' );
		trigger.className = 'custom-select-trigger';
		trigger.textContent = select.options[ select.selectedIndex ]?.textContent || 'Select...';
		
		const optionsContainer = document.createElement( 'div' );
		optionsContainer.className = 'custom-options';
		
		[ ...select.options ].forEach( ( option ) => {
			const optEl = document.createElement( 'div' );
			optEl.className = 'custom-option';
			optEl.textContent = option.textContent;
			optEl.dataset.value = option.value;
			
			optEl.addEventListener( 'click', () => {
				select.value = option.value;
				trigger.textContent = option.textContent;
				optionsContainer.classList.remove( 'is-open' );
				trigger.classList.remove( 'is-open' );
				// Trigger change event
				select.dispatchEvent( new Event( 'change' ) );
			} );
			
			optionsContainer.appendChild( optEl );
		} );
		
		trigger.addEventListener( 'click', ( e ) => {
			e.stopPropagation();
			// Close all other selects first
			document.querySelectorAll( '.custom-options.is-open' ).forEach( el => {
				if ( el !== optionsContainer ) {
					el.classList.remove( 'is-open' );
					el.previousSibling.classList.remove( 'is-open' );
				}
			} );
			optionsContainer.classList.toggle( 'is-open' );
			trigger.classList.toggle( 'is-open' );
		} );
		
		document.addEventListener( 'click', () => {
			optionsContainer.classList.remove( 'is-open' );
			trigger.classList.remove( 'is-open' );
		} );
		
		// Hide real select but keep in DOM
		select.style.position = 'absolute';
		select.style.opacity = '0';
		select.style.height = '0';
		select.style.width = '0';
		select.style.overflow = 'hidden';
		
		select.parentNode.insertBefore( wrapper, select );
		wrapper.appendChild( trigger );
		wrapper.appendChild( optionsContainer );
		wrapper.appendChild( select ); // Move select inside wrapper for layout
	} );
}

// ── Field validation ───────────────────────────────────────────────────────────

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const TEL_RE   = /^[\d\s()+\-.]{7,25}$/;

function getLabelText( field ) {
	const label = field.closest( '.org-form-group' )?.querySelector( 'label' );
	if ( ! label ) return field.placeholder || 'This field';
	return label.childNodes[ 0 ]?.textContent?.trim() || 'This field';
}

function getError( field ) {
	const value    = field.value.trim();
	const required = field.hasAttribute( 'required' );
	const type     = field.type;
	const label    = getLabelText( field );

	if ( required && ! value ) {
		return `${ label } is required.`;
	}
	if ( type === 'email' && value && ! EMAIL_RE.test( value ) ) {
		return 'Please enter a valid email address.';
	}
	if ( type === 'tel' && value && ! TEL_RE.test( value ) ) {
		return 'Please enter a valid phone number.';
	}
	return '';
}

function showFieldError( field, message ) {
	const wrap = field.closest( '.org-form-group' );
	if ( ! wrap ) return;

	let errEl = wrap.querySelector( '.cf-field-error' );
	if ( ! errEl ) {
		errEl           = document.createElement( 'p' );
		errEl.className = 'cf-field-error';
		errEl.setAttribute( 'aria-live', 'polite' );
		wrap.appendChild( errEl );
	}

	errEl.textContent = message;
	field.classList.toggle( 'is-invalid', !! message );
	field.setAttribute( 'aria-invalid', message ? 'true' : 'false' );
	
	// Also toggle class on custom trigger if it exists
	const trigger = wrap.querySelector( '.custom-select-trigger' );
	if ( trigger ) {
		trigger.classList.toggle( 'is-invalid', !! message );
	}
}

function validateForm( form ) {
	const fields = [ ...form.querySelectorAll( 'input[required], textarea[required], select[required]' ) ];
	let valid = true;
	let firstInvalid = null;

	fields.forEach( ( field ) => {
		const err = getError( field );
		showFieldError( field, err );
		if ( err ) {
			valid = false;
			if ( ! firstInvalid ) firstInvalid = field;
		}
	} );

	// Radio groups check
	const radioGroups = [ ...new Set( [ ...form.querySelectorAll( 'input[type="radio"][required]' ) ].map( r => r.name ) ) ];
	radioGroups.forEach( name => {
		const radios = form.querySelectorAll( `input[name="${name}"]` );
		const checked = [ ...radios ].some( r => r.checked );
		const wrap = radios[0].closest( '.org-form-group' );
		if ( ! checked ) {
			valid = false;
			if ( wrap ) {
				let errEl = wrap.querySelector( '.cf-field-error' );
				if ( ! errEl ) {
					errEl = document.createElement( 'p' );
					errEl.className = 'cf-field-error';
					wrap.appendChild( errEl );
				}
				errEl.textContent = 'Please select an option.';
			}
		} else {
			if ( wrap ) {
				const errEl = wrap.querySelector( '.cf-field-error' );
				if ( errEl ) errEl.textContent = '';
			}
		}
	} );

	if ( firstInvalid ) firstInvalid.focus();
	return valid;
}

// ── Result alert ──────────────────────────────────────────────────────────────

const SVG_SUCCESS = `<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
  fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
  aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>`;

const SVG_ERROR = `<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
  fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
  aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/></svg>`;

function showAlert( form, type, message ) {
	let alertEl = form.querySelector( '.cf-alert' );
	if ( ! alertEl ) {
		alertEl           = document.createElement( 'div' );
		alertEl.className = 'cf-alert';
		alertEl.setAttribute( 'role', 'alert' );
		alertEl.setAttribute( 'aria-live', 'assertive' );
		form.insertBefore( alertEl, form.firstChild );
	}

	alertEl.className = `cf-alert cf-alert--${type}`;
	alertEl.innerHTML = `<span class="cf-alert__icon">${ type === 'success' ? SVG_SUCCESS : SVG_ERROR }</span>
	<span class="cf-alert__text">${ message }</span>`;
	alertEl.hidden        = false;
	alertEl.scrollIntoView( { behavior: 'smooth', block: 'nearest' } );
}

function hideAlert( form ) {
	const alertEl = form.querySelector( '.cf-alert' );
	if ( alertEl ) alertEl.hidden = true;
}

// ── Submit handler ────────────────────────────────────────────────────────────

async function handleSubmit( e ) {
	e.preventDefault();
	const form   = e.currentTarget;
	const btn    = form.querySelector( 'button[type="submit"]' );

	hideAlert( form );

	if ( ! validateForm( form ) ) return;

	btn.disabled    = true;
	const origText  = btn.innerHTML;
	btn.innerHTML   = 'Sending…';

	try {
		const token = await getCaptchaToken( 'form_submission' );
		const data = new FormData( form );
		if ( token ) {
			data.append( 'recaptcha_token', token );
		}

		const res  = await fetch( window.empowerData.ajaxUrl, { method: 'POST', body: data } );
		const json = await res.json();

		if ( json.success ) {
			showAlert( form, 'success', json.data?.message || 'Submitted successfully.' );
			form.reset();
			// Reset custom selects
			form.querySelectorAll( '.custom-select-trigger' ).forEach( trigger => {
				const select = trigger.parentNode.querySelector( 'select' );
				trigger.textContent = select.options[ select.selectedIndex ]?.textContent || 'Select...';
			} );
			form.querySelectorAll( '.is-invalid' ).forEach( ( f ) => f.classList.remove( 'is-invalid' ) );
			form.querySelectorAll( '.cf-field-error' ).forEach( ( el ) => ( el.textContent = '' ) );
		} else {
			showAlert( form, 'error', json.data?.message || 'Something went wrong. Please try again.' );
		}
	} catch {
		showAlert( form, 'error', 'A network error occurred. Please check your connection and try again.' );
	} finally {
		btn.disabled  = false;
		btn.innerHTML = origText;
	}
}

// ── Boot ──────────────────────────────────────────────────────────────────────

document.querySelectorAll( '.org-ajax-form' ).forEach( ( form ) => {
	form.setAttribute( 'novalidate', 'true' );
	
	// Initialize custom selects
	initCustomSelects( form );

	[ 'focusin', 'input' ].forEach( ( evt ) =>
		form.addEventListener( evt, () => loadCaptcha(), { once: true, passive: true } )
	);

	form.addEventListener( 'input', ( e ) => {
		if ( e.target.matches( 'input, textarea, select' ) ) {
			const err = getError( e.target );
			showFieldError( e.target, err );
		}
	} );

	form.addEventListener( 'submit', handleSubmit );
} );
