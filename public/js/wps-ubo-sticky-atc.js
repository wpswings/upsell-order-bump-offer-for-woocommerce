/**
 * Sticky add-to-cart bar (WPS-8885).
 * Shown while the product's own add-to-cart button is out of view. The bar's button
 * uses the product form, so variations, add-ons, validation and AJAX add-to-cart keep working.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		var $bar = $( '.wps-ubo-satc' ).first();
		if ( ! $bar.length ) {
			return;
		}
		var $form = $( 'form.cart' ).first();
		var $main = $form.find( '.single_add_to_cart_button' ).first();
		if ( ! $form.length || ! $main.length ) {
			$bar.remove();
			return;
		}
		var $button   = $bar.find( '.wps-ubo-satc__button' );
		var $qty      = $bar.find( '.wps-ubo-satc__qty' );
		var $mainQty  = $form.find( 'input.qty' ).first();
		var $price    = $bar.find( '.wps-ubo-satc__price' );
		var isVariable = $form.hasClass( 'variations_form' );
		var atBottom  = $bar.hasClass( 'wps-ubo-satc--bottom' );

		$bar.prop( 'hidden', false );

		var shown = false;

		// Storefront's phone menu bar is fixed to the bottom too: sit on top of it.
		function themeBarHeight() {
			var $themeBar = $( '.storefront-handheld-footer-bar' );
			return $themeBar.is( ':visible' ) ? $themeBar.outerHeight() : 0;
		}

		function setVisible( visible ) {
			shown = visible;
			var active = visible && $bar.is( ':visible' );
			$bar.toggleClass( 'is-visible', visible ).attr( 'aria-hidden', visible ? 'false' : 'true' );
			$bar.find( 'button, input' ).attr( 'tabindex', visible ? null : '-1' );
			// Keep the page footer reachable under a bottom bar.
			if ( atBottom ) {
				var below = themeBarHeight();
				$bar.css( 'bottom', below ? below + 'px' : '' );
				document.body.style.paddingBottom = active ? $bar.outerHeight() + 'px' : '';
				// Room taken at the bottom, for other fixed elements (the slide cart button uses it).
				document.documentElement.style.setProperty( '--wps-ubo-satc-offset', active ? $bar.outerHeight() + below + 'px' : '0px' );
			}
			$( document.body ).toggleClass( 'wps-ubo-satc-on', active );
		}
		setVisible( false );
		$( window ).on( 'resize', function () {
			setVisible( shown );
		} );

		// Visible once the main button has scrolled above the viewport. The area below the viewport counts
		// as in view, so a jump from above the button to below it is noticed too.
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				var e = entries[ 0 ];
				setVisible( ! e.isIntersecting && e.boundingClientRect.top < 0 );
			}, { rootMargin: '0px 0px 1000000px 0px' } ).observe( $main[ 0 ] );
		} else {
			$( window ).on( 'scroll', function () {
				setVisible( $main[ 0 ].getBoundingClientRect().bottom < 0 );
			} );
		}

		// Keep the two quantity fields in step.
		if ( $qty.length && $mainQty.length ) {
			$qty.val( $mainQty.val() || 1 );
			$qty.on( 'change input', function () {
				$mainQty.val( $qty.val() ).trigger( 'change' );
			} );
			$mainQty.on( 'change input', function () {
				$qty.val( $mainQty.val() );
			} );
		}

		// Variable products: price and button label follow the chosen variation.
		if ( isVariable ) {
			var basePrice = $price.html();
			$form.on( 'found_variation', function ( e, variation ) {
				if ( variation && variation.price_html ) {
					$price.html( variation.price_html );
				}
				$button.text( $button.data( 'label' ) );
			} ).on( 'reset_data', function () {
				$price.html( basePrice );
				$button.text( $button.data( 'choose' ) || $button.data( 'label' ) );
			} );
		}

		function scrollToForm() {
			var top = $form.offset().top - 120;
			$( 'html, body' ).animate( { scrollTop: Math.max( 0, top ) }, 300, function () {
				var $first = $form.find( 'select, input:not([type=hidden])' ).filter( ':visible' ).first();
				( $first.length ? $first : $main ).trigger( 'focus' );
			} );
		}

		$button.on( 'click', function () {
			// Variation not chosen yet (or the main button is disabled for another reason): go to the form.
			if ( $main.is( ':disabled' ) || $main.hasClass( 'disabled' ) || $main.hasClass( 'wc-variation-selection-needed' ) ) {
				scrollToForm();
				return;
			}
			$main.trigger( 'click' );
		} );
	} );
}( jQuery ) );
