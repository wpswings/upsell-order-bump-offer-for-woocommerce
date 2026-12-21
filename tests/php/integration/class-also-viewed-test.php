<?php
/**
 * WPS-8886 "Customers also viewed" widget.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Also viewed tests.
 *
 * @covers Upsell_Order_Bump_Also_Viewed
 */
class Also_Viewed_Test extends WPS_UBO_Test_Case {

	/**
	 * Products.
	 *
	 * @var WC_Product[]
	 */
	private $p = array();

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		Upsell_Order_Bump_Also_Viewed::install();
		Upsell_Order_Bump_Also_Viewed::clear_data();
		Upsell_Order_Bump_Also_Viewed::delete_transients();
		update_option( Upsell_Order_Bump_Also_Viewed::SETTINGS_OPTION, array( 'enabled' => 'yes' ) );
		$cat = WPS_UBO_Test_Factory::category( 'AV Cat' );
		foreach ( array( 'a', 'b', 'c', 'd', 'e' ) as $i => $key ) {
			$this->p[ $key ] = WPS_UBO_Test_Factory::simple_product(
				array(
					'name'          => 'AV ' . strtoupper( $key ),
					'regular_price' => (string) ( 10 + $i ),
				)
			);
			$this->p[ $key ]->set_category_ids( array( $cat ) );
			$this->p[ $key ]->save();
		}
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/131.0 Safari/537.36';
		wp_set_current_user( 0 );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		unset( $_SERVER['HTTP_USER_AGENT'] );
		delete_option( Upsell_Order_Bump_Also_Viewed::SETTINGS_OPTION );
		if ( WC()->cart ) {
			WC()->cart->empty_cart();
		}
		parent::tear_down();
	}

	/**
	 * Id shortcut.
	 *
	 * @param string $key Key.
	 * @return int
	 */
	private function id( $key ) {
		return $this->p[ $key ]->get_id();
	}

	/**
	 * Co-view count of a pair.
	 *
	 * @param int $a A.
	 * @param int $b B.
	 * @return int
	 */
	private function views( $a, $b ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT SUM(views) FROM %i WHERE product_id = %d AND related_id = %d', Upsell_Order_Bump_Also_Viewed::table(), $a, $b ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	/**
	 * Settings are clamped and unknown positions fall back.
	 */
	public function test_sanitize_settings() {
		$s = Upsell_Order_Bump_Also_Viewed::sanitize_settings(
			array(
				'enabled'       => 'on',
				'position'      => 'nowhere',
				'count'         => 50,
				'columns'       => 0,
				'title'         => '<b>Hi</b>',
				'lookback_days' => 1,
			)
		);
		$this->assertSame( 'yes', $s['enabled'] );
		$this->assertSame( 'before_related', $s['position'] );
		$this->assertSame( 8, $s['count'] );
		$this->assertSame( 1, $s['columns'] );
		$this->assertSame( 'Hi', $s['title'] );
		$this->assertSame( 7, $s['lookback_days'] );
	}

	/**
	 * A view adds one co-view both ways with each earlier product ( max 5, no self, no junk ).
	 */
	public function test_record_pairs_both_ways() {
		$n = Upsell_Order_Bump_Also_Viewed::record( $this->id( 'a' ), array( $this->id( 'b' ), $this->id( 'a' ), 999999, $this->id( 'c' ), $this->id( 'b' ) ) );
		$this->assertSame( 2, $n );
		$this->assertSame( 1, $this->views( $this->id( 'a' ), $this->id( 'b' ) ) );
		$this->assertSame( 1, $this->views( $this->id( 'b' ), $this->id( 'a' ) ) );
		$this->assertSame( 1, $this->views( $this->id( 'c' ), $this->id( 'a' ) ) );
		$this->assertSame( 0, $this->views( $this->id( 'a' ), $this->id( 'a' ) ) );

		Upsell_Order_Bump_Also_Viewed::record( $this->id( 'a' ), array( $this->id( 'b' ) ) );
		$this->assertSame( 2, $this->views( $this->id( 'a' ), $this->id( 'b' ) ), 'Same day: the row is incremented.' );

		$many = array();
		for ( $i = 0; $i < 8; $i++ ) {
			$many[] = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '5' ) )->get_id();
		}
		$this->assertSame( Upsell_Order_Bump_Also_Viewed::MAX_PAIRS, Upsell_Order_Bump_Also_Viewed::record( $this->id( 'e' ), $many ) );
		$this->assertSame( 1, $this->views( $this->id( 'e' ), end( $many ) ), 'The most recent products are kept.' );
		$this->assertSame( 0, $this->views( $this->id( 'e' ), $many[0] ) );
	}

	/**
	 * Widget order follows co-views; self, out of stock and in-cart products are left out.
	 */
	public function test_products_ordered_and_filtered() {
		$a = $this->id( 'a' );
		for ( $i = 0; $i < 3; $i++ ) {
			Upsell_Order_Bump_Also_Viewed::record( $a, array( $this->id( 'c' ) ) );
		}
		Upsell_Order_Bump_Also_Viewed::record( $a, array( $this->id( 'b' ) ) );
		Upsell_Order_Bump_Also_Viewed::record( $a, array( $this->id( 'd' ) ) );
		Upsell_Order_Bump_Also_Viewed::record( $a, array( $this->id( 'd' ) ) );

		$settings             = Upsell_Order_Bump_Also_Viewed::get_settings();
		$settings['fallback'] = 'no';
		$result               = Upsell_Order_Bump_Also_Viewed::get_products( $a, $settings );
		$this->assertSame( array( $this->id( 'c' ), $this->id( 'd' ), $this->id( 'b' ) ), $result['ids'] );
		$this->assertSame( 'co-views', $result['source'] );

		$this->p['c']->set_stock_status( 'outofstock' );
		$this->p['c']->save();
		WC()->cart->add_to_cart( $this->id( 'd' ) );
		$result = Upsell_Order_Bump_Also_Viewed::get_products( $a, $settings );
		$this->assertSame( array( $this->id( 'b' ) ), $result['ids'] );

		$settings['min_views'] = 2;
		WC()->cart->empty_cart();
		$this->p['c']->set_stock_status( 'instock' );
		$this->p['c']->save();
		$this->assertSame( array( $this->id( 'c' ), $this->id( 'd' ) ), Upsell_Order_Bump_Also_Viewed::get_products( $a, $settings )['ids'] );
	}

	/**
	 * With no data, best sellers from the same category fill the widget.
	 */
	public function test_fallback_same_category_best_sellers() {
		update_post_meta( $this->id( 'd' ), 'total_sales', 50 );
		update_post_meta( $this->id( 'b' ), 'total_sales', 20 );
		$settings          = Upsell_Order_Bump_Also_Viewed::get_settings();
		$settings['count'] = 2;
		$result            = Upsell_Order_Bump_Also_Viewed::get_products( $this->id( 'a' ), $settings );
		$this->assertSame( array( $this->id( 'd' ), $this->id( 'b' ) ), $result['ids'] );
		$this->assertSame( 'fallback', $result['source'] );

		$settings['fallback'] = 'no';
		$this->assertSame( array(), Upsell_Order_Bump_Also_Viewed::get_products( $this->id( 'a' ), $settings )['ids'] );
	}

	/**
	 * Old co-views drop out of the look-back window and are cleaned up.
	 */
	public function test_lookback_and_cleanup() {
		global $wpdb;
		$old = gmdate( 'Y-m-d', time() - 200 * DAY_IN_SECONDS );
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			Upsell_Order_Bump_Also_Viewed::table(),
			array(
				'product_id' => $this->id( 'a' ),
				'related_id' => $this->id( 'e' ),
				'view_day'   => $old,
				'views'      => 9,
			)
		);
		$settings             = Upsell_Order_Bump_Also_Viewed::get_settings();
		$settings['fallback'] = 'no';
		$this->assertSame( array(), Upsell_Order_Bump_Also_Viewed::get_products( $this->id( 'a' ), $settings )['ids'] );
		$this->assertSame( 1, Upsell_Order_Bump_Also_Viewed::cleanup() );
	}

	/**
	 * Bots, shop staff and the switched-off widget are not counted; the beacon records guests.
	 */
	public function test_tracking_rules_and_beacon() {
		$this->assertTrue( Upsell_Order_Bump_Also_Viewed::is_bot( 'Mozilla/5.0 (compatible; Googlebot/2.1)' ) );
		$this->assertTrue( Upsell_Order_Bump_Also_Viewed::is_bot( '' ) );
		$this->assertFalse( Upsell_Order_Bump_Also_Viewed::is_bot( $_SERVER['HTTP_USER_AGENT'] ) );
		$this->assertTrue( Upsell_Order_Bump_Also_Viewed::should_track() );

		$res = $this->ajax_call(
			array( 'Upsell_Order_Bump_Also_Viewed', 'ajax_track' ),
			array(
				'product' => $this->id( 'a' ),
				'recent'  => $this->id( 'b' ) . '.' . $this->id( 'c' ),
			)
		);
		$this->assertSame( 2, $res['json']['data']['recorded'] );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'shop_manager' ) ) );
		$this->assertFalse( Upsell_Order_Bump_Also_Viewed::should_track() );
		wp_set_current_user( 0 );

		update_option( Upsell_Order_Bump_Also_Viewed::SETTINGS_OPTION, array( 'enabled' => 'no' ) );
		$res = $this->ajax_call(
			array( 'Upsell_Order_Bump_Also_Viewed', 'ajax_track' ),
			array(
				'product' => $this->id( 'd' ),
				'recent'  => (string) $this->id( 'b' ),
			)
		);
		$this->assertSame( 0, $res['json']['data']['recorded'] );
		$this->assertSame( 0, $this->views( $this->id( 'd' ), $this->id( 'b' ) ) );
	}

	/**
	 * The hourly per-IP limit stops recording.
	 */
	public function test_rate_limit() {
		$_SERVER['REMOTE_ADDR'] = '203.0.113.9';
		$limit                  = static function () {
			return 1;
		};
		add_filter( 'wps_ubo_also_viewed_rate_limit', $limit );
		$post  = array(
			'product' => $this->id( 'a' ),
			'recent'  => (string) $this->id( 'b' ),
		);
		$first = $this->ajax_call( array( 'Upsell_Order_Bump_Also_Viewed', 'ajax_track' ), $post );
		$again = $this->ajax_call( array( 'Upsell_Order_Bump_Also_Viewed', 'ajax_track' ), $post );
		remove_filter( 'wps_ubo_also_viewed_rate_limit', $limit );
		$this->assertSame( 1, $first['json']['data']['recorded'] );
		$this->assertSame( 0, $again['json']['data']['recorded'] );
	}

	/**
	 * Cached lists are reused until the cache version changes.
	 */
	public function test_cache_invalidation() {
		$a = $this->id( 'a' );
		$this->assertSame( array(), Upsell_Order_Bump_Also_Viewed::candidates( $a ) );
		Upsell_Order_Bump_Also_Viewed::record( $a, array( $this->id( 'b' ) ) );
		$this->assertSame( array(), Upsell_Order_Bump_Also_Viewed::candidates( $a ), 'Served from cache.' );
		Upsell_Order_Bump_Also_Viewed::flush_cache();
		$this->assertSame( array( $this->id( 'b' ) ), Upsell_Order_Bump_Also_Viewed::candidates( $a ) );
	}

	/**
	 * Shortcode renders the product loop with a title; nothing when switched off.
	 */
	public function test_shortcode_render() {
		Upsell_Order_Bump_Also_Viewed::register();
		Upsell_Order_Bump_Also_Viewed::record( $this->id( 'a' ), array( $this->id( 'b' ) ) );
		$html = do_shortcode( '[wps_customers_also_viewed product_id="' . $this->id( 'a' ) . '" title="Also seen" count="2" columns="2"]' );
		$this->assertStringContainsString( 'wps-ubo-also-viewed', $html );
		$this->assertStringContainsString( 'Also seen', $html );
		$this->assertStringContainsString( 'AV B', $html );
		$this->assertStringContainsString( 'columns-2', $html );
		$this->assertStringNotContainsString( '>AV A<', $html );

		update_option( Upsell_Order_Bump_Also_Viewed::SETTINGS_OPTION, array( 'enabled' => 'no' ) );
		$this->assertSame( '', do_shortcode( '[wps_customers_also_viewed product_id="' . $this->id( 'a' ) . '"]' ) );
	}

	/**
	 * Uninstall removes the table, options and cached lists.
	 */
	public function test_uninstall() {
		$queries = array();
		$capture = static function ( $q ) use ( &$queries ) {
			$queries[] = $q;
			return $q;
		};
		Upsell_Order_Bump_Also_Viewed::candidates( $this->id( 'a' ) );
		add_filter( 'query', $capture );
		Upsell_Order_Bump_Also_Viewed::uninstall();
		remove_filter( 'query', $capture );
		$this->assertFalse( get_option( Upsell_Order_Bump_Also_Viewed::SETTINGS_OPTION ) );
		$this->assertFalse( get_option( Upsell_Order_Bump_Also_Viewed::DB_VERSION_OPTION ) );
		$this->assertFalse( wp_next_scheduled( Upsell_Order_Bump_Also_Viewed::CRON_HOOK ) );
		$this->assertNotEmpty( preg_grep( '/DROP (TEMPORARY )?TABLE IF EXISTS `?' . preg_quote( Upsell_Order_Bump_Also_Viewed::table(), '/' ) . '/', $queries ) );
		$this->assertFalse( get_transient( 'wps_ubo_av_' . $this->id( 'a' ) . '_1_1_90' ) );
		Upsell_Order_Bump_Also_Viewed::install();
	}
}
