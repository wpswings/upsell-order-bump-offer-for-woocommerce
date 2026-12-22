<?php
/**
 * WPS-8873 Cart Recovery on by default for new stores + setup wizard.
 *
 * @package Upsell_Order_Bump_Offer_For_Woocommerce/Tests
 */

/**
 * Cart recovery wizard tests.
 *
 * @covers Upsell_Order_Bump_Acr_Db
 * @covers Upsell_Order_Bump_Acr_Admin
 */
class Acr_Wizard_Test extends WPS_UBO_Test_Case {

	/**
	 * Tear down.
	 */
	public function tear_down() {
		delete_option( Upsell_Order_Bump_Acr_Db::WIZARD_OPTION );
		delete_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION );
		remove_all_filters( 'wps_ubo_acr_enable_on_install' );
		parent::tear_down();
	}

	/**
	 * Fresh store: recovery starts on.
	 */
	public function test_new_store_installs_enabled() {
		delete_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION );
		add_filter( 'wps_ubo_acr_enable_on_install', '__return_true' );
		Upsell_Order_Bump_Acr_Db::install();
		$this->assertTrue( Upsell_Order_Bump_Acr_Db::is_enabled() );
	}

	/**
	 * Store that already used the plugin: stays off.
	 */
	public function test_existing_store_installs_disabled() {
		delete_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION );
		update_option( 'wps_ubo_global_options', array( 'wps_bump_enable_plugin' => 'on' ) );
		$this->assertFalse( Upsell_Order_Bump_Acr_Db::is_new_store() );
		Upsell_Order_Bump_Acr_Db::install();
		$this->assertFalse( Upsell_Order_Bump_Acr_Db::is_enabled() );
	}

	/**
	 * New store detection.
	 */
	public function test_is_new_store() {
		delete_option( 'wps_ubo_global_options' );
		delete_option( 'wps_ubo_bump_list' );
		delete_option( 'wps_wocuf_funnels_list' );
		delete_option( 'wps_wocuf_pro_funnels_list' );
		$this->assertTrue( Upsell_Order_Bump_Acr_Db::is_new_store() );
		update_option( 'wps_ubo_bump_list', array( 1 => array( 'x' => 1 ) ) );
		$this->assertFalse( Upsell_Order_Bump_Acr_Db::is_new_store() );
	}

	/**
	 * An existing install keeps its saved state.
	 */
	public function test_install_keeps_saved_settings() {
		$settings            = Upsell_Order_Bump_Acr_Db::default_settings();
		$settings['enabled'] = 'off';
		update_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, $settings );
		add_filter( 'wps_ubo_acr_enable_on_install', '__return_true' );
		Upsell_Order_Bump_Acr_Db::install();
		$this->assertFalse( Upsell_Order_Bump_Acr_Db::is_enabled() );
	}

	/**
	 * Wizard answers are merged; email texts are kept.
	 */
	public function test_apply_wizard() {
		$current                        = Upsell_Order_Bump_Acr_Db::default_settings();
		$current['steps'][0]['subject'] = 'Custom subject';

		$out = Upsell_Order_Bump_Acr_Admin::apply_wizard(
			$current,
			array(
				'enabled'         => 'on',
				'abandon_minutes' => '45',
				'capture_guests'  => 'on',
				'offer_source'    => 'fixed',
				'offer_discount'  => '20',
				'steps'           => array(
					array(
						'enabled' => 'on',
						'delay'   => '2',
						'unit'    => 'hours',
					),
					array(),
					array(
						'enabled' => 'on',
						'delay'   => '5',
						'unit'    => 'days',
						'coupon'  => '15',
					),
				),
			)
		);
		$this->assertSame( 'on', $out['enabled'] );
		$this->assertSame( 45, $out['abandon_minutes'] );
		$this->assertSame( 'fixed', $out['offer_source'] );
		$this->assertSame( 20, $out['offer_discount'] );
		$this->assertSame( 'off', $out['checkout_offer'] );
		$this->assertSame( 2, $out['steps'][0]['delay'] );
		$this->assertSame( 'Custom subject', $out['steps'][0]['subject'] );
		$this->assertSame( 'off', $out['steps'][1]['enabled'] );
		$this->assertSame( 15, $out['steps'][2]['coupon'] );
	}

	/**
	 * Wizard post saves, marks done and turns recovery on.
	 */
	public function test_wizard_post() {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $admin );
		update_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, Upsell_Order_Bump_Acr_Db::default_settings() );

		$_POST    = array(
			'wps_ubo_acr_action' => 'wizard',
			'wps_ubo_acr_nonce'  => wp_create_nonce( Upsell_Order_Bump_Acr_Admin::NONCE_ACTION ),
			'acr'                => array(
				'enabled'         => 'on',
				'abandon_minutes' => '30',
				'steps'           => array( array( 'enabled' => 'on' ) ),
			),
		);
		$_REQUEST = $_POST;
		$location = $this->redirect_of( array( new Upsell_Order_Bump_Acr_Admin( '3.2.0' ), 'handle_post' ) );
		$_POST    = array();
		$_REQUEST = array();

		$this->assertStringContainsString( 'acr_notice=wizard_done', (string) $location );
		$this->assertTrue( Upsell_Order_Bump_Acr_Db::is_enabled() );
		$this->assertTrue( Upsell_Order_Bump_Acr_Db::wizard_done() );
	}

	/**
	 * "Always the same product" without a product: answers are kept, but recovery does not go live.
	 */
	public function test_wizard_needs_fixed_product() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		update_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, Upsell_Order_Bump_Acr_Db::default_settings() );
		$product = WPS_UBO_Test_Factory::simple_product();
		foreach ( array( '' => 'wizard_product', (string) $product->get_id() => 'wizard_done' ) as $id => $notice ) {
			$_POST    = array(
				'wps_ubo_acr_action' => 'wizard',
				'wps_ubo_acr_nonce'  => wp_create_nonce( Upsell_Order_Bump_Acr_Admin::NONCE_ACTION ),
				'acr'                => array(
					'enabled'         => 'on',
					'abandon_minutes' => '40',
					'offer_source'    => 'fixed',
					'offer_product'   => (string) $id,
				),
			);
			$_REQUEST = $_POST;
			$location = $this->redirect_of( array( new Upsell_Order_Bump_Acr_Admin( '3.2.0' ), 'handle_post' ) );
			$_POST    = array();
			$_REQUEST = array();

			$this->assertStringContainsString( 'acr_notice=' . $notice, (string) $location );
			$this->assertSame( 'wizard_done' === $notice, Upsell_Order_Bump_Acr_Db::is_enabled() );
			$this->assertSame( 'wizard_done' === $notice, Upsell_Order_Bump_Acr_Db::wizard_done() );
			$this->assertSame( 40, Upsell_Order_Bump_Acr_Db::get_settings()['abandon_minutes'] );
		}
	}

	/**
	 * Every email of a longer sequence has a name.
	 */
	public function test_wizard_names_all_emails() {
		$settings            = Upsell_Order_Bump_Acr_Db::default_settings();
		$settings['steps'][] = $settings['steps'][0];
		$external            = false;
		$reco_on             = false;
		$wizard_done         = false;
		$notice              = '';
		ob_start();
		include dirname( __DIR__, 3 ) . '/admin/partials/templates/wps-ubo-acr-wizard.php';
		$html = ob_get_clean();
		$this->assertStringContainsString( '<strong>Email 4</strong>', $html );
		$this->assertStringNotContainsString( '<strong></strong>', $html );
	}

	/**
	 * Setup notice: shown while off and not set up, hidden after.
	 */
	public function test_setup_notice() {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $admin );
		set_current_screen( 'plugins' );
		update_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, Upsell_Order_Bump_Acr_Db::default_settings() );
		$admin_ui = new Upsell_Order_Bump_Acr_Admin( '3.2.0' );

		ob_start();
		$admin_ui->setup_notice();
		$this->assertStringContainsString( 'acr_section=setup', ob_get_clean() );

		update_option( Upsell_Order_Bump_Acr_Db::WIZARD_OPTION, 1 );
		ob_start();
		$admin_ui->setup_notice();
		$this->assertSame( '', ob_get_clean() );
		set_current_screen( 'front' );
	}
}
