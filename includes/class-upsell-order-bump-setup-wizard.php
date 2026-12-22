<?php
/**
 * Multi-step setup wizard: shown once after the first activation, skippable and
 * re-launchable from the settings screen and the Plugins list.
 *
 * Steps: Welcome & store basics → Modules → First offer (order bump) → Tracking → Done.
 * Every step writes the options the regular settings screens already use, so the wizard
 * is only a shortcut: nothing it saves is wizard-specific except its own progress.
 *
 * @link       https://wpswings.com/
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Setup wizard.
 */
class Upsell_Order_Bump_Setup_Wizard {

	const PAGE          = 'wps-ubo-setup-wizard';
	const SETTINGS_PAGE = 'upsell-order-bump-offer-for-woocommerce-setting';
	const OPTION        = 'wps_ubo_setup_wizard';
	const REDIRECT      = 'wps_ubo_setup_wizard_redirect';
	const NONCE         = 'wps_ubo_setup_wizard';
	const CAPABILITY    = 'manage_woocommerce';
	const DOCS_URL      = 'https://docs.wpswings.com/upsell-order-bump-offer-for-woocommerce/?utm_source=wpswings-order-bump-doc&utm_medium=order-bump-org-backend&utm_campaign=setup-wizard';

	/**
	 * Admin page hook suffix.
	 *
	 * @var string
	 */
	private static $hook_suffix = '';

	/**
	 * Wizard steps, in order.
	 *
	 * @return array slug => label.
	 */
	public static function steps() {
		return array(
			'welcome'  => __( 'Store basics', 'upsell-order-bump-offer-for-woocommerce' ),
			'modules'  => __( 'Modules', 'upsell-order-bump-offer-for-woocommerce' ),
			'offer'    => __( 'First offer', 'upsell-order-bump-offer-for-woocommerce' ),
			'tracking' => __( 'Tracking', 'upsell-order-bump-offer-for-woocommerce' ),
			'done'     => __( 'Done', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * Saved progress, with defaults.
	 *
	 * @return array
	 */
	public static function state() {
		$saved = get_option( self::OPTION, false );
		$state = wp_parse_args(
			is_array( $saved ) ? $saved : array(),
			array(
				// pending | skipped | completed. Nothing saved in a store that already has offers: the
				// plugin was updated ( no activation ), so it is set up already.
				'status'    => false === $saved && self::has_offers() ? 'skipped' : 'pending',
				'completed' => array(),
				'bump_id'   => 0,
				'updated'   => 0,
			)
		);
		$state['completed'] = array_values( array_intersect( array_keys( self::steps() ), (array) $state['completed'] ) );
		return $state;
	}

	/**
	 * Whether the store already has order bumps or upsell funnels.
	 *
	 * @return bool
	 */
	private static function has_offers() {
		return ! empty( get_option( 'wps_ubo_bump_list', array() ) )
			|| ! empty( get_option( 'wps_wocuf_funnels_list', array() ) )
			|| ! empty( get_option( 'wps_wocuf_pro_funnels_list', array() ) );
	}

	/**
	 * Save progress.
	 *
	 * @param array $changes Keys to change.
	 * @return array New state.
	 */
	public static function update_state( $changes ) {
		$state            = array_merge( self::state(), $changes );
		$state['updated'] = time();
		update_option( self::OPTION, $state, false );
		return $state;
	}

	/**
	 * Mark a step completed.
	 *
	 * @param string $step Step slug.
	 * @return void
	 */
	public static function complete_step( $step ) {
		$state = self::state();
		if ( ! in_array( $step, $state['completed'], true ) ) {
			$state['completed'][] = $step;
		}
		$changes = array( 'completed' => $state['completed'] );
		if ( 'done' === $step ) {
			$changes['status'] = 'completed';
		}
		self::update_state( $changes );
	}

	/**
	 * Wizard URL.
	 *
	 * @param string $step Step slug (optional).
	 * @return string
	 */
	public static function url( $step = '' ) {
		$args = array( 'page' => self::PAGE );
		if ( '' !== $step ) {
			$args['step'] = $step;
		}
		return add_query_arg( $args, admin_url( 'admin.php' ) );
	}

	/**
	 * Settings screen URL.
	 *
	 * @param string $tab Tab.
	 * @return string
	 */
	public static function settings_url( $tab = 'general-setting' ) {
		return add_query_arg(
			array(
				'page' => self::SETTINGS_PAGE,
				'tab'  => $tab,
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Current step from the request (falls back to the first not yet completed step).
	 *
	 * @return string
	 */
	public static function current_step() {
		$steps = array_keys( self::steps() );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only navigation.
		$step = isset( $_GET['step'] ) ? sanitize_key( wp_unslash( $_GET['step'] ) ) : '';
		if ( in_array( $step, $steps, true ) ) {
			return $step;
		}
		$state = self::state();
		foreach ( $steps as $slug ) {
			if ( 'done' !== $slug && ! in_array( $slug, $state['completed'], true ) ) {
				return $slug;
			}
		}
		return 'welcome';
	}

	/**
	 * Step after / before the given one.
	 *
	 * @param string $step   Step slug.
	 * @param int    $offset +1 next, -1 previous.
	 * @return string Empty when out of range.
	 */
	public static function sibling( $step, $offset ) {
		$steps = array_keys( self::steps() );
		$index = array_search( $step, $steps, true );
		if ( false === $index || ! isset( $steps[ $index + $offset ] ) ) {
			return '';
		}
		return $steps[ $index + $offset ];
	}

	/* ------------------------------------------------------------------ */
	/* Activation redirect                                                 */
	/* ------------------------------------------------------------------ */

	/**
	 * On activation: queue the one-time redirect, only on a first install (the wizard has
	 * never run) and only for a store that has no order bump yet.
	 *
	 * @return void
	 */
	public static function on_activation() {
		if ( false !== get_option( self::OPTION, false ) ) {
			return;
		}
		if ( self::has_offers() ) {
			// Existing store upgrading: no redirect, the wizard stays available from settings.
			self::update_state( array( 'status' => 'skipped' ) );
			return;
		}
		self::update_state( array( 'status' => 'pending' ) );
		set_transient( self::REDIRECT, 1, 60 );
	}

	/**
	 * Whether the queued redirect should run on this request.
	 *
	 * @return bool
	 */
	public static function should_redirect() {
		if ( ! get_transient( self::REDIRECT ) ) {
			return false;
		}
		if ( wp_doing_ajax() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return false;
		}
		if ( is_network_admin() || ! current_user_can( self::CAPABILITY ) ) {
			return false;
		}
		// Bulk activation (several plugins at once): do not hijack the screen.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
		if ( isset( $_GET['activate-multi'] ) ) {
			delete_transient( self::REDIRECT );
			return false;
		}
		// Already on the wizard.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
		if ( isset( $_GET['page'] ) && self::PAGE === $_GET['page'] ) {
			delete_transient( self::REDIRECT );
			return false;
		}
		return 'pending' === self::state()['status'];
	}

	/**
	 * Redirect once to the wizard after activation.
	 *
	 * @return void
	 */
	public static function maybe_redirect() {
		if ( ! self::should_redirect() ) {
			return;
		}
		delete_transient( self::REDIRECT );
		wp_safe_redirect( self::url() );
		exit;
	}

	/* ------------------------------------------------------------------ */
	/* Admin wiring                                                        */
	/* ------------------------------------------------------------------ */

	/**
	 * Register the (hidden) wizard page.
	 *
	 * @return void
	 */
	public static function register_page() {
		self::$hook_suffix = (string) add_submenu_page(
			self::SETTINGS_PAGE,
			__( 'Setup Wizard', 'upsell-order-bump-offer-for-woocommerce' ),
			__( 'Setup Wizard', 'upsell-order-bump-offer-for-woocommerce' ),
			self::CAPABILITY,
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Keep the page out of the menu (it is reached from links), after access checks ran.
	 *
	 * @return void
	 */
	public static function hide_menu_item() {
		remove_submenu_page( self::SETTINGS_PAGE, self::PAGE );
	}

	/**
	 * "Setup wizard" link on the Plugins screen.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	public static function plugin_action_links( $links ) {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return $links;
		}
		$link = '<a href="' . esc_url( self::url( 'welcome' ) ) . '">' . esc_html__( 'Setup wizard', 'upsell-order-bump-offer-for-woocommerce' ) . '</a>';
		return array_merge( array( 'wps_ubo_setup_wizard' => $link ), (array) $links );
	}

	/**
	 * "Setup Wizard" entry in the settings tab bar.
	 *
	 * @return void
	 */
	public static function render_tab_link() {
		?>
		<a class="nav-tab wps-ubo-wizard-tab" href="<?php echo esc_url( self::url( 'welcome' ) ); ?>">
			<span class="dashicons dashicons-admin-generic" aria-hidden="true"></span>
			<?php esc_html_e( 'Setup Wizard', 'upsell-order-bump-offer-for-woocommerce' ); ?>
		</a>
		<?php
	}

	/**
	 * Banner on the plugin settings screen while setup is unfinished.
	 * Uses its own class: the settings screen hides `.notice`.
	 *
	 * @return void
	 */
	public static function settings_banner() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( self::SETTINGS_PAGE !== $page || ! current_user_can( self::CAPABILITY ) || 'pending' !== self::state()['status'] ) {
			return;
		}
		?>
		<div class="wps-ubo-wizard-banner" role="region" aria-label="<?php esc_attr_e( 'Setup', 'upsell-order-bump-offer-for-woocommerce' ); ?>" style="margin:15px 20px 0 2px;padding:12px 16px;background:#fff;border-left:4px solid #2271b1;box-shadow:0 1px 1px rgba(0,0,0,.04);display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
			<strong><?php esc_html_e( 'Finish setting up Upsell Funnel Builder in a few steps.', 'upsell-order-bump-offer-for-woocommerce' ); ?></strong>
			<a class="button button-primary" href="<?php echo esc_url( self::url() ); ?>"><?php esc_html_e( 'Run setup wizard', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
			<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'wps_ubo_wizard_action', 'dismiss', self::url() ), self::NONCE ) ); ?>"><?php esc_html_e( 'Dismiss', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		</div>
		<?php
	}

	/**
	 * Assets on the wizard page.
	 *
	 * @param string $hook_suffix Current admin page.
	 * @return void
	 */
	public static function enqueue_assets( $hook_suffix ) {
		if ( '' === self::$hook_suffix || $hook_suffix !== self::$hook_suffix ) {
			return;
		}
		$base = plugin_dir_url( __DIR__ );
		$ver  = defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION' ) ? UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION : '3.2.0';
		wp_enqueue_style( 'wps-ubo-setup-wizard', $base . 'admin/css/wps-ubo-setup-wizard.css', array(), $ver );
		$deps = array( 'jquery' );
		if ( wp_script_is( 'wc-enhanced-select', 'registered' ) ) {
			wp_enqueue_style( 'woocommerce_admin_styles' );
			$deps[] = 'wc-enhanced-select';
		}
		wp_enqueue_script( 'wps-ubo-setup-wizard', $base . 'admin/js/wps-ubo-setup-wizard.js', $deps, $ver, true );
		wp_localize_script(
			'wps-ubo-setup-wizard',
			'wpsUboWizard',
			array(
				'currency' => function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol() ) : '',
			)
		);
	}

	/* ------------------------------------------------------------------ */
	/* Form handling                                                       */
	/* ------------------------------------------------------------------ */

	/**
	 * Handle a wizard step submit / skip / dismiss, then redirect (post-redirect-get).
	 *
	 * @return void
	 */
	public static function handle_request() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- checked below before acting.
		$page = isset( $_REQUEST['page'] ) ? sanitize_key( wp_unslash( $_REQUEST['page'] ) ) : '';
		if ( self::PAGE !== $page ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- checked below before acting.
		$action = isset( $_REQUEST['wps_ubo_wizard_action'] ) ? sanitize_key( wp_unslash( $_REQUEST['wps_ubo_wizard_action'] ) ) : '';
		if ( '' === $action ) {
			return;
		}
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'upsell-order-bump-offer-for-woocommerce' ), 403 );
		}
		check_admin_referer( self::NONCE );

		$result = self::process( $action, wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field in process().
		wp_safe_redirect( $result['redirect'] );
		exit;
	}

	/**
	 * Process an action (separate from the request for testing).
	 *
	 * @param string $action Action: dismiss | exit | skip_step | save.
	 * @param array  $data   Unslashed POST data.
	 * @return array { redirect: string, error: string }
	 */
	public static function process( $action, $data ) {
		$data = is_array( $data ) ? $data : array();
		$step = isset( $data['wps_ubo_wizard_step'] ) ? sanitize_key( $data['wps_ubo_wizard_step'] ) : '';
		if ( ! array_key_exists( $step, self::steps() ) ) {
			$step = '';
		}

		switch ( $action ) {
			case 'dismiss':
			case 'exit':
				if ( 'completed' !== self::state()['status'] ) {
					self::update_state( array( 'status' => 'skipped' ) );
				}
				return array(
					'redirect' => self::settings_url(),
					'error'    => '',
				);

			case 'skip_step':
				$next = '' !== $step ? self::sibling( $step, 1 ) : 'welcome';
				if ( 'done' === $next ) {
					self::complete_step( 'done' );
				}
				return array(
					'redirect' => self::url( $next ? $next : 'done' ),
					'error'    => '',
				);

			case 'save':
				$error = '';
				switch ( $step ) {
					case 'welcome':
						self::save_basics( $data );
						break;
					case 'modules':
						self::save_modules( $data );
						break;
					case 'offer':
						if ( ! empty( $data['wps_ubo_wizard_existing'] ) && ! self::can_add_bump() ) {
							break; // Store already has its bump: nothing to create.
						}
						$id = self::create_bump( $data );
						if ( is_wp_error( $id ) ) {
							$error = $id->get_error_code();
							// Shown again next to the error message.
							set_transient( self::offer_input_key(), self::clean_offer_input( $data ), 10 * MINUTE_IN_SECONDS );
						} else {
							delete_transient( self::offer_input_key() );
							self::update_state( array( 'bump_id' => $id ) );
						}
						break;
					case 'tracking':
						self::save_tracking( $data );
						break;
				}
				if ( '' !== $error ) {
					return array(
						'redirect' => add_query_arg( 'wizard_error', $error, self::url( $step ) ),
						'error'    => $error,
					);
				}
				if ( '' !== $step ) {
					self::complete_step( $step );
				}
				$next = '' !== $step ? self::sibling( $step, 1 ) : 'welcome';
				if ( 'done' === $next ) {
					self::complete_step( 'done' );
				}
				return array(
					'redirect' => self::url( $next ? $next : 'done' ),
					'error'    => '',
				);
		}

		return array(
			'redirect' => self::url( $step ),
			'error'    => '',
		);
	}

	/* ------------------------------------------------------------------ */
	/* Step 1: store basics                                                */
	/* ------------------------------------------------------------------ */

	/**
	 * Bump locations offered by the settings screen.
	 *
	 * @return array
	 */
	public static function locations() {
		$block = self::uses_block_checkout();
		return array(
			'_before_order_summary'      => $block ? __( 'After Coupon Box', 'upsell-order-bump-offer-for-woocommerce' ) : __( 'Before Order Summary', 'upsell-order-bump-offer-for-woocommerce' ),
			'_before_payment_gateways'   => $block ? __( 'Before Checkout Summary', 'upsell-order-bump-offer-for-woocommerce' ) : __( 'Before Payment Gateways', 'upsell-order-bump-offer-for-woocommerce' ),
			'_after_payment_gateways'    => __( 'After Payment Gateways', 'upsell-order-bump-offer-for-woocommerce' ),
			'_before_place_order_button' => $block ? __( 'After Checkout Total', 'upsell-order-bump-offer-for-woocommerce' ) : __( 'Before Place Order Button', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * Whether the checkout page uses the Checkout block.
	 *
	 * @return bool
	 */
	public static function uses_block_checkout() {
		if ( ! function_exists( 'wc_get_page_id' ) ) {
			return false;
		}
		$page_id = wc_get_page_id( 'checkout' );
		return $page_id > 0 && has_block( 'woocommerce/checkout', (int) $page_id );
	}

	/**
	 * Global options merged with the plugin defaults.
	 *
	 * @return array
	 */
	public static function global_options() {
		$defaults = function_exists( 'wps_ubo_lite_default_global_options' ) ? wps_ubo_lite_default_global_options() : array();
		$saved    = get_option( 'wps_ubo_global_options', array() );
		// Older activations stored null for settings that were never chosen: use the defaults.
		$saved = array_filter(
			is_array( $saved ) ? $saved : array(),
			static function ( $value ) {
				return null !== $value;
			}
		);
		return wp_parse_args( $saved, $defaults );
	}

	/**
	 * Save step 1.
	 *
	 * @param array $data Unslashed input.
	 * @return void
	 */
	public static function save_basics( $data ) {
		$options  = self::global_options();
		$location = isset( $data['wps_ubo_offer_location'] ) ? sanitize_text_field( $data['wps_ubo_offer_location'] ) : '';
		if ( array_key_exists( $location, self::locations() ) ) {
			$options['wps_ubo_offer_location'] = $location;
		}
		$price_html = isset( $data['wps_ubo_offer_price_html'] ) ? sanitize_text_field( $data['wps_ubo_offer_price_html'] ) : '';
		if ( in_array( $price_html, array( 'regular_to_offer', 'sale_to_offer' ), true ) ) {
			$options['wps_ubo_offer_price_html'] = $price_html;

			// Keep the upsell funnel's price format in step, as the General settings save does.
			$upsell                          = get_option( 'wps_upsell_global_options', array() );
			$upsell                          = is_array( $upsell ) ? $upsell : array();
			$upsell['offer_price_html_type'] = 'regular_to_offer' === $price_html ? 'regular' : 'sale';
			update_option( 'wps_upsell_global_options', $upsell );
		}
		update_option( 'wps_ubo_global_options', $options );
	}

	/* ------------------------------------------------------------------ */
	/* Step 2: modules                                                     */
	/* ------------------------------------------------------------------ */

	/**
	 * Modules the wizard can switch on or off.
	 *
	 * @return array key => { label, description, active }
	 */
	public static function modules() {
		$options = self::global_options();
		$modules = array(
			'funnel' => array(
				'label'       => __( 'Order bumps & upsell funnels', 'upsell-order-bump-offer-for-woocommerce' ),
				'description' => __( 'Show order bump offers at checkout and one-click upsell offers after payment.', 'upsell-order-bump-offer-for-woocommerce' ),
				'active'      => 'on' === $options['wps_bump_enable_plugin'],
			),
		);

		if ( class_exists( 'Upsell_Order_Bump_Slide_Cart' ) ) {
			$sc                    = get_option( 'wps_ubo_slide_cart_settings', array() );
			$modules['slide_cart'] = array(
				'label'       => __( 'Slide cart', 'upsell-order-bump-offer-for-woocommerce' ),
				'description' => __( 'An off-canvas cart drawer that opens on add to cart, with cross-sell offers.', 'upsell-order-bump-offer-for-woocommerce' ),
				'active'      => is_array( $sc ) && isset( $sc['enabled'] ) && 'on' === $sc['enabled'],
			);
		}

		if ( class_exists( 'Upsell_Order_Bump_Acr_Db' ) ) {
			$modules['cart_recovery'] = array(
				'label'       => __( 'Cart recovery', 'upsell-order-bump-offer-for-woocommerce' ),
				'description' => __( 'Save abandoned carts and send reminder emails with an offer and a coupon.', 'upsell-order-bump-offer-for-woocommerce' ),
				'active'      => Upsell_Order_Bump_Acr_Db::is_enabled(),
			);
		}

		/**
		 * Filter the modules listed in the setup wizard.
		 * Add-ons can add entries and save them on `wps_ubo_setup_wizard_save_modules`.
		 *
		 * @since 3.2.0
		 * @param array $modules Modules.
		 */
		return (array) apply_filters( 'wps_ubo_setup_wizard_modules', $modules );
	}

	/**
	 * Save step 2.
	 *
	 * @param array $data Unslashed input (checkboxes under wps_ubo_modules[key]).
	 * @return void
	 */
	public static function save_modules( $data ) {
		$on      = isset( $data['wps_ubo_modules'] ) && is_array( $data['wps_ubo_modules'] ) ? $data['wps_ubo_modules'] : array();
		$enabled = static function ( $key ) use ( $on ) {
			return ! empty( $on[ $key ] ) ? 'on' : 'off';
		};
		$modules = self::modules();

		// Funnel builder switch: the General settings toggle, mirrored to the upsell option.
		$options                           = self::global_options();
		$options['wps_bump_enable_plugin'] = $enabled( 'funnel' );
		update_option( 'wps_ubo_global_options', $options );
		$upsell                            = get_option( 'wps_upsell_lite_global_options', array() );
		$upsell                            = is_array( $upsell ) ? $upsell : array();
		$upsell['wps_wocuf_enable_plugin'] = $enabled( 'funnel' );
		update_option( 'wps_upsell_lite_global_options', $upsell );

		if ( isset( $modules['slide_cart'] ) ) {
			$sc            = get_option( 'wps_ubo_slide_cart_settings', array() );
			$sc            = is_array( $sc ) ? $sc : array();
			$sc['enabled'] = $enabled( 'slide_cart' );
			update_option( 'wps_ubo_slide_cart_settings', $sc );
		}

		if ( isset( $modules['cart_recovery'] ) ) {
			$saved            = get_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, array() );
			$saved            = is_array( $saved ) ? $saved : array();
			$saved['enabled'] = $enabled( 'cart_recovery' );
			update_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, wp_parse_args( $saved, Upsell_Order_Bump_Acr_Db::default_settings() ) );
			// Start ( or stop ) the task that sends the emails.
			Upsell_Order_Bump_Acr_Db::reschedule();
		}

		/**
		 * Fires after the wizard saved the module switches.
		 *
		 * @since 3.2.0
		 * @param array $on Checked module keys (key => '1').
		 */
		do_action( 'wps_ubo_setup_wizard_save_modules', $on );
	}

	/* ------------------------------------------------------------------ */
	/* Step 3: first order bump                                            */
	/* ------------------------------------------------------------------ */

	/**
	 * Whether the store can add another bump (the free plugin handles one bump).
	 *
	 * @return bool
	 */
	public static function can_add_bump() {
		$bumps = get_option( 'wps_ubo_bump_list', array() );
		if ( empty( $bumps ) ) {
			return true;
		}
		return function_exists( 'wps_ubo_lite_if_pro_exists' ) && wps_ubo_lite_if_pro_exists();
	}

	/**
	 * Transient with the current user's refused offer form.
	 *
	 * @return string
	 */
	private static function offer_input_key() {
		return 'wps_ubo_wizard_offer_' . get_current_user_id();
	}

	/**
	 * Fields of the offer form, cleaned for showing them again ( with the form's own defaults ).
	 *
	 * @param array $data Unslashed input ( empty: a new form ).
	 * @return array
	 */
	private static function clean_offer_input( $data = array() ) {
		$text = static function ( $key, $fallback ) use ( $data ) {
			return isset( $data[ $key ] ) && is_scalar( $data[ $key ] ) ? sanitize_text_field( $data[ $key ] ) : $fallback;
		};
		return array(
			'name'       => $text( 'wps_ubo_bump_name', '' ),
			'product'    => absint( $text( 'wps_ubo_offer_product', 0 ) ),
			'type'       => 'fixed' === $text( 'wps_ubo_price_type', '%' ) ? 'fixed' : '%',
			'discount'   => $text( 'wps_ubo_discount', '20' ),
			'targets'    => isset( $data['wps_ubo_target_ids'] ) ? array_filter( array_map( 'absint', (array) $data['wps_ubo_target_ids'] ) ) : array(),
			'categories' => isset( $data['wps_ubo_target_categories'] ) ? array_filter( array_map( 'absint', (array) $data['wps_ubo_target_categories'] ) ) : array(),
			'live'       => empty( $data ) || ! empty( $data['wps_ubo_bump_live'] ),
		);
	}

	/**
	 * Selected option of a product search field.
	 *
	 * @param int $product_id Product id.
	 * @return void
	 */
	private static function product_option( $product_id ) {
		$product = $product_id ? wc_get_product( $product_id ) : false;
		if ( $product ) {
			echo '<option value="' . esc_attr( $product->get_id() ) . '" selected>' . esc_html( wp_strip_all_tags( $product->get_formatted_name() ) ) . '</option>';
		}
	}

	/**
	 * Whether a product can be offered as a bump.
	 *
	 * @param int $product_id Product id.
	 * @return bool
	 */
	public static function valid_offer_product( $product_id ) {
		$product = $product_id ? wc_get_product( $product_id ) : false;
		if ( ! $product || 'publish' !== get_post_status( $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id() ) ) {
			return false;
		}
		return ! $product->is_type( array( 'grouped', 'external' ) );
	}

	/**
	 * Create an order bump with the same structure as the bump editor saves.
	 *
	 * @param array $data Unslashed input.
	 * @return int|WP_Error New bump id.
	 */
	public static function create_bump( $data ) {
		if ( ! self::can_add_bump() ) {
			return new WP_Error( 'bump_limit' );
		}

		$product_id = isset( $data['wps_ubo_offer_product'] ) ? absint( $data['wps_ubo_offer_product'] ) : 0;
		if ( ! self::valid_offer_product( $product_id ) ) {
			return new WP_Error( 'offer_product' );
		}

		$type     = isset( $data['wps_ubo_price_type'] ) && 'fixed' === $data['wps_ubo_price_type'] ? 'fixed' : '%';
		$discount = isset( $data['wps_ubo_discount'] ) && is_numeric( $data['wps_ubo_discount'] ) ? (float) $data['wps_ubo_discount'] : -1;
		if ( $discount < 0 || ( '%' === $type && $discount > 100 ) ) {
			return new WP_Error( 'discount' );
		}

		$targets = array();
		if ( ! empty( $data['wps_ubo_target_ids'] ) ) {
			foreach ( (array) $data['wps_ubo_target_ids'] as $id ) {
				$id = absint( $id );
				if ( $id && wc_get_product( $id ) ) {
					$targets[] = (string) $id;
				}
			}
		}
		$categories = array();
		if ( ! empty( $data['wps_ubo_target_categories'] ) ) {
			foreach ( (array) $data['wps_ubo_target_categories'] as $term_id ) {
				$term_id = absint( $term_id );
				if ( $term_id && term_exists( $term_id, 'product_cat' ) ) {
					$categories[] = (string) $term_id;
				}
			}
		}
		if ( empty( $targets ) && empty( $categories ) ) {
			return new WP_Error( 'targets' );
		}

		$name = isset( $data['wps_ubo_bump_name'] ) ? sanitize_text_field( $data['wps_ubo_bump_name'] ) : '';
		if ( '' === $name ) {
			$name = __( 'My first order bump', 'upsell-order-bump-offer-for-woocommerce' );
		}
		$live = ! empty( $data['wps_ubo_bump_live'] );

		$text = function_exists( 'wps_ubo_lite_offer_default_text' ) ? wps_ubo_lite_offer_default_text() : array();
		$bump = array(
			'wps_upsell_bump_status'                  => $live ? 'yes' : 'no',
			'wps_upsell_bump_name'                    => $name,
			'wps_upsell_bump_schedule'                => array( '0' ),
			'wps_upsell_bump_offer_discount_price'    => wc_format_decimal( $discount ),
			'wps_upsell_bump_products_in_offer'       => (string) $product_id,
			'wps_upsell_offer_price_type'             => $type,
			'wps_ubo_discount_title_for_percent'      => isset( $text['wps_ubo_discount_title_for_percent'] ) ? $text['wps_ubo_discount_title_for_percent'] : '',
			'wps_bump_offer_decsription_text'         => isset( $text['wps_bump_offer_decsription_text'] ) ? $text['wps_bump_offer_decsription_text'] : '',
			'wps_upsell_bump_offer_description'       => isset( $text['wps_upsell_bump_offer_description'] ) ? $text['wps_upsell_bump_offer_description'] : '',
			'wps_bump_upsell_selected_template'       => '1',
			'wps_ubo_selected_template'               => '1',
			'wps_upsell_bump_target_categories'       => ! empty( $categories ) ? $categories : '',
			'wps_upsell_bump_target_ids'              => ! empty( $targets ) ? $targets : '',
			'wps_upsell_offer_image'                  => '',
			'wps_upsell_bump_priority'                => '',
			'wps_upsell_bump_exclude_roles'           => '',
			'wps_bump_label_campaign'                 => '',
			'wps_ubo_condition_show'                  => 'no',
			'wps_upsell_bump_offer_timer'             => 'no',
			'wps_ubo_offer_replace_target'            => 'no',
			'wps_ubo_offer_exclusive_limit_switch'    => 'no',
			'wps_ubo_offer_exclusive_limit'           => '0',
			'wps_ubo_offer_meta_forms'                => 'no',
			'wps_ubo_offer_global_funnel'             => 'no',
			'wps_upsell_enable_quantity'              => 'no',
			'wps_upsell_bump_products_fixed_quantity' => '1',
			'wps_upsell_bump_products_min_quantity'   => '1',
			'wps_upsell_bump_products_max_quantity'   => '1',
			'wps_upsell_offer_quantity_type'          => 'fixed_q',
			'wps_ubo_offer_timer'                     => 'no',
			'wps_ubo_offer_product_image_slider'      => 'no',
			'wps_upsell_bump_min_cart'                => 0,
			'design_css'                              => function_exists( 'wps_ubo_lite_offer_template_1' ) ? wps_ubo_lite_offer_template_1() : array(),
			'design_text'                             => $text,
			'offer_view_count'                        => 0,
			'offer_accept_count'                      => 0,
			'offer_remove_count'                      => 0,
			'bump_success_count'                      => 0,
			'bump_total_sales'                        => 0,
			'bump_orders_count'                       => array(),
		);

		$list = get_option( 'wps_ubo_bump_list', array() );
		$list = is_array( $list ) ? $list : array();
		$id   = empty( $list ) ? 1 : max( array_map( 'absint', array_keys( $list ) ) ) + 1;

		/** This filter is documented in admin/partials/templates/wps-ubo-lite-creation.php */
		$bump = apply_filters( 'wps_ubo_bump_before_save', $bump, $id );

		$list[ $id ] = $bump;
		update_option( 'wps_ubo_bump_list', $list );

		/**
		 * Fires after the setup wizard created an order bump.
		 *
		 * @since 3.2.0
		 * @param int   $id   Bump id.
		 * @param array $bump Bump data.
		 */
		do_action( 'wps_ubo_setup_wizard_bump_created', $id, $bump );

		return $id;
	}

	/**
	 * Bump editor URL.
	 *
	 * @param int $bump_id Bump id.
	 * @return string
	 */
	public static function bump_url( $bump_id ) {
		return add_query_arg(
			array(
				'page'    => self::SETTINGS_PAGE,
				'tab'     => 'creation-setting',
				'bump_id' => absint( $bump_id ),
			),
			admin_url( 'admin.php' )
		);
	}

	/* ------------------------------------------------------------------ */
	/* Step 4: tracking                                                    */
	/* ------------------------------------------------------------------ */

	/**
	 * Saved tracking configuration.
	 *
	 * @return array { facebook-pixel: array, google-analytics: array }
	 */
	public static function tracking() {
		$saved = get_option( 'wps_upsell_analytics_configuration', array() );
		$saved = is_array( $saved ) ? $saved : array();
		return array(
			'facebook-pixel'   => wp_parse_args(
				! empty( $saved['facebook-pixel'] ) && is_array( $saved['facebook-pixel'] ) ? $saved['facebook-pixel'] : array(),
				array(
					'pixel_account_id'      => '',
					'enable_pixel_basecode' => 'no',
					'enable_purchase_event' => 'no',
				)
			),
			'google-analytics' => wp_parse_args(
				! empty( $saved['google-analytics'] ) && is_array( $saved['google-analytics'] ) ? $saved['google-analytics'] : array(),
				array(
					'ga_account_id'         => '',
					'enable_ga_gst'         => 'no',
					'enable_purchase_event' => 'no',
				)
			),
		);
	}

	/**
	 * Save step 4 into the option the Tracking screens use.
	 *
	 * @param array $data Unslashed input.
	 * @return void
	 */
	public static function save_tracking( $data ) {
		$pixel = isset( $data['wps_ubo_pixel_id'] ) ? preg_replace( '/[^0-9]/', '', (string) $data['wps_ubo_pixel_id'] ) : '';
		$ga    = isset( $data['wps_ubo_ga_id'] ) ? strtoupper( preg_replace( '/[^A-Za-z0-9\-]/', '', (string) $data['wps_ubo_ga_id'] ) ) : '';
		$fb_on = '' !== $pixel && ! empty( $data['wps_ubo_pixel_enable'] ) ? 'yes' : 'no';
		$ga_on = '' !== $ga && ! empty( $data['wps_ubo_ga_enable'] ) ? 'yes' : 'no';

		// The switch covers the base code and the purchase event. When it was not changed, keep the
		// purchase event as it was set on the Tracking screens.
		$saved       = self::tracking();
		$fb_purchase = '' !== $pixel && $saved['facebook-pixel']['enable_pixel_basecode'] === $fb_on ? $saved['facebook-pixel']['enable_purchase_event'] : $fb_on;
		$ga_purchase = '' !== $ga && $saved['google-analytics']['enable_ga_gst'] === $ga_on ? $saved['google-analytics']['enable_purchase_event'] : $ga_on;

		update_option(
			'wps_upsell_analytics_configuration',
			array(
				'facebook-pixel'   => array(
					'pixel_account_id'      => $pixel,
					'enable_pixel_basecode' => $fb_on,
					'enable_purchase_event' => $fb_purchase,
				),
				'google-analytics' => array(
					'ga_account_id'         => $ga,
					'enable_ga_gst'         => $ga_on,
					'enable_purchase_event' => $ga_purchase,
				),
			)
		);
	}

	/* ------------------------------------------------------------------ */
	/* Rendering                                                           */
	/* ------------------------------------------------------------------ */

	/**
	 * Error message for a code.
	 *
	 * @param string $code Error code.
	 * @return string
	 */
	public static function error_message( $code ) {
		$messages = array(
			'bump_limit'    => __( 'Your store already has an order bump. Upgrade to Pro to run several at once, or edit the existing one.', 'upsell-order-bump-offer-for-woocommerce' ),
			'offer_product' => __( 'Choose a published product to offer.', 'upsell-order-bump-offer-for-woocommerce' ),
			'discount'      => __( 'Enter a discount of 0 or more (at most 100 for a percentage).', 'upsell-order-bump-offer-for-woocommerce' ),
			'targets'       => __( 'Choose at least one product or category that triggers the offer.', 'upsell-order-bump-offer-for-woocommerce' ),
		);
		return isset( $messages[ $code ] ) ? $messages[ $code ] : '';
	}

	/**
	 * Render the wizard page.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		$steps   = self::steps();
		$step    = self::current_step();
		$state   = self::state();
		$index   = array_search( $step, array_keys( $steps ), true );
		$prev    = self::sibling( $step, -1 );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		$error   = isset( $_GET['wizard_error'] ) ? self::error_message( sanitize_key( wp_unslash( $_GET['wizard_error'] ) ) ) : '';
		$exit    = wp_nonce_url( add_query_arg( 'wps_ubo_wizard_action', 'exit', self::url() ), self::NONCE );
		?>
		<div class="wrap wps-ubo-wizard">
			<h1 class="wps-ubo-wizard__title"><?php esc_html_e( 'Upsell Funnel Builder setup', 'upsell-order-bump-offer-for-woocommerce' ); ?></h1>

			<ol class="wps-ubo-wizard__steps" aria-label="<?php esc_attr_e( 'Setup progress', 'upsell-order-bump-offer-for-woocommerce' ); ?>">
				<?php
				$i = 0;
				foreach ( $steps as $slug => $label ) :
					$classes = array( 'wps-ubo-wizard__step' );
					if ( $slug === $step ) {
						$classes[] = 'is-current';
					} elseif ( in_array( $slug, $state['completed'], true ) ) {
						$classes[] = 'is-done';
					}
					?>
					<li class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" <?php echo $slug === $step ? 'aria-current="step"' : ''; ?>>
						<span class="wps-ubo-wizard__num" aria-hidden="true"><?php echo esc_html( (string) ( ++$i ) ); ?></span>
						<span class="wps-ubo-wizard__label">
							<?php echo esc_html( $label ); ?>
							<?php if ( in_array( $slug, $state['completed'], true ) && $slug !== $step ) : ?>
								<span class="screen-reader-text"><?php esc_html_e( '(completed)', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
							<?php endif; ?>
						</span>
					</li>
				<?php endforeach; ?>
			</ol>

			<div class="wps-ubo-wizard__card">
				<?php if ( '' !== $error ) : ?>
					<div class="wps-ubo-wizard__error" role="alert"><p><?php echo esc_html( $error ); ?></p></div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( self::url( $step ) ); ?>" class="wps-ubo-wizard__form" novalidate>
					<?php wp_nonce_field( self::NONCE ); ?>
					<input type="hidden" name="wps_ubo_wizard_step" value="<?php echo esc_attr( $step ); ?>">
					<?php
					/* translators: 1: step number, 2: number of steps. */
					echo '<p class="wps-ubo-wizard__counter">' . esc_html( sprintf( __( 'Step %1$d of %2$d', 'upsell-order-bump-offer-for-woocommerce' ), (int) $index + 1, count( $steps ) ) ) . '</p>';

					switch ( $step ) {
						case 'welcome':
							self::render_welcome();
							break;
						case 'modules':
							self::render_modules();
							break;
						case 'offer':
							self::render_offer( $state );
							break;
						case 'tracking':
							self::render_tracking();
							break;
						default:
							self::render_done( $state );
					}
					?>

					<?php if ( 'done' !== $step ) : ?>
						<div class="wps-ubo-wizard__actions">
							<?php if ( '' !== $prev ) : ?>
								<a class="button wps-ubo-wizard__back" href="<?php echo esc_url( self::url( $prev ) ); ?>"><?php esc_html_e( 'Back', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
							<?php endif; ?>
							<span class="wps-ubo-wizard__spacer"></span>
							<button type="submit" class="button button-link wps-ubo-wizard__skip" name="wps_ubo_wizard_action" value="skip_step" formnovalidate><?php esc_html_e( 'Skip this step', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
							<button type="submit" class="button button-primary button-hero wps-ubo-wizard__next" name="wps_ubo_wizard_action" value="save"><?php esc_html_e( 'Save & continue', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
						</div>
					<?php endif; ?>
				</form>
			</div>

			<?php if ( 'done' !== $step ) : ?>
				<p class="wps-ubo-wizard__exit"><a href="<?php echo esc_url( $exit ); ?>"><?php esc_html_e( 'Skip setup and go to settings', 'upsell-order-bump-offer-for-woocommerce' ); ?></a></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Step 1 markup.
	 *
	 * @return void
	 */
	private static function render_welcome() {
		$options  = self::global_options();
		$currency = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : '';
		$symbol   = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '';
		$block    = self::uses_block_checkout();
		?>
		<h2><?php esc_html_e( 'Welcome! Let’s get your first offer live.', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
		<p class="wps-ubo-wizard__lead"><?php esc_html_e( 'This takes about two minutes. Every choice can be changed later in the plugin settings.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

		<dl class="wps-ubo-wizard__facts">
			<dt><?php esc_html_e( 'Store', 'upsell-order-bump-offer-for-woocommerce' ); ?></dt>
			<dd><?php echo esc_html( get_bloginfo( 'name' ) ); ?></dd>
			<dt><?php esc_html_e( 'Currency', 'upsell-order-bump-offer-for-woocommerce' ); ?></dt>
			<dd>
				<?php echo esc_html( trim( $currency . ' ' . html_entity_decode( $symbol ) ) ); ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings' ) ); ?>"><?php esc_html_e( 'Change in WooCommerce', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
			</dd>
			<dt><?php esc_html_e( 'Checkout', 'upsell-order-bump-offer-for-woocommerce' ); ?></dt>
			<dd><?php echo esc_html( $block ? __( 'Checkout block', 'upsell-order-bump-offer-for-woocommerce' ) : __( 'Classic checkout (shortcode)', 'upsell-order-bump-offer-for-woocommerce' ) ); ?></dd>
		</dl>

		<div class="wps-ubo-wizard__field">
			<label for="wps_ubo_offer_location"><?php esc_html_e( 'Where should order bumps appear at checkout?', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
			<select id="wps_ubo_offer_location" name="wps_ubo_offer_location">
				<?php foreach ( self::locations() as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $options['wps_ubo_offer_location'], $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<fieldset class="wps-ubo-wizard__field">
			<legend><?php esc_html_e( 'How should the offer price be shown?', 'upsell-order-bump-offer-for-woocommerce' ); ?></legend>
			<label class="wps-ubo-wizard__radio">
				<input type="radio" name="wps_ubo_offer_price_html" value="regular_to_offer" <?php checked( 'sale_to_offer' !== $options['wps_ubo_offer_price_html'] ); ?>>
				<span><?php esc_html_e( 'Regular price crossed out, then the offer price', 'upsell-order-bump-offer-for-woocommerce' ); ?> <s><?php echo wp_kses_post( wc_price( 25 ) ); ?></s> <?php echo wp_kses_post( wc_price( 20 ) ); ?></span>
			</label>
			<label class="wps-ubo-wizard__radio">
				<input type="radio" name="wps_ubo_offer_price_html" value="sale_to_offer" <?php checked( 'sale_to_offer', $options['wps_ubo_offer_price_html'] ); ?>>
				<span><?php esc_html_e( 'Sale price crossed out (when the product is on sale), then the offer price', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
			</label>
		</fieldset>
		<?php
	}

	/**
	 * Step 2 markup.
	 *
	 * @return void
	 */
	private static function render_modules() {
		?>
		<h2><?php esc_html_e( 'Choose what to turn on', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
		<p class="wps-ubo-wizard__lead"><?php esc_html_e( 'Switch on the parts you want to use now. Each has its own settings tab.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
		<ul class="wps-ubo-wizard__modules">
			<?php foreach ( self::modules() as $key => $module ) : ?>
				<?php $id = 'wps_ubo_module_' . sanitize_key( $key ); ?>
				<li class="wps-ubo-wizard__module">
					<input type="checkbox" class="wps-ubo-wizard__switch" id="<?php echo esc_attr( $id ); ?>" name="wps_ubo_modules[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( ! empty( $module['active'] ) ); ?> aria-describedby="<?php echo esc_attr( $id ); ?>_desc">
					<label for="<?php echo esc_attr( $id ); ?>">
						<strong><?php echo esc_html( $module['label'] ); ?></strong>
						<span id="<?php echo esc_attr( $id ); ?>_desc"><?php echo esc_html( $module['description'] ); ?></span>
					</label>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}

	/**
	 * Step 3 markup.
	 *
	 * @param array $state Wizard state.
	 * @return void
	 */
	private static function render_offer( $state ) {
		$bumps = get_option( 'wps_ubo_bump_list', array() );
		$bumps = is_array( $bumps ) ? $bumps : array();
		?>
		<h2><?php esc_html_e( 'Create your first offer', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
		<p class="wps-ubo-wizard__lead"><?php esc_html_e( 'An order bump is a one-click add-on shown at checkout, e.g. "Add a matching beanie for 20% off".', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

		<?php $own = ! empty( $state['bump_id'] ) && isset( $bumps[ $state['bump_id'] ] ); ?>
		<?php if ( $own ) : ?>
			<p class="wps-ubo-wizard__ok">
				<?php
				/* translators: %s: bump name. */
				echo esc_html( sprintf( __( 'You created "%s" with this wizard.', 'upsell-order-bump-offer-for-woocommerce' ), $bumps[ $state['bump_id'] ]['wps_upsell_bump_name'] ) );
				?>
				<a href="<?php echo esc_url( self::bump_url( $state['bump_id'] ) ); ?>"><?php esc_html_e( 'Edit it', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
			</p>
		<?php endif; ?>

		<?php if ( ! self::can_add_bump() ) : ?>
			<?php
			reset( $bumps );
			$first = key( $bumps );
			?>
			<?php if ( ! $own ) : ?>
				<p class="wps-ubo-wizard__ok">
					<?php esc_html_e( 'Your store already has an order bump.', 'upsell-order-bump-offer-for-woocommerce' ); ?>
					<a href="<?php echo esc_url( self::bump_url( $first ) ); ?>"><?php esc_html_e( 'Edit your order bump', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
				</p>
			<?php endif; ?>
			<p><?php esc_html_e( 'Continue to the next step, or upgrade to Pro to run several order bumps at once.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<input type="hidden" name="wps_ubo_wizard_existing" value="1">
			<?php
			return;
		endif;

		$categories = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'number'     => 200,
			)
		);
		// After a validation error the submitted values are shown again.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		$input = isset( $_GET['wizard_error'] ) ? get_transient( self::offer_input_key() ) : false;
		$input = is_array( $input ) ? $input : self::clean_offer_input();
		?>
		<div class="wps-ubo-wizard__field">
			<label for="wps_ubo_bump_name"><?php esc_html_e( 'Offer name (only you see this)', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
			<input type="text" id="wps_ubo_bump_name" name="wps_ubo_bump_name" class="regular-text" value="<?php echo esc_attr( $input['name'] ); ?>" placeholder="<?php esc_attr_e( 'My first order bump', 'upsell-order-bump-offer-for-woocommerce' ); ?>">
		</div>

		<div class="wps-ubo-wizard__field">
			<label for="wps_ubo_offer_product"><?php esc_html_e( 'Product to offer', 'upsell-order-bump-offer-for-woocommerce' ); ?> <span class="wps-ubo-wizard__req" aria-hidden="true">*</span></label>
			<select id="wps_ubo_offer_product" name="wps_ubo_offer_product" class="wc-product-search" data-action="woocommerce_json_search_products_and_variations" data-placeholder="<?php esc_attr_e( 'Search for a product…', 'upsell-order-bump-offer-for-woocommerce' ); ?>" data-allow_clear="true" aria-required="true" style="width:100%"><?php self::product_option( $input['product'] ); ?></select>
		</div>

		<div class="wps-ubo-wizard__row">
			<div class="wps-ubo-wizard__field">
				<label for="wps_ubo_price_type"><?php esc_html_e( 'Offer price', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				<select id="wps_ubo_price_type" name="wps_ubo_price_type">
					<option value="%"><?php esc_html_e( 'Discount %', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
					<option value="fixed" <?php selected( $input['type'], 'fixed' ); ?>><?php esc_html_e( 'Fixed price', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
				</select>
			</div>
			<div class="wps-ubo-wizard__field">
				<label for="wps_ubo_discount"><span class="wps-ubo-wizard__discount-label" data-percent="<?php esc_attr_e( 'Discount (%)', 'upsell-order-bump-offer-for-woocommerce' ); ?>" data-fixed="<?php esc_attr_e( 'Price', 'upsell-order-bump-offer-for-woocommerce' ); ?>"><?php esc_html_e( 'Discount (%)', 'upsell-order-bump-offer-for-woocommerce' ); ?></span></label>
				<input type="number" id="wps_ubo_discount" name="wps_ubo_discount" value="<?php echo esc_attr( $input['discount'] ); ?>" min="0" max="100" step="any" required>
			</div>
		</div>

		<fieldset class="wps-ubo-wizard__field">
			<legend><?php esc_html_e( 'Show the offer when the cart contains', 'upsell-order-bump-offer-for-woocommerce' ); ?> <span class="wps-ubo-wizard__req" aria-hidden="true">*</span></legend>
			<label for="wps_ubo_target_ids" class="wps-ubo-wizard__sublabel"><?php esc_html_e( 'Any of these products', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
			<select id="wps_ubo_target_ids" name="wps_ubo_target_ids[]" class="wc-product-search" multiple="multiple" data-action="woocommerce_json_search_products_and_variations" data-placeholder="<?php esc_attr_e( 'Search for products…', 'upsell-order-bump-offer-for-woocommerce' ); ?>" style="width:100%"><?php array_map( array( __CLASS__, 'product_option' ), $input['targets'] ); ?></select>
			<?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
				<label for="wps_ubo_target_categories" class="wps-ubo-wizard__sublabel"><?php esc_html_e( 'or any product in these categories', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
				<select id="wps_ubo_target_categories" name="wps_ubo_target_categories[]" class="wc-enhanced-select" multiple="multiple" data-placeholder="<?php esc_attr_e( 'Choose categories…', 'upsell-order-bump-offer-for-woocommerce' ); ?>" style="width:100%">
					<?php foreach ( $categories as $term ) : ?>
						<option value="<?php echo esc_attr( $term->term_id ); ?>" <?php selected( in_array( (int) $term->term_id, $input['categories'], true ) ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php endif; ?>
		</fieldset>

		<div class="wps-ubo-wizard__field">
			<label class="wps-ubo-wizard__check">
				<input type="checkbox" name="wps_ubo_bump_live" value="1" <?php checked( $input['live'] ); ?>>
				<span><?php esc_html_e( 'Make it live now (untick to save it switched off and review it first)', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
			</label>
		</div>
		<p class="description"><?php esc_html_e( 'The offer uses the default design and texts. You can change them in the bump editor afterwards.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
		<?php
	}

	/**
	 * Step 4 markup.
	 *
	 * @return void
	 */
	private static function render_tracking() {
		$tracking = self::tracking();
		$fb       = $tracking['facebook-pixel'];
		$ga       = $tracking['google-analytics'];
		?>
		<h2><?php esc_html_e( 'Track offer sales (optional)', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
		<p class="wps-ubo-wizard__lead"><?php esc_html_e( 'Send page views and purchases, including accepted offers, to Google Analytics and the Facebook (Meta) Pixel. Leave empty to skip.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

		<div class="wps-ubo-wizard__field">
			<label for="wps_ubo_ga_id"><?php esc_html_e( 'Google Analytics measurement ID', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
			<input type="text" id="wps_ubo_ga_id" name="wps_ubo_ga_id" class="regular-text" value="<?php echo esc_attr( $ga['ga_account_id'] ); ?>" placeholder="G-XXXXXXXXXX" aria-describedby="wps_ubo_ga_help" autocomplete="off">
			<p id="wps_ubo_ga_help" class="description"><?php esc_html_e( 'Found in Google Analytics → Admin → Data streams.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<label class="wps-ubo-wizard__check">
				<input type="checkbox" name="wps_ubo_ga_enable" value="1" <?php checked( 'yes' === $ga['enable_ga_gst'] || '' === $ga['ga_account_id'] ); ?>>
				<span><?php esc_html_e( 'Add the Google tag and send purchase events', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
			</label>
		</div>

		<div class="wps-ubo-wizard__field">
			<label for="wps_ubo_pixel_id"><?php esc_html_e( 'Facebook Pixel ID', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
			<input type="text" id="wps_ubo_pixel_id" name="wps_ubo_pixel_id" class="regular-text" value="<?php echo esc_attr( $fb['pixel_account_id'] ); ?>" placeholder="123456789012345" inputmode="numeric" aria-describedby="wps_ubo_pixel_help" autocomplete="off">
			<p id="wps_ubo_pixel_help" class="description"><?php esc_html_e( 'Found in Meta Events Manager → Data sources. Numbers only.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<label class="wps-ubo-wizard__check">
				<input type="checkbox" name="wps_ubo_pixel_enable" value="1" <?php checked( 'yes' === $fb['enable_pixel_basecode'] || '' === $fb['pixel_account_id'] ); ?>>
				<span><?php esc_html_e( 'Add the Pixel base code and send purchase events', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
			</label>
		</div>
		<?php
	}

	/**
	 * Step 5 markup.
	 *
	 * @param array $state Wizard state.
	 * @return void
	 */
	private static function render_done( $state ) {
		$bumps   = get_option( 'wps_ubo_bump_list', array() );
		$bump_id = ! empty( $state['bump_id'] ) && is_array( $bumps ) && isset( $bumps[ $state['bump_id'] ] ) ? (int) $state['bump_id'] : 0;
		?>
		<div class="wps-ubo-wizard__done">
			<span class="dashicons dashicons-yes-alt" aria-hidden="true"></span>
			<h2><?php esc_html_e( 'You’re all set!', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
			<p class="wps-ubo-wizard__lead"><?php esc_html_e( 'Here is where to go next.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
		</div>
		<ul class="wps-ubo-wizard__links">
			<?php if ( $bump_id ) : ?>
				<li><a class="button button-primary" href="<?php echo esc_url( self::bump_url( $bump_id ) ); ?>"><?php esc_html_e( 'Design your order bump', 'upsell-order-bump-offer-for-woocommerce' ); ?></a></li>
			<?php endif; ?>
			<li><a class="button" href="<?php echo esc_url( add_query_arg( 'sub_tab', 'pre-list-offer-section', self::settings_url( 'order-bump-section' ) ) ); ?>"><?php esc_html_e( 'Order bumps', 'upsell-order-bump-offer-for-woocommerce' ); ?></a></li>
			<li><a class="button" href="<?php echo esc_url( add_query_arg( 'sub_tab', 'post-list-offer-section', self::settings_url( 'one-click-section' ) ) ); ?>"><?php esc_html_e( 'Build an upsell funnel', 'upsell-order-bump-offer-for-woocommerce' ); ?></a></li>
			<li><a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=upsell-order-bump-offer-for-woocommerce-pre-reporting' ) ); ?>"><?php esc_html_e( 'Sales dashboard', 'upsell-order-bump-offer-for-woocommerce' ); ?></a></li>
			<li><a class="button" href="<?php echo esc_url( self::settings_url() ); ?>"><?php esc_html_e( 'All settings', 'upsell-order-bump-offer-for-woocommerce' ); ?></a></li>
			<li><a class="button" href="<?php echo esc_url( self::DOCS_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Documentation', 'upsell-order-bump-offer-for-woocommerce' ); ?><span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'upsell-order-bump-offer-for-woocommerce' ); ?></span></a></li>
		</ul>
		<p class="wps-ubo-wizard__again"><?php esc_html_e( 'You can run this wizard again from the "Setup Wizard" tab in the settings or the Plugins screen.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
		<?php
	}
}
