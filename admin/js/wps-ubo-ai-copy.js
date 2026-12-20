/**
 * AI offer copy writer on the order bump edit screen (WPS-8878).
 * Adds a "Write with AI" panel above the Lead Title field; picking a variant fills
 * Lead Title, Offer Description and Product Description and refreshes the live preview.
 */
( function ( $ ) {
	'use strict';

	var cfg = window.wpsUboAiCopy;
	if ( ! cfg ) {
		return;
	}
	var t = cfg.i18n;

	function field( name ) {
		return $( '[name="' + name + '"]' ).first();
	}

	function setField( name, value ) {
		var $f = field( name );
		if ( $f.length && value ) {
			$f.val( value ).trigger( 'change' ); // The bump preview listens to change / keyup.
		}
	}

	$( function () {
		var $lead = field( 'wps_upsell_offer_title' );
		if ( ! $lead.length ) {
			return;
		}
		var $row   = $lead.closest( 'tr' );
		var $cell  = $( '<tr class="wps-ubo-ai-copy-row"><td colspan="3"></td></tr>' );
		var $wrap  = $( '<div class="wps-ubo-ai-copy"></div>' );
		var $open  = $( '<button type="button" class="button wps-ubo-ai-copy__open"></button>' ).html( '<span class="dashicons dashicons-edit-large" aria-hidden="true"></span> ' ).append( document.createTextNode( t.button ) );
		var panelId = 'wps-ubo-ai-copy-panel';
		var $panel = $( '<div class="wps-ubo-ai-copy__panel" hidden></div>' ).attr( 'id', panelId );

		$open.attr( { 'aria-expanded': 'false', 'aria-controls': panelId } );
		$wrap.append( $open, $panel );
		$cell.find( 'td' ).append( $wrap );
		$row.before( $cell );

		if ( ! cfg.available ) {
			$panel.append(
				$( '<p class="wps-ubo-ai-copy__notice"></p>' ).text( cfg.reason + ' ' ),
				$( '<a target="_blank" rel="noopener"></a>' ).attr( 'href', cfg.settingsUrl ).text( t.connect )
			);
		} else {
			var $tone = $( '<select id="wps-ubo-ai-tone"></select>' );
			$.each( cfg.tones, function ( slug, label ) {
				$tone.append( $( '<option></option>' ).val( slug ).text( label ) );
			} );
			var $keywords = $( '<input type="text" id="wps-ubo-ai-keywords" class="regular-text" maxlength="100">' );
			var $go       = $( '<button type="button" class="button button-primary"></button>' ).text( t.generate );
			var $status   = $( '<span class="wps-ubo-ai-copy__status" role="status" aria-live="polite"></span>' );
			var $results  = $( '<div class="wps-ubo-ai-copy__results"></div>' );

			$panel.append(
				$( '<div class="wps-ubo-ai-copy__controls"></div>' ).append(
					$( '<label for="wps-ubo-ai-tone"></label>' ).text( t.tone ), $tone,
					$( '<label for="wps-ubo-ai-keywords"></label>' ).text( t.keywords ), $keywords,
					$go, $status
				),
				$results,
				$( '<p class="description"></p>' ).text( t.review )
			);

			var render = function ( variants ) {
				$results.empty();
				variants.forEach( function ( v ) {
					var $card = $( '<div class="wps-ubo-ai-copy__card"></div>' );
					[ [ 'headline', t.headline ], [ 'description', t.description ], [ 'product_description', t.product ] ].forEach( function ( pair ) {
						if ( v[ pair[ 0 ] ] ) {
							$card.append( $( '<p></p>' ).append( $( '<strong></strong>' ).text( pair[ 1 ] + ': ' ), document.createTextNode( v[ pair[ 0 ] ] ) ) );
						}
					} );
					var $use = $( '<button type="button" class="button"></button>' ).text( t.use ).on( 'click', function () {
						setField( 'wps_upsell_offer_title', v.headline );
						setField( 'wps_upsell_bump_offer_description', v.description );
						setField( 'wps_bump_offer_decsription_text', v.product_description );
						$results.find( '.wps-ubo-ai-copy__card' ).removeClass( 'is-used' );
						$card.addClass( 'is-used' );
					} );
					$results.append( $card.append( $use ) );
				} );
			};

			$go.on( 'click', function () {
				var product = field( 'wps_upsell_bump_products_in_offer' ).val();
				$go.prop( 'disabled', true );
				$status.text( t.working );
				$.post( cfg.ajaxUrl, {
					action: cfg.action,
					nonce: cfg.nonce,
					product_id: product || 0,
					discount: field( 'wps_upsell_bump_offer_discount_price' ).val() || '',
					discount_type: field( 'wps_upsell_offer_price_type' ).val() || '',
					tone: $tone.val(),
					keywords: $keywords.val()
				} ).done( function ( res ) {
					if ( res && res.success ) {
						$status.text( '' );
						render( res.data.variants || [] );
						$go.text( t.again );
					} else {
						$status.text( ( res && res.data && res.data.message ) || t.error );
					}
				} ).fail( function ( xhr ) {
					var msg = xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message;
					$status.text( msg || t.error );
				} ).always( function () {
					$go.prop( 'disabled', false );
				} );
			} );
		}

		$open.on( 'click', function () {
			var show = $panel.prop( 'hidden' );
			$panel.prop( 'hidden', ! show );
			$open.attr( 'aria-expanded', show ? 'true' : 'false' );
		} );
	} );
}( jQuery ) );
