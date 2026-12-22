/**
 * Cart Recovery setup wizard: one step at a time (WPS-8873).
 * Without JavaScript all steps are shown in one form.
 */
( function () {
	'use strict';

	var form = document.getElementById( 'wps-ubo-acr-wizard' );
	if ( ! form ) {
		return;
	}
	var steps   = Array.prototype.slice.call( form.querySelectorAll( '.wps-ubo-acr-wizard__step' ) );
	var markers = Array.prototype.slice.call( document.querySelectorAll( '.wps-ubo-acr-wizard__steps li' ) );
	var back    = form.querySelector( '[data-wizard="back"]' );
	var next    = form.querySelector( '[data-wizard="next"]' );
	var finish  = form.querySelector( '[data-wizard="finish"]' );
	var current = 0;

	function show( index ) {
		current = Math.max( 0, Math.min( steps.length - 1, index ) );
		steps.forEach( function ( step, i ) {
			step.hidden = i !== current;
		} );
		markers.forEach( function ( marker, i ) {
			marker.classList.toggle( 'is-active', i === current );
			marker.classList.toggle( 'is-done', i < current );
			if ( i === current ) {
				marker.setAttribute( 'aria-current', 'step' );
			} else {
				marker.removeAttribute( 'aria-current' );
			}
		} );
		back.hidden   = 0 === current;
		next.hidden   = current === steps.length - 1;
		finish.hidden = current !== steps.length - 1;
		var legend    = steps[ current ].querySelector( 'legend' );
		if ( legend ) {
			legend.setAttribute( 'tabindex', '-1' );
			legend.focus();
		}
	}

	function valid() {
		var fields = steps[ current ].querySelectorAll( 'input, select, textarea' );
		for ( var i = 0; i < fields.length; i++ ) {
			if ( ! fields[ i ].checkValidity() ) {
				fields[ i ].reportValidity();
				return false;
			}
		}
		// "Always the same product" needs a product.
		var error = steps[ current ].querySelector( '.wps-ubo-acr-wizard__error' );
		if ( error ) {
			var product = steps[ current ].querySelector( '[name="acr[offer_product]"]' );
			error.hidden = 'fixed' !== source.value || ! product || !! product.value;
			return error.hidden;
		}
		return true;
	}

	back.addEventListener( 'click', function () {
		show( current - 1 );
	} );
	next.addEventListener( 'click', function () {
		if ( valid() ) {
			show( current + 1 );
		}
	} );

	// Fixed product row only matters for "Always the fallback product" / as a fallback.
	var source = form.querySelector( '#wps-ubo-acr-wiz-source' );
	var fixed  = form.querySelector( '.wps-ubo-acr-wizard__fixed' );
	if ( source && fixed ) {
		var label = fixed.querySelector( '.label' );
		var sync  = function () {
			label.textContent = 'fixed' === source.value ? label.getAttribute( 'data-fixed' ) : label.getAttribute( 'data-fallback' );
		};
		source.addEventListener( 'change', function () {
			var error = fixed.querySelector( '.wps-ubo-acr-wizard__error' );
			error.hidden = true;
			sync();
		} );
		sync();
	}

	show( 0 );
}() );
