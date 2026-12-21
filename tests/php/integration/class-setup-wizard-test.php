<?php
/**
 * WPS-8894 Setup wizard: activation redirect, step saving into the real settings,
 * first order bump creation, navigation and skip.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Setup wizard tests.
 *
 * @covers Upsell_Order_Bump_Setup_Wizard
 */
class Setup_Wizard_Test extends WPS_UBO_Test_Case {

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		delete_option( Upsell_Order_Bump_Setup_Wizard::OPTION );
		delete_transient( Upsell_Order_Bump_Setup_Wizard::REDIRECT );
		delete_option( 'wps_ubo_bump_list' );
		delete_option( 'wps_ubo_global_options' );
		delete_option( 'wps_upsell_analytics_configuration' );
		delete_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION );
		unset( $_GET['activate-multi'], $_GET['page'] );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	/**
	 * Tear down.
	 */
	public function tear_down() {
		unset( $_GET['activate-multi'], $_GET['page'], $_GET['step'] );
		parent::tear_down();
	}

	/**
	 * First activation queues the redirect once; a second activation does not.
	 */
	public function test_redirect_only_on_first_activation() {
		Upsell_Order_Bump_Setup_Wizard::on_activation();
		$this->assertNotEmpty( get_transient( Upsell_Order_Bump_Setup_Wizard::REDIRECT ) );
		$this->assertTrue( Upsell_Order_Bump_Setup_Wizard::should_redirect() );
		$this->assertSame( 'pending', Upsell_Order_Bump_Setup_Wizard::state()['status'] );

		delete_transient( Upsell_Order_Bump_Setup_Wizard::REDIRECT );
		Upsell_Order_Bump_Setup_Wizard::on_activation();
		$this->assertFalse( get_transient( Upsell_Order_Bump_Setup_Wizard::REDIRECT ) );
	}

	/**
	 * A store that already has bumps (upgrade) is not redirected.
	 */
	public function test_no_redirect_for_existing_store() {
		update_option( 'wps_ubo_bump_list', array( 1 => array( 'wps_upsell_bump_name' => 'Old' ) ) );
		Upsell_Order_Bump_Setup_Wizard::on_activation();
		$this->assertFalse( get_transient( Upsell_Order_Bump_Setup_Wizard::REDIRECT ) );
		$this->assertSame( 'skipped', Upsell_Order_Bump_Setup_Wizard::state()['status'] );
	}

	/**
	 * No redirect on bulk activation, for users without the capability, or once skipped.
	 */
	public function test_redirect_guards() {
		Upsell_Order_Bump_Setup_Wizard::on_activation();

		$_GET['activate-multi'] = 'true';
		$this->assertFalse( Upsell_Order_Bump_Setup_Wizard::should_redirect() );
		$this->assertFalse( get_transient( Upsell_Order_Bump_Setup_Wizard::REDIRECT ), 'Bulk activation drops the redirect.' );
		unset( $_GET['activate-multi'] );

		set_transient( Upsell_Order_Bump_Setup_Wizard::REDIRECT, 1, 60 );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertFalse( Upsell_Order_Bump_Setup_Wizard::should_redirect() );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		Upsell_Order_Bump_Setup_Wizard::update_state( array( 'status' => 'skipped' ) );
		$this->assertFalse( Upsell_Order_Bump_Setup_Wizard::should_redirect() );
	}

	/**
	 * Step 1 writes the real global options and keeps others untouched.
	 */
	public function test_save_basics() {
		update_option( 'wps_ubo_global_options', array( 'wps_bump_order_bump_limit' => '3' ) );
		Upsell_Order_Bump_Setup_Wizard::save_basics(
			array(
				'wps_ubo_offer_location'   => '_before_place_order_button',
				'wps_ubo_offer_price_html' => 'sale_to_offer',
			)
		);
		$options = get_option( 'wps_ubo_global_options' );
		$this->assertSame( '_before_place_order_button', $options['wps_ubo_offer_location'] );
		$this->assertSame( 'sale_to_offer', $options['wps_ubo_offer_price_html'] );
		$this->assertSame( '3', $options['wps_bump_order_bump_limit'] );
		$this->assertSame( 'sale', get_option( 'wps_upsell_global_options' )['offer_price_html_type'] );

		// Invalid values are ignored.
		Upsell_Order_Bump_Setup_Wizard::save_basics( array( 'wps_ubo_offer_location' => '<script>' ) );
		$this->assertSame( '_before_place_order_button', get_option( 'wps_ubo_global_options' )['wps_ubo_offer_location'] );
	}

	/**
	 * Step 2 switches the funnel builder (both options) and cart recovery.
	 */
	public function test_save_modules() {
		Upsell_Order_Bump_Setup_Wizard::save_modules(
			array(
				'wps_ubo_modules' => array( 'cart_recovery' => '1' ),
			)
		);
		$this->assertSame( 'off', get_option( 'wps_ubo_global_options' )['wps_bump_enable_plugin'] );
		$this->assertSame( 'off', get_option( 'wps_upsell_lite_global_options' )['wps_wocuf_enable_plugin'] );
		$this->assertTrue( Upsell_Order_Bump_Acr_Db::is_enabled() );

		Upsell_Order_Bump_Setup_Wizard::save_modules(
			array(
				'wps_ubo_modules' => array( 'funnel' => '1' ),
			)
		);
		$this->assertSame( 'on', get_option( 'wps_ubo_global_options' )['wps_bump_enable_plugin'] );
		$this->assertSame( 'on', get_option( 'wps_upsell_lite_global_options' )['wps_wocuf_enable_plugin'] );
		$this->assertFalse( Upsell_Order_Bump_Acr_Db::is_enabled() );

		$modules = Upsell_Order_Bump_Setup_Wizard::modules();
		$this->assertArrayHasKey( 'funnel', $modules );
		$this->assertArrayHasKey( 'cart_recovery', $modules );
		$this->assertSame( class_exists( 'Upsell_Order_Bump_Slide_Cart' ), isset( $modules['slide_cart'] ) );
	}

	/**
	 * Step 3 creates a bump the plugin can read, with the editor's structure.
	 */
	public function test_create_bump() {
		$offer  = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '20' ) );
		$target = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '45' ) );
		$cat    = self::factory()->term->create( array( 'taxonomy' => 'product_cat' ) );

		$id = Upsell_Order_Bump_Setup_Wizard::create_bump(
			array(
				'wps_ubo_bump_name'         => 'Beanie add-on',
				'wps_ubo_offer_product'     => $offer->get_id(),
				'wps_ubo_price_type'        => '%',
				'wps_ubo_discount'          => '15',
				'wps_ubo_target_ids'        => array( $target->get_id(), 999999 ),
				'wps_ubo_target_categories' => array( $cat ),
				'wps_ubo_bump_live'         => '1',
			)
		);
		$this->assertSame( 1, $id );
		$bump = get_option( 'wps_ubo_bump_list' )[1];
		$this->assertSame( 'yes', $bump['wps_upsell_bump_status'] );
		$this->assertSame( 'Beanie add-on', $bump['wps_upsell_bump_name'] );
		$this->assertSame( (string) $offer->get_id(), $bump['wps_upsell_bump_products_in_offer'] );
		$this->assertSame( '15', $bump['wps_upsell_bump_offer_discount_price'] );
		$this->assertSame( '%', $bump['wps_upsell_offer_price_type'] );
		$this->assertSame( array( (string) $target->get_id() ), $bump['wps_upsell_bump_target_ids'], 'Unknown products are dropped.' );
		$this->assertSame( array( (string) $cat ), $bump['wps_upsell_bump_target_categories'] );
		$this->assertSame( array( '0' ), $bump['wps_upsell_bump_schedule'] );
		$this->assertSame( wps_ubo_lite_offer_template_1(), $bump['design_css'] );
		$this->assertSame( wps_ubo_lite_offer_default_text(), $bump['design_text'] );
		$this->assertSame( 0, $bump['offer_view_count'] );
	}

	/**
	 * Step 3 validation.
	 */
	public function test_create_bump_validation() {
		$offer  = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '20' ) );
		$target = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '45' ) );
		$base   = array(
			'wps_ubo_offer_product' => $offer->get_id(),
			'wps_ubo_discount'      => '10',
			'wps_ubo_target_ids'    => array( $target->get_id() ),
		);

		$this->assertSame( 'offer_product', Upsell_Order_Bump_Setup_Wizard::create_bump( array_merge( $base, array( 'wps_ubo_offer_product' => 0 ) ) )->get_error_code() );
		$this->assertSame( 'discount', Upsell_Order_Bump_Setup_Wizard::create_bump( array_merge( $base, array( 'wps_ubo_discount' => '120' ) ) )->get_error_code() );
		$this->assertSame( 'discount', Upsell_Order_Bump_Setup_Wizard::create_bump( array_merge( $base, array( 'wps_ubo_discount' => '-1' ) ) )->get_error_code() );
		$this->assertSame( 'targets', Upsell_Order_Bump_Setup_Wizard::create_bump( array_merge( $base, array( 'wps_ubo_target_ids' => array() ) ) )->get_error_code() );

		// Fixed price above 100 is fine; saved switched off when "live" is unticked.
		$id = Upsell_Order_Bump_Setup_Wizard::create_bump( array_merge( $base, array( 'wps_ubo_price_type' => 'fixed', 'wps_ubo_discount' => '150' ) ) );
		$this->assertIsInt( $id );
		$bump = get_option( 'wps_ubo_bump_list' )[ $id ];
		$this->assertSame( 'fixed', $bump['wps_upsell_offer_price_type'] );
		$this->assertSame( 'no', $bump['wps_upsell_bump_status'] );
		$this->assertNotEmpty( $bump['wps_upsell_bump_name'] );
	}

	/**
	 * The free plugin keeps one bump: a second one is refused unless Pro is active.
	 */
	public function test_bump_limit_without_pro() {
		if ( wps_ubo_lite_if_pro_exists() ) {
			$this->markTestSkipped( 'Pro is active.' );
		}
		update_option( 'wps_ubo_bump_list', array( 1 => array( 'wps_upsell_bump_name' => 'Existing' ) ) );
		$this->assertFalse( Upsell_Order_Bump_Setup_Wizard::can_add_bump() );
		$offer = WPS_UBO_Test_Factory::simple_product( array( 'regular_price' => '20' ) );
		$this->assertSame(
			'bump_limit',
			Upsell_Order_Bump_Setup_Wizard::create_bump(
				array(
					'wps_ubo_offer_product' => $offer->get_id(),
					'wps_ubo_discount'      => '10',
					'wps_ubo_target_ids'    => array( $offer->get_id() ),
				)
			)->get_error_code()
		);

		// The step still moves on for a store that already has its bump.
		$result = Upsell_Order_Bump_Setup_Wizard::process(
			'save',
			array(
				'wps_ubo_wizard_step'     => 'offer',
				'wps_ubo_wizard_existing' => '1',
			)
		);
		$this->assertSame( '', $result['error'] );
		$this->assertStringContainsString( 'step=tracking', $result['redirect'] );
	}

	/**
	 * Step 4 writes the option the Tracking screens use.
	 */
	public function test_save_tracking() {
		Upsell_Order_Bump_Setup_Wizard::save_tracking(
			array(
				'wps_ubo_ga_id'        => ' g-abc123<x> ',
				'wps_ubo_ga_enable'    => '1',
				'wps_ubo_pixel_id'     => '1234 5678',
				'wps_ubo_pixel_enable' => '',
			)
		);
		$saved = get_option( 'wps_upsell_analytics_configuration' );
		$this->assertSame( 'G-ABC123X', $saved['google-analytics']['ga_account_id'] );
		$this->assertSame( 'yes', $saved['google-analytics']['enable_ga_gst'] );
		$this->assertSame( 'yes', $saved['google-analytics']['enable_purchase_event'] );
		$this->assertSame( '12345678', $saved['facebook-pixel']['pixel_account_id'] );
		$this->assertSame( 'no', $saved['facebook-pixel']['enable_pixel_basecode'] );

		// Empty IDs never switch tracking on.
		Upsell_Order_Bump_Setup_Wizard::save_tracking( array( 'wps_ubo_ga_enable' => '1' ) );
		$this->assertSame( 'no', get_option( 'wps_upsell_analytics_configuration' )['google-analytics']['enable_ga_gst'] );
	}

	/**
	 * Save / skip move forward, errors stay on the step, exit marks setup skipped.
	 */
	public function test_process_navigation() {
		$result = Upsell_Order_Bump_Setup_Wizard::process( 'save', array( 'wps_ubo_wizard_step' => 'welcome' ) );
		$this->assertStringContainsString( 'step=modules', $result['redirect'] );
		$this->assertContains( 'welcome', Upsell_Order_Bump_Setup_Wizard::state()['completed'] );

		$result = Upsell_Order_Bump_Setup_Wizard::process( 'skip_step', array( 'wps_ubo_wizard_step' => 'modules' ) );
		$this->assertStringContainsString( 'step=offer', $result['redirect'] );
		$this->assertNotContains( 'modules', Upsell_Order_Bump_Setup_Wizard::state()['completed'] );

		$result = Upsell_Order_Bump_Setup_Wizard::process( 'save', array( 'wps_ubo_wizard_step' => 'offer' ) );
		$this->assertSame( 'offer_product', $result['error'] );
		$this->assertStringContainsString( 'step=offer', $result['redirect'] );
		$this->assertStringContainsString( 'wizard_error=offer_product', $result['redirect'] );

		$result = Upsell_Order_Bump_Setup_Wizard::process( 'save', array( 'wps_ubo_wizard_step' => 'tracking' ) );
		$this->assertStringContainsString( 'step=done', $result['redirect'] );
		$this->assertSame( 'completed', Upsell_Order_Bump_Setup_Wizard::state()['status'] );

		// Exit after completion keeps "completed"; exit before marks "skipped".
		Upsell_Order_Bump_Setup_Wizard::process( 'exit', array() );
		$this->assertSame( 'completed', Upsell_Order_Bump_Setup_Wizard::state()['status'] );
		delete_option( Upsell_Order_Bump_Setup_Wizard::OPTION );
		$result = Upsell_Order_Bump_Setup_Wizard::process( 'exit', array() );
		$this->assertSame( 'skipped', Upsell_Order_Bump_Setup_Wizard::state()['status'] );
		$this->assertStringContainsString( 'tab=general-setting', $result['redirect'] );
	}

	/**
	 * Current step falls back to the first unfinished one; unknown steps are ignored.
	 */
	public function test_current_step_and_links() {
		$this->assertSame( 'welcome', Upsell_Order_Bump_Setup_Wizard::current_step() );
		Upsell_Order_Bump_Setup_Wizard::complete_step( 'welcome' );
		$this->assertSame( 'modules', Upsell_Order_Bump_Setup_Wizard::current_step() );
		$_GET['step'] = 'tracking';
		$this->assertSame( 'tracking', Upsell_Order_Bump_Setup_Wizard::current_step() );
		$_GET['step'] = 'nope';
		$this->assertSame( 'modules', Upsell_Order_Bump_Setup_Wizard::current_step() );

		$links = Upsell_Order_Bump_Setup_Wizard::plugin_action_links( array( 'deactivate' => 'x' ) );
		$this->assertArrayHasKey( 'wps_ubo_setup_wizard', $links );
		$this->assertStringContainsString( 'page=wps-ubo-setup-wizard', $links['wps_ubo_setup_wizard'] );
	}

	/**
	 * The page renders every step without notices.
	 */
	public function test_render_steps() {
		foreach ( array_keys( Upsell_Order_Bump_Setup_Wizard::steps() ) as $step ) {
			$_GET['step'] = $step;
			ob_start();
			Upsell_Order_Bump_Setup_Wizard::render();
			$html = ob_get_clean();
			$this->assertStringContainsString( 'wps-ubo-wizard', $html, $step );
			$this->assertStringContainsString( 'aria-current="step"', $html, $step );
		}
	}
}
