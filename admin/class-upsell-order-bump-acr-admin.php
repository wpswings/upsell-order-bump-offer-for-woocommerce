<?php
/**
 * Native cart abandonment upsell recovery - admin "Cart Recovery" tab.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.1.8
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin tab for native cart recovery.
 *
 * @since 3.1.8
 */
class Upsell_Order_Bump_Acr_Admin {

	/**
	 * Tab slug, page slug, nonce, capability.
	 *
	 * @var string
	 */
	const TAB          = 'cart-recovery';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_acr_admin';
	const CAPABILITY   = 'manage_woocommerce';

	/**
	 * Sections of the tab (slug => label is built in the template).
	 *
	 * @var string[]
	 */
	const SECTIONS = array( 'dashboard', 'settings', 'offers', 'emails', 'reports', 'setup' );

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Constructor.
	 *
	 * @param string $version Plugin version.
	 */
	public function __construct( $version ) {
		$this->version = $version;
	}

	/**
	 * Current screen is this tab.
	 *
	 * @return bool
	 */
	private function is_tab() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only routing.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
		// phpcs:enable
		return self::PAGE === $page && self::TAB === $tab;
	}

	/**
	 * Tab URL.
	 *
	 * @param array $args Query args.
	 * @return string
	 */
	public static function url( $args = array() ) {
		return add_query_arg(
			array_merge(
				array(
					'page' => self::PAGE,
					'tab'  => self::TAB,
				),
				$args
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Whitelist a section slug.
	 *
	 * @param string $section  Raw slug.
	 * @param string $fallback Slug used when $section is unknown.
	 * @return string
	 */
	public static function section( $section, $fallback = 'dashboard' ) {
		$section = sanitize_key( (string) $section );
		return in_array( $section, self::SECTIONS, true ) ? $section : $fallback;
	}

	/**
	 * Filter: wps_ubo_lite_show_sidebar — no promotional sidebar on this tab.
	 *
	 * @param bool $show Show the sidebar.
	 * @return bool
	 */
	public function hide_sidebar( $show ) {
		return $this->is_tab() ? false : $show;
	}

	/**
	 * Whether the CartFlows "WooCommerce Cart Abandonment Recovery" plugin is active.
	 *
	 * @return bool
	 */
	public static function external_plugin_active() {
		return Upsell_Order_Bump_Acr_Engine::external_plugin_active();
	}

	/**
	 * Action: wps_ubo_setting_tab — nav link.
	 *
	 * @return void
	 */
	public function render_tab_link() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		?>
		<a class="nav-tab <?php echo $this->is_tab() ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( self::url() ); ?>"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
<path d="M3 4H5L7.4 15.2C7.5 15.7 7.9 16 8.4 16H18L20 8H6" stroke="#303030" stroke-linecap="round" stroke-linejoin="round"/>
<circle cx="9" cy="20" r="1.3" stroke="#303030"/><circle cx="17" cy="20" r="1.3" stroke="#303030"/>
<path d="M11 11.5C11 10.1 12.1 9 13.5 9C14.4 9 15.2 9.5 15.6 10.2M16 9V10.5H14.5" stroke="#303030" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
		<?php esc_html_e( 'Cart Recovery', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Action: admin_init — form posts (POST → redirect → GET).
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( empty( $_POST['wps_ubo_acr_action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified below.
			return;
		}
		check_admin_referer( self::NONCE_ACTION, 'wps_ubo_acr_nonce' );
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'upsell-order-bump-offer-for-woocommerce' ), 403 );
		}
		$action  = sanitize_key( wp_unslash( $_POST['wps_ubo_acr_action'] ) );
		$section = isset( $_POST['acr_section'] ) ? self::section( sanitize_key( wp_unslash( $_POST['acr_section'] ) ), 'settings' ) : 'settings';

		if ( 'save' === $action ) {
			// Plain-text fields; sanitize_settings() then validates field by field.
			$raw = isset( $_POST['acr'] ) && is_array( $_POST['acr'] ) ? map_deep( wp_unslash( $_POST['acr'] ), 'sanitize_text_field' ) : array();
			// Email bodies keep their HTML.
			if ( ! empty( $raw['steps'] ) && is_array( $raw['steps'] ) ) {
				foreach ( array_keys( $raw['steps'] ) as $i ) {
					if ( is_array( $raw['steps'][ $i ] ) ) {
						$raw['steps'][ $i ]['body'] = isset( $_POST['acr']['steps'][ $i ]['body'] ) ? wp_kses_post( wp_unslash( $_POST['acr']['steps'][ $i ]['body'] ) ) : '';
					}
				}
			}
			$saved = Upsell_Order_Bump_Acr_Db::sanitize_settings( $raw );
			update_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, $saved, false );
			if ( 'on' === $saved['enabled'] ) {
				update_option( Upsell_Order_Bump_Acr_Db::WIZARD_OPTION, 1, false ); // Set up by hand: no wizard prompt.
			}
			Upsell_Order_Bump_Acr_Db::reschedule();
			wp_safe_redirect(
				self::url(
					array(
						'acr_notice'  => 'saved',
						'acr_section' => $section,
					)
				)
			);
			exit;
		}

		if ( 'wizard' === $action ) {
			$raw = isset( $_POST['acr'] ) && is_array( $_POST['acr'] ) ? map_deep( wp_unslash( $_POST['acr'] ), 'sanitize_text_field' ) : array();
			$current = Upsell_Order_Bump_Acr_Db::get_settings();
			$next    = self::apply_wizard( $current, $raw );
			// "Always the same product" without a product: keep the answers, but do not go live yet.
			if ( 'fixed' === $next['offer_source'] && ! ( $next['offer_product'] && wc_get_product( $next['offer_product'] ) ) ) {
				$next['enabled'] = $current['enabled'];
				update_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, $next, false );
				wp_safe_redirect(
					self::url(
						array(
							'acr_notice'  => 'wizard_product',
							'acr_section' => 'setup',
						)
					)
				);
				exit;
			}
			update_option( Upsell_Order_Bump_Acr_Db::SETTINGS_OPTION, $next, false );
			update_option( Upsell_Order_Bump_Acr_Db::WIZARD_OPTION, 1, false );
			Upsell_Order_Bump_Acr_Db::reschedule();
			wp_safe_redirect(
				self::url(
					array(
						'acr_notice'  => Upsell_Order_Bump_Acr_Db::is_enabled() ? 'wizard_done' : 'wizard_off',
						'acr_section' => 'dashboard',
					)
				)
			);
			exit;
		}

		if ( 'test' === $action ) {
			$index = isset( $_POST['step'] ) ? absint( $_POST['step'] ) : 0;
			$user  = wp_get_current_user();
			$ok    = Upsell_Order_Bump_Acr_Mailer::send_step( Upsell_Order_Bump_Acr_Mailer::sample_row(), min( 2, $index ), $user->user_email );
			wp_safe_redirect(
				self::url(
					array(
						'acr_notice'  => $ok ? 'test_sent' : 'test_failed',
						'acr_section' => 'emails',
					)
				)
			);
			exit;
		}

		$id     = isset( $_POST['cart_id'] ) ? absint( $_POST['cart_id'] ) : 0;
		$report = self::report_args(
			isset( $_POST['acr_status'] ) ? sanitize_key( wp_unslash( $_POST['acr_status'] ) ) : '',
			isset( $_POST['acr_page'] ) ? absint( $_POST['acr_page'] ) : 0
		);
		if ( 'delete' === $action && $id ) {
			Upsell_Order_Bump_Acr_Db::delete( $id );
			wp_safe_redirect( self::url( array_merge( $report, array( 'acr_notice' => 'deleted' ) ) ) );
			exit;
		}
		if ( 'send_now' === $action && $id ) {
			$result = Upsell_Order_Bump_Acr_Engine::send_next( $id );
			wp_safe_redirect( self::url( array_merge( $report, array( 'acr_notice' => 'send_' . $result ) ) ) );
			exit;
		}
	}

	/**
	 * Merge the setup wizard answers into the current settings. Email texts and the
	 * other advanced settings are kept; only what the wizard asks about changes.
	 *
	 * @param array $current Current settings.
	 * @param array $raw     Wizard fields (already unslashed and sanitized as text).
	 * @return array Sanitized settings.
	 */
	public static function apply_wizard( $current, $raw ) {
		$next = $current;
		foreach ( array( 'abandon_minutes', 'consent_notice', 'offer_source', 'offer_product', 'offer_discount' ) as $key ) {
			if ( isset( $raw[ $key ] ) ) {
				$next[ $key ] = $raw[ $key ];
			}
		}
		foreach ( array( 'enabled', 'capture_guests', 'checkout_offer' ) as $key ) {
			$next[ $key ] = isset( $raw[ $key ] ) && 'on' === $raw[ $key ] ? 'on' : 'off';
		}
		foreach ( array_keys( $next['steps'] ) as $i ) {
			$step                           = isset( $raw['steps'][ $i ] ) && is_array( $raw['steps'][ $i ] ) ? $raw['steps'][ $i ] : array();
			$next['steps'][ $i ]['enabled'] = isset( $step['enabled'] ) && 'on' === $step['enabled'] ? 'on' : 'off';
			foreach ( array( 'delay', 'unit', 'coupon' ) as $key ) {
				if ( isset( $step[ $key ] ) ) {
					$next['steps'][ $i ][ $key ] = $step[ $key ];
				}
			}
		}
		return Upsell_Order_Bump_Acr_Db::sanitize_settings( $next );
	}

	/**
	 * Action: admin_notices - invite to the setup wizard while recovery is off and never set up.
	 *
	 * @return void
	 */
	public function setup_notice() {
		if ( ! current_user_can( self::CAPABILITY ) || Upsell_Order_Bump_Acr_Db::is_enabled() || Upsell_Order_Bump_Acr_Db::wizard_done() ) {
			return;
		}
		if ( get_user_meta( get_current_user_id(), 'wps_ubo_acr_wizard_dismissed', true ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$on_our = $screen && ( 'plugins' === $screen->id || false !== strpos( (string) $screen->id, 'upsell-order-bump-offer-for-woocommerce' ) );
		if ( ! $on_our || ( $this->is_tab() && 'setup' === self::current_section() ) ) {
			return;
		}
		$dismiss = wp_nonce_url( add_query_arg( 'wps_ubo_acr_dismiss_wizard', '1' ), 'wps_ubo_acr_dismiss_wizard' );
		?>
		<div class="notice notice-info">
			<p><strong><?php esc_html_e( 'Win back abandoned carts', 'upsell-order-bump-offer-for-woocommerce' ); ?></strong> &ndash; <?php esc_html_e( 'Cart Recovery is off. Set it up in about 2 minutes: reminder emails with a one-click upsell offer, sent automatically.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( self::url( array( 'acr_section' => 'setup' ) ) ); ?>"><?php esc_html_e( 'Set up Cart Recovery', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
				<a class="button-link" href="<?php echo esc_url( $dismiss ); ?>"><?php esc_html_e( 'Not now', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
			</p>
		</div>
		<?php
	}

	/**
	 * Action: admin_init - "Not now" on the setup notice.
	 *
	 * @return void
	 */
	public function dismiss_setup_notice() {
		if ( empty( $_GET['wps_ubo_acr_dismiss_wizard'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Verified below.
			return;
		}
		check_admin_referer( 'wps_ubo_acr_dismiss_wizard' );
		update_user_meta( get_current_user_id(), 'wps_ubo_acr_wizard_dismissed', 1 );
		wp_safe_redirect( remove_query_arg( array( 'wps_ubo_acr_dismiss_wizard', '_wpnonce' ) ) );
		exit;
	}

	/**
	 * Section from the request.
	 *
	 * @return string
	 */
	private static function current_section() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only routing.
		return self::section( isset( $_GET['acr_section'] ) ? sanitize_key( wp_unslash( $_GET['acr_section'] ) ) : '' );
	}

	/**
	 * Redirect args that bring the user back to the carts report they acted on.
	 *
	 * @param string $status Report status filter ( already sanitized ).
	 * @param int    $page   Report page.
	 * @return array
	 */
	private static function report_args( $status, $page ) {
		$args = array( 'acr_section' => 'reports' );
		if ( '' !== $status ) {
			$args['acr_status'] = $status;
		}
		if ( $page > 1 ) {
			$args['acr_page'] = $page;
		}
		return $args;
	}

	/**
	 * Action: admin_post_wps_ubo_acr_preview — render an email step in the browser,
	 * or send it as an .html download when `download` is set.
	 *
	 * @return void
	 */
	public function preview() {
		check_admin_referer( self::NONCE_ACTION );
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'upsell-order-bump-offer-for-woocommerce' ), 403 );
		}
		$index = isset( $_GET['step'] ) ? min( 2, absint( $_GET['step'] ) ) : 0;
		$email = Upsell_Order_Bump_Acr_Mailer::render( Upsell_Order_Bump_Acr_Mailer::sample_row(), $index );
		$obj   = new WC_Email();
		if ( ! empty( $_GET['download'] ) ) {
			nocache_headers();
			header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
			header( 'Content-Disposition: attachment; filename="cart-recovery-email-' . ( $index + 1 ) . '.html"' );
		}
		echo wp_kses( $obj->style_inline( $email['html'] ), self::email_allowed_html() );
		exit;
	}

	/**
	 * Tags allowed in an email preview: post content plus the email document wrapper.
	 *
	 * @return array
	 */
	private static function email_allowed_html() {
		$allowed = wp_kses_allowed_html( 'post' );
		foreach ( array( 'html', 'head', 'body', 'title' ) as $tag ) {
			$allowed[ $tag ] = array(
				'lang'  => true,
				'dir'   => true,
				'style' => true,
				'class' => true,
			);
		}
		$allowed['meta']  = array(
			'charset'    => true,
			'name'       => true,
			'content'    => true,
			'http-equiv' => true,
		);
		$allowed['style'] = array( 'type' => true );
		return $allowed;
	}

	/**
	 * Action: admin_enqueue_scripts.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( ! $this->is_tab() ) {
			return;
		}
		$base = plugin_dir_url( __DIR__ );
		wp_enqueue_style( 'woocommerce_admin_styles' );
		wp_enqueue_script( 'wc-enhanced-select' );
		wp_enqueue_style( 'wps-ubo-acr-admin', $base . 'admin/css/wps-ubo-acr-admin.css', array(), $this->version );
		wp_enqueue_script( 'wps-ubo-acr-admin', $base . 'admin/js/wps-ubo-acr-admin.js', array( 'jquery', 'wc-enhanced-select' ), $this->version, true );
		if ( 'setup' === self::current_section() ) {
			wp_enqueue_script( 'wps-ubo-acr-wizard', $base . 'admin/js/wps-ubo-acr-wizard.js', array( 'wc-enhanced-select' ), $this->version, true );
		}
		wp_localize_script(
			'wps-ubo-acr-admin',
			'wpsUboAcrAdmin',
			array(
				'confirmDelete' => __( 'Delete this saved cart?', 'upsell-order-bump-offer-for-woocommerce' ),
				// Singular / plural "Sends N unit after abandonment" (%s = number); the JS picks one by the delay.
				'stepWhen'      => array(
					'minutes' => array(
						/* translators: %s: number of minutes ( one ). */
						__( 'Sends %s minute after abandonment', 'upsell-order-bump-offer-for-woocommerce' ),
						/* translators: %s: number of minutes. */
						__( 'Sends %s minutes after abandonment', 'upsell-order-bump-offer-for-woocommerce' ),
					),
					'hours'   => array(
						/* translators: %s: number of hours ( one ). */
						__( 'Sends %s hour after abandonment', 'upsell-order-bump-offer-for-woocommerce' ),
						/* translators: %s: number of hours. */
						__( 'Sends %s hours after abandonment', 'upsell-order-bump-offer-for-woocommerce' ),
					),
					'days'    => array(
						/* translators: %s: number of days ( one ). */
						__( 'Sends %s day after abandonment', 'upsell-order-bump-offer-for-woocommerce' ),
						/* translators: %s: number of days. */
						__( 'Sends %s days after abandonment', 'upsell-order-bump-offer-for-woocommerce' ),
					),
				),
				'leaveWarning'  => __( 'You have unsaved changes. Leave anyway?', 'upsell-order-bump-offer-for-woocommerce' ),
			)
		);
	}

	/**
	 * Action: wps_ubo_lite_setting_tab_html — tab content.
	 *
	 * @return void
	 */
	public function render_tab_content() {
		if ( ! $this->is_tab() || ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		Upsell_Order_Bump_Acr_Db::maybe_upgrade();

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Display filters only.
		$notice = isset( $_GET['acr_notice'] ) ? sanitize_key( wp_unslash( $_GET['acr_notice'] ) ) : '';
		$status = isset( $_GET['acr_status'] ) ? sanitize_key( wp_unslash( $_GET['acr_status'] ) ) : '';
		$paged  = isset( $_GET['acr_page'] ) ? max( 1, absint( $_GET['acr_page'] ) ) : 1;
		// A status filter or page number without a section means the carts report.
		$section = self::section( isset( $_GET['acr_section'] ) ? sanitize_key( wp_unslash( $_GET['acr_section'] ) ) : '', ( $status || $paged > 1 ) ? 'reports' : 'dashboard' );
		// phpcs:enable

		$settings = Upsell_Order_Bump_Acr_Db::get_settings();
		$stats    = Upsell_Order_Bump_Acr_Db::stats( 30 );
		$list     = Upsell_Order_Bump_Acr_Db::list_rows( $status, $paged, 20 );
		$external = self::external_plugin_active();
		$paused   = $external && Upsell_Order_Bump_Acr_Engine::external_emails_active();
		$reco_on  = class_exists( 'Upsell_Order_Bump_Reco_Db' ) && Upsell_Order_Bump_Reco_Db::is_enabled() && Upsell_Order_Bump_Reco_Db::has_model();
		$roles    = wp_roles()->get_names();

		if ( 'setup' === $section ) {
			$wizard_done = Upsell_Order_Bump_Acr_Db::wizard_done();
			include plugin_dir_path( __FILE__ ) . 'partials/templates/wps-ubo-acr-wizard.php';
			return;
		}
		$wizard_done = Upsell_Order_Bump_Acr_Db::wizard_done();
		include plugin_dir_path( __FILE__ ) . 'partials/templates/wps-ubo-acr-display.php';
	}
}
