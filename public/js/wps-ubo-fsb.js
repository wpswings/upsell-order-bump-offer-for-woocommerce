/**
 * Free shipping progress bar (WPS-8843).
 *
 * Classic cart, checkout and mini cart are re-rendered by WooCommerce (cart form, order review
 * fragments, cart fragments). Block cart / checkout update without a reload, so the bar printed
 * above them is updated here from its data in the Store API cart (wc/store/cart data store).
 */
( function () {
	'use strict';

	var cfg = window.wpsUboFsb;
	if ( ! cfg ) {
		return;
	}

	function formatPrice( amount ) {
		var fixed = Number( amount ).toFixed( cfg.decimals ).split( '.' );
		var whole = fixed[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, cfg.thousandSep );
		var num   = fixed[ 1 ] ? whole + cfg.decimalSep + fixed[ 1 ] : whole;
		return cfg.format.replace( '%1$s', cfg.currency ).replace( '%2$s', num ).replace( /&nbsp;/g, '\u00a0' );
	}

	function update( bar, data ) {
		bar.hidden = ! data.show || ( data.reached && cfg.hideOnSuccess );
		if ( ! data.show ) {
			return;
		}
		var remaining = data.remaining;
		var threshold = data.threshold;
		var percent   = data.percent;
		var tpl       = data.reached ? cfg.msgSuccess : cfg.msgProgress;
		var msg       = bar.querySelector( '.wps-ubo-fsb__message' );
		var fill      = bar.querySelector( '.wps-ubo-fsb__fill' );
		var track     = bar.querySelector( '.wps-ubo-fsb__track' );

		if ( msg ) {
			msg.textContent = tpl.split( '{remaining}' ).join( formatPrice( remaining ) ).split( '{threshold}' ).join( formatPrice( threshold ) );
		}
		if ( fill ) {
			fill.style.width = percent + '%';
		}
		if ( track ) {
			track.setAttribute( 'aria-valuenow', String( percent ) );
		}
		bar.classList.toggle( 'is-reached', data.reached );
	}

	function watchBlocks() {
		var bars = document.querySelectorAll( '.wps-ubo-fsb-block-slot .wps-ubo-fsb' );
		if ( ! bars.length || ! window.wp || ! window.wp.data || ! window.wp.data.select ) {
			return;
		}
		var last = '';
		window.wp.data.subscribe( function () {
			var store = window.wp.data.select( 'wc/store/cart' );
			var cart  = store && store.getCartData ? store.getCartData() : null;
			var data  = cart && cart.extensions ? cart.extensions[ cfg.namespace ] : null;
			if ( ! data || JSON.stringify( data ) === last ) {
				return;
			}
			last = JSON.stringify( data );
			bars.forEach( function ( bar ) {
				update( bar, data );
			} );
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', watchBlocks );
	} else {
		watchBlocks();
	}
}() );
