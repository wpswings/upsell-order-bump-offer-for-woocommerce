<?php
/**
 * Sales / landing page templates.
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
 * Ready-made sales and landing pages built from core blocks: registered as block patterns and
 * offered in a "Page Templates" gallery that creates a draft page, optionally filled in with a
 * product ( name, price, image, description and a "Buy now" link that goes straight to checkout ).
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Page_Templates {

	/**
	 * Settings tab.
	 *
	 * @var string
	 */
	const TAB = 'page-templates';

	/**
	 * Settings page.
	 *
	 * @var string
	 */
	const PAGE = 'upsell-order-bump-offer-for-woocommerce-setting';

	/**
	 * Capability.
	 *
	 * @var string
	 */
	const CAPABILITY = 'manage_woocommerce';

	/**
	 * Pattern category.
	 *
	 * @var string
	 */
	const CATEGORY = 'wps-upsell-funnel';

	/**
	 * Query arg that marks the "Buy now" links of the templates.
	 *
	 * @var string
	 */
	const BUY_ARG = 'wps_buy_now';

	/**
	 * Set up the "Buy now" links.
	 */
	public function __construct() {
		add_filter( 'woocommerce_add_to_cart_redirect', array( __CLASS__, 'buy_now_redirect' ) );
	}

	/**
	 * Templates: slug => [ title, description, sections, uses_product ].
	 *
	 * @return array[]
	 */
	public static function templates() {
		$templates = array(
			'sales-page'     => array(
				'title'        => __( 'Sales page', 'upsell-order-bump-offer-for-woocommerce' ),
				'description'  => __( 'Long-form page that sells one product.', 'upsell-order-bump-offer-for-woocommerce' ),
				'sections'     => array( __( 'Headline + Buy now', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Product + price', 'upsell-order-bump-offer-for-woocommerce' ), __( '3 benefits', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Testimonials', 'upsell-order-bump-offer-for-woocommerce' ), __( 'FAQ', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Final call to action', 'upsell-order-bump-offer-for-woocommerce' ) ),
				'uses_product' => true,
			),
			'product-launch' => array(
				'title'        => __( 'Product launch', 'upsell-order-bump-offer-for-woocommerce' ),
				'description'  => __( 'Short launch / special offer page.', 'upsell-order-bump-offer-for-woocommerce' ),
				'sections'     => array( __( 'Announcement', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Product image', 'upsell-order-bump-offer-for-woocommerce' ), __( 'What you get', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Price + Buy now', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Guarantee', 'upsell-order-bump-offer-for-woocommerce' ) ),
				'uses_product' => true,
			),
			'lead-magnet'    => array(
				'title'        => __( 'Lead magnet', 'upsell-order-bump-offer-for-woocommerce' ),
				'description'  => __( 'Give away a guide or discount in exchange for an email.', 'upsell-order-bump-offer-for-woocommerce' ),
				'sections'     => array( __( 'Headline', 'upsell-order-bump-offer-for-woocommerce' ), __( 'What they get', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Opt-in form', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Social proof', 'upsell-order-bump-offer-for-woocommerce' ) ),
				'uses_product' => false,
			),
			'webinar'        => array(
				'title'        => __( 'Webinar / event sign-up', 'upsell-order-bump-offer-for-woocommerce' ),
				'description'  => __( 'Registration page for a live session.', 'upsell-order-bump-offer-for-woocommerce' ),
				'sections'     => array( __( 'Event title + date', 'upsell-order-bump-offer-for-woocommerce' ), __( 'What you will learn', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Host', 'upsell-order-bump-offer-for-woocommerce' ), __( 'Registration form', 'upsell-order-bump-offer-for-woocommerce' ) ),
				'uses_product' => false,
			),
		);
		/**
		 * Filter the page templates.
		 *
		 * @since 3.2.0
		 */
		return (array) apply_filters( 'wps_ubo_page_templates', $templates );
	}

	/**
	 * Placeholder values for a product ( or generic ones ).
	 *
	 * @param WC_Product|null $product Product.
	 * @return array
	 */
	public static function placeholders( $product = null ) {
		$values = array(
			'{product_name}'        => __( 'Your product', 'upsell-order-bump-offer-for-woocommerce' ),
			'{product_price}'       => __( 'Special price', 'upsell-order-bump-offer-for-woocommerce' ),
			'{product_description}' => __( 'Describe in one or two sentences what makes this product worth buying today.', 'upsell-order-bump-offer-for-woocommerce' ),
			'{product_image}'       => function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( 'woocommerce_single' ) : '',
			'{buy_url}'             => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/' ),
		);
		if ( $product instanceof WC_Product ) {
			$image  = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_single' );
			$desc   = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
			$values = array(
				'{product_name}'        => $product->get_name(),
				'{product_price}'       => wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ),
				'{product_description}' => $desc ? wp_trim_words( wp_strip_all_tags( $desc ), 40 ) : $values['{product_description}'],
				'{product_image}'       => $image ? $image : $values['{product_image}'],
				'{buy_url}'             => $product->is_type( 'simple' ) ? add_query_arg(
					array(
						'add-to-cart' => $product->get_id(),
						self::BUY_ARG => 1,
					),
					wc_get_checkout_url()
				) : get_permalink( $product->get_id() ),
			);
		}
		return $values;
	}

	/**
	 * Block markup of a template with the placeholders filled in.
	 *
	 * @param string          $slug    Template.
	 * @param WC_Product|null $product Product.
	 * @param string          $optin   Opt-in form id for the form templates ( '' = first form ).
	 * @return string
	 */
	public static function content( $slug, $product = null, $optin = '' ) {
		$method = 'tpl_' . str_replace( '-', '_', $slug );
		if ( ! method_exists( __CLASS__, $method ) ) {
			/**
			 * Markup of a custom template added with wps_ubo_page_templates.
			 *
			 * @since 3.2.0
			 */
			$markup = (string) apply_filters( 'wps_ubo_page_template_content', '', $slug );
		} else {
			$markup = self::$method();
		}
		$values                  = array_map( 'esc_html', self::placeholders( $product ) );
		$values['{product_image}'] = esc_url( self::placeholders( $product )['{product_image}'] );
		$values['{buy_url}']       = esc_url( self::placeholders( $product )['{buy_url}'] );
		$values['{optin_form}']    = '[wps_optin_form' . ( '' !== $optin ? ' id="' . sanitize_key( $optin ) . '"' : '' ) . ']';
		return strtr( $markup, $values );
	}

	/**
	 * Heading block.
	 *
	 * @param string $text  Text.
	 * @param int    $level Level.
	 * @param bool   $center Centered.
	 * @return string
	 */
	private static function h( $text, $level = 2, $center = true ) {
		$attrs = array();
		if ( $center ) {
			$attrs['textAlign'] = 'center';
		}
		if ( 2 !== $level ) {
			$attrs['level'] = $level;
		}
		$json  = $attrs ? ' ' . wp_json_encode( $attrs ) : '';
		$class = 'wp-block-heading' . ( $center ? ' has-text-align-center' : '' );
		return "<!-- wp:heading{$json} -->\n<h{$level} class=\"{$class}\">{$text}</h{$level}>\n<!-- /wp:heading -->\n\n";
	}

	/**
	 * Paragraph block.
	 *
	 * @param string $text   Text.
	 * @param bool   $center Centered.
	 * @return string
	 */
	private static function p( $text, $center = true ) {
		if ( $center ) {
			return "<!-- wp:paragraph {\"align\":\"center\"} -->\n<p class=\"has-text-align-center\">{$text}</p>\n<!-- /wp:paragraph -->\n\n";
		}
		return "<!-- wp:paragraph -->\n<p>{$text}</p>\n<!-- /wp:paragraph -->\n\n";
	}

	/**
	 * Centered button block.
	 *
	 * @param string $label Label.
	 * @param string $url   URL.
	 * @return string
	 */
	private static function button( $label, $url = '{buy_url}' ) {
		return "<!-- wp:buttons {\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"{$url}\">{$label}</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->\n\n";
	}

	/**
	 * Centered image block.
	 *
	 * @param string $url Image URL.
	 * @param string $alt Alt text.
	 * @return string
	 */
	private static function image( $url = '{product_image}', $alt = '{product_name}' ) {
		return "<!-- wp:image {\"width\":\"420px\",\"sizeSlug\":\"large\",\"align\":\"center\"} -->\n<figure class=\"wp-block-image aligncenter size-large is-resized\"><img src=\"{$url}\" alt=\"{$alt}\" style=\"width:420px\"/></figure>\n<!-- /wp:image -->\n\n";
	}

	/**
	 * List block.
	 *
	 * @param string[] $items Items.
	 * @return string
	 */
	private static function ul( $items ) {
		$out = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
		foreach ( $items as $item ) {
			$out .= "<!-- wp:list-item -->\n<li>{$item}</li>\n<!-- /wp:list-item -->";
		}
		return $out . "</ul>\n<!-- /wp:list -->\n\n";
	}

	/**
	 * Columns block, one column per item ( each item is block markup ).
	 *
	 * @param string[] $columns Column contents.
	 * @return string
	 */
	private static function columns( $columns ) {
		$out = "<!-- wp:columns -->\n<div class=\"wp-block-columns\">";
		foreach ( $columns as $column ) {
			$out .= "<!-- wp:column -->\n<div class=\"wp-block-column\">" . $column . "</div>\n<!-- /wp:column -->";
		}
		return $out . "</div>\n<!-- /wp:columns -->\n\n";
	}

	/**
	 * Quote block.
	 *
	 * @param string $text Quote.
	 * @param string $by   Author.
	 * @return string
	 */
	private static function quote( $text, $by ) {
		return "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>{$text}</p>\n<!-- /wp:paragraph --><cite>{$by}</cite></blockquote>\n<!-- /wp:quote -->\n\n";
	}

	/**
	 * Details ( FAQ ) block.
	 *
	 * @param string $question Question.
	 * @param string $answer   Answer.
	 * @return string
	 */
	private static function faq( $question, $answer ) {
		return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>{$question}</summary><!-- wp:paragraph -->\n<p>{$answer}</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n\n";
	}

	/**
	 * Section wrapper ( constrained group ).
	 *
	 * @param string $inner Inner blocks.
	 * @return string
	 */
	private static function section( $inner ) {
		return "<!-- wp:group {\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group\">" . $inner . "</div>\n<!-- /wp:group -->\n\n";
	}

	/**
	 * Separator block.
	 *
	 * @return string
	 */
	private static function hr() {
		return "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->\n\n";
	}

	/**
	 * Sales page.
	 *
	 * @return string
	 */
	private static function tpl_sales_page() {
		$t = 'upsell-order-bump-offer-for-woocommerce';
		return self::section(
			self::h( '{product_name}: ' . esc_html__( 'the upgrade you have been waiting for', $t ), 1 )
			. self::p( '{product_description}' )
			. self::button( esc_html__( 'Buy now', $t ) . ' – {product_price}' )
		)
		. self::section(
			self::image()
		)
		. self::section(
			self::h( esc_html__( 'Why customers love it', $t ) )
			. self::columns(
				array(
					self::h( esc_html__( 'Built to last', $t ), 3 ) . self::p( esc_html__( 'Quality materials and careful craftsmanship.', $t ) ),
					self::h( esc_html__( 'Ready in minutes', $t ), 3 ) . self::p( esc_html__( 'No setup, no learning curve. It just works.', $t ) ),
					self::h( esc_html__( 'Risk free', $t ), 3 ) . self::p( esc_html__( '[Describe your guarantee or return policy]', $t ) ),
				)
			)
		)
		. self::section(
			self::h( esc_html__( 'What our customers say', $t ) )
			. self::columns(
				array(
					self::quote( esc_html__( '[Add a real customer quote]', $t ), esc_html__( '[Customer name]', $t ) ),
					self::quote( esc_html__( '[Add another real customer quote]', $t ), esc_html__( '[Customer name]', $t ) ),
				)
			)
		)
		. self::section(
			self::h( esc_html__( 'Questions', $t ) )
			. self::faq( esc_html__( 'How fast is shipping?', $t ), esc_html__( '[Add your shipping times]', $t ) )
			. self::faq( esc_html__( 'Can I return it?', $t ), esc_html__( '[Add your return policy]', $t ) )
			. self::faq( esc_html__( 'Is checkout secure?', $t ), esc_html__( '[Describe the payment methods you accept]', $t ) )
		)
		. self::section(
			self::hr()
			. self::h( esc_html__( 'Ready to get yours?', $t ) )
			. self::button( esc_html__( 'Buy now', $t ) . ' – {product_price}' )
		);
	}

	/**
	 * Product launch.
	 *
	 * @return string
	 */
	private static function tpl_product_launch() {
		$t = 'upsell-order-bump-offer-for-woocommerce';
		return self::section(
			self::p( '<strong>' . esc_html__( 'Just launched', $t ) . '</strong>' )
			. self::h( esc_html__( 'Introducing', $t ) . ' {product_name}', 1 )
			. self::p( '{product_description}' )
			. self::image()
		)
		. self::section(
			self::h( esc_html__( 'What you get', $t ) )
			. self::ul(
				array(
					esc_html__( 'The complete product, ready to use', $t ),
					esc_html__( '[Add a launch bonus, e.g. free shipping, if you offer one]', $t ),
					esc_html__( '[Add another thing buyers get]', $t ),
				)
			)
		)
		. self::section(
			self::h( esc_html__( 'Launch price', $t ) . ': {product_price}' )
			. self::button( esc_html__( 'Get it now', $t ) )
			. self::p( esc_html__( '[Add your guarantee, or delete this line]', $t ) )
		);
	}

	/**
	 * Lead magnet.
	 *
	 * @return string
	 */
	private static function tpl_lead_magnet() {
		$t = 'upsell-order-bump-offer-for-woocommerce';
		return self::section(
			self::h( esc_html__( 'Get our free guide', $t ), 1 )
			. self::p( esc_html__( 'The 10 tips our best customers use. Free, straight to your inbox.', $t ) )
		)
		. self::section(
			self::columns(
				array(
					self::h( esc_html__( 'Inside the guide', $t ), 3, false ) . self::ul(
						array(
							esc_html__( 'How to choose the right product for you', $t ),
							esc_html__( 'Care tips that make it last longer', $t ),
							esc_html__( 'Members-only discounts', $t ),
						)
					),
					"<!-- wp:shortcode -->\n{optin_form}\n<!-- /wp:shortcode -->\n\n",
				)
			)
		)
		. self::section(
			self::quote( esc_html__( '[Add a real subscriber quote]', $t ), esc_html__( '[Subscriber name]', $t ) )
		);
	}

	/**
	 * Webinar / event.
	 *
	 * @return string
	 */
	private static function tpl_webinar() {
		$t = 'upsell-order-bump-offer-for-woocommerce';
		return self::section(
			self::p( '<strong>' . esc_html__( 'Free live session', $t ) . '</strong>' )
			. self::h( esc_html__( 'Your event title', $t ), 1 )
			. self::p( esc_html__( 'Date and time – online, 45 minutes', $t ) )
		)
		. self::section(
			self::columns(
				array(
					self::h( esc_html__( 'What you will learn', $t ), 3, false ) . self::ul(
						array(
							esc_html__( 'First key takeaway', $t ),
							esc_html__( 'Second key takeaway', $t ),
							esc_html__( 'Live Q&A at the end', $t ),
						)
					) . self::h( esc_html__( 'Your host', $t ), 3, false ) . self::p( esc_html__( 'A short bio of the host and why they are worth listening to.', $t ), false ),
					self::h( esc_html__( 'Save your seat', $t ), 3 ) . "<!-- wp:shortcode -->\n{optin_form}\n<!-- /wp:shortcode -->\n\n",
				)
			)
		);
	}

	/**
	 * Action: init - register the templates as block patterns.
	 *
	 * @return void
	 */
	public static function register_patterns() {
		if ( ! function_exists( 'register_block_pattern' ) ) {
			return;
		}
		register_block_pattern_category( self::CATEGORY, array( 'label' => __( 'Upsell Funnel Builder', 'upsell-order-bump-offer-for-woocommerce' ) ) );
		foreach ( self::templates() as $slug => $template ) {
			register_block_pattern(
				'wps-upsell-funnel/' . $slug,
				array(
					'title'       => $template['title'],
					'description' => $template['description'],
					'categories'  => array( self::CATEGORY ),
					'blockTypes'  => array( 'core/post-content' ),
					'postTypes'   => array( 'page' ),
					'content'     => self::content( $slug ),
				)
			);
		}
	}

	/**
	 * Create a draft page from a template.
	 *
	 * @param string $slug       Template.
	 * @param int    $product_id Product ( 0 = none ).
	 * @param string $title      Page title ( '' = template / product name ).
	 * @return int Page id ( 0 on failure ).
	 */
	public static function create_page( $slug, $product_id = 0, $title = '' ) {
		$templates = self::templates();
		if ( ! isset( $templates[ $slug ] ) ) {
			return 0;
		}
		$product = $product_id && $templates[ $slug ]['uses_product'] ? wc_get_product( $product_id ) : null;
		if ( '' === $title ) {
			$title = $product ? $product->get_name() : $templates[ $slug ]['title'];
		}
		$page = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => $title,
				'post_content' => self::content( $slug, $product ),
			),
			true
		);
		return is_wp_error( $page ) ? 0 : (int) $page;
	}

	/**
	 * Filter: woocommerce_add_to_cart_redirect - after a "Buy now" link added the product, go to the
	 * checkout address without add-to-cart, so refreshing the checkout does not add it again.
	 *
	 * @param string|false $url Redirect URL.
	 * @return string|false
	 */
	public static function buy_now_redirect( $url ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Same request WooCommerce handles without a nonce.
		if ( ! $url && isset( $_GET['add-to-cart'], $_GET[ self::BUY_ARG ] ) ) {
			return wc_get_checkout_url();
		}
		return $url;
	}

	/**
	 * Whether the store has an opt-in form for the form templates.
	 *
	 * @return bool
	 */
	private static function has_optin_form() {
		return ! empty( get_option( 'wps_ubo_optin_forms', array() ) );
	}

	/**
	 * Is the tab open.
	 *
	 * @return bool
	 */
	private function is_tab() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only tab check.
		return is_admin() && isset( $_GET['page'], $_GET['tab'] ) && self::PAGE === $_GET['page'] && self::TAB === $_GET['tab'];
	}

	/**
	 * Action: wps_ubo_setting_tab.
	 *
	 * @return void
	 */
	public function render_tab_link() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		?>
		<a class="nav-tab <?php echo $this->is_tab() ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::PAGE . '&tab=' . self::TAB ) ); ?>"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
<path d="M4 4H20V20H4zM4 9H20M9 9V20" stroke="#303030" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
		<?php esc_html_e( 'Page Templates', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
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
		$ver = defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION' ) ? UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION : '3.2.0';
		wp_enqueue_style( 'woocommerce_admin_styles' );
		wp_enqueue_script( 'wc-enhanced-select' );
		wp_enqueue_style( 'wps-ubo-page-templates', plugin_dir_url( __DIR__ ) . 'admin/css/wps-ubo-page-templates.css', array(), $ver );
	}

	/**
	 * Action: admin_init - create a page.
	 *
	 * @return void
	 */
	public function handle_create() {
		if ( empty( $_POST['wps_ubo_tpl_create'] ) ) {
			return;
		}
		check_admin_referer( 'wps_ubo_tpl_create', 'wps_ubo_tpl_nonce' );
		if ( ! current_user_can( self::CAPABILITY ) || ! current_user_can( 'edit_pages' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		$slug    = sanitize_key( wp_unslash( $_POST['wps_ubo_tpl_create'] ) );
		$product = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$title   = isset( $_POST['page_title'] ) ? sanitize_text_field( wp_unslash( $_POST['page_title'] ) ) : '';
		$page    = self::create_page( $slug, $product, $title );
		wp_safe_redirect( $page ? admin_url( 'post.php?post=' . $page . '&action=edit' ) : admin_url( 'admin.php?page=' . self::PAGE . '&tab=' . self::TAB ) );
		exit;
	}

	/**
	 * Action: wps_ubo_lite_setting_tab_html.
	 *
	 * @return void
	 */
	public function render_tab_content() {
		if ( ! $this->is_tab() || ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		?>
		<div class="wps-ubo-tpl wrap">
			<h2><?php esc_html_e( 'Sales & Landing Page Templates', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Start a page from a ready-made template. Sales templates are filled in with the product you choose, and their "Buy now" buttons add it to the cart and go straight to checkout. Pages are created as drafts and open in the block editor; the templates are also available as block patterns under "Upsell Funnel Builder". Replace the texts in [brackets] with your own before you publish.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<div class="wps-ubo-tpl__grid">
				<?php foreach ( self::templates() as $slug => $template ) : ?>
					<form method="post" class="wps-ubo-tpl__card">
						<?php wp_nonce_field( 'wps_ubo_tpl_create', 'wps_ubo_tpl_nonce' ); ?>
						<div class="wps-ubo-tpl__thumb" aria-hidden="true">
							<?php foreach ( $template['sections'] as $i => $section ) : ?>
								<span class="wps-ubo-tpl__block<?php echo 0 === $i ? ' is-hero' : ''; ?>"><?php echo esc_html( $section ); ?></span>
							<?php endforeach; ?>
						</div>
						<h3><?php echo esc_html( $template['title'] ); ?></h3>
						<p><?php echo esc_html( $template['description'] ); ?></p>
						<?php if ( ! empty( $template['uses_product'] ) ) : ?>
							<label class="wps-ubo-tpl__field"><span><?php esc_html_e( 'Product', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
								<select class="wc-product-search" name="product_id" style="width:100%" data-action="woocommerce_json_search_products" data-allow_clear="true" data-placeholder="<?php esc_attr_e( 'Optional: fill in a product…', 'upsell-order-bump-offer-for-woocommerce' ); ?>"></select>
							</label>
						<?php elseif ( ! self::has_optin_form() ) : ?>
							<p class="wps-ubo-tpl__note is-warning">
								<?php esc_html_e( 'You have no opt-in form yet, so visitors will not see a form on this page.', 'upsell-order-bump-offer-for-woocommerce' ); ?>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::PAGE . '&tab=optin-leads&form=new' ) ); ?>"><?php esc_html_e( 'Create an opt-in form', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
							</p>
						<?php else : ?>
							<p class="wps-ubo-tpl__note"><?php esc_html_e( 'Uses your first opt-in form (Opt-ins & Leads).', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
						<?php endif; ?>
						<label class="wps-ubo-tpl__field"><span><?php esc_html_e( 'Page title', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
							<input type="text" name="page_title" placeholder="<?php echo esc_attr( $template['title'] ); ?>"></label>
						<button type="submit" class="button button-primary" name="wps_ubo_tpl_create" value="<?php echo esc_attr( $slug ); ?>"><?php esc_html_e( 'Create page', 'upsell-order-bump-offer-for-woocommerce' ); ?></button>
					</form>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
