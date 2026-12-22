/**
 * Opt-in forms: submit without leaving the page.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce
 */
( function () {
	'use strict';

	var cfg = window.wpsUboOptin || {};

	function message( form, text, ok ) {
		var el = form.querySelector( '.wps-optin__message' );
		el.textContent = text;
		el.className = 'wps-optin__message' + ( ok ? ' is-success' : ' is-error' );
	}

	function init( form ) {
		if ( form.dataset.wpsReady ) {
			return;
		}
		form.dataset.wpsReady = '1';
		form.querySelector( '[name="source_url"]' ).value = window.location.href.split( '#' )[ 0 ];
		// A fixed field clears its error.
		[ 'input', 'change' ].forEach( function ( type ) {
			form.addEventListener( type, function () {
				var el = form.querySelector( '.wps-optin__message.is-error' );
				if ( el ) {
					el.textContent = '';
					el.className = 'wps-optin__message';
				}
			} );
		} );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var email = form.querySelector( '[name="email"]' );
			var consent = form.querySelector( '[name="consent"]' );
			if ( ! email.value || ! email.checkValidity() ) {
				email.focus();
				return message( form, email.validationMessage || cfg.error, false );
			}
			if ( consent && ! consent.checked ) {
				consent.focus();
				return message( form, consent.validationMessage || cfg.error, false );
			}
			var button = form.querySelector( '.wps-optin__button' );
			var label = button.textContent;
			var data = new FormData( form );
			data.set( 'action', cfg.action );
			button.disabled = true;
			button.textContent = cfg.sending;

			fetch( cfg.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' } )
				.then( function ( r ) {
					return r.json();
				} )
				.then( function ( res ) {
					if ( ! res || ! res.success ) {
						throw new Error( res && res.data && res.data.message ? res.data.message : cfg.error );
					}
					if ( res.data.redirect ) {
						// Before leaving, so a popup can remember the sign-up.
						form.dispatchEvent( new CustomEvent( 'wps-optin-done', { bubbles: true, detail: res.data } ) );
						window.location.href = res.data.redirect;
						return;
					}
					form.classList.add( 'is-done' );
					message( form, res.data.message, true );
					if ( res.data.coupon ) {
						var code = document.createElement( 'p' );
						code.className = 'wps-optin__coupon';
						code.textContent = cfg.couponText.replace( '%s', res.data.coupon );
						form.appendChild( code );
					}
					form.dispatchEvent( new CustomEvent( 'wps-optin-done', { bubbles: true, detail: res.data } ) );
				} )
				.catch( function ( err ) {
					message( form, err.message || cfg.error, false );
				} )
				.then( function () {
					button.disabled = false;
					button.textContent = label;
				} );
		} );
	}

	function scan( root ) {
		( root || document ).querySelectorAll( '.wps-optin__form' ).forEach( init );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			scan();
		} );
	} else {
		scan();
	}
	// Forms added later ( popups ) can call this.
	window.wpsUboOptinInit = scan;
}() );
