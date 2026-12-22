/**
 * Lightbox opt-in forms.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce
 */
( function () {
	'use strict';

	var open = null;
	var lastFocus = null;

	function cookie( name ) {
		return document.cookie.split( '; ' ).some( function ( c ) {
			return 0 === c.indexOf( name + '=' );
		} );
	}

	// 0 days: until the browser is closed.
	function setCookie( name, days ) {
		var expires = days > 0 ? '; expires=' + new Date( Date.now() + days * 864e5 ).toUTCString() : '';
		document.cookie = name + '=1' + expires + '; path=/; SameSite=Lax';
	}

	function show( popup, manual ) {
		var id = popup.getAttribute( 'data-form' );
		if ( open || ( ! manual && ( cookie( 'wps_optin_done_' + id ) || cookie( 'wps_optin_seen_' + id ) ) ) ) {
			return;
		}
		open = popup;
		lastFocus = document.activeElement;
		popup.hidden = false;
		document.documentElement.classList.add( 'wps-optin-popup-open' );
		// Next frame so the open animation runs.
		window.requestAnimationFrame( function () {
			popup.classList.add( 'is-open' );
		} );
		var again = parseInt( popup.getAttribute( 'data-again' ), 10 );
		if ( ! manual ) {
			setCookie( 'wps_optin_seen_' + id, again > 0 ? again : 0 );
		}
		var field = popup.querySelector( 'input[type="email"], input[type="text"]:not([name="wps_hp"])' );
		window.setTimeout( function () {
			( field || popup.querySelector( '.wps-optin-popup__close' ) ).focus();
		}, 50 );
	}

	function hide() {
		if ( ! open ) {
			return;
		}
		var popup = open;
		open = null;
		popup.classList.remove( 'is-open' );
		document.documentElement.classList.remove( 'wps-optin-popup-open' );
		popup.hidden = true;
		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus();
		}
	}

	function arm( popup ) {
		if ( '1' !== popup.getAttribute( 'data-auto' ) ) {
			return;
		}
		var trigger = popup.getAttribute( 'data-trigger' );
		if ( 'exit' === trigger ) {
			if ( window.matchMedia && window.matchMedia( '(hover: none)' ).matches ) {
				// No mouse on touch screens: scrolling back up ( towards the address bar ) counts as leaving.
				var lowest = 0;
				var onScrollBack = function () {
					lowest = Math.max( lowest, window.scrollY );
					if ( lowest - window.scrollY >= window.innerHeight / 2 ) {
						window.removeEventListener( 'scroll', onScrollBack );
						show( popup );
					}
				};
				window.addEventListener( 'scroll', onScrollBack, { passive: true } );
				return;
			}
			var onLeave = function ( e ) {
				if ( e.clientY <= 0 ) {
					document.removeEventListener( 'mouseout', onLeave );
					show( popup );
				}
			};
			document.addEventListener( 'mouseout', onLeave );
		} else if ( 'scroll' === trigger ) {
			var target = parseInt( popup.getAttribute( 'data-scroll' ), 10 ) / 100;
			var onScroll = function () {
				var max = document.documentElement.scrollHeight - window.innerHeight;
				if ( max <= 0 || window.scrollY / max >= target ) {
					window.removeEventListener( 'scroll', onScroll );
					show( popup );
				}
			};
			window.addEventListener( 'scroll', onScroll, { passive: true } );
		} else {
			window.setTimeout( function () {
				show( popup );
			}, parseInt( popup.getAttribute( 'data-delay' ), 10 ) * 1000 );
		}
	}

	function init() {
		var popups = document.querySelectorAll( '.wps-optin-popup' );
		if ( ! popups.length ) {
			return;
		}
		popups.forEach( function ( popup ) {
			// Popups live at the end of the body, out of theme wrappers.
			document.body.appendChild( popup );
			arm( popup );
			popup.addEventListener( 'wps-optin-done', function ( e ) {
				setCookie( 'wps_optin_done_' + popup.getAttribute( 'data-form' ), 365 );
				if ( ! ( e.detail && e.detail.redirect ) && ! ( e.detail && e.detail.coupon ) ) {
					window.setTimeout( hide, 4000 );
				}
			} );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( '[data-wps-close]' ) ) {
				e.preventDefault();
				return hide();
			}
			var opener = e.target.closest( '[data-wps-optin], a[href^="#wps-optin-"]' );
			if ( ! opener ) {
				return;
			}
			var id = opener.getAttribute( 'data-wps-optin' ) || opener.getAttribute( 'href' ).replace( '#wps-optin-', '' );
			var popup = document.getElementById( 'wps-optin-popup-' + id );
			if ( popup ) {
				e.preventDefault();
				show( popup, true );
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( ! open ) {
				return;
			}
			if ( 'Escape' === e.key ) {
				return hide();
			}
			// Keep keyboard focus inside the dialog.
			if ( 'Tab' === e.key ) {
				var items = Array.prototype.filter.call( open.querySelectorAll( 'button, input, a[href], select, textarea' ), function ( el ) {
					return ! el.disabled && el.offsetParent !== null && 'wps_hp' !== el.name;
				} );
				if ( ! items.length ) {
					return;
				}
				var first = items[ 0 ];
				var last = items[ items.length - 1 ];
				if ( e.shiftKey && document.activeElement === first ) {
					e.preventDefault();
					last.focus();
				} else if ( ! e.shiftKey && document.activeElement === last ) {
					e.preventDefault();
					first.focus();
				}
			}
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
