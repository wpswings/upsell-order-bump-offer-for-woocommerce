<?php
/**
 * Lightbox opt-in forms.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shows opt-in forms in a popup using the order bump popup types ( lightbox, slide-in, zoom-out,
 * fullscreen ), opened after a delay, on exit intent, after scrolling or when a button / link is
 * clicked ( [wps_optin_button id="..."], data-wps-optin="..." or href="#wps-optin-..." ).
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Optin_Popup {

	/**
	 * Button shortcode.
	 *
	 * @var string
	 */
	const SHORTCODE = 'wps_optin_button';

	/**
	 * Forms a button on this page needs, even if their automatic popup is off.
	 *
	 * @var string[]
	 */
	private static $queued = array();

	/**
	 * Cookie set after signing up ( the popup is not shown again ).
	 *
	 * @param string $form_id Form id.
	 * @return string
	 */
	public static function done_cookie( $form_id ) {
		return 'wps_optin_done_' . $form_id;
	}

	/**
	 * Is the current request a page where popups never show ( cart, checkout, account, admin ).
	 *
	 * @return bool
	 */
	public static function excluded_page() {
		if ( is_admin() || wp_doing_ajax() || is_feed() || is_embed() ) {
			return true;
		}
		return ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) || ( function_exists( 'is_account_page' ) && is_account_page() );
	}

	/**
	 * Should the automatic popup of a form show on the current page.
	 *
	 * @param array $form Form.
	 * @return bool
	 */
	public static function applies( $form ) {
		return ! isset( $_COOKIE[ self::done_cookie( $form['id'] ) ] ) && self::available( $form );
	}

	/**
	 * Is the popup of a form available on the current page ( links can open it even after signing up ).
	 *
	 * @param array $form Form.
	 * @return bool
	 */
	private static function available( $form ) {
		if ( 'yes' !== $form['popup'] || self::excluded_page() ) {
			return false;
		}
		if ( 'yes' !== $form['popup_logged_in'] && is_user_logged_in() ) {
			return false;
		}
		if ( $form['popup_pages'] && ! in_array( (int) get_queried_object_id(), array_map( 'intval', $form['popup_pages'] ), true ) ) {
			return false;
		}
		/**
		 * Filter whether a form's popup shows on the current page.
		 *
		 * @since 3.2.0
		 */
		return (bool) apply_filters( 'wps_ubo_optin_popup_applies', true, $form );
	}

	/**
	 * Shortcode [wps_optin_button id="..." label="..."]: a button that opens the form in a lightbox.
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function button_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'id'    => '',
				'label' => __( 'Get the offer', 'upsell-order-bump-offer-for-woocommerce' ),
			),
			$atts,
			self::SHORTCODE
		);
		$form = Upsell_Order_Bump_Optin::form( sanitize_key( $atts['id'] ) );
		if ( ! $form ) {
			return '';
		}
		self::$queued[ $form['id'] ] = $form['id'];
		self::enqueue();
		return '<button type="button" class="wps-optin-open" data-wps-optin="' . esc_attr( $form['id'] ) . '">' . esc_html( $atts['label'] ) . '</button>';
	}

	/**
	 * Enqueue popup assets.
	 *
	 * @return void
	 */
	private static function enqueue() {
		$ver = defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION' ) ? UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION : '3.2.0';
		wp_enqueue_style( 'wps-ubo-optin' );
		wp_enqueue_script( 'wps-ubo-optin' );
		wp_enqueue_script( 'wps-ubo-optin-popup', plugin_dir_url( __DIR__ ) . 'public/js/wps-ubo-optin-popup.js', array( 'wps-ubo-optin' ), $ver, true );
	}

	/**
	 * Popups for the current page.
	 *
	 * @return array[] Forms with an extra 'auto' flag ( false = opened by a button only ).
	 */
	public static function popups() {
		$out = array();
		foreach ( Upsell_Order_Bump_Optin::forms() as $id => $form ) {
			$available = self::available( $form );
			$auto      = $available && ! isset( $_COOKIE[ self::done_cookie( $id ) ] );
			if ( $available || ( isset( self::$queued[ $id ] ) && ! self::excluded_page() ) ) {
				$form['auto'] = $auto && 'click' !== $form['popup_trigger'];
				$out[ $id ]   = $form;
			}
		}
		return $out;
	}

	/**
	 * Markup of one popup.
	 *
	 * @param array $form Form ( with 'auto' ).
	 * @return string
	 */
	public static function markup( $form ) {
		$id = 'wps-optin-popup-' . $form['id'];
		return '<div class="wps-optin-popup wps-optin-popup--' . esc_attr( $form['popup_type'] ) . '" id="' . esc_attr( $id ) . '" hidden role="dialog" aria-modal="true" aria-label="' . esc_attr( $form['heading'] ? $form['heading'] : $form['title'] ) . '"'
			. ' data-form="' . esc_attr( $form['id'] ) . '"'
			. ' data-auto="' . ( empty( $form['auto'] ) ? '0' : '1' ) . '"'
			. ' data-trigger="' . esc_attr( $form['popup_trigger'] ) . '"'
			. ' data-delay="' . esc_attr( $form['popup_delay'] ) . '"'
			. ' data-scroll="' . esc_attr( $form['popup_scroll'] ) . '"'
			. ' data-again="' . esc_attr( $form['popup_again_days'] ) . '">'
			. '<div class="wps-optin-popup__overlay" data-wps-close></div>'
			. '<div class="wps-optin-popup__box">'
			. '<button type="button" class="wps-optin-popup__close" data-wps-close aria-label="' . esc_attr__( 'Close', 'upsell-order-bump-offer-for-woocommerce' ) . '">&times;</button>'
			. Upsell_Order_Bump_Optin::render( $form )
			. '</div></div>';
	}

	/**
	 * Action: wp_footer - print the popups of this page.
	 *
	 * @return void
	 */
	public static function render_footer() {
		$popups = self::popups();
		if ( ! $popups ) {
			return;
		}
		self::enqueue();
		foreach ( $popups as $form ) {
			echo self::markup( $form ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in markup() / render().
		}
	}
}
