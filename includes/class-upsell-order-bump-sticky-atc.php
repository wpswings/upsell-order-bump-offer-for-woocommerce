<?php
/**
 * Sticky add-to-cart bar on the single product page.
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
 * Sticky add-to-cart bar: appears once the product's own add-to-cart button scrolls out of view.
 * Its button works through the product's own form, so variations, product add-ons, validation
 * and AJAX add-to-cart from themes keep working.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Sticky_Atc {

	/**
	 * Option, tab, page, nonce, capability.
	 *
	 * @var string
	 */
	const OPTION       = 'wps_ubo_sticky_atc_settings';
	const TAB          = 'sticky-add-to-cart';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_sticky_atc';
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
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'      => 'off',
			'position'     => 'bottom',
			'devices'      => array( 'desktop', 'mobile' ),
			'show_image'   => 'on',
			'show_rating'  => 'on',
			'show_qty'     => 'on',
			'button_text'  => '',
			'color_bg'     => '#ffffff',
			'color_text'   => '#1d2327',
			'color_button' => '#2271b1',
			'color_btn_tx' => '#ffffff',
			'exclude'      => array(),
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
	 * Sanitize raw settings.
	 *
	 * @param array $raw Raw values.
	 * @return array
	 */
	public static function sanitize_settings( $raw ) {
		$d   = self::defaults();
		$on  = static function ( $key ) use ( $raw, $d ) {
			if ( ! array_key_exists( $key, $raw ) ) {
				return $d[ $key ];
			}
			return 'on' === $raw[ $key ] ? 'on' : 'off';
		};
		$out = array(
			'enabled'     => isset( $raw['enabled'] ) && 'on' === $raw['enabled'] ? 'on' : 'off',
			'position'    => isset( $raw['position'] ) && 'top' === $raw['position'] ? 'top' : 'bottom',
			'show_image'  => $on( 'show_image' ),
			'show_rating' => $on( 'show_rating' ),
			'show_qty'    => $on( 'show_qty' ),
			'button_text' => isset( $raw['button_text'] ) ? mb_substr( sanitize_text_field( $raw['button_text'] ), 0, 40 ) : '',
		);

		$devices        = isset( $raw['devices'] ) && is_array( $raw['devices'] ) ? $raw['devices'] : $d['devices'];
		$out['devices'] = array_values( array_intersect( array( 'desktop', 'mobile' ), array_map( 'sanitize_key', $devices ) ) );

		foreach ( array( 'color_bg', 'color_text', 'color_button', 'color_btn_tx' ) as $key ) {
			$color       = isset( $raw[ $key ] ) ? sanitize_hex_color( $raw[ $key ] ) : '';
			$out[ $key ] = $color ? $color : $d[ $key ];
		}

		$exclude        = isset( $raw['exclude'] ) ? (array) $raw['exclude'] : array();
		$out['exclude'] = array_values( array_unique( array_filter( array_map( 'absint', $exclude ) ) ) );
		return $out;
	}

	/**
	 * Whether the bar shows for a product.
	 *
	 * @param WC_Product|null $product Product.
	 * @return bool
	 */
	public static function shows_for( $product ) {
		$settings = self::get_settings();
		if ( 'on' !== $settings['enabled'] || empty( $settings['devices'] ) || ! $product instanceof WC_Product ) {
			return false;
		}
		if ( in_array( $product->get_id(), $settings['exclude'], true ) ) {
			return false;
		}
		// Grouped products have no single button to proxy; out-of-stock products have nothing to add.
		if ( $product->is_type( 'grouped' ) || ( ! $product->is_purchasable() && ! $product->is_type( 'external' ) ) || ! $product->is_in_stock() ) {
			return false;
		}
		/**
		 * Filter whether the sticky add-to-cart bar shows for a product.
		 *
		 * @since 3.2.0
		 * @param bool       $show    Show.
		 * @param WC_Product $product Product.
		 */
		return (bool) apply_filters( 'wps_ubo_sticky_atc_show', true, $product );
	}

	/**
	 * Bar HTML.
	 *
	 * @param WC_Product $product  Product.
	 * @param array      $settings Settings.
	 * @return string
	 */
	public static function markup( $product, $settings ) {
		$button = '' !== $settings['button_text'] ? $settings['button_text'] : $product->single_add_to_cart_text();
		if ( $product->is_type( 'variable' ) ) {
			$button_choose = __( 'Select options', 'upsell-order-bump-offer-for-woocommerce' );
		}
		$classes = array(
			'wps-ubo-satc',
			'wps-ubo-satc--' . $settings['position'],
			'wps-ubo-satc--type-' . $product->get_type(),
		);
		foreach ( array( 'desktop', 'mobile' ) as $device ) {
			if ( ! in_array( $device, $settings['devices'], true ) ) {
				$classes[] = 'wps-ubo-satc--hide-' . $device;
			}
		}
		$style = sprintf(
			'--wps-ubo-satc-bg:%1$s;--wps-ubo-satc-text:%2$s;--wps-ubo-satc-btn:%3$s;--wps-ubo-satc-btn-text:%4$s;',
			$settings['color_bg'],
			$settings['color_text'],
			$settings['color_button'],
			$settings['color_btn_tx']
		);

		ob_start();
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="<?php echo esc_attr( $style ); ?>" role="region" aria-label="<?php esc_attr_e( 'Quick add to cart', 'upsell-order-bump-offer-for-woocommerce' ); ?>" data-product="<?php echo esc_attr( $product->get_id() ); ?>" hidden>
			<div class="wps-ubo-satc__inner">
				<?php if ( 'on' === $settings['show_image'] ) : ?>
					<div class="wps-ubo-satc__image"><?php echo wp_kses_post( $product->get_image( 'woocommerce_gallery_thumbnail', array( 'alt' => '' ) ) ); ?></div>
				<?php endif; ?>
				<div class="wps-ubo-satc__info">
					<span class="wps-ubo-satc__title"><?php echo esc_html( $product->get_name() ); ?></span>
					<span class="wps-ubo-satc__meta">
						<span class="wps-ubo-satc__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
						<?php if ( 'on' === $settings['show_rating'] && $product->get_average_rating() > 0 ) : ?>
							<span class="wps-ubo-satc__rating"><?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ) ); ?></span>
						<?php endif; ?>
					</span>
				</div>
				<div class="wps-ubo-satc__actions">
					<?php if ( 'on' === $settings['show_qty'] && ! $product->is_sold_individually() && ! $product->is_type( 'external' ) ) : ?>
						<label class="screen-reader-text" for="wps-ubo-satc-qty"><?php esc_html_e( 'Quantity', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
						<input type="number" id="wps-ubo-satc-qty" class="wps-ubo-satc__qty" min="1" step="1" value="1" inputmode="numeric" <?php echo $product->get_max_purchase_quantity() > 0 ? 'max="' . esc_attr( $product->get_max_purchase_quantity() ) . '"' : ''; ?>>
					<?php endif; ?>
					<button type="button" class="wps-ubo-satc__button button alt" data-label="<?php echo esc_attr( $button ); ?>" <?php echo isset( $button_choose ) ? 'data-choose="' . esc_attr( $button_choose ) . '"' : ''; ?>><?php echo esc_html( isset( $button_choose ) ? $button_choose : $button ); ?></button>
				</div>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Action: wp_footer - print the bar on single product pages.
	 *
	 * @return void
	 */
	public function print_bar() {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		$product = wc_get_product( get_queried_object_id() );
		if ( ! self::shows_for( $product ) ) {
			return;
		}
		echo self::markup( $product, self::get_settings() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in markup().
	}

	/**
	 * Action: wp_enqueue_scripts.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( ! function_exists( 'is_product' ) || ! is_product() || ! self::shows_for( wc_get_product( get_queried_object_id() ) ) ) {
			return;
		}
		$base = plugin_dir_url( __DIR__ );
		wp_enqueue_style( 'wps-ubo-sticky-atc', $base . 'public/css/wps-ubo-sticky-atc.css', array(), $this->version );
		wp_enqueue_script( 'wps-ubo-sticky-atc', $base . 'public/js/wps-ubo-sticky-atc.js', array( 'jquery' ), $this->version, true );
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
<rect x="3" y="3" width="18" height="18" rx="2" stroke="#303030"/><path d="M3 16H21" stroke="#303030"/><rect x="14" y="17.5" width="5" height="2" rx="0.5" fill="#303030"/>
</svg>
		<?php esc_html_e( 'Sticky Add to Cart', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Action: admin_init - save.
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( ! isset( $_POST['wps_ubo_sticky_atc_save'] ) ) {
			return;
		}
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		check_admin_referer( self::NONCE_ACTION );

		$raw = array(
			'enabled' => isset( $_POST['enabled'] ) ? 'on' : 'off',
			'devices' => isset( $_POST['devices'] ) && is_array( $_POST['devices'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['devices'] ) ) : array(),
			'exclude' => isset( $_POST['exclude'] ) && is_array( $_POST['exclude'] ) ? array_map( 'absint', wp_unslash( $_POST['exclude'] ) ) : array(),
		);
		foreach ( array( 'show_image', 'show_rating', 'show_qty' ) as $key ) {
			$raw[ $key ] = isset( $_POST[ $key ] ) ? 'on' : 'off';
		}
		foreach ( array( 'position', 'button_text', 'color_bg', 'color_text', 'color_button', 'color_btn_tx' ) as $key ) {
			$raw[ $key ] = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		}
		update_option( self::OPTION, self::sanitize_settings( $raw ) );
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
		wp_enqueue_style( 'woocommerce_admin_styles' );
		wp_enqueue_script( 'wc-enhanced-select' );
		wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".wps-ubo-satc-color").wpColorPicker();});' );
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
		$settings = self::get_settings();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		$notice = isset( $_GET['wps_notice'] ) ? sanitize_key( wp_unslash( $_GET['wps_notice'] ) ) : '';
		include plugin_dir_path( __DIR__ ) . 'admin/partials/templates/wps-ubo-sticky-atc-display.php';
	}
}
