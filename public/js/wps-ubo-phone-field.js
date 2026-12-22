/**
 * Advanced checkout phone field (WPS-8851): dial-code picker + inline validation.
 *
 * The typed number stays in WooCommerce's own phone input; the chosen dial code is posted
 * alongside (wps_ubo_phone_cc[billing|shipping]) and the server stores +<code><number>.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce
 */
( function ( $ ) {
	'use strict';

	var cfg = window.wpsUboPhone;
	if ( ! cfg || ! cfg.countries || ! cfg.countries.length ) {
		return;
	}

	function flag( code ) {
		if ( ! /^[A-Z]{2}$/.test( code ) ) {
			return '';
		}
		return String.fromCodePoint( 0x1f1e6 + code.charCodeAt( 0 ) - 65, 0x1f1e6 + code.charCodeAt( 1 ) - 65 );
	}

	function dialFor( country ) {
		for ( var i = 0; i < cfg.countries.length; i++ ) {
			if ( cfg.countries[ i ][ 0 ] === country ) {
				return cfg.countries[ i ][ 2 ];
			}
		}
		return '';
	}

	function digits( str ) {
		return String( str || '' ).replace( /\D+/g, '' );
	}

	// Full digit count of the number as it will be stored.
	function fullDigits( value, dial ) {
		// Without an extension ("ext 12"), as on the server.
		var v = $.trim( String( value || '' ).replace( /(\d)[\s,;]*(?:extension|ext\.?|x|#)\s*\d{1,6}\s*$/i, '$1' ) );
		if ( '' === v ) {
			return 0;
		}
		if ( 0 === v.indexOf( '+' ) ) {
			return digits( v ).length;
		}
		var d = digits( v );
		if ( 0 === d.indexOf( '00' ) ) {
			return d.length - 2;
		}
		return digits( dial ).length + d.replace( /^0+/, '' ).length;
	}

	function setup( type ) {
		var $input = $( '#' + type + '_phone' );
		if ( ! $input.length || $input.data( 'wpsUboPhone' ) ) {
			return;
		}
		$input.data( 'wpsUboPhone', true );
		var $row = $input.closest( '.form-row' );
		var $select = $( '<select class="wps-ubo-phone__cc"></select>' ).attr( 'aria-label', cfg.i18n.label );
		var $hidden = $( '<input type="hidden">' ).attr( 'name', cfg.field + '[' + type + ']' );
		$.each( cfg.countries, function ( i, c ) {
			$select.append( $( '<option></option>' ).val( c[ 0 ] ).text( flag( c[ 0 ] ) + ' ' + c[ 2 ] ).attr( 'title', c[ 1 ] ) );
		} );
		var $wrap = $( '<span class="wps-ubo-phone__wrap"></span>' );
		$input.before( $wrap );
		$wrap.append( $select, $input, $hidden );
		var $msg = $( '<span class="wps-ubo-phone__msg" role="alert" hidden></span>' ).text( cfg.i18n.invalid );
		$wrap.after( $msg );

		var manual = false;
		var $country = $( '#' + type + '_country' );

		function choose( country ) {
			if ( ! dialFor( country ) ) {
				return;
			}
			$select.val( country );
			$hidden.val( dialFor( country ) );
		}

		function check( strict ) {
			var value = $input.val();
			var n = fullDigits( value, $hidden.val() );
			var bad = '' !== $.trim( value ) && ( n < cfg.min || n > cfg.max );
			// While typing only clear errors; flag them on blur / continue.
			if ( bad && ! strict ) {
				return;
			}
			$row.toggleClass( 'woocommerce-invalid wps-ubo-phone--invalid', bad ).toggleClass( 'woocommerce-validated', ! bad && '' !== $.trim( value ) );
			$msg.prop( 'hidden', ! bad );
		}

		choose( $country.val() || ( 'shipping' === type ? $( '#billing_country' ).val() : '' ) || cfg.base );

		$select.on( 'change', function () {
			manual = true;
			$hidden.val( dialFor( $select.val() ) );
			check( true );
		} );
		$country.on( 'change', function () {
			if ( ! manual ) {
				choose( $country.val() );
				check( false );
			}
		} );
		$input.on( 'input', function () {
			check( false );
		} );
		$input.on( 'blur validate', function () {
			// WooCommerce validates the field on blur; run after it so this result wins.
			window.setTimeout( function () {
				check( true );
			}, 0 );
		} );
	}

	function init() {
		setup( 'billing' );
		setup( 'shipping' );
	}

	$( init );
	// Fields can be re-rendered (e.g. country switch on some themes / plugins).
	$( document.body ).on( 'updated_checkout country_to_state_changed', init );
} )( jQuery );
