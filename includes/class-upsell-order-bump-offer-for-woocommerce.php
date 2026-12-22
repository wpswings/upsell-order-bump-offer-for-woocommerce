<?php
/**
 * Exit if accessed directly.
 *
 * @since      1.0.0
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 * @author     WP Swings <webmaster@wpswings.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://wpswings.com/?utm_source=wpswings-official&utm_medium=order-bump-org-backend&utm_campaign=official
 * @since      1.0.0
 *
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Upsell_Order_Bump_Offer_For_Woocommerce
 * @subpackage Upsell_Order_Bump_Offer_For_Woocommerce/includes
 * @author     WP Swings <webmaster@wpswings.com>
 */
class Upsell_Order_Bump_Offer_For_Woocommerce {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @var      Upsell_Order_Bump_Offer_For_Woocommerce_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION' ) ) {
			$this->version = UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION;
		} else {
			$this->version = '3.2.0';
		}
		$this->plugin_name = 'upsell-order-bump-offer-for-woocommerce';
		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_heatmap_hooks();
		$this->define_reco_hooks();
		$this->define_gamified_hooks();
		$this->define_acr_hooks();
		$this->define_slide_cart_hooks();
		$this->define_fsb_hooks();
		$this->define_checkout_template_hooks();
		$this->define_phone_field_hooks();
		$this->define_auto_coupon_hooks();
		$this->define_checkout_optimization_hooks();
		$this->define_utm_hooks();
		$this->define_optin_hooks();
		$this->define_page_template_hooks();
		$this->define_extra_pixels_hooks();
		$this->define_metrics_hooks();
		$this->define_ai_copy_hooks();
		$this->define_sticky_atc_hooks();
		$this->define_also_viewed_hooks();
		$this->loader->add_action( 'wps_ubo_migration_notice', 'Upsell_Order_Bump_Version', 'render_notice' );
		$this->define_setup_wizard_hooks();
	}

	/**
	 * Register hooks for the native slide cart.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_slide_cart_hooks() {
		$slide_cart = new Upsell_Order_Bump_Slide_Cart( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $slide_cart, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $slide_cart, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $slide_cart, 'handle_post' );
		$this->loader->add_action( 'admin_enqueue_scripts', $slide_cart, 'enqueue_admin_assets' );
		$this->loader->add_action( 'wp_enqueue_scripts', $slide_cart, 'enqueue_assets' );
		$this->loader->add_action( 'wp_footer', $slide_cart, 'render' );
		$this->loader->add_filter( 'woocommerce_add_to_cart_fragments', $slide_cart, 'fragments' );
		$this->loader->add_action( 'woocommerce_add_to_cart', $slide_cart, 'flag_open_after_add' );
		foreach ( array( 'qty', 'remove', 'add', 'coupon', 'refresh' ) as $endpoint ) {
			$this->loader->add_action( 'wc_ajax_wps_ubo_sc_' . $endpoint, 'Upsell_Order_Bump_Slide_Cart', 'ajax_' . $endpoint );
		}
	}

	/**
	 * Register hooks for the free shipping progress bar.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_fsb_hooks() {
		// Admin: "Free Shipping Bar" tab.
		$fsb_admin = new Upsell_Order_Bump_Fsb_Admin( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $fsb_admin, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $fsb_admin, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $fsb_admin, 'handle_post' );
		$this->loader->add_action( 'admin_enqueue_scripts', $fsb_admin, 'enqueue_assets' );

		// Front end: classic cart / checkout / mini cart, cart and checkout blocks, shortcode.
		$fsb_public = new Upsell_Order_Bump_Fsb_Public( $this->get_version() );
		$this->loader->add_action( 'wp_enqueue_scripts', $fsb_public, 'enqueue_assets' );
		$this->loader->add_action( 'woocommerce_before_cart_table', $fsb_public, 'print_cart' );
		$this->loader->add_action( 'woocommerce_checkout_before_order_review', $fsb_public, 'print_checkout' );
		$this->loader->add_action( 'woocommerce_widget_shopping_cart_before_buttons', $fsb_public, 'print_mini_cart' );
		$this->loader->add_filter( 'woocommerce_update_order_review_fragments', $fsb_public, 'checkout_fragment' );
		$this->loader->add_filter( 'render_block_woocommerce/cart', $fsb_public, 'prepend_to_block', 10, 2 );
		$this->loader->add_filter( 'render_block_woocommerce/checkout', $fsb_public, 'prepend_to_block', 10, 2 );
		$this->loader->add_action( 'init', $fsb_public, 'register_store_api_data' );
		add_shortcode( Upsell_Order_Bump_Fsb_Public::SHORTCODE, array( $fsb_public, 'shortcode' ) );
	}

	/**
	 * Register hooks for the one-page checkout templates.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_checkout_template_hooks() {
		$templates = new Upsell_Order_Bump_Checkout_Templates( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $templates, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $templates, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $templates, 'handle_post' );
		$this->loader->add_action( 'admin_enqueue_scripts', $templates, 'enqueue_admin_assets' );
		$this->loader->add_filter( 'woocommerce_is_checkout', $templates, 'is_checkout' );
		$this->loader->add_action( 'template_redirect', $templates, 'prefill_cart', 5 );
		$this->loader->add_filter( 'body_class', $templates, 'body_class' );
		$this->loader->add_action( 'wp_enqueue_scripts', $templates, 'enqueue_assets', 20 );
		$this->loader->add_action( 'woocommerce_before_checkout_form', $templates, 'brand', 1 );
		$this->loader->add_action( 'woocommerce_checkout_before_customer_details', $templates, 'trust_line', 1 );
		$this->loader->add_action( 'wc_ajax_wps_ubo_opc_toggle', $templates, 'ajax_toggle' );
		add_shortcode( Upsell_Order_Bump_Checkout_Templates::SHORTCODE, array( $templates, 'shortcode' ) );
	}

	/**
	 * Register hooks for the advanced checkout phone field.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_phone_field_hooks() {
		$phone = new Upsell_Order_Bump_Phone_Field( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $phone, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $phone, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $phone, 'handle_post' );
		$this->loader->add_filter( 'woocommerce_billing_fields', $phone, 'phone_fields', 20 );
		$this->loader->add_filter( 'woocommerce_shipping_fields', $phone, 'phone_fields', 20 );
		$this->loader->add_filter( 'woocommerce_checkout_posted_data', $phone, 'posted_data' );
		$this->loader->add_action( 'woocommerce_after_checkout_validation', $phone, 'validate_classic', 10, 2 );
		$this->loader->add_action( 'woocommerce_store_api_checkout_update_order_from_request', $phone, 'validate_block', 10, 2 );
		$this->loader->add_action( 'wp_enqueue_scripts', $phone, 'enqueue_assets', 20 );
	}

	/**
	 * Register hooks for auto-apply coupons (URL parameter and cart rules).
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_auto_coupon_hooks() {
		// Admin: "Auto Coupons" tab.
		$auto_coupon_admin = new Upsell_Order_Bump_Auto_Coupon_Admin( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $auto_coupon_admin, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $auto_coupon_admin, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $auto_coupon_admin, 'handle_post' );
		$this->loader->add_action( 'admin_enqueue_scripts', $auto_coupon_admin, 'enqueue_assets' );

		// Front end: after the cart is loaded from the session.
		$this->loader->add_action( 'wp_loaded', 'Upsell_Order_Bump_Auto_Coupon', 'capture_url_coupon', 30 );
		$this->loader->add_action( 'woocommerce_after_calculate_totals', 'Upsell_Order_Bump_Auto_Coupon', 'sync', 20 );
		$this->loader->add_action( 'woocommerce_removed_coupon', 'Upsell_Order_Bump_Auto_Coupon', 'on_removed' );
	}

	/**
	 * Register hooks for the checkout optimizations.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_checkout_optimization_hooks() {
		$opt = new Upsell_Order_Bump_Checkout_Optimizations( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $opt, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $opt, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $opt, 'handle_post' );
		$this->loader->add_action( 'wp_enqueue_scripts', $opt, 'enqueue_assets', 20 );
		$this->loader->add_filter( 'body_class', $opt, 'body_class' );
		$this->loader->add_action( 'woocommerce_review_order_after_submit', $opt, 'output_badges' );
		$this->loader->add_filter( 'render_block', $opt, 'render_block', 10, 2 );
	}

	/**
	 * Register hooks for UTM tracking (conditions can route on UTM source / medium / campaign).
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_utm_hooks() {
		$utm = new Upsell_Order_Bump_Utm();
		$this->loader->add_action( 'template_redirect', $utm, 'capture', 1 );
		$this->loader->add_action( 'woocommerce_checkout_create_order', $utm, 'save_to_order' );
		$this->loader->add_action( 'woocommerce_store_api_checkout_update_order_from_request', $utm, 'save_to_order' );
	}

	/**
	 * Register hooks for opt-in / lead capture forms.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_optin_hooks() {
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Optin', 'maybe_upgrade' );
		$this->loader->add_action( 'init', 'Upsell_Order_Bump_Optin', 'register_assets' );
		$this->loader->add_action( 'wp_ajax_' . Upsell_Order_Bump_Optin::ACTION, 'Upsell_Order_Bump_Optin', 'ajax_submit' );
		$this->loader->add_action( 'wp_ajax_nopriv_' . Upsell_Order_Bump_Optin::ACTION, 'Upsell_Order_Bump_Optin', 'ajax_submit' );
		$this->loader->add_action( 'admin_post_' . Upsell_Order_Bump_Optin::ACTION, 'Upsell_Order_Bump_Optin', 'post_submit' );
		$this->loader->add_action( 'admin_post_nopriv_' . Upsell_Order_Bump_Optin::ACTION, 'Upsell_Order_Bump_Optin', 'post_submit' );
		$this->loader->add_filter( 'wp_privacy_personal_data_exporters', 'Upsell_Order_Bump_Optin', 'register_exporter' );
		$this->loader->add_filter( 'wp_privacy_personal_data_erasers', 'Upsell_Order_Bump_Optin', 'register_eraser' );
		add_shortcode( Upsell_Order_Bump_Optin::SHORTCODE, array( 'Upsell_Order_Bump_Optin', 'shortcode' ) );
		add_shortcode( Upsell_Order_Bump_Optin_Popup::SHORTCODE, array( 'Upsell_Order_Bump_Optin_Popup', 'button_shortcode' ) );
		$this->loader->add_action( 'wp_footer', 'Upsell_Order_Bump_Optin_Popup', 'render_footer', 5 );

		$optin_admin = new Upsell_Order_Bump_Optin_Admin();
		$this->loader->add_action( 'wps_ubo_setting_tab', $optin_admin, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $optin_admin, 'render_tab_content' );
		$this->loader->add_action( 'admin_enqueue_scripts', $optin_admin, 'enqueue_admin_assets' );
		$this->loader->add_action( 'admin_init', $optin_admin, 'handle_actions' );
		$this->loader->add_action( 'admin_post_wps_ubo_optin_export', $optin_admin, 'export_csv' );
	}

	/**
	 * Register hooks for sales / landing page templates.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_page_template_hooks() {
		$templates = new Upsell_Order_Bump_Page_Templates();
		$this->loader->add_action( 'init', 'Upsell_Order_Bump_Page_Templates', 'register_patterns', 20 );
		$this->loader->add_action( 'wps_ubo_setting_tab', $templates, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $templates, 'render_tab_content' );
		$this->loader->add_action( 'admin_enqueue_scripts', $templates, 'enqueue_admin_assets' );
		$this->loader->add_action( 'admin_init', $templates, 'handle_create' );
	}

	/**
	 * Register hooks for the TikTok, Pinterest and Snapchat pixels.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_extra_pixels_hooks() {
		// Admin: tab on the Reports & Tracking page, next to "Google Analytics" and "FB Pixel".
		$pixels_admin = new Upsell_Order_Bump_Extra_Pixels_Admin();
		$this->loader->add_action( 'wps_wocuf_pro_setting_tab', $pixels_admin, 'render_tab_link' );
		$this->loader->add_action( 'wps_wocuf_pro_setting_tab_html', $pixels_admin, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $pixels_admin, 'handle_post' );

		// Front end.
		$this->loader->add_action( 'wp_head', 'Upsell_Order_Bump_Extra_Pixels', 'print_base_codes', 5 );
		$this->loader->add_action( 'wp_head', 'Upsell_Order_Bump_Extra_Pixels', 'track_parent_order', 100 );
		$this->loader->add_action( 'woocommerce_thankyou', 'Upsell_Order_Bump_Extra_Pixels', 'track_thankyou' );
	}

	/**
	 * Register the dashboard metrics hooks (revenue per visitor, take rate, AOV lift).
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_metrics_hooks() {
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Metrics', 'maybe_upgrade' );
		$this->loader->add_action( 'wps_ubo_reporting_panel_before', 'Upsell_Order_Bump_Metrics', 'render_panel' );
		$this->loader->add_action( 'admin_enqueue_scripts', 'Upsell_Order_Bump_Metrics', 'enqueue_assets' );
		$this->loader->add_action( 'woocommerce_order_status_changed', 'Upsell_Order_Bump_Metrics', 'bust_cache' );
		$this->loader->add_action( 'woocommerce_order_refunded', 'Upsell_Order_Bump_Metrics', 'bust_cache' );

		// Counting: unique visitors, visitors who saw an offer, bumps shown before an order.
		$this->loader->add_action( 'template_redirect', 'Upsell_Order_Bump_Metrics', 'track_visit', 1 );
		$this->loader->add_action( 'wps_ubo_bump_offers_shown', 'Upsell_Order_Bump_Metrics', 'bumps_shown' );
		$this->loader->add_action( 'woocommerce_checkout_create_order', 'Upsell_Order_Bump_Metrics', 'stamp_order' );
		$this->loader->add_action( 'woocommerce_store_api_checkout_update_order_meta', 'Upsell_Order_Bump_Metrics', 'stamp_order_store_api' );
	}

	/**
	 * Register hooks for the AI offer copy writer (order bump edit screen).
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_ai_copy_hooks() {
		$this->loader->add_action( 'admin_enqueue_scripts', 'Upsell_Order_Bump_Ai_Copy', 'enqueue_assets', 30 );
		$this->loader->add_action( 'wp_ajax_' . Upsell_Order_Bump_Ai_Copy::AJAX_ACTION, 'Upsell_Order_Bump_Ai_Copy', 'ajax_generate' );
	}

	/**
	 * Register hooks for the sticky add-to-cart bar.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_sticky_atc_hooks() {
		$sticky_atc = new Upsell_Order_Bump_Sticky_Atc( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $sticky_atc, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $sticky_atc, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $sticky_atc, 'handle_post' );
		$this->loader->add_action( 'admin_enqueue_scripts', $sticky_atc, 'enqueue_admin_assets' );
		$this->loader->add_action( 'wp_enqueue_scripts', $sticky_atc, 'enqueue_assets' );
		$this->loader->add_action( 'wp_footer', $sticky_atc, 'print_bar' );
	}

	/**
	 * Register "Customers also viewed" widget hooks.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_also_viewed_hooks() {
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Also_Viewed', 'maybe_upgrade' );
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Also_Viewed', 'add_privacy_policy_content' );
		$this->loader->add_action( Upsell_Order_Bump_Also_Viewed::CRON_HOOK, 'Upsell_Order_Bump_Also_Viewed', 'cleanup' );

		$av_admin = new Upsell_Order_Bump_Also_Viewed_Admin( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $av_admin, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $av_admin, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $av_admin, 'handle_post' );
		$this->loader->add_action( 'admin_enqueue_scripts', $av_admin, 'enqueue_assets' );
		$this->loader->add_filter( 'wps_ubo_lite_show_sidebar', $av_admin, 'hide_sidebar', 10, 2 );

		// Shortcode and block exist even when the plugin is off ( they then render nothing ).
		$this->loader->add_action( 'init', 'Upsell_Order_Bump_Also_Viewed', 'register' );

		$wps_ubo_global_options = get_option( 'wps_ubo_global_options', array() );
		$plugin_enabled         = ! empty( $wps_ubo_global_options['wps_bump_enable_plugin'] ) ? $wps_ubo_global_options['wps_bump_enable_plugin'] : 'on';
		if ( 'on' !== $plugin_enabled ) {
			return;
		}
		$this->loader->add_action( 'wp', 'Upsell_Order_Bump_Also_Viewed', 'hook_position' );
		$this->loader->add_action( 'wp_enqueue_scripts', 'Upsell_Order_Bump_Also_Viewed', 'enqueue_assets', 20 );
		$this->loader->add_action( 'wp_ajax_' . Upsell_Order_Bump_Also_Viewed::AJAX_ACTION, 'Upsell_Order_Bump_Also_Viewed', 'ajax_track' );
		$this->loader->add_action( 'wp_ajax_nopriv_' . Upsell_Order_Bump_Also_Viewed::AJAX_ACTION, 'Upsell_Order_Bump_Also_Viewed', 'ajax_track' );
	}

	/**
	 * Register the multi-step setup wizard hooks.
	 *
	 * @since 3.2.0
	 * @return void
	 */
	private function define_setup_wizard_hooks() {
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Setup_Wizard', 'maybe_redirect', 1 );
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Setup_Wizard', 'handle_request' );
		$this->loader->add_action( 'admin_menu', 'Upsell_Order_Bump_Setup_Wizard', 'register_page', 30 );
		$this->loader->add_action( 'admin_head', 'Upsell_Order_Bump_Setup_Wizard', 'hide_menu_item' );
		$this->loader->add_action( 'admin_enqueue_scripts', 'Upsell_Order_Bump_Setup_Wizard', 'enqueue_assets' );
		$this->loader->add_action( 'wps_ubo_setting_tab', 'Upsell_Order_Bump_Setup_Wizard', 'render_tab_link', 99 );
		$this->loader->add_action( 'all_admin_notices', 'Upsell_Order_Bump_Setup_Wizard', 'settings_banner' );
		$this->loader->add_filter( 'plugin_action_links_upsell-order-bump-offer-for-woocommerce/upsell-order-bump-offer-for-woocommerce.php', 'Upsell_Order_Bump_Setup_Wizard', 'plugin_action_links' );
	}

	/**
	 * Register all hooks for the Offer Heatmaps feature.
	 *
	 * @since 3.1.8
	 */
	private function define_heatmap_hooks() {
		// Storage: create/upgrade table for sites updated without re-activation, and retention cron.
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Heatmap_Db', 'maybe_upgrade' );
		$this->loader->add_action( Upsell_Order_Bump_Heatmap_Db::PURGE_CRON, 'Upsell_Order_Bump_Heatmap_Db', 'purge_old' );
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Heatmap_Public', 'add_privacy_policy_content' );

		// A deleted bump or funnel takes its heatmap data with it: new bumps can reuse the id.
		$this->loader->add_action( 'update_option_wps_ubo_bump_list', 'Upsell_Order_Bump_Heatmap_Db', 'purge_removed_bumps', 10, 2 );
		$this->loader->add_action( 'update_option_wps_wocuf_funnels_list', 'Upsell_Order_Bump_Heatmap_Db', 'purge_removed_funnels', 10, 2 );
		$this->loader->add_action( 'update_option_wps_wocuf_pro_funnels_list', 'Upsell_Order_Bump_Heatmap_Db', 'purge_removed_funnels', 10, 2 );

		// Admin: report page, data and settings endpoints.
		$heatmap_admin = new Upsell_Order_Bump_Heatmap_Admin( $this->get_version() );
		$this->loader->add_action( 'admin_menu', $heatmap_admin, 'add_menu', 20 );
		$this->loader->add_action( 'admin_enqueue_scripts', $heatmap_admin, 'enqueue_assets' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_heatmap_data', $heatmap_admin, 'ajax_get_data' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_heatmap_preview', $heatmap_admin, 'ajax_get_preview' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_heatmap_save_settings', $heatmap_admin, 'ajax_save_settings' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_heatmap_delete_all', $heatmap_admin, 'ajax_delete_all' );

		// Public: only when the plugin itself is enabled (no offers are shown otherwise).
		$wps_ubo_global_options = get_option( 'wps_ubo_global_options', array() );
		$plugin_enabled         = ! empty( $wps_ubo_global_options['wps_bump_enable_plugin'] ) ? $wps_ubo_global_options['wps_bump_enable_plugin'] : 'on';

		if ( 'on' === $plugin_enabled ) {
			$heatmap_public = new Upsell_Order_Bump_Heatmap_Public( $this->get_version() );
			$this->loader->add_action( 'wp_enqueue_scripts', $heatmap_public, 'enqueue_tracker', 20 );
			$this->loader->add_filter( 'show_admin_bar', $heatmap_public, 'maybe_hide_admin_bar', 99 );
			$this->loader->add_action( 'wp_ajax_' . Upsell_Order_Bump_Heatmap_Public::AJAX_ACTION, $heatmap_public, 'ingest' );
			$this->loader->add_action( 'wp_ajax_nopriv_' . Upsell_Order_Bump_Heatmap_Public::AJAX_ACTION, $heatmap_public, 'ingest' );
		}
	}

	/**
	 * Register Smart Offer Recommendations hooks (ML + WordPress AI connectors).
	 *
	 * @since 3.1.8
	 * @return void
	 */
	private function define_reco_hooks() {
		// Storage, schema upgrades and background training.
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Reco_Db', 'maybe_upgrade' );
		$this->loader->add_action( Upsell_Order_Bump_Reco_Db::TRAIN_HOOK, 'Upsell_Order_Bump_Reco_Engine', 'run_scheduled' );
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Reco_Admin', 'add_privacy_policy_content' );

		// Admin page, AJAX and per-offer fields on the bump / funnel forms.
		$reco_admin = new Upsell_Order_Bump_Reco_Admin( $this->get_version() );
		$this->loader->add_action( 'admin_menu', $reco_admin, 'add_menu', 21 );
		$this->loader->add_action( 'admin_enqueue_scripts', $reco_admin, 'enqueue_assets', 20 );
		$this->loader->add_action( 'wp_ajax_wps_ubo_reco_save_settings', $reco_admin, 'ajax_save_settings' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_reco_train', $reco_admin, 'ajax_train' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_reco_status', $reco_admin, 'ajax_status' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_reco_delete_model', $reco_admin, 'ajax_delete_model' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_reco_test_ai', $reco_admin, 'ajax_test_ai' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_reco_preview', $reco_admin, 'ajax_preview' );
		$this->loader->add_action( 'wps_ubo_bump_targeting_fields', $reco_admin, 'render_bump_fields', 10, 2 );
		$this->loader->add_filter( 'wps_ubo_bump_before_save', $reco_admin, 'save_bump_fields', 10, 2 );
		$this->loader->add_action( 'wps_ubo_funnel_targeting_fields', $reco_admin, 'render_funnel_fields', 10, 2 );
		$this->loader->add_filter( 'wps_ubo_funnel_before_save', $reco_admin, 'save_funnel_fields', 10, 2 );

		// Front end: product substitution on read, and guards so substitutions are never saved.
		$this->loader->add_filter( 'option_wps_ubo_bump_list', 'Upsell_Order_Bump_Reco_Public', 'filter_bump_list' );
		$this->loader->add_filter( 'option_wps_wocuf_funnels_list', 'Upsell_Order_Bump_Reco_Public', 'filter_funnels_list' );
		$this->loader->add_filter( 'pre_update_option_wps_ubo_bump_list', 'Upsell_Order_Bump_Reco_Public', 'guard_bump_list' );
		$this->loader->add_filter( 'pre_update_option_wps_wocuf_funnels_list', 'Upsell_Order_Bump_Reco_Public', 'guard_funnels_list' );
	}

	/**
	 * Register Gamified bump offer hooks (spin wheel / scratch card).
	 *
	 * @since 3.1.8
	 * @return void
	 */
	private function define_gamified_hooks() {
		// Admin: "Gamified Offers" tab.
		$gamified_admin = new Upsell_Order_Bump_Gamified_Admin( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $gamified_admin, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $gamified_admin, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $gamified_admin, 'handle_post' );
		$this->loader->add_action( 'admin_enqueue_scripts', $gamified_admin, 'enqueue_assets' );
		$this->loader->add_filter( 'wps_ubo_lite_show_sidebar', $gamified_admin, 'hide_sidebar', 10, 2 );

		/*
		 * Prize price override. Read filter runs after Smart Recommendations (20 > 10) and the
		 * write guard runs before it (5 < 10), so both features restore in reverse order.
		 */
		$this->loader->add_filter( 'option_wps_ubo_bump_list', 'Upsell_Order_Bump_Gamified', 'filter_bump_list', 20 );
		$this->loader->add_filter( 'pre_update_option_wps_ubo_bump_list', 'Upsell_Order_Bump_Gamified', 'guard_bump_list', 5 );

		$wps_ubo_global_options = get_option( 'wps_ubo_global_options', array() );
		$plugin_enabled         = ! empty( $wps_ubo_global_options['wps_bump_enable_plugin'] ) ? $wps_ubo_global_options['wps_bump_enable_plugin'] : 'on';
		if ( 'on' !== $plugin_enabled ) {
			return;
		}

		// Front end: render games, server-side draw, accept tracking, order meta.
		$gamified_public = new Upsell_Order_Bump_Gamified_Public( $this->get_version() );
		$this->loader->add_action( 'wp_enqueue_scripts', $gamified_public, 'enqueue_assets', 20 );
		$this->loader->add_filter( 'wps_ubo_bump_offer_output_handled', $gamified_public, 'render_game', 10, 4 );
		$this->loader->add_action( 'wps_ubo_before_bump_offer_html', $gamified_public, 'before_bump_html' );
		$this->loader->add_action( 'wps_ubo_after_bump_offer_html', $gamified_public, 'after_bump_html' );
		$this->loader->add_action( 'wp_ajax_' . Upsell_Order_Bump_Gamified_Public::AJAX_ACTION, $gamified_public, 'ajax_play' );
		$this->loader->add_action( 'wp_ajax_nopriv_' . Upsell_Order_Bump_Gamified_Public::AJAX_ACTION, $gamified_public, 'ajax_play' );
		$this->loader->add_action( 'woocommerce_add_to_cart', $gamified_public, 'track_accept', 10, 6 );
		$this->loader->add_action( 'woocommerce_checkout_create_order_line_item', $gamified_public, 'add_item_meta', 10, 3 );
		$this->loader->add_filter( 'woocommerce_add_cart_item_data', $gamified_public, 'add_prize_to_cart_item', 20 );
		// Prizes are cleared once the order is really placed (cart emptied after payment /
		// order received), not when it is created before payment ( no re-roll on failed payment ).
		$this->loader->add_action( 'woocommerce_cart_emptied', $gamified_public, 'clear_after_order', 99 );
		$this->loader->add_action( 'woocommerce_thankyou', $gamified_public, 'clear_after_paid_order', 99 );
	}

	/**
	 * Register native cart abandonment upsell recovery hooks.
	 * Independent of the existing "Abandoned Cart Bump" integration (external plugin), which is unchanged.
	 *
	 * @since 3.1.8
	 * @return void
	 */
	private function define_acr_hooks() {
		// Storage, scheduling, privacy text.
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Acr_Db', 'maybe_upgrade' );
		$this->loader->add_filter( 'cron_schedules', 'Upsell_Order_Bump_Acr_Db', 'cron_schedules' );
		$this->loader->add_action( Upsell_Order_Bump_Acr_Db::CRON_HOOK, 'Upsell_Order_Bump_Acr_Engine', 'process' );
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Acr_Public', 'add_privacy_policy_content' );
		$this->loader->add_filter( 'wp_privacy_personal_data_exporters', 'Upsell_Order_Bump_Acr_Public', 'register_exporter' );
		$this->loader->add_filter( 'wp_privacy_personal_data_erasers', 'Upsell_Order_Bump_Acr_Public', 'register_eraser' );

		// Admin: "Cart Recovery" tab.
		$acr_admin = new Upsell_Order_Bump_Acr_Admin( $this->get_version() );
		$this->loader->add_action( 'wps_ubo_setting_tab', $acr_admin, 'render_tab_link' );
		$this->loader->add_action( 'wps_ubo_lite_setting_tab_html', $acr_admin, 'render_tab_content' );
		$this->loader->add_action( 'admin_init', $acr_admin, 'handle_post' );
		$this->loader->add_action( 'admin_post_wps_ubo_acr_preview', $acr_admin, 'preview' );
		$this->loader->add_action( 'admin_enqueue_scripts', $acr_admin, 'enqueue_assets' );
		$this->loader->add_filter( 'wps_ubo_lite_show_sidebar', $acr_admin, 'hide_sidebar' );
		$this->loader->add_action( 'admin_notices', $acr_admin, 'setup_notice' );
		$this->loader->add_action( 'admin_init', $acr_admin, 'dismiss_setup_notice' );

		// Front end. Capture, sending and the checkout script stop while the feature is disabled;
		// links in emails already sent (restore, unsubscribe) keep working and honour the emailed price.
		$acr_public = new Upsell_Order_Bump_Acr_Public( $this->get_version() );
		foreach ( array( 'woocommerce_add_to_cart', 'woocommerce_cart_item_removed', 'woocommerce_after_cart_item_quantity_update', 'woocommerce_cart_emptied', 'woocommerce_cart_item_restored' ) as $cart_hook ) {
			$this->loader->add_action( $cart_hook, $acr_public, 'mark_dirty' );
		}
		$this->loader->add_action( 'shutdown', $acr_public, 'maybe_sync', 5 );
		$this->loader->add_action( 'wp_ajax_wps_ubo_acr_capture', $acr_public, 'ajax_capture' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_ubo_acr_capture', $acr_public, 'ajax_capture' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_acr_optout', $acr_public, 'ajax_optout' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_ubo_acr_optout', $acr_public, 'ajax_optout' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_acr_toggle_offer', $acr_public, 'ajax_toggle_offer' );
		$this->loader->add_action( 'wp_ajax_nopriv_wps_ubo_acr_toggle_offer', $acr_public, 'ajax_toggle_offer' );
		$this->loader->add_action( 'template_redirect', $acr_public, 'handle_links', 5 );
		$this->loader->add_action( 'woocommerce_before_calculate_totals', $acr_public, 'apply_offer_price', 30 );
		$this->loader->add_action( 'woocommerce_before_checkout_form', $acr_public, 'print_offer_box', 5 );
		$this->loader->add_filter( 'render_block_woocommerce/checkout', $acr_public, 'prepend_offer_box' );
		$this->loader->add_action( 'woocommerce_checkout_create_order_line_item', $acr_public, 'add_item_meta', 10, 3 );
		// Order created ( before payment ): remember the saved cart. Paid: attribute it.
		$this->loader->add_action( 'woocommerce_checkout_order_processed', $acr_public, 'on_order_classic', 20 );
		$this->loader->add_action( 'woocommerce_store_api_checkout_order_processed', $acr_public, 'on_order_block', 20 );
		$this->loader->add_action( 'woocommerce_payment_complete', $acr_public, 'on_payment_complete', 20 );
		$this->loader->add_action( 'woocommerce_order_status_changed', $acr_public, 'on_status_changed', 20, 4 );
		$this->loader->add_action( 'woocommerce_cart_emptied', $acr_public, 'clear_recovery_session' );
		// The recovery offer is one unit, read-only, and the recovery coupon doesn't stack on it.
		$this->loader->add_action( 'woocommerce_after_cart_item_quantity_update', $acr_public, 'lock_offer_quantity', 10, 4 );
		$this->loader->add_filter( 'woocommerce_store_api_product_quantity_editable', $acr_public, 'offer_quantity_editable', 10, 3 );
		$this->loader->add_filter( 'woocommerce_cart_item_quantity', $acr_public, 'offer_quantity_html', 20, 3 );
		$this->loader->add_filter( 'woocommerce_coupon_is_valid_for_product', $acr_public, 'coupon_not_on_offer', 10, 4 );
		$this->loader->add_action( 'wp_enqueue_scripts', $acr_public, 'enqueue_assets', 20 );
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Upsell_Order_Bump_Offer_For_Woocommerce_Loader. Orchestrates the hooks of the plugin.
	 * - Upsell_Order_Bump_Offer_For_Woocommerce_i18n. Defines internationalization functionality.
	 * - Upsell_Order_Bump_Offer_For_Woocommerce_Admin. Defines all hooks for the admin area.
	 * - Upsell_Order_Bump_Offer_For_Woocommerce_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 */
	private function load_dependencies() {
		/**
		   * The class responsible for orchestrating the actions and filters of the
		   * core plugin.
		   */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-offer-for-woocommerce-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-offer-for-woocommerce-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-offer-for-woocommerce-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'public/class-upsell-order-bump-offer-for-woocommerce-public.php';

		/**
		 * The class responsible for defining all global functions that are used through
		 * out the plugin.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-offer-for-woocommerce-global-functions.php';

		/**
		 * The file responsible for defining Woocommerce Subscriptions compatibility
		 * and handling functions.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-woocommerce-one-click-upsell-funnel-org-subs-comp.php';

		/**
		 * The class responsible for the Onboarding functionality.
		 */
		if ( ! class_exists( 'Wpswings_Onboarding_Helper' ) ) {

			require_once plugin_dir_path( __DIR__ ) . 'includes/class-wpswings-onboarding-helper.php';
			new Wpswings_Onboarding_Helper( $this->get_plugin_name(), $this->get_version() );
		}

		/**
		 * The class responsible for Sales by Order Bump - Data handling and Stats.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'reporting/class-wps-upsell-order-bump-report-sales-by-bump.php';

		/**
		 * The class responsible for the admin Talk to an Expert workflow.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-talk-to-expert-form.php';

		/**
		 * The classes responsible for Offer Heatmaps (click / hover tracking on offer templates).
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-heatmap-db.php';
		require_once plugin_dir_path( __DIR__ ) . 'public/class-upsell-order-bump-heatmap-public.php';
		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-heatmap-admin.php';

		/**
		 * Smart Offer Recommendations (ML + WordPress AI connectors).
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-reco-db.php';
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-reco-engine.php';
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-reco-ai.php';
		require_once plugin_dir_path( __DIR__ ) . 'public/class-upsell-order-bump-reco-public.php';
		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-reco-admin.php';

		/**
		 * Gamified bump offers (spin wheel / scratch card).
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-gamified.php';
		require_once plugin_dir_path( __DIR__ ) . 'public/class-upsell-order-bump-gamified-public.php';
		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-gamified-admin.php';

		/**
		 * Native cart abandonment upsell recovery.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-acr-db.php';
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-acr-engine.php';
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-acr-mailer.php';
		require_once plugin_dir_path( __DIR__ ) . 'public/class-upsell-order-bump-acr-public.php';
		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-acr-admin.php';

		/**
		 * Native slide cart.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-slide-cart.php';

		/**
		 * Free shipping progress bar.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-fsb.php';

		require_once plugin_dir_path( __DIR__ ) . 'public/class-upsell-order-bump-fsb-public.php';

		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-fsb-admin.php';

		/**
		 * One-page checkout templates.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-checkout-templates.php';

		/**
		 * Advanced checkout phone field.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-phone-field.php';

		/**
		 * Auto-apply coupons.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-auto-coupon.php';

		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-auto-coupon-admin.php';

		/**
		 * Checkout optimizations.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-checkout-optimizations.php';

		/**
		 * UTM tracking for visibility / routing conditions.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-utm.php';

		/**
		 * Opt-in / lead capture forms and pages.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-optin.php';

		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-optin-admin.php';

		/**
		 * Sales / landing page templates.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-page-templates.php';

		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-optin-popup.php';

		/**
		 * TikTok, Pinterest and Snapchat pixels.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-extra-pixels.php';

		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-extra-pixels-admin.php';

		/**
		 * Dashboard metrics: revenue per visitor, take rate, AOV lift.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-metrics.php';

		/**
		 * AI offer copy writer.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-ai-copy.php';

		/**
		 * Sticky add-to-cart bar.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-sticky-atc.php';

		/**
		 * "Customers also viewed" widget.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-also-viewed.php';

		require_once plugin_dir_path( __DIR__ ) . 'admin/class-upsell-order-bump-also-viewed-admin.php';

		/**
		 * Free / Pro version alignment.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-version.php';

		/**
		 * Setup wizard.
		 */
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-upsell-order-bump-setup-wizard.php';

		$this->loader = new Upsell_Order_Bump_Offer_For_Woocommerce_Loader();
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Upsell_Order_Bump_Offer_For_Woocommerce_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 */
	private function set_locale() {
		 $plugin_i18n = new Upsell_Order_Bump_Offer_For_Woocommerce_I18n();

		$this->loader->add_action( 'init', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 */
	private function define_admin_hooks() {
		 $plugin_admin = new Upsell_Order_Bump_Offer_For_Woocommerce_Admin( $this->get_plugin_name(), $this->get_version() );

		// Check enability of the plugin at settings page.
		$wps_ubo_global_options = get_option( 'wps_ubo_global_options', array() );

		// By default plugin will be enabled.
		$wps_upsell_bump_enable_plugin = ! empty( $wps_ubo_global_options['wps_bump_enable_plugin'] ) ? $wps_ubo_global_options['wps_bump_enable_plugin'] : 'on';

		// Add admin arena.
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'wps_ubo_lite_admin_menu' );
		$this->loader->add_action( 'admin_post_wps_ubo_export_bumps', $plugin_admin, 'handle_bump_export_csv' );
		$this->loader->add_action( 'admin_post_wps_ubo_export_bumps_csv', $plugin_admin, 'handle_bump_export_csv' );
		$this->loader->add_action( 'admin_post_wps_ubo_export_bumps_json', $plugin_admin, 'handle_bump_export_csv' );
		$this->loader->add_action( 'admin_post_wps_ubo_import_bumps', $plugin_admin, 'handle_bump_import' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_import_bumps_csv', $plugin_admin, 'handle_bump_import_ajax' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_import_bumps_json', $plugin_admin, 'handle_bump_import_ajax' );
		$this->loader->add_action( 'wp_ajax_wps_ubo_toggle_bump_status', $plugin_admin, 'handle_bump_status_toggle' );
		$this->loader->add_action( 'admin_post_wps_wocuf_export_funnels_csv', $plugin_admin, 'handle_funnel_export_csv' );
		$this->loader->add_action( 'admin_post_wps_wocuf_export_funnels_json', $plugin_admin, 'handle_funnel_export_csv' );
		$this->loader->add_action( 'wp_ajax_wps_wocuf_import_funnels_csv', $plugin_admin, 'handle_funnel_import_ajax' );
		$this->loader->add_action( 'wp_ajax_wps_wocuf_import_funnels_json', $plugin_admin, 'handle_funnel_import_ajax' );
		$this->loader->add_action( 'wp_ajax_wps_wocuf_toggle_funnel_status', $plugin_admin, 'handle_funnel_status_toggle' );

		// Talk to an Expert form ajax handler.
		$wps_ubo_expert_form = new Upsell_Order_Bump_Talk_To_Expert_Form();
		$this->loader->add_action( 'wp_ajax_' . Upsell_Order_Bump_Talk_To_Expert_Form::AJAX_ACTION, $wps_ubo_expert_form, 'handle_ajax_submission' );

		$this->loader->add_action( 'wp_ajax_wps_refresh_upsell_funnel_stats', $plugin_admin, 'wps_ajax_get_upsell_funnel_data' );
		$this->loader->add_action( 'wp_ajax_wps_refresh_bump_stats', $plugin_admin, 'wps_ajax_get_bump_stats_data' );

		// Load scripts and styles.
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		// Rest functionality for admin side ajax.
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'attach_admin_search_nonce', 999 );
		$this->loader->add_action( 'wp_ajax_search_products_for_bump', $plugin_admin, 'search_products_for_bump' );
		$this->loader->add_action( 'wp_ajax_search_product_categories_for_bump', $plugin_admin, 'search_product_categories_for_bump' );
		$this->loader->add_action( 'wp_ajax_search_products_for_offers', $plugin_admin, 'search_products_for_offers' );
		$this->loader->add_action( 'wp_ajax_search_coupon_for_offers', $plugin_admin, 'search_coupon_for_offers' );
		$this->loader->add_action( 'wp_ajax_search_products_for_bump_offer_id', $plugin_admin, 'search_products_for_bump_offer_id' );

		// Rest functionality for admin side ajax Of One Click Funnel.
		$this->loader->add_action( 'wp_ajax_seach_products_for_offers', $plugin_admin, 'seach_products_for_offers' );
		$this->loader->add_action( 'wp_ajax_seach_products_for_funnel', $plugin_admin, 'seach_products_for_funnel' );
		$this->loader->add_action( 'wp_ajax_search_product_categories_for_funnel', $plugin_admin, 'search_product_categories_for_funnel' );

		// Dismiss Elementor inactive notice.
		$this->loader->add_action( 'wp_ajax_wps_upsell_dismiss_elementor_inactive_notice', $plugin_admin, 'dismiss_elementor_inactive_notice' );

		// Hide Upsell offer pages in admin panel 'Pages'.
		$this->loader->add_action( 'pre_get_posts', $plugin_admin, 'hide_upsell_offer_pages_in_admin' );
		$this->loader->add_filter( 'page_template', $plugin_admin, 'wps_wocuf_pro_page_template' );

		// Create new offer - ajax handle function.
		if ( ! wps_is_plugin_active_with_version( 'upsell-order-bump-offer-for-woocommerce-pro/upsell-order-bump-offer-for-woocommerce-pro.php', '3.0.0' ) ) {
			$this->loader->add_action( 'wp_ajax_wps_wocuf_pro_return_offer_content', $plugin_admin, 'return_funnel_offer_section_content' );

			// Insert and Activate respective template ajax handle function.
			$this->loader->add_action( 'wp_ajax_wps_upsell_activate_offer_template_ajax', $plugin_admin, 'activate_respective_offer_template' );

			// Add attribute to styles allowed properties.
			$this->loader->add_filter( 'safe_style_css', $plugin_admin, 'wocuf_lite_add_style_attribute' );
		}

		if ( 'on' === $wps_upsell_bump_enable_plugin ) {

			if ( ! wps_is_plugin_active_with_version( 'upsell-order-bump-offer-for-woocommerce-pro/upsell-order-bump-offer-for-woocommerce-pro.php', '3.0.0' ) ) {
				// Adding Upsell Orders column in Orders table in backend.
				$this->loader->add_filter( 'manage_edit-shop_order_columns', $plugin_admin, 'wps_wocuf_pro_add_columns_to_admin_orders', 11 );

				// Populating Upsell Orders column with Single Order or Upsell order.
				$this->loader->add_action( 'manage_shop_order_posts_custom_column', $plugin_admin, 'wps_wocuf_pro_populate_upsell_order_column', 10, 2 );

				$this->loader->add_action( 'woocommerce_shop_order_list_table_custom_column', $plugin_admin, 'wps_wocuf_pro_populate_upsell_order_column', 10, 2 );
				$this->loader->add_filter( 'woocommerce_shop_order_list_table_columns', $plugin_admin, 'wps_wocuf_pro_add_columns_to_admin_orders', 99 );

				// Add Upsell Filtering dropdown for All Orders, No Upsell Orders, Only Upsell Orders.
				$this->loader->add_filter( 'restrict_manage_posts', $plugin_admin, 'wps_wocuf_pro_restrict_manage_posts' );

				// Modifying query vars for filtering Upsell Orders.
				$this->loader->add_filter( 'request', $plugin_admin, 'wps_wocuf_pro_request_query' );

				// Add 'Upsell Support' column on payment gateways page.
				$this->loader->add_filter( 'woocommerce_payment_gateways_setting_columns', $plugin_admin, 'upsell_support_in_payment_gateway' );

				// 'Upsell Support' content on payment gateways page.
				$this->loader->add_action( 'woocommerce_payment_gateways_setting_column_wps_upsell', $plugin_admin, 'upsell_support_content_in_payment_gateway' );

				$this->loader->add_action( 'woocommerce_product_options_general_product_data', $plugin_admin, 'upsell_simple_product_settings' );
				$this->loader->add_action( 'woocommerce_process_product_meta', $plugin_admin, 'upsell_saving_simple_product_dynamic_shipping' );
				$this->loader->add_action( 'woocommerce_product_after_variable_attributes', $plugin_admin, 'upsell_add_custom_price_to_variations', 10, 3 );
				$this->loader->add_action( 'woocommerce_save_product_variation', $plugin_admin, 'upsell_save_custom_price_variations', 10, 2 );
			}
			$this->loader->add_action( 'wp_ajax_wps_ubo_create_label', $plugin_admin, 'wps_ubo_create_label_callback' );
		}

		$this->loader->add_action( 'wp_ajax_wps_ubo_save_popup_system_settings', $plugin_admin, 'wps_ubo_save_popup_system_settings_callback' );

		$this->loader->add_filter( 'woocommerce_admin_reports', $plugin_admin, 'add_upsell_reporting' );

		// Rest functionality for order table.
		$this->loader->add_action( 'manage_shop_order_posts_custom_column', $plugin_admin, 'show_bump_total_content', 20, 2 );
		// Order Bump Report.
		$this->loader->add_filter( 'woocommerce_admin_reports', $plugin_admin, 'add_order_bump_reporting' );

		// Include Order Bump screen for Onboarding pop-up.
		$this->loader->add_filter( 'wps_helper_valid_frontend_screens', $plugin_admin, 'add_wps_frontend_screens' );

		// Include Order Bump plugin for Deactivation pop-up.
		$this->loader->add_filter( 'wps_deactivation_supported_slug', $plugin_admin, 'add_wps_deactivation_screens' );

		// Validate Pro version compatibility.
		$this->loader->add_action( 'plugins_loaded', $plugin_admin, 'validate_version_compatibility' );

		// Db migration hook.
		$this->loader->add_action( 'admin_init', $plugin_admin, 'wps_migrate_db_keys' );

		// Set The Cron For Banner Image.
		$this->loader->add_action( 'admin_init', $plugin_admin, 'wps_uob_set_cron_for_plugin_notification' );

		$this->loader->add_action( 'wps_wgm_check_for_notification_update', $plugin_admin, 'wps_uob_save_notice_message' );

		$this->loader->add_action( 'wp_ajax_wps_sfw_dismiss_notice_banner', $plugin_admin, 'wps_uob_dismiss_notice_banner_callback' );

		$this->loader->add_action( 'wp_ajax_wps_install_and_redirect_upsell_plugin', $plugin_admin, 'wps_install_and_redirect_upsell_plugin_callback' );

		$this->loader->add_action( 'admin_init', $plugin_admin, 'wps_redirect_upsell_page' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality.
	 * of the plugin.
	 *
	 * @since    1.0.0
	 */
	private function define_public_hooks() {
		// Check enability of the plugin at settings page.
		$wps_ubo_global_options = get_option( 'wps_ubo_global_options', array() );

		// By default plugin will be enabled.
		$wps_upsell_bump_enable_plugin = ! empty( $wps_ubo_global_options['wps_bump_enable_plugin'] ) ? $wps_ubo_global_options['wps_bump_enable_plugin'] : 'on';

		// Order bump meta form values are shopper input: always show them as plain text,
		// even when order bumps are switched off ( older orders may still hold them ).
		$this->loader->add_filter( 'woocommerce_order_item_display_meta_value', 'Upsell_Order_Bump_Offer_For_Woocommerce_Public', 'escape_order_bump_meta_value', 10, 3 );

		// One-time clean-up of meta form values stored before WPS-8604.
		$this->loader->add_action( 'admin_init', 'Upsell_Order_Bump_Offer_For_Woocommerce_Public', 'maybe_clean_stored_bump_meta_form_values' );

		if ( 'on' === $wps_upsell_bump_enable_plugin ) {

			$plugin_public = new Upsell_Order_Bump_Offer_For_Woocommerce_Public( $this->get_plugin_name(), $this->get_version() );

			$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
			$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );

			// Add custom hook to show offer bump after payment gateways but before terms as one is not provided by Woocommerce.
			$this->loader->add_action( 'woocommerce_before_template_part', $plugin_public, 'add_bump_offer_custom_hook', 10, 2 );

			// Bump Offer location.
			$bump_offer_location = ! empty( $wps_ubo_global_options['wps_ubo_offer_location'] ) ? $wps_ubo_global_options['wps_ubo_offer_location'] : '_after_payment_gateways';
			$bump_cart_offer_location = ! empty( $wps_ubo_global_options['wps_enable_cart_upsell_location'] ) ? $wps_ubo_global_options['wps_enable_cart_upsell_location'] : '';

			$plugin_path = 'woocommerce-germanized/woocommerce-germanized.php';

			if ( is_plugin_active( $plugin_path ) ) {
				$offer_location_details = wps_ubo_lite_retrieve_bump_location_details_for_wc_germanized_compatibility( $bump_offer_location );
			} else {
				$offer_location_details = wps_ubo_lite_retrieve_bump_location_details( $bump_offer_location );
			}

			// Fox currency.
			$this->loader->add_filter( 'wps_ubo_convert_base_price_diffrent_currency', $plugin_public, 'wps_ubo_convert_diffrent_currency_base_price_callback' );

			// Show bump offer.
			$wps_bump_target_popup_bump = ! empty( $wps_ubo_global_options['wps_bump_popup_bump_offer'] ) ? $wps_ubo_global_options['wps_bump_popup_bump_offer'] : 'on';

			// Bump offer html section with popup function.
			if ( 'with_popup' == $wps_bump_target_popup_bump ) {
				$this->loader->add_action( 'wp_footer', $plugin_public, 'show_offer_bump', 9999 );
			}
			$this->loader->add_action( $offer_location_details['hook'], $plugin_public, 'show_offer_bump', $offer_location_details['priority'] );

			// bump shortcode for all page.
			$this->loader->add_action( 'init', $plugin_public, 'wps_show_offer_bump_shortcode', 999 );

			// Show bump offer on cart.
			$this->loader->add_action( $bump_cart_offer_location, $plugin_public, 'show_offer_bump_on_cart' );

			// Ajax to add bump offer.
			$this->loader->add_action( 'wp_ajax_add_offer_in_cart', $plugin_public, 'add_offer_in_cart' );
			$this->loader->add_action( 'wp_ajax_nopriv_add_offer_in_cart', $plugin_public, 'add_offer_in_cart' );

			// A bump line's quantity stays within the bump's allowed quantity ( any source ).
			$this->loader->add_action( 'woocommerce_after_cart_item_quantity_update', $plugin_public, 'wps_ubo_clamp_bump_line_quantity', 10, 4 );
			$this->loader->add_filter( 'woocommerce_store_api_product_quantity_editable', $plugin_public, 'wps_ubo_bump_line_quantity_editable', 10, 3 );

			// Ajax to sync the quantity of an already added bump offer.
			$this->loader->add_action( 'wp_ajax_wps_ubo_update_offer_quantity', $plugin_public, 'wps_ubo_update_offer_quantity' );
			$this->loader->add_action( 'wp_ajax_nopriv_wps_ubo_update_offer_quantity', $plugin_public, 'wps_ubo_update_offer_quantity' );

			// Ajax for the recommdation product.
			$this->loader->add_action( 'wp_ajax_add_recommendated_offer_in_popup', $plugin_public, 'wps_add_recommendated_offer_in_popup' );
			$this->loader->add_action( 'wp_ajax_nopriv_add_recommendated_offer_in_popup', $plugin_public, 'wps_add_recommendated_offer_in_popup' );

			// Ajax for Ajac Woocommerce Cart.
			$this->loader->add_action( 'wp_ajax_ql_woocommerce_ajax_add_to_cart', $plugin_public, 'ql_woocommerce_ajax_add_to_cart' );
			$this->loader->add_action( 'wp_ajax_nopriv_ql_woocommerce_ajax_add_to_cart', $plugin_public, 'ql_woocommerce_ajax_add_to_cart' );

			// Ajax to add bump offer.
			$this->loader->add_action( 'wp_ajax_wps_add_the_product', $plugin_public, 'wps_add_the_product' );
			$this->loader->add_action( 'wp_ajax_nopriv_wps_add_the_product', $plugin_public, 'wps_add_the_product' );

			// Ajax to remove bump offer.
			$this->loader->add_action( 'wp_ajax_wps_remove_offer_product', $plugin_public, 'wps_remove_offer_product' );
			$this->loader->add_action( 'wp_ajax_nopriv_wps_remove_offer_product', $plugin_public, 'wps_remove_offer_product' );

			// Ajax to add to cart the recommendation.
			$this->loader->add_action( 'wp_ajax_add_to_cart_recommendation', $plugin_public, 'wps_add_to_cart_recommendation' );
			$this->loader->add_action( 'wp_ajax_nopriv_add_to_cart_recommendation', $plugin_public, 'wps_add_to_cart_recommendation' );

			// Ajax to varaition bump offer popup.
			$this->loader->add_action( 'wp_ajax_wps_variation_select_added', $plugin_public, 'wps_variation_select_added' );
			$this->loader->add_action( 'wp_ajax_nopriv_wps_variation_select_added', $plugin_public, 'wps_variation_select_added' );

			// Ajax to add bump offer.
			$this->loader->add_action( 'wp_ajax_add_variation_offer_in_cart', $plugin_public, 'add_variation_offer_in_cart' );
			$this->loader->add_action( 'wp_ajax_nopriv_add_variation_offer_in_cart', $plugin_public, 'add_variation_offer_in_cart' );

			// Change mini Cart content.
			$this->loader->add_filter( 'woocommerce_cart_item_product', $plugin_public, 'change_mini_cart_content', 10, 3 );

			// Ajax to search variation.
			$this->loader->add_action( 'wp_ajax_search_variation_id_by_select', $plugin_public, 'search_variation_id_by_select' );
			$this->loader->add_action( 'wp_ajax_nopriv_search_variation_id_by_select', $plugin_public, 'search_variation_id_by_select' );

			// Ajax to remove bump offer.
			$this->loader->add_action( 'wp_ajax_remove_offer_in_cart', $plugin_public, 'remove_offer_in_cart' );
			$this->loader->add_action( 'wp_ajax_nopriv_remove_offer_in_cart', $plugin_public, 'remove_offer_in_cart' );

			// Global Custom CSS.
			$this->loader->add_action( 'wp_head', $plugin_public, 'global_custom_css' );

			// Global custom JS.
			$this->loader->add_action( 'wp_footer', $plugin_public, 'global_custom_js' );

			// All mandatory functions to be called after adding offer product.
			$this->loader->add_action( 'woocommerce_init', $plugin_public, 'woocommerce_init_ubo_functions' );

			// Hide Order Bump meta from order items.
			$this->loader->add_filter( 'woocommerce_order_item_get_formatted_meta_data', $plugin_public, 'hide_order_bump_meta' );

			// Set any page as order success page.
			$this->loader->add_action( 'template_redirect', $plugin_public, 'wps_redirect_custom_thank_you' );
			$this->loader->add_action( 'init', $plugin_public, 'wps_triggered_shortcode_page' );
			$this->loader->add_action( 'woocommerce_new_order', $plugin_public, 'wps_custom_get_current_order_id', 10, 1 );

			/* Discount at cart section.*/
			$this->loader->add_action( 'woocommerce_blocks_enqueue_cart_block_scripts_after', $plugin_public, 'wps_woo_cart_discount_section' );   // cart discount.

			// Ajax to add the cart discount product in the cart.
			$this->loader->add_action( 'wp_ajax_add_cart_discount_offer_in_cart', $plugin_public, 'wps_add_cart_discount_offer_in_cart' );
			$this->loader->add_action( 'wp_ajax_nopriv_add_cart_discount_offer_in_cart', $plugin_public, 'wps_add_cart_discount_offer_in_cart' );
			$this->loader->add_action( 'woocommerce_before_calculate_totals', $plugin_public, 'wps_order_cart_custom_price_refresh' );

			$this->loader->add_action( 'woocommerce_blocks_enqueue_checkout_block_scripts_after', $plugin_public, 'wps_show_bump_on_checkout_block_callback' );

			$this->loader->add_action( 'woocommerce_blocks_enqueue_cart_block_scripts_after', $plugin_public, 'wps_show_bump_on_cart_block_callback' );

			// Ajax to add to cart the recommendation.
			$this->loader->add_action( 'wp_ajax_add_to_cart_fbt_product', $plugin_public, 'wps_add_to_cart_fbt_product_callback' );
			$this->loader->add_action( 'wp_ajax_nopriv_add_to_cart_fbt_product', $plugin_public, 'wps_add_to_cart_fbt_product_callback' );

			if ( ! wps_is_plugin_active_with_version( 'upsell-order-bump-offer-for-woocommerce-pro/upsell-order-bump-offer-for-woocommerce-pro.php', '3.0.0' ) ) {

				// Hooks Related to one click upsell Start From Here.
				$this->loader->add_action( 'woocommerce_init', $plugin_public, 'check_compatibltiy_instance_cs' );

				// Set cron recurrence time for 'wps_wocuf_twenty_minutes' schedule.
				$this->loader->add_filter( 'cron_schedules', $plugin_public, 'set_cron_schedule_time' );

				// Redirect upsell offer pages if not admin or upsell nonce expired.
				$this->loader->add_action( 'template_redirect', $plugin_public, 'upsell_offer_page_redirect' );

				// Hide upsell offer pages from nav menu front-end.
				$this->loader->add_filter( 'wp_page_menu_args', $plugin_public, 'exclude_pages_from_front_end', 99 );

				// Hide upsell offer pages from added menu list in customizer and admin panel.
				$this->loader->add_filter( 'wp_get_nav_menu_items', $plugin_public, 'exclude_pages_from_menu_list', 10, 3 );

				$wps_upsell_global_settings = get_option( 'wps_upsell_lite_global_options', array() );

				$remove_all_styles = ! empty( $wps_upsell_global_settings['remove_all_styles'] ) ? $wps_upsell_global_settings['remove_all_styles'] : 'yes';

				if ( 'yes' === $remove_all_styles && wps_upsell_lite_elementor_plugin_active_funnel_builder() ) {

					// Remove styles from offer pages.
					$this->loader->add_action( 'wp_print_styles', $plugin_public, 'remove_styles_offer_pages' );
				}

				$this->loader->add_action( 'init', $plugin_public, 'upsell_shortcodes' );

				// Hide currency switcher on any page.
				$this->loader->add_filter( 'wps_currency_switcher_side_switcher_after_html', $plugin_public, 'hide_switcher_on_upsell_page' );

				// Remove http and https from Upsell Action shortcodes added by Page Builders.
				$this->loader->add_filter( 'the_content', $plugin_public, 'filter_upsell_shortcodes_content' );

				// SECURITY FIX REMOVED: The wp_kses_allowed_html filter has been completely removed.
				// The plugin already uses wp_add_inline_script() for custom JavaScript output (see post_global_custom_js),
				// which is the secure WordPress-recommended method. The wp_kses_allowed_html filter was creating a
				// site-wide XSS vulnerability by allowing script tags in all contexts, including user-submitted content
				// from comments and posts by Contributors/Authors. This filter is not needed and has been removed entirely.

				// Initiate Upsell Orders before processing payment.
				$this->loader->add_action( 'woocommerce_checkout_order_processed', $plugin_public, 'wps_wocuf_initate_upsell_orders_shortcode_checkout_org' );

				// Initiate Upsell Orders before processing payment.
				$this->loader->add_action( 'woocommerce_store_api_checkout_order_processed', $plugin_public, 'wps_wocuf_initate_upsell_orders_api_checkout_org', 90 );

				// When user clicks on No thanks for Upsell offer.
				! is_admin() && $this->loader->add_action( 'wp_loaded', $plugin_public, 'wps_wocuf_pro_process_the_funnel' );

				// When user clicks on Add upsell product to my Order.
				! is_admin() && $this->loader->add_action( 'wp_loaded', $plugin_public, 'wps_wocuf_pro_charge_the_offer' );

				// Define Cron schedule fire Event for Order payment process.
				$this->loader->add_action( 'wps_wocuf_lite_order_cron_schedule', $plugin_public, 'order_payment_cron_fire_event' );

				// Global Custom CSS.
				$this->loader->add_action( 'wp_head', $plugin_public, 'post_global_custom_css' );

				// Global custom JS.
				$this->loader->add_action( 'wp_footer', $plugin_public, 'post_global_custom_js' );

				// Reset Timer session for Timer shortcode.
				$this->loader->add_action( 'wp_footer', $plugin_public, 'reset_timer_session_data' );

				// Hide the upsell meta for Upsell order item for Customers.
				! is_admin() && $this->loader->add_filter( 'woocommerce_order_item_get_formatted_meta_data', $plugin_public, 'hide_order_item_formatted_meta_data' );

				// Handle Upsell Orders on Thankyou for Success Rate and Stats.
				$this->loader->add_action( 'woocommerce_thankyou', $plugin_public, 'upsell_sales_by_funnel_handling' );

				// Google Analytics and Facebook Pixel Tracking - Start.

				// GA and FB Pixel Base Code.
				$this->loader->add_action( 'wp_head', $plugin_public, 'add_ga_and_fb_pixel_base_code' );

				// GA and FB Pixel Purchase Event - Track Parent Order on 1st Upsell Offer Page.
				$this->loader->add_action( 'wp_head', $plugin_public, 'ga_and_fb_pixel_purchase_event_for_parent_order', 100 );

				// GA and FB Pixel Purchase Event - Track Order on Thankyou page.
				$this->loader->add_action( 'woocommerce_thankyou', $plugin_public, 'ga_and_fb_pixel_purchase_event' );

				/**
				 * Compatibility for Enhanced Ecommerce Google Analytics Plugin by Tatvic.
				 * Remove plugin's Purchase Event from Thankyou page when
				 * Upsell Purchase is enabled.
				 */
				$this->loader->add_action( 'wp_loaded', $plugin_public, 'upsell_ga_compatibility_for_eega' );

				/**
				 * Compatibility for Facebook for WooCommerce plugin.
				 * Remove plugin's Purchase Event from Thankyou page when
				 * Upsell Purchase is enabled.
				 */
				$this->loader->add_action( 'woocommerce_init', $plugin_public, 'upsell_fbp_compatibility_for_ffw' );

				// Google Analytics and Facebook Pixel Tracking - End.
				$this->loader->add_action( 'woocommerce_after_checkout_billing_form', $plugin_public, 'wps_upsell_add_nonce_field_at_checkout' );
			}
		}
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		 $this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		 return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Upsell_Order_Bump_Offer_For_Woocommerce_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		 return $this->version;
	}

	/**
	 * Public static variable to be accessed in this plugin.
	 *
	 * @var     callback string
	 * @since   1.0.0
	 */
	public static $wps_upsell_bump_list_callback_function = 'wps_upsell_bump_list_callback_return';

	/**
	 * Validate the use of bump lists at org and pro version.
	 *
	 * @since    1.0.0
	 */
	public static function wps_upsell_bump_list_callback_return() {
		 $wps_ubo_offer_array_collection = get_option( 'wps_ubo_bump_list', array() );

		if ( ! isset( $wps_ubo_offer_array_collection ) || empty( $wps_ubo_offer_array_collection ) ) {
			$wps_ubo_offer_array_collection = array();
		}

		if ( wps_ubo_lite_if_pro_exists() && class_exists( 'Upsell_Order_Bump_Offer_For_Woocommerce_Pro' ) ) {

			$wps_upsell_bump_callname_lic = Upsell_Order_Bump_Offer_For_Woocommerce_Pro::$wps_upsell_bump_lic_callback_function;

			$wps_upsell_bump_callname_lic_initial = Upsell_Order_Bump_Offer_For_Woocommerce_Pro::$wps_upsell_bump_lic_ini_callback_function;

			$day_count = Upsell_Order_Bump_Offer_For_Woocommerce_Pro::$wps_upsell_bump_callname_lic_initial();

			if ( Upsell_Order_Bump_Offer_For_Woocommerce_Pro::$wps_upsell_bump_callname_lic() || 0 <= $day_count ) {

				return $wps_ubo_offer_array_collection;
			} else {

				return array();
			}
		} else {

			if ( ! empty( $wps_ubo_offer_array_collection ) ) {
				$first_key = array_key_first( $wps_ubo_offer_array_collection ); // safer.
				$single_first_bump = array(
					$first_key => $wps_ubo_offer_array_collection[ $first_key ],
				);
			} else {
				$single_first_bump = array(); // or handle the case appropriately.
			}

			// Unset Smart Offer Upgrade in case as it's a pro feature.
			$single_first_bump[ key( $wps_ubo_offer_array_collection ) ]['wps_ubo_offer_replace_target'] = 'no';

			return $single_first_bump;
		}
	}
} // End of class.
