<?php
/**
 * Auto-apply coupons: from a URL parameter and by cart rules.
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
 * Auto-apply coupons.
 *
 * - URL: /any-page/?coupon=SAVE10 stores the code in the session and applies it as soon as the
 *   cart can take it (also when the cart is still empty at the time the link is opened).
 * - Rules: a coupon is applied while the cart subtotal reaches a minimum and / or the cart holds
 *   given products, and removed again when the cart no longer matches (only if it was applied by a rule).
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Auto_Coupon {

	/**
	 * Option and session keys.
	 *
	 * @var string
	 */
	const OPTION          = 'wps_ubo_auto_coupon_settings';
	const SESSION_PENDING = 'wps_ubo_pending_coupon';
	const SESSION_APPLIED = 'wps_ubo_rule_coupons';

	/**
	 * Most rules kept.
	 *
	 * @var int
	 */
	const MAX_RULES = 20;

	/**
	 * Re-entrancy guard (apply / remove recalculate totals).
	 *
	 * @var bool
	 */
	private static $running = false;

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'url_enabled'   => 'off',
			'url_param'     => 'coupon',
			'rules_enabled' => 'off',
			'rules'         => array(),
		);
	}

	/**
	 * Saved settings.
	 *
	 * @return array
	 */
	public static function get_settings() {
		$saved = get_option( self::OPTION, array() );
		return self::sanitize_settings( is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Sanitize raw settings.
	 *
	 * @param array $raw Raw values.
	 * @return array
	 */
	public static function sanitize_settings( $raw ) {
		$out = array(
			'url_enabled'   => isset( $raw['url_enabled'] ) && 'on' === $raw['url_enabled'] ? 'on' : 'off',
			'rules_enabled' => isset( $raw['rules_enabled'] ) && 'on' === $raw['rules_enabled'] ? 'on' : 'off',
			'url_param'     => isset( $raw['url_param'] ) ? sanitize_key( $raw['url_param'] ) : '',
			'rules'         => array(),
		);
		// Don't clash with WordPress / WooCommerce query vars.
		if ( '' === $out['url_param'] || in_array( $out['url_param'], array( 'p', 'page', 'page_id', 'add-to-cart', 's', 'post_type', 'order', 'key' ), true ) ) {
			$out['url_param'] = 'coupon';
		}

		$rules = isset( $raw['rules'] ) && is_array( $raw['rules'] ) ? $raw['rules'] : array();
		foreach ( $rules as $rule ) {
			if ( ! is_array( $rule ) ) {
				continue;
			}
			$code = isset( $rule['coupon'] ) ? wc_format_coupon_code( wp_unslash( $rule['coupon'] ) ) : '';
			if ( '' === $code ) {
				continue;
			}
			$min      = isset( $rule['min_subtotal'] ) ? wc_format_decimal( $rule['min_subtotal'] ) : '';
			$products = isset( $rule['products'] ) ? $rule['products'] : array();
			if ( is_string( $products ) ) {
				$products = explode( ',', $products );
			}
			$out['rules'][] = array(
				'coupon'       => $code,
				'min_subtotal' => ( '' !== $min && (float) $min > 0 ) ? $min : '',
				'products'     => array_values( array_unique( array_filter( array_map( 'absint', (array) $products ) ) ) ),
				'enabled'      => ! isset( $rule['enabled'] ) || 'on' === $rule['enabled'] ? 'on' : 'off',
			);
			if ( count( $out['rules'] ) >= self::MAX_RULES ) {
				break;
			}
		}
		return $out;
	}

	/**
	 * Action: wp_loaded - read the coupon from the URL.
	 *
	 * @return void
	 */
	public static function capture_url_coupon() {
		$settings = self::get_settings();
		if ( 'on' !== $settings['url_enabled'] || is_admin() || wp_doing_ajax() ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public share link; the code is validated by WooCommerce before use.
		if ( empty( $_GET[ $settings['url_param'] ] ) || ! function_exists( 'WC' ) || ! WC()->session ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- See above.
		$code = wc_format_coupon_code( sanitize_text_field( wp_unslash( $_GET[ $settings['url_param'] ] ) ) );
		if ( '' === $code || ! wc_get_coupon_id_by_code( $code ) ) {
			return;
		}
		if ( ! WC()->session->has_session() ) {
			WC()->session->set_customer_session_cookie( true );
		}
		WC()->session->set( self::SESSION_PENDING, $code );
		self::apply_pending();
	}

	/**
	 * Apply the coupon from the URL when the cart can take it.
	 *
	 * @return bool Applied.
	 */
	public static function apply_pending() {
		if ( ! function_exists( 'WC' ) || ! WC()->session || ! WC()->cart ) {
			return false;
		}
		$code = WC()->session->get( self::SESSION_PENDING );
		if ( ! $code ) {
			return false;
		}
		if ( WC()->cart->has_discount( $code ) ) {
			WC()->session->set( self::SESSION_PENDING, null );
			return true;
		}
		if ( WC()->cart->is_empty() ) {
			return false; // Keep it for later.
		}
		$coupon = new WC_Coupon( $code );
		if ( ! $coupon->get_id() ) {
			WC()->session->set( self::SESSION_PENDING, null );
			return false;
		}
		if ( ! self::is_valid( $coupon ) ) {
			return false; // E.g. minimum spend not reached yet: try again when the cart changes.
		}
		if ( self::$running && self::blocked_by_applied( $coupon ) ) {
			return false; // During a totals calculation (e.g. checkout): wait, without an error notice.
		}
		WC()->session->set( self::SESSION_PENDING, null );
		return self::apply( $code );
	}

	/**
	 * Action: woocommerce_after_calculate_totals - apply / remove rule coupons and any pending URL coupon.
	 *
	 * @return void
	 */
	public static function sync() {
		if ( self::$running || ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->session ) {
			return;
		}
		self::$running = true;

		if ( 'on' === self::get_settings()['url_enabled'] ) {
			self::apply_pending();
		}
		self::sync_rules();

		self::$running = false;
	}

	/**
	 * Apply / remove coupons by rule.
	 *
	 * @return void
	 */
	public static function sync_rules() {
		$settings = self::get_settings();
		$applied  = (array) WC()->session->get( self::SESSION_APPLIED, array() );

		if ( 'on' !== $settings['rules_enabled'] ) {
			$rules = array();
		} else {
			$rules = array_filter(
				$settings['rules'],
				static function ( $rule ) {
					return 'on' === $rule['enabled'];
				}
			);
		}

		$wanted = array();
		foreach ( $rules as $rule ) {
			if ( self::rule_matches( $rule ) ) {
				$wanted[] = $rule['coupon'];
			}
		}
		$wanted = array_unique( $wanted );

		// Remove the ones we added that no longer match.
		foreach ( $applied as $index => $code ) {
			if ( ! in_array( $code, $wanted, true ) ) {
				if ( WC()->cart->has_discount( $code ) ) {
					WC()->cart->remove_coupon( $code );
					WC()->cart->calculate_totals();
				}
				unset( $applied[ $index ] );
			}
		}

		foreach ( $wanted as $code ) {
			if ( WC()->cart->has_discount( $code ) ) {
				continue; // Already there (ours, or entered by the customer).
			}
			// Customer removed it by hand during this session: respect that.
			if ( in_array( $code, (array) WC()->session->get( 'wps_ubo_rule_coupons_removed', array() ), true ) ) {
				continue;
			}
			$coupon = new WC_Coupon( $code );
			if ( $coupon->get_id() && self::is_valid( $coupon ) && self::can_combine( $coupon ) && self::apply( $code ) ) {
				$applied[] = $code;
			}
		}

		WC()->session->set( self::SESSION_APPLIED, array_values( array_unique( $applied ) ) );
	}

	/**
	 * Action: woocommerce_removed_coupon - customer removed a rule coupon: don't re-add it this session.
	 *
	 * @param string $code Coupon code.
	 * @return void
	 */
	public static function on_removed( $code ) {
		if ( self::$running || ! WC()->session ) {
			return;
		}
		$applied = (array) WC()->session->get( self::SESSION_APPLIED, array() );
		if ( ! in_array( $code, $applied, true ) ) {
			return;
		}
		$removed   = (array) WC()->session->get( 'wps_ubo_rule_coupons_removed', array() );
		$removed[] = $code;
		WC()->session->set( 'wps_ubo_rule_coupons_removed', array_values( array_unique( $removed ) ) );
		WC()->session->set( self::SESSION_APPLIED, array_values( array_diff( $applied, array( $code ) ) ) );
	}

	/**
	 * Does the cart match a rule.
	 *
	 * @param array $rule Rule.
	 * @return bool
	 */
	public static function rule_matches( $rule ) {
		$cart = WC()->cart;
		if ( $cart->is_empty() ) {
			return false;
		}
		if ( '' !== $rule['min_subtotal'] && (float) $cart->get_subtotal() + ( $cart->display_prices_including_tax() ? (float) $cart->get_subtotal_tax() : 0 ) < (float) $rule['min_subtotal'] ) {
			return false;
		}
		if ( ! empty( $rule['products'] ) ) {
			$in_cart = array();
			foreach ( $cart->get_cart() as $item ) {
				$in_cart[] = (int) $item['product_id'];
				$in_cart[] = (int) $item['variation_id'];
			}
			if ( ! array_intersect( $rule['products'], $in_cart ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Coupon passes WooCommerce's checks for the current cart (no notices added).
	 *
	 * @param WC_Coupon $coupon Coupon.
	 * @return bool
	 */
	private static function is_valid( $coupon ) {
		$discounts = new WC_Discounts( WC()->cart );
		return true === $discounts->is_coupon_valid( $coupon );
	}

	/**
	 * An applied individual-use coupon does not allow this coupon next to it (WooCommerce's own rule).
	 *
	 * @param WC_Coupon $coupon Coupon to add.
	 * @return bool
	 */
	private static function blocked_by_applied( $coupon ) {
		$applied = WC()->cart->get_applied_coupons();
		foreach ( $applied as $code ) {
			$other = new WC_Coupon( $code );
			/** This filter is documented in woocommerce/includes/class-wc-cart.php */
			if ( $other->get_individual_use() && false === apply_filters( 'woocommerce_apply_with_individual_use_coupon', false, $coupon, $other, $applied ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * A rule coupon can be added without an error and without removing coupons already in the cart.
	 *
	 * @param WC_Coupon $coupon Coupon to add.
	 * @return bool
	 */
	private static function can_combine( $coupon ) {
		$applied = WC()->cart->get_applied_coupons();
		if ( $coupon->get_individual_use() ) {
			/** This filter is documented in woocommerce/includes/class-wc-cart.php */
			$keep = (array) apply_filters( 'woocommerce_apply_individual_use_coupon', array(), $coupon, $applied );
			if ( array_diff( $applied, $keep ) ) {
				return false;
			}
		}
		return ! self::blocked_by_applied( $coupon );
	}

	/**
	 * Apply a coupon with WooCommerce's own notice.
	 *
	 * @param string $code Coupon code.
	 * @return bool
	 */
	private static function apply( $code ) {
		$was           = self::$running;
		self::$running = true;
		$ok            = WC()->cart->apply_coupon( $code );
		self::$running = $was;
		return (bool) $ok;
	}
}
