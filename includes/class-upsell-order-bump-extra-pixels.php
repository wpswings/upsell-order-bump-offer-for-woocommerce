<?php
/**
 * TikTok, Pinterest and Snapchat pixels (next to the existing Google Analytics and Facebook Pixel).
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
 * Base code (page view) and purchase events for TikTok, Pinterest and Snapchat.
 *
 * Purchases follow the same rules as the Facebook Pixel integration: when the payment gateway
 * secures the parent order before the upsell offers, the parent order is sent on the first offer
 * page and the thank-you page then only sends the accepted upsell items.
 *
 * Kept in its own option: the GA / FB settings forms rewrite wps_upsell_analytics_configuration
 * with only their own keys.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Extra_Pixels {

	/**
	 * Option and order meta keys.
	 *
	 * @var string
	 */
	const OPTION       = 'wps_ubo_extra_pixels';
	const META_PARENT  = '_wps_ubo_px_parent_tracked';
	const META_TRACKED = '_wps_ubo_px_tracked';
	const HANDLE       = 'wps-ubo-extra-pixels';

	/**
	 * Platforms: slug => label.
	 *
	 * @return array
	 */
	public static function platforms() {
		return array(
			'tiktok'    => __( 'TikTok Pixel', 'upsell-order-bump-offer-for-woocommerce' ),
			'pinterest' => __( 'Pinterest Tag', 'upsell-order-bump-offer-for-woocommerce' ),
			'snapchat'  => __( 'Snapchat Pixel', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * Saved settings.
	 *
	 * @return array slug => array{pixel_id:string,base:string,purchase:string}
	 */
	public static function get_settings() {
		$saved = get_option( self::OPTION, array() );
		return self::sanitize_settings( is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Sanitize raw settings.
	 *
	 * @param array $raw Raw values keyed by platform.
	 * @return array
	 */
	public static function sanitize_settings( $raw ) {
		$out = array();
		foreach ( array_keys( self::platforms() ) as $slug ) {
			$row          = isset( $raw[ $slug ] ) && is_array( $raw[ $slug ] ) ? $raw[ $slug ] : array();
			$out[ $slug ] = array(
				'pixel_id' => isset( $row['pixel_id'] ) ? self::sanitize_id( $slug, $row['pixel_id'] ) : '',
				'base'     => isset( $row['base'] ) && 'yes' === $row['base'] ? 'yes' : 'no',
				'purchase' => isset( $row['purchase'] ) && 'yes' === $row['purchase'] ? 'yes' : 'no',
			);
		}
		return $out;
	}

	/**
	 * Keep only the characters each platform uses in its ids.
	 *
	 * @param string $slug Platform.
	 * @param string $id   Raw id.
	 * @return string
	 */
	public static function sanitize_id( $slug, $id ) {
		$id = trim( (string) $id );
		switch ( $slug ) {
			case 'pinterest':
				return preg_replace( '/\D/', '', $id ); // Numeric tag id.
			case 'snapchat':
				return strtolower( preg_replace( '/[^A-Za-z0-9\-]/', '', $id ) ); // UUID.
			default:
				return strtoupper( preg_replace( '/[^A-Za-z0-9]/', '', $id ) ); // TikTok: alphanumeric.
		}
	}

	/**
	 * Platforms with base code on.
	 *
	 * @return array slug => settings
	 */
	public static function active() {
		return array_filter(
			self::get_settings(),
			static function ( $row ) {
				return 'yes' === $row['base'] && '' !== $row['pixel_id'];
			}
		);
	}

	/**
	 * Platforms with base code and purchase event on.
	 *
	 * @return array
	 */
	public static function purchase_active() {
		return array_filter(
			self::active(),
			static function ( $row ) {
				return 'yes' === $row['purchase'];
			}
		);
	}

	/**
	 * Action: wp_head - base codes with a page view.
	 *
	 * @return void
	 */
	public static function print_base_codes() {
		$active = self::active();
		if ( ! $active || is_admin() ) {
			return;
		}
		foreach ( $active as $slug => $row ) {
			echo "\n<!-- " . esc_html( self::platforms()[ $slug ] ) . " (Upsell Funnel Builder) -->\n";
			echo '<script>' . self::base_js( $slug, $row['pixel_id'] ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from a sanitized id with wp_json_encode().
		}
	}

	/**
	 * Base code JavaScript for a platform.
	 *
	 * @param string $slug Platform.
	 * @param string $id   Pixel id (sanitized).
	 * @return string
	 */
	public static function base_js( $slug, $id ) {
		$id_js = wp_json_encode( $id );
		switch ( $slug ) {
			case 'tiktok':
				return '!function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=d.createElement("script");o.type="text/javascript",o.async=!0,o.src=r+"?sdkid="+e+"&lib="+t;var a=d.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};ttq.load(' . $id_js . ');ttq.page();}(window,document,"ttq");';
			case 'pinterest':
				return '!function(e){if(!window.pintrk){window.pintrk=function(){window.pintrk.queue.push(Array.prototype.slice.call(arguments))};var n=window.pintrk;n.queue=[],n.version="3.0";var t=document.createElement("script");t.async=!0,t.src=e;var r=document.getElementsByTagName("script")[0];r.parentNode.insertBefore(t,r)}}("https://s.pinimg.com/ct/core.js");pintrk("load",' . $id_js . ');pintrk("page");';
			case 'snapchat':
				return '(function(e,t,n){if(e.snaptr)return;var a=e.snaptr=function(){a.handleRequest?a.handleRequest.apply(a,arguments):a.queue.push(arguments)};a.queue=[];var s="script";var r=t.createElement(s);r.async=!0;r.src=n;var u=t.getElementsByTagName(s)[0];u.parentNode.insertBefore(r,u);})(window,document,"https://sc-static.net/scevent.min.js");snaptr("init",' . $id_js . ');snaptr("track","PAGE_VIEW");';
		}
		return '';
	}

	/**
	 * Purchase data for an order.
	 *
	 * @param WC_Order $order       Order.
	 * @param bool     $upsell_only Only items bought from upsell offers.
	 * @param float    $value       Value to send.
	 * @return array{order_id:string,value:float,currency:string,items:array} The order id of an upsell
	 *         purchase ends with "_upsell": the parent order was sent with the plain one, and platforms
	 *         drop a second purchase with the same id.
	 */
	public static function purchase_data( $order, $upsell_only, $value ) {
		$items = array();
		foreach ( $order->get_items() as $item ) {
			if ( $upsell_only && empty( $item->get_meta( 'is_upsell_purchase' ) ) ) {
				continue;
			}
			$qty     = max( 1, (int) $item->get_quantity() );
			$items[] = array(
				'id'       => (string) ( $item->get_variation_id() ? $item->get_variation_id() : $item->get_product_id() ),
				'name'     => $item->get_name(),
				'quantity' => $qty,
				'price'    => round( (float) $order->get_item_total( $item, true ), wc_get_price_decimals() ),
			);
		}
		return array(
			'order_id' => $order->get_order_number() . ( $upsell_only ? '_upsell' : '' ),
			'value'    => round( (float) $value, wc_get_price_decimals() ),
			'currency' => $order->get_currency(),
			'items'    => $items,
		);
	}

	/**
	 * Purchase event JavaScript for one platform.
	 *
	 * @param string $slug Platform.
	 * @param array  $data Result of purchase_data().
	 * @return string
	 */
	public static function purchase_js( $slug, $data ) {
		$quantity = array_sum( wp_list_pluck( $data['items'], 'quantity' ) );
		switch ( $slug ) {
			case 'tiktok':
				$params = array(
					'contents' => array_map(
						static function ( $item ) {
							return array(
								'content_id'   => $item['id'],
								'content_type' => 'product',
								'content_name' => $item['name'],
								'quantity'     => $item['quantity'],
								'price'        => $item['price'],
							);
						},
						$data['items']
					),
					'value'    => $data['value'],
					'currency' => $data['currency'],
				);
				return 'if(window.ttq){ttq.track("CompletePayment",' . wp_json_encode( $params ) . ',' . wp_json_encode( array( 'event_id' => 'order_' . $data['order_id'] ) ) . ');}';
			case 'pinterest':
				$params = array(
					'value'          => $data['value'],
					'order_quantity' => $quantity,
					'currency'       => $data['currency'],
					'order_id'       => $data['order_id'],
					'event_id'       => 'order_' . $data['order_id'],
					'line_items'     => array_map(
						static function ( $item ) {
							return array(
								'product_id'       => $item['id'],
								'product_name'     => $item['name'],
								'product_quantity' => $item['quantity'],
								'product_price'    => $item['price'],
							);
						},
						$data['items']
					),
				);
				return 'if(window.pintrk){pintrk("track","checkout",' . wp_json_encode( $params ) . ');}';
			case 'snapchat':
				$params = array(
					'price'          => $data['value'],
					'currency'       => $data['currency'],
					'transaction_id' => $data['order_id'],
					'item_ids'       => wp_list_pluck( $data['items'], 'id' ),
					'number_items'   => $quantity,
				);
				return 'if(window.snaptr){snaptr("track","PURCHASE",' . wp_json_encode( $params ) . ');}';
		}
		return '';
	}

	/**
	 * Print purchase events for all active platforms.
	 *
	 * @param array $data Purchase data.
	 * @return void
	 */
	private static function enqueue_purchase( $data ) {
		$js = '';
		foreach ( array_keys( self::purchase_active() ) as $slug ) {
			$js .= self::purchase_js( $slug, $data );
		}
		if ( '' === $js ) {
			return;
		}
		// Printed in the footer, after the base codes printed in wp_head.
		if ( ! wp_script_is( self::HANDLE, 'registered' ) ) {
			wp_register_script( self::HANDLE, false, array(), '3.2.0', true );
		}
		wp_enqueue_script( self::HANDLE );
		wp_add_inline_script( self::HANDLE, $js );
	}

	/**
	 * Action: wp_head (late) - parent order on the first upsell offer page, for gateways
	 * that secure the parent order before the offers.
	 *
	 * @return void
	 */
	public static function track_parent_order() {
		if ( ! self::purchase_active() ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Order key from the offer link, checked below.
		$order_key = isset( $_GET['ocuf_ok'] ) ? sanitize_text_field( wp_unslash( $_GET['ocuf_ok'] ) ) : '';
		$order_id  = $order_key ? wc_get_order_id_by_order_key( $order_key ) : 0;
		$order     = $order_id ? wc_get_order( $order_id ) : false;
		if ( ! $order || ! $order->get_meta( 'wps_upsell_order_started' ) || $order->get_meta( self::META_PARENT ) || $order->get_meta( self::META_TRACKED ) ) {
			return;
		}
		if ( ! function_exists( 'wps_upsell_lite_payment_gateways_with_parent_secured_funnel_builder' ) || ! in_array( $order->get_payment_method(), wps_upsell_lite_payment_gateways_with_parent_secured_funnel_builder(), true ) ) {
			return;
		}
		$total = (float) $order->get_total();
		self::enqueue_purchase( self::purchase_data( $order, false, $total ) );
		$order->update_meta_data( self::META_PARENT, array( 'order_total' => $total ) );
		$order->save();
	}

	/**
	 * Action: woocommerce_thankyou - purchase (or only the accepted upsells when the parent was sent already).
	 *
	 * @param int $order_id Order id.
	 * @return void
	 */
	public static function track_thankyou( $order_id ) {
		if ( ! $order_id || ! self::purchase_active() ) {
			return;
		}
		$order = wc_get_order( $order_id );
		if ( ! $order || $order->get_meta( self::META_TRACKED ) || $order->has_status( array( 'failed', 'cancelled' ) ) ) {
			return;
		}
		$parent = $order->get_meta( self::META_PARENT );
		if ( is_array( $parent ) ) {
			$data = self::purchase_data( $order, true, (float) $order->get_total() - (float) ( $parent['order_total'] ?? 0 ) );
			if ( $data['items'] ) {
				self::enqueue_purchase( $data );
			}
		} else {
			self::enqueue_purchase( self::purchase_data( $order, false, (float) $order->get_total() ) );
		}
		$order->update_meta_data( self::META_TRACKED, 1 );
		$order->save();
	}
}
