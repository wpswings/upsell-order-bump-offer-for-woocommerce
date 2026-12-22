<?php
/**
 * Dashboard metrics: revenue per visitor, take rate and AOV lift.
 *
 * Visitor counts are kept as one counter per day (no IP, no user id, no per-visitor rows):
 * a browser is counted once per day, flagged by a date-only cookie. Every other metric is
 * computed from WooCommerce orders through wc_get_orders(), so it works with both the
 * posts and HPOS order tables.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dashboard metrics.
 */
class Upsell_Order_Bump_Metrics {

	/**
	 * Schema version.
	 *
	 * @var string
	 */
	const DB_VERSION = '1.0.0';

	/**
	 * Option holding the installed schema version.
	 *
	 * @var string
	 */
	const DB_VERSION_OPTION = 'wps_ubo_metrics_db_version';

	/**
	 * Option holding the date visitor tracking started (Y-m-d, site time).
	 *
	 * @var string
	 */
	const SINCE_OPTION = 'wps_ubo_metrics_since';

	/**
	 * Cookie flagging a browser already counted today. Holds only the date.
	 *
	 * @var string
	 */
	const VISITOR_COOKIE = 'wps_ubo_vday';

	/**
	 * Cookie / session key flagging a browser already counted as an offer visitor today.
	 *
	 * @var string
	 */
	const OFFER_KEY = 'wps_ubo_ovday';

	/**
	 * Session key collecting the order bump ids shown to the customer before checkout.
	 *
	 * @var string
	 */
	const SHOWN_SESSION = 'wps_ubo_metrics_shown_bumps';

	/**
	 * Order meta: order bump ids that were shown before this order was placed.
	 *
	 * @var string
	 */
	const ORDER_SHOWN_META = '_wps_ubo_bump_shown';

	/**
	 * Counter names.
	 */
	const METRIC_VISITORS       = 'visitors';
	const METRIC_OFFER_VISITORS = 'offer_visitors';

	/**
	 * Report range presets (days).
	 *
	 * @var int[]
	 */
	const PRESETS = array( 7, 30, 90 );

	/**
	 * Table name.
	 *
	 * @return string
	 */
	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'wps_ubo_daily_stats';
	}

	/**
	 * Create / upgrade the counters table.
	 *
	 * @return void
	 */
	public static function install() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table           = self::table();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table} (
			stat_day date NOT NULL DEFAULT '1970-01-01',
			metric varchar(32) NOT NULL DEFAULT '',
			value bigint(20) unsigned NOT NULL DEFAULT 0,
			PRIMARY KEY  (stat_day,metric)
		) {$charset_collate};";

		dbDelta( $sql );

		update_option( self::DB_VERSION_OPTION, self::DB_VERSION, false );

		if ( ! get_option( self::SINCE_OPTION ) ) {
			add_option( self::SINCE_OPTION, self::today(), '', false );
		}
	}

	/**
	 * Install when the stored schema version is outdated (plugin updated without re-activation).
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		if ( wp_doing_ajax() ) {
			return;
		}
		if ( self::DB_VERSION !== get_option( self::DB_VERSION_OPTION ) ) {
			self::install();
		}
	}

	/**
	 * Drop the counters table and options (plugin uninstall with "delete all data").
	 *
	 * @return void
	 */
	public static function uninstall() {
		global $wpdb;
		$table = self::table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.SchemaChange
		$wpdb->query( "DROP TABLE IF EXISTS {$table}" );
		delete_option( self::DB_VERSION_OPTION );
		delete_option( self::SINCE_OPTION );
		delete_option( 'wps_ubo_metrics_cache_salt' );
	}

	/**
	 * Whether the counters table is installed.
	 *
	 * @return bool
	 */
	public static function is_installed() {
		return self::DB_VERSION === get_option( self::DB_VERSION_OPTION );
	}

	/**
	 * Today in site time (Y-m-d).
	 *
	 * @return string
	 */
	public static function today() {
		return wp_date( 'Y-m-d' );
	}

	/**
	 * Atomically add to a daily counter.
	 *
	 * @param string $metric Counter name.
	 * @param int    $by     Amount.
	 * @param string $day    Day (Y-m-d, site time); today when empty.
	 * @return bool
	 */
	public static function increment( $metric, $by = 1, $day = '' ) {
		global $wpdb;

		if ( ! self::is_installed() ) {
			return false;
		}

		$day    = $day ? $day : self::today();
		$metric = substr( sanitize_key( $metric ), 0, 32 );
		$by     = max( 1, (int) $by );
		$table  = self::table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$done = $wpdb->query( $wpdb->prepare( "INSERT INTO {$table} (stat_day, metric, value) VALUES (%s, %s, %d) ON DUPLICATE KEY UPDATE value = value + VALUES(value)", $day, $metric, $by ) );

		return false !== $done;
	}

	/**
	 * Sum of a counter over a day range (inclusive).
	 *
	 * @param string $metric Counter name.
	 * @param string $from   Y-m-d.
	 * @param string $to     Y-m-d.
	 * @return int
	 */
	public static function counter_total( $metric, $from, $to ) {
		global $wpdb;

		if ( ! self::is_installed() ) {
			return 0;
		}

		$table = self::table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(value),0) FROM {$table} WHERE metric = %s AND stat_day BETWEEN %s AND %s", $metric, $from, $to ) );
	}

	/*
	|--------------------------------------------------------------------------
	| Front-end counting
	|--------------------------------------------------------------------------
	*/

	/**
	 * Whether this request should be counted as a visit.
	 *
	 * @return bool
	 */
	public static function is_countable_request() {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return false;
		}
		if ( function_exists( 'is_feed' ) && ( is_feed() || is_robots() || is_trackback() || is_preview() || is_404() ) ) {
			return false;
		}
		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
		if ( 'GET' !== $method ) {
			return false;
		}
		// Store staff browsing their own shop would inflate the visitor count.
		if ( current_user_can( 'manage_woocommerce' ) ) {
			return false;
		}
		$agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		if ( '' === $agent || preg_match( '/bot|crawl|spider|slurp|fetch|preview|monitor|headless|lighthouse|pingdom|uptime|curl|wget|python|scrapy|httpclient|facebookexternalhit/i', $agent ) ) {
			return false;
		}

		/**
		 * Filter whether the current front-end request counts as a visit.
		 *
		 * @param bool $count Count it.
		 */
		return (bool) apply_filters( 'wps_ubo_metrics_count_visitor', true );
	}

	/**
	 * Seconds left until the end of today in site time (cookie lifetime).
	 *
	 * @return int
	 */
	private static function seconds_to_midnight() {
		$now      = new DateTimeImmutable( 'now', wp_timezone() );
		$midnight = $now->setTime( 23, 59, 59 );
		return max( 60, $midnight->getTimestamp() - $now->getTimestamp() + 1 );
	}

	/**
	 * Set a date-only cookie that expires at the end of today.
	 *
	 * @param string $name Cookie name.
	 * @return void
	 */
	private static function set_day_cookie( $name ) {
		$today = self::today();
		$_COOKIE[ $name ] = $today;
		if ( headers_sent() ) {
			return;
		}
		setcookie( $name, $today, time() + self::seconds_to_midnight(), COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	}

	/**
	 * Count a unique (per browser, per day) visitor. Hooked on template_redirect.
	 *
	 * @return void
	 */
	public static function track_visit() {
		if ( ! self::is_installed() || ! self::is_countable_request() ) {
			return;
		}

		$today = self::today();
		$seen  = isset( $_COOKIE[ self::VISITOR_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ self::VISITOR_COOKIE ] ) ) : '';

		if ( $seen !== $today ) {
			self::increment( self::METRIC_VISITORS );
			self::set_day_cookie( self::VISITOR_COOKIE );
		}

		// Landing on a one click upsell offer page: this visitor saw an offer.
		if ( isset( $_GET['ocuf_ns'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			self::mark_offer_visitor();
		}
	}

	/**
	 * Count this browser once per day as a visitor who saw an offer.
	 *
	 * Uses the WooCommerce session when there is one (offers render inside the checkout,
	 * often after headers are sent), and the cookie otherwise.
	 *
	 * @return void
	 */
	public static function mark_offer_visitor() {
		if ( ! self::is_installed() || current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$today   = self::today();
		$session = ( function_exists( 'WC' ) && WC()->session ) ? WC()->session : null;
		$seen    = $session ? (string) $session->get( self::OFFER_KEY ) : '';

		if ( '' === $seen && isset( $_COOKIE[ self::OFFER_KEY ] ) ) {
			$seen = sanitize_text_field( wp_unslash( $_COOKIE[ self::OFFER_KEY ] ) );
		}
		if ( $seen === $today ) {
			return;
		}

		self::increment( self::METRIC_OFFER_VISITORS );

		if ( $session ) {
			$session->set( self::OFFER_KEY, $today );
		}
		self::set_day_cookie( self::OFFER_KEY );
	}

	/**
	 * Order bumps were rendered for the customer. Hooked on wps_ubo_bump_offers_shown.
	 *
	 * @param array $bump_ids Bump ids shown.
	 * @return void
	 */
	public static function bumps_shown( $bump_ids ) {
		$bump_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $bump_ids ) ) ) );
		if ( empty( $bump_ids ) ) {
			return;
		}

		self::mark_offer_visitor();

		if ( function_exists( 'WC' ) && WC()->session ) {
			$shown = (array) WC()->session->get( self::SHOWN_SESSION, array() );
			WC()->session->set( self::SHOWN_SESSION, array_values( array_unique( array_merge( array_map( 'absint', $shown ), $bump_ids ) ) ) );
		}
	}

	/**
	 * Store the bumps shown before checkout on the new order (classic and block checkout).
	 *
	 * @param WC_Order $order Order being created.
	 * @return void
	 */
	public static function stamp_order( $order ) {
		if ( ! $order instanceof WC_Order || ! function_exists( 'WC' ) || ! WC()->session ) {
			return;
		}
		$shown = array_values( array_filter( array_map( 'absint', (array) WC()->session->get( self::SHOWN_SESSION, array() ) ) ) );
		if ( empty( $shown ) ) {
			return;
		}
		$order->update_meta_data( self::ORDER_SHOWN_META, $shown );
		WC()->session->__unset( self::SHOWN_SESSION );
	}

	/**
	 * Same as stamp_order(), for the Store API (block checkout) which saves the order itself.
	 *
	 * @param WC_Order $order Order.
	 * @return void
	 */
	public static function stamp_order_store_api( $order ) {
		self::stamp_order( $order );
	}

	/*
	|--------------------------------------------------------------------------
	| Report
	|--------------------------------------------------------------------------
	*/

	/**
	 * Resolve the requested range into Y-m-d bounds (site time).
	 *
	 * @param string $range Preset days ('7','30','90') or 'custom'.
	 * @param string $from  Custom start (Y-m-d).
	 * @param string $to    Custom end (Y-m-d).
	 * @return array { range, from, to, days }
	 */
	public static function resolve_range( $range, $from = '', $to = '' ) {
		$tz    = wp_timezone();
		$today = new DateTimeImmutable( 'today', $tz );

		if ( 'custom' === $range ) {
			$f = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $from, $tz );
			$t = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $to, $tz );
			if ( $f && $t && $f->format( 'Y-m-d' ) === $from && $t->format( 'Y-m-d' ) === $to ) {
				if ( $f > $t ) {
					list( $f, $t ) = array( $t, $f );
				}
				if ( $t > $today ) {
					$t = $today;
				}
				if ( $f > $t ) {
					$f = $t;
				}
				// Keep the report bounded: at most two years.
				if ( (int) $f->diff( $t )->days > 730 ) {
					$f = $t->modify( '-730 days' );
				}
				return array(
					'range' => 'custom',
					'from'  => $f->format( 'Y-m-d' ),
					'to'    => $t->format( 'Y-m-d' ),
					'days'  => (int) $f->diff( $t )->days + 1,
				);
			}
			$range = '30';
		}

		$days = in_array( (int) $range, self::PRESETS, true ) ? (int) $range : 30;

		return array(
			'range' => (string) $days,
			'from'  => $today->modify( '-' . ( $days - 1 ) . ' days' )->format( 'Y-m-d' ),
			'to'    => $today->format( 'Y-m-d' ),
			'days'  => $days,
		);
	}

	/**
	 * Whether an order line item is an accepted order bump / upsell offer.
	 *
	 * @param WC_Order_Item $item Item.
	 * @param string        $key  Meta key.
	 * @return bool
	 */
	private static function item_flag( $item, $key ) {
		$flag = $item->get_meta( $key, true );
		return 'true' === $flag || '1' === (string) $flag || true === $flag;
	}

	/**
	 * Find which order bump an accepted bump item came from when the item does not carry the bump id
	 * (some add-to-cart paths only store the is_order_bump_purchase flag): the shown bump whose offer
	 * product is this item's product, else the only bump shown.
	 *
	 * @param WC_Order_Item_Product $item        Item.
	 * @param int[]                 $shown       Bump ids shown before the order.
	 * @param array                 $bump_offers Bump id => offer product id.
	 * @return int Bump id or 0.
	 */
	private static function match_bump( $item, $shown, $bump_offers ) {
		$product_ids = array_filter( array( (int) $item->get_product_id(), (int) $item->get_variation_id() ) );
		foreach ( $shown as $bid ) {
			if ( ! empty( $bump_offers[ $bid ] ) && in_array( (int) $bump_offers[ $bid ], $product_ids, true ) ) {
				return (int) $bid;
			}
		}
		return 1 === count( $shown ) ? (int) $shown[0] : 0;
	}

	/**
	 * Compute the metrics for a range.
	 *
	 * @param string $from Y-m-d (site time).
	 * @param string $to   Y-m-d (site time).
	 * @return array
	 */
	public static function compute( $from, $to ) {
		$tz       = wp_timezone();
		$start    = new DateTimeImmutable( $from . ' 00:00:00', $tz );
		$end      = new DateTimeImmutable( $to . ' 23:59:59', $tz );
		$statuses = function_exists( 'wc_get_is_paid_statuses' ) ? wc_get_is_paid_statuses() : array( 'processing', 'completed' );

		/**
		 * Filter the order statuses counted by the dashboard metrics.
		 *
		 * @param string[] $statuses Status slugs without the wc- prefix.
		 */
		$statuses = (array) apply_filters( 'wps_ubo_metrics_order_statuses', $statuses );

		/**
		 * Filter the maximum number of orders read for one report.
		 *
		 * @param int $max Orders.
		 */
		$max_orders = max( 100, (int) apply_filters( 'wps_ubo_metrics_max_orders', 20000 ) );

		$bump_names   = array();
		$bump_offers  = array();
		foreach ( (array) get_option( 'wps_ubo_bump_list', array() ) as $id => $bump ) {
			$bump_names[ (int) $id ]  = ! empty( $bump['wps_upsell_bump_name'] ) ? (string) $bump['wps_upsell_bump_name'] : sprintf( 'Bump #%d', $id );
			$bump_offers[ (int) $id ] = isset( $bump['wps_upsell_bump_products_in_offer'] ) ? absint( $bump['wps_upsell_bump_products_in_offer'] ) : 0;
		}

		$m = array(
			'from'                => $from,
			'to'                  => $to,
			'orders'              => 0,
			'revenue'             => 0.0,
			'offer_orders'        => 0,
			'offer_orders_rev'    => 0.0,
			'plain_orders'        => 0,
			'plain_orders_rev'    => 0.0,
			'bump_revenue'        => 0.0,
			'upsell_revenue'      => 0.0,
			'bump_shown_orders'   => 0,
			'bump_taken_orders'   => 0,
			'upsell_shown_orders' => 0,
			'upsell_taken_orders' => 0,
			'per_bump'            => array(),
			'truncated'           => false,
		);

		$page     = 1;
		$per_page = 200;
		$read     = 0;

		do {
			$orders = wc_get_orders(
				array(
					'type'         => 'shop_order',
					'status'       => $statuses,
					'date_created' => $start->getTimestamp() . '...' . $end->getTimestamp(),
					'limit'        => $per_page,
					'paged'        => $page,
					'orderby'      => 'ID',
					'order'        => 'ASC',
				)
			);

			foreach ( $orders as $order ) {
				if ( ! $order instanceof WC_Order ) {
					continue;
				}
				++$read;

				$total = (float) $order->get_total() - (float) $order->get_total_refunded();

				$bump_rev   = 0.0;
				$upsell_rev = 0.0;
				$taken      = array();
				$has_bump   = false;
				$has_upsell = false;

				$shown = array_values( array_filter( array_map( 'absint', (array) $order->get_meta( self::ORDER_SHOWN_META, true ) ) ) );

				foreach ( $order->get_items( 'line_item' ) as $item ) {
					// Net of refunds, like the order revenue.
					$line = (float) $item->get_total() - (float) $order->get_total_refunded_for_item( $item->get_id() );
					if ( self::item_flag( $item, 'is_order_bump_purchase' ) ) {
						$has_bump  = true;
						$bump_rev += $line;
						$bid       = absint( $item->get_meta( 'wps_order_bump_id', true ) );
						if ( ! $bid ) {
							$bid = self::match_bump( $item, $shown, $bump_offers );
						}
						if ( $bid ) {
							$taken[ $bid ] = ( isset( $taken[ $bid ] ) ? $taken[ $bid ] : 0 ) + $line;
						}
					} elseif ( self::item_flag( $item, 'is_upsell_purchase' ) ) {
						$has_upsell  = true;
						$upsell_rev += $line;
					}
				}

				$has_bump = $has_bump || 'true' === (string) $order->get_meta( 'wps_bump_order', true );

				// A bump that was accepted was obviously shown (also covers orders placed before shown-tracking existed).
				$shown = array_values( array_unique( array_filter( array_merge( $shown, array_keys( $taken ) ) ) ) );

				$upsell_started = 'true' === (string) $order->get_meta( 'wps_upsell_order_started', true ) || $has_upsell;

				++$m['orders'];
				$m['revenue']        += $total;
				$m['bump_revenue']   += $bump_rev;
				$m['upsell_revenue'] += $upsell_rev;

				if ( $has_bump || $has_upsell ) {
					++$m['offer_orders'];
					$m['offer_orders_rev'] += $total;
				} else {
					++$m['plain_orders'];
					$m['plain_orders_rev'] += $total;
				}

				if ( ! empty( $shown ) || $has_bump ) {
					++$m['bump_shown_orders'];
					if ( $has_bump ) {
						++$m['bump_taken_orders'];
					}
				}
				if ( $upsell_started ) {
					++$m['upsell_shown_orders'];
					if ( $has_upsell ) {
						++$m['upsell_taken_orders'];
					}
				}

				foreach ( $shown as $bid ) {
					if ( ! isset( $m['per_bump'][ $bid ] ) ) {
						$m['per_bump'][ $bid ] = array(
							'id'      => $bid,
							'name'    => isset( $bump_names[ $bid ] ) ? $bump_names[ $bid ] : sprintf( 'Bump #%d', $bid ),
							'shown'   => 0,
							'taken'   => 0,
							'revenue' => 0.0,
						);
					}
					++$m['per_bump'][ $bid ]['shown'];
					if ( isset( $taken[ $bid ] ) ) {
						++$m['per_bump'][ $bid ]['taken'];
						$m['per_bump'][ $bid ]['revenue'] += $taken[ $bid ];
					}
				}
			}

			if ( $read >= $max_orders && count( $orders ) === $per_page ) {
				$m['truncated'] = true;
				break;
			}
			++$page;
		} while ( count( $orders ) === $per_page );

		$m['visitors']       = self::counter_total( self::METRIC_VISITORS, $from, $to );
		$m['offer_visitors'] = self::counter_total( self::METRIC_OFFER_VISITORS, $from, $to );

		return self::derive( $m );
	}

	/**
	 * Safe ratio.
	 *
	 * @param float $a Numerator.
	 * @param float $b Denominator.
	 * @return float|null Null when the denominator is zero.
	 */
	private static function ratio( $a, $b ) {
		return $b > 0 ? $a / $b : null;
	}

	/**
	 * Add the derived metrics (rates, averages, lift) to raw totals.
	 *
	 * @param array $m Raw totals.
	 * @return array
	 */
	public static function derive( $m ) {
		$offer_rev = $m['bump_revenue'] + $m['upsell_revenue'];

		$m['offer_revenue']       = $offer_rev;
		$m['aov']                 = self::ratio( $m['revenue'], $m['orders'] );
		$m['rpv']                 = self::ratio( $m['revenue'], $m['visitors'] );
		$m['offer_rpv']           = self::ratio( $offer_rev, $m['offer_visitors'] );
		$m['bump_take_rate']      = self::ratio( $m['bump_taken_orders'], $m['bump_shown_orders'] );
		$m['upsell_take_rate']    = self::ratio( $m['upsell_taken_orders'], $m['upsell_shown_orders'] );
		$m['aov_with_offer']      = self::ratio( $m['offer_orders_rev'], $m['offer_orders'] );
		$m['aov_without_offer']   = self::ratio( $m['plain_orders_rev'], $m['plain_orders'] );
		$m['aov_lift']            = ( null !== $m['aov_with_offer'] && null !== $m['aov_without_offer'] ) ? $m['aov_with_offer'] - $m['aov_without_offer'] : null;
		$m['aov_lift_pct']        = ( null !== $m['aov_lift'] && $m['aov_without_offer'] > 0 ) ? $m['aov_lift'] / $m['aov_without_offer'] : null;

		foreach ( $m['per_bump'] as $bid => $row ) {
			$m['per_bump'][ $bid ]['take_rate'] = self::ratio( $row['taken'], $row['shown'] );
		}
		uasort(
			$m['per_bump'],
			static function ( $a, $b ) {
				return $b['shown'] <=> $a['shown'];
			}
		);

		return $m;
	}

	/**
	 * Metrics for a range, cached for a few minutes.
	 *
	 * @param string $from Y-m-d.
	 * @param string $to   Y-m-d.
	 * @param bool   $fresh Skip the cache.
	 * @return array
	 */
	public static function get( $from, $to, $fresh = false ) {
		$key = 'wps_ubo_metrics_' . md5( $from . '|' . $to . '|' . get_option( 'wps_ubo_metrics_cache_salt', '1' ) );
		if ( ! $fresh ) {
			$cached = get_transient( $key );
			if ( is_array( $cached ) ) {
				return $cached;
			}
		}
		$m = self::compute( $from, $to );

		/**
		 * Filter the dashboard metrics cache lifetime in seconds.
		 *
		 * @param int $ttl Seconds.
		 */
		set_transient( $key, $m, (int) apply_filters( 'wps_ubo_metrics_cache_ttl', 10 * MINUTE_IN_SECONDS ) );

		return $m;
	}

	/*
	|--------------------------------------------------------------------------
	| Admin panel
	|--------------------------------------------------------------------------
	*/

	/**
	 * Format a money value.
	 *
	 * @param float|null $v Value.
	 * @return string HTML.
	 */
	private static function money( $v ) {
		return null === $v ? '&mdash;' : wc_price( $v );
	}

	/**
	 * Format a ratio as a percentage.
	 *
	 * @param float|null $v Ratio (0..1).
	 * @return string
	 */
	private static function pct( $v ) {
		return null === $v ? '&mdash;' : esc_html( number_format_i18n( $v * 100, 1 ) . '%' );
	}

	/**
	 * Render the metrics panel on the Order Bump Sales Reports page.
	 *
	 * @return void
	 */
	public static function render_panel() {
		if ( ! current_user_can( 'manage_woocommerce' ) || ! function_exists( 'wc_get_orders' ) ) {
			return;
		}

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only report filters.
		$range = isset( $_GET['wps_range'] ) ? sanitize_key( wp_unslash( $_GET['wps_range'] ) ) : '30';
		$from  = isset( $_GET['wps_from'] ) ? sanitize_text_field( wp_unslash( $_GET['wps_from'] ) ) : '';
		$to    = isset( $_GET['wps_to'] ) ? sanitize_text_field( wp_unslash( $_GET['wps_to'] ) ) : '';
		$fresh = ! empty( $_GET['wps_fresh'] );
		$page  = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'upsell-order-bump-offer-for-woocommerce-pre-reporting';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		$r     = self::resolve_range( $range, $from, $to );
		$m     = self::get( $r['from'], $r['to'], $fresh );
		$since = (string) get_option( self::SINCE_OPTION, '' );

		$labels = array(
			'7'      => __( 'Last 7 days', 'upsell-order-bump-offer-for-woocommerce' ),
			'30'     => __( 'Last 30 days', 'upsell-order-bump-offer-for-woocommerce' ),
			'90'     => __( 'Last 90 days', 'upsell-order-bump-offer-for-woocommerce' ),
			'custom' => __( 'Custom range', 'upsell-order-bump-offer-for-woocommerce' ),
		);

		$cards = array(
			array(
				'label' => __( 'Revenue per visitor', 'upsell-order-bump-offer-for-woocommerce' ),
				'value' => self::money( $m['rpv'] ),
				'note'  => sprintf(
					/* translators: 1: revenue, 2: visitors. */
					__( '%1$s from %2$s unique visitors', 'upsell-order-bump-offer-for-woocommerce' ),
					wp_strip_all_tags( wc_price( $m['revenue'] ) ),
					number_format_i18n( $m['visitors'] )
				),
				'id'    => 'rpv',
			),
			array(
				'label' => __( 'Offer revenue per offer visitor', 'upsell-order-bump-offer-for-woocommerce' ),
				'value' => self::money( $m['offer_rpv'] ),
				'note'  => sprintf(
					/* translators: 1: offer revenue, 2: visitors who saw an offer. */
					__( '%1$s offer revenue, %2$s visitors saw an offer', 'upsell-order-bump-offer-for-woocommerce' ),
					wp_strip_all_tags( wc_price( $m['offer_revenue'] ) ),
					number_format_i18n( $m['offer_visitors'] )
				),
				'id'    => 'offer_rpv',
			),
			array(
				'label' => __( 'Order bump take rate', 'upsell-order-bump-offer-for-woocommerce' ),
				'value' => self::pct( $m['bump_take_rate'] ),
				'note'  => sprintf(
					/* translators: 1: orders with a bump accepted, 2: orders where a bump was shown. */
					__( '%1$s of %2$s orders that were shown a bump', 'upsell-order-bump-offer-for-woocommerce' ),
					number_format_i18n( $m['bump_taken_orders'] ),
					number_format_i18n( $m['bump_shown_orders'] )
				),
				'id'    => 'bump_take_rate',
			),
			array(
				'label' => __( 'Upsell take rate', 'upsell-order-bump-offer-for-woocommerce' ),
				'value' => self::pct( $m['upsell_take_rate'] ),
				'note'  => sprintf(
					/* translators: 1: orders with an upsell accepted, 2: orders that entered an upsell funnel. */
					__( '%1$s of %2$s orders that entered a funnel', 'upsell-order-bump-offer-for-woocommerce' ),
					number_format_i18n( $m['upsell_taken_orders'] ),
					number_format_i18n( $m['upsell_shown_orders'] )
				),
				'id'    => 'upsell_take_rate',
			),
			array(
				'label' => __( 'AOV lift', 'upsell-order-bump-offer-for-woocommerce' ),
				'value' => null === $m['aov_lift'] ? '&mdash;' : wc_price( $m['aov_lift'] ) . ( null === $m['aov_lift_pct'] ? '' : ' <small>(' . esc_html( ( $m['aov_lift_pct'] >= 0 ? '+' : '' ) . number_format_i18n( $m['aov_lift_pct'] * 100, 1 ) . '%' ) . ')</small>' ),
				'note'  => sprintf(
					/* translators: 1: AOV with an accepted offer, 2: AOV without. */
					__( 'AOV %1$s with an accepted offer vs %2$s without', 'upsell-order-bump-offer-for-woocommerce' ),
					null === $m['aov_with_offer'] ? '—' : wp_strip_all_tags( wc_price( $m['aov_with_offer'] ) ),
					null === $m['aov_without_offer'] ? '—' : wp_strip_all_tags( wc_price( $m['aov_without_offer'] ) )
				),
				'id'    => 'aov_lift',
			),
			array(
				'label' => __( 'Average order value', 'upsell-order-bump-offer-for-woocommerce' ),
				'value' => self::money( $m['aov'] ),
				'note'  => sprintf(
					/* translators: %s: number of orders. */
					_n( '%s paid order', '%s paid orders', $m['orders'], 'upsell-order-bump-offer-for-woocommerce' ),
					number_format_i18n( $m['orders'] )
				),
				'id'    => 'aov',
			),
		);
		?>
		<div class="wps-ubo-metrics" id="wps-ubo-metrics">
			<div class="wps-ubo-metrics__head">
				<h2><?php esc_html_e( 'Performance metrics', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
				<form method="get" class="wps-ubo-metrics__range">
					<input type="hidden" name="page" value="<?php echo esc_attr( $page ); ?>" />
					<label class="screen-reader-text" for="wps-ubo-metrics-range"><?php esc_html_e( 'Date range', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
					<select name="wps_range" id="wps-ubo-metrics-range">
						<?php foreach ( $labels as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $r['range'], $value ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
					<span class="wps-ubo-metrics__custom" <?php echo 'custom' === $r['range'] ? '' : 'hidden'; ?>>
						<input type="date" name="wps_from" value="<?php echo esc_attr( $r['from'] ); ?>" max="<?php echo esc_attr( self::today() ); ?>" aria-label="<?php esc_attr_e( 'From', 'upsell-order-bump-offer-for-woocommerce' ); ?>" />
						&ndash;
						<input type="date" name="wps_to" value="<?php echo esc_attr( $r['to'] ); ?>" max="<?php echo esc_attr( self::today() ); ?>" aria-label="<?php esc_attr_e( 'To', 'upsell-order-bump-offer-for-woocommerce' ); ?>" />
					</span>
					<button type="submit" class="button"><?php esc_html_e( 'Apply', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
					<button type="submit" class="button-link" name="wps_fresh" value="1"><?php esc_html_e( 'Recalculate', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
				</form>
			</div>
			<p class="wps-ubo-metrics__period">
				<?php
				printf(
					/* translators: 1: start date, 2: end date. */
					esc_html__( '%1$s to %2$s', 'upsell-order-bump-offer-for-woocommerce' ),
					esc_html( date_i18n( get_option( 'date_format' ), strtotime( $r['from'] ) ) ),
					esc_html( date_i18n( get_option( 'date_format' ), strtotime( $r['to'] ) ) )
				);
				?>
			</p>

			<div class="wps-ubo-metrics__cards">
				<?php foreach ( $cards as $card ) : ?>
					<div class="wps-ubo-metrics__card" data-metric="<?php echo esc_attr( $card['id'] ); ?>">
						<h3><?php echo esc_html( $card['label'] ); ?></h3>
						<p class="wps-ubo-metrics__value"><?php echo wp_kses_post( $card['value'] ); ?></p>
						<p class="wps-ubo-metrics__note"><?php echo esc_html( $card['note'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( $m['truncated'] ) : ?>
				<p class="wps-ubo-metrics__warn"><?php esc_html_e( 'This range has more orders than the report reads at once; choose a shorter range for exact figures.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<?php endif; ?>

			<h3 class="wps-ubo-metrics__subhead"><?php esc_html_e( 'Take rate by order bump', 'upsell-order-bump-offer-for-woocommerce' ); ?></h3>
			<?php if ( empty( $m['per_bump'] ) ) : ?>
				<p class="wps-ubo-metrics__empty"><?php esc_html_e( 'No orders in this range were shown an order bump.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<?php else : ?>
				<table class="widefat striped wps-ubo-metrics__table">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Order bump', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Orders shown', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Orders accepted', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Take rate', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Bump revenue', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $m['per_bump'] as $row ) : ?>
							<tr>
								<td><?php echo esc_html( $row['name'] ); ?></td>
								<td><?php echo esc_html( number_format_i18n( $row['shown'] ) ); ?></td>
								<td><?php echo esc_html( number_format_i18n( $row['taken'] ) ); ?></td>
								<td><?php echo self::pct( $row['take_rate'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in pct(). ?></td>
								<td><?php echo wp_kses_post( wc_price( $row['revenue'] ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>

			<details class="wps-ubo-metrics__help">
				<summary><?php esc_html_e( 'How these are calculated', 'upsell-order-bump-offer-for-woocommerce' ); ?></summary>
				<ul>
					<li><?php esc_html_e( 'Orders: paid orders (processing / completed) created in the range; revenue is the order total minus refunds.', 'upsell-order-bump-offer-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'Revenue per visitor: revenue divided by unique visitors. A browser is counted once per day; store staff, bots and cached pages are not counted. No IP address or personal data is stored.', 'upsell-order-bump-offer-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'Offer revenue per offer visitor: revenue of accepted order bumps and upsell offers divided by unique visitors who saw an order bump or an upsell offer page.', 'upsell-order-bump-offer-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'Order bump take rate: orders with an accepted bump divided by orders that were shown a bump at checkout. Upsell take rate: orders with an accepted upsell divided by orders that entered an upsell funnel.', 'upsell-order-bump-offer-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'AOV lift: average order value of orders with an accepted bump or upsell minus that of orders without one.', 'upsell-order-bump-offer-for-woocommerce' ); ?></li>
				</ul>
				<?php if ( $since ) : ?>
					<p>
						<?php
						printf(
							/* translators: %s: date. */
							esc_html__( 'Visitor counting started on %s; earlier days have no visitor figures.', 'upsell-order-bump-offer-for-woocommerce' ),
							esc_html( date_i18n( get_option( 'date_format' ), strtotime( $since ) ) )
						);
						?>
					</p>
				<?php endif; ?>
			</details>
		</div>
		<script>
			( function () {
				var s = document.getElementById( 'wps-ubo-metrics-range' );
				if ( ! s ) { return; }
				s.addEventListener( 'change', function () {
					var c = document.querySelector( '.wps-ubo-metrics__custom' );
					if ( 'custom' === s.value ) { c.hidden = false; } else { c.hidden = true; s.form.submit(); }
				} );
			} )();
		</script>
		<?php
	}

	/**
	 * Enqueue the panel styles on the Order Bump reports page.
	 *
	 * @param string $hook Admin page hook.
	 * @return void
	 */
	public static function enqueue_assets( $hook ) {
		if ( false === strpos( (string) $hook, 'upsell-order-bump-offer-for-woocommerce-pre-reporting' ) ) {
			return;
		}
		wp_enqueue_style( 'wps-ubo-metrics', plugin_dir_url( __DIR__ ) . 'admin/css/wps-ubo-metrics.css', array(), '3.2.0' );
	}

	/**
	 * Drop cached reports when an order changes so the dashboard stays current.
	 *
	 * @return void
	 */
	public static function bust_cache() {
		update_option( 'wps_ubo_metrics_cache_salt', (string) wp_rand( 1, PHP_INT_MAX ), false );
	}
}
