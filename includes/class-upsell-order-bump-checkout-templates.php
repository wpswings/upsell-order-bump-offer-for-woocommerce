<?php
/**
 * One-page checkout templates.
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
 * Ready-made layouts for the classic (shortcode) checkout, and a one-page checkout shortcode
 * that puts a product picker and the checkout form on any page:
 *
 *     [wps_one_page_checkout products="12,34,56" template="two_column"]
 *
 * Layouts are pure CSS on WooCommerce's own checkout markup (a body class), so payment
 * gateways, order bumps and other checkout add-ons keep working.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Checkout_Templates {

	/**
	 * Option, tab, page, nonce, capability, shortcode.
	 *
	 * @var string
	 */
	const OPTION       = 'wps_ubo_checkout_templates';
	const TAB          = 'checkout-templates';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_checkout_templates';
	const OPC_NONCE    = 'wps_ubo_opc';
	const OPC_EMPTIED  = 'wps_ubo_opc_emptied';
	const CAPABILITY   = 'manage_woocommerce';
	const SHORTCODE    = 'wps_one_page_checkout';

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
	 * Available templates: key => label.
	 *
	 * @return array
	 */
	public static function templates() {
		return array(
			'two_column' => __( 'Two columns: details left, sticky order summary right', 'upsell-order-bump-offer-for-woocommerce' ),
			'focused'    => __( 'Focused: distraction-free, header / sidebar / footer hidden', 'upsell-order-bump-offer-for-woocommerce' ),
			'compact'    => __( 'Compact: single narrow column, cards', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * Defaults.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'  => 'off',
			'template' => 'two_column',
			'accent'   => '#2271b1',
			'trust'    => __( 'Secure checkout — your payment details are encrypted.', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * Saved settings.
	 *
	 * @return array
	 */
	public static function get_settings() {
		$saved = get_option( self::OPTION, array() );
		return self::sanitize_settings( is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Sanitize.
	 *
	 * @param array $raw Raw values.
	 * @return array
	 */
	public static function sanitize_settings( $raw ) {
		$d      = self::defaults();
		$accent = isset( $raw['accent'] ) ? sanitize_hex_color( $raw['accent'] ) : '';
		return array(
			'enabled'  => isset( $raw['enabled'] ) && 'on' === $raw['enabled'] ? 'on' : 'off',
			'template' => isset( $raw['template'] ) && isset( self::templates()[ $raw['template'] ] ) ? $raw['template'] : $d['template'],
			'accent'   => $accent ? $accent : $d['accent'],
			'trust'    => array_key_exists( 'trust', $raw ) ? mb_substr( sanitize_text_field( $raw['trust'] ), 0, 160 ) : $d['trust'],
		);
	}

	/**
	 * The current page holds the one-page checkout shortcode.
	 *
	 * @return WP_Post|null The page, or null.
	 */
	public static function opc_page() {
		$post = get_post();
		return ( is_singular() && $post && has_shortcode( (string) $post->post_content, self::SHORTCODE ) ) ? $post : null;
	}

	/**
	 * Shortcode attributes found on the current page.
	 *
	 * @return array
	 */
	public static function opc_atts() {
		$post = self::opc_page();
		if ( ! $post || ! preg_match_all( '/' . get_shortcode_regex( array( self::SHORTCODE ) ) . '/', (string) $post->post_content, $m, PREG_SET_ORDER ) ) {
			return array();
		}
		return self::parse_atts( shortcode_parse_atts( $m[0][3] ) );
	}

	/**
	 * Normalise shortcode attributes.
	 *
	 * @param array|string $atts Raw attributes.
	 * @return array { products: int[], template: string, default: int }
	 */
	public static function parse_atts( $atts ) {
		$atts     = shortcode_atts(
			array(
				'products' => '',
				'template' => '',
				'default'  => '',
			),
			is_array( $atts ) ? $atts : array(),
			self::SHORTCODE
		);
		$products = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', (string) $atts['products'] ) ) ) ) );
		$default  = '' !== $atts['default'] ? absint( $atts['default'] ) : ( $products ? $products[0] : 0 );
		return array(
			'products' => $products,
			'template' => isset( self::templates()[ $atts['template'] ] ) ? $atts['template'] : '',
			'default'  => in_array( $default, $products, true ) ? $default : 0,
		);
	}

	/**
	 * Template for this request, or '' when none applies.
	 *
	 * @return string
	 */
	public static function current_template() {
		if ( is_admin() || ! function_exists( 'is_checkout' ) ) {
			return '';
		}
		$settings = self::get_settings();
		$template = '';
		if ( self::opc_page() ) {
			$atts     = self::opc_atts();
			$template = ! empty( $atts['template'] ) ? $atts['template'] : $settings['template'];
		} elseif ( 'on' === $settings['enabled'] && is_checkout() && ! is_wc_endpoint_url() && ! has_block( 'woocommerce/checkout' ) ) {
			$template = $settings['template'];
		}
		/**
		 * Filter the checkout template for this request ('' = none).
		 *
		 * @since 3.2.0
		 * @param string $template Template key.
		 */
		$template = (string) apply_filters( 'wps_ubo_checkout_template', $template );
		return isset( self::templates()[ $template ] ) ? $template : '';
	}

	/**
	 * Filter: woocommerce_is_checkout - the one-page checkout page is a checkout page, so
	 * WooCommerce loads its checkout scripts there.
	 *
	 * @param bool $is_checkout Is checkout.
	 * @return bool
	 */
	public function is_checkout( $is_checkout ) {
		return $is_checkout || null !== self::opc_page();
	}

	/**
	 * Action: template_redirect - put the default product in an empty cart before output (the
	 * checkout form needs a cart, and a new session cookie must be sent before the page).
	 * Not after the shopper removed the last product on this page.
	 *
	 * @return void
	 */
	public function prefill_cart() {
		if ( ! self::opc_page() || ! function_exists( 'WC' ) || ! WC()->cart || ! WC()->cart->is_empty() ) {
			return;
		}
		if ( WC()->session && in_array( self::opc_page()->ID, (array) WC()->session->get( self::OPC_EMPTIED, array() ), true ) ) {
			return;
		}
		$atts = self::opc_atts();
		if ( $atts['default'] ) {
			WC()->cart->add_to_cart( $atts['default'] );
		}
	}

	/**
	 * Filter: body_class.
	 *
	 * @param array $classes Classes.
	 * @return array
	 */
	public function body_class( $classes ) {
		$template = self::current_template();
		if ( '' !== $template ) {
			$classes[] = 'wps-ubo-ct';
			$classes[] = 'wps-ubo-ct--' . str_replace( '_', '-', $template );
		}
		return $classes;
	}

	/**
	 * Action: wp_enqueue_scripts.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		$template = self::current_template();
		if ( '' === $template ) {
			return;
		}
		$base     = plugin_dir_url( __DIR__ );
		$settings = self::get_settings();
		wp_enqueue_style( 'wps-ubo-checkout-templates', $base . 'public/css/wps-ubo-checkout-templates.css', array(), $this->version );
		wp_add_inline_style( 'wps-ubo-checkout-templates', 'body.wps-ubo-ct{--wps-ubo-ct-accent:' . $settings['accent'] . ';}' );

		if ( self::opc_page() ) {
			wp_enqueue_script( 'wps-ubo-one-page-checkout', $base . 'public/js/wps-ubo-one-page-checkout.js', array( 'jquery' ), $this->version, true );
			wp_localize_script(
				'wps-ubo-one-page-checkout',
				'wpsUboOpc',
				array(
					'url'   => WC_AJAX::get_endpoint( 'wps_ubo_opc_toggle' ),
					'nonce' => wp_create_nonce( self::OPC_NONCE ),
					'page'  => self::opc_page()->ID,
					'error' => __( 'Something went wrong. Please try again.', 'upsell-order-bump-offer-for-woocommerce' ),
				)
			);
		}
	}

	/**
	 * Action: woocommerce_checkout_before_customer_details - trust line on templated checkouts.
	 *
	 * @return void
	 */
	public function trust_line() {
		$text = self::get_settings()['trust'];
		if ( '' !== self::current_template() && '' !== $text ) {
			echo '<p class="wps-ubo-ct__trust"><span aria-hidden="true">&#128274;</span> ' . esc_html( $text ) . '</p>';
		}
	}

	/**
	 * Action: woocommerce_before_checkout_form (priority 1) - logo / site name for the
	 * focused template, which hides the theme header.
	 *
	 * @return void
	 */
	public function brand() {
		if ( 'focused' !== self::current_template() ) {
			return;
		}
		$logo = has_custom_logo() ? get_custom_logo() : '';
		echo '<div class="wps-ubo-ct__brand">' . ( $logo ? wp_kses_post( $logo ) : '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a>' ) . '</div>';
	}

	/**
	 * Quantity of a product in the cart.
	 *
	 * @param int $product_id Product id.
	 * @return int
	 */
	private static function in_cart_qty( $product_id ) {
		$qty = 0;
		if ( WC()->cart ) {
			foreach ( WC()->cart->get_cart() as $item ) {
				if ( (int) $item['product_id'] === $product_id && empty( $item['wps_ubo_offer_product'] ) ) {
					$qty += (int) $item['quantity'];
				}
			}
		}
		return $qty;
	}

	/**
	 * Shortcode [wps_one_page_checkout].
	 *
	 * @param array|string $atts Attributes.
	 * @return string
	 */
	public function shortcode( $atts ) {
		if ( ! function_exists( 'WC' ) || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return '';
		}
		$atts     = self::parse_atts( $atts );
		$products = array();
		foreach ( $atts['products'] as $id ) {
			$product = wc_get_product( $id );
			if ( $product && $product->is_type( 'simple' ) && $product->is_purchasable() && 'publish' === $product->get_status() ) {
				$products[] = $product;
			}
		}
		ob_start();
		?>
		<div class="wps-ubo-opc">
			<?php if ( $products ) : ?>
				<div class="wps-ubo-opc__products">
					<h3 class="wps-ubo-opc__heading"><?php esc_html_e( 'Choose your products', 'upsell-order-bump-offer-for-woocommerce' ); ?></h3>
					<ul class="wps-ubo-opc__list">
						<?php
						foreach ( $products as $product ) :
							$qty      = self::in_cart_qty( $product->get_id() );
							$in_stock = $product->is_in_stock();
							?>
							<li class="wps-ubo-opc__item<?php echo $qty ? ' is-selected' : ''; ?>" data-product="<?php echo esc_attr( $product->get_id() ); ?>">
								<span class="wps-ubo-opc__thumb"><?php echo wp_kses_post( $product->get_image( 'woocommerce_gallery_thumbnail' ) ); ?></span>
								<span class="wps-ubo-opc__info">
									<span class="wps-ubo-opc__name"><?php echo esc_html( $product->get_name() ); ?></span>
									<span class="wps-ubo-opc__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
								</span>
								<?php if ( $in_stock ) : ?>
									<button type="button" class="button wps-ubo-opc__toggle" aria-pressed="<?php echo $qty ? 'true' : 'false'; ?>"
										data-add="<?php esc_attr_e( 'Add', 'upsell-order-bump-offer-for-woocommerce' ); ?>"
										data-remove="<?php esc_attr_e( 'Remove', 'upsell-order-bump-offer-for-woocommerce' ); ?>"
										aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name. */ __( 'Add or remove %s', 'upsell-order-bump-offer-for-woocommerce' ), $product->get_name() ) ); ?>">
										<?php echo $qty ? esc_html__( 'Remove', 'upsell-order-bump-offer-for-woocommerce' ) : esc_html__( 'Add', 'upsell-order-bump-offer-for-woocommerce' ); ?>
									</button>
								<?php else : ?>
									<span class="wps-ubo-opc__oos"><?php esc_html_e( 'Out of stock', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<div class="wps-ubo-opc__checkout">
				<?php
				if ( WC()->cart && WC()->cart->is_empty() ) {
					echo '<p class="wps-ubo-opc__empty">' . esc_html__( 'Add a product above to check out.', 'upsell-order-bump-offer-for-woocommerce' ) . '</p>';
				} else {
					echo do_shortcode( '[woocommerce_checkout]' );
				}
				?>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * WC-AJAX wps_ubo_opc_toggle - add (qty 1) or remove a product of the picker.
	 *
	 * @return void
	 */
	public function ajax_toggle() {
		if ( ! check_ajax_referer( self::OPC_NONCE, 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Your session expired. Please reload the page.', 'upsell-order-bump-offer-for-woocommerce' ) ), 403 );
		}
		$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$product    = $product_id ? wc_get_product( $product_id ) : null;
		if ( ! $product || ! $product->is_type( 'simple' ) || ! $product->is_purchasable() || 'publish' !== $product->get_status() ) {
			wp_send_json_error( array( 'message' => __( 'This product cannot be added.', 'upsell-order-bump-offer-for-woocommerce' ) ), 400 );
		}
		$selected = false;
		if ( self::in_cart_qty( $product_id ) > 0 ) {
			foreach ( WC()->cart->get_cart() as $key => $item ) {
				if ( (int) $item['product_id'] === $product_id && empty( $item['wps_ubo_offer_product'] ) ) {
					WC()->cart->remove_cart_item( $key );
				}
			}
		} else {
			$selected = (bool) WC()->cart->add_to_cart( $product_id, 1 );
			if ( ! $selected ) {
				$errors = wc_get_notices( 'error' );
				wc_clear_notices();
				wp_send_json_error( array( 'message' => $errors ? wp_strip_all_tags( html_entity_decode( (string) $errors[0]['notice'] ) ) : __( 'This product cannot be added.', 'upsell-order-bump-offer-for-woocommerce' ) ), 400 );
			}
		}
		WC()->cart->calculate_totals();
		wc_clear_notices();

		// Emptied by the shopper: don't prefill this page again until a product is added.
		$page_id = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 0;
		if ( $page_id && WC()->session ) {
			$emptied = array_diff( (array) WC()->session->get( self::OPC_EMPTIED, array() ), array( $page_id ) );
			if ( WC()->cart->is_empty() ) {
				$emptied[] = $page_id;
			}
			WC()->session->set( self::OPC_EMPTIED, array_slice( array_values( $emptied ), -20 ) );
		}
		wp_send_json_success(
			array(
				'selected' => $selected,
				'empty'    => WC()->cart->is_empty(),
			)
		);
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
<rect x="3" y="4" width="18" height="16" rx="1.5" stroke="#303030"/><path d="M13 4V20M13 9H21" stroke="#303030"/>
</svg>
		<?php esc_html_e( 'Checkout Templates', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Action: admin_init - save.
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( ! isset( $_POST['wps_ubo_checkout_templates_save'] ) ) {
			return;
		}
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		check_admin_referer( self::NONCE_ACTION );
		update_option(
			self::OPTION,
			self::sanitize_settings(
				array(
					'enabled'  => isset( $_POST['enabled'] ) ? 'on' : 'off',
					'template' => isset( $_POST['template'] ) ? sanitize_key( wp_unslash( $_POST['template'] ) ) : '',
					'accent'   => isset( $_POST['accent'] ) ? sanitize_text_field( wp_unslash( $_POST['accent'] ) ) : '',
					'trust'    => isset( $_POST['trust'] ) ? sanitize_text_field( wp_unslash( $_POST['trust'] ) ) : '',
				)
			)
		);
		wp_safe_redirect( self::url( array( 'wps_notice' => 'saved' ) ) );
		exit;
	}

	/**
	 * Action: admin_enqueue_scripts.
	 *
	 * @return void
	 */
	public function enqueue_admin_assets() {
		if ( ! $this->is_tab() ) {
			return;
		}
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".wps-ubo-ct-color").wpColorPicker();});' );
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
		$settings      = self::get_settings();
		$checkout_id   = wc_get_page_id( 'checkout' );
		$block_checkout = $checkout_id > 0 && has_block( 'woocommerce/checkout', $checkout_id );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		$notice = isset( $_GET['wps_notice'] ) ? sanitize_key( wp_unslash( $_GET['wps_notice'] ) ) : '';
		include plugin_dir_path( __DIR__ ) . 'admin/partials/templates/wps-ubo-checkout-templates-display.php';
	}
}
