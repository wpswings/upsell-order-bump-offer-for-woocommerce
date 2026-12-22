/**
 * Checkout optimizations (WPS-8854): collapsible coupon in the order summary, inline
 * validation messages and email typo suggestions on the classic checkout.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce
 */
( function ( $ ) {
	'use strict';

	var cfg = window.wpsUboCheckoutOpt;
	if ( ! cfg ) {
		return;
	}
	var t = cfg.i18n;

	/* ---- Collapsible coupon ----------------------------------------------------------- */
	function couponBox() {
		if ( ! cfg.coupon || ! $( 'form.checkout_coupon' ).length || $( '.wps-ubo-co-coupon-box' ).length ) {
			return;
		}
		var $table = $( '.woocommerce-checkout-review-order-table' ).first();
		if ( ! $table.length ) {
			return;
		}
		var id = 'wps-ubo-co-code';
		var $box = $(
			'<div class="wps-ubo-co-coupon-box">' +
				'<button type="button" class="wps-ubo-co-coupon-toggle" aria-expanded="false" aria-controls="wps-ubo-co-coupon-panel"></button>' +
				'<div class="wps-ubo-co-coupon-panel" id="wps-ubo-co-coupon-panel" hidden>' +
					'<label class="screen-reader-text"></label>' +
					'<input type="text" class="input-text" autocomplete="off">' +
					'<button type="button" class="button wps-ubo-co-coupon-apply"></button>' +
					'<p class="wps-ubo-co-coupon-error" role="alert" hidden></p>' +
				'</div>' +
			'</div>'
		);
		$box.find( '.wps-ubo-co-coupon-toggle' ).text( t.haveCode );
		$box.find( 'label' ).attr( 'for', id ).text( t.placeholder );
		$box.find( 'input' ).attr( { id: id, placeholder: t.placeholder } );
		$box.find( '.wps-ubo-co-coupon-apply' ).text( t.apply );
		$table.after( $box );
	}

	var couponFailed = false;

	function applyCoupon() {
		var $box = $( '.wps-ubo-co-coupon-box' );
		couponFailed = false;
		var code = $.trim( $box.find( 'input' ).val() );
		if ( ! code ) {
			$box.find( 'input' ).trigger( 'focus' );
			return;
		}
		$box.find( '.wps-ubo-co-coupon-error' ).prop( 'hidden', true ).text( '' );
		var $form = $( 'form.checkout_coupon' );
		$form.find( 'input[name="coupon_code"]' ).val( code );
		$form.trigger( 'submit' );
	}

	$( document.body ).on( 'click', '.wps-ubo-co-coupon-toggle', function () {
		var $panel = $( '#wps-ubo-co-coupon-panel' );
		var open = $panel.prop( 'hidden' );
		$panel.prop( 'hidden', ! open );
		$( this ).attr( 'aria-expanded', open ? 'true' : 'false' );
		if ( open ) {
			$panel.find( 'input' ).trigger( 'focus' );
		}
	} );
	$( document.body ).on( 'click', '.wps-ubo-co-coupon-apply', applyCoupon );
	$( document.body ).on( 'keydown', '#wps-ubo-co-code', function ( e ) {
		if ( 13 === e.which ) {
			e.preventDefault(); // Not "place order".
			applyCoupon();
		}
	} );
	// WooCommerce shows coupon errors inside its (hidden) coupon form: mirror them here.
	$( document.body ).on( 'errored_coupon_in_checkout', function ( e, code, response ) {
		couponFailed = true;
		var text = $( '<div>' ).html( response || '' ).text().replace( /\s+/g, ' ' ).trim();
		$( '.wps-ubo-co-coupon-error' ).text( text ).prop( 'hidden', ! text );
	} );
	// WooCommerce fires this after errors too (errored_coupon_in_checkout comes first).
	$( document.body ).on( 'applied_coupon_in_checkout', function () {
		if ( couponFailed ) {
			return;
		}
		$( '.wps-ubo-co-coupon-box input' ).val( '' );
		$( '#wps-ubo-co-coupon-panel' ).prop( 'hidden', true );
		$( '.wps-ubo-co-coupon-toggle' ).attr( 'aria-expanded', 'false' );
	} );

	/* ---- Inline validation ------------------------------------------------------------- */
	function labelOf( $row ) {
		var $label = $row.find( 'label' ).first().clone();
		$label.find( 'abbr, .required, .optional' ).remove();
		return $.trim( $label.text() ).replace( /\s*\*$/, '' );
	}

	function message( $row ) {
		var $input = $row.find( 'input, select, textarea' ).first();
		var id = ( $input.attr( 'id' ) || 'field' ) + '-wps-ubo-error';
		$row.find( '.checkout-inline-error-message.wps-ubo-co-error' ).remove();
		var text = '';
		if ( $row.hasClass( 'woocommerce-invalid-required-field' ) ) {
			text = t.required.replace( '%s', labelOf( $row ) );
		} else if ( $row.hasClass( 'woocommerce-invalid-email' ) ) {
			text = t.email;
		}
		// WooCommerce's own server-side message wins when present.
		if ( ! text || $row.find( '.checkout-inline-error-message' ).length ) {
			if ( ! text ) {
				$input.removeAttr( 'aria-describedby' );
			}
			return;
		}
		$( '<p class="checkout-inline-error-message wps-ubo-co-error"></p>' ).attr( 'id', id ).text( text ).appendTo( $row );
		$input.attr( 'aria-describedby', id );
	}

	/* Levenshtein distance (small strings). */
	function distance( a, b ) {
		var m = [], i, j;
		for ( i = 0; i <= b.length; i++ ) {
			m[ i ] = [ i ];
		}
		for ( j = 0; j <= a.length; j++ ) {
			m[ 0 ][ j ] = j;
		}
		for ( i = 1; i <= b.length; i++ ) {
			for ( j = 1; j <= a.length; j++ ) {
				m[ i ][ j ] = b.charAt( i - 1 ) === a.charAt( j - 1 ) ? m[ i - 1 ][ j - 1 ] : Math.min( m[ i - 1 ][ j - 1 ] + 1, m[ i ][ j - 1 ] + 1, m[ i - 1 ][ j ] + 1 );
			}
		}
		return m[ b.length ][ a.length ];
	}

	function suggest( email ) {
		email = $.trim( String( email || '' ) ).toLowerCase();
		var at = email.lastIndexOf( '@' );
		if ( at < 1 || at === email.length - 1 ) {
			return '';
		}
		var user = email.slice( 0, at ), domain = email.slice( at + 1 ), best = '', score = 3;
		if ( cfg.domains.indexOf( domain ) > -1 || ( cfg.valid || [] ).indexOf( domain ) > -1 ) {
			return '';
		}
		var name = domain.split( '.' )[ 0 ];
		// "yahoo.co.id", "hotmail.ca": two-letter country endings, except the usual typos of ".com".
		var regional = 'gmail' !== name && /^[^.]+\.(?:com?\.)?(?!(?:co|cm|om)$)[a-z]{2}$/.test( domain );
		for ( var k = 0; k < cfg.domains.length; k++ ) {
			var knownName = cfg.domains[ k ].split( '.' )[ 0 ];
			if ( regional && name === knownName ) {
				return '';
			}
			var d = distance( domain, cfg.domains[ k ] );
			if ( d < score && ( d < 2 || knownName.length > 4 ) ) {
				score = d;
				best = cfg.domains[ k ];
			}
		}
		return best ? user + '@' + best : '';
	}

	function emailHint( $input ) {
		var $row = $input.closest( '.form-row' );
		$row.find( '.wps-ubo-co-suggest' ).remove();
		var s = suggest( $input.val() );
		if ( ! s ) {
			return;
		}
		var $p = $( '<p class="wps-ubo-co-suggest" role="status"></p>' );
		var parts = t.didYouMean.split( '%s' );
		$p.append( document.createTextNode( parts[ 0 ] || '' ), $( '<strong></strong>' ).text( s ), document.createTextNode( parts[ 1 ] || '' ), ' ' );
		$p.append( $( '<button type="button" class="wps-ubo-co-suggest-use"></button>' ).text( t.fix ).data( 'value', s ) );
		$row.append( $p );
	}

	if ( cfg.validation ) {
		// After WooCommerce's own validate_field (same events) has set the row classes.
		$( 'form.checkout' ).on( 'blur change validate', '.input-text, select, input:checkbox', function () {
			var $row = $( this ).closest( '.form-row' );
			var el = this;
			window.setTimeout( function () {
				message( $row );
				if ( 'email' === el.type || /_email$/.test( el.id || '' ) ) {
					emailHint( $( el ) );
				}
			}, 0 );
		} );
		$( 'form.checkout' ).on( 'input', '.input-text', function () {
			$( this ).closest( '.form-row' ).find( '.wps-ubo-co-error' ).remove();
		} );
		$( document.body ).on( 'click', '.wps-ubo-co-suggest-use', function () {
			var $input = $( this ).closest( '.form-row' ).find( 'input' ).first();
			$input.val( $( this ).data( 'value' ) ).trigger( 'change' );
			$( this ).closest( '.wps-ubo-co-suggest' ).remove();
		} );
	}

	$( couponBox );
	$( document.body ).on( 'updated_checkout', couponBox );
} )( jQuery );
