<?php
/**
 * Exit if accessed directly.
 *
 * @since      1.0.0
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      1.0.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 */

/**
 * If pro Add-on is present and activated/valid.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_if_pro_exists() {
	 // Check if pro plugin exists.
	if ( wps_ubo_lite_is_plugin_active( 'upsell-order-bump-offer-for-woocommerce-pro/upsell-order-bump-offer-for-woocommerce-pro.php' ) ) {

		return true;
	}

	return false;
}

/**
 * Checks Whether if Pro version is incompatible.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_pro_version_incompatible() {
	if ( wps_ubo_lite_if_pro_exists() ) {

		// When Pro plugin is outdated.
		if ( defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_PRO_VERSION' ) && version_compare( UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_PRO_VERSION, '1.3.0' ) < 0 ) {

			return 'incompatible';
		} else {

			return 'compatible';
		}
	}

	return false;
}

if ( ! function_exists( 'wps_upsell_lite_wc_help_tip' ) ) {

	/**
	 * Get tooltip.
	 *
	 * @param mixed $tip message.
	 * @since    3.0.4
	 */
	function wps_upsell_lite_wc_help_tip( $tip = '' ) {
		?>
		<span class="woocommerce-help-tip" data-tip="<?php echo esc_html( $tip ); ?>"></span>
		<?php
	}
}


/**
 * If pro Add-on is present and activated/valid.
 *
 * @param   string $description        Tooltip message.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_help_tip( $description = '' ) {

	// Run only if description message is present.
	if ( ! empty( $description ) ) {

		$allowed_html = array(
			'span' => array(
				'class'    => array(),
				'data-tip' => array(),
			),
		);

		echo wp_kses( wc_help_tip( $description ), $allowed_html );
	}
}

/**
 * This function returns just allowed html for order bump.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_allowed_html() {
	// Return the complete html elements defined by us.
	$allowed_html = array(
		'input'   => array(
			'class'       => array(
				'add_offer_in_cart',
				'offer_shown_id',
				'offer_shown_discount',
			),
			'id'          => array(
				'target_id_cart_key',
				array(),
			),
			'name'        => array(),
			'placeholder' => array(),
			'value'       => array(),
			'type'        => array( 'hidden', 'checkbox' ),
			'checked'     => array(),
			'min'         => array(),
			'max'         => array(),
		),
		'label'   => array(
			'class' => array( 'wps_upsell_bump_checkbox_container', 'wps_upsell_bump_checkbox_container', 'add_offer_in_cart' ),
			'id'    => array(),
			'value' => array(),
			'for'   => 'wps-ob-st__head-check',
		),
		'span'    => array(
			'class' => array(
				'wps_upsell_offer_arrow',
				'woocommerce-Price-amount',
				'amount',
				'woocommerce-Price-currencySymbol',
				'checkmark',
				'wps-ob_ta-o-title-text',
				'woocommerce-help-tip',
			),
			'id'    => array(),
			'value' => array(),
			'tabindex' => array(),
			'aria-label' => array(),
			'data-tip' => array(),
		),
		'br'      => '',
		'ins'     => '',
		'del'     => '',
		'h2'      => '',
		'h3' => array(),
		'strike' => array(),
		'h5'      => array(
			'class' => array(
				'add_offer_in_cart_text',
			),
		),
		'div'     => array(
			'class'                              => array(
				'wps_upsell_offer_main_wrapper',
				'wps-ob-st',
				'wps_upsell_offer_parent_wrapper',
				'wps_upsell_offer_discount_section',
				'wps_upsell_offer_wrapper',
				'wps_upsell_offer_product_section',
				'wps_upsell_offer_image',
				'wps_upsell_offer_arrow',
				'wps_upsell_offer_product_content',
				'wps_accept_offer_cla',
				'wps_upsell_offer_primary_section' => array(
					'div' => array(
						'img' => array(
							'src',
						),
					),
				),
				'wps_upsell_offer_secondary_section',
				'woocommerce-product-gallery__image',
				'wps_ubo_lite_go_pro_popup_wrap',
				'wps_ubo_lite_go_pro_popup',
				'wps_ubo_lite_go_pro_popup_head',
				'wps_ubo_lite_go_pro_popup_content',
				'wps_ubo_lite_go_pro_popup_button',
			),
			'id'                                 => array(
				'wps-ubo__temp-sec',
			),
			'value'                              => array(),
			'data-thumb'                         => array(),
			'data-thumb-alt'                     => array(),
			'woocommerce-product-gallery__image' => array(),
			// Offer quantity data ( used by templates 13/14 on a div ).
			'data-wps_qty'                       => array(),
			'data-wps_is_fixed_qty'              => array(),
			'data-qty_allowed'                   => array(),
		),
		'svg'     => array(
			'xmlns'   => array(),
			'viewbox' => array(),
			'file' => '',
		),
		'path' => array(
			'fill-rule' => array(),
			'clip-rule' => array(),
			'd' => array(),
			'fill' => array(),
		),
		'defs'    => array(),
		'style'   => array(),
		'g'       => array(
			'id' => array(),
		),
		'polygon' => array(
			'class'  => array(),
			'points' => array(),
		),
		'p'        => array(
			'class' => array(
				'wps_upsell_offer_product_price',
				'wps_upsell_offer_product_description',
				'wps_ubo_lite_go_pro_popup_text',
			),
			'id'    => array(),
			'value' => array(),
		),
		'b'       => '',
		'img'     => array(
			'class'                   => array( 'wp-post-image' ),
			'id'                      => array(),
			'src'                     => array(),
			'style'                   => array(),
			'data-id'                 => array(),
			'width'                   => array(),
			'height'                  => array(),
			'alt'                     => array(),
			'data-caption'            => array(),
			'data-src'                => array(),
			'data-large_image'        => array(),
			'data-large_image_width'  => array(),
			'data-large_image_height' => array(),
			'srcset'                  => array(),
			'sizes'                   => array(),
		),
		'a'       => array(
			'href'   => array(),
			'class'  => array(
				'wps_ubo_lite_go_pro_popup_close',
				'button',
				'wps_ubo_lite_overview_go_pro_button',
			),
			'target' => '_blank',
		),
		'select'  => array(
			'id'                    => array(),
			'class'                 => array(),
			'name'                  => array(),
			'data-attribute_name'   => array(),
			'data-show_option_none' => array(),
			'order_bump_index'      => array(),
			'order'                 => array(),
			'attribute_pa_color'    => array(),
		),
		'h4'      => array(
			'data-wps_qty'          => array(),
			'data-wps_is_fixed_qty' => array(),
			'data-qty_allowed'      => array(),
			'class'                 => array(),
		),
		'option'  => array(
			'value'    => array(),
			'selected' => array(),
		),
		'section' => array(
			'id' => array(),
			'class' => array(),
		),
		'article' => array(
			'class' => array(),
		),
		'button' => array(
			'type' => array(),
			'class' => array(),
		),
		'i' => array(
			'class' => array(),
		),
	);
	?>
	<?php
	return $allowed_html;
}

/**
 * Bump offer template 1.
 *
 * ( Default Template ).
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_1() {
	// Template 1.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#616060';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION(product_section).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '75';
	$wps_bump_upsell_global_css['product_section_img_height'] = '75';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#000000';

	// Accept Offer Section(primary_section).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#73cc12';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#FF0000';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION(secondary_section).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffdd2f';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#292626';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 2.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_2() {
	// Template 2.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#485f75';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION(product_section).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '75';
	$wps_bump_upsell_global_css['product_section_img_height'] = '75';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#000000';

	// Accept Offer Section(primary_section).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#c1f0db';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#FF0000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#485f75';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION(secondary_section).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#c1f0db';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#485f75';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 3.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_3() {
	// Template 3.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '75';
	$wps_bump_upsell_global_css['product_section_img_height'] = '75';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#000000';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#feb800';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#FF0000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#feb800';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 4.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_4() {
	// Template 4.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '125';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#000000';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#8224e3';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#FF0000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#8600c4';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	return $wps_bump_upsell_global_css;
}


/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_5() {
	// Template 5.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#81d742';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '150';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#000000';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#ee4e34';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ee4e34';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_6() {
	// Template 6.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#81d742';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '150';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#0a0a0a';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-hybrid';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_7() {
	// Template 6.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#81d742';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '150';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#0a0a0a';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-horizontal-ltr';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_8() {
	// Template 6.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#81d742';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '150';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#0a0a0a';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-horizontal-rtl';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_9() {
	// Template 6.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#81d742';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '35';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '150';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#0a0a0a';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-verticle';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_10() {
	 // Template 10.
	$wps_bump_upsell_global_css['parent_border_type']      = 'solid';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '14';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '150';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#0a0a0a';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#f5f5f5';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-verticle';

	return $wps_bump_upsell_global_css;
}


/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_11() {
	 // Template 10.
	$wps_bump_upsell_global_css['parent_border_type']      = 'solid';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#584c4c';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '14';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '150';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#0a0a0a';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#f5f5f5';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '20';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-verticle';

	return $wps_bump_upsell_global_css;
}


/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_12() {
	 // Template 10.
	$wps_bump_upsell_global_css['parent_border_type']      = 'solid';
	$wps_bump_upsell_global_css['parent_border_color']     = '#000000';
	$wps_bump_upsell_global_css['parent_background_color'] = '#d6eab9';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#81d742';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '25';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#0a0a0a';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '125';
	$wps_bump_upsell_global_css['product_section_img_height'] = '150';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '13';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#0a0a0a';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#81d742';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#000000';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '25';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '17';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-verticle';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_13() {
	 // Template 13.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#dcdcdc';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#f2f2f2';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '16';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#000000';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '120';
	$wps_bump_upsell_global_css['product_section_img_height'] = '120';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '18';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#000000';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#0091ea';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#fff';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '16';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-verticle';

	return $wps_bump_upsell_global_css;
}

/**
 * Bump offer template 5.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_template_14() {
	 // Template 13.
	$wps_bump_upsell_global_css['parent_border_type']      = 'dashed';
	$wps_bump_upsell_global_css['parent_border_color']     = '#dcdcdc';
	$wps_bump_upsell_global_css['parent_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['top_vertical_spacing']    = '10';
	$wps_bump_upsell_global_css['bottom_vertical_spacing'] = '10';

	// DISCOUNT SECTION( discount_section ).
	$wps_bump_upsell_global_css['discount_section_background_color'] = '#f2f2f2';
	$wps_bump_upsell_global_css['discount_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['discount_section_text_size']        = '16';

	// PRODUCT SECTION( product_section ).
	$wps_bump_upsell_global_css['product_section_text_color'] = '#000000';
	$wps_bump_upsell_global_css['product_section_text_size']  = '14';
	$wps_bump_upsell_global_css['product_section_img_width']  = '120';
	$wps_bump_upsell_global_css['product_section_img_height'] = '120';
	$wps_bump_upsell_global_css['product_section_price_text_size'] = '18';
	$wps_bump_upsell_global_css['product_section_price_text_color'] = '#000000';

	// Accept Offer Section( primary_section ).
	$wps_bump_upsell_global_css['primary_section_background_color'] = '#0091ea';
	$wps_bump_upsell_global_css['primary_section_arrow_color']      = '#fff';
	$wps_bump_upsell_global_css['primary_section_text_color']       = '#ffffff';
	$wps_bump_upsell_global_css['primary_section_text_size']        = '18';

	// SECONDARY SECTION( secondary_section ).
	$wps_bump_upsell_global_css['secondary_section_background_color'] = '#ffffff';
	$wps_bump_upsell_global_css['secondary_section_text_color']       = '#000000';
	$wps_bump_upsell_global_css['secondary_section_text_size']        = '16';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_bump_upsell_global_css['wps_class_template_pro']  = 'wps-verticle';

	return $wps_bump_upsell_global_css;
}
/**
 * Bump offer default global options.
 *
 * @since 1.0.0
 */
function wps_ubo_lite_default_global_options() {
	$default_global_options = array(

		'wps_bump_enable_plugin'          => 'on', // By default plugin will be enabled.
		'wps_bump_skip_offer'             => 'yes',
		'wps_ubo_offer_location'          => '_after_payment_gateways',
		'wps_ubo_offer_removal'           => 'yes',
		'wps_ubo_temp_adaption'           => 'yes',
		'wps_ubo_offer_global_css'        => '',
		'wps_ubo_offer_global_js'         => '',
		'wps_ubo_offer_price_html'        => 'regular_to_offer',
		'wps_ubo_offer_purchased_earlier' => 'no',
		'wps_bump_order_bump_limit'       => '1',
	);

	return $default_global_options;
}

/**
 * Bump offer default text fields.
 *
 * @since    1.0.0
 */
function wps_ubo_lite_offer_default_text() {
	$default_default_text = array(

		'wps_ubo_discount_title_for_fixed'   => sprintf( '%s %s %s', esc_html__( 'AT JUST', 'upsell-order-bump-offer-for-woocommerce' ), '{dc_price}', esc_html__( '!!', 'upsell-order-bump-offer-for-woocommerce' ) ),

		'wps_ubo_discount_title_for_percent' => sprintf( '%s %s', '{dc_%}', esc_html__( 'off only for you !!', 'upsell-order-bump-offer-for-woocommerce' ) ),

		'wps_bump_offer_decsription_text'    => esc_html__( 'A unique and handy product that will benefit you on your existing purchase.', 'upsell-order-bump-offer-for-woocommerce' ),

		'wps_upsell_offer_title'             => esc_html__( 'Get this exclusive offer now !!', 'upsell-order-bump-offer-for-woocommerce' ),

		'wps_upsell_bump_offer_description'  => esc_html__( 'Hey there, you can get access to this offer by just clicking the checkbox above. Add this offer to your order, you will never get such a discount on any other place on this site.', 'upsell-order-bump-offer-for-woocommerce' ),
	);

	return $default_default_text;
}

/**
 * Backward compatible default design text helper.
 *
 * @since 3.1.9
 * @return array
 */
function wps_ubo_lite_default_design_text() {
	return wps_ubo_lite_offer_default_text();
}

/**
 * Quantity of an already accepted bump offer in the cart, so the variable
 * quantity input shows the real cart quantity instead of resetting to min.
 *
 * @param string|int $order_bump_key Bump index key ( digit ).
 * @param string|int $default        Fallback quantity.
 * @return string|int
 */
function wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key = '', $default = 1 ) {
	if ( '' === (string) $order_bump_key || ( is_admin() && ! wp_doing_ajax() ) ) {
		return $default;
	}

	if ( ! function_exists( 'WC' ) || ! WC()->session || ! WC()->cart ) {
		return $default;
	}

	$cart_item_key = WC()->session->get( 'bump_offer_status_index_' . $order_bump_key );
	$cart_item     = ! empty( $cart_item_key ) ? WC()->cart->get_cart_item( $cart_item_key ) : array();

	return ! empty( $cart_item['wps_ubo_offer_product'] ) && ! empty( $cart_item['quantity'] ) ? absint( $cart_item['quantity'] ) : $default;
}

/**
 * Quantity to add for a bump offer, based on the bump's own settings.
 *
 * Fixed quantity -> the configured quantity. Variable quantity -> the
 * requested quantity kept within min / max. Otherwise -> 1.
 *
 * @param array      $single_bump Saved bump settings ( wps_ubo_bump_list item ).
 * @param string|int $requested   Quantity sent from the front end.
 * @return int
 */
function wps_ubo_lite_get_allowed_offer_qty( $single_bump = array(), $requested = 1 ) {
	$enabled = ! empty( $single_bump['wps_upsell_enable_quantity'] ) && 'yes' === $single_bump['wps_upsell_enable_quantity'];
	$type    = ! empty( $single_bump['wps_upsell_offer_quantity_type'] ) ? $single_bump['wps_upsell_offer_quantity_type'] : '';

	if ( ! $enabled ) {
		return 1;
	}

	if ( 'fixed_q' === $type ) {
		$fixed = ! empty( $single_bump['wps_upsell_bump_products_fixed_quantity'] ) ? absint( $single_bump['wps_upsell_bump_products_fixed_quantity'] ) : 1;
		return max( 1, $fixed );
	}

	if ( 'variable_q' === $type ) {
		$min = ! empty( $single_bump['wps_upsell_bump_products_min_quantity'] ) ? absint( $single_bump['wps_upsell_bump_products_min_quantity'] ) : 1;
		$max = ! empty( $single_bump['wps_upsell_bump_products_max_quantity'] ) ? absint( $single_bump['wps_upsell_bump_products_max_quantity'] ) : 0;
		$qty = max( 1, absint( $requested ), $min );
		return $max ? min( $qty, $max ) : $qty;
	}

	return 1;
}

/**
 * Find the cart item key of an accepted bump offer.
 *
 * The session key "bump_offer_status_index_{key}" can point to a different
 * index than the one the bump is rendered with ( e.g. same bump encountered
 * for multiple targets ), so fall back to the bump id saved on the cart item
 * and re-link the session key to the rendered index.
 *
 * @param string|int $order_bump_key Bump index key ( digit ).
 * @param string|int $order_bump_id  Order bump id.
 * @return string Cart item key or empty string.
 */
function wps_ubo_lite_get_offer_cart_item_key( $order_bump_key = '', $order_bump_id = '' ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return '';
	}

	if ( ! function_exists( 'WC' ) || ! WC()->session || ! WC()->cart ) {
		return '';
	}

	$session_key   = 'bump_offer_status_index_' . $order_bump_key;
	$cart_item_key = WC()->session->get( $session_key );

	if ( ! empty( $cart_item_key ) && WC()->cart->get_cart_item( $cart_item_key ) ) {
		return $cart_item_key;
	}

	if ( '' === (string) $order_bump_id ) {
		return '';
	}

	foreach ( WC()->cart->get_cart() as $key => $cart_item ) {
		if ( ! empty( $cart_item['wps_ubo_offer_product'] ) && isset( $cart_item['wps_ubo_bump_id'] ) && (string) $cart_item['wps_ubo_bump_id'] === (string) $order_bump_id ) {
			WC()->session->set( $session_key, $key );
			return $key;
		}
	}

	return '';
}

/**
 * Bump Offer Html.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	/**
	 * Text fields.
	 */
	$design_text = array();
	if ( ! empty( $bump['design_text'] ) && is_array( $bump['design_text'] ) ) {
		$design_text = $bump['design_text'];
	}
	$design_text = wp_parse_args( $design_text, wps_ubo_lite_default_design_text() );

	$title = ! empty( $design_text['wps_upsell_offer_title'] ) ? $design_text['wps_upsell_offer_title'] : '';

	$description = ! empty( $design_text['wps_upsell_bump_offer_description'] ) ? $design_text['wps_upsell_bump_offer_description'] : '';

	$product_description_text = ! empty( $design_text['wps_bump_offer_decsription_text'] ) ? $design_text['wps_bump_offer_decsription_text'] : '';

	$discount_title_fixed = ! empty( $design_text['wps_ubo_discount_title_for_fixed'] ) ? $design_text['wps_ubo_discount_title_for_fixed'] : '';

	$discount_title_percent = ! empty( $design_text['wps_ubo_discount_title_for_percent'] ) ? $design_text['wps_ubo_discount_title_for_percent'] : '';

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	// Setting to enable disable permalink.
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';
	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// SECONDARY SECTION( secondary_section ).
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';
	?>

	<?php $parent_border_width = 'double' === $parent_border_type ? '4px' : '2px'; ?>
	<?php
	$important = is_admin() ? '' : '!important';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	?>

	<!--  HTML goes down here. -->
	<style type="text/css">
		/**
		* All of the CSS for your public-facing functionality should be
		* included in this file.
		*/
		<?php echo esc_html( $order_bump_div_id ); ?> {
			display: block;
			width: 100%;
			padding-top: <?php echo esc_html( $parent_top_vertical_spacing ) . esc_html( 'px' ); ?>;
			padding-bottom: <?php echo esc_html( $parent_bottom_vertical_spacing ) . esc_html( 'px' ); ?>;
			clear: both;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_parent_wrapper {
			border: <?php echo esc_html( $parent_border_type . ' ' . $parent_border_color . ' ' . $parent_border_width ); ?>;
			margin: 0 auto;
			<?php
			if ( 'no' === $wps_ubo_template_adaption ) :
				?>
			max-width: 400px;
			<?php endif; ?>
		}

		.wps_upsell_offer_parent_wrapper {
			font-family: 'Source Sans Pro', sans-serif;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_wrapper {
			background-color: <?php echo esc_html( $parent_background_color ); ?>;
			padding: 20px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section {
			margin: 0;
			text-align: center;
			background-color: <?php echo esc_html( $discount_section_background_color ); ?>;
			line-height: 1.68;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section h3 {
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
			margin: 2px;
			padding: 1px;
			font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;
			border: none;
		}

		<?php echo esc_html( $order_bump_div_id ); ?>.wps_upsell_offer_discount_section h3 .amount {
			font-size: inherit;
			color: inherit;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section {
			text-align: left;
			display: -webkit-flex;
			display: -moz-flex;
			display: -ms-flex;
			display: -o-flex;
			display: flex;
			font-size: 16px;
			align-items: start;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section .wps_upsell_offer_product_description {
			margin: 0;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content h4 {
			display: inline-block;
			vertical-align: middle;
			font-weight: 500;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content p {
			white-space: pre-line;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> p.wps_upsell_offer_product_price {
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
			font-weight: 700;
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
			text-align: center !important;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> p.wps_upsell_offer_product_price del {
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section h4 {
			margin: 0;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			<?php
				$product_section_heading_size = is_numeric( $product_section_text_size ) ? ( (int) $product_section_text_size + 10 ) : 10;
			?>
			font-size: <?php echo esc_html( $product_section_heading_size ) . esc_html( 'px' ); ?>;
			font-weight: 300;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content {
			word-break: break-word;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section {
			align-items: center;
			background-color: <?php echo esc_html( $primary_section_background_color ); ?>;
			display: flex;
			margin: 14px auto;
			padding: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section .add_offer_in_cart_text {
			color: <?php echo esc_html( $primary_section_text_color ); ?>;
			font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>;
			margin: 0 0 0 5px;
			font-weight: 600;
			padding: 0;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_secondary_section {
			padding: 8px;
			background-color: <?php echo esc_html( $secondary_section_background_color ); ?>;
			text-align: center;
			white-space: pre-line;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_secondary_section p {
			color: <?php echo esc_html( $secondary_section_text_color ); ?>;
			margin: 0;
			font-size: <?php echo esc_html( $secondary_section_text_size ) . esc_html( 'px' ); ?>;
		}

		/* Custom checkbox container. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section .wps_upsell_bump_checkbox_container {
			cursor: pointer;
			width: auto;
			font-size: 22px;
			height: 23px;
			margin: 0 0 6px 0;
			padding-left: 35px;
			position: relative;
			-webkit-user-select: none;
			-moz-user-select: none;
			-ms-user-select: none;
			user-select: none;
		}

		/* Hide the browser's default checkbox. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input {
			position: absolute;
			opacity: 0;
			cursor: pointer;
			height: 0;
			width: 0;
		}

		/* Create a custom checkbox. */
		<?php echo esc_html( $order_bump_div_id ); ?> .checkmark {
			position: absolute;
			top: 0;
			margin: 3px;
			left: 0;
			height: 25px;
			width: 25px;
			background-color: #eeeeee;
			animation: shadow-pulse 1.5s infinite;
		}

		@keyframes shadow-pulse {
			0% {
				box-shadow: 0 0 0 1px #ffffff;
			}

			100% {
				box-shadow: 0 0 0 7px transparent;
			}
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow {
			width: 40px;
			margin-right: 4px;
			transform: scaleX(-1);
			animation: leftright 0.4s infinite ease;
			padding: 0 2px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow svg {
			width: 100%;
			height: auto;
			/* fill: #eb483f; */
			fill: <?php echo esc_html( $primary_section_arrow_color ); ?>
		}

		@keyframes leftright {
			0% {
				transform: translateX(-5px)scaleX(-1);
			}

			60% {
				transform: translateX(-2px)scaleX(-1);
			}

			100% {
				transform: translateX(-5px)scaleX(-1);
			}
		}

		/* On mouse-over, add a grey background color. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container:hover input~.checkmark {
			background-color: #ccc;
		}

		/* When the checkbox is checked, add a blue background. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark {
			background-color: #ffffff;
		}

		/* Create the checkmark/indicator (hidden when not checked). */
		<?php echo esc_html( $order_bump_div_id ); ?> .checkmark:after {
			content: "";
			position: absolute;
			display: none;
		}

		/* Show the checkmark when checked. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark:after {
			display: block;
		}

		/* Style the checkmark/indicator. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container .checkmark:after {
			left: 9px;
			top: 5px;
			width: 5px;
			height: 10px;
			border: solid #333;
			border-width: 0 3px 3px 0;
			-webkit-transform: rotate(45deg);
			-ms-transform: rotate(45deg);
			transform: rotate(45deg);
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_image {
			margin-right: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_img {
			width: <?php echo esc_html( $product_section_img_width . 'px' ); ?>;
			height: <?php echo esc_html( $product_section_img_height . 'px' ); ?>;
			max-width: 200px;
			max-height: 200px;
		}

		@media only screen and (min-width : 768px) and (max-width: 1100px) {
			.wps_upsell_offer_wrapper .wps_upsell_offer_product_section {
				flex-wrap: wrap;
				justify-content: center;
			}

			.wps_upsell_offer_wrapper .wps_upsell_offer_product_content {
				width: 100% !important;
			}
		}

		@media screen and (max-width: 480px) {
			<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content {
				margin-left: 0;
			}
		}
	</style>

	<?php

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}

	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$image_src = wp_get_attachment_image_src( get_post_thumbnail_id( $bump['id'] ), 'single-post-thumbnail' );
		$image = $image_src ? $image_src[0] : '';
	}

	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {

			$image = wc_placeholder_img_src();
		}
	}

	// Add url of the offer product in the bump info.
	$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {

		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {
			$check = 'checked';
		}
	}

	/*
	* Get price html.
	*/
	$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );

	/**
	 * Html for bump offer.
	 */
	$bumphtml = '';

	// parent wrapper start.
	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps_upsell_offer_main_wrapper wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml                .= '<div class = "wps_upsell_offer_parent_wrapper" >';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
		<div class = "wps_day_timer_block wps-timer-wrap" >
		<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_day_label">Days</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_hour_timer_block wps-timer-wrap">
		<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_hour_label">Hour</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_min_timer_block wps-timer-wrap">
		<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_min_label">Min</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_sec_timer_block wps-timer-wrap">
		<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_sec_label">Sec</div>
		</div>
		</div>';
	}
	// Countdown Timer Section End.

	// discount section start.
	$bumphtml .= '<div class = "wps_upsell_offer_discount_section" >';
	$bumphtml .= '<h3><b>' . $bump_price_html . '</b></h3>';
	$bumphtml .= '</div>';
	// discount section end.

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}
	// wrapper div start.
	$bumphtml .= '<div class = "wps_upsell_offer_wrapper" >';

	if ( 'on' === $wps_bump_enable_permalink ) {
		// product section start with permalink.
		$bumphtml .= '<div class = "wps_upsell_offer_product_section" >';
		$bumphtml .= '<div class="wps_upsell_offer_product_content"> <h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '"><a target="' . esc_html( $wps_bump_target_attr ) . '" class="wps_upsell_product_permalink" href="' . esc_url( $bump_offer_product_permalink ) . '">' . esc_html( $bump['name'] ) . '</a></h4><br>';
		$bumphtml .= '<div class = "wps_upsell_offer_image" >';
		$bumphtml .= '<a target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img class="wps_upsell_offer_img" src="' . esc_url( $image ) . '" data-id="' . $bump['id'] . '"></a>';
		$bumphtml .= '</div>';
		$bumphtml .= '<p class="wps_upsell_offer_product_price">' . $bump_offer_price . '</p>';
		if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
			$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">';
		}
		$bumphtml .= '<p class="wps_upsell_offer_product_description">' . $product_description_text . '</p></div></div>';
		// Product section ends.
	} else {
		// product section start without permalink.
		$bumphtml .= '<div class = "wps_upsell_offer_product_section" >';
		$bumphtml .= '<div class="wps_upsell_offer_product_content"> <h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . esc_html( $bump['name'] ) . '</h4><br>';
		$bumphtml .= '<div class = "wps_upsell_offer_image" >';
		$bumphtml .= '<img class="wps_upsell_offer_img" src="' . esc_url( $image ) . '" data-id="' . esc_html( $bump['id'] ) . '">';
		$bumphtml .= '</div>';
		$bumphtml .= '<p class="wps_upsell_offer_product_price">' . $bump_offer_price . '</p>';
		if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
			$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">';
		}
		$bumphtml .= '<p class="wps_upsell_offer_product_description">' . $product_description_text . '</p></div></div>';
		// Product section ends.
	}

	// Image Product Gallery.
	$wps_product_image_slider = isset( $bump['wps_ubo_offer_product_image_slider'] ) ? $bump['wps_ubo_offer_product_image_slider'] : '';
	if ( 'yes' === $wps_product_image_slider && wps_ubo_lite_if_pro_exists() && ( ( is_cart() ) || ( is_checkout() ) ) ) {
		$bumphtml  .= wps_product_image_gallery_callback( $bump['id'] );
	}

	// Creating  red arrow html.
	if ( 'on' === $wps_enable_red_arrow_feature ) {
		$wps_ubo_red_arrow_svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 198 111.52" demo="0 0 198 111.52"><defs></defs><g id="a"/><g id="b"><g id="c"><polygon class="d" points="198 25.35 198 86.17 96.62 86.17 96.62 111.52 48.36 83.64 0 55.76 48.36 27.88 96.62 0 96.62 25.35 198 25.35"/></g></g></svg>';
		$wps_ubo_red_arrow_html = '<div class="wps_upsell_offer_arrow">' . $wps_ubo_red_arrow_svg . '</div>';
	} else {
		$wps_ubo_red_arrow_html = '';
	}

	// Primary section start.
	$bumphtml .= '<div class = "wps_upsell_offer_primary_section" >';
	$bumphtml .= $wps_ubo_red_arrow_html;
	$bumphtml .= '<label class="wps_upsell_bump_checkbox_container">';
	$bumphtml .= '<input type="checkbox" ' . $check . ' name="add_offer_in_cart_checkbox" class ="add_offer_in_cart" id ="wps_checkbox_offer' . esc_html( $order_bump_key ) . '">';
	$bumphtml .= '<span class="checkmark"></span>';
	$bumphtml .= '</label>';
	$bumphtml .= '<h5 class="add_offer_in_cart_text">' . $title . '</h5>';
	$bumphtml .= '</div>';
	// Primary section end.

	// Secondary section start.
	// When don't show this when empty except for admin as it involves Live Preview.
	if ( ! empty( $description ) || is_admin() ) :
		$bumphtml .= '<div class = "wps_upsell_offer_secondary_section" ><p>' . $description . '</p></div>';
	endif;
	// Secondary section end.

	// Wrapper div end.
	$bumphtml .= '</div>';

	// Parent wrapper end.
	$bumphtml .= '</div></div>';

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}

	return $bumphtml;
}

/**
 * Fetch Bump Offer details for offer html.
 *
 * @param      string $encountered_bump_array_index     Index of the order bump encountered.
 * @param      string $wps_upsell_bump_target_key       Cart key of target product.
 * @since    1.0.0
 */
function wps_ubo_lite_fetch_bump_offer_details( $encountered_bump_array_index, $wps_upsell_bump_target_key = '' ) {

	$wps_ubo_offer_array_collection = get_option( 'wps_ubo_bump_list' );

	if ( empty( $wps_ubo_offer_array_collection ) || empty( $wps_ubo_offer_array_collection[ $encountered_bump_array_index ] ) ) {

		return;
	}

	$encountered_bump_array = $wps_ubo_offer_array_collection[ $encountered_bump_array_index ];

	$default_design_css = array(
		'parent_border_type'              => 'dashed',
		'parent_border_color'             => '#000000',
		'top_vertical_spacing'            => '10',
		'bottom_vertical_spacing'         => '10',
		'parent_background_color'         => '#ffffff',
		'discount_section_background_color' => '#ffffff',
		'discount_section_text_color'     => '#616060',
		'discount_section_text_size'      => '35',
		'product_section_text_color'      => '#0a0a0a',
		'product_section_text_size'       => '14',
		'product_section_img_width'       => '68',
		'product_section_img_height'      => '80',
		'product_section_price_text_size' => '13',
		'product_section_price_text_color' => '#000000',
		'primary_section_background_color' => '#73cc12',
		'primary_section_text_color'      => '#ffffff',
		'primary_section_arrow_color'     => '#FF0000',
		'primary_section_text_size'       => '18',
		'secondary_section_background_color' => '#ffdd2f',
		'secondary_section_text_color'    => '#292626',
		'secondary_section_text_size'     => '20',
	);

	$encountered_design_css  = isset( $encountered_bump_array['design_css'] ) && is_array( $encountered_bump_array['design_css'] ) ? $encountered_bump_array['design_css'] : array();
	$encountered_design_text = isset( $encountered_bump_array['design_text'] ) && is_array( $encountered_bump_array['design_text'] ) ? $encountered_bump_array['design_text'] : array();

	$encountered_bump_array['design_css']  = wp_parse_args( $encountered_design_css, $default_design_css );
	$encountered_bump_array['design_text'] = wp_parse_args( $encountered_design_text, wps_ubo_lite_default_design_text() );

	$wps_bump_upsell_selected_template = ! empty( $encountered_bump_array['wps_bump_upsell_selected_template'] ) ? sanitize_text_field( $encountered_bump_array['wps_bump_upsell_selected_template'] ) : '';
	$bump['template_check_select'] = $wps_bump_upsell_selected_template;

	// Countdown Timer.
	$counter_timer = ! empty( $encountered_bump_array['wps_ubo_offer_timer'] ) ? $encountered_bump_array['wps_ubo_offer_timer'] : '';

	// evergreen countdown timer.
	$evergreen_counter_timer = ! empty( $encountered_bump_array['wps_evergreen_timer_switch'] ) ? $encountered_bump_array['wps_evergreen_timer_switch'] : '';

	$product_image_gallery_slider = ! empty( $encountered_bump_array['wps_ubo_offer_product_image_slider'] ) ? $encountered_bump_array['wps_ubo_offer_product_image_slider'] : '';

	// Smart offer Upgrade.
	$smart_offer_upgrade = ! empty( $encountered_bump_array['wps_ubo_offer_replace_target'] ) ? $encountered_bump_array['wps_ubo_offer_replace_target'] : '';

	$offer_id = ! empty( $encountered_bump_array['wps_upsell_bump_products_in_offer'] ) ? sanitize_text_field( $encountered_bump_array['wps_upsell_bump_products_in_offer'] ) : '';

	$price_type     = ! empty( $encountered_bump_array['wps_upsell_offer_price_type'] ) ? $encountered_bump_array['wps_upsell_offer_price_type'] : 'no_disc';
	$discount_price = isset( $encountered_bump_array['wps_upsell_bump_offer_discount_price'] ) ? sanitize_text_field( $encountered_bump_array['wps_upsell_bump_offer_discount_price'] ) : '';

	$_product = wc_get_product( $offer_id );

	if ( empty( $_product ) ) {

		return;
	}

	$price              = $_product->get_price();
	$price_type         = ! empty( $price_type ) ? $price_type : 'no_disc';
	$price_discount     = $discount_price;
	$meta_forms_allowed = ! empty( $encountered_bump_array['wps_ubo_offer_meta_forms'] ) ? $encountered_bump_array['wps_ubo_offer_meta_forms'] : 'no';
	$meta_form_fields   = ! empty( $encountered_bump_array['meta_form_fields'] ) ? $encountered_bump_array['meta_form_fields'] : array();

	// after v2.0.1!
	$wps_upsell_offer_image = ! empty( $encountered_bump_array['wps_upsell_offer_image'] ) ? $encountered_bump_array['wps_upsell_offer_image'] : '';

	$bump = ! empty( $bump ) ? $bump : array();

	// Smart offer upgrade.
	if ( 'yes' === $smart_offer_upgrade ) {

		$bump['smart_offer_upgrade'] = 'yes';
	}

	// Countdown Timer.
	if ( 'yes' === $counter_timer ) {

		$bump['counter_timer'] = 'yes';
	}
	// Evergreen Timer.
	if ( 'yes' === $evergreen_counter_timer ) {

		$bump['evergreen_counter_timer'] = 'yes';
	}

	// Product Image Gallery.
	if ( 'yes' === $product_image_gallery_slider ) {

		$bump['wps_ubo_offer_product_image_slider'] = 'yes';
	}

	if ( is_wps_role_based_pricing_active() ) {
		if ( 'no_disc' !== $price_type ) {
			$bump_discount          = $price_discount . '+' . $price_type;
			$bump['discount_price'] = wps_ubo_lite_custom_price_html( $offer_id, $bump_discount, 'price' );
			$_product->set_price( $bump['discount_price'] );
		} else {
			$prod_obj               = wc_get_product( $offer_id );
			$prod_type              = $prod_obj->get_type();
			$bump['discount_price'] = wps_mrbpfw_role_based_price( $prod_obj->get_price(), $prod_obj, $prod_type );
			$bump['discount_price'] = wp_strip_all_tags( str_replace( get_woocommerce_currency_symbol(), '', $bump['discount_price'] ) );
			$_product->set_price( $bump['discount_price'] );
		}
	} elseif ( 'no_disc' !== $price_type ) {
		$bump_discount          = $price_discount . '+' . $price_type;
		$bump['discount_price'] = wps_ubo_lite_custom_price_html( $offer_id, $bump_discount, 'price' );
		$_product->set_price( $bump['discount_price'] );
	}

	$price_excl_tax = wc_get_price_excluding_tax( $_product );  // Price without tax.
	$price_incl_tax = wc_get_price_including_tax( $_product );  // Price with tax.

	// Got all details.
	$bump['id']                         = $offer_id;
	$bump['offer_type']                 = $offer_id;
	$bump['offer_image']                = $wps_upsell_offer_image;
	$bump['target_key']                 = $wps_upsell_bump_target_key;
	$bump['name']                       = get_the_title( $bump['id'] );
	$bump['discount_price_without_tax'] = $price_excl_tax;
	$bump['discount_price_with_tax']    = $price_incl_tax;
	$bump['price_type']                 = $price_type;
	$bump['meta_forms_allowed']         = $meta_forms_allowed;
	$bump['meta_form_fields']           = $meta_form_fields;

	if ( isset( $wps_ubo_offer_array_collection[ $encountered_bump_array_index ]['wps_upsell_enable_quantity'] ) ) {
		$bump['wps_upsell_enable_quantity']              = $wps_ubo_offer_array_collection[ $encountered_bump_array_index ]['wps_upsell_enable_quantity'];
		$bump['wps_upsell_bump_products_fixed_quantity'] = $wps_ubo_offer_array_collection[ $encountered_bump_array_index ]['wps_upsell_bump_products_fixed_quantity'];
		$bump['wps_upsell_bump_products_min_quantity']   = $wps_ubo_offer_array_collection[ $encountered_bump_array_index ]['wps_upsell_bump_products_min_quantity'];
		$bump['wps_upsell_bump_products_max_quantity']   = $wps_ubo_offer_array_collection[ $encountered_bump_array_index ]['wps_upsell_bump_products_max_quantity'];
		$bump['wps_upsell_offer_quantity_type']          = $wps_ubo_offer_array_collection[ $encountered_bump_array_index ]['wps_upsell_offer_quantity_type'];
	}

	$bump['design_text'] = ! empty( $encountered_bump_array['design_text'] ) ? $encountered_bump_array['design_text'] : array();

	$wps_bump_upsell_selected_template = ! empty( $encountered_bump_array['wps_bump_upsell_selected_template'] ) ? sanitize_text_field( $encountered_bump_array['wps_bump_upsell_selected_template'] ) : '';

	if ( ! empty( $wps_bump_upsell_selected_template ) ) {

		// Load the css of selected template.
		$template_callb_func = 'wps_ubo_lite_offer_template_' . $wps_bump_upsell_selected_template;

		$wps_bump_enable_available_design = $template_callb_func( $wps_bump_upsell_selected_template );

		$bump['design_css'] = $wps_bump_enable_available_design;
	} else {

		$bump['design_css'] = $encountered_bump_array['design_css'];
	}

	if ( is_wps_role_based_pricing_active() && ( 'no_disc' === $price_type ) ) {
		$prod_obj       = wc_get_product( $offer_id );
		$prod_type      = $prod_obj->get_type();
		$discount_price = wps_mrbpfw_role_based_price( $prod_obj->get_price(), $prod_obj, $prod_type );
	}

	if ( '%' === $price_type ) {

		if ( empty( $discount_price ) ) {

			$discount_price = 0;
		}

		$bump['bump_price_html'] = $discount_price . '%';
	} else {

		if ( 'incl' === get_option( 'woocommerce_tax_display_cart' ) ) {

			$inclusive = true;
		}

		if ( ! empty( $inclusive ) ) {

			$bump['bump_price_html']    = wc_price( $bump['discount_price_with_tax'] );
			$bump['bump_price_at_zero'] = $bump['discount_price_with_tax'];
		} else {

			$bump['bump_price_html']    = wc_price( $bump['discount_price_without_tax'] );
			$bump['bump_price_at_zero'] = $bump['discount_price_without_tax'];
		}
	}

	// Get the price criteria to set.
	$bump['discount_price'] = $discount_price . '+' . $price_type;

	return $bump;
}

/**
 * Retrieve Bump Offer location details.
 *
 * @param   string $key         The keyword for hook where to implement the order bump.
 * @since   1.0.0.
 */
function wps_ubo_lite_retrieve_bump_location_details( $key = '_after_payment_gateways' ) {

	$wps_plugin_list = get_option( 'active_plugins' );
	$wps_is_pro_active = false;
	$wps_plugin = 'checkout-for-woocommerce/checkout-for-woocommerce.php';
	if ( in_array( $wps_plugin, $wps_plugin_list ) ) {
		$wps_is_pro_active = true;
	}

	if ( ! $wps_is_pro_active ) {

		$location_details = array(
			'_before_order_summary'      => array(
				'hook'     => 'woocommerce_checkout_order_review',
				'priority' => 9,
				'name'     => 'Before Order Summary',
			),
			'_before_payment_gateways'   => array(
				'hook'     => 'woocommerce_checkout_order_review',
				'priority' => 11,
				'name'     => 'Before Payment Gateways',
			),
			'_after_payment_gateways'    => array(
				'hook'     => 'wps_ubo_after_pg_before_terms',
				'priority' => 19,
				'name'     => 'After Payment Gateways',
			),
		);

		// Check if the Stripe plugin is active.
		if ( is_plugin_active( 'woocommerce-paypal-payments/woocommerce-paypal-payments.php' ) ) {
			// If active, add the hook for Paypal.
			$location_details['_before_place_order_button'] = array(
				'hook'     => 'woocommerce_review_order_after_payment',
				'priority' => 10,
				'name'     => 'Before Place order button',
			);
		} else {
			// If not active, add the default hook.
			$location_details['_before_place_order_button'] = array(
				'hook'     => 'woocommerce_review_order_before_submit',
				'priority' => 21,
				'name'     => 'Before Place order button',
	);
}

if ( ! function_exists( 'wps_ubo_render_admin_pagination' ) ) {
	/**
	 * Render a simple, styled pagination control for admin listings.
	 *
	 * @since 3.2.0
	 *
	 * @param int    $current_page Current page number.
	 * @param int    $total_pages  Total number of pages.
	 * @param string $base_url     Base URL to append page param to.
	 * @param string $page_param   Query string key for the page (default: paged).
	 */
	function wps_ubo_render_admin_pagination( $current_page, $total_pages, $base_url, $page_param = 'paged' ) {
		$current_page = max( 1, (int) $current_page );
		$total_pages  = max( 1, (int) $total_pages );
		$page_param   = sanitize_key( $page_param );

		if ( $total_pages <= 1 ) {
			return;
		}

		$prev_url = $current_page > 1 ? add_query_arg( $page_param, $current_page - 1, $base_url ) : '';
		$next_url = $current_page < $total_pages ? add_query_arg( $page_param, $current_page + 1, $base_url ) : '';
		?>
		<div class="wps_ubo_pagination">
			<div class="wps_ubo_page_info">
				<?php
				printf(
					/* translators: 1: current page, 2: total pages */
					esc_html__( 'Page %1$d of %2$d', 'upsell-order-bump-offer-for-woocommerce' ),
					(int) $current_page,
					(int) $total_pages
				);
				?>
			</div>
			<div class="wps_ubo_page_links">
				<?php if ( ! empty( $prev_url ) ) : ?>
					<a class="button" href="<?php echo esc_url( $prev_url ); ?>">&laquo; <?php esc_html_e( 'Previous', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
				<?php endif; ?>

				<span class="wps_ubo_page_number"><?php echo esc_html( $current_page ); ?></span>

				<?php if ( ! empty( $next_url ) ) : ?>
					<a class="button" href="<?php echo esc_url( $next_url ); ?>"><?php esc_html_e( 'Next', 'upsell-order-bump-offer-for-woocommerce' ); ?> &raquo;</a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
	} else {   // Code For Comapatibility With CheckoutWC plugin.
		$location_details = array(
			'_before_order_summary'      => array(
				'hook'     => 'cfw_checkout_cart_summary',
				'priority' => 10,
				'name'     => 'Before Order Summary',
			),
			'_before_payment_gateways'   => array(
				'hook'     => 'cfw_before_payment_method_heading',
				'priority' => 11,
				'name'     => 'Before Payment Gateways',
			),
			'_after_payment_gateways'    => array(
				'hook'     => 'cfw_checkout_after_payment_methods',
				'priority' => 19,
				'name'     => 'After Payment Gateways',
			),
			'_before_place_order_button' => array(
				'hook'     => 'woocommerce_review_order_before_submit',
				'priority' => 21,
				'name'     => 'Before Place order button',
			),
		);
	}

	return $location_details[ $key ];
}

/**
 * Retrieve Bump Offer location details For the plugin Germanized for WooCommerce.
 *
 * @param   string $key         The keyword for hook where to implement the order bump.
 * @since   1.0.0.
 */
function wps_ubo_lite_retrieve_bump_location_details_for_wc_germanized_compatibility( $key = '_before_place_order_button' ) {

	$location_details = array(
		'_before_order_summary'      => array(
			'hook'     => 'woocommerce_checkout_order_review',
			'priority' => 10,
			'name'     => esc_html__( 'Before Order Summary', 'upsell-order-bump-offer-for-woocommerce' ),
		),
		'_before_payment_gateways'   => array(
			'hook'     => 'woocommerce_checkout_order_review',
			'priority' => 11,
			'name'     => esc_html__( 'Before Payment Gateways', 'upsell-order-bump-offer-for-woocommerce' ),
		),
		'_after_payment_gateways'    => array(
			'hook'     => 'woocommerce_review_order_after_payment', // here is the changes.
			'priority' => 19,
			'name'     => esc_html__( 'After Payment Gateways', 'upsell-order-bump-offer-for-woocommerce' ),
		),
		'_before_place_order_button' => array(
			'hook'     => 'woocommerce_gzd_review_order_before_submit',
			'priority' => 10,
			'name'     => esc_html__( 'Before Place order button', 'upsell-order-bump-offer-for-woocommerce' ),
		),
	);

	return $location_details[ $key ];
}

/**
 * Function for search through category.
 *
 * @param   string $category_target_id          The category id we are looking for order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_check_category_in_cart( $category_target_id = '' ) {

	// First get required category is parent or child.
	$target_parent_id = wps_ubo_lite_category_has_parent( $category_target_id );

	// Start of the loop that fetches the cart items.
	foreach ( WC()->cart->get_cart() as $cart_key => $cart_item_object ) {

		$product    = $cart_item_object['data'];
		$product_id = ! empty( $product->get_parent_id() ) ? $product->get_parent_id() : $product->get_id();
		$terms      = get_the_terms( $product_id, 'product_cat' );

		if ( ! empty( $terms ) ) {

			// Second level loop search, in case some items have several categories.
			foreach ( $terms as $term ) {

				// Category id is the product category.
				$category_id        = $term->term_id;
				$category_parent_id = $term->parent;

				if ( 'is_parent' === $target_parent_id && (string) $category_target_id === (string) $category_parent_id ) {

					// Child Category is in cart!
					return $cart_key;
				}

				// Case to trigger category for child or parent with no child category itself.
				if ( ! empty( $category_target_id ) && ( (string) $category_id === (string) $category_target_id ) ) {

					// Category is in cart!
					return $cart_key;
				}
			}
		}
	}
}

/**
 * Function for search through category.
 *
 * @param   string $cat_id      The category id we need to check.
 * @since   1.0.0
 */
function wps_ubo_lite_category_has_parent( $cat_id ) {

	/**
	 * Custom category are not handled as default taxonomies (category).
	 * They are under product_cat terms so we get all the category and fetch the
	 * required one.
	 * After that check if it is parent of not.
	 */
	$args = array(
		'taxonomy' => 'product_cat',
	);

	$product_categories = get_terms( $args );
	$category_parent    = 'is_parent';

	foreach ( $product_categories as $key => $single_category ) {

		if ( (string) $cat_id === (string) $single_category->term_id ) {

			// Required category!
			if ( ! empty( $single_category->parent ) ) {

				$category_parent = $single_category->parent;
			}

			return $category_parent;
		}
	}
}

/**
 * Function for prepare bump data in a single array.
 *
 * @param   string $product_id          The target product id to search in cart.
 * @since   1.0.0
 */
function wps_ubo_lite_check_if_in_cart( $product_id = '' ) {

	$product        = wc_get_product( $product_id );       // Offer product to be checked.
	$target_product = array();

	if ( ! empty( $product ) && $product->is_type( 'variable' ) ) {

		$available_variations = $product->get_available_variations();

		foreach ( $available_variations as $key => $value ) {

			foreach ( $value as $k => $v ) {

				if ( 'variation_id' === $k ) {

					foreach ( WC()->cart->get_cart() as $key => $val ) {

						$_product = $val['data'];

						if ( (string) $v === (string) $_product->get_id() && empty( $val['wps_discounted_price'] ) ) {

							return $key;
						}
					}
				}
			}
		}
	}

	if ( ! empty( $product_id ) ) {

		$session = WC()->session;

		if ( $session ) {
			// When a single variation or simple product are present in bumps array.
			foreach ( WC()->cart->get_cart() as $key => $val ) {

				$_product = $val['data'];

				if ( (string) $product_id === (string) $_product->get_id() && empty( $val['wps_discounted_price'] ) ) {
					return $key;
				}
			}
		}
	}
}

/**
 * Function to check similiar offer already present in cart.
 *
 * @param   string $offer_id        The offer product id if already present in cart.
 * @since   1.0.0
 */
function wps_ubo_lite_already_in_cart( $offer_id ) {

	$offer_product = wc_get_product( $offer_id );

	if ( empty( $offer_product ) ) {

		return false;
	}

	foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {

		// If offer product is a variable product.
		if ( $offer_product->has_child() ) {

			// If any variation of this parent is present return present.
			if ( ( (string) $cart_item['product_id'] === (string) $offer_id ) && empty( $cart_item['wps_discounted_price'] ) ) {

				return true;
			}
		} else if ( ! $offer_product->has_child() ) {

			// If offer id is variation or simple product.
			if ( ( ( (string) $cart_item['product_id'] === (string) $offer_id ) || ( (string) $cart_item['variation_id'] === (string) $offer_id ) ) && empty( $cart_item['wps_discounted_price'] ) ) {

				// return true on same offer.
				return true;
			}
		}
	}

	return false;
}

/**
 * Adding html for the popup to show variations.
 *
 * @param   object $product           The variable parent product.
 * @param   string $order_bump_index  The variable parent product.
 * @param   array  $meta_form_attr     The variable meta form.
 * @since   1.0.0
 */
function wps_ubo_lite_show_variation_popup( $product = '', $order_bump_index = '', $meta_form_attr = array() ) {

	$wps_all_bumps_to_check_quantity_setting = get_option( 'wps_ubo_bump_list', array() );

	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_enable_quantity'] ) ? $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_bump_products_fixed_quantity'] ) ? $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_bump_products_min_quantity'] ) ? $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_bump_products_max_quantity'] ) ? $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_offer_quantity_type'] ) ? $wps_all_bumps_to_check_quantity_setting[ $order_bump_index ]['wps_upsell_offer_quantity_type'] : '';

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}

	?>
	<!-- HTML for loader starts. -->
	<div class="wps_bump_popup_loader">
		<img src=<?php echo esc_url( UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_URL . 'public/resources/icons/loader.svg' ); ?>>
	</div>
	<!-- HTML for loader ends. -->

	<!-- HTML for popup wrapper starts. -->
	<div class="wps_bump_popup_wrapper wps_bump_popup_<?php echo esc_html( $order_bump_index ); ?>">

		<!-- HTML for popup content wrapper starts. -->
		<div class="wps_bump_popup_content">

			<!-- Inner custom wrapper starts. -->
			<div class="wps_bump_popup_inner_content">

				<!-- Close button starts. -->
				<span class="wps_bump_popup_close" offer_bump_index="<?php echo esc_html( $order_bump_index ); ?>" class="variation_id_selected">
					<img src=<?php echo esc_url( UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_URL . 'public/resources/icons/close.png' ); ?>>
				</span>
				<!-- Close button ends. -->

				<!-- Product Image starts. -->
				<div class="wps_bump_popup_image">
					<?php $allowed_html = wps_ubo_lite_allowed_html(); ?>
					<?php echo wp_kses( wps_ubo_lite_get_bump_image( $product->get_id() ), $allowed_html ); ?>
				</div>
				<!-- Product Image ends. -->

				<!-- Variation Select starts. -->
				<div class="wps_bump_popup_select">
					<p class="bump_variable_product_title wps_bump_name" data-qty_allowed="<?php echo esc_attr( $wps_upsell_enable_quantity ); ?>" data-wps_is_fixed_qty="<?php echo esc_attr( $wps_is_fixed_qty ); ?>" data-wps_qty="<?php echo esc_attr( $wps_upsell_bump_products_fixed_quantity ); ?>">
						<?php echo esc_html( $product->get_title() ); ?>
					</p>

					<?php
					$attributes = $product->get_variation_attributes();
					// Return if no attributes are present.
					if ( empty( $attributes ) ) {
						return;
					}

					$default_attributes = $product->get_default_attributes();

					?>

					<!-- Selected variation by selected fields. -->
					<input type="hidden" offer_bump_index="<?php echo esc_html( $order_bump_index ); ?>" class="variation_id_selected" value="" />

					<!-- Notification arena. -->
					<span class="wps_ubo_err_waring_for_variation" offer_bump_index=<?php echo esc_html( $order_bump_index ); ?>></span>
					<span class="wps_ubo_price_html_for_variation" offer_bump_index=<?php echo esc_html( $order_bump_index ); ?>></span>

					<!-- Printing all the variation dropdown. -->
					<?php foreach ( $attributes as $attribute_name => $options ) : ?>

						<div class="wps_ubo_input_row">
							<p class="wps_ubo_bump_attributes_name">

								<!-- In case slug is encountered. -->
								<?php $show_title = str_replace( 'pa_', '', $attribute_name ); ?>
								<?php $attribute_name = str_replace( ' ', '-', $attribute_name ); ?>
								<?php echo esc_html( ucfirst( $show_title ) ); ?>
								<?php $selected_attribute = ! empty( $default_attributes[ strtolower( $attribute_name ) ] ) ? $default_attributes[ strtolower( $attribute_name ) ] : ''; ?>
							</p>

							<?php
							// Function to return variations select html.
							$variation_dropdown = wps_ubo_lite_show_variation_dropdown(
								array(
									'options'          => $options,
									'attribute'        => $attribute_name,
									'product'          => $product,
									'selected'         => $selected_attribute,
									'id'               => 'attribute_' . strtolower( $attribute_name ),
									'class'            => 'wps_upsell_offer_variation_select',
									'order_bump_index' => $order_bump_index,
								)
							);

							// Added custom attribute hence restrict the.
							echo wp_kses( $variation_dropdown, $allowed_html );
							?>
						</div>

					<?php endforeach; ?>

					<?php apply_filters( 'wps_meta_variable_forms_allowed_submission', $order_bump_index, $meta_form_attr ); ?>

					<?php
					if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() ) {
						echo wp_kses( '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>', $allowed_html );
						echo wp_kses( '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . $wps_upsell_bump_products_min_quantity . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">', $allowed_html );
					}
					?>
					<!-- Add to cart button starts. -->
					<button name="add-to-cart" class="single_add_to_cart_button button alt wps_ubo_bump_add_to_cart_button" offer_bump_index=<?php echo esc_html( $order_bump_index ); ?>>
						<?php esc_html_e( 'Add this offer to cart', 'upsell-order-bump-offer-for-woocommerce' ); ?>
					</button>
					<!-- Add to cart button ends. -->
				</div>
				<!-- Variation Select ends. -->

			</div> <!-- Inner custom wrapper ends -->

		</div>
		<!-- HTML for popup content wrapper ends. -->

	</div>
	<!-- HTML for popup wrapper ends. -->

	<?php
}

/**
 * Check if Product Image is present or not and show.
 *
 * @param   object $product_id          Id of product for which image is to be shown.
 * @since   1.0.0
 */
function wps_ubo_lite_get_bump_image( $product_id = '' ) {

	// Get product thumbnail id.
	$image_id = get_post_thumbnail_id( $product_id );

	if ( ! empty( $image_id ) ) {

		// Get image with complete html for adding zooming effect( Variation ).
		$bump_var_image = wc_get_gallery_image_html( $image_id, true );
	} else {

		$variation_product = wc_get_product( $product_id );

		if ( ! empty( $variation_product ) ) {

			$image_id = get_post_thumbnail_id( $variation_product->get_parent_id() );

			if ( ! empty( $image_id ) ) {

				// Get image with complete html for adding zooming effect( Parent image ).
				$bump_var_image = wc_get_gallery_image_html( $image_id, true );
			} else {

				// If no image is present return the woocommerce place holder image.
				$bump_var_image = wc_placeholder_img();
			}
		} else {

			// If no image is present return the woocommerce place holder image.
			$bump_var_image = wc_placeholder_img();
		}
	}

	return $bump_var_image;
}

/**
 * Adding all html for the attributes with a dropdown.
 *
 * @param   array $args     Arguments according to which dropdown has to be made.
 * @since   1.0.0
 */
function wps_ubo_lite_show_variation_dropdown( $args = array() ) {

	$args = wp_parse_args(
		apply_filters( 'woocommerce_dropdown_variation_attribute_options_args', $args ),
		array(
			'options'          => false,
			'attribute'        => false,
			'order_bump_index' => false,
			'selected'         => false,
			'name'             => '',
			'id'               => '',
			'class'            => '',
			'show_option_none' => false,
		)
	);

	$order_bump_index      = ! empty( $args['order_bump_index'] ) ? $args['order_bump_index'] : '0';
	$options               = $args['options'];
	$product               = $args['product'];
	$attribute             = $args['attribute'];
	$name                  = $args['name'] ? $args['name'] : 'attribute_' . sanitize_title( $attribute );
	$id                    = $args['id'] ? sanitize_title( $args['id'] ) : sanitize_title( $attribute );
	$class                 = $args['class'];
	$show_option_none      = $args['show_option_none'] ? true : false;
	$show_option_none_text = $args['show_option_none'] ? $args['show_option_none'] : esc_html__( 'Choose an option', 'upsell-order-bump-offer-for-woocommerce' );

	if ( empty( $options ) && ! empty( $product ) && ! empty( $attribute ) ) {
		$attributes = $product->get_variation_attributes();
		$options    = $attributes[ $attribute ];
	}

	$html = '<select order_bump_index="' . $order_bump_index . '" order="' . esc_attr( $id ) . '" id="' . esc_attr( $id ) . '" class="' . esc_attr( sanitize_title( $class ) ) . '" name="' . esc_attr( $name ) . '" data-attribute_name="attribute_' . esc_attr( sanitize_title( $attribute ) ) . '" data-show_option_none="' . ( $show_option_none ? 'yes' : 'no' ) . '">';

	$html .= '<option value="">' . esc_html( $show_option_none_text ) . '</option>';

	if ( ! empty( $options ) ) {

		if ( $product && taxonomy_exists( $attribute ) ) {

			// Get terms if this is a taxonomy - ordered. We need the names too.
			$terms = wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'all' ) );

			foreach ( $terms as $term ) {

				if ( in_array( $term->slug, $options, true ) ) {
					$html .= '<option value="' . esc_attr( $term->slug ) . '" ' . selected( sanitize_title( $args['selected'] ), $term->slug, false ) . '>' . esc_html( apply_filters( 'woocommerce_variation_option_name', $term->name ) ) . '</option>';
				}
			}
		} else {

			foreach ( $options as $option ) {

				// This handles < 2.4.0 bw compatibility where text attributes were not sanitized.
				$selected = sanitize_title( $args['selected'] ) === $args['selected'] ? selected( $args['selected'], sanitize_title( $option ), false ) : selected( $args['selected'], $option, false );

				$html .= '<option value="' . esc_attr( $option ) . '" ' . $selected . '>' . esc_html( apply_filters( 'woocommerce_variation_option_name', $option ) ) . '</option>';
			}
		}
	}

	$html .= '</select>';

	return $html;
}

/*
============================================================================
							// compatibility with role based plugin.
============================================================================
*/


/**
 * Function to get the all rule ids depending upon the current user role.
 */
function wps_mrbpfw_get_all_rule_ids_for_current_role() {
	// Logic for calculating the new price here.
	if ( ! is_user_logged_in() ) {
		$current_role = array( 'guest' );
	} else {
		$get_current_user_role = wp_get_current_user();
		$current_role          = $get_current_user_role->roles;
	}
	$current_role_val = 0;
	$all_rules_ids = get_posts(
		array(
			'fields'         => 'ids',
			'posts_per_page' => 10,
			'post_type'      => 'mrbpfw_price_rules',
			'meta_query'     => array(
				array(
					'key'     => 'wps_mrbpfw_role',
					'value'   => $current_role[ $current_role_val ],
					'compare' => '==',
				),
				array(
					'key'     => 'wps_mrbpfw_enable_rule',
					'value'   => 'on',
					'compare' => '==',
				),
			),
		)
	);
	return $all_rules_ids;
}


/**
 * Get Total discount for the products
 *
 * @param object $product .
 * @param string $new_price .
 */
function wps_mrbpfw_get_discount_price( $product, $new_price ) {
	$all_rules_ids         = wps_mrbpfw_get_all_rule_ids_for_current_role();
	$priority_wise_rule_id = array();
	$total_discount        = '';
	if ( isset( $all_rules_ids ) && ! empty( $all_rules_ids ) && ! empty( $new_price ) ) {
		foreach ( $all_rules_ids as $key => $id ) {
			$priority                           = get_post_meta( $id, 'wps_mrbpfw_priority', true );
			$priority_wise_rule_id[ $priority ] = $id;
		}
		ksort( $priority_wise_rule_id );
		$count = 0;
		foreach ( $priority_wise_rule_id as $key => $id ) {
			++$count;
			$rule_type       = get_post_meta( $id, 'wps_mrbpfw_rule_type', true );
			$discount_type   = get_post_meta( $id, 'wps_mrbpfw_discount_type', true );
			$price           = get_post_meta( $id, 'wps_mrbpfw_price', true );
			$all_product_ids = get_post_meta( $id, 'wps_mrbpfw_all_products', true );
			floatval( $price );
			if ( $product->is_type( 'variable' ) ) {
				$product_id = $product->get_parent_id();
			} elseif ( $product->is_type( 'variation' ) ) {
				$product_id = $product->get_parent_id();
			} elseif ( $product->is_type( 'simple' ) ) {
				$product_id = $product->get_id();
			}
			if ( isset( $rule_type ) && ! empty( $rule_type ) && 'all_products' === $rule_type && ( empty( $all_product_ids ) || ( ! empty( $all_product_ids ) && in_array( $product_id, $all_product_ids, false ) ) ) ) {
				if ( isset( $price ) && ! empty( $price ) ) {
					if ( 'fixed' === $discount_type ) {
						$total_discount = $price;
					} elseif ( 'percentage' === $discount_type ) {
						$per_price = ( $new_price * $price ) / 100;
						round( $per_price, 2 );
						$total_discount = $per_price;
					}
				}
			} elseif ( isset( $rule_type ) && ! empty( $rule_type ) && 'categories' === $rule_type ) {
				$categories = get_post_meta( $id, 'wps_mrbpfw_categories', true );
				if ( isset( $categories ) && ! empty( $categories ) ) {
					if ( has_term( $categories, 'product_cat', $product->get_parent_id() ) ) {
						if ( isset( $price ) && ! empty( $price ) ) {
							if ( 'fixed' === $discount_type ) {
								$total_discount = $price;
							} elseif ( 'percentage' === $discount_type ) {
								$per_price = ( $new_price * $price ) / 100;
								round( $per_price, 2 );
								$total_discount = $per_price;
							}
						}
					}
				}
			} elseif ( isset( $rule_type ) && ! empty( $rule_type ) && 'tags' === $rule_type ) {
				$tags = get_post_meta( $id, 'wps_mrbpfw_tags', true );
				if ( isset( $tags ) && ! empty( $tags ) ) {
					if ( has_term( $tags, 'product_tag', $product->get_parent_id() ) ) {
						if ( isset( $price ) && ! empty( $price ) ) {
							if ( 'fixed' === $discount_type ) {
								$total_discount = $price;
							} elseif ( 'percentage' === $discount_type ) {
								$per_price = ( $new_price * $price ) / 100;
								round( $per_price, 2 );
								$total_discount = $per_price;
							}
						}
					}
				}
			}
			if ( 1 === $count ) {
				break;
			}
		}
	}
	return $total_discount;
}

/**
 * Function to change the product price for the product
 *
 * @param string $original_price is current product product price.
 * @param object $product is the current product object.
 * @param object $type .
 * @return $new_price which can be modify price or original price based the conditions
 */
function wps_mrbpfw_role_based_price( $original_price, $product, $type ) {
	if ( ! is_user_logged_in() ) {
		$current_role = array( 'guest' );
	} else {
		$get_current_user_role = wp_get_current_user();
		$current_role          = $get_current_user_role->roles;
	}
	if ( class_exists( 'WC_Subscriptions_Product' ) && $product->is_subscription() ) {
		return $original_price;
	}
	$current_role_val = 0;
	$rule_apply  = get_option( 'wps_mrbpfw_for_price_rule', false );
	$get_options = get_option( 'user_setting_' . $current_role[ $current_role_val ], false );
	if ( 'simple' === $product->get_type() ) {
		if ( 'r_price' === $rule_apply ) {
			$new_price = $product->get_regular_price();
		} elseif ( 's_price' === $rule_apply ) {
			$new_price = $product->get_sale_price();
		}
	} elseif ( 'variable' === $product->get_type() ) {
		if ( 'r_price' === $rule_apply ) {
			$new_price = $product->get_regular_price();
		} elseif ( 's_price' === $rule_apply ) {
			$new_price = $product->get_sale_price();
		}
	} elseif ( 'variation' === $product->get_type() ) {
		if ( 'r_price' === $rule_apply ) {
			$new_price = $product->get_regular_price();
		} elseif ( 's_price' === $rule_apply ) {
			$new_price = $product->get_sale_price();
		}
	} else {
		return $original_price;
	}
	if ( empty( $new_price ) ) {
		return $original_price;
	}
	// Logic for calculating the new price here.
	$total_discount = wps_mrbpfw_get_discount_price( $product, $new_price );
	if ( empty( $new_price ) && $new_price < 0 ) {
		return wc_price( 0 );
	}
	$args_saleprice = wp_parse_args(
		array(
			'qty'   => '',
			'price' => $product->get_sale_price(),
		)
	);
	$args_regularprice = wp_parse_args(
		array(
			'qty'   => '',
			'price' => $product->get_regular_price(),
		)
	);
	if ( isset( $rule_apply ) && 's_price' === $rule_apply && $product->is_on_sale() ) {
		$sale_price_excl_tax    = wc_get_price_excluding_tax( $product, $args_saleprice );
		$sale_price_incl_tax    = wc_get_price_including_tax( $product, $args_saleprice );
		$regular_price_excl_tax = wc_get_price_excluding_tax( $product, $args_regularprice );
		$regular_price_incl_tax = wc_get_price_including_tax( $product, $args_regularprice );
	} elseif ( isset( $rule_apply ) && 'r_price' === $rule_apply && ( $product->is_on_sale() || ! $product->is_on_sale() ) ) {
		if ( $product->is_on_sale() ) {
			$sale_price_excl_tax = wc_get_price_excluding_tax( $product, $args_saleprice );
			$sale_price_incl_tax = wc_get_price_including_tax( $product, $args_saleprice );
		}
		$regular_price_excl_tax = wc_get_price_excluding_tax( $product, $args_regularprice );
		$regular_price_incl_tax = wc_get_price_including_tax( $product, $args_regularprice );
	}
	$current_role_val = 0;
	if ( isset( $get_options ) && ! empty( $get_options ) && in_array( 'show_tax_' . $current_role[ $current_role_val ], $get_options, true ) ) {
		if ( isset( $rule_apply ) && 's_price' === $rule_apply ) {
			if ( $product->is_on_sale() ) {
				if ( isset( $total_discount ) && ! empty( $total_discount ) ) {
					$role_based_pricing = $sale_price_incl_tax - $total_discount;
				}
				$sale_price    = $sale_price_incl_tax;
				$regular_price = $regular_price_incl_tax;
			}
		} elseif ( isset( $rule_apply ) && 'r_price' === $rule_apply ) {
			if ( $product->is_on_sale() || ! $product->is_on_sale() ) {
				if ( isset( $total_discount ) && ! empty( $total_discount ) ) {
					$role_based_pricing = $regular_price_incl_tax - $total_discount;
				}
				if ( $product->is_on_sale() ) {
					$sale_price = $sale_price_incl_tax;
				}
				$regular_price = $regular_price_incl_tax;
			}
		}
	} elseif ( isset( $rule_apply ) && 's_price' === $rule_apply ) {
		if ( $product->is_on_sale() ) {
			if ( isset( $total_discount ) && ! empty( $total_discount ) ) {
				$role_based_pricing = $sale_price_excl_tax - $total_discount;
			}
			$sale_price    = $sale_price_excl_tax;
			$regular_price = $regular_price_excl_tax;
		}
	} elseif ( isset( $rule_apply ) && 'r_price' === $rule_apply ) {
		if ( $product->is_on_sale() || ! $product->is_on_sale() ) {
			if ( isset( $total_discount ) && ! empty( $total_discount ) ) {
				$role_based_pricing = $regular_price_excl_tax - $total_discount;
			}
			if ( $product->is_on_sale() ) {
				$sale_price = $sale_price_excl_tax;
			}
			$regular_price = $regular_price_excl_tax;
		}
	}
	$tax_enable = get_option( 'woocommerce_calc_taxes', false );
	$tax_label  = '';
	if ( 'yes' === $tax_enable ) {
		if ( isset( $get_options ) && ! empty( $get_options ) && in_array( 'show_tax_' . $current_role[ $current_role_val ], $get_options, true ) ) {
			$tax_label = apply_filters( 'wps_mrbpfw_tax_lable', esc_html__( 'incl.VAT', 'upsell-order-bump-offer-for-woocommerce' ) );
		} else {
			$tax_label = apply_filters( 'wps_mrbpfw_tax_lable', esc_html__( 'excl.VAT', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
	}
	if ( isset( $role_based_pricing ) && $role_based_pricing < 0 ) {
		return wc_price( 0 );
	}
	if ( function_exists( 'wps_mmcsfw_admin_fetch_currency_rates_from_base_currency' ) && ! is_admin() ) {
		if ( isset( $role_based_pricing ) ) {
			$role_based_pricing = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $role_based_pricing );
		}
		if ( isset( $sale_price ) ) {
			$sale_price = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $sale_price );
		}
		if ( isset( $regular_price ) ) {
			$regular_price = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $regular_price );
		}
	}
	$current_role_val = 0;
	if ( isset( $total_discount ) && ! empty( $total_discount ) && ! empty( $get_options ) && in_array( 'role_based_price_' . $current_role[ $current_role_val ], $get_options, true ) ) {
		if ( isset( $sale_price ) && $role_based_pricing > $sale_price && ! empty( $type ) && 'simple' === $type ) {
			return wc_price( $sale_price ) . ' ' . $tax_label;
		} else {
			return wc_price( $role_based_pricing ) . ' ' . $tax_label;
		}
	} elseif ( $product->is_on_sale() && ! empty( $get_options ) && in_array( 'on_sale_price_' . $current_role[ $current_role_val ], $get_options, true ) ) {
		return wc_price( $sale_price ) . ' ' . $tax_label;
	} elseif ( $product->is_on_sale() && ! empty( $get_options ) && in_array( 'regular_price_' . $current_role[ $current_role_val ], $get_options, true ) ) {
		return wc_price( $regular_price ) . ' ' . $tax_label;
	} elseif ( ! $product->is_on_sale() && ! empty( $get_options ) && in_array( 'regular_price_' . $current_role[ $current_role_val ], $get_options, true ) ) {
		return wc_price( $regular_price ) . ' ' . $tax_label;
	} elseif ( isset( $get_options ) && ! empty( $get_options ) && in_array( 'show_tax_' . $current_role[ $current_role_val ], $get_options, true ) ) {
		return wc_price( wc_get_price_including_tax( $product ) );
	} else {
		return wc_price( wc_get_price_excluding_tax( $product ) );
	}
}



/**
 * Function to check whether plugin is active or not.
 *
 * @return boolean
 */
function is_wps_role_based_pricing_active() {
	$active_plugin = get_option( 'active_plugins', false );
	if ( in_array( 'wps-role-based-pricing-for-woocommerce/wps-role-based-pricing-for-woocommerce.php', $active_plugin, true ) && wps_ubo_lite_if_pro_exists() ) {
		return true;
	} else {
		return false;
	}
}



/**
 * Get price html with bump offer discount
 *
 * @param   string $product_id          The offer product id.
 * @param   string $bump_discount       The bump offer discount string.
 * @param   string $get                 What to get price or price html.
 * @since   1.0.0
 */
function wps_ubo_lite_custom_price_html( $product_id = '', $bump_discount = '', $get = '' ) {

	$product = wc_get_product( $product_id );

	if ( empty( $product ) ) {

		return;
	}

	if ( is_wps_role_based_pricing_active() ) {
		$prod_obj = wc_get_product( $product_id );
		$prod_type = $prod_obj->get_type();
		$wps_price_role_based = wps_mrbpfw_role_based_price( $product->get_price(), $prod_obj, $prod_type );
		$wps_price_role_based = wp_strip_all_tags( str_replace( get_woocommerce_currency_symbol(), '', $wps_price_role_based ) );
		$orginal_price = floatval( $wps_price_role_based );
		$sale_price    = floatval( $wps_price_role_based );
		$regular_price = floatval( $wps_price_role_based );
	} else {
		$orginal_price = $product->get_price();
		$sale_price    = $product->get_sale_price();
		$regular_price = $product->get_regular_price();
	}

	// Case of variable parent product.

	if ( empty( $sale_price ) && empty( $regular_price ) ) {

		if ( 'incl' === get_option( 'woocommerce_tax_display_cart', false ) ) {

			$default_price = wc_get_price_including_tax( $product );
		} else {

			$default_price = wc_get_price_excluding_tax( $product );
		}
	}

	if ( ! empty( $bump_discount ) ) {

		$price_array    = explode( '+', $bump_discount );
		$price_type     = $price_array[1];
		$price_discount = $price_array[0];
		if ( '%' === $price_type ) {

			$price_discount = ( $price_discount > 100 ) ? 100 : $price_discount;
			$price_discount = ( $price_discount < 0 ) ? 0 : $price_discount;

			$price_discount = floatval( sanitize_text_field( $price_discount ) );

			$bump_price = (float) $orginal_price - ( (float) $orginal_price * (float) $price_discount / 100 );

			$product->set_price( $bump_price );
		} elseif ( 'fixed' === $price_type ) {

			// Just add the price with discount, tax will be added automatically.
			if ( empty( $price_discount ) ) {

				$bump_price = '0';
				$product->set_price( $bump_price );
			} else {

				$product->set_price( $price_discount );
				$bump_price = $price_discount;
			}
		} elseif ( is_wps_role_based_pricing_active() ) {
			$prod_obj = wc_get_product( $product_id );
			$prod_type = $prod_obj->get_type();
			$bump_price = wps_mrbpfw_role_based_price( $product->get_price(), $prod_obj, $prod_type );
		} else {
			$bump_price = $product->get_price();
		}
	}

	// If only bump offer price is needed.
	if ( 'price' === $get ) {
		$bump_price         = apply_filters( 'wps_ubo_convert_base_price_diffrent_currency', $bump_price );
		return $bump_price; // need to get which prce is get the divided by exchnage rate.
	}

	/**
	 * After v1.2.0 We have option to select the price html format.
	 * So before returning price html in wc_format_sale_price check the settings and create html accordingly.
	 */
	$wps_ubo_global_options = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );

	$price_formatting = ! empty( $wps_ubo_global_options['wps_ubo_offer_price_html'] ) ? $wps_ubo_global_options['wps_ubo_offer_price_html'] : 'regular_to_offer';

	$is_subscription = false;

	// Check if Subscription product.
	if ( class_exists( 'WC_Subscriptions_Product' ) && WC_Subscriptions_Product::is_subscription( $product ) ) {

		$is_subscription = true;
	}

	// Case of variable parent product.
	if ( ! empty( $default_price ) ) {

		if ( get_option( 'woocommerce_tax_display_cart', false ) === 'incl' ) {

			$bump_price = wc_get_price_including_tax( $product );
		} else {

			$bump_price = wc_get_price_excluding_tax( $product );
		}

		if ( true === $is_subscription ) {

			return $product->get_price_html();
		}
		if ( is_wps_role_based_pricing_active() ) {
			$prod_obj             = wc_get_product( $product_id );
			$prod_type            = $prod_obj->get_type();
			$wps_price_role_based = wps_mrbpfw_role_based_price( $default_price, $prod_obj, $prod_type );
		} else {
			$wps_price_role_based = 'not_active';
		}
		if ( 'no_disc' == $price_type ) {
			$bump_price = $product->get_price_html();
			return $bump_price;
		} else {
			return wc_format_sale_price( ( 'not_active' === $wps_price_role_based ) ? $default_price : $wps_price_role_based, $bump_price );
		}
	}

	// Check woocommerce settings for tax display at cart.
	if ( 'incl' === get_option( 'woocommerce_tax_display_cart', false ) ) {

		$regular_price = wc_get_price_including_tax( $product, array( 'price' => $regular_price ) );

		$sale_price = ! empty( $sale_price ) ? wc_get_price_including_tax( $product, array( 'price' => $sale_price ) ) : $regular_price;

		$bump_price = wc_get_price_including_tax( $product );
	}

	/**
	 * Here the price has been updated in case the tax must be included.
	 */

	// If regular price is to be shown.
	if ( 'regular_to_offer' === $price_formatting ) {

		if ( true === $is_subscription ) {

			return $product->get_price_html();
		}
		if ( is_wps_role_based_pricing_active() ) {
			$prod_obj             = wc_get_product( $product_id );
			$prod_type            = $prod_obj->get_type();
			$wps_price_role_based = wps_mrbpfw_role_based_price( $regular_price, $prod_obj, $prod_type );
		} else {
			$wps_price_role_based = 'not_active';
		}
		if ( 'no_disc' == $price_type ) {
			$bump_price = $product->get_price_html();
			return $bump_price;
		} else {
			return wc_format_sale_price( ( 'not_active' === $wps_price_role_based ) ? $regular_price : $wps_price_role_based, $bump_price );
		}
	} elseif ( 'sale_to_offer' === $price_formatting ) {

		if ( ! empty( $sale_price ) ) {

			if ( true === $is_subscription ) {

				$updated_html = explode( '<span class="subscription-details">', $product->get_price_html() );

				$subscription_details = ! empty( $updated_html['1'] ) ? '<span class="subscription-details">' . $updated_html['1'] : '';

				if ( is_wps_role_based_pricing_active() ) {
					$prod_obj             = wc_get_product( $product_id );
					$prod_type            = $prod_obj->get_type();
					$wps_price_role_based = wps_mrbpfw_role_based_price( $sale_price, $prod_obj, $prod_type );
				} else {
					$wps_price_role_based = 'not_active';
				}
				if ( 'no_disc' == $price_type ) {
					$bump_price = $product->get_price_html();
					return $bump_price;
				} else {
					return wc_format_sale_price( ( 'not_active' === $wps_price_role_based ) ? $sale_price : $wps_price_role_based, $bump_price ) . $subscription_details;
				}
			}

			if ( is_wps_role_based_pricing_active() ) {
				$prod_obj             = wc_get_product( $product_id );
				$prod_type            = $prod_obj->get_type();
				$wps_price_role_based = wps_mrbpfw_role_based_price( $sale_price, $prod_obj, $prod_type );
			} else {
				$wps_price_role_based = 'not_active';
			}
			if ( 'no_disc' == $price_type ) {
				$bump_price = $product->get_price_html();
				return $bump_price;
			} else {
				return wc_format_sale_price( ( 'not_active' === $wps_price_role_based ) ? $sale_price : $wps_price_role_based, $bump_price );
			}
		} else {

			if ( true === $is_subscription ) {

				return $product->get_price_html();
			}

			if ( is_wps_role_based_pricing_active() ) {
				$prod_obj             = wc_get_product( $product_id );
				$prod_type            = $prod_obj->get_type();
				$wps_price_role_based = wps_mrbpfw_role_based_price( $regular_price, $prod_obj, $prod_type );
			} else {
				$wps_price_role_based = 'not_active';
			}
			if ( 'no_disc' == $price_type ) {
				$bump_price = $product->get_price_html();
				return $bump_price;
			} else {
				return wc_format_sale_price( ( 'not_active' === $wps_price_role_based ) ? $regular_price : $wps_price_role_based, $bump_price );
			}
		}
	}
}

/**
 * Unset order bump encountered session.
 * In which Order Bump ids are saved
 * which are displayed from session.
 *
 * @since   1.4.0
 */
function wps_ubo_destroy_encountered_session() {
	// WC Session not accessible so return.
	if ( empty( WC()->session ) ) {

		return;
	}

	// Encountered session key.
	$session_keys = array(
		'encountered_bump_array',
	);

	foreach ( $session_keys as $key => $key_name ) {

		if ( null !== WC()->session->get( $key_name ) ) {

			WC()->session->__unset( $key_name );
		}
	}
}

/**
 * Destroy the only data added in session by orderbump.
 *
 * @since   1.2.0
 */
function wps_ubo_session_destroy() {
	// WC Session not accessible so return.
	if ( empty( WC()->session ) ) {

		return;
	}

	$session_keys = array(
		'encountered_bump_array',
		'encountered_bump_tarket_key_array',
		'bump_offer_status',
		'encountered_bump_array_display',
	);

	// Add respective bump status index session keys for removal.
	$encountered_bump_array = null !== WC()->session->get( 'encountered_bump_array' ) ? WC()->session->get( 'encountered_bump_array' ) : array();

	if ( ! empty( $encountered_bump_array ) && is_array( $encountered_bump_array ) ) {

		foreach ( $encountered_bump_array as $bump_id ) {

			$session_keys[] = "bump_offer_status_index_$bump_id";
		}
	}

	foreach ( $session_keys as $key => $key_name ) {

		if ( null !== WC()->session->get( $key_name ) ) {

			WC()->session->__unset( $key_name );
		}
	}
}

/**
 * Add Go pro popup.
 *
 * @param   string $location        Location of page where you want to show popup.
 * @since   1.2.0
 */
function wps_ubo_go_pro( $location = 'pro' ) {

	// Do not render upsell popup if Pro is active.
	if ( wps_ubo_lite_if_pro_exists() ) {
		return;
	}

	if ( 'pro' === $location ) {

		$message = esc_html__( 'Want some more super cool features? Unlock your power to explore more.', 'upsell-order-bump-offer-for-woocommerce' );
	} else {

		$message = esc_html__( 'Stucked to just one order bump? Unlock your power to explore more.', 'upsell-order-bump-offer-for-woocommerce' );
	}

	ob_start();
	?>
	<!-- Go pro popup wrap start. -->
	<div class="wps_ubo_lite_go_pro_popup_wrap">
		<!-- Go pro popup main start. -->
		<div class="wps_ubo_lite_go_pro_popup">
			<!-- Main heading. -->
			<div class="wps_ubo_lite_go_pro_popup_head">
				<h2><?php esc_html_e( 'Want More? Go Pro !!', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
				<!-- Close button. -->
				<a href="" class="wps_ubo_lite_go_pro_popup_close">
					<span>&times;</span>
				</a>
			</div>

			<!-- Notice icon. -->
			<div class="wps_ubo_lite_go_pro_popup_head"><img src="<?php echo esc_url( UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_URL . 'admin/resources/icons/pro.png' ); ?> ">
			</div>

			<!-- Notice. -->
			<div class="wps_ubo_lite_go_pro_popup_content">
				<p class="wps_ubo_lite_go_pro_popup_text">
					<?php echo esc_html( $message ); ?>
				</p>
				<p class="wps_ubo_lite_go_pro_popup_text">
					<?php esc_html_e( 'Go with our premium version and make unlimited numbers of order bumps. Get more smart features and make the most attractive offers with all of your products. Set Relevant offers for specific targets which will ensure customer satisfaction and higher conversion rates.', 'upsell-order-bump-offer-for-woocommerce' ); ?>
				</p>
			</div>

			<!-- Go pro button. -->
			<div class="wps_ubo_lite_go_pro_popup_button">
				<a class="button wps_ubo_lite_overview_go_pro_button" target="_blank" href="https://wpswings.com/product/upsell-order-bump-offer-for-woocommerce-pro/?utm_source=wpswings-order-bump-pro&utm_medium=order-bump-org-backend&utm_campaign=WPS-order-bump-pro"><?php echo esc_html__( 'Upgrade to Premium', 'upsell-order-bump-offer-for-woocommerce' ) . ' <span class="dashicons dashicons-arrow-right-alt"></span>'; ?></a>
			</div>
		</div>
		<!-- Go pro popup main end. -->
	</div>
	<!-- Go pro popup wrap end. -->

	<!-- Go pro popup wrap start. -->
	<div class="wps_ubo_lite_go_pro_popup_wrap_template">
		<!-- Go pro popup main start. -->
		<div class="wps_ubo_lite_go_pro_popup">
			<!-- Main heading. -->
			<div class="wps_ubo_lite_go_pro_popup_head">
				<h2><?php esc_html_e( 'Want More Templates? Go Pro !!', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
				<!-- Close button. -->
				<a href="" class="wps_ubo_lite_go_pro_popup_close">
					<span>&times;</span>
				</a>
			</div>

			<!-- Notice icon. -->
			<div class="wps_ubo_lite_go_pro_popup_head"><img src="<?php echo esc_url( UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_URL . 'admin/resources/icons/pro.png' ); ?> ">
			</div>

			<!-- Notice. -->
			<div class="wps_ubo_lite_go_pro_popup_content">
				<p class="wps_ubo_lite_go_pro_popup_text">
					<?php echo esc_html( $message ); ?>
				</p>
				<p class="wps_ubo_lite_go_pro_popup_text">
					<?php esc_html_e( 'Go with our premium version and make unlimited numbers of order bumps. Get more smart features and make the most attractive offers with all of your products. Set Relevant offers for specific targets which will ensure customer satisfaction and higher conversion rates.', 'upsell-order-bump-offer-for-woocommerce' ); ?>
				</p>
			</div>

			<!-- Go pro button. -->
			<div class="wps_ubo_lite_go_pro_popup_button">
				<a class="button wps_ubo_lite_overview_go_pro_button" target="_blank" href="https://wpswings.com/product/upsell-order-bump-offer-for-woocommerce-pro/?utm_source=wpswings-order-bump-pro&utm_medium=order-bump-org-backend&utm_campaign=WPS-order-bump-pro"><?php echo esc_html__( 'Upgrade to Premium', 'upsell-order-bump-offer-for-woocommerce' ) . ' <span class="dashicons dashicons-arrow-right-alt"></span>'; ?></a>
			</div>
		</div>
		<!-- Go pro popup main end. -->
	</div>
	<!-- Go pro popup wrap end. -->
	<?php
	$popup_html = ob_get_contents();
	ob_end_clean();
	$allowed_html = wps_ubo_lite_allowed_html();
	echo wp_kses( $popup_html, $allowed_html );
}

/**
 *  Returns product name and status.
 *
 * @param   string $product_id        Product id.
 * @since   1.2.0
 */
function wps_ubo_lite_get_title( $product_id = '' ) {

	if ( ! empty( $product_id ) ) {

		$result = esc_html__( 'Product not found', 'upsell-order-bump-offer-for-woocommerce' );

		$product = wc_get_product( $product_id );

		if ( ! empty( $product ) ) {

			if ( 'publish' !== $product->get_status() ) {

				$result = esc_html__( 'Product Unavailable', 'upsell-order-bump-offer-for-woocommerce' );
			} else {

				$result = get_the_title( $product_id );
			}
		}

		return $result;
	}
}

/**
 *  Returns bump name and id.
 *
 * @param   string $bump_id      Bump id.
 * @since   1.2.0
 */
function wps_ubo_lite_get_bump_title( $bump_id = '' ) {

	$result = esc_html__( 'Bump not found', 'upsell-order-bump-offer-for-woocommerce' );

	if ( empty( $bump_id ) ) {
		return $result;
	}

	$wps_upsell_bumps_list = get_option( 'wps_ubo_bump_list' );

	if ( empty( $wps_upsell_bumps_list ) || ! is_array( $wps_upsell_bumps_list ) ) {
		return $result;
	}

	if ( ! isset( $wps_upsell_bumps_list[ $bump_id ] ) || ! is_array( $wps_upsell_bumps_list[ $bump_id ] ) ) {
		return $result;
	}

	$bump_data = $wps_upsell_bumps_list[ $bump_id ];

	if ( isset( $bump_data['wps_upsell_bump_status'] ) && 'yes' !== $bump_data['wps_upsell_bump_status'] ) {
		return esc_html__( 'Bump Unavailable / Bump Not Live', 'upsell-order-bump-offer-for-woocommerce' );
	}

	if ( isset( $bump_data['wps_upsell_bump_name'] ) && ! empty( $bump_data['wps_upsell_bump_name'] ) ) {
		$result = $bump_data['wps_upsell_bump_name'];
	}

	return $result;
}

/**
 *  Returns product name and status.
 *
 * @param   string $coupon_id        Coupon id.
 * @since   1.2.0
 */
function wps_ubo_lite_get_coupon_title( $coupon_id = '' ) {

	if ( ! empty( $coupon_id ) ) {

		$result = esc_html__( 'Coupon not found', 'upsell-order-bump-offer-for-woocommerce' );

		$coupon = new WC_Coupon( $coupon_id );

		if ( ! empty( $coupon ) && 'shop_coupon' === get_post_type( $coupon_id ) ) {

			if ( 'publish' !== get_post_status( $coupon_id ) ) {

				$result = esc_html__( 'Coupon Unavailable', 'upsell-order-bump-offer-for-woocommerce' );
			} else {

				$result = get_the_title( $coupon_id );
			}
		}

		return $result;
	}
}

/**
 *  Returns category name and existance.
 *
 * @param   string $cat_id        Category id.
 * @since   1.2.0
 */
function wps_ubo_lite_getcat_title( $cat_id = '' ) {

	if ( ! empty( $cat_id ) ) {

		$result = esc_html__( 'Category not found', 'upsell-order-bump-offer-for-woocommerce' );

		$category_name = get_the_category_by_ID( $cat_id );

		if ( ! empty( $category_name ) ) {

			$result = $category_name;
		}

		return $result;
	}
}

/**=================================================================================================
								Customised functions for next update.
								Have been called in public files only.
===================================================================================================*/

/**
 *  Displays Order bump and its variation popup.
 *
 * @param   string $key                                        Key of encountered order bump array.
 * @param   string $encountered_respective_target_key          Target product key for same order bump.
 * @param   int    $encountered_order_bump_id                  Single order bump id.
 * @since   1.4.0
 */
function wps_ubo_analyse_and_display_order_bump(
	$key,
	$encountered_respective_target_key,
	?int $encountered_order_bump_id = null
) {

	if ( empty( $encountered_order_bump_id ) ) {

		return;
	}

	// Fetch Order Bump Details from Order Bump ID.
	$wps_ubo_offer_array_collection = get_option( 'wps_ubo_bump_list' );
	$bump = wps_ubo_lite_fetch_bump_offer_details( $encountered_order_bump_id, $encountered_respective_target_key ); // details of the all template chnage is here.
	$encountered_bump_array = $wps_ubo_offer_array_collection[ $encountered_order_bump_id ];
	if ( empty( $bump ) ) {

		return;
	}

	// As just going to display the Order Bump.
	if ( null === WC()->session->get( 'encountered_bump_array_display' ) ) {

		WC()->session->set( 'encountered_bump_array_display', 'true' );
	}

	/**
	 * Fires when an order bump is shown to the visitor, after its visibility checks passed.
	 *
	 * @since 3.2.0
	 * @param array $bump_ids Order bump ids being shown.
	 */
	do_action( 'wps_ubo_bump_offers_shown', array( $encountered_order_bump_id ) );

	/**
	 * Lets an alternative format (e.g. gamified spin wheel / scratch card) print
	 * its own output instead of the standard bump. Return true when handled.
	 *
	 * @since 3.1.8
	 * @param bool   $handled                           Whether output was handled.
	 * @param int    $encountered_order_bump_id         Bump id.
	 * @param string $encountered_respective_target_key Target cart key.
	 * @param mixed  $key                               Bump key.
	 */
	if ( apply_filters( 'wps_ubo_bump_offer_output_handled', false, $encountered_order_bump_id, $encountered_respective_target_key, $key ) ) {
		return;
	}

	// Fetch Order Bump HTML from Order Bump Details.
	// Key for handling Mulitple Order Bumps.
	$encountered_bump_array = $wps_ubo_offer_array_collection[ $encountered_order_bump_id ];
	$wps_bump_upsell_selected_template = ! empty( $encountered_bump_array['wps_ubo_selected_template'] ) ? sanitize_text_field( $encountered_bump_array['wps_ubo_selected_template'] ) : '';

	if ( '3' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_3( $bump, $encountered_order_bump_id, $key );
	} elseif ( '4' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_4( $bump, $encountered_order_bump_id, $key );
	} elseif ( '5' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_5( $bump, $encountered_order_bump_id, $key );
	} elseif ( '6' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_pro_6( $bump, $encountered_order_bump_id, $key );
	} elseif ( '7' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_pro_6( $bump, $encountered_order_bump_id, $key );
	} elseif ( '8' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_pro_6( $bump, $encountered_order_bump_id, $key );
	} elseif ( '9' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_pro_6( $bump, $encountered_order_bump_id, $key );
	} elseif ( '10' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_10( $bump, $encountered_order_bump_id, $key );
	} elseif ( '11' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_11( $bump, $encountered_order_bump_id, $key );
	} elseif ( '12' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_12( $bump, $encountered_order_bump_id, $key );

	} elseif ( '13' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_13( $bump, $encountered_order_bump_id, $key );
	} elseif ( '14' == $wps_bump_upsell_selected_template ) {

		$bumphtml = wps_ubo_lite_bump_offer_html_14( $bump, $encountered_order_bump_id, $key );
	}  
	
	else {
		$bumphtml = wps_ubo_lite_bump_offer_html( $bump, $encountered_order_bump_id, $key );
	}

	$allowed_html = wps_ubo_lite_allowed_html();

	/**
	 * Fires before the standard bump HTML is printed.
	 *
	 * @since 3.1.8
	 * @param int   $encountered_order_bump_id Bump id.
	 * @param array $bump                      Bump details.
	 */
	do_action( 'wps_ubo_before_bump_offer_html', $encountered_order_bump_id, $bump );

	if ( '11' != $wps_bump_upsell_selected_template ) {
		echo wp_kses( $bumphtml, $allowed_html );
	} else {
		// Suppress PHPCS warning about escaping output.
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Reason for ignoring the escaping rule.
		echo wp_kses( $bumphtml, $allowed_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped.
	}

	$offer_product = wc_get_product( $bump['id'] );

	$meta_form_attr = array(
		'meta_forms_allowed' => ! empty( $bump['meta_forms_allowed'] ) ? $bump['meta_forms_allowed'] : 'no',
		'meta_form_fields'   => ! empty( $bump['meta_form_fields'] ) ? $bump['meta_form_fields'] : array(),
	);

	// For variable offer products.
	if ( $offer_product->has_child() ) {
		wps_ubo_lite_show_variation_popup( $offer_product, $key, $meta_form_attr );
	}

	/**
	 * Fires after the standard bump HTML is printed.
	 *
	 * @since 3.1.8
	 * @param int   $encountered_order_bump_id Bump id.
	 * @param array $bump                      Bump details.
	 */
	do_action( 'wps_ubo_after_bump_offer_html', $encountered_order_bump_id, $bump );
}

/**
 * Bump Offer Html For Elegant Summers.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_13( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';   // Discount Title. for fixes price.

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : ''; // Discount Title. for percentage price.

	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';   // Lead Title.

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	// Setting to enable disable permalink.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];   // Offer Description.
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';

	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '#fff';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// SECONDARY SECTION( secondary_section ).
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	$bump_offer_product_permalink = '';

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	// Add url of the offer product in the bump info.
	if ( 'on' == $wps_bump_enable_permalink ) {
		$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );
	}

	$parent_border_width = 'double' === $parent_border_type ? '4px' : '2px';

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {
		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	$important = is_admin() ? '' : '!important';

	// Qty changed value.
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';

	// Image Link purpose.
	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}
	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$thumbnail_id = get_post_thumbnail_id( $bump['id'] );
		$image_src = $thumbnail_id ? wp_get_attachment_image_src( $thumbnail_id, 'single-post-thumbnail' ) : null;

		if ( $image_src && isset( $image_src[0] ) ) {
			$image = $image_src[0];
		}
	}
	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {
			$image = wc_placeholder_img_src();
		}
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	/*
	* Get price html.
	*/
		$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );
		$description = $bump['design_text']['wps_upsell_bump_offer_description'];   // Offer Description.
		$product_description_text = $bump['design_text']['wps_bump_offer_decsription_text'];
		$secondary_description_display = ( ! empty( $description ) || is_admin() ) ? 'block' : 'none';
		$product_price_bottom_margin   = ! empty( $product_description_text ) ? '10px' : '0';

	$bumphtml = '';

	/*
		* Get price html.
		*/
	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps_upsell_offer_main_wrapper wps_new_template_12 wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml                .= '<div class = "wps_upsell_offer_parent_wrapper" >';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
			<div class = "wps_day_timer_block wps-timer-wrap" >
			<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_day_label">Days</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_hour_timer_block wps-timer-wrap">
			<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_hour_label">Hour</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_min_timer_block wps-timer-wrap">
			<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_min_label">Min</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_sec_timer_block wps-timer-wrap">
			<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_sec_label">Sec</div>
			</div>
			</div>';
	}
	// Countdown Timer Section End.

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}

	$bumphtml .= '<div class="wps-uob_temp-main wps-uob_template-salt" id="wps-uob_template-salt">
		<div class="wps-ob_temp" id="wps-ob_temp">
			<div class="wps-ob_temp-wrap">
			<div class="wps-ob_ta-offer">' . $bump_price_html . '</div>
				<div class="wps-ob_temp-in">
					<input type="checkbox" id="wps-ob_temp-check">';

	if ( 'on' === $wps_bump_enable_permalink ) {
		$bumphtml .= '<a class="wps-ob_ta-p-img-link" target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img src="' . esc_url( $image ) . '" alt="product image" class="wps-ob_ta-p-img"></a>';

		$bumphtml .= '<div class="wps-ob_ta-content"><div class="wps-ob_ta-p-name wps_bump_name bump-offer-product-name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '"><a target="' . esc_html( $wps_bump_target_attr ) . '" class="wps_upsell_product_permalink" href="' . esc_url( $bump_offer_product_permalink ) . '">' . $bump['name'] . '</a></div>';
		} else {

			$bumphtml .= '<img src="' . esc_url( $image ) . '" alt="product image" class="wps-ob_ta-p-img">';

			$bumphtml .= '<div class="wps-ob_ta-p-name wps_bump_name bump-offer-product-name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . $bump['name'] . '</div>';
		}

		
		$bumphtml .= '<div class="wps-ob_ta-p-price">' . $bump_offer_price . '</div>
		<div class="wps-ob_ta-p-desc">' . $product_description_text . '</div>
		
				
			';
	if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
		$bumphtml .= '<div class = "wps_variable_qty_temp_12"><label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
		$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '"></div>';
	}
		$bumphtml .= '</div></div>';
		
		// Image Product Gallery.
		$wps_product_image_slider = isset( $bump['wps_ubo_offer_product_image_slider'] ) ? $bump['wps_ubo_offer_product_image_slider'] : '';
		if ( 'yes' === $wps_product_image_slider && wps_ubo_lite_if_pro_exists() && ( ( is_cart() ) || ( is_checkout() ) ) ) {
			$bumphtml  .= wps_product_image_gallery_callback( $bump['id'] );
		}
		$bumphtml .= '<div class="wps-ob_ta-o-desc">' . $description . '</div><div class="wps-ob_ta-o-title">';
		// Creating  red arrow html.
			if ( 'on' === $wps_enable_red_arrow_feature ) {
				$wps_ubo_red_arrow_svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 198 111.52" demo="0 0 198 111.52"><defs></defs><g id="a"/><g id="b"><g id="c"><polygon class="d" points="198 25.35 198 86.17 96.62 86.17 96.62 111.52 48.36 83.64 0 55.76 48.36 27.88 96.62 0 96.62 25.35 198 25.35"/></g></g></svg>';
				$bumphtml .= '<div class="wps_upsell_offer_arrow">' . $wps_ubo_red_arrow_svg . '</div>';
			} else {
				$wps_ubo_red_arrow_html = '';
			}
		$bumphtml .= '<input name="add_offer_in_cart_checkbox"  type="checkbox" ' . $check . ' id ="wps_checkbox_offer' . esc_html( $order_bump_key ) . '" class="wps-ubo__temp-prod-check add_offer_in_cart"><span class="wps-ob_ta-o-title-text">' . $title . '</span></div>
			</div>
		</div></div>';

	$bumphtml .= '</div></div>'; // end div close.

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}
	?>
	<style>
		.wrapup_order_bump:has(<?php echo esc_html( $order_bump_div_id ); ?>) {
			width: 100%;
		}
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_ubo_bump_offer_preview .wps-ob_temp-main {
			max-width: 420px;
			margin: auto;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_variable_qty_temp_12 {
			text-align: left;
			padding: 0;
			margin: 10px 0 0;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_variable_qty_temp_12 label {
			margin: 0 8px 0 0;
			font-size: 14px;
			display: inline-block;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_variable_qty_temp_12 .wps_input_quantity {
			line-height: 1;
			padding: 5px;
			font-size: 16px;
			background: transparent;
			border: 1.5px solid #dcdcdc;
			box-shadow: none;
			border-radius: 5px;
			height: 30px;
			max-width: 60px;
			margin: 0;
			display: inline-block;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow {
			width: 40px;
			margin-right: 4px;
			transform: scaleX(-1);
			animation: leftright 0.4s infinite ease;
			padding: 0 2px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow svg {
			width: 100%;
			height: auto;
			fill: <?php echo esc_html( $primary_section_arrow_color ); ?>
		}

			<?php echo esc_html( $order_bump_div_id ); ?> {
				display: block;
				width: 100%;
				padding-top: <?php echo esc_html( $parent_top_vertical_spacing ) . esc_html( 'px' ); ?>;
				padding-bottom: <?php echo esc_html( $parent_bottom_vertical_spacing ) . esc_html( 'px' ); ?>;
				clear: both;
				container-type: inline-size;
				container-name: bump-box;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp {
				border: <?php echo esc_html( $parent_border_type . ' ' . $parent_border_color . ' ' . $parent_border_width ); ?>;/* Dynamic */
				overflow: hidden;
				border-radius: 8px;
				margin: 15px 0;
				position: relative;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp.wps-ob_checked {
				border: 2px solid <?php echo esc_html( $primary_section_background_color ); ?>;
				border-top: none;
				border-bottom: none;
				border-radius: 8px;
			}

			<?php echo esc_html( $order_bump_div_id ); ?>  #wps-ob_temp .wps-ob_temp-wrap {
				background: <?php echo esc_html( $parent_background_color ); ?>; /* Dynamic */
	    		padding: 15px;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_temp-in a.wps-ob_ta-p-img-link {
				flex: 0 0 <?php echo esc_html( $product_section_img_width . 'px' ); ?>; /* Dynamic */
				max-width: <?php echo esc_html( $product_section_img_width . 'px' ); ?>;  /* Dynamic */
				max-height: <?php echo esc_html( $product_section_img_height . 'px' ); ?>; /* Dynamic */
				border-radius: 8px;
				display: inline-block;
				margin: 0;
				border: 3px solid #fff;
			overflow: hidden;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp img.wps-ob_ta-p-img {
			width: 100%;
			height: 100%;
			object-fit: cover;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_temp-in {
			display: flex;
			gap: 10px;
			border-bottom: 1.5px dashed #dcdcdc;
			margin: 0 0 15px;
			padding: 0 0 15px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp #wps-ob_temp-check {
			display: none;
		}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-name {
				font-size: 18px;
				margin: 0 0 5px;
				font-weight: 600;
				line-height: 1.25;
				color: <?php echo esc_html( $product_section_text_color ); ?>;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-name a {
				color: <?php echo esc_html( $product_section_text_color ); ?>;
				text-decoration: none;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-name a:hover {
				color: <?php echo esc_html( $primary_section_background_color ); ?>;
				text-decoration: underline;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-price {
				font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>; /* Dynamic */
				color: <?php echo esc_html( $product_section_price_text_color ); ?>;
				margin: 0 0 <?php echo esc_html( $product_price_bottom_margin ); ?>; /* Dynamic */
			}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-price del {
			color: #6c6c6c;
			font-weight: normal;
			margin: 0 5px 0 0;
		}

				<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-desc {
					font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;  /* Dynamic */
					line-height: 1.5;
					white-space: pre-line;
					font-weight: 400;
					opacity: 0.8;
					color: <?php echo esc_html( $product_section_text_color ); ?>;  /* Dynamic */
				}


			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-desc {
				font-size: <?php echo esc_html( $secondary_section_text_size ) . esc_html( 'px' ); ?>; /* Dynamic */
				line-height: 1.5;
				font-weight: 400;
				color: <?php echo esc_html( $secondary_section_text_color ); ?>; /* Dynamic */
				background: <?php echo esc_html( $secondary_section_background_color ); ?>;
				opacity: 0.8;
				margin: 0 0 10px;
				display: <?php echo esc_html( $secondary_description_display ); ?>; /* Dynamic */
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-offer {
				background: <?php echo esc_html( $discount_section_background_color ); ?>;/* Dynamic */
				text-align: left;
				padding: 5px 10px;
				line-height: 1.25;
				font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;/* Dynamic */
				color: <?php echo esc_html( $discount_section_text_color ); ?>;/* Dynamic */
				font-weight: 400;
				letter-spacing: 0.4px;
				margin: 0 0 10px 0;
			border-radius: 6px;
			border: 1.5px solid #dcdcdc;
			max-width: calc(100% - 40px);
			box-sizing: border-box;
		}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp:after {
				content: '';
				position: absolute;
				top: 0;
				width: 20px;
				height: 45px;
				right: 15px;
				background: <?php echo esc_html( $primary_section_background_color ); ?>; /* Dynamic */
				clip-path: polygon(100% 0, 100% 100%, 50% calc(100% - 5px), 0 100%, 0 0);
				box-shadow: 0 5px 5px rgba(0, 0, 0, 0.1);
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title {
				padding: 15px;
				color: <?php echo esc_html( $primary_section_text_color ); ?>; /* Dynamic */
				background: <?php echo esc_html( $primary_section_background_color ); ?>; /* Dynamic */
				font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>; /* Dynamic */
				font-weight: 600;
				border-radius: 6px;
				line-height: 1.3;
				cursor: pointer;
				display: flex;
				align-items: flex-start;
				gap: 10px;
				margin: 0;
				position: relative;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title:after {
			content: '';
			position: absolute;
			bottom: 0;
			left: 15px;
			right: 15px;
			height: 4px;
			background: linear-gradient(90deg, transparent, #fff, transparent);
			opacity: 0.4;
		}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title input[type=checkbox] {
				margin: 2px 0 0;
				width: 20px;
				flex: 0 0 20px;
				height: 20px;
				border: 1.5px solid <?php echo esc_html( $primary_section_background_color ); ?>;
				appearance: none;
				background: #fff;
				border-radius: 4px;
				position: relative;
				transition: all 0.2s linear;
		}

			/* Checked: show a tick ( was an inset square in the bar colour, which looked unchecked ). */
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title input[type=checkbox]:checked::before,
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title input[type=checkbox]:not(:checked):hover::before,
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title:hover>input[type=checkbox]:not(:checked)::before {
				content: '';
				position: absolute;
				left: 5.5px;
				top: 1.5px;
				width: 5px;
				height: 10px;
				border: solid <?php echo esc_html( $primary_section_background_color ); ?>;
				border-width: 0 2.5px 2.5px 0;
				transform: rotate(45deg);
				box-sizing: content-box;
			}

			/* Unchecked hover: faint tick preview. */
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title input[type=checkbox]:not(:checked):hover::before,
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title:hover>input[type=checkbox]:not(:checked)::before {
				opacity: 0.35;
			}

		@container bump-box (max-width: 400px) {
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_temp-in {
				flex-direction: column;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_temp-in a.wps-ob_ta-p-img-link {
				flex: 1;
				max-width: 100%;
				max-height: 400px;
			}
		}
	</style>
	<?php
	return $bumphtml;
}


/**
 * Bump Offer Html For Elegant Summers.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_14( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';   // Discount Title. for fixes price.

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : ''; // Discount Title. for percentage price.

	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';   // Lead Title.

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	// Setting to enable disable permalink.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];   // Offer Description.
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';

	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '#fff';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// SECONDARY SECTION( secondary_section ).
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	$bump_offer_product_permalink = '';

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	// Add url of the offer product in the bump info.
	if ( 'on' == $wps_bump_enable_permalink ) {
		$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );
	}

	$parent_border_width = 'double' === $parent_border_type ? '4px' : '2px';

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {
		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	$important = is_admin() ? '' : '!important';

	// Qty changed value.
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';

	// Image Link purpose.
	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}
	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$thumbnail_id = get_post_thumbnail_id( $bump['id'] );
		$image_src = $thumbnail_id ? wp_get_attachment_image_src( $thumbnail_id, 'single-post-thumbnail' ) : null;

		if ( $image_src && isset( $image_src[0] ) ) {
			$image = $image_src[0];
		}
	}
	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {
			$image = wc_placeholder_img_src();
		}
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	/*
	* Get price html.
	*/
		$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );
		$description = $bump['design_text']['wps_upsell_bump_offer_description'];   // Offer Description.
		$product_description_text = $bump['design_text']['wps_bump_offer_decsription_text'];
		$secondary_description_display = ( ! empty( $description ) || is_admin() ) ? 'block' : 'none';
		$product_price_bottom_margin   = ! empty( $product_description_text ) ? '10px' : '0';

	$bumphtml = '';

	/*
		* Get price html.
		*/
	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps-template-14 wps_upsell_offer_main_wrapper wps_new_template_12 wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml                .= '<div class = "wps_upsell_offer_parent_wrapper" >';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
			<div class = "wps_day_timer_block wps-timer-wrap" >
			<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_day_label">Days</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_hour_timer_block wps-timer-wrap">
			<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_hour_label">Hour</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_min_timer_block wps-timer-wrap">
			<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_min_label">Min</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_sec_timer_block wps-timer-wrap">
			<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_sec_label">Sec</div>
			</div>
			</div>';
	}
	// Countdown Timer Section End.

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}

	$bumphtml .= '<div class="wps-uob_temp-main wps-uob_template-salt" id="wps-uob_template-salt">
		<div class="wps-ob_temp" id="wps-ob_temp">
			<div class="wps-ob_temp-wrap">
			<div class="wps-ob_ta-offer">' . $bump_price_html . '</div>
				<div class="wps-ob_temp-in">
					<input type="checkbox" id="wps-ob_temp-check">';

	if ( 'on' === $wps_bump_enable_permalink ) {
		$bumphtml .= '<a class="wps-ob_ta-p-img-link" target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img src="' . esc_url( $image ) . '" alt="product image" class="wps-ob_ta-p-img"></a>';

		$bumphtml .= '<div class="wps-ob_ta-content"><div class="wps-ob_ta-p-name wps_bump_name bump-offer-product-name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '"><a target="' . esc_html( $wps_bump_target_attr ) . '" class="wps_upsell_product_permalink" href="' . esc_url( $bump_offer_product_permalink ) . '">' . $bump['name'] . '</a></div>';
		} else {

			$bumphtml .= '<img src="' . esc_url( $image ) . '" alt="product image" class="wps-ob_ta-p-img">';

			$bumphtml .= '<div class="wps-ob_ta-p-name wps_bump_name bump-offer-product-name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . $bump['name'] . '</div>';
		}

		
		$bumphtml .= '<div class="wps-ob_ta-p-price">' . $bump_offer_price . '</div>
		<div class="wps-ob_ta-p-desc">' . $product_description_text . '</div>
		
				
			';
	if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
		$bumphtml .= '<div class = "wps_variable_qty_temp_12"><label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
		$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '"></div>';
	}
		$bumphtml .= '</div></div>';
		
		// Image Product Gallery.
		$wps_product_image_slider = isset( $bump['wps_ubo_offer_product_image_slider'] ) ? $bump['wps_ubo_offer_product_image_slider'] : '';
		if ( 'yes' === $wps_product_image_slider && wps_ubo_lite_if_pro_exists() && ( ( is_cart() ) || ( is_checkout() ) ) ) {
			$bumphtml  .= wps_product_image_gallery_callback( $bump['id'] );
		}
		$bumphtml .= '<div class="wps-ob_ta-o-desc">' . $description . '</div><div class="wps-ob_ta-o-title">';
		// Creating  red arrow html.
			if ( 'on' === $wps_enable_red_arrow_feature ) {
				$wps_ubo_red_arrow_svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 198 111.52" demo="0 0 198 111.52"><defs></defs><g id="a"/><g id="b"><g id="c"><polygon class="d" points="198 25.35 198 86.17 96.62 86.17 96.62 111.52 48.36 83.64 0 55.76 48.36 27.88 96.62 0 96.62 25.35 198 25.35"/></g></g></svg>';
				$bumphtml .= '<div class="wps_upsell_offer_arrow">' . $wps_ubo_red_arrow_svg . '</div>';
			} else {
				$wps_ubo_red_arrow_html = '';
			}
		$bumphtml .= '<input name="add_offer_in_cart_checkbox"  type="checkbox" ' . $check . ' id ="wps_checkbox_offer' . esc_html( $order_bump_key ) . '" class="wps-ubo__temp-prod-check add_offer_in_cart"><span class="wps-ob_ta-o-title-text">' . $title . '</span></div>
			</div>
		</div></div>';

	$bumphtml .= '</div></div>'; // end div close.

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}
	?>
	<style>
		.wrapup_order_bump:has(<?php echo esc_html( $order_bump_div_id ); ?>) {
			width: 100%;
		}
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_ubo_bump_offer_preview .wps-ob_temp-main {
			max-width: 420px;
			margin: auto;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_variable_qty_temp_12 {
			text-align: left;
			padding: 0;
			margin: 10px 0 0;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_variable_qty_temp_12 label {
			margin: 0 8px 0 0;
			font-size: 14px;
			display: inline-block;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_variable_qty_temp_12 .wps_input_quantity {
			line-height: 1;
			padding: 5px;
			font-size: 16px;
			background: transparent;
			border: 1.5px solid #dcdcdc;
			box-shadow: none;
			border-radius: 5px;
			height: 30px;
			max-width: 60px;
			margin: 0;
			display: inline-block;
		}

			@keyframes leftright {
			0% {
				transform: translateX(-10px)scaleX(-1);
			}

			60% {
				transform: translateX(0)scaleX(-1);
			}

			100% {
				transform: translateX(-10px)scaleX(-1);
			}
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow {
			width: 45px;
			flex : 0 0 45px;
			margin-right: 4px;
			transform: scaleX(-1);
			animation: leftright 0.8s infinite ease;
			padding: 0;		
			margin-left: -15px;
			    display: flex;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow svg {
			width: 80%;
			height: auto;
			fill: <?php echo esc_html( $primary_section_arrow_color ); ?>
		}

			<?php echo esc_html( $order_bump_div_id ); ?> {
				display: block;
				width: 100%;
				padding-top: <?php echo esc_html( $parent_top_vertical_spacing ) . esc_html( 'px' ); ?>;
				padding-bottom: <?php echo esc_html( $parent_bottom_vertical_spacing ) . esc_html( 'px' ); ?>;
				clear: both;
				container-type: inline-size;
				container-name: bump-box;
			}

			<?php echo esc_html( $order_bump_div_id ); ?>   #wps-ob_temp {

				overflow: visible;
				border-radius: 8px;
				margin: 15px 0;
				position: relative;
				background: <?php echo esc_html( $parent_background_color ); ?>; /* Dynamic */
				border: 2px solid #2D5EA8;
                box-shadow: 0 0 10px rgb(45 94 168 / 43%);
  
    

			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp.wps-ob_checked {
				border: 2px solid <?php echo esc_html( $primary_section_background_color ); ?>;
				border-top: none;
				border-bottom: none;
				border-radius: 8px;
			}

			<?php echo esc_html( $order_bump_div_id ); ?>  #wps-ob_temp .wps-ob_temp-wrap {
				
	    		padding: 15px;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_temp-in a.wps-ob_ta-p-img-link {
				flex: 0 0 <?php echo esc_html( $product_section_img_width . 'px' ); ?>; /* Dynamic */
				max-width: <?php echo esc_html( $product_section_img_width . 'px' ); ?>;  /* Dynamic */
				max-height: <?php echo esc_html( $product_section_img_height . 'px' ); ?>; /* Dynamic */
				border-radius: 8px;
				display: inline-block;
				margin: 0;
				border: 3px solid #fff;
			    overflow: hidden;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp img.wps-ob_ta-p-img {
			width: 100%;
			height: 100%;
			object-fit: cover;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_temp-in {
			display: flex;
			gap: 10px;
			border-bottom: 1.5px dashed #dcdcdc;
			margin: 0 0 15px;
			padding: 0 0 15px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp #wps-ob_temp-check {
			display: none;
		}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-name {
				font-size: 18px;
				margin: 0 0 5px;
				font-weight: 600;
				line-height: 1.25;
				color: <?php echo esc_html( $product_section_text_color ); ?>;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-name a {
				color: <?php echo esc_html( $product_section_text_color ); ?>;
				text-decoration: none;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-name a:hover {
				color: <?php echo esc_html( $primary_section_background_color ); ?>;
				text-decoration: underline;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-price {
				font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>; /* Dynamic */
				color: <?php echo esc_html( $product_section_price_text_color ); ?>;
				margin: 0 0 <?php echo esc_html( $product_price_bottom_margin ); ?>; /* Dynamic */
			}

				<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-price del {
					color: #6c6c6c;
					font-weight: normal;
					margin: 0 5px 0 0;
				}

				<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-p-desc {
					font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;  /* Dynamic */
					line-height: 1.5;
					white-space: pre-line;
					font-weight: 400;
					opacity: 0.8;
					color: <?php echo esc_html( $product_section_text_color ); ?>;  /* Dynamic */
				}


			<?php echo esc_html( $order_bump_div_id ); ?>  #wps-ob_temp .wps-ob_ta-o-desc {
				font-size: <?php echo esc_html( $secondary_section_text_size ) . esc_html( 'px' ); ?>; /* Dynamic */
				line-height: 1.5;
				font-weight: 400;
				color: <?php echo esc_html( $secondary_section_text_color ); ?>; /* Dynamic */
				background: <?php echo esc_html( $secondary_section_background_color ); ?>;
				opacity: 0.8;
				margin: 0 0 20px;
				display: <?php echo esc_html( $secondary_description_display ); ?>; /* Dynamic */
			}

			<?php echo esc_html( $order_bump_div_id ); ?>   #wps-ob_temp  .wps-ob_ta-offer {
				background: <?php echo esc_html( $discount_section_background_color ); ?>;/* Dynamic */
				text-align: left;				
				line-height: 1.25;
				font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;/* Dynamic */
				color: <?php echo esc_html( $discount_section_text_color ); ?>;/* Dynamic */				
				letter-spacing: 0.4px;
				margin: 0 0 10px 0;
			    border-radius: 6px;			    
			    box-sizing: border-box;
				/* background: #F0F6FF; */
			    border: none;
                /* color: #2D5EA8; */
                font-weight: 600;
                text-transform: uppercase;
                padding: 10px;
                width: 100%;
				/* max-width: 250px; */
               
		}

			<?php echo esc_html( $order_bump_div_id ); ?>  #wps-ob_temp  .wps-ob_ta-o-title {
				padding: 12px;
				color: <?php echo esc_html( $primary_section_text_color ); ?>; /* Dynamic */				
				font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>; /* Dynamic */
				font-weight: 600;
				border-radius: 6px;
				line-height: 1.3;
				cursor: pointer;
				display: flex;
				align-items: flex-start;
				gap: 10px;
				margin: 0;
			    background: #2D5EA8;
                position: absolute;
                font-size: 16px;
                align-items: center;
                width: 80%;
                top: calc(100% - 20px);
                left: 50%;
                transform: translateX(-50%);
			   
		}

		/* <?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title:after {
			content: '';
			position: absolute;
			bottom: 0;
			left: 15px;
			right: 15px;
			height: 4px;
			background: linear-gradient(90deg, transparent, #fff, transparent);
			opacity: 0.4;
		} */

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title input[type=checkbox] {
				margin: 2px 0 0;
				width: 20px;
				flex: 0 0 20px;
				height: 20px;
				border: 1.5px solid <?php echo esc_html( $primary_section_background_color ); ?>;
				appearance: none;
				background: #fff;
				border-radius: 4px;
				position: relative;
				transition: all 0.2s linear;
		}

			/* Checked: show a tick ( was an inset square in the bar colour, which looked unchecked ). */
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title input[type=checkbox]:checked::before,
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title input[type=checkbox]:not(:checked):hover::before,
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title:hover>input[type=checkbox]:not(:checked)::before {
				content: '';
				position: absolute;
				left: 5.5px;
				top: 1.5px;
				width: 5px;
				height: 10px;
				border: solid <?php echo esc_html( $primary_section_background_color ); ?>;
				border-width: 0 2.5px 2.5px 0;
				transform: rotate(45deg);
				box-sizing: content-box;
			}

			/* Unchecked hover: faint tick preview. */
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title input[type=checkbox]:not(:checked):hover::before,
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_ta-o-title:hover>input[type=checkbox]:not(:checked)::before {
				opacity: 0.35;
			}

		@container bump-box (max-width: 400px) {
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_temp-in {
				flex-direction: column;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp .wps-ob_temp-in a.wps-ob_ta-p-img-link {
				flex: 1;
				max-width: 100%;
				max-height: 400px;
			}
		}
	</style>
	<?php
	return $bumphtml;
}






/**
 *  Live availability Check for order bump offer products.
 *
 * @param   array $wps_ubo_offer_array_collection     Array of all order bumps collection.
 * @param   array $wps_ubo_global_options             Array of global settings.
 * @param   int   $encountered_order_bump_id          Single order bump id.
 * @since   1.4.0
 */
function wps_ubo_order_bump_session_validations(
	$wps_ubo_offer_array_collection,
	$wps_ubo_global_options,
	?int $encountered_order_bump_id = null
) {

	if ( empty( $encountered_order_bump_id ) || empty( $wps_ubo_offer_array_collection[ $encountered_order_bump_id ] ) ) {

		return false;
	}

	$selected_order_bump = $wps_ubo_offer_array_collection[ $encountered_order_bump_id ];

	// Check if still live.
	if ( ! empty( $selected_order_bump['wps_upsell_bump_status'] ) && 'yes' !== $selected_order_bump['wps_upsell_bump_status'] ) {

		return false;
	}

	$offer_id = ! empty( $selected_order_bump['wps_upsell_bump_products_in_offer'] ) ? sanitize_text_field( $selected_order_bump['wps_upsell_bump_products_in_offer'] ) : '';

	if ( empty( $offer_id ) ) {

		return false;
	}

	$wps_upsell_bump_global_skip_settings = ! empty( $wps_ubo_global_options['wps_bump_skip_offer'] ) ? $wps_ubo_global_options['wps_bump_skip_offer'] : 'yes';

	// Check if offer product is already in cart.
	if ( wps_ubo_lite_already_in_cart( $offer_id ) && 'yes' === $wps_upsell_bump_global_skip_settings ) {

		return false;
	}

	$offer_product = wc_get_product( $offer_id );

	// Offer Product Validations.
	if ( empty( $offer_product ) || 'publish' !== $offer_product->get_status() || ! $offer_product->is_in_stock() ) {

		return false;
	}

	// Smart Offer Recommendations: AI product / smart match must still hold for the current cart.
	if ( class_exists( 'Upsell_Order_Bump_Reco_Public' ) && ! Upsell_Order_Bump_Reco_Public::session_still_valid( $encountered_order_bump_id, $selected_order_bump ) ) {

		return false;
	}
}

/**
 * If page reload is required when subscription offer is added
 * and according to conditions.
 *
 * @param object $product Product.
 *
 * @since    1.4.0
 */
function wps_ubo_lite_reload_required_after_adding_offer( $product = '' ) {

	if ( ! empty( $product ) && ! is_user_logged_in() && class_exists( 'WC_Subscriptions_Product' ) && WC_Subscriptions_Product::is_subscription( $product ) && 'yes' !== get_option( 'woocommerce_enable_signup_and_login_from_checkout', false ) ) {

		return true;
	} else {

		return false;
	}
}

/**
 * Function to validate user roles.
 *
 * @param int $bump_id single bump id.
 * @return boolean
 */
function is_valid_user_role( $bump_id = '' ) {
	$all_bumps_to_get = get_option( 'wps_ubo_bump_list', array() );

	$wps_bump_unsupported_roles = ! empty( $all_bumps_to_get[ $bump_id ]['wps_upsell_bump_exclude_roles'] ) ? $all_bumps_to_get[ $bump_id ]['wps_upsell_bump_exclude_roles'] : array();
	$user                       = wp_get_current_user();
	$user_role                  = ! empty( $user->roles ) ? $user->roles : array( 'guest' );
	$user_role                  = ! empty( $user_role[0] ) ? $user_role[0] : '';

	if ( in_array( $user_role, $wps_bump_unsupported_roles, true ) ) {
		return true;
	} else {
		return false;
	}
}

/**
 * Bump Offer Html For Elegant Summers.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_3( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	/**
	 * Text fields.
	 */
	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];

	$product_description_text = $bump['design_text']['wps_bump_offer_decsription_text'];

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : '';

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	// Setting to enable disable permalink.
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';
	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// SECONDARY SECTION( secondary_section ).
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';
	?>

	<?php $parent_border_width = 'double' === $parent_border_type ? '4px' : '2px'; ?>
	<?php
	$important = is_admin() ? '' : '!important';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	?>

	<!--  HTML goes down here. -->
	<style type="text/css">
		/**
		* All of the CSS for your public-facing functionality should be
		* included in this file.
		*/
		<?php echo esc_html( $order_bump_div_id ); ?> {
			display: block;
			width: 100%;
			padding-top: <?php echo esc_html( $parent_top_vertical_spacing ) . esc_html( 'px' ); ?>;
			padding-bottom: <?php echo esc_html( $parent_bottom_vertical_spacing ) . esc_html( 'px' ); ?>;
			clear: both;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_parent_wrapper {
			border: <?php echo esc_html( $parent_border_type . ' ' . $parent_border_color . ' ' . $parent_border_width ); ?>;
			margin: 0 auto;
			<?php
			if ( 'no' === $wps_ubo_template_adaption ) :
				?>
			max-width: 400px;
			<?php endif; ?>
		}

		.wps_upsell_offer_parent_wrapper {
			font-family: 'Source Sans Pro', sans-serif;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_wrapper {
			background-color: <?php echo esc_html( $parent_background_color ); ?>;
			padding: 20px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section {
			margin: 0;
			text-align: center;
			background-color: <?php echo esc_html( $discount_section_background_color ); ?>;
			line-height: 1.68;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section h3 {
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
			margin: 2px;
			padding: 1px;
			font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;
			border: none;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section h3 .amount {
			font-size: inherit;
			color: inherit;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section {
			text-align: left;
			display: -webkit-flex;
			display: -moz-flex;
			display: -ms-flex;
			display: -o-flex;
			display: flex;
			font-size: 16px;
			align-items: start;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-1 .wps_bump_name {
			margin: 0;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content h4 {
			display: inline-block;
			vertical-align: middle;
			font-weight: 500;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content p {
			white-space: pre-line;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> p.wps_upsell_offer_product_price {
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-1 p.wps_upsell_offer_product_price del {
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-1 p.wps_upsell_offer_product_price ins {
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-1 .upsell-product-desc p {
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section h4 {
			margin: 0;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size += 10 ) . esc_html( 'px' ); ?>;
			font-weight: 300;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content {
			word-break: break-word;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section {
			align-items: center;
			background-color: <?php echo esc_html( $primary_section_background_color ); ?>;
			display: flex;
			margin: 14px auto;
			padding: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section .add_offer_in_cart_text {
			color: <?php echo esc_html( $primary_section_text_color ); ?>;
			font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>;
			margin: 0 0 0 5px;
			font-weight: 600;
			padding: 0;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_secondary_section {
			padding: 8px;
			background-color: <?php echo esc_html( $secondary_section_background_color ); ?>;
			text-align: center;
			white-space: pre-line;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_secondary_section p {
			color: <?php echo esc_html( $secondary_section_text_color ); ?>;
			margin: 0;
			font-size: <?php echo esc_html( $secondary_section_text_size ) . esc_html( 'px' ); ?>;
		}

		/* Custom checkbox container. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section .wps_upsell_bump_checkbox_container {
			cursor: pointer;
			width: auto;
			font-size: 22px;
			height: 23px;
			margin: 0 0 6px 0;
			padding-left: 35px;
			position: relative;
			-webkit-user-select: none;
			-moz-user-select: none;
			-ms-user-select: none;
			user-select: none;
		}

		/* Hide the browser's default checkbox. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input {
			position: absolute;
			opacity: 0;
			cursor: pointer;
			height: 0;
			width: 0;
		}

		/* Create a custom checkbox. */
		<?php echo esc_html( $order_bump_div_id ); ?> .checkmark {
			position: absolute;
			top: 0;
			margin: 3px;
			left: 0;
			height: 25px;
			width: 25px;
			background-color: #eeeeee;
			animation: shadow-pulse 1.5s infinite;
		}

		@keyframes shadow-pulse {
			0% {
				box-shadow: 0 0 0 1px #ffffff;
			}

			100% {
				box-shadow: 0 0 0 7px transparent;
			}
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow {
			width: 40px;
			margin-right: 4px;
			transform: scaleX(-1);
			animation: leftright 0.4s infinite ease;
			padding: 0 2px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow svg {
			width: 100%;
			height: auto;
			fill: <?php echo esc_html( $primary_section_arrow_color ); ?>
		}

		@keyframes leftright {
			0% {
				transform: translateX(-5px)scaleX(-1);
			}

			60% {
				transform: translateX(-2px)scaleX(-1);
			}

			100% {
				transform: translateX(-5px)scaleX(-1);
			}
		}

		/* On mouse-over, add a grey background color. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container:hover input~.checkmark {
			background-color: #ccc;
		}

		/* When the checkbox is checked, add a blue background. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark {
			background-color: #ffffff;
		}

		/* Create the checkmark/indicator (hidden when not checked). */
		<?php echo esc_html( $order_bump_div_id ); ?> .checkmark:after {
			content: "";
			position: absolute;
			display: none;
		}

		/* Show the checkmark when checked. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark:after {
			display: block;
		}

		/* Style the checkmark/indicator. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container .checkmark:after {
			left: 9px;
			top: 5px;
			width: 5px;
			height: 10px;
			border: solid #333;
			border-width: 0 3px 3px 0;
			-webkit-transform: rotate(45deg);
			-ms-transform: rotate(45deg);
			transform: rotate(45deg);
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_image {
			margin-right: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_img {
			width: <?php echo esc_html( $product_section_img_width . 'px' ); ?>;
			height: <?php echo esc_html( $product_section_img_height . 'px' ); ?>;
			max-width: 90px;
			max-height: 100px;
		}

		@media only screen and (min-width : 768px) and (max-width: 1100px) {
			.wps_upsell_offer_wrapper .wps_upsell_offer_product_section {
				flex-wrap: wrap;
				justify-content: center;
			}

			.wps_upsell_offer_wrapper .wps_upsell_offer_product_content {
				width: 100% !important;
			}
		}

		@media screen and (max-width: 480px) {
			<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content {
				margin-left: 0;
			}
		}
	</style>

	<?php

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}

	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump['id'] ), 'single-post-thumbnail' )[0];
	}

	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {

			$image = wc_placeholder_img_src();
		}
	}

	// Add url of the offer product in the bump info.
	$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {

		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	/*
	* Get price html.
	*/
	$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );

	/**
	 * Html for bump offer.
	 */
	$bumphtml = '';

	// parent wrapper start.
	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps_upsell_offer_main_wrapper wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml                .= '<div class = "wps_upsell_offer_parent_wrapper upsell-offer-template upsell-offer-template-1" >';
	$bumphtml                .= '<div class="upsell-offer-header">';
	$bumphtml                .= '<div class="upsell-offer-timer-section">';
	$bumphtml                .= '<div class="upsell-offer-time">';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
		<div class = "wps_day_timer_block wps-timer-wrap" >
		<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_day_label">Days</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_hour_timer_block wps-timer-wrap">
		<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_hour_label">Hour</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_min_timer_block wps-timer-wrap">
		<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_min_label">Min</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_sec_timer_block wps-timer-wrap">
		<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_sec_label">Sec</div>
		</div>
		</div>';
	}
	// Countdown Timer Section End.

	$bumphtml .= '</div></div><div class="uspell-offer-discount">';
	// discount section start.
	$bumphtml .= '<div class = "wps_upsell_offer_discount_section" >';
	$bumphtml .= '<h3><b>' . $bump_price_html . '</b></h3>';
	$bumphtml .= '</div></div></div>';
	// discount section end.

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}
	// wrapper div start.

	$bumphtml .= '<div class = "wps_upsell_offer_wrapper" >';
	$bumphtml .= '<div class="upsell-offer-body">';
	$bumphtml .= '<div class="upsell-product">';

	if ( 'on' === $wps_bump_enable_permalink ) {
		// product section start with permalink.
		$bumphtml .= '<div class = "upsell-product-img" >';
		$bumphtml .= '<a target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img class="wps_upsell_offer_img" src="' . esc_url( $image ) . '" data-id="' . $bump['id'] . '"></a>';
		$bumphtml .= '</div>';
		$bumphtml .= '<div class="upsell-product-info">';
		$bumphtml .= '<h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '"><a target="' . esc_html( $wps_bump_target_attr ) . '" class="wps_upsell_product_permalink" href="' . esc_url( $bump_offer_product_permalink ) . '">' . esc_html( $bump['name'] ) . '</a></h4>';
		$bumphtml .= '<div class="product-price"><p class="wps_upsell_offer_product_price">' . $bump_offer_price . '</p></div>';
		if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
			$bumphtml .= '<div class="quantity">';
			$bumphtml .= '<label for="wps_quantity_offer quantity">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
			$bumphtml .= '<input class="wps_input_quantity wps_quantity_input quantity-no" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '"></div>';
		}
		$bumphtml .= '<div class="upsell-product-desc">';
		$bumphtml .= '<p class="wps_upsell_offer_product_description">' . $product_description_text . '</p></div>';
		$bumphtml .= '</div>';
		// Product section ends.
	} else {
		$bumphtml .= '<div class = "upsell-product-img" >';
		$bumphtml .= '<img class="wps_upsell_offer_img" src="' . esc_url( $image ) . '" data-id="' . esc_html( $bump['id'] ) . '">';
		$bumphtml .= '</div>';
		$bumphtml .= '<div class="upsell-product-info">';
		$bumphtml .= '<h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . esc_html( $bump['name'] ) . '</h4><br>';
		$bumphtml .= '<div class="product-price"><p class="wps_upsell_offer_product_price">' . $bump_offer_price . '</p></div>';
		if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
			$bumphtml .= '<div class="quantity">';
			$bumphtml .= '<label for="wps_quantity_offer quantity">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
			$bumphtml .= '<input class="wps_input_quantity wps_quantity_input quantity-no" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '"></div>';
		}
		$bumphtml .= '<div class="upsell-product-desc">';
		$bumphtml .= '<p class="wps_upsell_offer_product_description">' . $product_description_text . '</p></div>';
		$bumphtml .= '</div>';
		// Product section ends.
	}

	$bumphtml    .= '</div>';

	// Image Product Gallery.
	$wps_product_image_slider = isset( $bump['wps_ubo_offer_product_image_slider'] ) ? $bump['wps_ubo_offer_product_image_slider'] : '';
	if ( 'yes' === $wps_product_image_slider && wps_ubo_lite_if_pro_exists() && ( ( is_cart() ) || ( is_checkout() ) ) ) {
		$bumphtml  .= wps_product_image_gallery_callback( $bump['id'] );
	}

	if ( ! empty( $description ) || is_admin() ) :
		$bumphtml .= '<div class = "wps_upsell_offer_secondary_section upsell-offer-desc" ><p>' . $description . '</p></div>';
	endif;

	// Creating  red arrow html.
	if ( 'on' === $wps_enable_red_arrow_feature ) {
		$wps_ubo_red_arrow_svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 198 111.52" demo="0 0 198 111.52"><defs></defs><g id="a"/><g id="b"><g id="c"><polygon class="d" points="198 25.35 198 86.17 96.62 86.17 96.62 111.52 48.36 83.64 0 55.76 48.36 27.88 96.62 0 96.62 25.35 198 25.35"/></g></g></svg>';
		$wps_ubo_red_arrow_html = '<div class="wps_upsell_offer_arrow">' . $wps_ubo_red_arrow_svg . '</div>';
	} else {
		$wps_ubo_red_arrow_html = '';
	}

	// Wrapper div end.
	$bumphtml .= '</div>';

	// Parent wrapper end.
	$bumphtml  .= '<div class="upsell-order-footer">';
	$bumphtml .= '<div class = "wps_upsell_offer_primary_section" >';
	$bumphtml .= '<div class="upsell-order-check">';
	$bumphtml .= $wps_ubo_red_arrow_html;
	$bumphtml .= '<label class="wps_upsell_bump_checkbox_container">';
	$bumphtml .= '<input type="checkbox" ' . $check . ' name="add_offer_in_cart_checkbox" class ="add_offer_in_cart" id ="wps_checkbox_offer' . esc_html( $order_bump_key ) . '">';
	$bumphtml .= '<span class="checkmark"></span>';
	$bumphtml .= '</label>';
	$bumphtml .= '<h5 class="add_offer_in_cart_text">' . $title . '</h5>';
	$bumphtml .= '</div></div>';
	$bumphtml .= '</div></div></div></div>';

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}
	return $bumphtml;
}

/**
 * Bump Offer Html For Winner Jazz.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_4( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	/**
	 * Text fields.
	 */
	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];

	$product_description_text = $bump['design_text']['wps_bump_offer_decsription_text'];

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : '';

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	// Setting to enable disable permalink.
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';
	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// SECONDARY SECTION( secondary_section ).
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';
	?>

	<?php $parent_border_width = 'double' === $parent_border_type ? '4px' : '2px'; ?>
	<?php
	$important = is_admin() ? '' : '!important';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	?>

	<!--  HTML goes down here. -->
	<style type="text/css">
		/**
		* All of the CSS for your public-facing functionality should be
		* included in this file.
		*/
		<?php echo esc_html( $order_bump_div_id ); ?> {
			display: block;
			width: 100%;
			padding-top: <?php echo esc_html( $parent_top_vertical_spacing ) . esc_html( 'px' ); ?>;
			padding-bottom: <?php echo esc_html( $parent_bottom_vertical_spacing ) . esc_html( 'px' ); ?>;
			clear: both;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_parent_wrapper {
			border: <?php echo esc_html( $parent_border_type . ' ' . $parent_border_color . ' ' . $parent_border_width ); ?>;
			margin: 0 auto;
			<?php
			if ( 'no' === $wps_ubo_template_adaption ) :
				?>
			max-width: 400px;
			<?php endif; ?>
		}

		.wps_upsell_offer_parent_wrapper {
			font-family: 'Source Sans Pro', sans-serif;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_wrapper {
			background-color: <?php echo esc_html( $parent_background_color ); ?>;
			padding: 20px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section {
			margin: 0;
			text-align: center;
			background-color: <?php echo esc_html( $discount_section_background_color ); ?>;
			line-height: 1.68;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section h3 {
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
			margin: 2px;
			padding: 1px;
			font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;
			border: none;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section h3 .amount {
			font-size: inherit;
			color: inherit;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section {
			text-align: left;
			display: -webkit-flex;
			display: -moz-flex;
			display: -ms-flex;
			display: -o-flex;
			display: flex;
			font-size: 16px;
			align-items: start;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section p {
			margin: 0;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content h4 {
			display: inline-block;
			vertical-align: middle;
			font-weight: 500;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content p {
			white-space: pre-line;
		}

		/* v2.1.7 Start.*/
		<?php echo esc_html( $order_bump_div_id ); ?> p.wps_upsell_offer_product_price {
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-2 .quantity {
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-2 .wps_upsell_offer_product_description {
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-2 h4 {
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
		}

		/* v2.1.7 End.*/

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section h4 {
			margin: 0;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size += 10 ) . esc_html( 'px' ); ?>;
			font-weight: 300;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content {
			word-break: break-word;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section {
			align-items: center;
			background-color: <?php echo esc_html( $primary_section_background_color ); ?>;
			display: flex;
			margin: 14px auto;
			padding: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section .add_offer_in_cart_text {
			color: <?php echo esc_html( $primary_section_text_color ); ?>;
			font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>;
			margin: 0 0 0 5px;
			font-weight: 600;
			padding: 0;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_secondary_section {
			padding: 8px;
			background-color: <?php echo esc_html( $secondary_section_background_color ); ?>;
			text-align: center;
			white-space: pre-line;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_secondary_section p {
			color: <?php echo esc_html( $secondary_section_text_color ); ?>;
			margin: 0;
			font-size: <?php echo esc_html( $secondary_section_text_size ) . esc_html( 'px' ); ?>;
		}

		/* Custom checkbox container. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section .wps_upsell_bump_checkbox_container {
			cursor: pointer;
			width: auto;
			font-size: 22px;
			height: 23px;
			margin: 0 0 6px 0;
			padding-left: 35px;
			position: relative;
			-webkit-user-select: none;
			-moz-user-select: none;
			-ms-user-select: none;
			user-select: none;
		}

		/* Hide the browser's default checkbox. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input {
			position: absolute;
			opacity: 0;
			cursor: pointer;
			height: 0;
			width: 0;
		}

		/* Create a custom checkbox. */
		<?php echo esc_html( $order_bump_div_id ); ?> .checkmark {
			position: absolute;
			top: 0;
			margin: 3px;
			left: 0;
			height: 25px;
			width: 25px;
			background-color: #eeeeee;
			animation: shadow-pulse 1.5s infinite;
		}

		@keyframes shadow-pulse {
			0% {
				box-shadow: 0 0 0 1px #ffffff;
			}

			100% {
				box-shadow: 0 0 0 7px transparent;
			}
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow {
			width: 40px;
			margin-right: 4px;
			transform: scaleX(-1);
			animation: leftright 0.4s infinite ease;
			padding: 0 2px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow svg {
			width: 100%;
			height: auto;
			fill: <?php echo esc_html( $primary_section_arrow_color ); ?>
		}

		@keyframes leftright {
			0% {
				transform: translateX(-5px)scaleX(-1);
			}

			60% {
				transform: translateX(-2px)scaleX(-1);
			}

			100% {
				transform: translateX(-5px)scaleX(-1);
			}
		}

		/* On mouse-over, add a grey background color. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container:hover input~.checkmark {
			background-color: #ccc;
		}

		/* When the checkbox is checked, add a blue background. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark {
			background-color: #ffffff;
		}

		/* Create the checkmark/indicator (hidden when not checked). */
		<?php echo esc_html( $order_bump_div_id ); ?> .checkmark:after {
			content: "";
			position: absolute;
			display: none;
		}

		/* Show the checkmark when checked. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark:after {
			display: block;
		}

		/* Style the checkmark/indicator. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container .checkmark:after {
			left: 9px;
			top: 5px;
			width: 5px;
			height: 10px;
			border: solid #333;
			border-width: 0 3px 3px 0;
			-webkit-transform: rotate(45deg);
			-ms-transform: rotate(45deg);
			transform: rotate(45deg);
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_image {
			margin-right: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_img {
			width: <?php echo esc_html( $product_section_img_width . 'px' ); ?>;
			height: <?php echo esc_html( $product_section_img_height . 'px' ); ?>;
			max-width: 125px;
			max-height: 150px;
		}

		@media only screen and (min-width : 768px) and (max-width: 1100px) {
			.wps_upsell_offer_wrapper .wps_upsell_offer_product_section {
				flex-wrap: wrap;
				justify-content: center;
			}

			.wps_upsell_offer_wrapper .wps_upsell_offer_product_content {
				width: 100% !important;
			}
		}

		@media screen and (max-width: 480px) {
			<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content {
				margin-left: 0;
			}
		}
	</style>

	<?php

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}

	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump['id'] ), 'single-post-thumbnail' )[0];
	}

	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {

			$image = wc_placeholder_img_src();
		}
	}

	// Add url of the offer product in the bump info.
	$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {

		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	/*
	* Get price html.
	*/
	$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );

	/**
	 * Html for bump offer.
	 */
	$bumphtml = '';

	// parent wrapper start.
	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps_upsell_offer_main_wrapper wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml .= '<div class = "wps_upsell_offer_parent_wrapper" >';

	$bumphtml .= '<div class="upsell-offer-template upsell-offer-template-2">';

	$bumphtml .= '<div class="upsell-offer-header">';

	$bumphtml .= '<div class="upsell-offer-timer-section"><div class="upsell-offer-time">';

	$bumphtml .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
		<div class = "wps_day_timer_block wps-timer-wrap" >
		<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_day_label">Days</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_hour_timer_block wps-timer-wrap">
		<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_hour_label">Hour</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_min_timer_block wps-timer-wrap">
		<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_min_label">Min</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_sec_timer_block wps-timer-wrap">
		<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_sec_label">Sec</div>
		</div>
		</div>';
	}

	$bumphtml .= '</div></div>';
	// Countdown Timer Section End.

	// discount section start.
	$bumphtml .= '<div class="uspell-offer-discount">';
	$bumphtml .= '<div class = "wps_upsell_offer_discount_section" >';
	$bumphtml .= '<h3><b>' . $bump_price_html . '</b></h3>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div></div>';
	// discount section end.

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}
	// wrapper div start.
	$bumphtml .= '<div class = "wps_upsell_offer_wrapper" >';

	if ( 'on' === $wps_bump_enable_permalink ) {
		// product section start with permalink.
		$bumphtml .= '<div class = "wps_upsell_offer_product_section1" >';
		$bumphtml .= '<div class="upsell-offer-body">';
		$bumphtml .= '<div class="upsell-product">';
		$bumphtml .= '<div class="upsell-product-img">';
		$bumphtml .= '<div class = "wps_upsell_offer_image" >';
		$bumphtml .= '<a target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img class="wps_upsell_offer_img" src="' . esc_url( $image ) . '" data-id="' . $bump['id'] . '"></a>';
		$bumphtml .= '</div>';
		$bumphtml .= '</div>';

		$bumphtml .= '<div class="upsell-product-info">';
		$bumphtml .= '<div class="wps_upsell_offer_product_content"> <h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '"><a target="' . esc_html( $wps_bump_target_attr ) . '" class="wps_upsell_product_permalink" href="' . esc_url( $bump_offer_product_permalink ) . '">' . esc_html( $bump['name'] ) . '</a></h4>';
		$bumphtml .= '<div class="product-price">';
		$bumphtml .= '<p class="wps_upsell_offer_product_price">' . $bump_offer_price . '</p></div>';

		$bumphtml .= '<div class="quantity">';
		if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
			$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">';
		} else {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':1</label>';
		}
		$bumphtml .= '</div>';
		$bumphtml .= '<div class="upsell-product-desc">';
		$bumphtml .= '<p class="wps_upsell_offer_product_description">' . $product_description_text . '</p></div></div></div>';
		$bumphtml .= '</div>';
		$bumphtml .= '</div>';
		// Product section ends.
	} else {
		// product section start without permalink.
		$bumphtml .= '<div class = "wps_upsell_offer_product_section1" >';
		$bumphtml .= '<div class="upsell-offer-body">';
		$bumphtml .= '<div class="upsell-product">';
		$bumphtml .= '<div class="upsell-product-img">';
		$bumphtml .= '<div class = "wps_upsell_offer_image" >';
		$bumphtml .= '<img class="wps_upsell_offer_img" src="' . esc_url( $image ) . '" data-id="' . esc_html( $bump['id'] ) . '">';
		$bumphtml .= '</div>';
		$bumphtml .= '</div>';

		$bumphtml .= '<div class="upsell-product-info">';
		$bumphtml .= '<div class="wps_upsell_offer_product_content"> <h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . esc_html( $bump['name'] ) . '</h4>';
		$bumphtml .= '<div class="product-price">';
		$bumphtml .= '<p class="wps_upsell_offer_product_price">' . $bump_offer_price . '</p></div>';

		$bumphtml .= '<div class="quantity">';
		if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
			$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">';
		} else {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':1</label>';
		}
		$bumphtml .= '</div>';

		$bumphtml .= '<div class="upsell-product-desc">';
		$bumphtml .= '<p class="wps_upsell_offer_product_description">' . $product_description_text . '</p></div></div></div>';
		$bumphtml .= '</div>';
		$bumphtml .= '</div>';
	}

	// Image Product Gallery.
	$wps_product_image_slider = isset( $bump['wps_ubo_offer_product_image_slider'] ) ? $bump['wps_ubo_offer_product_image_slider'] : '';
	if ( 'yes' === $wps_product_image_slider && wps_ubo_lite_if_pro_exists() && ( ( is_cart() ) || ( is_checkout() ) ) ) {
		$bumphtml  .= wps_product_image_gallery_callback( $bump['id'] );
	}

	// Secondary section start.
	// When don't show this when empty except for admin as it involves Live Preview.
	if ( ! empty( $description ) || is_admin() ) :
		$bumphtml .= '<div class = "wps_upsell_offer_secondary_section" ><p>' . $description . '</p></div>';
	endif;

	$bumphtml .= '</div>';

	$bumphtml .= '<div class="upsell-order-footer">';
	// Creating  red arrow html.
	if ( 'on' === $wps_enable_red_arrow_feature ) {
		$wps_ubo_red_arrow_svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 198 111.52" demo="0 0 198 111.52"><defs></defs><g id="a"/><g id="b"><g id="c"><polygon class="d" points="198 25.35 198 86.17 96.62 86.17 96.62 111.52 48.36 83.64 0 55.76 48.36 27.88 96.62 0 96.62 25.35 198 25.35"/></g></g></svg>';
		$wps_ubo_red_arrow_html = '<div class="wps_upsell_offer_arrow">' . $wps_ubo_red_arrow_svg . '</div>';
	} else {
		$wps_ubo_red_arrow_html = '';
	}

	// Primary section start.
	$bumphtml .= '<div class = "wps_upsell_offer_primary_section" >';
	$bumphtml .= $wps_ubo_red_arrow_html;
	$bumphtml .= '<div class="upsell-order-check">';
	$bumphtml .= '<label class="wps_upsell_bump_checkbox_container">';
	$bumphtml .= '<input type="checkbox" ' . $check . ' name="add_offer_in_cart_checkbox" class ="add_offer_in_cart" id ="wps_checkbox_offer' . esc_html( $order_bump_key ) . '">';
	$bumphtml .= '<span class="checkmark"></span>';
	$bumphtml .= '</label>';
	$bumphtml .= '</div>';
	$bumphtml .= '<h5 class="add_offer_in_cart_text">' . $title . '</h5>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div>';
	// Primary section end.

	// Secondary section end.

	$bumphtml .= '</div>';
	// Wrapper div end.
	$bumphtml .= '</div>';

	// Parent wrapper end.
	$bumphtml .= '</div></div>';

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}

	return $bumphtml;
}


/**
 * Bump Offer Html For Summer Cool.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_5( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	/**
	 * Text fields.
	 */
	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];

	$product_description_text = $bump['design_text']['wps_bump_offer_decsription_text'];

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : '';

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	// Setting to enable disable permalink.
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';
	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// SECONDARY SECTION( secondary_section ).
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';
	?>

	<?php $parent_border_width = 'double' === $parent_border_type ? '4px' : '2px'; ?>
	<?php
	$important = is_admin() ? '' : '!important';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	?>

	<!--  HTML goes down here. -->
	<style type="text/css">
		/**
		* All of the CSS for your public-facing functionality should be
		* included in this file.
		*/
		<?php echo esc_html( $order_bump_div_id ); ?> {
			display: block;
			width: 100%;
			padding-top: <?php echo esc_html( $parent_top_vertical_spacing ) . esc_html( 'px' ); ?>;
			padding-bottom: <?php echo esc_html( $parent_bottom_vertical_spacing ) . esc_html( 'px' ); ?>;
			clear: both;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_parent_wrapper {
			border: <?php echo esc_html( $parent_border_type . ' ' . $parent_border_color . ' ' . $parent_border_width ); ?>;
			margin: 0 auto;
			<?php
			if ( 'no' === $wps_ubo_template_adaption ) :
				?>
			max-width: 400px;
			<?php endif; ?>
		}

		.wps_upsell_offer_parent_wrapper {
			font-family: 'Source Sans Pro', sans-serif;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_wrapper {
			background-color: <?php echo esc_html( $parent_background_color ); ?>;
			padding: 20px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section {
			margin: 0;
			text-align: center;
			background-color: <?php echo esc_html( $discount_section_background_color ); ?>;
			line-height: 1.68;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section h3 {
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
			margin: 2px;
			padding: 1px;
			font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;
			border: none;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_discount_section h3 .amount {
			font-size: inherit;
			color: inherit;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_section {
			text-align: left;
			display: -webkit-flex;
			display: -moz-flex;
			display: -ms-flex;
			display: -o-flex;
			display: flex;
			font-size: 16px;
			align-items: start;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-3 .wps_upsell_offer_product_section .wps_upsell_offer_product_description {
			margin: 0;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content h4 {
			display: inline-block;
			vertical-align: middle;
			font-weight: 500;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content p {
			white-space: pre-line;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-3 p.wps_upsell_offer_product_price {
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
			font-weight: 700;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-3 p.wps_upsell_offer_product_price del {
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .upsell-offer-template-3 .wps_upsell_offer_product_section h4 {
			margin: 0;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size += 10 ) . esc_html( 'px' ); ?>;
			font-weight: 300;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content {
			word-break: break-word;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section {
			align-items: center;
			background-color: <?php echo esc_html( $primary_section_background_color ); ?>;
			display: flex;
			margin: 14px auto;
			padding: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section .add_offer_in_cart_text {
			color: <?php echo esc_html( $primary_section_text_color ); ?>;
			font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>;
			margin: 0 0 0 5px;
			font-weight: 600;
			padding: 0;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_secondary_section {
			padding: 8px;
			background-color: <?php echo esc_html( $secondary_section_background_color ); ?>;
			text-align: center;
			white-space: pre-line;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_secondary_section p {
			color: <?php echo esc_html( $secondary_section_text_color ); ?>;
			margin: 0;
			font-size: <?php echo esc_html( $secondary_section_text_size ) . esc_html( 'px' ); ?>;
		}

		/* Custom checkbox container. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_primary_section .wps_upsell_bump_checkbox_container {
			cursor: pointer;
			width: auto;
			font-size: 22px;
			height: 23px;
			margin: 0 0 6px 0;
			padding-left: 35px;
			position: relative;
			-webkit-user-select: none;
			-moz-user-select: none;
			-ms-user-select: none;
			user-select: none;
		}

		/* Hide the browser's default checkbox. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input {
			position: absolute;
			opacity: 0;
			cursor: pointer;
			height: 0;
			width: 0;
		}

		/* Create a custom checkbox. */
		<?php echo esc_html( $order_bump_div_id ); ?> .checkmark {
			position: absolute;
			top: 0;
			margin: 3px;
			left: 0;
			height: 25px;
			width: 25px;
			background-color: #eeeeee;
			animation: shadow-pulse 1.5s infinite;
		}

		@keyframes shadow-pulse {
			0% {
				box-shadow: 0 0 0 1px #ffffff;
			}

			100% {
				box-shadow: 0 0 0 7px transparent;
			}
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow {
			width: 40px;
			margin-right: 4px;
			transform: scaleX(-1);
			animation: leftright 0.4s infinite ease;
			padding: 0 2px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow svg {
			width: 100%;
			height: auto;
			fill: <?php echo esc_html( $primary_section_arrow_color ); ?>
		}

		@keyframes leftright {
			0% {
				transform: translateX(-5px)scaleX(-1);
			}

			60% {
				transform: translateX(-2px)scaleX(-1);
			}

			100% {
				transform: translateX(-5px)scaleX(-1);
			}
		}

		/* On mouse-over, add a grey background color. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container:hover input~.checkmark {
			background-color: #ccc;
		}

		/* When the checkbox is checked, add a blue background. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark {
			background-color: #ffffff;
		}

		/* Create the checkmark/indicator (hidden when not checked). */
		<?php echo esc_html( $order_bump_div_id ); ?> .checkmark:after {
			content: "";
			position: absolute;
			display: none;
		}

		/* Show the checkmark when checked. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark:after {
			display: block;
		}

		/* Style the checkmark/indicator. */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container .checkmark:after {
			left: 9px;
			top: 5px;
			width: 5px;
			height: 10px;
			border: solid #333;
			border-width: 0 3px 3px 0;
			-webkit-transform: rotate(45deg);
			-ms-transform: rotate(45deg);
			transform: rotate(45deg);
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_image {
			margin-right: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_img {
			width: <?php echo esc_html( $product_section_img_width . 'px' ); ?>;
			height: <?php echo esc_html( $product_section_img_height . 'px' ); ?>;
			max-width: 80px;
			max-height: 200px;
		}

		@media only screen and (min-width : 768px) and (max-width: 1100px) {
			.wps_upsell_offer_wrapper .wps_upsell_offer_product_section {
				flex-wrap: wrap;
				justify-content: center;
			}

			.wps_upsell_offer_wrapper .wps_upsell_offer_product_content {
				width: 100% !important;
			}
		}

		@media screen and (max-width: 480px) {
			<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_product_content {
				margin-left: 0;
			}
		}
	</style>

	<?php

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}

	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump['id'] ), 'single-post-thumbnail' )[0];
	}

	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {

			$image = wc_placeholder_img_src();
		}
	}

	// Add url of the offer product in the bump info.
	$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {

		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	/*
	* Get price html.
	*/
	$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );

	/**
	 * Html for bump offer.
	 */
	$bumphtml = '';

	// parent wrapper start.
	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps_upsell_offer_main_wrapper wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml                .= '<div class = "wps_upsell_offer_parent_wrapper" >';

	$bumphtml                .= '<div class="upsell-offer-template upsell-offer-template-3">';

	$bumphtml                .= ' <div class="upsell-offer-header">';

	$bumphtml .= '<div class="upsell-offer-timer-section">';
	$bumphtml .= '<div class="upsell-offer-time">';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
		<div class = "wps_day_timer_block wps-timer-wrap" >
		<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_day_label">Days</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_hour_timer_block wps-timer-wrap">
		<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_hour_label">Hour</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_min_timer_block wps-timer-wrap">
		<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_min_label">Min</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_sec_timer_block wps-timer-wrap">
		<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_sec_label">Sec</div>
		</div>
		</div>';
	}
	// Countdown Timer Section End.

	$bumphtml .= '</div>';
	$bumphtml .= '</div>';

	// discount section start.
	$bumphtml .= '<div class="uspell-offer-discount">';
	$bumphtml .= '<div class = "wps_upsell_offer_discount_section" >';
	$bumphtml .= '<h3><b>' . $bump_price_html . '</b></h3>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div>'; // E.
	// discount section end.

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}
	// wrapper div start.
	$bumphtml .= '<div class = "wps_upsell_offer_wrapper" >';

	if ( 'on' === $wps_bump_enable_permalink ) {
		// product section start with permalink.
		$bumphtml .= '<div class="upsell-offer-body">'; // c.
		$bumphtml .= '<div class="upsell-product">'; // B.

		$bumphtml .= '<div class="upsell-product-img">';
		$bumphtml .= '<div class = "wps_upsell_offer_image" >';
		$bumphtml .= '<a target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img class="wps_upsell_offer_img" src="' . esc_url( $image ) . '" data-id="' . $bump['id'] . '"></a>';
		$bumphtml .= '</div>';
		$bumphtml .= '</div>';

		$bumphtml .= '<div class="upsell-product-info">'; // A.
		$bumphtml .= '<div class = "wps_upsell_offer_product_section" >';
		$bumphtml .= '<div class="wps_upsell_offer_product_content"> <h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '"><a target="' . esc_html( $wps_bump_target_attr ) . '" class="wps_upsell_product_permalink" href="' . esc_url( $bump_offer_product_permalink ) . '">' . esc_html( $bump['name'] ) . '</a></h4><br>';

		$bumphtml .= '<div class="product-price">';
		$bumphtml .= '<p class="wps_upsell_offer_product_price">' . $bump_offer_price . '</p></div>';

		$bumphtml .= '<div class="quantity">';

		if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
			$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">';
		} else {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':1</label>';
		}
		$bumphtml .= '</div>';

		$bumphtml .= '<div class="upsell-product-desc">';
		$bumphtml .= '<h5 class ="wps_product_info">Product Description </h5><p class="wps_upsell_offer_product_description">' . $product_description_text . '</p></div></div></div>';

		// Product section ends.
	} else {
		// product section start without permalink.
		$bumphtml .= '<div class="upsell-offer-body">';
		$bumphtml .= '<div class="upsell-product">';

		$bumphtml .= '<div class="upsell-product-img">';
		$bumphtml .= '<div class = "wps_upsell_offer_image" >';
		$bumphtml .= '<img class="wps_upsell_offer_img" src="' . esc_url( $image ) . '" data-id="' . esc_html( $bump['id'] ) . '">';
		$bumphtml .= '</div>';
		$bumphtml .= '</div>';

		$bumphtml .= '<div class="upsell-product-info">';
		$bumphtml .= '<div class = "wps_upsell_offer_product_section" >';
		$bumphtml .= '<div class="wps_upsell_offer_product_content"> <h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . esc_html( $bump['name'] ) . '</h4><br>';

		$bumphtml .= '<div class="product-price">';
		$bumphtml .= '<p class="wps_upsell_offer_product_price">' . $bump_offer_price . '</p></div>';

		$bumphtml .= '<div class="quantity">';

		if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
			$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">';
		} else {
			$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':1</label>';
		}
		$bumphtml .= '</div>';

		$bumphtml .= '<div class="upsell-product-desc">';
		$bumphtml .= '<h5 class ="wps_product_info">Product Description </h5><p class="wps_upsell_offer_product_description">' . $product_description_text . '</p></div></div></div>';
	}

	$bumphtml .= '</div>';
	$bumphtml .= '</div>';

	// Image Product Gallery.
	$wps_product_image_slider = isset( $bump['wps_ubo_offer_product_image_slider'] ) ? $bump['wps_ubo_offer_product_image_slider'] : '';
	if ( 'yes' === $wps_product_image_slider && wps_ubo_lite_if_pro_exists() && ( ( is_cart() ) || ( is_checkout() ) ) ) {
		$bumphtml  .= wps_product_image_gallery_callback( $bump['id'] );
	}

	// Secondary section start.
	// When don't show this when empty except for admin as it involves Live Preview.
	if ( ! empty( $description ) || is_admin() ) :
		$bumphtml .= '<div class="upsell-offer-desc">';
		$bumphtml .= '<div class = "wps_upsell_offer_secondary_section" ><p>' . $description . '</p></div>';
		$bumphtml .= '</div>';

		$bumphtml .= '</div>'; // C.
	endif;
	// Secondary section end.

	// Creating  red arrow html.
	if ( 'on' === $wps_enable_red_arrow_feature ) {
		$wps_ubo_red_arrow_svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 198 111.52" demo="0 0 198 111.52"><defs></defs><g id="a"/><g id="b"><g id="c"><polygon class="d" points="198 25.35 198 86.17 96.62 86.17 96.62 111.52 48.36 83.64 0 55.76 48.36 27.88 96.62 0 96.62 25.35 198 25.35"/></g></g></svg>';
		$wps_ubo_red_arrow_html = '<div class="wps_upsell_offer_arrow">' . $wps_ubo_red_arrow_svg . '</div>';
	} else {
		$wps_ubo_red_arrow_html = '';
	}

	// Primary section start.
	$bumphtml .= '<div class="upsell-order-footer">';
	$bumphtml .= '<div class = "wps_upsell_offer_primary_section" >';
	$bumphtml .= $wps_ubo_red_arrow_html;
	$bumphtml .= '<div class="upsell-order-check">';
	$bumphtml .= '<label class="wps_upsell_bump_checkbox_container">';
	$bumphtml .= '<input type="checkbox" ' . $check . ' name="add_offer_in_cart_checkbox" class ="add_offer_in_cart" id ="wps_checkbox_offer' . esc_html( $order_bump_key ) . '">';
	$bumphtml .= '<span class="checkmark"></span>';
	$bumphtml .= '</label>';
	$bumphtml .= '</div>';
	$bumphtml .= '<h5 class="add_offer_in_cart_text">' . $title . '</h5>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div>';
	// Primary section end.

	// Wrapper div end.
	$bumphtml .= '</div>';

	$bumphtml .= '</div>'; // D.

	// Parent wrapper end.
	$bumphtml .= '</div></div>';

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}

	return $bumphtml;
}
/**
 * Bump Offer Html For Summer Cool.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_pro_6( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : '';

	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';

	$product_description_text = $bump['design_text']['wps_bump_offer_decsription_text'];

	// Setting to enable disable permalink.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	// Accept Offer Section.
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// Offer Description Section.
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	// SET THE CLASS FOR THE TEMPLATE.
	$wps_class_template_pro = ! empty( $bump['design_css']['wps_class_template_pro'] ) ? esc_html( $bump['design_css']['wps_class_template_pro'] ) : '';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	$bump_offer_product_permalink = '';

	// Add url of the offer product in the bump info.
	if ( 'on' == $wps_bump_enable_permalink ) {
		$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );
	}
	?>
	<!--  CSS goes down here. -->
	<style type="text/css">
		/* DISCOUNT SECTION( discount_section ). */
		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ubo__temp-prod-offer {
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
			background-color: <?php echo esc_html( $discount_section_background_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ubo__temp-prod-offer {
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
			background-color: <?php echo esc_html( $discount_section_background_color ); ?>;
		}

		/* PRODUCT SECTION( product_section ).*/
		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ubo__temp-prod-desc {
			color: <?php echo esc_html( $product_section_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ubo__temp-prod-price-new {
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
		}

		/* ACCEPT OFFER SECTION( product_section ).*/
		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ubo__temp-title {
			background-color: <?php echo esc_html( $primary_section_background_color ); ?>;
			color: <?php echo esc_html( $primary_section_text_color ); ?>;
			font-size: <?php echo esc_html( $primary_section_text_size ); ?>;
		}

		/*OFFER DESCRIPTION SECTION( product_section ).*/
		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ubo__temp-desc {
			background-color: <?php echo esc_html( $secondary_section_background_color ); ?>;
			color: <?php echo esc_html( $secondary_section_text_color ); ?>;
			font-size: <?php echo esc_html( $secondary_section_text_size ); ?>;
		}

		.wps_hide_checkbox {
			display: none;
		}
	</style>

	<?php
	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {
		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	$important = is_admin() ? '' : '!important';

	// Qty changed value.
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';

	// Image Link purpose.
	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}
	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump['id'] ), 'single-post-thumbnail' )[0];
	}
	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {
			$image = wc_placeholder_img_src();
		}
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	/*
	* Get price html.
	*/
	$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );

	$product = wc_get_product( $bump['id'] );

	$bumphtml = '';

	$bumphtml .= '<div class="upsell-offer-timer-section">';
	$bumphtml .= '<div class="upsell-offer-time">';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
		<div class = "wps_day_timer_block wps-timer-wrap" >
		<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_day_label">Days</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_hour_timer_block wps-timer-wrap">
		<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_hour_label">Hour</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_min_timer_block wps-timer-wrap">
		<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_min_label">Min</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_sec_timer_block wps-timer-wrap">
		<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_sec_label">Sec</div>
		</div>
		</div>';
	}
	// Countdown Timer Section End.

	$bumphtml .= '</div>';
	$bumphtml .= '</div>';

	$bumphtml .= '<div id="wps-ubo__temp-sec">';
	$bumphtml .= '<section id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class="wps-ubo__temp wps_upsell_offer_parent_wrapper ' . $wps_class_template_pro . ' wps_parent_wrapper_order_bump_' . $order_bump_key . '">'; // phpcs:ignore

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	$bumphtml .= '<input class="wps_hide_checkbox" type="checkbox" ' . $check . ' id ="wps_checkbox_tick_' . $order_bump_key . '" value="">';

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {    // smart offer upgrade.

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	$bumphtml .= '<article class="wps-ubo__temp-in">';
	$bumphtml .= '<div class="wps-ubo__temp-main">';
	$bumphtml .= '<div class="wps-ubo__temp-head">'; // Template header start.
	$bumphtml .= '<h3 class="wps-ubo__temp-title">' . $title . '</h3>';

	$bumphtml .= '<p class="wps-ubo__temp-desc"> ' . $description . '</p>';

	$bumphtml .= '</div>'; // Template header end.

	$bumphtml .= '<div class="wps-ubo__temp-prod-wrap">';
	$bumphtml .= '<div class="wps-ubo__temp-prod">';
	$bumphtml .= '<span class="wps-ubo__temp-prod-offer">' . $bump_price_html . '</span>';
	$bumphtml .= '<div class="wps-ubo__temp-prod-img">';
	$bumphtml .= '<a target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img src="' . esc_url( $image ) . '" alt="product-img"></a>';
	$bumphtml .= '</div>';

	$bumphtml .= '<div class="wps-ubo__temp-prod-content">';
	$bumphtml .= ' <h4 class="wps-ubo__temp-prod-title">' . esc_html( $bump['name'] ) . '</h4>';
	$average = $product->get_average_rating();
	if ( $average ) :    // HTML for product rating.
		$count   = $product->get_rating_count();
		$bumphtml .= '<div class="wps-ubo__temp-prod-rate">';
		$bumphtml .= '<span class="wps-ubo__temp-prod-rate-value">' . $average . ' <i class="dashicons dashicons-star-filled"></i></span>';
		$bumphtml .= '<span class="wps-ubo__temp-prod-rate-usr">(' . $count . ')</span>';
		$bumphtml .= '</div>';
	endif;

	$bumphtml .= '<p class="wps-ubo__temp-prod-desc">' . $product_description_text . '</p>'; // Product description.

	$bumphtml .= ' <div class="wps-ubo__temp-prod-price">';
	$bumphtml .= '<span class="wps-ubo__temp-prod-price-new">' . $bump_offer_price . '</span>';

	if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
		// WPS-8423: real min/max, unique id per bump, and the in-cart quantity as value.
		$bumphtml .= '<div class="wps-ubo__temp-prod-price-qty">';
		$bumphtml .= '<div class="wps-ubo__temp-prod-price-qty-change">';
		$bumphtml .= '<span class="wps-ubo__temp-prod-price-qty-sub wps-ubo__qty-btn">-</span>';
		$bumphtml .= '<input type="number" id="wps_ubo_qty_' . esc_attr( $order_bump_key ) . '" class="wps-ubo_quantity_value" value="' . esc_attr( wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) ) . '" min="' . esc_attr( $wps_upsell_bump_products_min_quantity ) . '" max="' . esc_attr( $wps_upsell_bump_products_max_quantity ) . '" placeholder="Qty" />';
		$bumphtml .= '<span class="wps-ubo__temp-prod-price-qty-add wps-ubo__qty-btn">+</span></div>';
		$bumphtml .= '</div>';
		$bumphtml .= '</div>';
	} elseif ( 'yes' === $wps_upsell_enable_quantity && 'fixed_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! empty( $wps_upsell_bump_products_fixed_quantity ) ) {
		// WPS-8423: show and send the configured fixed quantity ( was always 1 ).
		$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '</label>';
		$bumphtml .= '<input type="hidden" class="wps_ubo_fixed_qty" value="' . esc_attr( absint( $wps_upsell_bump_products_fixed_quantity ) ) . '">';
	} else {
		$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':1</label>';
	}

	$bumphtml .= '</div>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div>';
	$bumphtml .= '<div class="wps-ubo__temp-foot">';
	$bumphtml .= '<div class="wps-ubo__temp-btn-wrap wps-left" id="wps_button_id_' . esc_html( $order_bump_key ) . '">';
	// WPS-8423: show "Remove" ( not "Add" ) when the offer is already in the cart.
	$wps_add_btn_active = empty( $check ) ? ' wps-active' : '';
	$wps_rmv_btn_active = ! empty( $check ) ? ' wps-active' : '';
	$bumphtml .= '<input name="add_offer_in_cart_checkbox"  type="checkbox" ' . $check . ' id ="wps_checkbox_offer' . esc_html( $order_bump_key ) . '" class="wps-ubo__temp-prod-check add_offer_in_cart">';

	$bumphtml .= '<button type ="button" class="wps-ubo__temp-add-btn wps-ubo__btn' . $wps_add_btn_active . ' wps-ubo_add_prod' . esc_html( $order_bump_key ) . '"><i class="dashicons dashicons-cart"></i> Add item to cart</button>';

	$bumphtml .= '<button type ="button" class="wps-ubo__temp-rmv-btn wps-ubo__btn' . $wps_rmv_btn_active . ' wps-ubo_remove_prod' . esc_html( $order_bump_key ) . '"><i class="dashicons dashicons-trash"></i> Remove item from cart</button>';
	$bumphtml .= '<div class="wps-ubo__temp-btn-notice"><span class="wps-notice"></span></div>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div>';
	$bumphtml .= '</article>';
	$bumphtml .= '</section>';
	$bumphtml .= '</div>';

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}

	return $bumphtml;
}

/**
 * Bump Offer Html For Summer Cool.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_10( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';   // Discount Title. for fixes price.

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : ''; // Discount Title. for percentage price.

	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';   // Lead Title.

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	// Setting to enable disable permalink.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];   // Offer Description.
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';

	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// SECONDARY SECTION( secondary_section ).
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	$bump_offer_product_permalink = '';

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	// Add url of the offer product in the bump info.
	if ( 'on' == $wps_bump_enable_permalink ) {
		$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );
	}
	?>
	<?php $parent_border_width = 'double' === $parent_border_type ? '4px' : '2px'; ?>
	<!--  HTML goes down here. -->
	<style type="text/css">
		/**
		* All of the CSS for your public-facing functionality should be
		* included in this file.
		*/
		<?php echo esc_html( $order_bump_div_id ); ?> {
			display: block;
			width: 100%;
			padding-top: <?php echo esc_html( $parent_top_vertical_spacing ) . esc_html( 'px' ); ?>;
			padding-bottom: <?php echo esc_html( $parent_bottom_vertical_spacing ) . esc_html( 'px' ); ?>;
			clear: both;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ob-st {
			border: <?php echo esc_html( $parent_border_type . ' ' . $parent_border_color . ' ' . $parent_border_width ); ?>;
			margin: 0 auto;
			<?php
			if ( 'no' === $wps_ubo_template_adaption ) :
				?>
			max-width: 400px;
			<?php endif; ?>
		}

		.wps-ob-st {
			font-family: 'Source Sans Pro', sans-serif;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ob-st {
			background-color: <?php echo esc_html( $parent_background_color ); ?>;
			padding: 20px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ob-st__m-title {
			padding: 10px;
			background: #f5f5f5;
			border-radius: 5px;
			margin: 0 0 15px;
			background-color: <?php echo esc_html( $discount_section_background_color ); ?>;
			font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ob-st__m-c-p {
			font-size: 14px;
			line-height: 1.5;
			margin: 0 0 10px;
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ob-st__m-c-price {
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
			font-weight: 700;
			line-height: 1.25;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ob-st__head {
			font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>;
			background-color: <?php echo esc_html( $primary_section_background_color ); ?>;
			border-radius: 5px;
			margin: 0 0 15px;
			padding: 10px;
			color: <?php echo esc_html( $primary_section_text_color ); ?>
		}


		@keyframes leftright {
			0% {
				transform: translateX(-5px)scaleX(-1);
			}

			60% {
				transform: translateX(-2px)scaleX(-1);
			}

			100% {
				transform: translateX(-5px)scaleX(-1);
			}
		}

		<?php echo esc_html( $order_bump_div_id ); ?> span.wps_upsell_offer_arrow {
			display: inline-block;
			transform: rotate(180deg);
			animation: leftright 0.4s infinite ease;
			width: 20px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow svg {
			fill: <?php echo esc_html( $primary_section_arrow_color ); ?>
		}

		.wps_upsell_product_permalink {
			text-decoration: none !important;
		}

		.wps-ob-st {
			padding: 15px;
			border: 1px solid #dcdcdc;
			margin: 20px 0;
		}

		.wps-ob-st__m-in {
			display: flex;
			align-items: flex-start;
			gap: 20px;
		}

		#wps-ob-st .wps-ob-st__m-in img {
			max-width: 140px;
			width: 100%;
			aspect-ratio: 1;
			object-fit: cover;
			border-radius: 5px;
		}

		.wps-ob-st__m-title {
			font-size: 24px;
			font-weight: 700;
			margin: 0 0 15px;
			line-height: 1.25;
		}

		.wps-ob-st__m-c-h2 {
			font-size: 18px;
			font-weight: 700;
			line-height: 1.25;
			margin: 0 0 10px;
			text-decoration: none !important;
		}

		.wps-ob-st__m-c-h2.wps_upsell_product_permalink {
			text-decoration: none !important;
		}

		.wps-ob-st__m-c-p {
			font-size: 14px;
			line-height: 1.5;
			margin: 0 0 10px;
		}

		.wps-ob-st__head {
			padding: 10px;
			background: #f5f5f5;
			border-radius: 5px;
			margin: 0 0 15px;
		}

		.wps-ob-st__m-c-price del {
			font-weight: 400;
			color: #dcdcdc;
		}

		.wps-ob-st__head label {
			display: block;
			line-height: 1.25;
			cursor: pointer;
			margin: 0;
		}

		.wps-ob-st__head input[type=checkbox] {
			margin: 0 5px 0 0;
		}

		#wps-ob-st.ob_cont-full .wps-ob-st__m-in img {
			max-width: 380px;
		}

		.ob_cont-full .wps-ob-st__m-in {
			flex-direction: column;
		}

		@media screen and (max-width: 520px) {
			#wps-ob-st .wps-ob-st__m-in img {
				max-width: 80px;
			}
		}

		@media screen and (max-width: 380px) {
			#wps-ob-st .wps-ob-st__m-in img {
				max-width: 380px;
			}

			.wps-ob-st__m-in {
				flex-direction: column;
			}
		}
	</style>

	<?php

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {
		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	$important = is_admin() ? '' : '!important';

	// Qty changed value.
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';

	// Image Link purpose.
	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}
	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump['id'] ), 'single-post-thumbnail' )[0];
	}
	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {
			$image = wc_placeholder_img_src();
		}
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	/*
	* Get price html.
	*/
	$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );

	$product = wc_get_product( $bump['id'] );
	$bumphtml  = '';

	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps_upsell_offer_main_wrapper wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml                .= '<div class = "wps_upsell_offer_parent_wrapper" >';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
		<div class = "wps_day_timer_block wps-timer-wrap" >
		<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_day_label">Days</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_hour_timer_block wps-timer-wrap">
		<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_hour_label">Hour</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_min_timer_block wps-timer-wrap">
		<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_min_label">Min</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_sec_timer_block wps-timer-wrap">
		<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_sec_label">Sec</div>
		</div>
		</div>';
	}
	// Countdown Timer Section End.

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}

	// Creating  red arrow html.
	if ( 'on' === $wps_enable_red_arrow_feature ) {
		$wps_ubo_red_arrow_svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 198 111.52" demo="0 0 198 111.52"><defs></defs><g id="a"/><g id="b"><g id="c"><polygon class="d" points="198 25.35 198 86.17 96.62 86.17 96.62 111.52 48.36 83.64 0 55.76 48.36 27.88 96.62 0 96.62 25.35 198 25.35"/></g></g></svg>';
		$wps_ubo_red_arrow_html = '<span class="wps_upsell_offer_arrow">' . $wps_ubo_red_arrow_svg . '</span>';
	} else {
		$wps_ubo_red_arrow_html = '';
	}

	$bumphtml .= '<div id="wps-ob-st" class="wps-ob-st">';
	$bumphtml .= '<div class="wps-ob-st__head">';
	$bumphtml .= '<label for="wps-ob-st__head-check" class = "wps_head_check_ubo">';
	$bumphtml .= $wps_ubo_red_arrow_html;
	$bumphtml .= '<input type="checkbox" ' . $check . ' class="add_offer_in_cart" id="wps_checkbox_offer' . esc_html( $order_bump_key ) . '" />';
	$bumphtml .= '<span>' . $title . '</span>';

	$bumphtml .= '</label>';

	$bumphtml .= '</div>';

	$bumphtml .= '<div class="wps-ob-st__main">';
	$bumphtml .= ' <div class="wps-ob-st__m-title">' . $bump_price_html . '</div>';
	$bumphtml .= '<div class="wps-ob-st__m-in">';

	if ( 'on' === $wps_bump_enable_permalink ) {      // Permalinks Fro The Product Image.
		$bumphtml .= '<a target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img src="' . esc_url( $image ) . '" alt="test"></a>';
	} else {
		$bumphtml .= '<img src="' . esc_url( $image ) . '" alt="test">';
	}

	// Image Product Gallery.
	$wps_product_image_slider = isset( $bump['wps_ubo_offer_product_image_slider'] ) ? $bump['wps_ubo_offer_product_image_slider'] : '';
	if ( 'yes' === $wps_product_image_slider && wps_ubo_lite_if_pro_exists() && ( ( is_cart() ) || ( is_checkout() ) ) ) {
		$bumphtml  .= wps_product_image_gallery_callback( $bump['id'] );
	}

	$bumphtml .= '<div class="wps-ob-st__m-c">';
	$bumphtml .= ' <div class="wps-ob-st__m-c-h2">';  // Permalinks For Product Name.
	if ( 'on' === $wps_bump_enable_permalink ) {
		$bumphtml .= '<h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '"><a target="' . esc_html( $wps_bump_target_attr ) . '" class="wps_upsell_product_permalink" href="' . esc_url( $bump_offer_product_permalink ) . '">' . $bump['name'] . '</a></h4>';
	} else {
		$bumphtml .= '<h4 class="wps_bump_name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . $bump['name'] . '</h4>';
	}

	$bumphtml .= '</div>';

	$bumphtml .= ' <div class="wps-ob-st__m-c-p">' . $description . '</div>';
	$bumphtml .= ' <div class="wps-ob-st__m-c-price">';
	$bumphtml .= $bump_offer_price;
	$bumphtml .= '</div>';

	$bumphtml .= ' <div class="wps-ob-st__m-c-price">';
	if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
		$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
		$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">';
	}

	$bumphtml .= '</div>';

	$bumphtml .= '</div>';
	$bumphtml .= '</div>';
	$bumphtml .= '</div>';

	$bumphtml .= '</div>';

	$bumphtml .= '</div>';
	$bumphtml .= '</div>';

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}

	return $bumphtml;
}


/**
 * Bump Offer Html For Summer Cool.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_11( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';   // Discount Title. for fixes price.

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : ''; // Discount Title. for percentage price.

	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';   // Lead Title.

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	$parent_border_width = 'double' === $parent_border_type ? '4px' : '2px';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump['id'] ), 'single-post-thumbnail' )[0];
	}
	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {
			$image = wc_placeholder_img_src();
		}
	}

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {
		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	/*
	* Get price html.
	*/
	$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];   // Offer Description.
	$product_description_text = $bump['design_text']['wps_bump_offer_decsription_text'];

	$bumphtml = '';

	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps_upsell_offer_main_wrapper wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml                .= '<div class = "wps_upsell_offer_parent_wrapper" >';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
		<div class = "wps_day_timer_block wps-timer-wrap" >
		<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_day_label">Days</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_hour_timer_block wps-timer-wrap">
		<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_hour_label">Hour</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_min_timer_block wps-timer-wrap">
		<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_min_label">Min</div>
		</div>
		<div class ="wps_timer_sept">:</div>

		<div class = "wps_sec_timer_block wps-timer-wrap">
		<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
		<div id = "wps_sec_label">Sec</div>
		</div>
		</div>';
	}

	// Countdown Timer Section End.
	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}

	?>
	<style>
		.bump-offer-container {
			max-width: 650px;
			margin: 0 auto;
			border: 2px solid #007BFF;
			border-radius: 15px;
			background: linear-gradient(145deg, #ffffff, #f0f0f0);
			padding: 20px;
			box-shadow: 5px 5px 10px #aaaaaa, -5px -5px 10px #ffffff;
			transition: transform 0.3s ease-in-out;
		}

		.bump-offer-container:hover {
			transform: scale(1.02);
		}

		.bump-offer-title {
			font-size: 28px;
			font-weight: 700;
			margin-bottom: 20px;
			text-align: center;
			color: #007BFF;
		}

		.bump-offer-product {
			display: flex;
			align-items: center;
			margin-bottom: 20px;
		}

		.bump-offer-product img {
			max-width: 120px;
			border-radius: 10px;
			margin-right: 20px;
			box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.1);
		}

		.bump-offer-product-details {
			flex: 1;
		}

		.bump-offer-product-name {
			font-size: 20px;
			font-weight: 600;
			margin-bottom: 10px;
			color: #333;
		}

		.bump-offer-product-description {
			font-size: 16px;
			color: #555;
			margin-bottom: 10px;
		}

		.bump-offer-product-price {
			font-size: 18px;
			font-weight: 700;
			color: #28a745;
		}

		.bump-offer-checkbox {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			margin-top: 20px;
		}

		.bump-offer-checkbox input[type="checkbox"] {
			margin-right: 10px;
			transform: scale(1.5);
		}

		.bump-offer-checkbox label {
			font-size: 18px;
			color: #333;
		}

		@media (max-width: 650px) {
			.bump-offer-product {
				flex-direction: column;
				align-items: flex-start;
			}

			.bump-offer-product img {
				margin-right: 0;
				margin-bottom: 10px;
			}
		}



		@keyframes leftright {
			0% {
				transform: translateX(-5px)scaleX(-1);
			}

			60% {
				transform: translateX(-2px)scaleX(-1);
			}

			100% {
				transform: translateX(-5px)scaleX(-1);
			}
		}

		@keyframes shadow-pulse {

			0% {
				box-shadow: 0 0 0 1px #dcdcdc;
			}

			100% {
				box-shadow: 0 0 0 7px transparent;
			}
		}

		<?php echo esc_html( $order_bump_div_id ); ?> span.wps_upsell_offer_arrow {
			display: inline-block;
			transform: rotate(180deg);
			animation: leftright 0.4s infinite ease;
			width: 20px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_arrow svg {
			fill: <?php echo esc_html( $primary_section_arrow_color ); ?>
		}

		.wps_upsell_product_permalink {
			text-decoration: none !important;
		}


		<?php echo esc_html( $order_bump_div_id ); ?> .bump-offer-container {
			border: <?php echo esc_html( $parent_border_type . ' ' . $parent_border_color . ' ' . $parent_border_width ); ?>;
			margin: 0 auto;
			<?php
			if ( 'no' === $wps_ubo_template_adaption ) :
				?>
			max-width: 400px;
			<?php endif; ?>
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .bump-offer-container {
			background-color: <?php echo esc_html( $parent_background_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .bump-offer-title {
			background-color: <?php echo esc_html( $discount_section_background_color ); ?>;
			font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> {
			display: block;
			width: 100%;
			padding-top: <?php echo esc_html( $parent_top_vertical_spacing ) . esc_html( 'px' ); ?>;
			padding-bottom: <?php echo esc_html( $parent_bottom_vertical_spacing ) . esc_html( 'px' ); ?>;
			clear: both;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .bump-offer-product-description {
			color: <?php echo esc_html( $product_section_text_color ); ?>;
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
			white-space: pre-line;
		}


		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container {
			cursor: pointer;
			width: auto;
			font-size: 22px;
			height: 23px;
			margin: 0 0 6px 0;
			padding-left: 35px;
			position: relative;
			-webkit-user-select: none;
			-moz-user-select: none;
			-ms-user-select: none;
			user-select: none;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input {
			position: absolute;
			opacity: 0;
			cursor: pointer;
			height: 0;
			width: 0;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark {
			background-color: #ffffff;
		}


		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container .checkmark {
			position: absolute;
			top: 0;
			margin: 3px;
			left: 0;
			height: 25px;
			width: 25px;
			background-color: #ffffff;
			animation: shadow-pulse 1.5s infinite;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container input:checked~.checkmark:after {
			display: block;
			content: '';
			position: absolute;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_bump_checkbox_container .checkmark:after {
			left: 9px;
			top: 5px;
			width: 5px;
			height: 10px;
			border: solid #333;
			border-width: 0 3px 3px 0;
			-webkit-transform: rotate(45deg);
			-ms-transform: rotate(45deg);
			transform: rotate(45deg);
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_upsell_offer_img {
			width: <?php echo esc_html( $product_section_img_width . 'px' ); ?>;
			height: <?php echo esc_html( $product_section_img_height . 'px' ); ?>;
			max-width: 80px;
			max-height: 200px;
		}


		<?php echo esc_html( $order_bump_div_id ); ?> .wps_accept_offer_cla {
			font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>;
			background-color: <?php echo esc_html( $primary_section_background_color ); ?>;
			color: <?php echo esc_html( $primary_section_text_color ); ?>
		}
	</style>

	<?php

	// Creating  red arrow html.
	if ( 'on' === $wps_enable_red_arrow_feature ) {
		$wps_ubo_red_arrow_svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 198 111.52" demo="0 0 198 111.52"><defs></defs><g id="a"/><g id="b"><g id="c"><polygon class="d" points="198 25.35 198 86.17 96.62 86.17 96.62 111.52 48.36 83.64 0 55.76 48.36 27.88 96.62 0 96.62 25.35 198 25.35"/></g></g></svg>';
		$wps_ubo_red_arrow_html = '<div class = "wps_accept_offer_cla"><span class="wps_upsell_offer_arrow">' . $wps_ubo_red_arrow_svg . '</span>';
	} else {
		$wps_ubo_red_arrow_html = '<div class = "wps_accept_offer_cla">';
	}

	$bumphtml .= '<div class="bump-offer-container">
        <div class="bump-offer-title">' . wp_kses_post( $bump_price_html ) . '</div>
        <div class="bump-offer-product">';
	$bumphtml .= '<img class = "wps_upsell_offer_img" src="' . esc_url( $image ) . '" alt="Product Image">
            <div class="bump-offer-product-details">
                <div class="wps_bump_name bump-offer-product-name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . $bump['name'] . '</div>
                <div class="bump-offer-product-description">' . $product_description_text . '</div>
                <div class="bump-offer-product-price wps-ubo__temp-prod-price-new">' . $bump_offer_price . '</div>
            </div>
        </div>
        <div class="bump-offer-checkbox">';

	if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
		$bumphtml .= '<label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
		$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '">';
	}

	$bumphtml .= $wps_ubo_red_arrow_html;

	$check_attr = ! empty( $check ) ? ' ' . $check : '';

	$bumphtml .= '<label class="wps_upsell_bump_checkbox_container"><input type="checkbox"' . $check_attr . ' class="add_offer_in_cart" id="wps_checkbox_offer' . esc_html( $order_bump_key ) . '">
			<span class="checkmark"></span></label>
            <span class = "wps_accetp_offer_title">' . $title . '</span></div>
        </div>
    </div>';

	$bumphtml .= '</div></div>';

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}

	return $bumphtml;
}



/**
 * Bump Offer Html For Summer Cool.
 *
 * @param   string $bump        Consists all data about order bump.
 * @param   string $encountered_order_bump_id        Consists all data about order bump.
 * @param   string $order_bump_key        Consists all data about order bump.
 * @since   1.0.0
 */
function wps_ubo_lite_bump_offer_html_12( $bump, $encountered_order_bump_id = '', $order_bump_key = '' ) {

	$discount_title_fixed = ! empty( $bump['design_text']['wps_ubo_discount_title_for_fixed'] ) ? $bump['design_text']['wps_ubo_discount_title_for_fixed'] : '';   // Discount Title. for fixes price.

	$discount_title_percent = ! empty( $bump['design_text']['wps_ubo_discount_title_for_percent'] ) ? $bump['design_text']['wps_ubo_discount_title_for_percent'] : ''; // Discount Title. for percentage price.

	$title = ! empty( $bump['design_text']['wps_upsell_offer_title'] ) ? $bump['design_text']['wps_upsell_offer_title'] : '';   // Lead Title.

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	// Setting to enable disable permalink.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_bump_enable_permalink = ! empty( $wps_ubo_global_options['wps_bump_enable_permalink'] ) ? $wps_ubo_global_options['wps_bump_enable_permalink'] : '';

	$description = $bump['design_text']['wps_upsell_bump_offer_description'];   // Offer Description.
	// Red arrow setting.
	$wps_enable_red_arrow_feature = ! empty( $wps_ubo_global_options['wps_enable_red_arrow_feature'] ) ? $wps_ubo_global_options['wps_enable_red_arrow_feature'] : '';

	// Setting for the offer Quantity.
	$wps_upsell_enable_quantity              = ! empty( $bump['wps_upsell_enable_quantity'] ) ? $bump['wps_upsell_enable_quantity'] : '';
	$wps_upsell_bump_products_fixed_quantity = ! empty( $bump['wps_upsell_bump_products_fixed_quantity'] ) ? $bump['wps_upsell_bump_products_fixed_quantity'] : '';
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';
	$wps_upsell_bump_products_max_quantity   = ! empty( $bump['wps_upsell_bump_products_max_quantity'] ) ? $bump['wps_upsell_bump_products_max_quantity'] : '';
	$wps_upsell_offer_quantity_type          = ! empty( $bump['wps_upsell_offer_quantity_type'] ) ? $bump['wps_upsell_offer_quantity_type'] : '';

	// PARENT WRAPPER DIV CSS( parent_wrapper_div ).
	$parent_border_type             = ! empty( $bump['design_css']['parent_border_type'] ) ? $bump['design_css']['parent_border_type'] : '';
	$parent_border_color            = ! empty( $bump['design_css']['parent_border_color'] ) ? $bump['design_css']['parent_border_color'] : '';
	$parent_background_color        = ! empty( $bump['design_css']['parent_background_color'] ) ? $bump['design_css']['parent_background_color'] : '';
	$parent_top_vertical_spacing    = ! empty( $bump['design_css']['top_vertical_spacing'] ) ? $bump['design_css']['top_vertical_spacing'] : '';
	$parent_bottom_vertical_spacing = ! empty( $bump['design_css']['bottom_vertical_spacing'] ) ? $bump['design_css']['bottom_vertical_spacing'] : '0';

	// DISCOUNT SECTION( discount_section ).
	$discount_section_background_color = ! empty( $bump['design_css']['discount_section_background_color'] ) ? $bump['design_css']['discount_section_background_color'] : '';
	$discount_section_text_color       = ! empty( $bump['design_css']['discount_section_text_color'] ) ? $bump['design_css']['discount_section_text_color'] : '';
	$discount_section_text_size        = ! empty( $bump['design_css']['discount_section_text_size'] ) ? $bump['design_css']['discount_section_text_size'] : '';

	// PRODUCT SECTION( product_section ).
	$product_section_text_color = ! empty( $bump['design_css']['product_section_text_color'] ) ? $bump['design_css']['product_section_text_color'] : '';
	$product_section_text_size  = ! empty( $bump['design_css']['product_section_text_size'] ) ? $bump['design_css']['product_section_text_size'] : '';
	$product_section_text_price_size  = ! empty( $bump['design_css']['product_section_price_text_size'] ) ? $bump['design_css']['product_section_price_text_size'] : '';
	$product_section_price_text_color = ! empty( $bump['design_css']['product_section_price_text_color'] ) ? $bump['design_css']['product_section_price_text_color'] : '';

	$product_section_img_width  = ! empty( $bump['design_css']['product_section_img_width'] ) ? $bump['design_css']['product_section_img_width'] : '';
	$product_section_img_height = ! empty( $bump['design_css']['product_section_img_height'] ) ? $bump['design_css']['product_section_img_height'] : '';

	// PRIMARY SECTION(primary_section ).
	$primary_section_background_color = ! empty( $bump['design_css']['primary_section_background_color'] ) ? $bump['design_css']['primary_section_background_color'] : '';
	$primary_section_text_color       = ! empty( $bump['design_css']['primary_section_text_color'] ) ? $bump['design_css']['primary_section_text_color'] : '';
	$primary_section_arrow_color      = ! empty( $bump['design_css']['primary_section_arrow_color'] ) ? $bump['design_css']['primary_section_arrow_color'] : '';
	$primary_section_text_size        = ! empty( $bump['design_css']['primary_section_text_size'] ) ? $bump['design_css']['primary_section_text_size'] : '';

	// SECONDARY SECTION( secondary_section ).
	$secondary_section_background_color = ! empty( $bump['design_css']['secondary_section_background_color'] ) ? $bump['design_css']['secondary_section_background_color'] : '';
	$secondary_section_text_color       = ! empty( $bump['design_css']['secondary_section_text_color'] ) ? $bump['design_css']['secondary_section_text_color'] : '';
	$secondary_section_text_size        = ! empty( $bump['design_css']['secondary_section_text_size'] ) ? $bump['design_css']['secondary_section_text_size'] : '';

	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	$order_bump_div_id = '#wps_upsell_offer_main_id_' . $encountered_order_bump_id;

	$bump_offer_product_permalink = '';

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );
	$wps_ubo_template_adaption = ! empty( $wps_ubo_global_options['wps_ubo_temp_adaption'] ) ? $wps_ubo_global_options['wps_ubo_temp_adaption'] : '';

	// Add url of the offer product in the bump info.
	if ( 'on' == $wps_bump_enable_permalink ) {
		$bump_offer_product_permalink = esc_url_raw( get_permalink( $bump['id'] ) );
	}

	$parent_border_width = 'double' === $parent_border_type ? '4px' : '2px';

	// Template adaption.
	$wps_ubo_global_options    = get_option( 'wps_ubo_global_options', wps_ubo_lite_default_global_options() );

	$check = '';

	// Retain Checked if offer is added except for admin.
	if ( ! is_admin() && function_exists( 'WC' ) && ! empty( WC()->session ) ) {
		if ( '' !== wps_ubo_lite_get_offer_cart_item_key( $order_bump_key, $encountered_order_bump_id ) ) {

			$check = 'checked';
		}
	}

	if ( ! empty( $bump['bump_price_html'] ) ) {

		$discount_title_fixed   = str_replace( '{dc_price}', $bump['bump_price_html'], $discount_title_fixed );
		$discount_title_percent = str_replace( '{dc_%}', $bump['bump_price_html'], $discount_title_percent );
	}

	$important = is_admin() ? '' : '!important';

	// Qty changed value.
	$wps_upsell_bump_products_min_quantity   = ! empty( $bump['wps_upsell_bump_products_min_quantity'] ) ? $bump['wps_upsell_bump_products_min_quantity'] : '';

	// Image Link purpose.
	$wps_bump_target_attr = ! empty( $wps_ubo_global_options['wps_bump_target_link_attr_val'] ) ? $wps_ubo_global_options['wps_bump_target_link_attr_val'] : '';

	// Incase no offer is added return.
	$bump['id']   = ! empty( $bump['id'] ) ? sanitize_text_field( $bump['id'] ) : '';
	$bump_product = wc_get_product( $bump['id'] );

	// If offer not found return.
	if ( empty( $bump['id'] ) || empty( $bump_product ) ) {

		return;
	}
	$bump['name'] = ! empty( $bump['name'] ) ? sanitize_text_field( $bump['name'] ) : '';

	$bump['discount_price'] = ! empty( $bump['discount_price'] ) ? sanitize_text_field( $bump['discount_price'] ) : '0';

	// After v2.0.1!
	if ( ! empty( $bump['offer_image'] ) ) {
		$image = wp_get_attachment_image_src( $bump['offer_image'], 'single-post-thumbnail' )[0];
	}

	// If still not found.
	if ( empty( $image ) ) {
		$thumbnail_id = get_post_thumbnail_id( $bump['id'] );
		$image_src = $thumbnail_id ? wp_get_attachment_image_src( $thumbnail_id, 'single-post-thumbnail' ) : null;

		if ( $image_src && isset( $image_src[0] ) ) {
			$image = $image_src[0];
		}
	}
	if ( empty( $image ) ) {

		$bump_parent_id = $bump_product->get_parent_id();

		if ( ! empty( $bump_parent_id ) ) {

			$image = wp_get_attachment_image_src( get_post_thumbnail_id( $bump_parent_id ), 'single-post-thumbnail' )[0];
		} else {
			$image = wc_placeholder_img_src();
		}
	}

	if ( ! empty( $bump['price_type'] ) && 'fixed' === $bump['price_type'] ) {

		$bump_price_html = $discount_title_fixed;
	} else {

		$bump_price_html = $discount_title_percent;
	}

	/*
	* Get price html.
	*/
	$bump_offer_price = wps_ubo_lite_custom_price_html( $bump['id'], $bump['discount_price'] );
	$description = $bump['design_text']['wps_upsell_bump_offer_description'];   // Offer Description.
	$product_description_text = $bump['design_text']['wps_bump_offer_decsription_text'];

	$bumphtml = '';

	/*
		* Get price html.
		*/
	$bumphtml .= '<div id="wps_upsell_offer_main_id_' . $encountered_order_bump_id . '" class = "wps_upsell_offer_main_wrapper wps_new_template_12 wps_ubo_wrapper_index_' . $order_bump_key . '" >';

	$bumphtml .= '<input type="hidden" class ="target_id_cart_key" value="' . $bump['target_key'] . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_index" value="index_' . $order_bump_key . '">';
	$bumphtml .= '<input type="hidden" class ="order_bump_id" value="' . $encountered_order_bump_id . '">';

	$offer_product = wc_get_product( $bump['id'] );

	if ( ! empty( $offer_product ) && is_object( $offer_product ) && $offer_product->has_child() ) {

		$bumphtml .= '<input type="hidden" class ="offer_shown_id_type" value="variable">';
	}

	if ( ! empty( $bump['smart_offer_upgrade'] ) && 'yes' === $bump['smart_offer_upgrade'] ) {

		$bumphtml .= '<input type="hidden" class="order_bump_smo" value=' . $bump['smart_offer_upgrade'] . '>';
	}

	if ( is_admin() && ! empty( $bump['bump_price_at_zero'] ) ) :
		$bumphtml .= '<input type="hidden" class="bump_price_at_zero" value=' . $bump['bump_price_at_zero'] . '>';
	endif;

	$bumphtml                .= '<div class = "wps_upsell_offer_parent_wrapper" >';
	$bumphtml                .= '<div id = "wps_admin_timer"></div>';
	$wps_counter_timer_enable = isset( $bump['counter_timer'] ) ? $bump['counter_timer'] : '';
	$wps_evergreencounter_timer_enable = isset( $bump['evergreen_counter_timer'] ) ? $bump['evergreen_counter_timer'] : '';
	// Countdown Timer Section start.
	if ( ( 'yes' === $wps_counter_timer_enable || 'yes' == $wps_evergreencounter_timer_enable ) && wps_ubo_lite_if_pro_exists() ) {
		$bumphtml .= '<div class="expired_message_class" id = "expired_message' . esc_html( $order_bump_key ) . '"></div>';
		$bumphtml .= '<div class = "wps_timer_count wps_upsell_offer_discount_section" id ="wps_timer' . esc_html( $order_bump_key ) . '">
			<div class = "wps_day_timer_block wps-timer-wrap" >
			<div id ="wps_day_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_day_label">Days</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_hour_timer_block wps-timer-wrap">
			<div id ="wps_hour_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_hour_label">Hour</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_min_timer_block wps-timer-wrap">
			<div id ="wps_min_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_min_label">Min</div>
			</div>
			<div class ="wps_timer_sept">:</div>
	
			<div class = "wps_sec_timer_block wps-timer-wrap">
			<div id ="wps_sec_time_' . esc_html( $order_bump_key ) . '">0</div>
			<div id = "wps_sec_label">Sec</div>
			</div>
			</div>';
	}
	// Countdown Timer Section End.

	if ( 'fixed_q' === $wps_upsell_offer_quantity_type ) {
		$wps_is_fixed_qty = 'true';
	} else {
		$wps_is_fixed_qty = 'false';
	}

	$bumphtml .= '<div class="wps-ob_temp-alpha-main" id="wps-ob_temp-alpha-main">
		<div class="wps-ob_temp-alpha" id="wps-ob_temp-alpha">
			<div class="wps-ob_ta-offer">' . $bump_price_html . '</div>
			<div class="wps-ob_temp-alpha-wrap">
				<div class="wps-ob_temp-alpha-in">
					<input type="checkbox" id="wps-ob_temp-alpha-check">';

	if ( 'on' === $wps_bump_enable_permalink ) {
		$bumphtml .= '<a target="' . $wps_bump_target_attr . '" href="' . $bump_offer_product_permalink . '"><img src="' . esc_url( $image ) . '" alt="product image" class="wps-ob_ta-p-img"></a>';

		$bumphtml .= '<div class="wps-ob_ta-p-name wps_bump_name bump-offer-product-name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '"><a target="' . esc_html( $wps_bump_target_attr ) . '" class="wps_upsell_product_permalink" href="' . esc_url( $bump_offer_product_permalink ) . '">' . $bump['name'] . '</a></div>';
	} else {

		$bumphtml .= '<img src="' . esc_url( $image ) . '" alt="product image" class="wps-ob_ta-p-img">';

		$bumphtml .= '<div class="wps-ob_ta-p-name wps_bump_name bump-offer-product-name" data-qty_allowed="' . esc_html( $wps_upsell_enable_quantity ) . '" data-wps_is_fixed_qty="' . esc_html( $wps_is_fixed_qty ) . '" data-wps_qty="' . esc_html( $wps_upsell_bump_products_fixed_quantity ) . '">' . $bump['name'] . '</div>';
	}

	$bumphtml .= '<div class="wps-ob_ta-p-price">' . $bump_offer_price . '</div>
					<div class="wps-ob_ta-p-desc">' . $product_description_text . '</div>
				</div>
				<div class="wps-ob_ta-o-desc">' . $description . '</div>
			</div>';
	if ( 'yes' === $wps_upsell_enable_quantity && 'variable_q' === $wps_upsell_offer_quantity_type && wps_ubo_lite_if_pro_exists() && ! $bump_product->is_type( 'variable' ) ) {
		$bumphtml .= '<div class = "wps_variable_qty_temp_12"><label for="wps_quantity_offer">' . __( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ) . ':</label>';
		$bumphtml .= '<input class="wps_input_quantity wps_quantity_input" type="number" name="wps_quantity_offer" value="' . wps_ubo_lite_get_offer_qty_in_cart( $order_bump_key, $wps_upsell_bump_products_min_quantity ) . '" min="' . $wps_upsell_bump_products_min_quantity . '" max="' . $wps_upsell_bump_products_max_quantity . '"></div>';
	}
	$bumphtml .= '<div class="wps-ob_ta-o-title">' . $title . '</div>
		</div>
	</div>';

	$bumphtml .= '<input name="add_offer_in_cart_checkbox"  type="checkbox" id ="wps_checkbox_offer' . esc_html( $order_bump_key ) . '" class="wps-ubo__temp-prod-check add_offer_in_cart wps_checkbox_template_12">';

	$bumphtml .= '</div></div>'; // end div close.

	// For simple product.
	if ( wps_ubo_lite_if_pro_exists() && ! empty( $offer_product ) && is_object( $offer_product ) && ! $offer_product->has_child() && ! is_admin() ) {

		$bumphtml .= apply_filters( 'wps_meta_forms_allowed_submission', $order_bump_div_id, $bump['meta_forms_allowed'], $bump['meta_form_fields'] );
	}
	?>
	<style>
		<?php echo esc_html( $order_bump_div_id ); ?> .wps_ubo_bump_offer_preview .wps-ob_temp-alpha-main {
			max-width: 420px;
			margin: auto;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps_variable_qty_temp_12 {
			text-align: center;
			padding: 10px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> .wps-ob_temp-alpha-main {
			container-type: inline-size;
			min-width: 220px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha {
			margin: 0 0 15px;
			border: <?php echo esc_html( $parent_border_type . ' ' . $parent_border_color . ' ' . $parent_border_width ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha.wps-ob_checked {
			border: 2px solid #78c900;
			border-top: none;
			border-bottom: none;
			border-radius: 8px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?>  #wps-ob_temp-alpha .wps-ob_temp-alpha-wrap {
			background: <?php echo esc_html( $parent_background_color ); ?>;
			padding: 75px 15px 15px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha img.wps-ob_ta-p-img {
			width: <?php echo esc_html( $product_section_img_width . 'px' ); ?>;
			height: <?php echo esc_html( $product_section_img_height . 'px' ); ?>;
			max-width: 120px;
			max-height: 120px;
			border-radius: 50%;
			object-fit: cover;
			margin: -60px auto 0;
			border: 5px solid #fff;
			box-shadow: 0 0 0 1.5px #e2e2e2;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_temp-alpha-in {
			position: relative;
			background: #fff;
			border-radius: 5px;
			border: 1px solid #E2E2E2;
			margin: 0 0 15px;
			text-align: center;
			padding: 0 15px 15px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha #wps-ob_temp-alpha-check {
			display: none;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-p-name {
			font-size: 24px;
			margin: 10px 0;
			line-height: 1.25;
			font-weight: bold;
			color: #1e1e1e;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-p-price {
			font-size: <?php echo esc_html( $product_section_text_price_size ) . esc_html( 'px' ); ?>;
			font-weight: bold;
			color: <?php echo esc_html( $product_section_price_text_color ); ?>;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-p-price del {
			color: #6c6c6c;
			font-weight: normal;
			margin: 0 5px 0 0;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-p-desc,
		#wps-ob_temp-alpha .wps-ob_ta-o-desc {
			font-size: <?php echo esc_html( $product_section_text_size ) . esc_html( 'px' ); ?>;
			line-height: 1.5;
			text-align: center;
			font-weight: normal;
			color: <?php echo esc_html( $product_section_text_color ); ?>
		}


		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-o-desc {
			font-size: <?php echo esc_html( $secondary_section_text_size ) . esc_html( 'px' ); ?>;
			line-height: 1.5;
			text-align: center;
			font-weight: normal;
			color: <?php echo esc_html( $secondary_section_text_color ); ?>
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-offer {
			background: <?php echo esc_html( $discount_section_background_color ); ?>;
			text-align: center;
			padding: 15px;
			border-radius: 5px 5px 0 0;
			position: relative;
			line-height: 1.25;
			font-size: <?php echo esc_html( $discount_section_text_size ) . esc_html( 'px' ); ?>;
			color: <?php echo esc_html( $discount_section_text_color ); ?>;
			font-weight: bold;
			letter-spacing: 0.4px;
		}

		<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-o-title {
			padding: 15px;
			color: <?php echo esc_html( $primary_section_text_color ); ?>;
			;
			background: <?php echo esc_html( $primary_section_background_color ); ?>;
			font-size: <?php echo esc_html( $primary_section_text_size ) . esc_html( 'px' ); ?>;
			text-align: center;
			border-radius: 0 0 5px 5px;
			line-height: 1.25;
			cursor: pointer;
		}

		@container (min-width: 620px) {
			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha {
				display: grid;
				grid-template-columns: 4fr 1fr;
				gap: 15px 0;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-offer {
				order: 1;
				grid-column-start: 1;
				grid-column-end: 3;
				border-radius: 5px;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_temp-alpha-wrap {
				display: grid;
				gap: 15px;
				grid-template-columns: 1fr 1fr;
				padding: 15px 15px 15px 75px;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-o-title {
				border-radius: 0 5px 5px 0;
				display: flex;
				align-items: center;
				font-size: 32px;
				font-weight: normal;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_temp-alpha-in {
				margin: 0;
				display: flex;
				flex-direction: column;
				padding: 15px 15px 15px 85px;
				text-align: left;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha h3.wps-ob_ta-p-name {
				margin: 0 0 10px;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha img.wps-ob_ta-p-img {
				margin: 0;
				position: absolute;
				left: -60px;
				top: 50%;
				transform: translate(0, -50%);
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-p-desc,
			#wps-ob_temp-alpha .wps-ob_ta-o-desc {
				text-align: left;
			}

			<?php echo esc_html( $order_bump_div_id ); ?> #wps-ob_temp-alpha .wps-ob_ta-o-desc {
				display: flex;
				align-items: center;
			}
		}
	</style>
	<?php
	return $bumphtml;
}



/**
 * Bump Offer Product Image Gallery.
 *
 * @param   string $bump_id        Product Id.
 * @since   1.0.0
 */
function wps_product_image_gallery_callback( $bump_id ) {

	$product = new WC_product( $bump_id );
	$attachment_ids = $product->get_gallery_image_ids();

	$bumphtml = '';

	$bumphtml .= '<div class="wps_product_gallery_img_focus_wrapper"><div class="wps_product_gallery_img_focus_wrapper_box"></div><span class="close">+</span></div>';
	$bumphtml .= '<div class="wps_product_gallery_wrapper">';

	foreach ( $attachment_ids as $attachment_id ) {
		$bumphtml .= '<div class="wps_upsell_offer_img_wrap" ><img class="wps_upsell_offer_img_gallery" src="' . esc_url( wp_get_attachment_url( $attachment_id ) ) . '" data-id="' . $bump_id . '"></div>';
	}
	$bumphtml .= '</div>';

	return $bumphtml;
}

/**
 * Handling Funnel offer-page posts deletion which are dynamically assigned of one click upsell.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_offer_page_posts_deletion_funnel_builder' ) ) {

	/**
	 * Wwwps_upsell_lite_offer_page_posts_deletion_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return void.
	 */
	function wps_upsell_lite_offer_page_posts_deletion_funnel_builder() {
		// Get all funnels.
		$all_created_funnels = get_option( 'wps_wocuf_funnels_list', array() );
		// Get all saved offer post ids.
		$saved_offer_post_ids = get_option( 'wps_upsell_lite_offer_post_ids', array() );

		if ( ! empty( $all_created_funnels ) && is_array( $all_created_funnels ) && count(
			$all_created_funnels
		) && ! empty( $saved_offer_post_ids ) && is_array( $saved_offer_post_ids ) && count(
			$saved_offer_post_ids
		) ) {

			$funnel_offer_post_ids = array();

			// Retrieve all valid( present in funnel ) offer assigned page post ids.
			foreach ( $all_created_funnels as $funnel_id => $single_funnel ) {

				if ( ! empty( $single_funnel['wps_upsell_post_id_assigned'] ) && is_array( $single_funnel['wps_upsell_post_id_assigned'] ) && count( $single_funnel['wps_upsell_post_id_assigned'] ) ) {

					foreach ( $single_funnel['wps_upsell_post_id_assigned'] as $offer_post_id ) {

						if ( ! empty( $offer_post_id ) ) {

							$funnel_offer_post_ids[] = $offer_post_id;
						}
					}
				}
			}

			// Now delete save posts which are not present in funnel.

			foreach ( $saved_offer_post_ids as $saved_offer_post_key => $saved_offer_post_id ) {
				if ( ! in_array( (string) $saved_offer_post_id, $funnel_offer_post_ids, true ) ) {

					unset( $saved_offer_post_ids[ $saved_offer_post_key ] );
				}
			}

			// Update saved offer post ids array.
			$saved_offer_post_ids = array_values( $saved_offer_post_ids );
			update_option( 'wps_upsell_lite_offer_post_ids', $saved_offer_post_ids );
		}
	}
}


/**
 * Upsell supported payment gateways for which Parent Order is secured.
 * Either with Initial payment or via Cron.
 *
 * @since    3.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_payment_gateways_with_parent_secured_funnel_builder' ) ) {
	/**
	 * Wwps_upsell_lite_payment_gateways_with_parent_secured_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_payment_gateways_with_parent_secured_funnel_builder() {
		$gateways_with_parent_secured = array(
			'cod', // Cash on delivery.
		);

		return apply_filters( 'wps_upsell_lite_pg_with_parent_secured', $gateways_with_parent_secured );
	}
}



/**
 * Check if Divi Builder plugin is active or not.
 *
 * @since    3.0.0
 */
if ( ! function_exists( 'wps_upsell_divi_builder_plugin_active_funnel_builder' ) && ( ! wps_ubo_lite_is_plugin_active( 'woocommerce-one-click-upsell-funnel-pro/woocommerce-one-click-upsell-funnel-pro.php' ) ) ) {
	/**
	 * Wwps_upsell_divi_builder_plugin_active_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_divi_builder_plugin_active_funnel_builder() {
		$desired_woocommerce_theme = 'Divi';

		// Get the current active theme's slug.
		$active_theme = get_stylesheet();

		// Compare the active theme with the desired WooCommerce theme.
		if ( $active_theme === $desired_woocommerce_theme ) {
			return true;
		} else {
			return false;
		}
	}
}

/**
 * Add Go pro popup.
 *
 * @param   string $location        Location of page where you want to show popup.
 * @since   1.2.0
 */
if ( ! function_exists( 'wps_upsee_lite_go_pro_funnel_builder' ) ) {
	/**
	 * Wwps_upsee_lite_go_pro_funnel_builder.
	 *
	 * @since 2.0.0
	 * @param string $location upsell offer.
	 * @return void
	 */
	function wps_upsee_lite_go_pro_funnel_builder( $location = 'pro' ) {

		if ( 'pro' === $location ) {

			$message = esc_html__( 'Stucked with Limited Gateway access? Unlock your power to explore more.', 'upsell-order-bump-offer-for-woocommerce' );
		} else {

			$message = esc_html__( 'Stucked to limited Order Funnel? Unlock your power to explore more.', 'upsell-order-bump-offer-for-woocommerce' );
		}

		ob_start();
		?>
		<!-- Go pro popup wrap start. -->
		<div class="wps_ubo_lite_go_pro_popup_wrap" id="all_offers_ubo_lite">
			<!-- Go pro popup main start. -->
			<div class="wps_ubo_lite_go_pro_popup">
				<!-- Main heading. -->
				<div class="wps_ubo_lite_go_pro_popup_head">
					<h2><?php esc_html_e( 'Want More? Go Pro !!', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
					<!-- Close button. -->
					<a href="" class="wps_ubo_lite_go_pro_popup_close">
						<span>&times;</span>
					</a>
				</div>

				<!-- Notice icon. -->
				<div class="wps_ubo_lite_go_pro_popup_head"><img src="<?php echo esc_url( WPS_WOCUF_URL_FUNNEL_BUILDER . 'admin/resources/icons/pro.png' ); ?> ">
				</div>

				<!-- Notice. -->
				<div class="wps_ubo_lite_go_pro_popup_content">
					<p class="wps_ubo_lite_go_pro_popup_text">
						<?php echo esc_html( $message ); ?>
					</p>
					<p class="wps_ubo_lite_go_pro_popup_text">
						<?php esc_html_e( 'Go with our premium version and make unlimited numbers of Upsells. Get more smart features and make the most attractive offers with all of your products. Set Relevant offers for specific targets which will ensure customer satisfaction and higher conversion rates.', 'upsell-order-bump-offer-for-woocommerce' ); ?>
					</p>
				</div>

				<!-- Go pro button. -->
				<div class="wps_ubo_lite_go_pro_popup_button">
					<a class="button wps_ubo_lite_overview_go_pro_button" target="_blank" href="https://wpswings.com/product/one-click-upsell-funnel-for-woocommerce-pro/?utm_source=wpswings-upsell-funnel-pro&utm_medium=upsell-funnel-org-backend&utm_campaign=WPS-upsell-funnel-pro"><?php echo esc_html__( 'Upgrade to Premium', 'upsell-order-bump-offer-for-woocommerce' ) . ' <span class="dashicons dashicons-arrow-right-alt"></span>'; ?></a>
				</div>
			</div>
			<!-- Go pro popup main end. -->
		</div>
		<!-- Go pro popup wrap end. -->
		<?php
		$popup_html = ob_get_contents();
		ob_end_clean();
		$allowed_html = wps_upselllite_allowed_html_funnel_builder();
		echo wp_kses( $popup_html, $allowed_html );
	}
}

/**
 * This function returns just allowed html for order bump.
 *
 * @since    1.0.0
 */
if ( ! function_exists( 'wps_upselllite_allowed_html_funnel_builder' ) ) {

	/**
	 * Wwps_upselllite_allowed_html_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upselllite_allowed_html_funnel_builder() {
		 // Return the complete html elements defined by us.
		$allowed_html = array(
			'input'   => array(
				'class'       => array(
					'add_offer_in_cart',
					'offer_shown_id',
					'offer_shown_discount',
				),
				'id'          => array(
					'target_id_cart_key',
				),
				'name'        => array(),
				'placeholder' => array(),
				'value'       => array(),
				'type'        => array( 'hidden', 'checkbox' ),
				'checked'     => array(),
				'min'         => array(),
				'max'         => array(),
			),
			'label'   => array(
				'class' => array( 'wps_upsell_bump_checkbox_container' ),
				'id'    => array(),
				'value' => array(),
			),
			'span'    => array(
				'class' => array(
					'woocommerce-Price-amount',
					'amount',
					'woocommerce-Price-currencySymbol',
					'checkmark',
				),
				'id'    => array(),
				'value' => array(),
			),
			'br'      => '',
			'ins'     => '',
			'del'     => '',
			'h2'      => '',
			'h3'      => '',
			'h5'      => array(
				'class' => array(
					'add_offer_in_cart_text',
				),
			),
			'div'     => array(
				'class'                              => array(
					'wps_upsell_offer_main_wrapper',
					'wps_upsell_offer_parent_wrapper',
					'wps_upsell_offer_discount_section',
					'wps_upsell_offer_wrapper',
					'wps_upsell_offer_product_section',
					'wps_upsell_offer_image',
					'wps_upsell_offer_arrow',
					'wps_upsell_offer_product_content',
					'wps_upsell_offer_primary_section' => array(
						'div' => array(
							'img' => array(
								'src',
							),
						),
					),
					'wps_upsell_offer_secondary_section',
					'woocommerce-product-gallery__image',
					'wps_ubo_lite_go_pro_popup_wrap',
					'wps_ubo_lite_go_pro_popup',
					'wps_ubo_lite_go_pro_popup_head',
					'wps_ubo_lite_go_pro_popup_content',
					'wps_ubo_lite_go_pro_popup_button',
				),
				'id'                                 => array(),
				'value'                              => array(),
				'data-thumb'                         => array(),
				'data-thumb-alt'                     => array(),
				'woocommerce-product-gallery__image' => array(),
			),
			'svg'     => array(
				'xmlns'   => array(),
				'viewbox' => array(),
			),
			'defs'    => array(),
			'style'   => array(),
			'g'       => array(
				'id' => array(),
			),
			'polygon' => array(
				'class'  => array(),
				'points' => array(),
			),
			'p'        => array(
				'class' => array(
					'wps_upsell_offer_product_price',
					'wps_upsell_offer_product_description',
					'wps_ubo_lite_go_pro_popup_text',
				),
				'id'    => array(),
				'value' => array(),
			),
			'b'       => '',
			'img'     => array(
				'class'                   => array( 'wp-post-image' ),
				'id'                      => array(),
				'src'                     => array(),
				'style'                   => array(),
				'data-id'                 => array(),
				'width'                   => array(),
				'height'                  => array(),
				'alt'                     => array(),
				'data-caption'            => array(),
				'data-src'                => array(),
				'data-large_image'        => array(),
				'data-large_image_width'  => array(),
				'data-large_image_height' => array(),
				'srcset'                  => array(),
				'sizes'                   => array(),
			),
			'a'       => array(
				'href'   => array(),
				'class'  => array(
					'wps_ubo_lite_go_pro_popup_close',
					'button',
					'wps_ubo_lite_overview_go_pro_button',
				),
				'target' => '_blank',
			),
			'select'  => array(
				'id'                    => array(),
				'class'                 => array(),
				'name'                  => array(),
				'data-attribute_name'   => array(),
				'data-show_option_none' => array(),
				'order_bump_index'      => array(),
				'order'                 => array(),
				'attribute_pa_color'    => array(),
			),
			'h4'      => array(
				'data-wps_qty'          => array(),
				'data-wps_is_fixed_qty' => array(),
				'data-qty_allowed'      => array(),
				'class'                 => array(),
			),
			'option'  => array(
				'value'    => array(),
				'selected' => array(),
			),
		);
		?>

		<?php
		return $allowed_html;
	}
}


/**
 * Check if Elementor plugin is active or not.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_elementor_plugin_active_funnel_builder' ) ) {
	/**
	 * Wwps_upsell_lite_elementor_plugin_active_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_elementor_plugin_active_funnel_builder() {
		if ( wps_upsell_lite_is_plugin_active_funnel_builder( 'elementor/elementor.php' ) ) {

			return true;
		} else {

			return false;
		}
	}
}

/**
 * Elementor Upsell offer template 1.
 *
 * Standard Template ( Default ).
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_elementor_offer_template_1_funnel_builder' ) ) {

	/**
	 * Wps_upsell_lite_elementor_offer_template_1_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_elementor_offer_template_1_funnel_builder() {
		$elementor_data = '';
		if ( wps_upsell_lite_elementor_plugin_active_funnel_builder() ) {
			// phpcs:disable
			$elementor_data = file_get_contents(WPS_WOCUF_DIRPATH_FUNNEL_BUILDER . 'json/offer-template-1.json');
			// phpcs:enable

		} elseif ( wps_upsell_divi_builder_plugin_active_funnel_builder() ) {

			$elementor_data = '[et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_row column_structure="1_2,1_2" make_equal="on" _builder_version="4.18.1" _module_preset="default" custom_css_main_element="align-items: center" global_colors_info="{}"][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][wps_upsell_image][/et_pb_column][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_font="|700|||||||" header_text_color="#000000" header_font_size="40px" header_line_height="1.9em" header_2_font="|600|||||||" header_2_text_color="#000000" header_2_font_size="36px" header_2_line_height="1.6em" header_5_font="|700|||||||" header_5_text_color="#000000" header_5_line_height="2.3em" global_colors_info="{}"]<h2>[wps_upsell_title]</h2>
		<p>[wps_upsell_desc]</p>
		<h5>EXPIRING SOON</h5>
		<h1>[wps_upsell_price]</h1>[/et_pb_text][et_pb_code _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<style><!-- [et_pb_line_break_holder] -->  .custom-btn{<!-- [et_pb_line_break_holder] -->    background-color: #3ebf2e;<!-- [et_pb_line_break_holder] -->    padding: 14px 50px;<!-- [et_pb_line_break_holder] -->    color: #ffffff;<!-- [et_pb_line_break_holder] -->    display: inline-block;<!-- [et_pb_line_break_holder] -->    <!-- [et_pb_line_break_holder] -->  }<!-- [et_pb_line_break_holder] --></style><!-- [et_pb_line_break_holder] --><a href="[wps_upsell_yes]" style="background-color: #3ebf2e; padding: 10px 28px; display: inline-block; color: #fff; border-radius: 5px; margin-right: 20px; font-weight: 600;">ADD THIS TO MY ORDER</a><a href="[wps_upsell_no]" style="color: #05063d; text-decoration: underline;">No, I’m not interested</a>[/et_pb_code][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" custom_padding="||0px||false|false" global_colors_info="{}"][et_pb_row _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_3_font="|600|||||||" header_3_text_color="#000000" header_3_font_size="28px" width="61%" module_alignment="center" global_colors_info="{}"]<h3 style="text-align: center;">Amazing Features</h3>
		<div>
		<div style="text-align: center;"><span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tristique sit ut id cursus bibendum et. At ut odio tincidunt ipsum hac amet.Lorem</span></div>
		</div>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" custom_padding="0px||||false|false" global_colors_info="{}"][et_pb_row column_structure="1_3,1_3,1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_3_font="|600|||||||" header_3_text_color="#000000" header_3_font_size="24px" header_3_line_height="2em" global_colors_info="{}"]<h3 style="text-align: center;">Features #1</h3>
		<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content.</p>[/et_pb_text][/et_pb_column][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_3_font="|600|||||||" header_3_text_color="#000000" header_3_font_size="24px" header_3_line_height="2em" global_colors_info="{}"]<h3 style="text-align: center;">Features #1</h3>
		<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content.</p>[/et_pb_text][/et_pb_column][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_3_font="|600|||||||" header_3_text_color="#000000" header_3_font_size="24px" header_3_line_height="2em" global_colors_info="{}"]<h3 style="text-align: center;">Features #1</h3>
		<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content.</p>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" hover_enabled="0" global_colors_info="{}" sticky_enabled="0"][et_pb_row _builder_version="4.18.1" _module_preset="default" custom_css_main_element="text-align: center" width="500px" hover_enabled="0" sticky_enabled="0" border_radii="on|7px|7px|7px|7px" border_color_all="#c6c6c6" box_shadow_style="preset1" custom_padding="40px|30px|40px|30px|false|false"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="4_4"][et_pb_text _builder_version="4.18.1" _module_preset="default" custom_css_main_element="text-align: center;" hover_enabled="0" sticky_enabled="0" header_3_font_size="21px" header_3_font="|700|||||||" header_3_line_height="0.6em"]<div style="display: flex; justify-content: center; margin-bottom: 15px;"><svg width="22" height="20" viewbox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5245 0.463526C10.6741 0.00287054 11.3259 0.00287005 11.4755 0.463525L13.5819 6.9463C13.6488 7.15232 13.8408 7.2918 14.0574 7.2918H20.8738C21.3582 7.2918 21.5596 7.9116 21.1677 8.1963L15.6531 12.2029C15.4779 12.3302 15.4046 12.5559 15.4715 12.7619L17.5779 19.2447C17.7276 19.7053 17.2003 20.0884 16.8085 19.8037L11.2939 15.7971C11.1186 15.6698 10.8814 15.6698 10.7061 15.7971L5.19153 19.8037C4.79967 20.0884 4.27243 19.7053 4.42211 19.2447L6.52849 12.7619C6.59542 12.5559 6.5221 12.3302 6.34685 12.2029L0.832272 8.1963C0.440415 7.9116 0.641802 7.2918 1.12616 7.2918H7.94256C8.15917 7.2918 8.35115 7.15232 8.41809 6.9463L10.5245 0.463526Z" fill="#FDD600"></path></svg><br /><svg width="22" height="20" viewbox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5245 0.463526C10.6741 0.00287054 11.3259 0.00287005 11.4755 0.463525L13.5819 6.9463C13.6488 7.15232 13.8408 7.2918 14.0574 7.2918H20.8738C21.3582 7.2918 21.5596 7.9116 21.1677 8.1963L15.6531 12.2029C15.4779 12.3302 15.4046 12.5559 15.4715 12.7619L17.5779 19.2447C17.7276 19.7053 17.2003 20.0884 16.8085 19.8037L11.2939 15.7971C11.1186 15.6698 10.8814 15.6698 10.7061 15.7971L5.19153 19.8037C4.79967 20.0884 4.27243 19.7053 4.42211 19.2447L6.52849 12.7619C6.59542 12.5559 6.5221 12.3302 6.34685 12.2029L0.832272 8.1963C0.440415 7.9116 0.641802 7.2918 1.12616 7.2918H7.94256C8.15917 7.2918 8.35115 7.15232 8.41809 6.9463L10.5245 0.463526Z" fill="#FDD600"></path></svg><br /><svg width="22" height="20" viewbox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5245 0.463526C10.6741 0.00287054 11.3259 0.00287005 11.4755 0.463525L13.5819 6.9463C13.6488 7.15232 13.8408 7.2918 14.0574 7.2918H20.8738C21.3582 7.2918 21.5596 7.9116 21.1677 8.1963L15.6531 12.2029C15.4779 12.3302 15.4046 12.5559 15.4715 12.7619L17.5779 19.2447C17.7276 19.7053 17.2003 20.0884 16.8085 19.8037L11.2939 15.7971C11.1186 15.6698 10.8814 15.6698 10.7061 15.7971L5.19153 19.8037C4.79967 20.0884 4.27243 19.7053 4.42211 19.2447L6.52849 12.7619C6.59542 12.5559 6.5221 12.3302 6.34685 12.2029L0.832272 8.1963C0.440415 7.9116 0.641802 7.2918 1.12616 7.2918H7.94256C8.15917 7.2918 8.35115 7.15232 8.41809 6.9463L10.5245 0.463526Z" fill="#FDD600"></path></svg><br /><svg width="22" height="20" viewbox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5245 0.463526C10.6741 0.00287054 11.3259 0.00287005 11.4755 0.463525L13.5819 6.9463C13.6488 7.15232 13.8408 7.2918 14.0574 7.2918H20.8738C21.3582 7.2918 21.5596 7.9116 21.1677 8.1963L15.6531 12.2029C15.4779 12.3302 15.4046 12.5559 15.4715 12.7619L17.5779 19.2447C17.7276 19.7053 17.2003 20.0884 16.8085 19.8037L11.2939 15.7971C11.1186 15.6698 10.8814 15.6698 10.7061 15.7971L5.19153 19.8037C4.79967 20.0884 4.27243 19.7053 4.42211 19.2447L6.52849 12.7619C6.59542 12.5559 6.5221 12.3302 6.34685 12.2029L0.832272 8.1963C0.440415 7.9116 0.641802 7.2918 1.12616 7.2918H7.94256C8.15917 7.2918 8.35115 7.15232 8.41809 6.9463L10.5245 0.463526Z" fill="#FDD600"></path></svg><br /><svg width="11" height="19" viewbox="0 0 11 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.19161 18.8037L10.794 14.7333C10.9235 14.6393 11.0001 14.4889 11.0001 14.3288V1.15688C11.0001 0.587488 10.2005 0.460849 10.0246 1.00237L8.41817 5.9463C8.35123 6.15232 8.15925 6.2918 7.94264 6.2918H1.12624C0.641882 6.2918 0.440495 6.9116 0.832352 7.1963L6.34693 11.2029C6.52218 11.3302 6.59551 11.5559 6.52857 11.7619L4.42219 18.2447C4.27251 18.7053 4.79975 19.0884 5.19161 18.8037Z" fill="#FDD600"></path></svg></div>
		<p style="text-align: center;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tristique sit ut id cursus bibendum et. At ut odio tincidunt ipsum hac amet.Lorem</p>
		<h3 style="text-align: center;">JANE AUSTIN</h3>
		<p style="text-align: center;">FASHON BLOGGER</p>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" theme_builder_area="post_content" _builder_version="4.18.1" _module_preset="default"][et_pb_row _builder_version="4.18.1" _module_preset="default" column_structure="1_3,1_3,1_3" theme_builder_area="post_content"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_3" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<h3>Fast Delivery</h3>
		<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tristique sit ut id cursus bibendum et. At ut odio tincidunt ipsum hac amet.Lorem</p>[/et_pb_text][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_3" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<h3>Fast Delivery</h3>
		<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tristique sit ut id cursus bibendum et. At ut odio tincidunt ipsum hac amet.Lorem</p>[/et_pb_text][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_3" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<h3>Fast Delivery</h3>
		<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Tristique sit ut id cursus bibendum et. At ut odio tincidunt ipsum hac amet.Lorem</p>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" theme_builder_area="post_content" _builder_version="4.18.1" _module_preset="default" custom_padding="0px||0px||false|false" hover_enabled="0" sticky_enabled="0"][et_pb_row _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="4_4" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0" header_5_font_size="12px" header_2_font="|700|||||||" header_2_font_size="31px" header_2_text_color="#000000"]<h5 style="text-align: center;">QUALITY YOU CAN TRUST</h5>
	<h2 style="text-align: center;">Porduct details</h2>[/et_pb_text][et_pb_tabs _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" custom_css_main_element="border: solid 0px||" custom_css_tabs_controls="  background-color: transparent;||  display: flex;||||" custom_css_tab="border: solid 0px;||margin-bottom: 0px;||color: #B8822C !important;||font-size: 24px" custom_css_active_tab="background-color: transparent;||color: #B8822C !important;" hover_enabled="0" sticky_enabled="0"][et_pb_tab title="info" _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_tab][et_pb_tab title="Size" _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_tab][et_pb_tab title="order" _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_tab][/et_pb_tabs][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" theme_builder_area="post_content" _builder_version="4.18.1" _module_preset="default" disabled_on="off|off|off" hover_enabled="0" sticky_enabled="0"][et_pb_row _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="4_4" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" header_2_font="|700|||||||" header_2_text_color="#000000" header_2_font_size="48px" hover_enabled="0" sticky_enabled="0"]<h2 style="text-align: center;"><strong>[wps_upsell_price]</strong></h2>[/et_pb_text][/et_pb_column][/et_pb_row][et_pb_row _builder_version="4.18.1" _module_preset="default" column_structure="1_6,1_6,1_6,1_6,1_6,1_6" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0" custom_css_main_element="display: flex;" width="500px" custom_padding="0px||0px||false|false"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_6" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"][et_pb_icon _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" font_icon="&#xf1f3;||fa||400" hover_enabled="0" sticky_enabled="0" icon_width="60px" icon_color="#848484"][/et_pb_icon][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_6" theme_builder_area="post_content"][et_pb_icon _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" font_icon="&#xf1f0;||fa||400" hover_enabled="0" sticky_enabled="0" icon_width="60px" icon_color="#848484"][/et_pb_icon][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_6" theme_builder_area="post_content"][et_pb_icon _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" font_icon="&#xf1f2;||fa||400" hover_enabled="0" sticky_enabled="0" icon_width="60px" icon_color="#848484"][/et_pb_icon][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_6" theme_builder_area="post_content"][et_pb_icon _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" font_icon="&#xf1f4;||fa||400" hover_enabled="0" sticky_enabled="0" icon_width="60px" icon_color="#848484"][/et_pb_icon][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_6" theme_builder_area="post_content"][et_pb_icon _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" font_icon="&#xf1f5;||fa||400" hover_enabled="0" sticky_enabled="0" icon_width="60px" icon_color="#848484"][/et_pb_icon][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_6" theme_builder_area="post_content"][et_pb_icon _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" font_icon="&#xf1f1;||fa||400" hover_enabled="0" sticky_enabled="0" icon_width="60px" icon_color="#848484"][/et_pb_icon][/et_pb_column][/et_pb_row][et_pb_row _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="4_4" theme_builder_area="post_content"][et_pb_code _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<style><!-- [et_pb_line_break_holder] -->  .custom-btn-full{<!-- [et_pb_line_break_holder] -->    width: 100%;<!-- [et_pb_line_break_holder] -->    text-align: center;<!-- [et_pb_line_break_holder] -->        border-radius: 5px;<!-- [et_pb_line_break_holder] -->  }.custom-btn-full-not{<!-- [et_pb_line_break_holder] -->    width: 80%;background:red;<!-- [et_pb_line_break_holder] -->    text-align: center;<!-- [et_pb_line_break_holder] -->        border-radius: 5px;<!-- [et_pb_line_break_holder] -->  }<!-- [et_pb_line_break_holder] --></style><!-- [et_pb_line_break_holder] --><a href="[wps_upsell_yes]" class="custom-btn custom-btn-full">Add This To My Order</a>[/et_pb_code][/et_pb_column][/et_pb_row][et_pb_row _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" width="48%" hover_enabled="0" sticky_enabled="0"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="4_4" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_text][et_pb_code _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0"]<style><!-- [et_pb_line_break_holder] -->  .custom-btn-half{<!-- [et_pb_line_break_holder] -->    width: 100%;<!-- [et_pb_line_break_holder] -->    text-align: center;<!-- [et_pb_line_break_holder] -->        border-radius: 5px;<!-- [et_pb_line_break_holder] -->        background-color: #f00;<!-- [et_pb_line_break_holder] -->  }<!-- [et_pb_line_break_holder] --></style><!-- [et_pb_line_break_holder] --><a href="[wps_upsell_no]" class="custom-btn custom-btn-full-not">No, I’m not interested</a>[/et_pb_code][/et_pb_column][/et_pb_row][/et_pb_section]}';
		}

		return $elementor_data;
	}
}

/**
 * This function returns just allowed html for order bump.
 *
 * @since    1.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_allowed_html_funnel_builder' ) ) {

	/**
	 * Wps_upsell_lite_allowed_html_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_allowed_html_funnel_builder() {
		// Return the complete html elements defined by us.
		$allowed_html = array(
			'input'  => array(
				'class'          => array(),
				'id'             => array(),
				'name'           => array(),
				'placeholder'    => array(),
				'value'          => array(),
				'type'           => array(),
				'checked'        => array(),
				'min'            => array(),
				'max'            => array(),
				'style'          => array(),
				'data-id'        => array(),
				'data-scroll-id' => array(),
				'inputmode'      => array(),
				'title'          => array(),
				'step'           => array(),
			),
			'label'  => array(
				'for'   => array(),
				'class' => array(),
				'id'    => array(),
				'value' => array(),
			),
			'span'   => array(
				'class' => array(),
				'id'    => array(),
				'value' => array(),
				'style' => array(),
			),
			'br'     => array(),
			'h2'     => array(
				'class' => array(),
				'id'    => array(),
			),
			'h3'     => array(
				'class' => array(),
				'id'    => array(),
			),
			'h4'     => array(
				'id'    => array(),
				'class' => array(),
			),
			'h5'     => array(
				'id'    => array(),
				'class' => array(),
			),
			'tr'     => array(
				'id'    => array(),
				'class' => array(),
			),
			'th'     => array(
				'id'    => array(),
				'class' => array(),
			),
			'td'     => array(
				'id'      => array(),
				'class'   => array(),
				'colspan' => array(),
			),
			'table'  => array(
				'id'    => array(),
				'class' => array(),
			),
			'div'    => array(
				'class'                              => array(),
				'id'                                 => array(),
				'data-id'                            => array(),
				'value'                              => array(),
				'data-thumb'                         => array(),
				'data-thumb-alt'                     => array(),
				'woocommerce-product-gallery__image' => array(),
				'data-scroll-id'                     => array(),
				'style'                              => array(),
			),
			'button' => array(
				'class'              => array(),
				'id'                 => array(),
				'data-id'            => array(),
				'data-template-id'   => array(),
				'data-offer-id'      => array(),
				'data-funnel-id'     => array(),
				'data-offer-post-id' => array(),
			),
			'p'      => array(
				'class' => array(),
				'id'    => array(),
				'value' => array(),
			),
			'b'      => array(),
			'img'    => array(
				'class'                   => array(),
				'id'                      => array(),
				'src'                     => array(),
				'style'                   => array(),
				'data-id'                 => array(),
				'width'                   => array(),
				'height'                  => array(),
				'alt'                     => array(),
				'data-caption'            => array(),
				'data-src'                => array(),
				'data-large_image'        => array(),
				'data-large_image_width'  => array(),
				'data-large_image_height' => array(),
				'srcset'                  => array(),
				'sizes'                   => array(),
			),
			'a'      => array(
				'href'             => array(),
				'class'            => array(),
				'target'           => array(),
				'style'            => array(),
				'data-template-id' => array(),
			),
			'select' => array(
				'id'                    => array(),
				'class'                 => array(),
				'name'                  => array(),
				'data-placeholder'      => array(),
				'data-attribute_name'   => array(),
				'data-show_option_none' => array(),
				'order'                 => array(),
				'attribute_pa_color'    => array(),
				'style'                 => array(),
			),
			'option' => array(
				'value'    => array(),
				'selected' => array(),
			),
			'del'    => array(
				'aria-hidden' => array(),
			),
			'bdi'    => array(),
			'ins'    => array(),
			'script' => array(
				'type' => array(),
			),
		);

		return $allowed_html;
	}
}

/**
 * Elementor Upsell offer template 2.
 *
 * Creative Template.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_elementor_offer_template_2_funnel_builder' ) ) {

	/**
	 * Wps_upsell_lite_elementor_offer_template_2_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_elementor_offer_template_2_funnel_builder() {
		$elementor_data = '';
		if ( wps_upsell_lite_elementor_plugin_active_funnel_builder() ) {
			// phpcs:disable
			$elementor_data = file_get_contents(WPS_WOCUF_DIRPATH_FUNNEL_BUILDER . 'json/offer-template-2.json');
			// phpcs:enable

		} elseif ( wps_upsell_divi_builder_plugin_active_funnel_builder() ) {
			$elementor_data = '[et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_color="rgba(0,38,255,0.11)" custom_padding="0px||0px||false|false" locked="off" global_colors_info="{}"][et_pb_row _builder_version="4.18.1" _module_preset="default" background_enable_color="off" custom_padding="20px||20px||false|false" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/log-02.png" title_text="Group 1321" align="center" _builder_version="4.18.1" _module_preset="default" width="15%" max_width="100%" module_alignment="center" global_colors_info="{}"][/et_pb_image][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" admin_label="section" _builder_version="4.18.1" custom_margin="||0px||false|false" custom_padding="0px||0px|0px|false|false" locked="off" global_colors_info="{}"][et_pb_row column_structure="1_2,1_2" _builder_version="4.18.1" _module_preset="default" width="35%" global_colors_info="{}"][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]Almost completed[/et_pb_text][/et_pb_column][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" text_orientation="right" global_colors_info="{}"]75% Completed[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_color="rgba(0,38,255,0.11)" background_enable_pattern_style="on" background_pattern_style="confetti" background_pattern_color="rgba(0,38,255,0.11)" background_pattern_size="custom" background_pattern_width="558px" locked="off" global_colors_info="{}"][et_pb_row column_structure="1_2,1_2" make_equal="on" _builder_version="4.18.1" _module_preset="default" custom_css_main_element="align-items: center" global_colors_info="{}"][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][wps_upsell_image][/et_pb_column][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_font="|700|||||||" header_text_color="#000000" header_font_size="40px" header_line_height="1.9em" header_2_font="|600|||||||" header_2_text_color="#000000" header_2_font_size="36px" header_2_line_height="1.6em" header_5_font="|700|||||||" header_5_text_color="#000000" header_5_line_height="2.3em" global_colors_info="{}"]<h2 style="text-align: center;">[wps_upsell_title]</h2>
			<p style="text-align: center;">[wps_upsell_desc]</p>
			<h5 style="text-align: center;">EXPIRING SOON</h5>
			<h1 style="text-align: center;">[wps_upsell_price]</h1>[/et_pb_text][et_pb_code _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<div style="text-align: center"><!-- [et_pb_line_break_holder] --><a href="#" style="background-color: #3ebf2e;padding: 14px 50px; color: #ffffff; display: inline-block;" class="custom-btn">GET THIS DEAL</a><!-- [et_pb_line_break_holder] -->  </div>[/et_pb_code][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" theme_builder_area="post_content" _builder_version="4.18.1" _module_preset="default"][et_pb_row _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="4_4" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0" header_2_font_size="46px" header_2_text_color="rgba(0,38,255,0.55)" header_2_font="|600|||||||" max_width="77%" module_alignment="center"]<h2 style="text-align: center;">Amazing Features</h2>
			<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_text][/et_pb_column][/et_pb_row][et_pb_row _builder_version="4.18.1" _module_preset="default" column_structure="1_3,1_3,1_3" theme_builder_area="post_content"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_3" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0" header_3_font="|700|||||||" header_3_text_color="rgba(0,38,255,0.55)" header_3_font_size="26px"]<h3 style="text-align: center;">Feature #1</h3>
			<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every.</p>[/et_pb_text][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_3" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0" header_3_font="|700|||||||" header_3_text_color="rgba(0,38,255,0.55)" header_3_font_size="26px"]<h3 style="text-align: center;">Feature #1</h3>
			<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every.</p>[/et_pb_text][/et_pb_column][et_pb_column _builder_version="4.18.1" _module_preset="default" type="1_3" theme_builder_area="post_content"][et_pb_text _builder_version="4.18.1" _module_preset="default" theme_builder_area="post_content" hover_enabled="0" sticky_enabled="0" header_3_font="|700|||||||" header_3_text_color="rgba(0,38,255,0.55)" header_3_font_size="26px"]<h3 style="text-align: center;">Feature #1</h3>
			<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every.</p>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" hover_enabled="0" locked="off" global_colors_info="{}" background_color="rgba(0,38,255,0.11)" sticky_enabled="0"][et_pb_row _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_3_font="Poppins|600|||||||" header_3_text_color="rgba(0,38,255,0.55)" header_3_font_size="46px" hover_enabled="0" global_colors_info="{}" header_2_font_size="54px" sticky_enabled="0"]<h2 style="text-align: center;">1,000 +</h2>
			<h3 style="text-align: center;">Happy And Satisfied Customers</h3>[/et_pb_text][/et_pb_column][/et_pb_row][et_pb_row column_structure="1_2,1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" text_font="Poppins||||||||" header_3_font="Poppins|600|||||||" header_3_text_color="#2d2d2d" background_color="rgba(0,38,255,0.11)" custom_padding="15px|20px|15px|20px|false|false" global_colors_info="{}"]<blockquote>
			<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>
			</blockquote>
			<h3 style="margin-top: 10px;">Amanda lee</h3>
			<h6>CEO &amp; Founder Crix</h6>[/et_pb_text][/et_pb_column][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" quote_font="Poppins||||||||" header_3_font="Poppins|600|||||||" header_3_text_color="#2d2d2d" background_color="rgba(0,38,255,0.11)" custom_padding="15px|20px|15px|17px|false|false" border_color_all="#E02B20" global_colors_info="{}"]<blockquote>
			<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>
			</blockquote>
			<h3 style="margin-top: 10px;">Amanda lee</h3>
			<h6>CEO &amp; Founder Crix</h6>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" hover_enabled="0" locked="off" global_colors_info="{}" sticky_enabled="0" background_enable_color="off"][et_pb_row _builder_version="4.18.1" _module_preset="default"][et_pb_column _builder_version="4.18.1" _module_preset="default" type="4_4"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_4_font_size="33px" hover_enabled="0" sticky_enabled="0"]<h4 style="text-align: center;">You’ll Never find this offer elsewhere on this site</h4>
			<p style="text-align: center;">this offer is only available for now. lock in your discount and this to your order for <span style="text-decoration: line-through;">$45.00</span> $35.00</p>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_color="rgba(0,38,255,0.11)" hover_enabled="0" locked="off" global_colors_info="{}" sticky_enabled="0"][et_pb_row column_structure="1_3,1_3,1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/icon01.png" align="center" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_image][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<h3 style="text-align: center;">100% Secure payments</h3>
			<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings.</p>[/et_pb_text][/et_pb_column][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/icon02.png" align="center" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_image][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<h3 style="text-align: center;">Free Shipping</h3>
			<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings.</p>[/et_pb_text][/et_pb_column][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/Group%201368.png" align="center" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_image][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<h3 style="text-align: center;">Money Back Guarantee</h3>
			<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings.</p>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_enable_color="off" min_height="463.4px" hover_enabled="0" locked="off" global_colors_info="{}" sticky_enabled="0"][et_pb_row _builder_version="4.18.1" _module_preset="default" max_width="846px" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" text_font="Poppins||||||||" text_text_color="#000000" text_font_size="30px" text_line_height="1.2em" global_colors_info="{}"]<p style="text-align: center;">This offer is only available for now. lock in your discount and add this to your order for [wps_upsell_price]</p>[/et_pb_text][/et_pb_column][/et_pb_row][et_pb_row column_structure="1_6,1_6,1_6,1_6,1_6,1_6" _builder_version="4.18.1" _module_preset="default" width="500px" custom_padding="0px||0px||false|false" custom_css_main_element="display: flex;" locked="off" global_colors_info="{}"][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f3;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f0;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f2;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f4;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f5;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f1;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][/et_pb_row][et_pb_row _builder_version="4.18.1" _module_preset="default" max_width="800px" custom_margin="30px||||false|false" custom_padding="0px||||false|false" locked="off" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_text][et_pb_code _builder_version="4.18.1" _module_preset="default" locked="off" global_colors_info="{}"]<div style="display: flex;     justify-content: center; align-items: center; margin-top: 20px;" bis_skin_checked="1"><a href="[wps_upsell_yes]" style="background-color: rgba(0,38,255,0.55); padding: 10px 28px; display: inline-block; color: #fff; border-radius: 5px; margin-right: 20px; font-weight: 600;">ADD THIS TO MY ORDER</a><a href="[wps_upsell_no]" style="color: #05063d; text-decoration: underline;">No, I’m not interested</a></div>[/et_pb_code][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_color="rgba(0,38,255,0.11)" custom_margin="0px||||false|false" custom_padding="0px||0px||false|false" hover_enabled="0" locked="off" global_colors_info="{}" sticky_enabled="0"][et_pb_row column_structure="1_2,1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/log-02.png" title_text="Group 1321" _builder_version="4.18.1" _module_preset="default" width="100%" max_width="29%" global_colors_info="{}"][/et_pb_image][/et_pb_column][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_code _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<style><!-- [et_pb_line_break_holder] -->.wps-footer-link-wrapper ul {<!-- [et_pb_line_break_holder] -->    display: flex;<!-- [et_pb_line_break_holder] -->    list-style: none;<!-- [et_pb_line_break_holder] -->    justify-content: end;<!-- [et_pb_line_break_holder] -->    align-items: center;<!-- [et_pb_line_break_holder] -->    padding: 5px 0px;<!-- [et_pb_line_break_holder] -->}<!-- [et_pb_line_break_holder] -->  .wps-footer-link-wrapper ul li a {<!-- [et_pb_line_break_holder] -->    padding: 0px 8px;<!-- [et_pb_line_break_holder] -->    color: #000000;<!-- [et_pb_line_break_holder] -->}<!-- [et_pb_line_break_holder] --></style><!-- [et_pb_line_break_holder] --><div class="wps-footer-link-wrapper"><!-- [et_pb_line_break_holder] --><ul><!-- [et_pb_line_break_holder] -->  <li><a href="#">Privacy Policy</a></li><!-- [et_pb_line_break_holder] -->  <li><a href="#">Terms & Conditions</a></li><!-- [et_pb_line_break_holder] --></ul><!-- [et_pb_line_break_holder] --></div>[/et_pb_code][/et_pb_column][/et_pb_row][/et_pb_section]';
		}
		return $elementor_data;
	}
}



/**
 * Elementor Upsell offer template 3.
 *
 * Video Template.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_elementor_offer_template_3_funnel_builder' ) ) {
	/**
	 * Wps_upsell_lite_elementor_offer_template_3_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_elementor_offer_template_3_funnel_builder() {
		$elementor_data = '';
		if ( wps_upsell_lite_elementor_plugin_active_funnel_builder() ) {
			// phpcs:disable
			$elementor_data = file_get_contents(WPS_WOCUF_DIRPATH_FUNNEL_BUILDER . 'json/offer-template-3.json');
			// phpcs:enable

		} elseif ( wps_upsell_divi_builder_plugin_active_funnel_builder() ) {
			$elementor_data = '[et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_color="rgba(0,38,255,0.11)" custom_padding="0px||0px||false|false" locked="off" global_colors_info="{}"][et_pb_row _builder_version="4.18.1" _module_preset="default" background_enable_color="off" custom_padding="20px||20px||false|false" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/log-02.png" title_text="Group 1321" align="center" _builder_version="4.18.1" _module_preset="default" width="15%" max_width="100%" module_alignment="center" global_colors_info="{}"][/et_pb_image][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" admin_label="section" _builder_version="4.18.1" custom_margin="||0px||false|false" custom_padding="0px||0px|0px|false|false" locked="off" global_colors_info="{}"][et_pb_row column_structure="1_2,1_2" _builder_version="4.18.1" _module_preset="default" width="35%" global_colors_info="{}"][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]Almost completed[/et_pb_text][/et_pb_column][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" text_orientation="right" global_colors_info="{}"]75% Completed[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_enable_mask_style="on" background_mask_style="square-stripes" background_mask_color="rgba(0,38,255,0.11)" global_colors_info="{}"][et_pb_row _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_3_font="Poppins|600|||||||" header_3_text_color="rgba(0,38,255,0.55)" header_3_font_size="32px" custom_padding="0px||30px||false|false" global_colors_info="{}"]<h3 style="text-align: center;">Wait! - Don’t Miss Out This Special One Time Offer</h3>
		<p style="text-align: center;">Please watch this Short Video and know why we really mean it.</p>[/et_pb_text][/et_pb_column][/et_pb_row][et_pb_row _builder_version="4.18.1" _module_preset="default" custom_padding="0px||0px||false|false" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_video src="https://www.youtube.com/watch?v=FkQuawiGWUw" _builder_version="4.18.1" _module_preset="default" border_radii="on|10px|10px|10px|10px" global_colors_info="{}"][/et_pb_video][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_row _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_2_font="Poppins|600|||||||" header_2_text_color="rgba(0,38,255,0.55)" header_2_font_size="52px" global_colors_info="{}"]<h2 style="text-align: center;">[wps_upsell_title]</h2><br><p>[wps_upsell_desc]</p><h2 style="text-align: center;"><strong>[wps_upsell_price]</strong></h2>[/et_pb_text][et_pb_code _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<div style="display: flex;     justify-content: center; align-items: center; margin-top: 20px;" bis_skin_checked="1"><a href="[wps_upsell_yes]" style="background-color: #05063d; padding: 10px 28px; display: inline-block; color: #fff; border-radius: 5px; margin-right: 20px; font-weight: 600;">ADD THIS TO MY ORDER</a><a href="[wps_upsell_no]" style="color: #05063d; text-decoration: underline;">No, I’m not interested</a></div>[/et_pb_code][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_color="rgba(0,38,255,0.11)" global_colors_info="{}"][et_pb_row _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_3_font="Poppins|600|||||||" header_3_text_color="rgba(0,38,255,0.55)" header_3_font_size="46px" global_colors_info="{}"]<h3 style="text-align: center;">What people Say?</h3>[/et_pb_text][/et_pb_column][/et_pb_row][et_pb_row column_structure="1_2,1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" text_font="Poppins||||||||" header_3_font="Poppins|600|||||||" header_3_text_color="#2d2d2d" background_color="#FFFFFF" custom_padding="15px|20px|15px|20px|false|false" global_colors_info="{}"]<blockquote>
		<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>
		</blockquote>
		<h3 style="margin-top: 10px;">Amanda lee</h3>
		<h6>CEO &amp; Founder Crix</h6>[/et_pb_text][/et_pb_column][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" quote_font="Poppins||||||||" header_3_font="Poppins|600|||||||" header_3_text_color="#2d2d2d" background_color="#FFFFFF" custom_padding="15px|20px|15px|17px|false|false" border_color_all="#E02B20" global_colors_info="{}"]<blockquote>
		<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>
		</blockquote>
		<h3 style="margin-top: 10px;">Amanda lee</h3>
		<h6>CEO &amp; Founder Crix</h6>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_row _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" header_3_font="Poppins|600|||||||" header_3_text_color="rgba(0,38,255,0.55)" header_3_font_size="42px" global_colors_info="{}"]<h3 style="text-align: center;">Faq’s</h3>
		<p style="text-align: center;">Most frequent questions and answers about the product</p>[/et_pb_text][/et_pb_column][/et_pb_row][et_pb_row _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_accordion open_toggle_text_color="rgba(0,38,255,0.55)" icon_color="rgba(0,38,255,0.55)" use_icon_font_size="on" icon_font_size="22px" _builder_version="4.18.1" _module_preset="default" toggle_text_color="#000000" toggle_font="|700||on|||||" text_orientation="left" global_colors_info="{}"][et_pb_accordion_item title="can i edit this file ?" open="on" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_accordion_item][et_pb_accordion_item title="is it layered" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}" open="off"]<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_accordion_item][et_pb_accordion_item title="How can i edit the masks ?  " _builder_version="4.18.1" _module_preset="default" global_colors_info="{}" open="off"]<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_accordion_item][et_pb_accordion_item title="What do i need to open the files?" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}" open="off"]<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_accordion_item][et_pb_accordion_item title=" is the font free?" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}" open="off"]<p>Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_accordion_item][/et_pb_accordion][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_color="rgba(0,38,255,0.11)" global_colors_info="{}"][et_pb_row _builder_version="4.18.1" _module_preset="default" max_width="846px" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" text_font="Poppins||||||||" text_text_color="#000000" text_font_size="30px" text_line_height="1.2em" global_colors_info="{}"]<p style="text-align: center;">This offer is only available for now. lock in your discount and add this to your order for <span style="text-decoration: line-through;">$60.00</span> $50.00</p>[/et_pb_text][/et_pb_column][/et_pb_row][et_pb_row column_structure="1_6,1_6,1_6,1_6,1_6,1_6" _builder_version="4.18.1" _module_preset="default" width="500px" custom_padding="0px||0px||false|false" custom_css_main_element="display: flex;" locked="off" global_colors_info="{}"][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f3;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f0;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f2;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f4;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f5;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][et_pb_column type="1_6" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_icon font_icon="&#xf1f1;||fa||400" icon_color="#848484" icon_width="60px" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][/et_pb_icon][/et_pb_column][/et_pb_row][et_pb_row _builder_version="4.18.1" _module_preset="default" max_width="800px" custom_margin="30px||||false|false" custom_padding="0px||||false|false" locked="off" global_colors_info="{}"][et_pb_column type="4_4" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings. You can also style every aspect of this content in the module Design settings and even apply custom CSS to this text in the module Advanced settings.</p>[/et_pb_text][et_pb_code _builder_version="4.18.1" _module_preset="default" locked="off" global_colors_info="{}"]<div style="display: flex;     justify-content: center; align-items: center; margin-top: 20px;" bis_skin_checked="1"><a href="[wps_upsell_yes]" style="background-color: rgba(0,38,255,0.55); padding: 10px 28px; display: inline-block; color: #fff; border-radius: 5px; margin-right: 20px; font-weight: 600;">ADD THIS TO MY ORDER</a><a href="[wps_upsell_no]" style="color: #05063d; text-decoration: underline;">No, I’m not interested</a></div>[/et_pb_code][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_row column_structure="1_3,1_3,1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/icon01.png" _builder_version="4.18.1" _module_preset="default" hover_enabled="0" sticky_enabled="0" align="center"][/et_pb_image][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<h3 style="text-align: center;">100% Secure payments</h3>
		<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings.</p>[/et_pb_text][/et_pb_column][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/icon02.png" _builder_version="4.18.1" _module_preset="default" hover_enabled="0" sticky_enabled="0" align="center"][/et_pb_image][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<h3 style="text-align: center;">Free Shipping</h3>
		<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings.</p>[/et_pb_text][/et_pb_column][et_pb_column type="1_3" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/Group%201368.png" _builder_version="4.18.1" _module_preset="default" hover_enabled="0" sticky_enabled="0" align="center"][/et_pb_image][et_pb_text _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<h3 style="text-align: center;">Money Back Guarantee</h3>
		<p style="text-align: center;">Your content goes here. Edit or remove this text inline or in the module Content settings.</p>[/et_pb_text][/et_pb_column][/et_pb_row][/et_pb_section][et_pb_section fb_built="1" _builder_version="4.18.1" _module_preset="default" background_color="rgba(0,38,255,0.11)" custom_margin="-28px|||||" custom_padding="0px||0px||false|false" locked="off" global_colors_info="{}"][et_pb_row column_structure="1_2,1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_image src="https://demo.wpswings.com/one-click-upsell-funnel-for-woocommerce-pro/wp-content/uploads/upsell_images/template-images/log-02.png" title_text="Group 1321" _builder_version="4.18.1" _module_preset="default" width="100%" max_width="29%" global_colors_info="{}"][/et_pb_image][/et_pb_column][et_pb_column type="1_2" _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"][et_pb_code _builder_version="4.18.1" _module_preset="default" global_colors_info="{}"]<style><!-- [et_pb_line_break_holder] -->.wps-footer-link-wrapper ul {<!-- [et_pb_line_break_holder] -->    display: flex;<!-- [et_pb_line_break_holder] -->    list-style: none;<!-- [et_pb_line_break_holder] -->    justify-content: end;<!-- [et_pb_line_break_holder] -->    align-items: center;<!-- [et_pb_line_break_holder] -->    padding: 5px 0px;<!-- [et_pb_line_break_holder] -->}<!-- [et_pb_line_break_holder] -->  .wps-footer-link-wrapper ul li a {<!-- [et_pb_line_break_holder] -->    padding: 0px 8px;<!-- [et_pb_line_break_holder] -->    color: #000000;<!-- [et_pb_line_break_holder] -->}<!-- [et_pb_line_break_holder] --></style><!-- [et_pb_line_break_holder] --><div class="wps-footer-link-wrapper"><!-- [et_pb_line_break_holder] --><ul><!-- [et_pb_line_break_holder] -->  <li><a href="#">Privacy Policy</a></li><!-- [et_pb_line_break_holder] -->  <li><a href="#">Terms & Conditions</a></li><!-- [et_pb_line_break_holder] --></ul><!-- [et_pb_line_break_holder] --></div>[/et_pb_code][/et_pb_column][/et_pb_row][/et_pb_section]';
		}

		return $elementor_data;
	}
}

/**
 * Upsell supported payment gateways.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_supported_gateways_funnel_builder' ) ) {
	/**
	 * Wps_upsell_lite_supported_gateways_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_supported_gateways_funnel_builder() {
		$supported_gateways = array(
			'cod', // Cash on delivery.
			'stripe_cc',
			'',
		);

		return apply_filters( 'wps_upsell_lite_supported_gateways_funnel_builder', $supported_gateways );
	}
}

/**
 * Upsell supported payment gateways.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_pro_supported_gateways_funnel_builder' ) ) {
	/**
	 * Wps_upsell_pro_supported_gateways_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_pro_supported_gateways_funnel_builder() {
		$supported_gateways = array(
			'bacs', // Direct bank transfer.
			'cheque', // Check payments.
			'cod', // Cash on delivery.
			'wps-wocuf-pro-stripe-gateway', // Upsell Stripe.
			'cardcom', // Official Cardcom.
			'paypal',    // Woocommerce Paypal ( Standard ).
			'wps-wocuf-pro-paypal-gateway', // Upsell Paypal ( Express Checkout ).
			'ppec_paypal', // https://wordpress.org/plugins/woocommerce-gateway-paypal-express-checkout/.
			'authorize', // https://wordpress.org/plugins/authorizenet-payment-gateway-for-woocommerce/.
			'paystack', // https://wordpress.org/plugins/woo-paystack/.
			'vipps', // https://wordpress.org/plugins/woo-vipps/.
			'transferuj', // TPAY.com https://wordpress.org/plugins/woocommerce-transferujpl-payment-gateway/.
			'razorpay', // https://wordpress.org/plugins/woo-razorpay/.
			'stripe_ideal', // Official Stripe - iDeal.
			'authorize_net_cim_credit_card', // Official Authorize.Net-CC.
			'square_credit_card', // Official Square-XL plugins.
			'braintree_cc', // Official Braintree for Woocommerce plugins.
			'paypal_express', // Angeleye Paypal Express Checkout.
			'', // For Free Product.
			'ppcp-gateway', // For Paypal payments plugin.
			'ppcp-credit-card-gateway', // For Paypal CC payments plugin.
		);

		return apply_filters( 'wps_upsell_proe_supported_gateways', $supported_gateways );
	}
}

/**
 * Validate upsell nonce.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_validate_upsell_nonce_funnel_builder' ) ) {
	/**
	 * Wps_upsell_lite_validate_upsell_nonce_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_validate_upsell_nonce_funnel_builder() {
		if ( isset( $_GET['ocuf_ns'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['ocuf_ns'] ) ), 'funnel_offers' ) ) {

			return true;
		} else {

			return false;
		}
	}
}


/**
 * Upsell product id from url funnel and offer params.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_get_pid_from_url_params_funnel_builder' ) ) {
	/**
	 * Wps_upsell_lite_get_pid_from_url_params_funnel_builder.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_get_pid_from_url_params_funnel_builder() {
		 $params['status']  = 'false';
		if ( isset( $_GET['ocuf_ofd'] ) && isset( $_GET['ocuf_fid'] ) ) {

			$params['status'] = 'true';

			$params['offer_id']  = sanitize_text_field( wp_unslash( $_GET['ocuf_ofd'] ) );
			$params['funnel_id'] = sanitize_text_field( wp_unslash( $_GET['ocuf_fid'] ) );
		}

		return $params;
	}
}

/**
 * Get product discount.
 *
 * @since    2.0.0
 */
if ( ! function_exists( 'wps_upsell_lite_get_product_discount_funnel_builder' ) ) {
	/**
	 * Upsell Product Discount Funnel.
	 *
	 * Adds necessary URL parameters for the upsell live offer funnel.
	 *
	 * @since 2.0.0
	 * @return string
	 */
	function wps_upsell_lite_get_product_discount_funnel_builder() {
		$wps_wocuf_pro_offered_discount = '';

		$funnel_id = isset( $_GET['ocuf_fid'] ) ? sanitize_text_field( wp_unslash( $_GET['ocuf_fid'] ) ) : 'not_set';
		$offer_id  = isset( $_GET['ocuf_ofd'] ) ? sanitize_text_field( wp_unslash( $_GET['ocuf_ofd'] ) ) : 'not_set';

		// If Live offer.
		if ( 'not_set' !== $funnel_id && 'not_set' !== $offer_id ) {

			$wps_wocuf_pro_all_funnels = get_option( 'wps_wocuf_funnels_list' );

			$wps_wocuf_pro_offered_discount = $wps_wocuf_pro_all_funnels[ $funnel_id ]['wps_wocuf_offer_discount_price'][ $offer_id ];

			$wps_wocuf_pro_offered_discount = ! empty( $wps_wocuf_pro_all_funnels[ $funnel_id ]['wps_wocuf_offer_discount_price'][ $offer_id ] ) ? $wps_wocuf_pro_all_funnels[ $funnel_id ]['wps_wocuf_offer_discount_price'][ $offer_id ] : '';
		} elseif ( current_user_can( 'manage_options' ) ) {

			// Get funnel and offer id from current offer page post id.
			global $post;
			$offer_page_id = $post->ID;

			$funnel_data = get_post_meta( $offer_page_id, 'wps_upsell_funnel_data', true );

			$product_found_in_funnel = false;

			if ( ! empty( $funnel_data ) && is_array( $funnel_data ) && count( $funnel_data ) ) {

				$funnel_id = $funnel_data['funnel_id'];
				$offer_id  = $funnel_data['offer_id'];

				if ( isset( $funnel_id ) && isset( $offer_id ) ) {

					$wps_wocuf_pro_all_funnels = get_option( 'wps_wocuf_funnels_list' );

					// When New offer is added ( Not saved ) so only at that time it will return 50%.
					$wps_wocuf_pro_offered_discount = isset( $wps_wocuf_pro_all_funnels[ $funnel_id ]['wps_wocuf_offer_discount_price'][ $offer_id ] ) ? $wps_wocuf_pro_all_funnels[ $funnel_id ]['wps_wocuf_offer_discount_price'][ $offer_id ] : '50%';

					$wps_wocuf_pro_offered_discount = ! empty( $wps_wocuf_pro_offered_discount ) ? $wps_wocuf_pro_offered_discount : '';
				}
			} else {

				// Get global product discount.

				$wps_upsell_global_settings = get_option( 'wps_upsell_lite_global_options', array() );

				$global_product_discount = isset( $wps_upsell_global_settings['global_product_discount'] ) ? $wps_upsell_global_settings['global_product_discount'] : '50%';

				$wps_wocuf_pro_offered_discount = $global_product_discount;
			}
		}

		return $wps_wocuf_pro_offered_discount;
	}
}


if ( ! function_exists( 'wps_upsell_lite_live_offer_url_params_funnel_builder' ) ) {
	/**
	 * Upsell Live Offer URL parameters.
	 *
	 * Adds necessary URL parameters for the upsell live offer funnel.
	 *
	 * @since 2.0.0
	 * @return array
	 */
	function wps_upsell_lite_live_offer_url_params_funnel_builder() {
		$add_live_nonce = ! empty( $_POST['wps_wocuf_after_post_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wps_wocuf_after_post_nonce'] ) ) : '';

		wp_verify_nonce( $add_live_nonce, 'wps_wocuf_after_field_post_nonce' );

		$params['status'] = 'false';

		// phpcs:disable
		if (isset($_POST['ocuf_ns']) && isset($_POST['ocuf_ok']) && isset($_POST['ocuf_ofd']) && isset($_POST['ocuf_fid']) && isset($_POST['product_id'])) {

			$params['status'] = 'true';

			$params['upsell_nonce'] = sanitize_text_field(wp_unslash($_POST['ocuf_ns']));
			$params['order_key'] = sanitize_text_field(wp_unslash($_POST['ocuf_ok']));
			$params['offer_id'] = sanitize_text_field(wp_unslash($_POST['ocuf_ofd']));
			$params['funnel_id'] = sanitize_text_field(wp_unslash($_POST['ocuf_fid']));
			$params['product_id'] = sanitize_text_field(wp_unslash($_POST['product_id']));
			$params['quantity'] = ! empty($_POST['fetch']) ? sanitize_text_field(wp_unslash($_POST['fetch'])) : '';
		} elseif (isset($_GET['ocuf_ns']) && isset($_GET['ocuf_ok']) && isset($_GET['ocuf_ofd']) && isset($_GET['ocuf_fid']) && isset($_GET['product_id'])) {

			$params['status'] = 'true';

			$params['upsell_nonce'] = sanitize_text_field(wp_unslash($_GET['ocuf_ns']));
			$params['order_key'] = sanitize_text_field(wp_unslash($_GET['ocuf_ok']));
			$params['offer_id'] = sanitize_text_field(wp_unslash($_GET['ocuf_ofd']));
			$params['funnel_id'] = sanitize_text_field(wp_unslash($_GET['ocuf_fid']));
			$params['product_id'] = sanitize_text_field(wp_unslash($_GET['product_id']));
			$params['quantity'] = ! empty($_GET['fetch']) ? sanitize_text_field(wp_unslash($_GET['fetch'])) : '';
		}
		// phpcs:enable
		return $params;
	}


	if ( ! function_exists( 'wps_is_plugin_active_with_version' ) ) {
		/**
		 * Check if a plugin is active and meets the required version.
		 *
		 * @param string $plugin_file The plugin file path relative to the plugins directory.
		 * @param string $required_version The minimum required version of the plugin.
		 * @return bool True if the plugin is active and meets the version requirement, false otherwise.
		 */
		function wps_is_plugin_active_with_version( $plugin_file, $required_version = '0.0.0' ) {
			// Ensure necessary function is loaded.
			if ( ! function_exists( 'get_plugin_data' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}

			// Check if plugin is active.
			if ( is_plugin_active( $plugin_file ) ) {
				$plugin_data = get_plugin_data( WP_PLUGIN_DIR . '/' . $plugin_file );
				$current_version = $plugin_data['Version'];

				return version_compare( $current_version, $required_version, '>=' );
			}

			return false;
		}
	}

	/**
	 * Add Popup HTML for Create Label button.
	 *
	 * @since 2.0.0
	 */
	function wps_ubo_add_popup_button() {
		?>
		<style>
			/* wps-ubo-popup.css */
			.wps_ubo_popup_wrap {
				display: none;
			}

			.wps-ubo-popup {
				display: none;
				position: fixed;
				top: 0;
				left: 0;
				right: 0;
				bottom: 0;
				background-color: rgba(0, 0, 0, 0.5);
				z-index: 999999;
			}

			.wps-ubo-popup-content {
				position: fixed;
				top: 50%;
				left: 50%;
				transform: translate(-50%, -50%);
				background-color: #fff;
				padding: 20px;
				border-radius: 10px;
				width: calc(100% - 30px);
				max-width: 400px;
				text-align: left;
			}

			.wps-ubo-popup input[type="text"],
			.wps-ubo-popup input[type="color"] {
				width: 100%;
				padding: 1px;
				margin-top: 8px;
				margin-bottom: 12px;
			}

			.wps-ubo-popup-wrapper button {
				padding: 10px;
				margin-top: 10px;
			}

			.wps-ubo-popup-content label {
				font-size: 14px;
				display: block;
				line-height: 1.5;
			}

			.wps-ubo-popup-wrapper h3 {
				margin: 0 0 15px;
				padding: 0 0 10px;
				line-height: 1.25;
				font-size: 20px;
				border-bottom: 1.5px solid #f2f2f2;
			}

			.wps-ubo-popup-content input[type=text],
			.wps-ubo-popup-content input[type=color] {
				margin: 8px 0 15px;
				padding: 6px;
				line-height: 1.5;
				display: block;
			}

			.wps-ubo-popup-content input[type=color] {
				padding: 0;
				height: 40px;
				margin: 8px 0 25px;
			}
		</style>
		<div class="wps_ubo_popup_wrap">
			<!-- The Popup Modal -->
			<div id="wps_ubo_label_popup" class="wps-ubo-popup">
				<div class="wps-ubo-popup-content">
					<div class="wps-ubo-popup-wrapper">
						<h3><?php esc_html_e( 'Create Label', 'upsell-order-bump-offer-for-woocommerce' ); ?></h3>
					</div>
					<form id="wps_ubo_label_form">
						<label for="wps_ubo_label_name" class="wps_ubo_label_name"><?php esc_html_e( 'Label Name', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
						<input type="text" id="wps_ubo_label_name" name="wps_ubo_label_name" required />

						<label for="wps_ubo_label_color" class="wps_ubo_label_color"><?php esc_html_e( 'Choose Color', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
						<input type="color" id="wps_ubo_label_color" name="wps_ubo_label_color" value="#000000" required />
						<p class="description" style="font-size: 12px; color: red; font-style: italic; margin-top: -10px; margin-bottom: 10px;">
							<?php esc_html_e( '* Note: Once a label is created, it cannot be edited or removed.', 'upsell-order-bump-offer-for-woocommerce' ); ?>
						</p>
						<button type="button" id="wps_ubo_create_label" class="button button-primary"><?php esc_html_e( 'Create', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
						<button type="button" id="wps_ubo_close_popup" class="button"><?php esc_html_e( 'Close', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
					</form>
				</div>
			</div>
		</div>
		<?php
	}
}

/**
 * Render a reusable Color-Label custom select.
 *
 * @param array $args {.
 *   @type string $id          Unique DOM id (required).
 *   @type string $name        Input name for form submission (required).
 *   @type array  $options     Array of ['name' => 'Label X', 'color' => '#hex'] (required).
 *   @type string $value       Pre-selected value: "#hex" OR "#hex/Label" (optional).
 *   @type string $placeholder Placeholder text (optional).
 *   @type string $width       CSS width (e.g., '320px' or '100%') (optional).
 * }
 */
function wps_render_campaign_label_select( $args ) {
	static $assets_printed = false;

	$defaults = array(
		'id'          => '',
		'name'        => '',
		'options'     => array(),
		'value'       => '',
		'placeholder' => 'Select a campaign label',
		'width'       => '320px',
	);
	$args = wp_parse_args( $args, $defaults );

	// ❗ DO NOT return when options are empty.
	if ( empty( $args['id'] ) || empty( $args['name'] ) ) {
		return;
	}

	// Print CSS + JS once.
	if ( ! $assets_printed ) {
		$assets_printed = true;
		?>
		<style>
			.wps-select {
				position: relative;
				width: 320px;
				font: 14px/1.4 -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial;
			}
			.wps-selected {
				background: #fff;
				border: 1px solid #dcdcdc;
				border-radius: 8px;
				padding: 10px 12px;
				cursor: pointer;
				display: flex;
				justify-content: space-between;
				align-items: center;
			}
			.wps-selected-left {
				display: flex;
				align-items: center;
				gap: 10px;
			}
			.wps-selected-color {
				width: 18px;
				height: 18px;
				border-radius: 50%;
				border: 1px solid #cfcfcf;
			}
			.wps-selected-label {
				color: #32373c;
			}
			.wps-arrow {
				width: 18px;
				height: 18px;
				opacity: .6;
				transition: transform .2s ease;
			}
			.wps-arrow.wps-rot {
				transform: rotate(180deg);
			}
			.wps-options {
				position: absolute;
				top: calc(100% + 6px);
				left: 0;
				right: 0;
				background: #fff;
				border: 1px solid #e2e2e2;
				border-radius: 8px;
				box-shadow: 0 8px 24px rgba(0,0,0,.08);
				max-height: 240px;
				overflow-y: auto;
				z-index: 9999;
				display: none;
			}
			.wps-option {
				display: flex;
				align-items: center;
				gap: 10px;
				padding: 10px 12px;
				cursor: pointer;
			}
			.wps-option:hover {
				background: #f6f6f6;
			}
			.wps-option-color {
				width: 18px;
				height: 18px;
				border-radius: 50%;
				border: 1px solid #cfcfcf;
			}
			.wps-option-disabled {
				color: #999;
				cursor: not-allowed;
				padding: 10px 12px;
			}
		</style>

		<script>
			(function () {
				function init(container) {
					const selected  = container.querySelector('.wps-selected');
					const labelSpan = container.querySelector('.wps-selected-label');
					const colorDot  = container.querySelector('.wps-selected-color');
					const optionsEl = container.querySelector('.wps-options');
					const hidden    = container.querySelector('input[type="hidden"]');
					const arrow     = container.querySelector('.wps-arrow');

					function setSelected(label, hex) {
						labelSpan.textContent = label || container.dataset.placeholder;
						colorDot.style.backgroundColor = hex || 'transparent';
						hidden.value = (hex ? hex : '') + (label ? '/' + label : '');
					}

					(function initValue() {
						const current = hidden.value || '';
						const parts = current.split('/');
						const currentHex = parts[0] || '';
						const currentLabel = parts[1] || '';

						// Saved value.
						if (currentHex) {
							const match = container.querySelector('.wps-option[data-color="' + currentHex + '"]');
							if (match) {
								setSelected(currentLabel || match.dataset.label, currentHex);
								return;
							}
						}
						const first = container.querySelector('.wps-option[data-color]');
						if (first) {
							setSelected(first.dataset.label, first.dataset.color);
							return;
						}
						setSelected('', '');
					})();

					function closeAll() {
						optionsEl.style.display = 'none';
						arrow.classList.remove('wps-rot');
					}

					selected.addEventListener('click', function () {
						if (!optionsEl.querySelector('.wps-option[data-color]')) {
							return;
						}
						const open = optionsEl.style.display === 'block';
						optionsEl.style.display = open ? 'none' : 'block';
						arrow.classList.toggle('wps-rot', !open);
					});

					container.addEventListener('click', function (e) {
						const opt = e.target.closest('.wps-option[data-color]');
						if (!opt) return;
						setSelected(opt.dataset.label, opt.dataset.color);
						closeAll();
					});

					document.addEventListener('click', function (e) {
						if (!container.contains(e.target)) closeAll();
					});
				}

				document.addEventListener('DOMContentLoaded', function () {
					document.querySelectorAll('[data-wps-campaign-select]').forEach(init);
				});
			})();
		</script>
		<?php
	}

		$options_markup = '';
		$options_markup .= '
			<div class="wps-option wps-option-none" data-label="" data-color="">
				<div class="wps-option-color" style="background:transparent;"></div>
				<span>No label</span>
			</div>
		';

		foreach ( (array) $args['options'] as $opt ) {

		if ( empty( $opt['name'] ) || empty( $opt['color'] ) ) {
			continue;
		}
		$options_markup .= sprintf(
			'<div class="wps-option" data-label="%1$s" data-color="%2$s">
				<div class="wps-option-color" style="background:%2$s"></div>
				<span>%1$s</span>
			</div>',
			esc_html( $opt['name'] ),
			esc_attr( $opt['color'] )
		);
	}

	if ( empty( $options_markup ) ) {
		$options_markup = '<div class="wps-option-disabled">No campaign labels found</div>';
		$args['placeholder'] = 'No campaign labels available';
	}
	?>

	<div
		id="<?php echo esc_attr( $args['id'] ); ?>"
		class="wps-select"
		data-wps-campaign-select
		data-placeholder="<?php echo esc_attr( $args['placeholder'] ); ?>"
		style="width:<?php echo esc_attr( $args['width'] ); ?>">

		<div class="wps-selected">
			<div class="wps-selected-left">
				<div class="wps-selected-color"></div>
				<span class="wps-selected-label"><?php echo esc_html( $args['placeholder'] ); ?></span>
			</div>
			<svg class="wps-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
				<path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
			</svg>
		</div>

		<div class="wps-options">
			<?php echo wp_kses_post( $options_markup ); ?>
		</div>

		<input type="hidden" name="<?php echo esc_attr( $args['name'] ); ?>" value="<?php echo esc_attr( $args['value'] ); ?>">
	</div>
	<?php
}


/**
 * (Optional) Helper to render as a WooCommerce settings row.
 *
 * @param string $title        The title text for the settings row.
 * @param string $desc         The description text for the settings row.
 * @param array  $select_args  Arguments passed to wps_render_campaign_label_select().
 *
 * @return void
 */
function wps_render_wc_settings_row_campaign_select( $title, $desc, $select_args ) {
	?>
	<tr valign="top">
		<th scope="row" class="titledesc">
			<label for="<?php echo esc_attr( $select_args['id'] ); ?>"><?php echo esc_html( $title ); ?></label>
			<?php if ( ! empty( $desc ) ) : ?>
				<p class="description"><?php echo wp_kses_post( $desc ); ?></p>
			<?php endif; ?>
		</th>
		<td class="forminp forminp-text">
			<?php wps_render_campaign_label_select( $select_args ); ?>
		</td>
	</tr>
	<?php
}

/**
 * Wc_render_discount_conditions_popup.
 *
 * @param string $wps_funnel_type funnel type.
 * @param string $bump_id  bump/funnel id.
 * @param array  $args argument.
 * @return void
 */
function wc_render_discount_conditions_popup( $wps_funnel_type = '', $bump_id = '', $args = array() ) {
	$defaults = array(
		'modal_id'   => 'wc-discount-popup',
		'button_id'  => 'show-discount-conditions',
		'callback'   => null,
		'rules'      => get_option( 'wc_dynamic_discount_rules', array() ),
		'discount_amount' => get_option( 'wc_dynamic_discount_amount', 0 ),
	);
	$args = wp_parse_args( $args, $defaults );

	// Get rules for this funnel type and bump ID.
	$rules = array();
	if ( ! empty( $wps_funnel_type ) && ! empty( $bump_id ) && isset( $args['rules'][ $wps_funnel_type ][ $bump_id ] ) ) {
		$rules = $args['rules'][ $wps_funnel_type ][ $bump_id ];
	}

	$coupons = get_posts(
		array(
			'post_type' => 'shop_coupon',
			'posts_per_page' => -1,
		)
	);
	// ========== NEW: Get list of countries for dropdown. ==========
	$countries_obj = new WC_Countries();
	$countries = $countries_obj->get_countries();
	// =============================================================
	?>

	<!-- Modal. -->
	<div id="<?php echo esc_attr( $args['modal_id'] ); ?>" class="wc-discount-modal">
		<div class="wc-discount-modal-content">
			<div class="wc-discount-modal-header">
				<h2><?php esc_html_e( 'Visibility Conditions', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
				<button type="button" class="wc-discount-close">&times;</button>
			</div>

			<form method="post" class="wc-discount-form" id="wc-discount-condition-form">
				<?php wp_nonce_field( 'wc_save_dynamic_rules', 'wc_dynamic_rules_nonce' ); ?>

				<div class="wc-discount-rules-table-wrap">
					<table class="wc-discount-rules-table" id="dynamic-rules-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Condition Field', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
								<th><?php esc_html_e( 'Operator', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
								<th><?php esc_html_e( 'Value', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
								<th><?php esc_html_e( 'Action', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php if ( ! empty( $rules ) ) : ?>
								<?php
								foreach ( $rules as $index => $rule ) :
									$field    = esc_attr( $rule['field'] );
									$operator = esc_attr( $rule['operator'] );
									$value    = is_array( $rule['value'] ) ? $rule['value'] : array( $rule['value'] );
									?>
									<tr>
										<td>
											<select class="rule-field" name="rules[<?php echo esc_attr( $index ); ?>][field]">
												<option value="cart_total" <?php selected( $field, 'cart_total' ); ?>><?php esc_html_e( 'Cart Total', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
												<option value="subtotal" <?php selected( $field, 'subtotal' ); ?>><?php esc_html_e( 'Subtotal', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
												<option value="coupon_applied" <?php selected( $field, 'coupon_applied' ); ?>><?php esc_html_e( 'Coupon Applied', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
												<option value="user_status" <?php selected( $field, 'user_status' ); ?>><?php esc_html_e( 'User Login Status', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
												<option value="user_registered" <?php selected( $field, 'user_registered' ); ?>><?php esc_html_e( 'Specific Registered User', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<!-- ========== NEW: Device Type Option. ========== -->
<option value="device_type" <?php selected( $field, 'device_type' ); ?>><?php esc_html_e( 'Device Type', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<!-- ========== NEW: Country/Region Option. ========== -->
<option value="country" <?php selected( $field, 'country' ); ?>><?php esc_html_e( 'Country / Region', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_source" <?php selected( $field, 'utm_source' ); ?>><?php esc_html_e( 'UTM Source', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_medium" <?php selected( $field, 'utm_medium' ); ?>><?php esc_html_e( 'UTM Medium', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_campaign" <?php selected( $field, 'utm_campaign' ); ?>><?php esc_html_e( 'UTM Campaign', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<!-- ============================================== -->
											</select>
										</td>
										<td>
											<select class="rule-operator" name="rules[<?php echo esc_attr( $index ); ?>][operator]">
												<option value="greater_than" <?php selected( $operator, 'greater_than' ); ?>><?php esc_html_e( 'Greater Than', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
												<option value="less_than" <?php selected( $operator, 'less_than' ); ?>><?php esc_html_e( 'Less Than', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
												<option value="is" <?php selected( $operator, 'is' ); ?>><?php esc_html_e( 'Is', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
												<option value="is_not" <?php selected( $operator, 'is_not' ); ?>><?php esc_html_e( 'Is Not', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											</select>
										</td>
										<td class="value-cell">

											<?php
											// Define allowed HTML tags and attributes for select and input elements.
											$allowed_html = array(
												'select' => array(
													'class' => array(),
													'name' => array(),
													'multiple' => array(),
												),
												'option' => array(
													'value' => array(),
													'selected' => array(),
												),
												'input' => array(
													'type' => array(),
													'name' => array(),
													'value' => array(),
													'class' => array(),
												),
											);

											// Use wp_kses to sanitize the output.
											// MODIFIED: Pass countries to render function.
											echo wp_kses( wc_render_value_input( $field, $index, $value, $coupons, $countries ), $allowed_html );
											// =================================================================
											?>
										</td>
										<td><button type="button" class="button remove-row"><?php esc_html_e( 'Remove', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></td>
									</tr>
								<?php endforeach; ?>
							<?php else : ?>
								<tr>
									<td>
										<select class="rule-field" name="rules[0][field]">
											<option value="cart_total"><?php esc_html_e( 'Cart Total', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<option value="subtotal"><?php esc_html_e( 'Subtotal', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<option value="coupon_applied"><?php esc_html_e( 'Coupon Applied', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<option value="user_status"><?php esc_html_e( 'User Login Status', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<option value="user_registered"><?php esc_html_e( 'Specific Registered User', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<!-- ========== NEW: Device Type Option ========== -->
<option value="device_type"><?php esc_html_e( 'Device Type', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<!-- ========== NEW: Country/Region Option ========== -->
<option value="country"><?php esc_html_e( 'Country / Region', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_source"><?php esc_html_e( 'UTM Source', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_medium"><?php esc_html_e( 'UTM Medium', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_campaign"><?php esc_html_e( 'UTM Campaign', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<!-- ============================================== -->
										</select>
									</td>
									<td>
										<select class="rule-operator" name="rules[0][operator]">
											<option value="greater_than"><?php esc_html_e( 'Greater Than', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<option value="less_than"><?php esc_html_e( 'Less Than', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<option value="is"><?php esc_html_e( 'Is', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
											<option value="is_not"><?php esc_html_e( 'Is Not', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
										</select>
									</td>
									<td class="value-cell"><input type="number" name="rules[0][value][]" value="" /></td>
									<td><button type="button" class="button remove-row"><?php esc_html_e( 'Remove', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>

				<p class="wc-discount-add-btn"><button type="button" id="add-rule" class="button button-primary">+ Add Condition</button></p>
			</form>

			<div class="wc-discount-modal-footer">
				<button type="button" class="button btn-secondary wc-discount-cancel"><?php esc_html_e( 'Cancel', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
				<button type="button" class="button btn-primary wc-discount-save"><?php esc_html_e( 'Save Conditions', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
			</div>
		</div>
	</div>

	<script type="text/javascript">
		jQuery(document).ready(function($) {

			const modal_id = '<?php echo esc_js( $args['modal_id'] ); ?>';
			const $modal = $('#' + modal_id);
			const $form = $modal.find('#wc-discount-condition-form');

			function init_select2() {
				$modal.find('.select2-field').select2({
					width: '100%',
					placeholder: 'Select value(s)',
					allowClear: true,
					dropdownParent: $modal
				});
			}

			// Initialize.
			init_select2();
			let row_index = $modal.find('#dynamic-rules-table tbody tr').length;
			let rules_saved = false;

			// Count rules that have field, operator, and at least one value.
			function get_valid_rule_count() {
				const $rows = $modal.find('#dynamic-rules-table tbody tr');
				if (!$rows.length) {
					return 0;
				}

				let valid_count = 0;

				$rows.each(function() {
					const field_val = $(this).find('.rule-field').val();
					const operator_val = $(this).find('.rule-operator').val();
					let has_value = false;

					$(this).find('.value-cell').find('input, select').each(function() {
						const current_val = $(this).val();

						if (Array.isArray(current_val)) {
							if (current_val.filter(Boolean).length > 0) {
								has_value = true;
							}
						} else if (current_val !== null && $.trim(current_val) !== '') {
							has_value = true;
						}
					});

					if (field_val && operator_val && has_value) {
						valid_count++;
					}
				});

				return valid_count;
			}

			// Open/Close Modal.
			$('.wc-discount-close, .wc-discount-cancel').on('click', function() {
				$('.wc-discount-modal').removeClass('ubo_show');
				$('.wc-discount-modal').removeClass('show');
			});

			$(window).on('click', function(event) {
				if (event.target === $modal[0]) {
					$('.wc-discount-modal').removeClass('ubo_show');
					$('.wc-discount-modal').removeClass('show');
				}
			});

			// Add new condition.
			$modal.find('#add-rule').on('click', function() {
				const new_row = `
					<tr>
						<td>
							<select class="rule-field" name="rules[${row_index}][field]">
								<option value="cart_total"><?php esc_html_e( 'Cart Total', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="subtotal"><?php esc_html_e( 'Subtotal', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="coupon_applied"><?php esc_html_e( 'Coupon Applied', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="user_status"><?php esc_html_e( 'User Login Status', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="user_registered"><?php esc_html_e( 'Specific Registered User', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="device_type"><?php esc_html_e( 'Device Type', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="country"><?php esc_html_e( 'Country / Region', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_source"><?php esc_html_e( 'UTM Source', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_medium"><?php esc_html_e( 'UTM Medium', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
<option value="utm_campaign"><?php esc_html_e( 'UTM Campaign', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
							</select>
						</td>

						<td>
							<select class="rule-operator" name="rules[${row_index}][operator]">
								<option value="greater_than"><?php esc_html_e( 'Greater Than', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="less_than"><?php esc_html_e( 'Less Than', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="is"><?php esc_html_e( 'Is', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
								<option value="is_not"><?php esc_html_e( 'Is Not', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
							</select>
						</td>

						<td class="value-cell">
							<input type="number" class="wps_number_validation" name="rules[${row_index}][value][]" value="" />
						</td>

						<td>
							<button type="button" class="button remove-row">
								<?php esc_html_e( 'Remove', 'upsell-order-bump-offer-for-woocommerce' ); ?>
							</button>
						</td>
					</tr>`;
					$modal.find('#dynamic-rules-table tbody').append(new_row);

				// Get the newly added row and render the correct value input.
				const $new_row = $modal.find('#dynamic-rules-table tbody tr').last();
				const field = $new_row.find('.rule-field').val();
				const $td = $new_row.find('.value-cell');

				$.ajax({
					url: ajaxurl,
					method: 'POST',
					data: {
						action: 'wc_get_dynamic_value_field',
						field,
						row_idx: row_index,
						wc_dynamic_rules_nonce: '<?php echo esc_attr( wp_create_nonce( 'wc_save_dynamic_rules' ) ); ?>'
					},
					success: function(html) {
						$td.html(html);
						init_select2();
						filter_operators($new_row);
					}
				});

				row_index++;
				rules_saved = false;
			});

			// Remove condition.
			$modal.on('click', '.remove-row', function() {
				$(this).closest('tr').remove();
				rules_saved = false;
			});

			// Filter operators.
// ========== MODIFIED: Updated to include new field types ==========
function filter_operators($row) {
	const field = $row.find('.rule-field').val();
	const $operator = $row.find('.rule-operator');
	$operator.find('option').show();

	// Hide greater_than/less_than for non-numeric fields
	if (['coupon_applied', 'user_status', 'user_registered', 'device_type', 'country', 'utm_source', 'utm_medium', 'utm_campaign'].includes(field)) {
		$operator.find('option[value="greater_than"], option[value="less_than"]').hide();
		if (['greater_than', 'less_than'].includes($operator.val())) {
			$operator.val('is');
		}
	}
}
// ================================================================

			$modal.on('change', '.rule-field', function() {
				const $row = $(this).closest('tr');
				const $td = $row.find('.value-cell');
				const field = $(this).val();
				const row_idx = $(this).attr('name').match(/\d+/)[0];
				filter_operators($row);
				rules_saved = false;

				$.ajax({
					url: ajaxurl,
					method: 'POST',
					data: {
						action: 'wc_get_dynamic_value_field',
						field,
						row_idx,
						wc_dynamic_rules_nonce: '<?php echo esc_attr( wp_create_nonce( 'wc_save_dynamic_rules' ) ); ?>'
					},
					success: function(html) {
						$td.html(html);
						init_select2();
					}
				});
			});

			$modal.find('#dynamic-rules-table tbody tr').each(function() {
				filter_operators($(this));
			});

			// Mark unsaved when value changes.
			$modal.on('change input', '.rule-operator, .value-cell input, .value-cell select', function() {
				rules_saved = false;
			});

			// Save conditions.
			$modal.find('.wc-discount-save').on('click', function() {
				const valid_rules = get_valid_rule_count();
				if (0 === valid_rules) {
					alert('<?php echo esc_js( __( 'Please add at least one visibility condition with a value before saving.', 'upsell-order-bump-offer-for-woocommerce' ) ); ?>');
					return;
				}

				const form_data = $form.serialize();

				const bump_id_one = new URLSearchParams(window.location.search).get('bump_id');
				const funnel_id_one = new URLSearchParams(window.location.search).get('funnel_id');
				let bump_id = '';

				if (bump_id_one) {
					bump_id = bump_id_one;
				} else if (funnel_id_one) {
					bump_id = funnel_id_one;
				}


				const funnel_type = $('#wps_funnel_type').val();

				if (!bump_id || !funnel_type) {
					alert('Missing bump_id or funnel_type');
					return;
				}

				$.ajax({
					url: ajaxurl,
					method: 'POST',
					data: form_data + '&action=wc_save_dynamic_discount_rules&bump_id=' + encodeURIComponent(bump_id) + '&funnel_type=' + encodeURIComponent(funnel_type),

					success: function(response) {
						alert('Conditions saved successfully!');
						rules_saved = true;
						$('.wc-discount-modal').removeClass('ubo_show');
						$('.wc-discount-modal').removeClass('show');
						// Trigger custom event or callback
						$(document).trigger('wc_discount_conditions_saved', response);
					},
					error: function() {
						alert('Error saving conditions. Please try again.');
					}
				});
			});

			// Prevent saving the bump/funnel when conditional display is enabled without valid rules.
			const $conditional_toggle = $('#wps_ubo_condition_show');
			const $conditional_form = $conditional_toggle.length ? $conditional_toggle.closest('form') : null;

			if ($conditional_form && $conditional_form.length) {
				$conditional_form.on('submit', function(e) {
					if ($conditional_toggle.is(':checked') && (0 === get_valid_rule_count())) {
						e.preventDefault();
						alert('<?php echo esc_js( __( 'Add at least one visibility condition or disable conditional display.', 'upsell-order-bump-offer-for-woocommerce' ) ); ?>');
					}
				});
			}
		});
	</script>
	<?php
}

// AJAX: Save conditions.
add_action(
	'wp_ajax_wc_save_dynamic_discount_rules',
	function () {
		$nonce = isset( $_POST['wc_dynamic_rules_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wc_dynamic_rules_nonce'] ) ) : '';

		if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'wc_save_dynamic_rules' ) ) {
			wp_send_json_error( array( 'message' => 'Nonce verification failed' ) );
		}

		// Get funnel type and bump ID first.
		$funnel_type = isset( $_POST['funnel_type'] ) ? sanitize_text_field( wp_unslash( $_POST['funnel_type'] ) ) : '';
		$bump_id = isset( $_POST['bump_id'] ) ? sanitize_text_field( wp_unslash( $_POST['bump_id'] ) ) : '';

		// Validate that we have both funnel_type and bump_id.
		if ( empty( $funnel_type ) || empty( $bump_id ) ) {
			wp_send_json_error(
				array(
					'message' => 'Funnel type or bump ID is missing',
					'funnel_type' => $funnel_type,
					'bump_id' => $bump_id,
				)
			);
		}

		$rules = array();
		$wps_rules_ubo = ! empty( $_POST['rules'] ) && is_array( $_POST['rules'] ) ? map_deep( wp_unslash( $_POST['rules'] ), 'sanitize_text_field' ) : array();

		if ( ! empty( $_POST['rules'] ) ) {
			foreach ( $wps_rules_ubo as $r ) {
				if ( empty( $r['field'] ) || empty( $r['operator'] ) ) {
					continue;
				}

				// Skip rules with empty value.
				$value = array_filter( array_map( 'sanitize_text_field', (array) $r['value'] ) );
				if ( empty( $value ) ) {
					continue;
				}

				$rules[] = array(
					'field'    => sanitize_text_field( $r['field'] ),
					'operator' => sanitize_text_field( $r['operator'] ),
					'value'    => $value,
				);
			}
		}

		// Get existing rules.
		$wc_dynamic_discount_rules = get_option( 'wc_dynamic_discount_rules', array() );

		// Check if funnel type exists.
		if ( ! isset( $wc_dynamic_discount_rules[ $funnel_type ] ) ) {
			$wc_dynamic_discount_rules[ $funnel_type ] = array();
		}

		// Replace rules for this funnel_type and bump_id.
		$wc_dynamic_discount_rules[ $funnel_type ][ $bump_id ] = $rules;

		// Update options with all funnel types, bump IDs and their rules.
		$updated = update_option( 'wc_dynamic_discount_rules', $wc_dynamic_discount_rules );
		update_option( 'wc_dynamic_discount_amount', floatval( $_POST['discount_amount'] ?? 0 ) );

		wp_send_json_success(
			array(
				'message' => 'Rules saved successfully',
				'rules' => $rules,
				'funnel_type' => $funnel_type,
				'bump_id' => $bump_id,
			)
		);
	}
);

/**
 * Sanitized array function.
 *
 * @param array $rules rules.
 * @return array
 */
function sanitize_rules_array( $rules ) {
	if ( ! is_array( $rules ) ) {
		return sanitize_text_field( $rules );
	}

	$sanitized = array();
	foreach ( $rules as $key => $rule ) {
		if ( is_array( $rule ) ) {
			$sanitized[ $key ] = sanitize_rules_array( $rule );
		} else {
			$sanitized[ $key ] = sanitize_text_field( $rule );
		}
	}
	return $sanitized;
}


/**
 * Render Value Input
 *
 * @param string $field field.
 * @param string $index index.
 * @param string $values values.
 * @param string $coupons coupons.
 * @param array  $countries countries list.
 * @return string
 */
function wc_render_value_input( $field, $index, $values, $coupons, $countries = array() ) {
	$html = '';

	switch ( $field ) {
		case 'coupon_applied':
			$html .= '<select multiple class="select2-field" name="rules[' . $index . '][value][]">';
			foreach ( $coupons as $coupon ) {
				$coupon_code = $coupon->post_name;
				$selected = in_array( $coupon_code, $values ) ? 'selected' : '';
				$html .= '<option value="' . esc_attr( $coupon_code ) . '" ' . $selected . '>' . esc_html( $coupon->post_title ) . '</option>';
			}
			$html .= '</select>';
			break;

		case 'user_status':
			$html .= '<select name="rules[' . $index . '][value][]">';
			$statuses = array(
				'logged_in' => 'Logged In User',
				'guest' => 'Guest User',
			);
			foreach ( $statuses as $key => $label ) {
				$selected = in_array( $key, $values ) ? 'selected' : '';
				$html .= '<option value="' . esc_attr( $key ) . '" ' . $selected . '>' . esc_html( $label ) . '</option>';
			}
			$html .= '</select>';
			break;

		case 'user_registered':
			$html .= '<select multiple class="select2-field" name="rules[' . $index . '][value][]">';
			$users = get_users( array( 'fields' => array( 'ID', 'display_name', 'user_login' ) ) );
			foreach ( $users as $user ) {
				$selected = in_array( (string) $user->ID, $values ) ? 'selected' : '';
				$html .= '<option value="' . esc_attr( $user->ID ) . '" ' . $selected . '>'
					. esc_html( $user->display_name . ' (' . $user->user_login . ')' )
					. '</option>';
			}
			$html .= '</select>';
			break;

		// ========== NEW: Device Type Case ==========
		case 'device_type':
			$html .= '<select name="rules[' . $index . '][value][]">';
			$devices = array(
				'mobile' => 'Mobile',
				'desktop' => 'Desktop',
			);
			foreach ( $devices as $key => $label ) {
				$selected = in_array( $key, $values ) ? 'selected' : '';
				$html .= '<option value="' . esc_attr( $key ) . '" ' . $selected . '>' . esc_html( $label ) . '</option>';
			}
			$html .= '</select>';
			break;
		// ===========================================

		// ========== NEW: Country Case ==========
		case 'country':
			$html .= '<select multiple class="select2-field" name="rules[' . $index . '][value][]">';
			foreach ( $countries as $code => $name ) {
				$selected = in_array( $code, $values ) ? 'selected' : '';
				$html .= '<option value="' . esc_attr( $code ) . '" ' . $selected . '>' . esc_html( $name ) . '</option>';
			}
			$html .= '</select>';
			break;
		// =======================================

		// UTM parameters: comma separated list, e.g. "facebook, instagram".
		case 'utm_source':
		case 'utm_medium':
		case 'utm_campaign':
			$html .= '<input type="text" class="wps_ubo_utm_value" name="rules[' . $index . '][value][]" value="' . esc_attr( implode( ', ', (array) $values ) ) . '" />';
			break;

		default:
			$html .= '<input type="number" class="wps_number_validation" min="0" name="rules[' . $index . '][value][]" value="' . esc_attr( implode( ',', $values ) ) . '" />';
	}

	return $html;
}

// --- AJAX dynamic field rendering. ---
add_action(
	'wp_ajax_wc_get_dynamic_value_field',
	function () {
		// Verify nonce first.
		$nonce = isset( $_POST['wc_dynamic_rules_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wc_dynamic_rules_nonce'] ) ) : '';

		if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'wc_save_dynamic_rules' ) ) {
			wp_send_json_error( array( 'message' => 'Nonce verification failed' ) );
		}

		// Sanitize and unslash POST data.
		$field = isset( $_POST['field'] ) ? sanitize_text_field( wp_unslash( $_POST['field'] ) ) : '';
		$row_idx = isset( $_POST['row_idx'] ) ? sanitize_text_field( wp_unslash( $_POST['row_idx'] ) ) : 0;

		$coupons = get_posts(
			array(
				'post_type' => 'shop_coupon',
				'posts_per_page' => -1,
			)
		);

		// ========== NEW: Get countries for AJAX response ==========
		$countries_obj = new WC_Countries();
		$countries = $countries_obj->get_countries();
		// ==========================================================

		$allowed_html = array(
			'select' => array(
				'class' => array(),
				'name' => array(),
				'multiple' => array(),
			),
			'option' => array(
				'value' => array(),
				'selected' => array(),
			),
			'input' => array(
				'type' => array(),
				'name' => array(),
				'value' => array(),
				'class' => array(),
				'min' => array(),
			),
		);

		// ========== MODIFIED: Pass countries to function. ==========
		$html = wc_render_value_input( $field, $row_idx, array(), $coupons, $countries );
		// ==========================================================
		echo wp_kses( $html, $allowed_html );
		wp_die();
	}
);

// ========== NEW: Helper function to detect device type. ==========
/**
 * Detect if user is on mobile device.
 *
 * @return string 'mobile' or 'desktop'.
 */
function wc_detect_device_type() {
	$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';

	$mobile_agents = array(
		'Android',
		'iPhone',
		'iPad',
		'iPod',
		'BlackBerry',
		'Windows Phone',
		'webOS',
		'Mobile',
		'Tablet',
	);

	foreach ( $mobile_agents as $agent ) {
		if ( stripos( $user_agent, $agent ) !== false ) {
			return 'mobile';
		}
	}

	return 'desktop';
}

/**
 * Get user's country code using WooCommerce GeoIP.
 *
 * @return string Country code (e.g., 'US', 'IN').
 */
function wc_get_user_country() {
	$country = '';

	// Try WooCommerce geolocation first.
	if ( class_exists( 'WC_Geolocation' ) ) {
		$location = WC_Geolocation::geolocate_ip();
		$country = ! empty( $location['country'] ) ? $location['country'] : '';
	}

	// Fallback to customer session.
	if ( empty( $country ) && WC()->customer ) {
		$country = WC()->customer->get_billing_country();
	}

	// Fallback to shipping country.
	if ( empty( $country ) && WC()->customer ) {
		$country = WC()->customer->get_shipping_country();
	}

	return $country;
}


/**
 * Wc_dynamic_discount_conditions_pass.
 *
 * @param string $funnel_type funnel type.
 * @param string $bump_id bump id.
 * @return boolean
 */
function wc_dynamic_discount_conditions_pass( $funnel_type = '', $bump_id = '' ) {
	$all_rules = get_option( 'wc_dynamic_discount_rules', array() );

	// If funnel type and bump ID provided, get specific rules.
	if ( ! empty( $funnel_type ) && ! empty( $bump_id ) && isset( $all_rules[ $funnel_type ][ $bump_id ] ) ) {
		$rules = $all_rules[ $funnel_type ][ $bump_id ];
	} else {
		return false;
	}

	if ( empty( $rules ) ) {
		return false;
	}

	$cart = WC()->cart;
	if ( ! $cart || $cart->get_cart_contents_count() === 0 ) {
		$response = wp_remote_get( home_url( '/?rest_route=/wc/store/v1/cart' ) );
		if ( is_wp_error( $response ) ) {
			return false;
		}
		$cart_data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $cart_data ) ) {
			return false;
		}
		foreach ( $rules as $rule ) {
			if ( ! wc_evaluate_rule_condition_block( $rule, $cart_data ) ) {
				return false;
			}
		}
		return true;
	}

	foreach ( $rules as $rule ) {
		if ( ! wc_evaluate_rule_condition( $rule, $cart ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Wc_evaluate_rule_condition.
 *
 * @param array $rule rule.
 * @param array $cart cart.
 * @return string
 */
function wc_evaluate_rule_condition( $rule, $cart ) {
	$field = $rule['field'];
	$operator = $rule['operator'];
	$values = $rule['value'];

	switch ( $field ) {
		case 'cart_total':
			$target = floatval( $cart->get_cart_contents_total() + $cart->get_shipping_total() + $cart->get_taxes_total() );
			break;
		case 'subtotal':
			$target = floatval( $cart->get_subtotal() );
			break;
		case 'coupon_applied':
			$target = $cart->get_applied_coupons();
			break;
		case 'user_status':
			$target = is_user_logged_in() ? 'logged_in' : 'guest';
			break;
		case 'user_registered':
			if ( is_user_logged_in() ) {
				$user = wp_get_current_user();
				$target = (string) $user->ID;
			} else {
				$target = '';
			}
			break;
		// ========== NEW: Device Type Case ==========
		case 'device_type':
			$target = wc_detect_device_type();
			break;
		// ===========================================
		// ========== NEW: Country Case ==========
		case 'country':
			$target = wc_get_user_country();
			break;
		// =======================================
		// UTM parameters remembered for the visitor (see Upsell_Order_Bump_Utm).
		case 'utm_source':
		case 'utm_medium':
		case 'utm_campaign':
			if ( ! class_exists( 'Upsell_Order_Bump_Utm' ) ) {
				return false;
			}
			$target = Upsell_Order_Bump_Utm::get( substr( $field, 4 ) );
			$values = Upsell_Order_Bump_Utm::split_values( $values );
			break;
		default:
			return false;
	}

	return wc_compare_rule_value( $field, $operator, $target, $values );
}

/**
 * Evalauate the condition
 *
 * @param array $rule rule.
 * @param array $cart_data cart data.
 * @return string
 */
function wc_evaluate_rule_condition_block( $rule, $cart_data ) {
	$field = $rule['field'];
	$operator = $rule['operator'];
	$values = $rule['value'];

	switch ( $field ) {
		case 'cart_total':
			$target = floatval( $cart_data['totals']['total_price'] ?? 0 );
			break;
		case 'subtotal':
			$target = floatval( $cart_data['totals']['subtotal'] ?? 0 );
			break;
		case 'coupon_applied':
			$target = wp_list_pluck( $cart_data['coupons'] ?? array(), 'code' );
			break;
		case 'user_status':
			$target = is_user_logged_in() ? 'logged_in' : 'guest';
			break;
		case 'user_registered':
			if ( is_user_logged_in() ) {
				$user = wp_get_current_user();
				$target = (string) $user->ID;
			} else {
				$target = '';
			}
			break;
		// ========== NEW: Device Type Case ==========
		case 'device_type':
			$target = wc_detect_device_type();
			break;
		// ===========================================
		// ========== NEW: Country Case ==========
		case 'country':
			$target = wc_get_user_country();
			break;
		// =======================================
		// UTM parameters remembered for the visitor (see Upsell_Order_Bump_Utm).
		case 'utm_source':
		case 'utm_medium':
		case 'utm_campaign':
			if ( ! class_exists( 'Upsell_Order_Bump_Utm' ) ) {
				return false;
			}
			$target = Upsell_Order_Bump_Utm::get( substr( $field, 4 ) );
			$values = Upsell_Order_Bump_Utm::split_values( $values );
			break;
		default:
			return false;
	}

	return wc_compare_rule_value( $field, $operator, $target, $values );
}

/**
 * Compare the rules to give output.
 *
 * @param  array $field field field.
 * @param  array $operator operator.
 * @param  array $target target.
 * @param  array $values value.
 * @return string
 */
function wc_compare_rule_value( $field, $operator, $target, $values ) {
	switch ( $operator ) {
		case 'greater_than':
			return floatval( $target ) > floatval( $values[0] );
		case 'less_than':
			return floatval( $target ) < floatval( $values[0] );
		case 'is':
			$target = (array) $target;
			$values = (array) $values;
			$target = array_map( 'strtolower', $target );
			$values = array_map( 'strtolower', $values );
			return count( array_intersect( $target, $values ) ) > 0;
		case 'is_not':
			$target = (array) $target;
			$values = (array) $values;
			$target = array_map( 'strtolower', $target );
			$values = array_map( 'strtolower', $values );
			return count( array_intersect( $target, $values ) ) == 0;
		default:
			return false;
	}
}

if ( ! function_exists( 'wps_ubo_lite_clean_meta_form_text' ) ) {
	/**
	 * Reduce a bump meta form value ( or label ) to plain text.
	 *
	 * sanitize_text_field() alone keeps a space-prefixed tag ( "< div" ) and encoded
	 * delimiters ( "&quot;", "&lt;" ), which can be rebuilt into markup later. Decode the
	 * entities until nothing changes, strip the tags, then drop any angle bracket left.
	 *
	 * @since  3.1.8
	 * @param  mixed $value Raw value.
	 * @return string
	 */
	function wps_ubo_lite_clean_meta_form_text( $value ) {

		if ( is_bool( $value ) ) {
			return $value ? 'true' : 'false';
		}

		if ( ! is_scalar( $value ) ) {
			return '';
		}

		$value = (string) $value;

		for ( $i = 0; $i < 5; $i++ ) {
			$decoded = html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			if ( $decoded === $value ) {
				break;
			}
			$value = $decoded;
		}

		$value = wp_strip_all_tags( $value );
		$value = str_replace( array( '<', '>' ), '', $value );
		$value = sanitize_text_field( $value );

		return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, 500 ) : substr( $value, 0, 500 );
	}
}

if ( ! function_exists( 'wps_ubo_lite_sanitize_bump_meta_form' ) ) {
	/**
	 * Keep only the meta form fields the bump really defines, as plain text.
	 *
	 * The submitted form_data comes from guests ( nopriv AJAX ), so its field names are
	 * matched against the bump's own "meta_form_fields" labels and anything else is dropped.
	 *
	 * @since  3.1.8
	 * @param  mixed $form_data Raw form_data ( list of array( 'name' => , 'value' => ) ).
	 * @param  mixed $bump      The bump settings array ( from wps_ubo_bump_list ).
	 * @return array
	 */
	function wps_ubo_lite_sanitize_bump_meta_form( $form_data, $bump ) {

		if ( empty( $form_data ) || ! is_array( $form_data ) || empty( $bump ) || ! is_array( $bump ) ) {
			return array();
		}

		if ( empty( $bump['wps_ubo_offer_meta_forms'] ) || 'yes' !== $bump['wps_ubo_offer_meta_forms'] || empty( $bump['meta_form_fields'] ) || ! is_array( $bump['meta_form_fields'] ) ) {
			return array();
		}

		$allowed = array();
		foreach ( $bump['meta_form_fields'] as $field ) {
			if ( is_array( $field ) && ! empty( $field['label'] ) ) {
				$label = wps_ubo_lite_clean_meta_form_text( $field['label'] );
				if ( '' !== $label ) {
					$allowed[ $label ] = true;
				}
			}
		}

		$clean = array();
		foreach ( $form_data as $field ) {
			if ( ! is_array( $field ) || ! isset( $field['name'], $field['value'] ) ) {
				continue;
			}

			$name = wps_ubo_lite_clean_meta_form_text( $field['name'] );
			if ( '' === $name || ! isset( $allowed[ $name ] ) ) {
				continue;
			}

			// One value per configured field.
			unset( $allowed[ $name ] );

			$clean[] = array(
				'name'  => $name,
				'value' => wps_ubo_lite_clean_meta_form_text( $field['value'] ),
			);
		}

		return $clean;
	}
}
