/**
 * One-page checkout product picker (WPS-8849).
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce
 */
( function ( $ ) {
	'use strict';

	var cfg = window.wpsUboOpc;
	if ( ! cfg ) {
		return;
	}

	$( document.body ).on( 'click', '.wps-ubo-opc__toggle', function () {
		var $btn = $( this );
		var $item = $btn.closest( '.wps-ubo-opc__item' );
		var $root = $btn.closest( '.wps-ubo-opc' );
		if ( $btn.prop( 'disabled' ) ) {
			return;
		}
		$btn.prop( 'disabled', true );
		$item.addClass( 'is-loading' );
		$.post( cfg.url, { nonce: cfg.nonce, page: cfg.page, product_id: $item.data( 'product' ) } )
			.done( function ( res ) {
				if ( ! res || ! res.success ) {
					window.alert( ( res && res.data && res.data.message ) || cfg.error );
					return;
				}
				var selected = !! res.data.selected;
				$item.toggleClass( 'is-selected', selected );
				$btn.attr( 'aria-pressed', selected ? 'true' : 'false' ).text( $btn.data( selected ? 'remove' : 'add' ) );
				var hasForm = $root.find( 'form.checkout' ).length > 0;
				if ( res.data.empty || ! hasForm ) {
					// The checkout form appears / disappears with the cart: reload this page.
					window.location.reload();
					return;
				}
				$( document.body ).trigger( 'update_checkout' );
				$( document.body ).trigger( 'wc_fragment_refresh' );
			} )
			.fail( function ( xhr ) {
				var msg = xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message;
				window.alert( msg || cfg.error );
			} )
			.always( function () {
				$btn.prop( 'disabled', false );
				$item.removeClass( 'is-loading' );
			} );
	} );
} )( jQuery );
