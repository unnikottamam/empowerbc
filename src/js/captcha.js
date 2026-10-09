/**
 * reCAPTCHA v3 — shared lazy-loader used by all forms.
 *
 * Exported so any module can trigger the load and request a token
 * without double-injecting the script.
 */

const SITE_KEY = ( window.empowerData && window.empowerData.recaptchaSiteKey ) || '';

let captchaState = 'idle'; // idle | loading | ready

export function loadCaptcha() {
	if ( captchaState !== 'idle' || ! SITE_KEY ) return;
	captchaState = 'loading';

	const script    = document.createElement( 'script' );
	script.src      = `https://www.google.com/recaptcha/api.js?render=${ SITE_KEY }`;
	script.async    = true;
	script.id       = 'empower-recaptcha-js';
	script.onload   = () => { captchaState = 'ready'; };
	script.onerror  = () => { captchaState = 'idle'; };
	document.head.appendChild( script );
}

/**
 * Returns a Promise that resolves to a reCAPTCHA token string,
 * or an empty string if the captcha is not loaded / configured.
 *
 * @param {string} action  reCAPTCHA action label (appears in the dashboard).
 */
export function getCaptchaToken( action = 'form_submit' ) {
	if ( ! SITE_KEY || typeof window.grecaptcha === 'undefined' ) {
		return Promise.resolve( '' );
	}
	return new Promise( ( resolve ) => {
		window.grecaptcha.ready( () => {
			window.grecaptcha
				.execute( SITE_KEY, { action } )
				.then( resolve )
				.catch( () => resolve( '' ) );
		} );
	} );
}
