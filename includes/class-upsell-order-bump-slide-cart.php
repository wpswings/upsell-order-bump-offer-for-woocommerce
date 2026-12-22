<?php
/**
 * Native slide (side) cart.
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
 * Slide cart: an off-canvas cart drawer with quantity, remove, coupon, cross-sell offers and
 * checkout button. Its body is a WooCommerce cart fragment, so classic AJAX add-to-cart, the
 * Cart/Checkout blocks and other plugins that refresh fragments keep it up to date.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Slide_Cart {

	/**
	 * Option, tab, page, nonces, capability.
	 *
	 * @var string
	 */
	const OPTION       = 'wps_ubo_slide_cart_settings';
	const TAB          = 'slide-cart';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_slide_cart';
	const ADMIN_NONCE  = 'wps_ubo_slide_cart_admin';
	const CAPABILITY   = 'manage_woocommerce';
	const BODY         = 'div.wps-ubo-sc__body';
	const COUNT        = 'span.wps-ubo-sc__count';
	const SESSION_OPEN = 'wps_ubo_sc_open';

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
			'enabled'        => 'off',
			'title'          => '',
			'side'           => 'right',
			'open_on_add'    => 'on',
			'floating'       => 'on',
			'header_trigger' => 'on',
			'selectors'      => '.site-header-cart .cart-contents, .wc-block-mini-cart__button, a.cart-contents, .header-cart-link',
			'show_coupon'    => 'on',
			'show_upsells'   => 'on',
			'upsell_limit'   => 3,
			'color_accent'   => '#2271b1',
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
		$out = array( 'enabled' => isset( $raw['enabled'] ) && 'on' === $raw['enabled'] ? 'on' : 'off' );
		foreach ( array( 'open_on_add', 'floating', 'header_trigger', 'show_coupon', 'show_upsells' ) as $key ) {
			$out[ $key ] = array_key_exists( $key, $raw ) ? ( 'on' === $raw[ $key ] ? 'on' : 'off' ) : $d[ $key ];
		}
		$out['title']        = isset( $raw['title'] ) ? mb_substr( sanitize_text_field( $raw['title'] ), 0, 60 ) : '';
		$out['side']         = isset( $raw['side'] ) && 'left' === $raw['side'] ? 'left' : 'right';
		$out['upsell_limit'] = isset( $raw['upsell_limit'] ) ? max( 1, min( 6, absint( $raw['upsell_limit'] ) ) ) : $d['upsell_limit'];
		$color               = isset( $raw['color_accent'] ) ? sanitize_hex_color( $raw['color_accent'] ) : '';
		$out['color_accent'] = $color ? $color : $d['color_accent'];

		// CSS selectors only: no braces, tags or quotes.
		$selectors        = isset( $raw['selectors'] ) ? (string) $raw['selectors'] : $d['selectors'];
		$selectors        = preg_replace( '/[{}<>"\'`;\\\\]/', '', wp_strip_all_tags( $selectors ) );
		$out['selectors'] = mb_substr( trim( preg_replace( '/\s+/', ' ', $selectors ) ), 0, 300 );
		return $out;
	}

	/**
	 * Whether the slide cart runs on this request.
	 *
	 * @return bool
	 */
	public static function is_active() {
		if ( 'on' !== self::get_settings()['enabled'] || ! function_exists( 'WC' ) ) {
			return false;
		}
		/**
		 * Filter whether the slide cart is shown on the current page.
		 *
		 * @since 3.2.0
		 * @param bool $show Show (false on cart and checkout pages).
		 */
		return (bool) apply_filters( 'wps_ubo_slide_cart_show', ! ( is_cart() || is_checkout() ) );
	}

	/**
	 * Cart item count.
	 *
	 * @return int
	 */
	private static function count() {
		return WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
	}

	/**
	 * Cross-sell products for the cart (not already in it, purchasable, in stock).
	 *
	 * @param int $limit Max products.
	 * @return WC_Product[]
	 */
	public static function upsell_products( $limit ) {
		if ( ! WC()->cart || WC()->cart->is_empty() ) {
			return array();
		}
		$in_cart = array();
		$ids     = array();
		foreach ( WC()->cart->get_cart() as $item ) {
			$in_cart[] = (int) $item['product_id'];
			$in_cart[] = (int) $item['variation_id'];
			if ( ! empty( $item['data'] ) && $item['data'] instanceof WC_Product ) {
				$source = $item['variation_id'] ? wc_get_product( $item['product_id'] ) : $item['data'];
				$ids    = array_merge( $ids, $source ? $source->get_cross_sell_ids() : array() );
			}
		}
		/**
		 * Filter the product ids offered in the slide cart.
		 *
		 * @since 3.2.0
		 * @param int[] $ids     Candidate product ids (cart items' cross-sells).
		 * @param array $in_cart Product/variation ids already in the cart.
		 */
		$ids      = (array) apply_filters( 'wps_ubo_slide_cart_upsell_ids', array_unique( array_map( 'absint', $ids ) ), $in_cart );
		$products = array();
		foreach ( $ids as $id ) {
			if ( in_array( (int) $id, $in_cart, true ) ) {
				continue;
			}
			$product = wc_get_product( $id );
			if ( $product && $product->is_visible() && $product->is_purchasable() && $product->is_in_stock() ) {
				$products[] = $product;
			}
			if ( count( $products ) >= $limit ) {
				break;
			}
		}
		return $products;
	}

	/**
	 * Drawer body (cart lines, coupons, offers, totals, buttons).
	 *
	 * @return string
	 */
	public static function body_html() {
		$settings = self::get_settings();
		$cart     = WC()->cart;
		ob_start();
		?>
		<div class="wps-ubo-sc__body" data-nonce="<?php echo esc_attr( wp_create_nonce( self::NONCE_ACTION ) ); ?>" data-count="<?php echo esc_attr( self::count() ); ?>">
			<?php if ( ! $cart || $cart->is_empty() ) : ?>
				<div class="wps-ubo-sc__empty">
					<p><?php esc_html_e( 'Your cart is empty.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
					<a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Continue shopping', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
				</div>
			<?php else : ?>
				<ul class="wps-ubo-sc__items">
					<?php
					foreach ( $cart->get_cart() as $key => $item ) :
						$product = isset( $item['data'] ) ? $item['data'] : null;
						if ( ! $product instanceof WC_Product || ! $product->exists() || $item['quantity'] <= 0 ) {
							continue;
						}
						/** This filter is documented in woocommerce/templates/cart/mini-cart.php */
						if ( ! apply_filters( 'woocommerce_widget_cart_item_visible', true, $item, $key ) ) {
							continue;
						}
						$link     = $product->is_visible() ? $product->get_permalink( $item ) : '';
						$name     = apply_filters( 'woocommerce_cart_item_name', $product->get_name(), $item, $key );
						/** This filter is documented in woocommerce/src/StoreApi/Utilities/QuantityLimits.php - order bump lines are read-only, as in the cart block. */
						$editable = (bool) apply_filters( 'woocommerce_store_api_product_quantity_editable', ! $product->is_sold_individually(), $product, $item );
						$editable = $editable && apply_filters( 'wps_ubo_slide_cart_qty_editable', true, $item, $key );
						$max      = $product->get_max_purchase_quantity();
						?>
						<li class="wps-ubo-sc__item" data-key="<?php echo esc_attr( $key ); ?>">
							<div class="wps-ubo-sc__thumb"><?php echo wp_kses_post( $product->get_image( 'woocommerce_gallery_thumbnail' ) ); ?></div>
							<div class="wps-ubo-sc__details">
								<?php if ( $link ) : ?>
									<a class="wps-ubo-sc__name" href="<?php echo esc_url( $link ); ?>"><?php echo wp_kses_post( $name ); ?></a>
								<?php else : ?>
									<span class="wps-ubo-sc__name"><?php echo wp_kses_post( $name ); ?></span>
								<?php endif; ?>
								<?php echo wp_kses_post( wc_get_formatted_cart_item_data( $item ) ); ?>
								<div class="wps-ubo-sc__line">
									<?php if ( $editable ) : ?>
										<span class="wps-ubo-sc__qty">
											<button type="button" class="wps-ubo-sc__step" data-step="-1" aria-label="<?php esc_attr_e( 'Decrease quantity', 'upsell-order-bump-offer-for-woocommerce' ); ?>">&minus;</button>
											<input type="number" min="0" step="1" inputmode="numeric" value="<?php echo esc_attr( $item['quantity'] ); ?>" <?php echo $max > 0 ? 'max="' . esc_attr( $max ) . '"' : ''; ?> aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name. */ __( 'Quantity of %s', 'upsell-order-bump-offer-for-woocommerce' ), wp_strip_all_tags( $product->get_name() ) ) ); ?>">
											<button type="button" class="wps-ubo-sc__step" data-step="1" aria-label="<?php esc_attr_e( 'Increase quantity', 'upsell-order-bump-offer-for-woocommerce' ); ?>">+</button>
										</span>
									<?php else : ?>
										<span class="wps-ubo-sc__qty-fixed">&times; <?php echo esc_html( $item['quantity'] ); ?></span>
									<?php endif; ?>
									<span class="wps-ubo-sc__subtotal"><?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_subtotal', $cart->get_product_subtotal( $product, $item['quantity'] ), $item, $key ) ); ?></span>
								</div>
							</div>
							<button type="button" class="wps-ubo-sc__remove" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name. */ __( 'Remove %s from cart', 'upsell-order-bump-offer-for-woocommerce' ), wp_strip_all_tags( $product->get_name() ) ) ); ?>">&times;</button>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				/**
				 * Fires after the cart lines in the slide cart (e.g. a free shipping bar).
				 *
				 * @since 3.2.0
				 */
				do_action( 'wps_ubo_slide_cart_after_items' );
				?>

				<?php
				$offers = 'on' === $settings['show_upsells'] ? self::upsell_products( $settings['upsell_limit'] ) : array();
				if ( $offers ) :
					?>
					<div class="wps-ubo-sc__offers">
						<h3 class="wps-ubo-sc__heading"><?php esc_html_e( 'You may also like', 'upsell-order-bump-offer-for-woocommerce' ); ?></h3>
						<?php foreach ( $offers as $offer ) : ?>
							<div class="wps-ubo-sc__offer">
								<div class="wps-ubo-sc__thumb"><?php echo wp_kses_post( $offer->get_image( 'woocommerce_gallery_thumbnail' ) ); ?></div>
								<div class="wps-ubo-sc__details">
									<a class="wps-ubo-sc__name" href="<?php echo esc_url( $offer->get_permalink() ); ?>"><?php echo esc_html( $offer->get_name() ); ?></a>
									<span class="wps-ubo-sc__price"><?php echo wp_kses_post( $offer->get_price_html() ); ?></span>
								</div>
								<?php if ( $offer->is_type( 'simple' ) ) : ?>
									<button type="button" class="button wps-ubo-sc__add" data-product="<?php echo esc_attr( $offer->get_id() ); ?>"><?php esc_html_e( 'Add', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
								<?php else : ?>
									<a class="button wps-ubo-sc__choose" href="<?php echo esc_url( $offer->get_permalink() ); ?>"><?php esc_html_e( 'Choose', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="wps-ubo-sc__footer">
					<?php if ( 'on' === $settings['show_coupon'] && wc_coupons_enabled() ) : ?>
						<?php foreach ( $cart->get_applied_coupons() as $code ) : ?>
							<div class="wps-ubo-sc__coupon-applied">
								<span><?php echo esc_html( sprintf( /* translators: %s: coupon code. */ __( 'Coupon: %s', 'upsell-order-bump-offer-for-woocommerce' ), wc_format_coupon_code( $code ) ) ); ?></span>
								<span>-<?php echo wp_kses_post( wc_price( $cart->get_coupon_discount_amount( $code, $cart->display_cart_ex_tax ) ) ); ?></span>
								<button type="button" class="wps-ubo-sc__coupon-remove" data-code="<?php echo esc_attr( $code ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: coupon code. */ __( 'Remove coupon %s', 'upsell-order-bump-offer-for-woocommerce' ), $code ) ); ?>">&times;</button>
							</div>
						<?php endforeach; ?>
						<form class="wps-ubo-sc__coupon">
							<label class="screen-reader-text" for="wps-ubo-sc-coupon"><?php esc_html_e( 'Coupon code', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
							<input type="text" id="wps-ubo-sc-coupon" placeholder="<?php esc_attr_e( 'Coupon code', 'upsell-order-bump-offer-for-woocommerce' ); ?>" autocomplete="off">
							<button type="submit" class="button"><?php esc_html_e( 'Apply', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
						</form>
					<?php endif; ?>
					<p class="wps-ubo-sc__total">
						<span><?php esc_html_e( 'Subtotal', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
						<strong><?php echo wp_kses_post( $cart->get_cart_subtotal() ); ?></strong>
					</p>
					<a class="button wps-ubo-sc__cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'View cart', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
					<a class="button alt wps-ubo-sc__checkout" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Checkout', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Filter: woocommerce_add_to_cart_fragments - keep the drawer and the count in sync.
	 *
	 * @param array $fragments Fragments.
	 * @return array
	 */
	public function fragments( $fragments ) {
		if ( 'on' !== self::get_settings()['enabled'] || ! WC()->cart ) {
			return $fragments;
		}
		$fragments[ self::BODY ]  = self::body_html();
		$fragments[ self::COUNT ] = '<span class="wps-ubo-sc__count">' . esc_html( self::count() ) . '</span>';
		return $fragments;
	}

	/**
	 * Action: woocommerce_add_to_cart - open the drawer on the next page after a non-AJAX add.
	 *
	 * @return void
	 */
	public function flag_open_after_add() {
		if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! WC()->session ) {
			return;
		}
		$settings = self::get_settings();
		if ( 'on' === $settings['enabled'] && 'on' === $settings['open_on_add'] && 'yes' !== get_option( 'woocommerce_cart_redirect_after_add' ) ) {
			WC()->session->set( self::SESSION_OPEN, 1 );
		}
	}

	/**
	 * Action: wp_footer - drawer, overlay and floating button.
	 *
	 * @return void
	 */
	public function render() {
		if ( ! self::is_active() || ! WC()->cart ) {
			return;
		}
		$settings = self::get_settings();
		$open_now = WC()->session && WC()->session->get( self::SESSION_OPEN );
		$title    = '' !== $settings['title'] ? $settings['title'] : __( 'Your cart', 'upsell-order-bump-offer-for-woocommerce' );
		if ( $open_now ) {
			WC()->session->set( self::SESSION_OPEN, null );
		}
		?>
		<div class="wps-ubo-sc wps-ubo-sc--<?php echo esc_attr( $settings['side'] ); ?>" style="--wps-ubo-sc-accent:<?php echo esc_attr( $settings['color_accent'] ); ?>" data-open-now="<?php echo $open_now ? '1' : '0'; ?>">
			<div class="wps-ubo-sc__overlay" hidden></div>
			<aside class="wps-ubo-sc__drawer" id="wps-ubo-sc-drawer" role="dialog" aria-modal="true" aria-labelledby="wps-ubo-sc-title" aria-hidden="true" tabindex="-1">
				<header class="wps-ubo-sc__header">
					<h2 class="wps-ubo-sc__title" id="wps-ubo-sc-title"><?php echo esc_html( $title ); ?> <span class="wps-ubo-sc__count"><?php echo esc_html( self::count() ); ?></span></h2>
					<button type="button" class="wps-ubo-sc__close" aria-label="<?php esc_attr_e( 'Close cart', 'upsell-order-bump-offer-for-woocommerce' ); ?>">&times;</button>
				</header>
				<?php echo self::body_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in body_html(). ?>
				<div class="wps-ubo-sc__loading" aria-hidden="true"></div>
			</aside>
			<?php if ( 'on' === $settings['floating'] ) : ?>
				<button type="button" class="wps-ubo-sc__toggle" aria-controls="wps-ubo-sc-drawer" aria-expanded="false">
					<span class="screen-reader-text"><?php esc_html_e( 'Open cart', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="20" r="1.4" fill="currentColor"/><circle cx="17" cy="20" r="1.4" fill="currentColor"/></svg>
					<span class="wps-ubo-sc__count"><?php echo esc_html( self::count() ); ?></span>
				</button>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Action: wp_enqueue_scripts.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( ! self::is_active() ) {
			return;
		}
		$settings = self::get_settings();
		$base     = plugin_dir_url( __DIR__ );
		wp_enqueue_style( 'wps-ubo-slide-cart', $base . 'public/css/wps-ubo-slide-cart.css', array(), $this->version );
		wp_enqueue_script( 'wps-ubo-slide-cart', $base . 'public/js/wps-ubo-slide-cart.js', array( 'jquery', 'wc-cart-fragments' ), $this->version, true );
		wp_localize_script(
			'wps-ubo-slide-cart',
			'wpsUboSlideCart',
			array(
				'ajaxUrl'   => WC_AJAX::get_endpoint( '%%endpoint%%' ),
				'openOnAdd' => 'on' === $settings['open_on_add'],
				'selectors' => 'on' === $settings['header_trigger'] ? $settings['selectors'] : '',
				'i18n'      => array(
					'error' => __( 'Something went wrong. Please try again.', 'upsell-order-bump-offer-for-woocommerce' ),
				),
			)
		);
		add_filter( 'wp_speculation_rules_href_exclude_paths', array( __CLASS__, 'no_cart_prefetch' ) );
	}

	/**
	 * Filter: wp_speculation_rules_href_exclude_paths - no speculative loading of the cart and checkout
	 * pages. Prefetched on mouse down, they would show (and save back) the cart from before a quantity
	 * change that is still being saved.
	 *
	 * @param string[] $paths Excluded path patterns.
	 * @return string[]
	 */
	public static function no_cart_prefetch( $paths ) {
		foreach ( array( wc_get_cart_url(), wc_get_checkout_url() ) as $url ) {
			$path = (string) wp_parse_url( $url, PHP_URL_PATH );
			if ( '' !== trim( $path, '/' ) ) {
				$paths[] = untrailingslashit( $path ) . '/*';
			}
		}
		return $paths;
	}

	/**
	 * Send the refreshed fragments.
	 *
	 * @param string $message Optional notice text.
	 * @return void
	 */
	private static function send_fragments( $message = '' ) {
		WC()->cart->calculate_totals();
		/** This filter is documented in woocommerce/includes/class-wc-ajax.php */
		$fragments = apply_filters( 'woocommerce_add_to_cart_fragments', array() );
		wp_send_json_success(
			array(
				'fragments' => $fragments,
				'cart_hash' => WC()->cart->get_cart_hash(),
				'message'   => $message,
			)
		);
	}

	/**
	 * Verify the request nonce. An expired nonce (cached page) asks the script to refresh.
	 *
	 * @return void
	 */
	private static function verify() {
		if ( ! WC()->cart || ! check_ajax_referer( self::NONCE_ACTION, 'nonce', false ) ) {
			wp_send_json_error( array( 'code' => 'expired' ), 403 );
		}
	}

	/**
	 * Notices added by WooCommerce during an action, as plain text (and clear them).
	 *
	 * @return string
	 */
	private static function take_errors() {
		$errors = wc_get_notices( 'error' );
		wc_clear_notices();
		$texts = array();
		foreach ( $errors as $notice ) {
			// Plain text: the script inserts it with .text().
			$texts[] = html_entity_decode( wp_strip_all_tags( is_array( $notice ) ? $notice['notice'] : $notice ), ENT_QUOTES, 'UTF-8' );
		}
		return implode( ' ', $texts );
	}

	/**
	 * Action: wc_ajax_wps_ubo_sc_qty - change a line quantity (0 removes it).
	 *
	 * @return void
	 */
	public static function ajax_qty() {
		self::verify();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified in verify().
		$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
		$qty = isset( $_POST['qty'] ) ? wc_stock_amount( wp_unslash( $_POST['qty'] ) ) : 0;
		// phpcs:enable
		$item = WC()->cart->get_cart_item( $key );
		if ( ! $item ) {
			wp_send_json_error( array( 'message' => __( 'This item is no longer in your cart.', 'upsell-order-bump-offer-for-woocommerce' ) ), 404 );
		}
		if ( $qty <= 0 ) {
			WC()->cart->remove_cart_item( $key );
			self::send_fragments();
		}
		$product = $item['data'];
		$max     = $product->get_max_purchase_quantity();
		$notice  = '';
		if ( $max > 0 && $qty > $max ) {
			$qty = $max;
			/* translators: 1: product name, 2: quantity. */
			$notice = sprintf( __( 'You can add at most %2$s of "%1$s" to the cart.', 'upsell-order-bump-offer-for-woocommerce' ), html_entity_decode( wp_strip_all_tags( $product->get_name() ), ENT_QUOTES, 'UTF-8' ), $max );
		}
		/** This filter is documented in woocommerce/includes/class-wc-form-handler.php */
		if ( apply_filters( 'woocommerce_update_cart_validation', true, $key, $item, $qty ) ) {
			WC()->cart->set_quantity( $key, $qty, true );
		}
		self::send_fragments( trim( $notice . ' ' . self::take_errors() ) );
	}

	/**
	 * Action: wc_ajax_wps_ubo_sc_remove - remove a line.
	 *
	 * @return void
	 */
	public static function ajax_remove() {
		self::verify();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in verify().
		$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
		if ( WC()->cart->get_cart_item( $key ) ) {
			WC()->cart->remove_cart_item( $key );
		}
		self::send_fragments();
	}

	/**
	 * Action: wc_ajax_wps_ubo_sc_add - add a simple cross-sell product.
	 *
	 * @return void
	 */
	public static function ajax_add() {
		self::verify();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in verify().
		$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$product    = wc_get_product( $product_id );
		if ( ! $product || ! $product->is_type( 'simple' ) || ! $product->is_purchasable() || ! $product->is_visible() ) {
			wp_send_json_error( array( 'message' => __( 'This product cannot be added.', 'upsell-order-bump-offer-for-woocommerce' ) ), 400 );
		}
		/** This filter is documented in woocommerce/includes/class-wc-ajax.php */
		$valid = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, 1 );
		if ( $valid && false !== WC()->cart->add_to_cart( $product_id, 1 ) ) {
			/** This action is documented in woocommerce/includes/class-wc-ajax.php */
			do_action( 'woocommerce_ajax_added_to_cart', $product_id );
		}
		self::send_fragments( self::take_errors() );
	}

	/**
	 * Action: wc_ajax_wps_ubo_sc_coupon - apply or remove a coupon.
	 *
	 * @return void
	 */
	public static function ajax_coupon() {
		self::verify();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified in verify().
		$code   = isset( $_POST['code'] ) ? wc_format_coupon_code( sanitize_text_field( wp_unslash( $_POST['code'] ) ) ) : '';
		$remove = ! empty( $_POST['remove'] );
		// phpcs:enable
		if ( '' === $code ) {
			wp_send_json_error( array( 'message' => __( 'Please enter a coupon code.', 'upsell-order-bump-offer-for-woocommerce' ) ), 400 );
		}
		if ( $remove ) {
			WC()->cart->remove_coupon( $code );
			wc_clear_notices();
			self::send_fragments();
		}
		WC()->cart->apply_coupon( $code );
		$errors = self::take_errors();
		wc_clear_notices();
		self::send_fragments( $errors );
	}

	/**
	 * Action: wc_ajax_wps_ubo_sc_refresh - fresh drawer and nonce (cached pages, blocks).
	 *
	 * @return void
	 */
	public static function ajax_refresh() {
		if ( ! WC()->cart ) {
			wp_send_json_error( array(), 400 );
		}
		self::send_fragments();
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
<rect x="3" y="3" width="18" height="18" rx="2" stroke="#303030"/><path d="M14 3V21" stroke="#303030"/><path d="M16.5 8H18.5M16.5 11H18.5" stroke="#303030" stroke-linecap="round"/>
</svg>
		<?php esc_html_e( 'Slide Cart', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Action: admin_init - save.
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( ! isset( $_POST['wps_ubo_slide_cart_save'] ) ) {
			return;
		}
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		check_admin_referer( self::ADMIN_NONCE );

		$raw = array();
		foreach ( array( 'enabled', 'open_on_add', 'floating', 'header_trigger', 'show_coupon', 'show_upsells' ) as $key ) {
			$raw[ $key ] = isset( $_POST[ $key ] ) ? 'on' : 'off';
		}
		foreach ( array( 'title', 'side', 'selectors', 'upsell_limit', 'color_accent' ) as $key ) {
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
		wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".wps-ubo-sc-color").wpColorPicker();});' );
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
		$notice     = isset( $_GET['wps_notice'] ) ? sanitize_key( wp_unslash( $_GET['wps_notice'] ) ) : '';
		$xoo_active = is_plugin_active( 'side-cart-woocommerce/xoo-wsc-main.php' );
		include plugin_dir_path( __DIR__ ) . 'admin/partials/templates/wps-ubo-slide-cart-display.php';
	}
}
