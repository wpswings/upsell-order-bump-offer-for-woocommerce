<?php
/**
 * Auto-apply coupons - admin "Auto Coupons" tab.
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
 * Admin tab for auto-apply coupons.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Auto_Coupon_Admin {

	/**
	 * Tab slug, page slug, nonce, capability.
	 *
	 * @var string
	 */
	const TAB          = 'auto-coupons';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_auto_coupon_admin';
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
<path d="M3 8C3 7.4 3.4 7 4 7H20C20.6 7 21 7.4 21 8V10C19.9 10 19 10.9 19 12C19 13.1 19.9 14 21 14V16C21 16.6 20.6 17 20 17H4C3.4 17 3 16.6 3 16V14C4.1 14 5 13.1 5 12C5 10.9 4.1 10 3 10V8Z" stroke="#303030" stroke-linejoin="round"/>
<path d="M10 14L14 10" stroke="#303030" stroke-linecap="round"/><circle cx="10" cy="10" r="0.8" fill="#303030"/><circle cx="14" cy="14" r="0.8" fill="#303030"/>
</svg>
		<?php esc_html_e( 'Auto Coupons', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Action: admin_init - save.
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( ! isset( $_POST['wps_ubo_auto_coupon_save'] ) ) {
			return;
		}
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		check_admin_referer( self::NONCE_ACTION );

		$rules = array();
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.SanitizedInputNotSanitized -- Each value is sanitized below and in sanitize_settings().
		$posted = isset( $_POST['rules'] ) && is_array( $_POST['rules'] ) ? wp_unslash( $_POST['rules'] ) : array();
		foreach ( $posted as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$rules[] = array(
				'coupon'       => isset( $row['coupon'] ) ? sanitize_text_field( $row['coupon'] ) : '',
				'min_subtotal' => isset( $row['min_subtotal'] ) ? wc_format_decimal( sanitize_text_field( $row['min_subtotal'] ) ) : '',
				'products'     => isset( $row['products'] ) ? array_map( 'absint', (array) $row['products'] ) : array(),
				'enabled'      => isset( $row['enabled'] ) ? 'on' : 'off',
			);
		}

		$raw = array(
			'url_enabled'   => isset( $_POST['url_enabled'] ) ? 'on' : 'off',
			'url_param'     => isset( $_POST['url_param'] ) ? sanitize_key( wp_unslash( $_POST['url_param'] ) ) : '',
			'rules_enabled' => isset( $_POST['rules_enabled'] ) ? 'on' : 'off',
			'rules'         => $rules,
		);
		update_option( Upsell_Order_Bump_Auto_Coupon::OPTION, Upsell_Order_Bump_Auto_Coupon::sanitize_settings( $raw ) );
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
		wp_enqueue_script( 'wc-enhanced-select' );
		wp_enqueue_style( 'woocommerce_admin_styles' );
		wp_enqueue_script( 'wps-ubo-auto-coupon-admin', plugin_dir_url( __FILE__ ) . 'js/wps-ubo-auto-coupon-admin.js', array( 'jquery', 'wc-enhanced-select' ), $this->version, true );
		wp_localize_script(
			'wps-ubo-auto-coupon-admin',
			'wpsUboAutoCoupon',
			array(
				'max'     => Upsell_Order_Bump_Auto_Coupon::MAX_RULES,
				'maxText' => __( 'You can add up to 20 rules.', 'upsell-order-bump-offer-for-woocommerce' ),
			)
		);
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
		$settings = Upsell_Order_Bump_Auto_Coupon::get_settings();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		$notice  = isset( $_GET['wps_notice'] ) ? sanitize_key( wp_unslash( $_GET['wps_notice'] ) ) : '';
		$missing = array();
		foreach ( $settings['rules'] as $rule ) {
			if ( ! wc_get_coupon_id_by_code( $rule['coupon'] ) ) {
				$missing[] = $rule['coupon'];
			}
		}
		$sample_link = add_query_arg( $settings['url_param'], 'SAVE10', wc_get_page_permalink( 'shop' ) );
		include plugin_dir_path( __FILE__ ) . 'partials/templates/wps-ubo-auto-coupon-display.php';
	}
}
