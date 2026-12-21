/**
 * Free shipping progress bar (WPS-8843).
 *
 * Classic cart, checkout and mini cart are re-rendered by WooCommerce (cart form, order review
 * fragments, cart fragments). Block cart / checkout update without a reload, so the bar printed
 * above them is recalculated here from the Store API cart in the wc/store/cart data store.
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

	function update( bar, amount ) {
		var threshold = parseFloat( bar.getAttribute( 'data-threshold' ) ) || 0;
		if ( threshold <= 0 ) {
			return;
		}
		var remaining = Math.max( 0, threshold - amount );
		var reached   = remaining <= 0;
		var percent   = Math.floor( Math.min( 100, ( amount / threshold ) * 100 ) );
		var tpl       = reached ? cfg.msgSuccess : cfg.msgProgress;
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
		bar.classList.toggle( 'is-reached', reached );
		bar.hidden = amount <= 0 || ( reached && cfg.hideOnSuccess );
	}

	function amountFromStore( totals ) {
		var unit   = Math.pow( 10, totals.currency_minor_unit || 0 );
		var amount = parseInt( totals.total_items, 10 ) || 0;
		if ( cfg.inclTax ) {
			amount += parseInt( totals.total_items_tax, 10 ) || 0;
		}
		if ( ! cfg.ignoreDiscount ) {
			amount -= parseInt( totals.total_discount, 10 ) || 0;
			if ( cfg.inclTax ) {
				amount -= parseInt( totals.total_discount_tax, 10 ) || 0;
			}
		}
		return Math.max( 0, amount / unit );
	}

	function watchBlocks() {
		var bars = document.querySelectorAll( '.wps-ubo-fsb-block-slot .wps-ubo-fsb' );
		if ( ! bars.length || ! window.wp || ! window.wp.data || ! window.wp.data.select ) {
			return;
		}
		var last = null;
		window.wp.data.subscribe( function () {
			var store = window.wp.data.select( 'wc/store/cart' );
			if ( ! store || ! store.getCartTotals ) {
				return;
			}
			var totals = store.getCartTotals();
			if ( ! totals || undefined === totals.total_items || totals === last ) {
				return;
			}
			last = totals;
			var amount = amountFromStore( totals );
			bars.forEach( function ( bar ) {
				update( bar, amount );
			} );
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', watchBlocks );
	} else {
		watchBlocks();
	}
}() );
