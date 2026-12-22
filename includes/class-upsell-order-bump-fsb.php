<?php
/**
 * Free shipping progress bar - settings, threshold and rendering.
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
 * Free shipping progress bar.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Fsb {

	/**
	 * Settings option name.
	 *
	 * @var string
	 */
	const OPTION = 'wps_ubo_fsb_settings';

	/**
	 * Places where the bar can be shown.
	 *
	 * @var string[]
	 */
	const LOCATIONS = array( 'cart', 'checkout', 'mini_cart' );

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'         => 'off',
			'threshold_mode'  => 'auto',
			'custom_amount'   => '',
			'locations'       => array( 'cart', 'checkout', 'mini_cart' ),
			'msg_progress'    => __( 'Add {remaining} more to get FREE shipping!', 'upsell-order-bump-offer-for-woocommerce' ),
			'msg_success'     => __( 'Congratulations! You have unlocked FREE shipping.', 'upsell-order-bump-offer-for-woocommerce' ),
			'hide_on_success' => 'off',
			'color_bar'       => '#2f9e44',
			'color_track'     => '#e9ecef',
			'color_text'      => '#1d2327',
		);
	}

	/**
	 * Saved settings merged with the defaults.
	 *
	 * @return array
	 */
	public static function get_settings() {
		$saved = get_option( self::OPTION, array() );
		return self::sanitize_settings( is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Sanitize a raw settings array.
	 *
	 * @param array $raw Raw values.
	 * @return array
	 */
	public static function sanitize_settings( $raw ) {
		$defaults = self::defaults();
		$out      = array();

		$out['enabled']         = isset( $raw['enabled'] ) && 'on' === $raw['enabled'] ? 'on' : 'off';
		$out['hide_on_success'] = isset( $raw['hide_on_success'] ) && 'on' === $raw['hide_on_success'] ? 'on' : 'off';
		$out['threshold_mode']  = isset( $raw['threshold_mode'] ) && 'custom' === $raw['threshold_mode'] ? 'custom' : 'auto';

		$amount               = isset( $raw['custom_amount'] ) ? wc_format_decimal( $raw['custom_amount'] ) : '';
		$out['custom_amount'] = ( '' !== $amount && (float) $amount > 0 ) ? $amount : '';

		// The admin form always sends "locations" (an empty array when nothing is ticked).
		$locations        = isset( $raw['locations'] ) && is_array( $raw['locations'] ) ? $raw['locations'] : $defaults['locations'];
		$out['locations'] = array_values( array_intersect( self::LOCATIONS, array_map( 'sanitize_key', $locations ) ) );

		foreach ( array( 'msg_progress', 'msg_success' ) as $key ) {
			$value       = isset( $raw[ $key ] ) ? sanitize_text_field( $raw[ $key ] ) : '';
			$out[ $key ] = '' !== $value ? $value : $defaults[ $key ];
		}
		foreach ( array( 'color_bar', 'color_track', 'color_text' ) as $key ) {
			$value       = isset( $raw[ $key ] ) ? sanitize_hex_color( $raw[ $key ] ) : '';
			$out[ $key ] = $value ? $value : $defaults[ $key ];
		}
		return $out;
	}

	/**
	 * Whether the bar is on for a location.
	 *
	 * @param string $location One of self::LOCATIONS.
	 * @return bool
	 */
	public static function is_enabled_for( $location ) {
		$settings = self::get_settings();
		return 'on' === $settings['enabled'] && in_array( $location, $settings['locations'], true );
	}

	/**
	 * Free shipping threshold for the current cart, or 0 when there is none.
	 *
	 * In "auto" mode the minimum amount of the Free shipping method in the customer's
	 * shipping zone is used (only for methods that require a minimum amount).
	 *
	 * @return float
	 */
	public static function get_threshold() {
		$settings  = self::get_settings();
		$threshold = 0.0;

		if ( 'custom' === $settings['threshold_mode'] ) {
			$threshold = (float) $settings['custom_amount'];
		} else {
			$method = self::get_free_shipping_method();
			if ( $method ) {
				$threshold = (float) $method->get_option( 'min_amount', 0 );
			}
		}

		/**
		 * Filter the free shipping threshold shown by the progress bar.
		 *
		 * @since 3.2.0
		 * @param float $threshold Threshold in store currency.
		 */
		return (float) apply_filters( 'wps_ubo_fsb_threshold', max( 0.0, $threshold ) );
	}

	/**
	 * First enabled Free shipping method with a minimum amount in the customer's zone.
	 *
	 * @return WC_Shipping_Free_Shipping|null
	 */
	public static function get_free_shipping_method() {
		if ( ! function_exists( 'WC' ) || ! class_exists( 'WC_Shipping_Zones' ) ) {
			return null;
		}
		$package = array(
			'destination' => array(
				'country'  => '',
				'state'    => '',
				'postcode' => '',
			),
		);
		if ( WC()->customer ) {
			$package['destination'] = array(
				'country'  => WC()->customer->get_shipping_country(),
				'state'    => WC()->customer->get_shipping_state(),
				'postcode' => WC()->customer->get_shipping_postcode(),
			);
		}
		if ( empty( $package['destination']['country'] ) ) {
			$base                              = wc_get_base_location();
			$package['destination']['country'] = $base['country'];
			$package['destination']['state']   = $base['state'];
		}

		$zone = WC_Shipping_Zones::get_zone_matching_package( $package );
		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			if ( 'free_shipping' !== $method->id ) {
				continue;
			}
			$requires = $method->get_option( 'requires', '' );
			if ( in_array( $requires, array( 'min_amount', 'either', 'both' ), true ) && (float) $method->get_option( 'min_amount', 0 ) > 0 ) {
				return $method;
			}
		}
		return null;
	}

	/**
	 * Cart amount compared with the threshold (same rule as WooCommerce's Free shipping method).
	 *
	 * @return float
	 */
	public static function get_cart_amount() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return 0.0;
		}
		$cart  = WC()->cart;
		$total = (float) $cart->get_displayed_subtotal();

		$method          = 'auto' === self::get_settings()['threshold_mode'] ? self::get_free_shipping_method() : null;
		$ignore_discount = $method && 'yes' === $method->get_option( 'ignore_discounts', 'no' );
		if ( ! $ignore_discount ) {
			$total -= (float) $cart->get_discount_total();
			if ( $cart->display_prices_including_tax() ) {
				$total -= (float) $cart->get_discount_tax();
			}
		}
		return max( 0.0, round( $total, wc_get_price_decimals() ) );
	}

	/**
	 * Cart holds at least one product that needs shipping (virtual / downloadable only carts get no bar).
	 * Checked per product so a custom threshold also works on stores without shipping methods yet.
	 *
	 * @return bool
	 */
	public static function cart_has_shippable_items() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
			return false;
		}
		foreach ( WC()->cart->get_cart() as $item ) {
			if ( isset( $item['data'] ) && $item['data'] instanceof WC_Product && $item['data']->needs_shipping() ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Progress data for an amount and threshold.
	 *
	 * @param float $amount    Cart amount.
	 * @param float $threshold Threshold.
	 * @return array{threshold:float,amount:float,remaining:float,percent:int,reached:bool}
	 */
	public static function progress( $amount, $threshold ) {
		$amount    = max( 0.0, (float) $amount );
		$threshold = max( 0.0, (float) $threshold );
		$remaining = max( 0.0, $threshold - $amount );
		$percent   = $threshold > 0 ? (int) floor( min( 100, ( $amount / $threshold ) * 100 ) ) : 0;
		return array(
			'threshold' => $threshold,
			'amount'    => $amount,
			'remaining' => $remaining,
			'percent'   => $percent,
			'reached'   => $threshold > 0 && $remaining <= 0,
		);
	}

	/**
	 * A valid coupon that grants free shipping is applied (same check as WooCommerce's Free shipping method).
	 *
	 * @return bool
	 */
	public static function has_free_shipping_coupon() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return false;
		}
		foreach ( WC()->cart->get_coupons() as $coupon ) {
			if ( $coupon->get_free_shipping() && $coupon->is_valid() ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Progress of the current cart, or null when there is nothing to show.
	 *
	 * Follows the coupon condition of the Free shipping method: "minimum amount OR coupon" is
	 * reached with a coupon, "minimum amount AND coupon" is only shown once a coupon is applied
	 * (spending more does not give free shipping without it).
	 *
	 * @return array|null Result of self::progress().
	 */
	public static function current_progress() {
		$threshold = self::cart_has_shippable_items() ? self::get_threshold() : 0;
		if ( $threshold <= 0 ) {
			return null;
		}
		$progress = self::progress( self::get_cart_amount(), $threshold );
		$method   = 'auto' === self::get_settings()['threshold_mode'] ? self::get_free_shipping_method() : null;
		$requires = $method ? $method->get_option( 'requires', '' ) : '';
		if ( 'both' === $requires && ! self::has_free_shipping_coupon() ) {
			return null;
		}
		if ( 'either' === $requires && self::has_free_shipping_coupon() ) {
			$progress['remaining'] = 0.0;
			$progress['percent']   = 100;
			$progress['reached']   = true;
		}
		return $progress;
	}

	/**
	 * Message for the current progress.
	 *
	 * @param array $progress Result of self::progress().
	 * @param array $settings Settings.
	 * @return string Plain text (placeholders replaced, price formatted without HTML).
	 */
	public static function message( $progress, $settings ) {
		$template = $progress['reached'] ? $settings['msg_success'] : $settings['msg_progress'];
		return strtr(
			$template,
			array(
				'{remaining}' => html_entity_decode( wp_strip_all_tags( wc_price( $progress['remaining'] ) ), ENT_QUOTES, get_bloginfo( 'charset' ) ),
				'{threshold}' => html_entity_decode( wp_strip_all_tags( wc_price( $progress['threshold'] ) ), ENT_QUOTES, get_bloginfo( 'charset' ) ),
			)
		);
	}

	/**
	 * Bar HTML for the current cart. Empty when there is nothing to show.
	 *
	 * @param string $location Location slug (added as a class).
	 * @param bool   $force    Render even if the location is switched off (shortcode).
	 * @return string
	 */
	public static function render( $location = 'cart', $force = false ) {
		$settings = self::get_settings();
		if ( 'on' !== $settings['enabled'] || ( ! $force && ! in_array( $location, $settings['locations'], true ) ) ) {
			return '';
		}
		$progress = self::current_progress();

		return $progress ? self::markup( $progress, $settings, $location ) : '';
	}

	/**
	 * Bar markup.
	 *
	 * @param array  $progress Progress data.
	 * @param array  $settings Settings.
	 * @param string $location Location slug.
	 * @return string
	 */
	public static function markup( $progress, $settings, $location ) {
		$hidden = $progress['reached'] && 'on' === $settings['hide_on_success'];
		$style  = sprintf(
			'--wps-ubo-fsb-bar:%1$s;--wps-ubo-fsb-track:%2$s;--wps-ubo-fsb-text:%3$s;',
			$settings['color_bar'],
			$settings['color_track'],
			$settings['color_text']
		);

		ob_start();
		?>
		<div class="wps-ubo-fsb wps-ubo-fsb--<?php echo esc_attr( $location ); ?><?php echo $progress['reached'] ? ' is-reached' : ''; ?>" style="<?php echo esc_attr( $style ); ?>" data-threshold="<?php echo esc_attr( $progress['threshold'] ); ?>" <?php echo $hidden ? 'hidden' : ''; ?>>
			<p class="wps-ubo-fsb__message" role="status" aria-live="polite"><?php echo esc_html( self::message( $progress, $settings ) ); ?></p>
			<div class="wps-ubo-fsb__track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( $progress['percent'] ); ?>">
				<span class="wps-ubo-fsb__fill" style="width:<?php echo esc_attr( $progress['percent'] ); ?>%"></span>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
