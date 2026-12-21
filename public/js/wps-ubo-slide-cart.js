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

	function applyFragments( data ) {
		if ( data && data.fragments ) {
			$.each( data.fragments, function ( selector, html ) {
				$( selector ).replaceWith( html );
			} );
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

	function request( action, data, retried ) {
		if ( busy ) {
			return;
		}
		busy = true;
		$root.addClass( 'is-loading' );
		$.post( endpoint( action ), $.extend( { nonce: nonce() }, data ) )
			.done( function ( res ) {
				if ( res && res.success ) {
					applyFragments( res.data );
					notice( res.data.message );
					$( document.body ).trigger( 'wps_ubo_slide_cart_updated', [ action ] );
				}
			} )
			.fail( function ( xhr ) {
				var res = xhr.responseJSON;
				// Nonce from a cached page: refresh it once and retry.
				if ( ! retried && res && res.data && 'expired' === res.data.code ) {
					busy = false;
					refresh().always( function () {
						request( action, data, true );
					} );
					return;
				}
				notice( ( res && res.data && res.data.message ) || cfg.i18n.error );
			} )
			.always( function () {
				busy = false;
				$root.removeClass( 'is-loading' );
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
	var qtyTimer;
	$root.on( 'click', '.wps-ubo-sc__step', function () {
		var $input = $( this ).siblings( 'input' );
		var max = parseFloat( $input.attr( 'max' ) ) || Infinity;
		var val = Math.min( max, Math.max( 0, ( parseInt( $input.val(), 10 ) || 0 ) + parseInt( $( this ).data( 'step' ), 10 ) ) );
		$input.val( val ).trigger( 'change' );
	} );
	$root.on( 'change', '.wps-ubo-sc__qty input', function () {
		var $input = $( this );
		window.clearTimeout( qtyTimer );
		qtyTimer = window.setTimeout( function () {
			request( 'wps_ubo_sc_qty', { key: $input.closest( '.wps-ubo-sc__item' ).data( 'key' ), qty: $input.val() } );
		}, 350 );
	} );
	$root.on( 'click', '.wps-ubo-sc__remove', function () {
		request( 'wps_ubo_sc_remove', { key: $( this ).closest( '.wps-ubo-sc__item' ).data( 'key' ) } );
	} );
	$root.on( 'click', '.wps-ubo-sc__add', function () {
		request( 'wps_ubo_sc_add', { product_id: $( this ).data( 'product' ) } );
	} );
	$root.on( 'submit', '.wps-ubo-sc__coupon', function ( e ) {
		e.preventDefault();
		var code = $.trim( $( this ).find( 'input' ).val() );
		if ( code ) {
			request( 'wps_ubo_sc_coupon', { code: code } );
		}
	} );
	$root.on( 'click', '.wps-ubo-sc__coupon-remove', function () {
		request( 'wps_ubo_sc_coupon', { code: $( this ).data( 'code' ), remove: 1 } );
	} );

	// After a regular (non-AJAX) add to cart.
	if ( '1' === String( $root.data( 'open-now' ) ) ) {
		open();
	}
}( jQuery ) );
