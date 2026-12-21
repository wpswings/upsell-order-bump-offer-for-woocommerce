/**
 * "Customers also viewed" tracker.
 *
 * Keeps the products viewed in this browser session in a session cookie and, the first
 * time a product is viewed in the session, sends one beacon with the earlier products.
 * Runs in the browser, so it also counts views of cached pages.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce
 */
( function () {
	'use strict';

	var cfg = window.wpsUboAlsoViewed;
	if ( ! cfg || ! cfg.product ) {
		return;
	}

	function readList() {
		var match = document.cookie.match( new RegExp( '(?:^|; )' + cfg.cookie + '=([^;]*)' ) );
		if ( ! match ) {
			return [];
		}
		return decodeURIComponent( match[ 1 ] ).split( '.' ).map( function ( v ) {
			return parseInt( v, 10 );
		} ).filter( function ( v ) {
			return v > 0;
		} );
	}

	function writeList( list ) {
		// Session cookie ( no expiry ): forgotten when the browser closes.
		document.cookie = cfg.cookie + '=' + list.join( '.' ) + '; path=/; SameSite=Lax' + ( 'https:' === location.protocol ? '; Secure' : '' );
	}

	var product = parseInt( cfg.product, 10 );
	var list    = readList();

	if ( -1 !== list.indexOf( product ) ) {
		// Already counted in this session: only move it to the end.
		list.splice( list.indexOf( product ), 1 );
		list.push( product );
		writeList( list.slice( -cfg.maxRecent ) );
		return;
	}

	var earlier = list.slice( -cfg.maxRecent );
	list.push( product );
	writeList( list.slice( -cfg.maxRecent ) );

	if ( ! earlier.length ) {
		return;
	}

	var data = new FormData();
	data.append( 'action', cfg.action );
	data.append( 'product', String( product ) );
	data.append( 'recent', earlier.join( '.' ) );

	if ( navigator.sendBeacon && navigator.sendBeacon( cfg.ajaxUrl, data ) ) {
		return;
	}
	if ( window.fetch ) {
		window.fetch( cfg.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin', keepalive: true } );
	}
}() );
