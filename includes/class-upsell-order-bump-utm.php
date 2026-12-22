<?php
/**
 * UTM tracking for visibility / routing conditions.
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
 * Remembers the visitor's last utm_source / utm_medium / utm_campaign (30-day cookie) so the
 * Visibility Conditions of order bumps and upsell funnels can route on them ("UTM Source is
 * facebook"), and stores them on the order.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Utm {

	/**
	 * Cookie name.
	 *
	 * @var string
	 */
	const COOKIE = 'wps_ubo_utm';

	/**
	 * Tracked parameters.
	 *
	 * @var string[]
	 */
	const KEYS = array( 'source', 'medium', 'campaign' );

	/**
	 * Values seen in this request (the cookie is only readable on the next one).
	 *
	 * @var array|null
	 */
	private static $current = null;

	/**
	 * Clean one value: lowercase, letters and digits of any language, safe characters, 100 chars.
	 *
	 * @param mixed $value Value.
	 * @return string
	 */
	public static function clean( $value ) {
		$value = trim( sanitize_text_field( (string) $value ) );
		$value = function_exists( 'mb_strtolower' ) ? mb_strtolower( $value, 'UTF-8' ) : strtolower( $value );
		$value = preg_replace( '/[^\p{L}\p{M}\p{N} _.\-+\/]/u', '', $value );
		return trim( mb_substr( (string) $value, 0, 100, 'UTF-8' ) );
	}

	/**
	 * UTM values from a query (only the tracked, non-empty ones).
	 *
	 * @param array $query Query args.
	 * @return array
	 */
	public static function from_query( $query ) {
		$out = array();
		foreach ( self::KEYS as $key ) {
			if ( isset( $query[ 'utm_' . $key ] ) && is_scalar( $query[ 'utm_' . $key ] ) ) {
				$value = self::clean( wp_unslash( $query[ 'utm_' . $key ] ) );
				if ( '' !== $value ) {
					$out[ $key ] = $value;
				}
			}
		}
		return $out;
	}

	/**
	 * All remembered values.
	 *
	 * @return array
	 */
	public static function all() {
		if ( null !== self::$current ) {
			return self::$current;
		}
		$out = array();
		if ( isset( $_COOKIE[ self::COOKIE ] ) ) {
			$data = json_decode( sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE ] ) ), true );
			foreach ( self::KEYS as $key ) {
				if ( is_array( $data ) && isset( $data[ $key ] ) && is_scalar( $data[ $key ] ) && '' !== self::clean( $data[ $key ] ) ) {
					$out[ $key ] = self::clean( $data[ $key ] );
				}
			}
		}
		return $out;
	}

	/**
	 * One remembered value ('' when none).
	 *
	 * @param string $key source|medium|campaign.
	 * @return string
	 */
	public static function get( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ] : '';
	}

	/**
	 * Rule values entered as a comma separated list ("facebook, instagram").
	 *
	 * @param array|string $values Values.
	 * @return string[]
	 */
	public static function split_values( $values ) {
		$out = array();
		foreach ( (array) $values as $value ) {
			foreach ( explode( ',', (string) $value ) as $part ) {
				$part = self::clean( $part );
				if ( '' !== $part ) {
					$out[] = $part;
				}
			}
		}
		return array_values( array_unique( $out ) );
	}

	/**
	 * Forget the per-request values (tests).
	 *
	 * @return void
	 */
	public static function reset() {
		self::$current = null;
	}

	/**
	 * Action: template_redirect - remember UTM parameters of the landing URL (last touch:
	 * a visit with UTM parameters replaces the previous ones).
	 *
	 * @return void
	 */
	public function capture() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only marketing parameters.
		$utm = self::from_query( $_GET );
		if ( ! $utm ) {
			return;
		}
		/**
		 * Filter the UTM values remembered for the visitor.
		 *
		 * @since 3.2.0
		 * @param array $utm [ source, medium, campaign ].
		 */
		$utm           = (array) apply_filters( 'wps_ubo_utm_capture', $utm );
		self::$current = $utm;
		if ( ! headers_sent() ) {
			setcookie( self::COOKIE, wp_json_encode( $utm ), time() + 30 * DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		}
	}

	/**
	 * Action: woocommerce_checkout_create_order / woocommerce_store_api_checkout_update_order_meta
	 * - keep the UTM values on the order.
	 *
	 * @param WC_Order $order Order.
	 * @return void
	 */
	public function save_to_order( $order ) {
		if ( ! $order instanceof WC_Order ) {
			return;
		}
		foreach ( self::all() as $key => $value ) {
			$order->update_meta_data( '_wps_ubo_utm_' . $key, $value );
		}
	}
}
