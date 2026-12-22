/**
 * Setup wizard: offer price label/limits and focus on the first error.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce
 */
( function ( $ ) {
	'use strict';

	$( function () {
		var $type  = $( '#wps_ubo_price_type' );
		var $value = $( '#wps_ubo_discount' );
		var $label = $( '.wps-ubo-wizard__discount-label' );

		function syncPriceType() {
			var fixed = 'fixed' === $type.val();
			$label.text( fixed ? $label.data( 'fixed' ) : $label.data( 'percent' ) );
			if ( fixed ) {
				$value.removeAttr( 'max' );
			} else {
				$value.attr( 'max', '100' );
			}
		}

		if ( $type.length ) {
			$type.on( 'change', syncPriceType );
			syncPriceType();
		}

		var $error = $( '.wps-ubo-wizard__error' );
		if ( $error.length ) {
			$error.attr( 'tabindex', '-1' ).trigger( 'focus' );
		}

		// Prevent double submits.
		$( '.wps-ubo-wizard__form' ).on( 'submit', function () {
			var $form = $( this );
			if ( $form.data( 'submitted' ) ) {
				return false;
			}
			$form.data( 'submitted', true );
			setTimeout( function () {
				$form.data( 'submitted', false );
			}, 4000 );
			return true;
		} );
	} );
}( jQuery ) );
