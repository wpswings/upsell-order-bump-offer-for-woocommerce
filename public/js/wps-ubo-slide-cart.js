/**
 * Slide cart (WPS-8842).
 * The drawer body is a WooCommerce cart fragment (div.wps-ubo-sc__body): classic AJAX add-to-cart
 * and wc-cart-fragments keep it current; block add-to-cart triggers a refresh.
 */
( function ( $ ) {
	'use strict';

	var cfg = window.wpsUboSlideCart;
	var $root = $( '.wps-ubo-sc' ).first();
	if ( ! cfg || ! $root.length ) {
		return;
	}
	var $drawer  = $root.find( '.wps-ubo-sc__drawer' );
	var $overlay = $root.find( '.wps-ubo-sc__overlay' );
	var $toggle  = $root.find( '.wps-ubo-sc__toggle' );
	var lastFocus = null;
	var busy = false;
	var queue = [];
	var pending = {};
	var messages = [];
	var goTo = '';

	function endpoint( name ) {
		return cfg.ajaxUrl.replace( '%%endpoint%%', name );
	}

	function isOpen() {
		return $root.hasClass( 'is-open' );
	}

	function open() {
		if ( isOpen() ) {
			return;
		}
		lastFocus = document.activeElement;
		$overlay.prop( 'hidden', false );
		$root.addClass( 'is-open' );
		$drawer.attr( 'aria-hidden', 'false' );
		$toggle.attr( 'aria-expanded', 'true' );
		$( 'html' ).addClass( 'wps-ubo-sc-locked' );
		window.setTimeout( function () {
			$drawer.trigger( 'focus' );
		}, 50 );
	}

	function close() {
		if ( ! isOpen() ) {
			return;
		}
		flush();
		$root.removeClass( 'is-open' );
		$drawer.attr( 'aria-hidden', 'true' );
		$toggle.attr( 'aria-expanded', 'false' );
		$( 'html' ).removeClass( 'wps-ubo-sc-locked' );
		window.setTimeout( function () {
			$overlay.prop( 'hidden', true );
		}, 250 );
		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus();
		}
	}

	function line( key ) {
		return $root.find( '.wps-ubo-sc__item' ).filter( function () {
			return this.getAttribute( 'data-key' ) === key;
		} );
	}

	// The focused control in the drawer body, described so it can be found again in new markup.
	function focusedControl() {
		var $el = $( document.activeElement );
		if ( ! $el.closest( $root.find( '.wps-ubo-sc__body' ) ).length ) {
			return null;
		}
		var selector = $el[ 0 ].tagName.toLowerCase();
		if ( $el[ 0 ].id ) {
			selector += '#' + $el[ 0 ].id;
		} else if ( $el.is( '.wps-ubo-sc__step' ) ) {
			selector += '[data-step="' + $el.attr( 'data-step' ) + '"]';
		} else if ( $el.is( '[class*="wps-ubo-sc__"]' ) ) {
			selector += '.' + $el.attr( 'class' ).match( /wps-ubo-sc__[\w-]+/ )[ 0 ];
		}
		return { key: $el.closest( '.wps-ubo-sc__item' ).attr( 'data-key' ), selector: selector };
	}

	function restoreFocus( control ) {
		if ( ! control || ! isOpen() ) {
			return;
		}
		var $target = ( control.key ? line( control.key ) : $root.find( '.wps-ubo-sc__body' ) ).find( control.selector ).first();
		( $target.length ? $target : $drawer )[ 0 ].focus( { preventScroll: true } );
	}

	function applyFragments( data ) {
		if ( data && data.fragments ) {
			var control = focusedControl();
			var scroll = $root.find( '.wps-ubo-sc__body' ).scrollTop();
			$.each( data.fragments, function ( selector, html ) {
				$( selector ).replaceWith( html );
			} );
			// Keep changes that are not saved yet on screen.
			$.each( queue, function ( i, job ) {
				if ( 'wps_ubo_sc_qty' === job.action ) {
					line( job.data.key ).find( '.wps-ubo-sc__qty input' ).val( job.data.qty );
				}
			} );
			$.each( pending, function ( key, change ) {
				line( key ).find( '.wps-ubo-sc__qty input' ).val( change.qty );
			} );
			$root.find( '.wps-ubo-sc__body' ).scrollTop( scroll );
			restoreFocus( control );
			// Let the theme's mini cart / other plugins know.
			$( document.body ).trigger( 'wc_fragments_refreshed' );
		}
	}

	function notice( text ) {
		var $body = $root.find( '.wps-ubo-sc__body' );
		$body.find( '.wps-ubo-sc__notice' ).remove();
		if ( text ) {
			$body.prepend( $( '<p class="wps-ubo-sc__notice" role="alert"></p>' ).text( text ) );
		}
	}

	function nonce() {
		return $root.find( '.wps-ubo-sc__body' ).data( 'nonce' );
	}

	function refresh() {
		return $.post( endpoint( 'wps_ubo_sc_refresh' ) ).done( function ( res ) {
			if ( res && res.success ) {
				applyFragments( res.data );
			}
		} );
	}

	// Requests run one after the other, so quick changes on several lines are all saved.
	function request( action, data ) {
		if ( ! busy && ! queue.length ) {
			messages = [];
		}
		queue.push( { action: action, data: data } );
		next();
	}

	function next() {
		if ( busy ) {
			return;
		}
		var job = queue.shift();
		if ( ! job ) {
			$root.removeClass( 'is-loading' );
			// A link clicked while changes were being saved. Stay when there is something to read.
			if ( goTo && ! messages.length && ! hasPending() ) {
				window.location.href = goTo;
			}
			goTo = '';
			return;
		}
		busy = true;
		$root.addClass( 'is-loading' );
		send( job, false );
	}

	function send( job, retried ) {
		$.post( endpoint( job.action ), $.extend( { nonce: nonce() }, job.data ) )
			.done( function ( res ) {
				if ( res && res.success ) {
					applyFragments( res.data );
					finish( res.data.message );
					$( document.body ).trigger( 'wps_ubo_slide_cart_updated', [ job.action ] );
				} else {
					finish( cfg.i18n.error );
				}
			} )
			.fail( function ( xhr ) {
				var res = xhr.responseJSON;
				// Nonce from a cached page: refresh it once and retry.
				if ( ! retried && res && res.data && 'expired' === res.data.code ) {
					refresh().always( function () {
						send( job, true );
					} );
					return;
				}
				finish( ( res && res.data && res.data.message ) || cfg.i18n.error );
			} );
	}

	function finish( message ) {
		if ( message ) {
			messages.push( message );
		}
		notice( messages.join( ' ' ) );
		busy = false;
		next();
	}

	// Quantity changes wait a moment (per line) for more clicks.
	function hasPending() {
		return ! $.isEmptyObject( pending );
	}

	function sendQty( key ) {
		var change = pending[ key ];
		if ( change ) {
			window.clearTimeout( change.timer );
			delete pending[ key ];
			request( 'wps_ubo_sc_qty', { key: key, qty: change.qty } );
		}
	}

	function flush() {
		$.each( Object.keys( pending ), function ( i, key ) {
			sendQty( key );
		} );
	}

	// Open / close.
	$toggle.on( 'click', open );
	$root.on( 'click', '.wps-ubo-sc__close', close );
	$overlay.on( 'click', close );
	$( document ).on( 'keydown', function ( e ) {
		if ( ! isOpen() ) {
			return;
		}
		if ( 'Escape' === e.key ) {
			close();
		}
		// Keep focus inside the drawer.
		if ( 'Tab' === e.key ) {
			var $f = $drawer.find( 'a[href], button:not([disabled]), input:not([disabled])' ).filter( ':visible' );
			if ( ! $f.length ) {
				return;
			}
			var first = $f[ 0 ];
			var last = $f[ $f.length - 1 ];
			if ( e.shiftKey && ( document.activeElement === first || document.activeElement === $drawer[ 0 ] ) ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && document.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		}
	} );

	// Theme header cart / Mini-Cart block opens the drawer instead (capture phase, before theme handlers).
	if ( cfg.selectors ) {
		document.addEventListener( 'click', function ( e ) {
			var target = e.target.closest ? e.target.closest( cfg.selectors ) : null;
			if ( target && ! $root[ 0 ].contains( target ) ) {
				e.preventDefault();
				e.stopImmediatePropagation();
				open();
			}
		}, true );
	}

	// Classic AJAX add to cart: fragments arrive with the event.
	$( document.body ).on( 'added_to_cart', function ( e, fragments ) {
		if ( fragments ) {
			applyFragments( { fragments: fragments } );
		}
		if ( cfg.openOnAdd ) {
			open();
		}
	} );

	// Blocks (Store API) add to cart.
	document.body.addEventListener( 'wc-blocks_added_to_cart', function () {
		refresh().done( function () {
			if ( cfg.openOnAdd ) {
				open();
			}
		} );
	} );
	$( document.body ).on( 'removed_from_cart', function () {
		refresh();
	} );

	// Cart line actions.
	$root.on( 'click', '.wps-ubo-sc__step', function () {
		var $input = $( this ).siblings( 'input' );
		// No upper limit here: the server caps it and says so.
		var val = Math.max( 0, ( parseInt( $input.val(), 10 ) || 0 ) + parseInt( $( this ).data( 'step' ), 10 ) );
		$input.val( val ).trigger( 'change' );
	} );
	$root.on( 'change', '.wps-ubo-sc__qty input', function () {
		var key = $( this ).closest( '.wps-ubo-sc__item' ).attr( 'data-key' );
		if ( pending[ key ] ) {
			window.clearTimeout( pending[ key ].timer );
		}
		pending[ key ] = {
			qty: $( this ).val(),
			timer: window.setTimeout( function () {
				sendQty( key );
			}, 350 )
		};
	} );
	// Save open changes before leaving the page by a link in the drawer (Checkout, View cart, products).
	$root.on( 'click', '.wps-ubo-sc__body a[href]', function ( e ) {
		if ( ! hasPending() && ! busy && ! queue.length ) {
			return;
		}
		if ( ! ( e.ctrlKey || e.metaKey || e.shiftKey ) ) {
			e.preventDefault();
			goTo = this.href;
		}
		flush();
	} );
	$root.on( 'click', '.wps-ubo-sc__remove', function () {
		var key = $( this ).closest( '.wps-ubo-sc__item' ).attr( 'data-key' );
		if ( pending[ key ] ) {
			window.clearTimeout( pending[ key ].timer );
			delete pending[ key ];
		}
		flush();
		request( 'wps_ubo_sc_remove', { key: key } );
	} );
	$root.on( 'click', '.wps-ubo-sc__add', function () {
		flush();
		request( 'wps_ubo_sc_add', { product_id: $( this ).data( 'product' ) } );
	} );
	$root.on( 'submit', '.wps-ubo-sc__coupon', function ( e ) {
		e.preventDefault();
		var code = $.trim( $( this ).find( 'input' ).val() );
		if ( code ) {
			flush();
			request( 'wps_ubo_sc_coupon', { code: code } );
		}
	} );
	$root.on( 'click', '.wps-ubo-sc__coupon-remove', function () {
		flush();
		request( 'wps_ubo_sc_coupon', { code: $( this ).data( 'code' ), remove: 1 } );
	} );

	// After a regular (non-AJAX) add to cart.
	if ( '1' === String( $root.data( 'open-now' ) ) ) {
		open();
	}
}( jQuery ) );
