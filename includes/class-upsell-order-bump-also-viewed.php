<?php
/**
 * "Customers also viewed" widget for single product pages.
 *
 * Co-views are counted anonymously: the browser keeps the products it viewed in this
 * session in a session cookie, and a small beacon ( admin-ajax, so it also runs on
 * cached pages ) adds one co-view for each new product / earlier product pair.
 * Counts are kept per pair and per day; nothing about the visitor is stored.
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
 * Storage, tracking and rendering of the "Customers also viewed" widget.
 */
class Upsell_Order_Bump_Also_Viewed {

	const SETTINGS_OPTION   = 'wps_ubo_also_viewed_settings';
	const DB_VERSION        = '1.0.0';
	const DB_VERSION_OPTION = 'wps_ubo_also_viewed_db_version';
	const CACHE_VER_OPTION  = 'wps_ubo_also_viewed_cache_ver';
	const CRON_HOOK         = 'wps_ubo_also_viewed_cleanup';
	const AJAX_ACTION       = 'wps_ubo_av_track';
	const SHORTCODE         = 'wps_customers_also_viewed';
	const BLOCK             = 'wps-ubo/customers-also-viewed';
	const COOKIE            = 'wps_ubo_av';
	const MAX_RECENT        = 10;
	const MAX_PAIRS         = 5;
	const RATE_LIMIT        = 120;

	/**
	 * Display positions on the single product page: hook + priority.
	 *
	 * @return array
	 */
	public static function positions() {
		return array(
			'after_summary'  => array( 'woocommerce_after_single_product_summary', 5 ),
			'after_tabs'     => array( 'woocommerce_after_single_product_summary', 12 ),
			'before_related' => array( 'woocommerce_after_single_product_summary', 18 ),
			'after_related'  => array( 'woocommerce_after_single_product_summary', 25 ),
			'none'           => array( '', 0 ),
		);
	}

	/**
	 * Position labels.
	 *
	 * @return array
	 */
	public static function position_labels() {
		return array(
			'after_summary'  => __( 'After product summary (before tabs)', 'upsell-order-bump-offer-for-woocommerce' ),
			'after_tabs'     => __( 'After product tabs', 'upsell-order-bump-offer-for-woocommerce' ),
			'before_related' => __( 'Before related products', 'upsell-order-bump-offer-for-woocommerce' ),
			'after_related'  => __( 'After related products', 'upsell-order-bump-offer-for-woocommerce' ),
			'none'           => __( 'Do not add automatically (shortcode / block only)', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'           => 'no',
			'position'          => 'before_related',
			'title'             => __( 'Customers also viewed', 'upsell-order-bump-offer-for-woocommerce' ),
			'count'             => 4,
			'columns'           => 4,
			'hide_out_of_stock' => 'yes',
			'exclude_in_cart'   => 'yes',
			'fallback'          => 'yes',
			'min_views'         => 1,
			'lookback_days'     => 90,
		);
	}

	/**
	 * Saved settings merged with defaults.
	 *
	 * @return array
	 */
	public static function get_settings() {
		$saved = get_option( self::SETTINGS_OPTION, array() );
		return self::sanitize_settings( is_array( $saved ) ? array_merge( self::defaults(), $saved ) : self::defaults() );
	}

	/**
	 * Sanitize settings.
	 *
	 * @param array $raw Raw values.
	 * @return array
	 */
	public static function sanitize_settings( $raw ) {
		$d   = self::defaults();
		$raw = is_array( $raw ) ? $raw : array();
		$yn  = static function ( $key ) use ( $raw, $d ) {
			if ( ! isset( $raw[ $key ] ) ) {
				return $d[ $key ];
			}
			return in_array( $raw[ $key ], array( 'yes', 'on', '1', 1, true ), true ) ? 'yes' : 'no';
		};
		$position = isset( $raw['position'] ) ? sanitize_key( $raw['position'] ) : $d['position'];
		$title    = isset( $raw['title'] ) ? sanitize_text_field( (string) $raw['title'] ) : $d['title'];

		return array(
			'enabled'           => $yn( 'enabled' ),
			'position'          => array_key_exists( $position, self::positions() ) ? $position : $d['position'],
			'title'             => $title,
			'count'             => min( 8, max( 2, isset( $raw['count'] ) ? absint( $raw['count'] ) : $d['count'] ) ),
			'columns'           => min( 6, max( 1, isset( $raw['columns'] ) ? absint( $raw['columns'] ) : $d['columns'] ) ),
			'hide_out_of_stock' => $yn( 'hide_out_of_stock' ),
			'exclude_in_cart'   => $yn( 'exclude_in_cart' ),
			'fallback'          => $yn( 'fallback' ),
			'min_views'         => min( 1000, max( 1, isset( $raw['min_views'] ) ? absint( $raw['min_views'] ) : $d['min_views'] ) ),
			'lookback_days'     => min( 365, max( 7, isset( $raw['lookback_days'] ) ? absint( $raw['lookback_days'] ) : $d['lookback_days'] ) ),
		);
	}

	/**
	 * Whether the widget ( and tracking ) is switched on.
	 *
	 * @return bool
	 */
	public static function enabled() {
		$settings = self::get_settings();
		return 'yes' === $settings['enabled'];
	}

	/*
	|--------------------------------------------------------------------------
	| Storage.
	|--------------------------------------------------------------------------
	*/

	/**
	 * Co-view table name.
	 *
	 * @return string
	 */
	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'wps_ubo_also_viewed';
	}

	/**
	 * Create / update the table and schedule the daily clean-up.
	 *
	 * @return void
	 */
	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$collate = $wpdb->get_charset_collate();
		dbDelta(
			"CREATE TABLE {$table} (
  product_id bigint(20) unsigned NOT NULL,
  related_id bigint(20) unsigned NOT NULL,
  view_day date NOT NULL,
  views int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY  (product_id,related_id,view_day),
  KEY view_day (view_day)
) {$collate};"
		);
		update_option( self::DB_VERSION_OPTION, self::DB_VERSION, false );
		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::CRON_HOOK );
		}
	}

	/**
	 * Action: admin_init — install / upgrade when the schema changed.
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		if ( get_option( self::DB_VERSION_OPTION ) !== self::DB_VERSION ) {
			self::install();
		}
	}

	/**
	 * Drop data on uninstall.
	 *
	 * @return void
	 */
	public static function uninstall() {
		global $wpdb;
		wp_clear_scheduled_hook( self::CRON_HOOK );
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', self::table() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.DirectDatabaseQuery.SchemaChange
		delete_option( self::SETTINGS_OPTION );
		delete_option( self::DB_VERSION_OPTION );
		delete_option( self::CACHE_VER_OPTION );
		self::delete_transients();
	}

	/**
	 * Remove every cached widget list and rate-limit counter.
	 *
	 * @return void
	 */
	public static function delete_transients() {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				$wpdb->esc_like( '_transient_wps_ubo_av_' ) . '%',
				$wpdb->esc_like( '_transient_timeout_wps_ubo_av_' ) . '%'
			)
		);
	}

	/**
	 * Delete all co-view data ( admin "Clear data" ).
	 *
	 * @return void
	 */
	public static function clear_data() {
		global $wpdb;
		$wpdb->query( $wpdb->prepare( 'DELETE FROM %i', self::table() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		self::flush_cache();
	}

	/**
	 * Invalidate every cached widget list ( settings changed, data cleared ).
	 *
	 * @return void
	 */
	public static function flush_cache() {
		update_option( self::CACHE_VER_OPTION, (int) get_option( self::CACHE_VER_OPTION, 1 ) + 1, false );
	}

	/**
	 * Cron: drop co-views older than the look-back window.
	 *
	 * @return int Rows deleted.
	 */
	public static function cleanup() {
		global $wpdb;
		$settings = self::get_settings();
		$cutoff   = gmdate( 'Y-m-d', time() - (int) $settings['lookback_days'] * DAY_IN_SECONDS );
		return (int) $wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE view_day < %s', self::table(), $cutoff ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	/*
	|--------------------------------------------------------------------------
	| Tracking.
	|--------------------------------------------------------------------------
	*/

	/**
	 * Whether a product id may be tracked / shown ( published product ).
	 *
	 * @param int $id Product id.
	 * @return bool
	 */
	private static function valid_product( $id ) {
		return $id > 0 && 'product' === get_post_type( $id ) && 'publish' === get_post_status( $id );
	}

	/**
	 * Record one product view: one co-view with each product viewed before it in this session.
	 *
	 * @param int   $product_id Viewed product.
	 * @param int[] $recent     Products viewed earlier in this session ( oldest first ).
	 * @return int Pairs recorded.
	 */
	public static function record( $product_id, $recent ) {
		global $wpdb;
		$product_id = absint( $product_id );
		if ( ! self::valid_product( $product_id ) || get_option( self::DB_VERSION_OPTION ) !== self::DB_VERSION ) {
			return 0;
		}
		$others = array();
		foreach ( array_reverse( array_map( 'absint', (array) $recent ) ) as $id ) {
			if ( $id && $id !== $product_id && ! in_array( $id, $others, true ) && self::valid_product( $id ) ) {
				$others[] = $id;
			}
			if ( count( $others ) >= self::MAX_PAIRS ) {
				break;
			}
		}
		if ( ! $others ) {
			return 0;
		}
		$day    = current_time( 'Y-m-d' );
		$values = array();
		$args   = array();
		foreach ( $others as $id ) {
			// Both directions, so each product's widget can read its own rows.
			$values[] = '(%d,%d,%s,1)';
			$values[] = '(%d,%d,%s,1)';
			array_push( $args, $product_id, $id, $day, $id, $product_id, $day );
		}
		$table = self::table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
		$wpdb->query( $wpdb->prepare( "INSERT INTO {$table} (product_id,related_id,view_day,views) VALUES " . implode( ',', $values ) . ' ON DUPLICATE KEY UPDATE views = views + 1', $args ) );
		return count( $others );
	}

	/**
	 * Whether the current request looks like a bot.
	 *
	 * @param string $user_agent User agent.
	 * @return bool
	 */
	public static function is_bot( $user_agent ) {
		$user_agent = strtolower( (string) $user_agent );
		if ( '' === $user_agent ) {
			return true;
		}
		$pattern = apply_filters( 'wps_ubo_also_viewed_bot_pattern', '/bot|crawl|spider|slurp|preview|facebookexternalhit|headless|lighthouse|pingdom|curl|wget|python|httpclient|monitor/' );
		return (bool) preg_match( $pattern, $user_agent );
	}

	/**
	 * Whether this visitor's views should be counted.
	 *
	 * @return bool
	 */
	public static function should_track() {
		if ( ! self::enabled() ) {
			return false;
		}
		// Shop staff browse the catalogue for work, not as shoppers.
		if ( current_user_can( 'edit_products' ) ) {
			return false;
		}
		$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		return ! self::is_bot( $ua ) && (bool) apply_filters( 'wps_ubo_also_viewed_should_track', true );
	}

	/**
	 * Per-IP hourly limit ( the IP is only hashed into a short-lived transient name ).
	 *
	 * @return bool True when still allowed.
	 */
	private static function within_rate_limit() {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'wps_ubo_av_rl_' . substr( hash_hmac( 'sha256', $ip . '|' . gmdate( 'YmdH' ), wp_salt( 'nonce' ) ), 0, 20 );
		$hit = (int) get_transient( $key );
		if ( $hit >= (int) apply_filters( 'wps_ubo_also_viewed_rate_limit', self::RATE_LIMIT ) ) {
			return false;
		}
		set_transient( $key, $hit + 1, HOUR_IN_SECONDS );
		return true;
	}

	/**
	 * AJAX ( logged in and guests ): beacon from a product page.
	 * No nonce on purpose: cached pages would carry expired nonces. Writes are limited to
	 * published product ids, a few pairs per call and an hourly per-IP cap.
	 *
	 * @return void
	 */
	public static function ajax_track() {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Anonymous counter, see above.
		$product = isset( $_POST['product'] ) ? absint( $_POST['product'] ) : 0;
		$recent  = isset( $_POST['recent'] ) ? sanitize_text_field( wp_unslash( $_POST['recent'] ) ) : '';
		// phpcs:enable
		if ( ! self::should_track() || ! self::within_rate_limit() ) {
			wp_send_json_success( array( 'recorded' => 0 ) );
		}
		$ids = array_slice( array_filter( array_map( 'absint', explode( '.', $recent ) ) ), -self::MAX_RECENT );
		wp_send_json_success( array( 'recorded' => self::record( $product, $ids ) ) );
	}

	/*
	|--------------------------------------------------------------------------
	| Reading.
	|--------------------------------------------------------------------------
	*/

	/**
	 * Products most often viewed together with a product ( cached ).
	 *
	 * @param int        $product_id Product.
	 * @param array|null $settings   Settings ( defaults to saved ).
	 * @return int[] Ordered ids, before per-request filtering.
	 */
	public static function candidates( $product_id, $settings = null ) {
		global $wpdb;
		$product_id = absint( $product_id );
		$settings   = $settings ? $settings : self::get_settings();
		$key        = 'wps_ubo_av_' . $product_id . '_' . (int) get_option( self::CACHE_VER_OPTION, 1 ) . '_' . (int) $settings['min_views'] . '_' . (int) $settings['lookback_days'];
		$cached     = get_transient( $key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$ids = array();
		if ( get_option( self::DB_VERSION_OPTION ) === self::DB_VERSION ) {
			$cutoff = gmdate( 'Y-m-d', time() - (int) $settings['lookback_days'] * DAY_IN_SECONDS );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$ids = $wpdb->get_col(
				$wpdb->prepare(
					'SELECT related_id FROM %i WHERE product_id = %d AND view_day >= %s GROUP BY related_id HAVING SUM(views) >= %d ORDER BY SUM(views) DESC, related_id ASC LIMIT 40',
					self::table(),
					$product_id,
					$cutoff,
					(int) $settings['min_views']
				)
			);
		}
		$ids = array_map( 'absint', (array) $ids );
		set_transient( $key, $ids, HOUR_IN_SECONDS );
		return $ids;
	}

	/**
	 * Same-category best sellers, used when there are not enough co-views yet.
	 *
	 * @param int $product_id Product.
	 * @return int[]
	 */
	public static function fallback_ids( $product_id ) {
		$terms = wc_get_product_term_ids( $product_id, 'product_cat' );
		if ( ! $terms ) {
			return array();
		}
		$query = new WP_Query(
			array(
				'post_type'           => 'product',
				'post_status'         => 'publish',
				'posts_per_page'      => 24,
				'fields'              => 'ids',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
				'post__not_in'        => array( $product_id ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in
				'meta_key'            => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'orderby'             => array(
					'meta_value_num' => 'DESC',
					'ID'             => 'ASC',
				),
				'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => $terms,
					),
				),
			)
		);
		return array_map( 'absint', $query->posts );
	}

	/**
	 * Product ids ( and parents ) already in the cart.
	 *
	 * @return int[]
	 */
	private static function cart_ids() {
		$ids = array();
		if ( function_exists( 'WC' ) && WC()->cart ) {
			foreach ( WC()->cart->get_cart() as $item ) {
				$ids[] = (int) $item['product_id'];
				if ( ! empty( $item['variation_id'] ) ) {
					$ids[] = (int) $item['variation_id'];
				}
			}
		}
		return $ids;
	}

	/**
	 * Products to show for a product, filtered for this request.
	 *
	 * @param int        $product_id Product.
	 * @param array|null $settings   Settings ( defaults to saved ).
	 * @return array{ids:int[],source:string}
	 */
	public static function get_products( $product_id, $settings = null ) {
		$settings   = $settings ? $settings : self::get_settings();
		$product_id = absint( $product_id );
		$limit      = (int) $settings['count'];
		$exclude    = array( $product_id );
		if ( 'yes' === $settings['exclude_in_cart'] ) {
			$exclude = array_merge( $exclude, self::cart_ids() );
		}
		$pick = static function ( $ids, $chosen ) use ( $exclude, $settings, $limit ) {
			foreach ( $ids as $id ) {
				if ( count( $chosen ) >= $limit ) {
					break;
				}
				if ( in_array( $id, $exclude, true ) || in_array( $id, $chosen, true ) ) {
					continue;
				}
				$product = wc_get_product( $id );
				if ( ! $product || 'publish' !== $product->get_status() || ! $product->is_visible() ) {
					continue;
				}
				if ( 'yes' === $settings['hide_out_of_stock'] && ! $product->is_in_stock() ) {
					continue;
				}
				$chosen[] = $id;
			}
			return $chosen;
		};

		$chosen = $pick( self::candidates( $product_id, $settings ), array() );
		$source = 'co-views';
		if ( count( $chosen ) < $limit && 'yes' === $settings['fallback'] ) {
			$before = count( $chosen );
			$chosen = $pick( self::fallback_ids( $product_id ), $chosen );
			if ( 0 === $before && $chosen ) {
				$source = 'fallback';
			} elseif ( count( $chosen ) > $before ) {
				$source = 'mixed';
			}
		}
		$chosen = (array) apply_filters( 'wps_ubo_also_viewed_products', $chosen, $product_id, $settings );
		return array(
			'ids'    => array_map( 'absint', $chosen ),
			'source' => $chosen ? $source : 'none',
		);
	}

	/*
	|--------------------------------------------------------------------------
	| Rendering.
	|--------------------------------------------------------------------------
	*/

	/**
	 * Current product id on a single product page.
	 *
	 * @return int
	 */
	private static function current_product_id() {
		global $product;
		if ( $product instanceof WC_Product ) {
			return $product->get_id();
		}
		if ( is_singular( 'product' ) ) {
			return (int) get_queried_object_id();
		}
		return 0;
	}

	/**
	 * Widget HTML.
	 *
	 * @param array $args product_id, title, count, columns ( override settings ).
	 * @return string
	 */
	public static function render( $args = array() ) {
		if ( ! self::enabled() || ! function_exists( 'wc_get_product' ) ) {
			return '';
		}
		$settings   = self::get_settings();
		$product_id = ! empty( $args['product_id'] ) ? absint( $args['product_id'] ) : self::current_product_id();
		if ( ! $product_id ) {
			return '';
		}
		foreach ( array( 'title', 'count', 'columns' ) as $key ) {
			if ( isset( $args[ $key ] ) && '' !== $args[ $key ] ) {
				$settings[ $key ] = $args[ $key ];
			}
		}
		$settings = self::sanitize_settings( $settings );
		$result   = self::get_products( $product_id, $settings );
		if ( ! $result['ids'] ) {
			return '';
		}

		self::enqueue_style();
		$main_post = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
		$main_prod = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;

		ob_start();
		echo '<section class="wps-ubo-also-viewed products" data-source="' . esc_attr( $result['source'] ) . '">';
		if ( '' !== $settings['title'] ) {
			echo '<h2 class="wps-ubo-also-viewed__title">' . esc_html( $settings['title'] ) . '</h2>';
		}
		wc_set_loop_prop( 'name', 'wps-ubo-also-viewed' );
		wc_set_loop_prop( 'columns', (int) $settings['columns'] );
		woocommerce_product_loop_start();
		foreach ( $result['ids'] as $id ) {
			$GLOBALS['post'] = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $GLOBALS['post'] );
			wc_get_template_part( 'content', 'product' );
		}
		woocommerce_product_loop_end();
		echo '</section>';
		$html = (string) ob_get_clean();

		// Put the main product back for the rest of the page.
		$GLOBALS['post']    = $main_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$GLOBALS['product'] = $main_prod; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		if ( $main_post ) {
			setup_postdata( $main_post );
		}
		wc_reset_loop();
		return $html;
	}

	/**
	 * Hooked output on the single product page.
	 *
	 * @return void
	 */
	public static function output() {
		echo self::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render() / WC templates.
	}

	/**
	 * Shortcode [wps_customers_also_viewed product_id="" title="" count="" columns=""].
	 *
	 * @param array|string $atts Attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'product_id' => 0,
				'title'      => '',
				'count'      => '',
				'columns'    => '',
			),
			(array) $atts,
			self::SHORTCODE
		);
		return self::render( $atts );
	}

	/**
	 * Block render callback.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function render_block( $attributes ) {
		$attributes = is_array( $attributes ) ? $attributes : array();
		$args       = array(
			'product_id' => isset( $attributes['productId'] ) ? absint( $attributes['productId'] ) : 0,
			'title'      => isset( $attributes['title'] ) ? $attributes['title'] : '',
			'count'      => ! empty( $attributes['count'] ) ? absint( $attributes['count'] ) : '',
			'columns'    => ! empty( $attributes['columns'] ) ? absint( $attributes['columns'] ) : '',
		);
		// Block-template single product pages: the queried product.
		if ( ! $args['product_id'] && is_singular( 'product' ) ) {
			$args['product_id'] = (int) get_queried_object_id();
		}
		$html = self::render( $args );
		if ( '' === $html && defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' ) ) {
			// Editor preview without a product context.
			return '<p class="wps-ubo-also-viewed__placeholder">' . esc_html__( 'Customers also viewed: shown on product pages when the widget is enabled.', 'upsell-order-bump-offer-for-woocommerce' ) . '</p>';
		}
		return $html;
	}

	/**
	 * Action: init — shortcode and block.
	 *
	 * @return void
	 */
	public static function register() {
		add_shortcode( self::SHORTCODE, array( __CLASS__, 'shortcode' ) );
		if ( ! function_exists( 'register_block_type' ) || WP_Block_Type_Registry::get_instance()->is_registered( self::BLOCK ) ) {
			return;
		}
		$base = plugin_dir_url( __DIR__ );
		wp_register_script(
			'wps-ubo-also-viewed-block',
			$base . 'admin/js/wps-ubo-also-viewed-block.js',
			array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-i18n' ),
			UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION,
			true
		);
		register_block_type(
			self::BLOCK,
			array(
				'api_version'     => 3,
				'title'           => __( 'Customers also viewed', 'upsell-order-bump-offer-for-woocommerce' ),
				'category'        => 'woocommerce',
				'editor_script'   => 'wps-ubo-also-viewed-block',
				'render_callback' => array( __CLASS__, 'render_block' ),
				'attributes'      => array(
					'productId' => array(
						'type'    => 'number',
						'default' => 0,
					),
					'title'     => array(
						'type'    => 'string',
						'default' => '',
					),
					'count'     => array(
						'type'    => 'number',
						'default' => 0,
					),
					'columns'   => array(
						'type'    => 'number',
						'default' => 0,
					),
				),
			)
		);
	}

	/**
	 * Action: wp — add the widget to the chosen position on product pages.
	 *
	 * @return void
	 */
	public static function hook_position() {
		if ( ! self::enabled() || ! is_singular( 'product' ) ) {
			return;
		}
		$settings  = self::get_settings();
		$positions = self::positions();
		list( $hook, $priority ) = $positions[ $settings['position'] ];
		if ( $hook ) {
			add_action( $hook, array( __CLASS__, 'output' ), $priority );
		}
	}

	/**
	 * Front-end style.
	 *
	 * @return void
	 */
	private static function enqueue_style() {
		if ( ! wp_style_is( 'wps-ubo-also-viewed', 'enqueued' ) ) {
			wp_enqueue_style( 'wps-ubo-also-viewed', plugin_dir_url( __DIR__ ) . 'public/css/wps-ubo-also-viewed.css', array(), UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION );
		}
	}

	/**
	 * Action: wp_enqueue_scripts — tracker on product pages, style on product pages.
	 *
	 * @return void
	 */
	public static function enqueue_assets() {
		if ( ! self::enabled() || ! is_singular( 'product' ) ) {
			return;
		}
		self::enqueue_style();
		wp_enqueue_script( 'wps-ubo-also-viewed', plugin_dir_url( __DIR__ ) . 'public/js/wps-ubo-also-viewed.js', array(), UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION, true );
		wp_localize_script(
			'wps-ubo-also-viewed',
			'wpsUboAlsoViewed',
			array(
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'action'    => self::AJAX_ACTION,
				'product'   => (int) get_queried_object_id(),
				'cookie'    => self::COOKIE,
				'maxRecent' => self::MAX_RECENT,
			)
		);
	}

	/**
	 * Action: admin_init — privacy policy text.
	 *
	 * @return void
	 */
	public static function add_privacy_policy_content() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) || ! self::enabled() ) {
			return;
		}
		wp_add_privacy_policy_content(
			__( 'Upsell Order Bump Offer for WooCommerce - Customers also viewed', 'upsell-order-bump-offer-for-woocommerce' ),
			wp_kses_post( wpautop( __( 'While you browse products, a session cookie (wps_ubo_av) remembers which products you viewed, so we can show "Customers also viewed" suggestions. Only anonymous product-to-product view counts are stored on our server; no personal data and no identifier of you is saved. The cookie is removed when you close your browser.', 'upsell-order-bump-offer-for-woocommerce' ) ) )
		);
	}

	/**
	 * Top co-viewed pairs for the admin report.
	 *
	 * @param int $limit Rows.
	 * @return array[] product_id, related_id, views.
	 */
	public static function top_pairs( $limit = 10 ) {
		global $wpdb;
		if ( get_option( self::DB_VERSION_OPTION ) !== self::DB_VERSION ) {
			return array();
		}
		$settings = self::get_settings();
		$cutoff   = gmdate( 'Y-m-d', time() - (int) $settings['lookback_days'] * DAY_IN_SECONDS );
		// Each pair is stored both ways: keep the product_id < related_id half.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return (array) $wpdb->get_results(
			$wpdb->prepare(
				'SELECT product_id, related_id, SUM(views) AS views FROM %i WHERE product_id < related_id AND view_day >= %s GROUP BY product_id, related_id ORDER BY views DESC LIMIT %d',
				self::table(),
				$cutoff,
				absint( $limit )
			),
			ARRAY_A
		);
	}

	/**
	 * Totals for the admin report.
	 *
	 * @return array{pairs:int,views:int}
	 */
	public static function totals() {
		global $wpdb;
		if ( get_option( self::DB_VERSION_OPTION ) !== self::DB_VERSION ) {
			return array(
				'pairs' => 0,
				'views' => 0,
			);
		}
		$settings = self::get_settings();
		$cutoff   = gmdate( 'Y-m-d', time() - (int) $settings['lookback_days'] * DAY_IN_SECONDS );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT COUNT(DISTINCT product_id, related_id) AS pairs, COALESCE(SUM(views),0) AS views FROM %i WHERE product_id < related_id AND view_day >= %s', self::table(), $cutoff ), ARRAY_A );
		return array(
			'pairs' => isset( $row['pairs'] ) ? (int) $row['pairs'] : 0,
			'views' => isset( $row['views'] ) ? (int) $row['views'] : 0,
		);
	}
}
