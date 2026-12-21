/**
 * Auto Coupons tab: add / remove rule rows (WPS-8853).
 */
( function ( $ ) {
	'use strict';

	var cfg = window.wpsUboAutoCoupon || { max: 20, maxText: '' };

	function reindex( $body ) {
		$body.find( 'tr.wps-ubo-ac-rule' ).each( function ( i ) {
			$( this ).find( '[name^="rules["]' ).each( function () {
				this.name = this.name.replace( /^rules\[\d+\]/, 'rules[' + i + ']' );
			} );
		} );
	}

	function clearRow( $row ) {
		$row.find( 'input[type=text]' ).val( '' );
		$row.find( 'input[type=checkbox]' ).prop( 'checked', true );
		$row.find( 'select.wc-product-search' ).empty().trigger( 'change' );
	}

	$( function () {
		var $body = $( '.wps-ubo-ac-rules tbody' );

		$( '.wps-ubo-ac-add' ).on( 'click', function () {
			var $rows = $body.find( 'tr.wps-ubo-ac-rule' );
			if ( $rows.length >= cfg.max ) {
				window.alert( cfg.maxText );
				return;
			}
			var $first  = $rows.first();
			var $select = $first.find( 'select.wc-product-search' );
			if ( $select.data( 'select2' ) ) {
				$select.selectWoo( 'destroy' );
			}
			$select.removeClass( 'enhanced' );
			var $row = $first.clone();
			$row.find( 'select.wc-product-search' ).empty();
			$body.append( $row );
			clearRow( $row );
			reindex( $body );
			// Re-enhances every select without the "enhanced" class (the first row and the new one).
			$( document.body ).trigger( 'wc-enhanced-select-init' );
		} );

		$body.on( 'click', '.wps-ubo-ac-remove', function () {
			var $row = $( this ).closest( 'tr' );
			if ( $body.find( 'tr.wps-ubo-ac-rule' ).length > 1 ) {
				$row.remove();
				reindex( $body );
			} else {
				clearRow( $row );
			}
		} );
	} );
}( jQuery ) );
