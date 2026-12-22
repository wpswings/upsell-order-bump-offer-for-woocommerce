<?php
/**
 * WPS-8871 Dashboard metrics: revenue per visitor, take rate, AOV lift.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Metrics tests.
 *
 * @covers Upsell_Order_Bump_Metrics
 */
class Metrics_Test extends WPS_UBO_Test_Case {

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
		Upsell_Order_Bump_Metrics::install();
		global $wpdb;
		$wpdb->query( 'DELETE FROM ' . Upsell_Order_Bump_Metrics::table() ); // phpcs:ignore WordPress.DB
		Upsell_Order_Bump_Metrics::bust_cache();

		$this->p['main']   = WPS_UBO_Test_Factory::simple_product( array( 'name' => 'Main', 'regular_price' => '20' ) );
		$this->p['bump']   = WPS_UBO_Test_Factory::simple_product( array( 'name' => 'Bump item', 'regular_price' => '10' ) );
		$this->p['upsell'] = WPS_UBO_Test_Factory::simple_product( array( 'name' => 'Upsell item', 'regular_price' => '15' ) );
		$this->p['big']    = WPS_UBO_Test_Factory::simple_product( array( 'name' => 'Big', 'regular_price' => '100' ) );

		WPS_UBO_Test_Factory::bump( $this->p['bump']->get_id(), array( 'wps_upsell_bump_name' => 'Socks bump' ), 1 );
		WPS_UBO_Test_Factory::bump( $this->p['bump']->get_id(), array( 'wps_upsell_bump_name' => 'Cap bump' ), 2, false );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		unset( $_COOKIE[ Upsell_Order_Bump_Metrics::VISITOR_COOKIE ], $_COOKIE[ Upsell_Order_Bump_Metrics::OFFER_KEY ], $_SERVER['HTTP_USER_AGENT'] );
		parent::tear_down();
	}

	/**
	 * Flag the line item of a product with item meta.
	 *
	 * @param WC_Order $order   Order.
	 * @param int      $product Product id.
	 * @param array    $meta    Meta.
	 */
	private function flag( $order, $product, $meta ) {
		foreach ( $order->get_items() as $item ) {
			if ( (int) $item->get_product_id() === (int) $product ) {
				foreach ( $meta as $k => $v ) {
					$item->update_meta_data( $k, $v );
				}
				$item->save();
			}
		}
	}

	/**
	 * Build the sample orders used by the metric tests.
	 */
	private function seed_orders() {
		// A: bump 1 shown and accepted. 20 + 10.
		$a = WPS_UBO_Test_Factory::order( array( $this->p['main'], $this->p['bump'] ), 'processing' );
		$this->flag( $a, $this->p['bump']->get_id(), array( 'is_order_bump_purchase' => 'true', 'wps_order_bump_id' => 1 ) );
		$a->update_meta_data( 'wps_bump_order', 'true' );
		$a->update_meta_data( Upsell_Order_Bump_Metrics::ORDER_SHOWN_META, array( 1 ) );
		$a->save();

		// B: bumps 1 and 2 shown, none accepted. 20.
		$b = WPS_UBO_Test_Factory::order( array( $this->p['main'] ), 'completed' );
		$b->update_meta_data( Upsell_Order_Bump_Metrics::ORDER_SHOWN_META, array( 1, 2 ) );
		$b->save();

		// C: nothing shown. 20.
		WPS_UBO_Test_Factory::order( array( $this->p['main'] ), 'completed' );

		// D: entered a funnel and accepted the upsell. 20 + 15.
		$d = WPS_UBO_Test_Factory::order( array( $this->p['main'], $this->p['upsell'] ), 'processing' );
		$this->flag( $d, $this->p['upsell']->get_id(), array( 'is_upsell_purchase' => 'true' ) );
		$d->update_meta_data( 'wps_upsell_order_started', 'true' );
		$d->save();

		// E: unpaid, must be ignored.
		$e = WPS_UBO_Test_Factory::order( array( $this->p['big'] ), 'pending' );
		$e->update_meta_data( Upsell_Order_Bump_Metrics::ORDER_SHOWN_META, array( 2 ) );
		$e->save();

		// F: entered a funnel, declined. 20.
		$f = WPS_UBO_Test_Factory::order( array( $this->p['main'] ), 'completed' );
		$f->update_meta_data( 'wps_upsell_order_started', 'true' );
		$f->save();
	}

	/**
	 * Presets, custom ranges and bad input.
	 */
	public function test_resolve_range() {
		$today = Upsell_Order_Bump_Metrics::today();

		$r = Upsell_Order_Bump_Metrics::resolve_range( '7' );
		$this->assertSame( $today, $r['to'] );
		$this->assertSame( 7, $r['days'] );
		$this->assertSame( wp_date( 'Y-m-d', strtotime( '-6 days', current_time( 'timestamp' ) ) ), $r['from'] ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested

		$this->assertSame( '30', Upsell_Order_Bump_Metrics::resolve_range( 'nonsense' )['range'] );

		// Reversed dates are swapped; a future end is clamped to today.
		$r = Upsell_Order_Bump_Metrics::resolve_range( 'custom', '2099-01-01', '2026-01-10' );
		$this->assertSame( 'custom', $r['range'] );
		$this->assertSame( '2026-01-10', $r['from'] );
		$this->assertSame( $today, $r['to'] );

		// Invalid custom dates fall back to 30 days.
		$this->assertSame( '30', Upsell_Order_Bump_Metrics::resolve_range( 'custom', '2026-02-31', 'x' )['range'] );
	}

	/**
	 * Daily counters add up atomically and respect the range.
	 */
	public function test_counters() {
		Upsell_Order_Bump_Metrics::increment( 'visitors', 1, '2026-01-01' );
		Upsell_Order_Bump_Metrics::increment( 'visitors', 1, '2026-01-01' );
		Upsell_Order_Bump_Metrics::increment( 'visitors', 5, '2026-01-02' );
		Upsell_Order_Bump_Metrics::increment( 'visitors', 9, '2026-01-05' );

		$this->assertSame( 7, Upsell_Order_Bump_Metrics::counter_total( 'visitors', '2026-01-01', '2026-01-02' ) );
		$this->assertSame( 16, Upsell_Order_Bump_Metrics::counter_total( 'visitors', '2026-01-01', '2026-01-31' ) );
		$this->assertSame( 0, Upsell_Order_Bump_Metrics::counter_total( 'offer_visitors', '2026-01-01', '2026-01-31' ) );
	}

	/**
	 * Revenue per visitor, take rates and AOV lift from orders.
	 */
	public function test_compute_metrics() {
		$this->seed_orders();
		Upsell_Order_Bump_Metrics::increment( 'visitors', 10 );
		Upsell_Order_Bump_Metrics::increment( 'offer_visitors', 4 );

		$today = Upsell_Order_Bump_Metrics::today();
		$m     = Upsell_Order_Bump_Metrics::compute( $today, $today );

		$this->assertSame( 5, $m['orders'] );
		$this->assertEqualsWithDelta( 125.0, $m['revenue'], 0.001 );
		$this->assertEqualsWithDelta( 25.0, $m['aov'], 0.001 );

		// Revenue per visitor: 125 / 10. Offer RPV: (10 bump + 15 upsell) / 4.
		$this->assertEqualsWithDelta( 12.5, $m['rpv'], 0.001 );
		$this->assertEqualsWithDelta( 6.25, $m['offer_rpv'], 0.001 );

		// Bump take rate: A accepted of A, B shown.
		$this->assertSame( 2, $m['bump_shown_orders'] );
		$this->assertSame( 1, $m['bump_taken_orders'] );
		$this->assertEqualsWithDelta( 0.5, $m['bump_take_rate'], 0.001 );

		// Upsell take rate: D accepted of D, F in a funnel.
		$this->assertSame( 2, $m['upsell_shown_orders'] );
		$this->assertEqualsWithDelta( 0.5, $m['upsell_take_rate'], 0.001 );

		// AOV lift: with offer (30 + 35) / 2 = 32.5 vs without (20 + 20 + 20) / 3 = 20.
		$this->assertEqualsWithDelta( 32.5, $m['aov_with_offer'], 0.001 );
		$this->assertEqualsWithDelta( 20.0, $m['aov_without_offer'], 0.001 );
		$this->assertEqualsWithDelta( 12.5, $m['aov_lift'], 0.001 );
		$this->assertEqualsWithDelta( 0.625, $m['aov_lift_pct'], 0.001 );

		// Per bump (pending order E does not count for bump 2).
		$this->assertSame( 2, $m['per_bump'][1]['shown'] );
		$this->assertSame( 1, $m['per_bump'][1]['taken'] );
		$this->assertSame( 'Socks bump', $m['per_bump'][1]['name'] );
		$this->assertEqualsWithDelta( 10.0, $m['per_bump'][1]['revenue'], 0.001 );
		$this->assertSame( 1, $m['per_bump'][2]['shown'] );
		$this->assertEqualsWithDelta( 0.0, $m['per_bump'][2]['take_rate'], 0.001 );
	}

	/**
	 * A bump item without the bump id is credited to the shown bump that offers that product.
	 */
	public function test_bump_item_without_id_matched_by_offer_product() {
		$other = WPS_UBO_Test_Factory::simple_product( array( 'name' => 'Other', 'regular_price' => '5' ) );
		WPS_UBO_Test_Factory::bump( $other->get_id(), array( 'wps_upsell_bump_name' => 'Other bump' ), 3, false );

		$o = WPS_UBO_Test_Factory::order( array( $this->p['main'], $other ), 'completed' );
		$this->flag( $o, $other->get_id(), array( 'is_order_bump_purchase' => 'true' ) );
		$o->update_meta_data( Upsell_Order_Bump_Metrics::ORDER_SHOWN_META, array( 1, 3 ) );
		$o->save();

		$today = Upsell_Order_Bump_Metrics::today();
		$m     = Upsell_Order_Bump_Metrics::compute( $today, $today );
		$this->assertSame( 1, $m['per_bump'][3]['taken'] );
		$this->assertEqualsWithDelta( 5.0, $m['per_bump'][3]['revenue'], 0.001 );
		$this->assertSame( 0, $m['per_bump'][1]['taken'] );
		$this->assertSame( 1, $m['bump_taken_orders'] );
	}

	/**
	 * Refunds reduce revenue; an empty range gives no ratios instead of division errors.
	 */
	public function test_refunds_and_empty_range() {
		$o = WPS_UBO_Test_Factory::order( array( $this->p['main'] ), 'completed' );
		wc_create_refund( array( 'order_id' => $o->get_id(), 'amount' => 5 ) );

		$today = Upsell_Order_Bump_Metrics::today();
		$m     = Upsell_Order_Bump_Metrics::compute( $today, $today );
		$this->assertSame( 1, $m['orders'] );
		$this->assertEqualsWithDelta( 15.0, $m['revenue'], 0.001 );
		$this->assertNull( $m['rpv'] );
		$this->assertNull( $m['bump_take_rate'] );
		$this->assertNull( $m['aov_lift'] );

		$m = Upsell_Order_Bump_Metrics::compute( '2020-01-01', '2020-01-31' );
		$this->assertSame( 0, $m['orders'] );
		$this->assertNull( $m['aov'] );
	}

	/**
	 * Refunded offer items leave the offer revenue, but the offer still counts as accepted.
	 */
	public function test_offer_revenue_net_of_refunds() {
		$o = WPS_UBO_Test_Factory::order( array( $this->p['main'], $this->p['bump'], $this->p['upsell'] ), 'completed' );
		$this->flag( $o, $this->p['bump']->get_id(), array( 'is_order_bump_purchase' => 'true', 'wps_order_bump_id' => 1 ) );
		$this->flag( $o, $this->p['upsell']->get_id(), array( 'is_upsell_purchase' => 'true' ) );
		$lines = array();
		foreach ( $o->get_items() as $id => $item ) {
			$refund = array( $this->p['bump']->get_id() => 10, $this->p['upsell']->get_id() => 5 );
			if ( isset( $refund[ $item->get_product_id() ] ) ) {
				$lines[ $id ] = array( 'qty' => 0, 'refund_total' => $refund[ $item->get_product_id() ], 'refund_tax' => array() );
			}
		}
		wc_create_refund( array( 'order_id' => $o->get_id(), 'amount' => 15, 'line_items' => $lines ) );

		$today = Upsell_Order_Bump_Metrics::today();
		$m     = Upsell_Order_Bump_Metrics::compute( $today, $today );
		$this->assertEqualsWithDelta( 30.0, $m['revenue'], 0.001 );
		$this->assertEqualsWithDelta( 0.0, $m['bump_revenue'], 0.001 );
		$this->assertEqualsWithDelta( 0.0, $m['per_bump'][1]['revenue'], 0.001 );
		$this->assertEqualsWithDelta( 10.0, $m['upsell_revenue'], 0.001 );
		$this->assertSame( 1, $m['bump_taken_orders'] );
	}

	/**
	 * An upsell accepted at a zero price is an accepted offer.
	 */
	public function test_free_upsell_counts_as_accepted() {
		$free = WPS_UBO_Test_Factory::simple_product( array( 'name' => 'Free upsell', 'regular_price' => '0' ) );
		$o    = WPS_UBO_Test_Factory::order( array( $this->p['main'], $free ), 'completed' );
		$this->flag( $o, $free->get_id(), array( 'is_upsell_purchase' => 'true' ) );

		$today = Upsell_Order_Bump_Metrics::today();
		$m     = Upsell_Order_Bump_Metrics::compute( $today, $today );
		$this->assertSame( 1, $m['upsell_taken_orders'] );
		$this->assertSame( 1, $m['offer_orders'] );
	}

	/**
	 * A bump hidden by a visibility check on the checkout is not counted as shown.
	 */
	public function test_hidden_bump_is_not_shown() {
		wp_set_current_user( 0 );
		$options = get_option( 'wps_ubo_global_options', array() );
		update_option(
			'wps_ubo_global_options',
			array_merge(
				(array) $options,
				array(
					'wps_bump_enable_plugin'    => 'on',
					'wps_bump_popup_bump_offer' => 'without_popup',
				)
			)
		);
		WC()->cart->add_to_cart( $this->p['main']->get_id() );
		$today = Upsell_Order_Bump_Metrics::today();
		foreach ( array( '500' => null, '5' => array( 1 ) ) as $min_cart => $shown ) {
			WPS_UBO_Test_Factory::bump(
				$this->p['bump']->get_id(),
				array(
					'wps_upsell_bump_target_ids' => array( (string) $this->p['main']->get_id() ),
					'wps_upsell_bump_min_cart'   => (string) $min_cart,
				)
			);
			WC()->session->set( 'encountered_bump_array', null );
			ob_start();
			include dirname( __DIR__, 3 ) . '/public/partials/upsell-order-bump-offer-for-woocommerce-public-display.php';
			$html = ob_get_clean();

			$this->assertSame( array( 1 ), array_map( 'intval', (array) WC()->session->get( 'encountered_bump_array' ) ), 'the bump matches the cart' );
			$this->assertSame( null !== $shown, false !== strpos( $html, 'wps_upsell_offer_main_wrapper' ) );
			$this->assertSame( $shown, WC()->session->get( Upsell_Order_Bump_Metrics::SHOWN_SESSION ) );
			$this->assertSame( null === $shown ? 0 : 1, Upsell_Order_Bump_Metrics::counter_total( 'offer_visitors', $today, $today ) );
		}
		update_option( 'wps_ubo_global_options', $options );
	}

	/**
	 * A browser is counted once per day; staff and bots are not counted.
	 */
	public function test_track_visit_once_per_day() {
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (X11; Linux x86_64) Firefox/120.0';
		wp_set_current_user( 0 );
		$today = Upsell_Order_Bump_Metrics::today();

		Upsell_Order_Bump_Metrics::track_visit();
		Upsell_Order_Bump_Metrics::track_visit(); // Cookie now set in $_COOKIE.
		$this->assertSame( 1, Upsell_Order_Bump_Metrics::counter_total( 'visitors', $today, $today ) );

		// A new browser (no cookie) counts again.
		unset( $_COOKIE[ Upsell_Order_Bump_Metrics::VISITOR_COOKIE ] );
		Upsell_Order_Bump_Metrics::track_visit();
		$this->assertSame( 2, Upsell_Order_Bump_Metrics::counter_total( 'visitors', $today, $today ) );

		// Bots are ignored.
		unset( $_COOKIE[ Upsell_Order_Bump_Metrics::VISITOR_COOKIE ] );
		$_SERVER['HTTP_USER_AGENT'] = 'Googlebot/2.1 (+http://www.google.com/bot.html)';
		Upsell_Order_Bump_Metrics::track_visit();
		$this->assertSame( 2, Upsell_Order_Bump_Metrics::counter_total( 'visitors', $today, $today ) );

		// Shop managers are ignored.
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 Firefox/120.0';
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		Upsell_Order_Bump_Metrics::track_visit();
		$this->assertSame( 2, Upsell_Order_Bump_Metrics::counter_total( 'visitors', $today, $today ) );
	}

	/**
	 * Shown bumps are remembered in the session, counted as an offer visitor once, and stamped on the order.
	 */
	public function test_bumps_shown_stamp_order() {
		wp_set_current_user( 0 );
		$today = Upsell_Order_Bump_Metrics::today();

		do_action( 'wps_ubo_bump_offers_shown', array( 2 ) );
		do_action( 'wps_ubo_bump_offers_shown', array( '1', 2 ) );

		$this->assertSame( 1, Upsell_Order_Bump_Metrics::counter_total( 'offer_visitors', $today, $today ) );
		$this->assertEqualsCanonicalizing( array( 1, 2 ), WC()->session->get( Upsell_Order_Bump_Metrics::SHOWN_SESSION ) );

		$order = wc_create_order();
		Upsell_Order_Bump_Metrics::stamp_order( $order );
		$order->save();

		$this->assertEqualsCanonicalizing( array( 1, 2 ), wc_get_order( $order->get_id() )->get_meta( Upsell_Order_Bump_Metrics::ORDER_SHOWN_META ) );
		$this->assertNull( WC()->session->get( Upsell_Order_Bump_Metrics::SHOWN_SESSION ) );
	}

	/**
	 * Results are cached until an order changes.
	 */
	public function test_cache_busted_by_order_change() {
		$today = Upsell_Order_Bump_Metrics::today();
		$this->assertSame( 0, Upsell_Order_Bump_Metrics::get( $today, $today )['orders'] );

		$o = WPS_UBO_Test_Factory::order( array( $this->p['main'] ), 'pending' );
		$this->assertSame( 0, Upsell_Order_Bump_Metrics::get( $today, $today )['orders'] );

		$o->update_status( 'completed' ); // Fires woocommerce_order_status_changed.
		$this->assertSame( 1, Upsell_Order_Bump_Metrics::get( $today, $today )['orders'] );
	}

	/**
	 * The panel renders for shop managers only, with the cards and the per-bump table.
	 */
	public function test_render_panel() {
		$this->seed_orders();

		wp_set_current_user( 0 );
		ob_start();
		Upsell_Order_Bump_Metrics::render_panel();
		$this->assertSame( '', ob_get_clean() );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$_GET['wps_range'] = '7';
		ob_start();
		do_action( 'wps_ubo_reporting_panel_before' );
		$html = ob_get_clean();
		unset( $_GET['wps_range'] );

		$this->assertStringContainsString( 'Revenue per visitor', $html );
		$this->assertStringContainsString( 'data-metric="aov_lift"', $html );
		$this->assertStringContainsString( 'Socks bump', $html );
		$this->assertStringContainsString( '50.0%', $html );
		$this->assertStringContainsString( '(+62.5%)', $html );
	}
}
