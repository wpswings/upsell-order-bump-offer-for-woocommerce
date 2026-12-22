<?php
/**
 * Free shipping progress bar - admin "Free Shipping Bar" tab.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      3.2.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/admin
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin tab for the free shipping progress bar.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Fsb_Admin {

	/**
	 * Tab slug, page slug, nonce, capability.
	 *
	 * @var string
	 */
	const TAB          = 'free-shipping-bar';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_fsb_admin';
	const CAPABILITY   = 'manage_woocommerce';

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
	 * Action: wps_ubo_setting_tab - nav link.
	 *
	 * @return void
	 */
	public function render_tab_link() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		?>
		<a class="nav-tab <?php echo $this->is_tab() ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( self::url() ); ?>"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
<path d="M2 7H14V16H2V7Z" stroke="#303030" stroke-linejoin="round"/>
<path d="M14 10H18L21 13V16H14V10Z" stroke="#303030" stroke-linejoin="round"/>
<circle cx="6" cy="17.5" r="1.5" stroke="#303030"/><circle cx="17" cy="17.5" r="1.5" stroke="#303030"/>
</svg>
		<?php esc_html_e( 'Free Shipping Bar', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Action: admin_init - save the form (POST, redirect, GET).
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( ! isset( $_POST['wps_ubo_fsb_save'] ) ) {
			return;
		}
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		check_admin_referer( self::NONCE_ACTION );

		$raw = array(
			'enabled'         => isset( $_POST['enabled'] ) ? 'on' : 'off',
			'hide_on_success' => isset( $_POST['hide_on_success'] ) ? 'on' : 'off',
			'locations'       => isset( $_POST['locations'] ) && is_array( $_POST['locations'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['locations'] ) ) : array(),
		);
		foreach ( array( 'threshold_mode', 'custom_amount', 'msg_progress', 'msg_success', 'color_bar', 'color_track', 'color_text' ) as $key ) {
			$raw[ $key ] = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		}

		update_option( Upsell_Order_Bump_Fsb::OPTION, Upsell_Order_Bump_Fsb::sanitize_settings( $raw ) );
		wp_safe_redirect( self::url( array( 'wps_notice' => 'saved' ) ) );
		exit;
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
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".wps-ubo-fsb-color").wpColorPicker();$("input[name=threshold_mode]").on("change",function(){$(".wps-ubo-fsb-custom-row").toggle("custom"===$("input[name=threshold_mode]:checked").val());}).trigger("change");});' );
		wp_enqueue_style( 'wps-ubo-fsb', plugin_dir_url( __DIR__ ) . 'public/css/wps-ubo-fsb.css', array(), $this->version );
	}

	/**
	 * Action: wps_ubo_lite_setting_tab_html - tab content.
	 *
	 * @return void
	 */
	public function render_tab_content() {
		if ( ! $this->is_tab() || ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		$settings = Upsell_Order_Bump_Fsb::get_settings();
		$method   = Upsell_Order_Bump_Fsb::get_free_shipping_method();
		$auto_min = $method ? (float) $method->get_option( 'min_amount', 0 ) : 0;
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		$notice = isset( $_GET['wps_notice'] ) ? sanitize_key( wp_unslash( $_GET['wps_notice'] ) ) : '';

		// Preview at 60% of the threshold (or of 100 when none is known yet).
		$preview_threshold = 'custom' === $settings['threshold_mode'] && $settings['custom_amount'] ? (float) $settings['custom_amount'] : ( $auto_min > 0 ? $auto_min : 100 );
		$preview           = Upsell_Order_Bump_Fsb::markup( Upsell_Order_Bump_Fsb::progress( $preview_threshold * 0.6, $preview_threshold ), $settings, 'preview' );

		include plugin_dir_path( __FILE__ ) . 'partials/templates/wps-ubo-fsb-display.php';
	}
}
