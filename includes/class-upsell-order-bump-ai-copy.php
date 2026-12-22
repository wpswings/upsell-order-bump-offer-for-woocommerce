<?php
/**
 * AI offer copy writer: headline + descriptions for order bump offers.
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
 * Writes offer copy with the WordPress AI Client (WordPress 7.0+, Settings > Connectors),
 * the same provider set-up as Smart Recommendations. Only catalog data is sent: product
 * name, short description, categories, prices and the store name. Never customer data.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Ai_Copy {

	/**
	 * AJAX action, nonce, capability, limits.
	 *
	 * @var string
	 */
	const AJAX_ACTION  = 'wps_ubo_ai_copy';
	const NONCE_ACTION = 'wps_ubo_ai_copy';
	const CAPABILITY   = 'manage_woocommerce';

	/**
	 * Requests per user per minute.
	 *
	 * @var int
	 */
	const RATE_LIMIT = 10;

	/**
	 * Max lengths of the generated texts.
	 *
	 * @var int[]
	 */
	const MAX_LEN = array(
		'headline'            => 80,
		'description'         => 240,
		'product_description' => 300,
	);

	/**
	 * Tones offered in the UI.
	 *
	 * @return array slug => label
	 */
	public static function tones() {
		return array(
			'friendly' => __( 'Friendly', 'upsell-order-bump-offer-for-woocommerce' ),
			'urgent'   => __( 'Urgent', 'upsell-order-bump-offer-for-woocommerce' ),
			'premium'  => __( 'Premium', 'upsell-order-bump-offer-for-woocommerce' ),
			'playful'  => __( 'Playful', 'upsell-order-bump-offer-for-woocommerce' ),
			'minimal'  => __( 'Short & simple', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * AI provider chosen for Smart Recommendations (empty = WordPress picks).
	 *
	 * @return string
	 */
	private static function provider() {
		if ( class_exists( 'Upsell_Order_Bump_Reco_Db' ) ) {
			$settings = Upsell_Order_Bump_Reco_Db::get_settings();
			return isset( $settings['ai_provider'] ) ? (string) $settings['ai_provider'] : '';
		}
		return '';
	}

	/**
	 * Availability: { available: bool, reason: string, settings_url: string }.
	 *
	 * @return array
	 */
	public static function status() {
		if ( has_filter( 'wps_ubo_ai_copy_pre_generate' ) ) {
			return array(
				'available'    => true,
				'reason'       => '',
				'settings_url' => admin_url( 'options-connectors.php' ),
			);
		}
		if ( class_exists( 'Upsell_Order_Bump_Reco_Ai' ) ) {
			$status = Upsell_Order_Bump_Reco_Ai::status( array_merge( Upsell_Order_Bump_Reco_Db::get_settings(), array( 'ai_provider' => self::provider() ) ) );
			return array(
				'available'    => (bool) $status['available'],
				'reason'       => (string) $status['reason'],
				'settings_url' => $status['settings_url'],
			);
		}
		return array(
			'available'    => false,
			'reason'       => __( 'The WordPress AI Client requires WordPress 7.0 or newer.', 'upsell-order-bump-offer-for-woocommerce' ),
			'settings_url' => admin_url( 'options-connectors.php' ),
		);
	}

	/**
	 * Catalog-only data about the offer for the prompt.
	 *
	 * @param int    $product_id    Offer product.
	 * @param string $discount      Discount value.
	 * @param string $discount_type "%", "fixed" or "no_disc".
	 * @param string $tone          Tone slug.
	 * @param string $keywords      Extra words from the merchant.
	 * @return array|WP_Error
	 */
	public static function payload( $product_id, $discount, $discount_type, $tone, $keywords ) {
		$product = $product_id ? wc_get_product( $product_id ) : null;
		if ( ! $product ) {
			return new WP_Error( 'wps_ubo_ai_copy_no_product', __( 'Select the offer product first.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}

		$price    = (float) $product->get_price();
		$discount = is_numeric( $discount ) ? (float) $discount : 0.0;
		switch ( $discount_type ) {
			case '%':
				$offer_price = $price * ( 1 - min( 100, max( 0, $discount ) ) / 100 );
				$deal        = $discount > 0 ? $discount . '% off' : '';
				break;
			case 'fixed':
				$offer_price = max( 0, $discount );
				$deal        = $offer_price < $price ? 'special price' : '';
				break;
			default:
				$offer_price = $price;
				$deal        = '';
		}

		$tones = self::tones();
		$tone  = isset( $tones[ $tone ] ) ? $tone : 'friendly';
		$terms = get_the_terms( $product->get_parent_id() ? $product->get_parent_id() : $product->get_id(), 'product_cat' );
		$terms = is_array( $terms ) ? $terms : array();
		$text  = $product->get_short_description() ? $product->get_short_description() : $product->get_description();

		return array(
			'store'           => wp_strip_all_tags( get_bloginfo( 'name' ) ),
			'language'        => get_locale(),
			'currency'        => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ),
			'product'         => $product->get_name(),
			'product_summary' => mb_substr( trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) ), 0, 400 ),
			'categories'      => array_values( wp_list_pluck( $terms, 'name' ) ),
			'regular_price'   => round( $price, wc_get_price_decimals() ),
			'offer_price'     => round( $offer_price, wc_get_price_decimals() ),
			'deal'            => $deal,
			'tone'            => $tone,
			'keywords'        => mb_substr( sanitize_text_field( (string) $keywords ), 0, 100 ),
			'placement'       => 'checkout order bump (one-click add-on shown at checkout)',
		);
	}

	/**
	 * Ask the model for three copy variants.
	 *
	 * @param array $payload Result of payload().
	 * @return array|WP_Error List of { headline, description, product_description }.
	 */
	public static function generate( $payload ) {
		/**
		 * Short-circuit generation (tests, custom providers). Return the raw JSON text or an array.
		 *
		 * @since 3.2.0
		 * @param null|string|array $reply   Reply.
		 * @param array             $payload Prompt payload.
		 */
		$pre = apply_filters( 'wps_ubo_ai_copy_pre_generate', null, $payload );
		if ( null !== $pre ) {
			return self::parse( is_array( $pre ) ? wp_json_encode( $pre ) : (string) $pre );
		}

		$status = self::status();
		if ( ! $status['available'] ) {
			return new WP_Error( 'wps_ubo_ai_copy_unavailable', $status['reason'] );
		}

		$instruction = 'You write short, persuasive e-commerce copy for a checkout order bump: an extra product the shopper can add '
			. 'to the order with one tick. Write in the language of the "language" locale. Follow the requested tone. '
			. 'Mention the deal when there is one; never invent discounts, prices, guarantees or facts that are not in the data. '
			. 'No emojis, no HTML, no quotes around the text. Give 3 different variants. '
			. 'headline: max 60 characters, a call to action (e.g. "Yes! Add the matching case"). '
			. 'description: 1-2 sentences, max 200 characters, why it is worth adding now. '
			. 'product_description: max 250 characters, what the product is and its key benefit. '
			. 'Respond with JSON only: {"variants":[{"headline":"","description":"","product_description":""}]}.';

		$schema = array(
			'type'       => 'object',
			'properties' => array(
				'variants' => array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'headline'            => array( 'type' => 'string' ),
							'description'         => array( 'type' => 'string' ),
							'product_description' => array( 'type' => 'string' ),
						),
						'required'   => array( 'headline', 'description', 'product_description' ),
					),
				),
			),
			'required'   => array( 'variants' ),
		);

		try {
			$builder  = wp_ai_client_prompt( wp_json_encode( $payload ) );
			$provider = self::provider();
			if ( '' !== $provider ) {
				$builder = $builder->using_provider( $provider );
			}
			$text = $builder->using_system_instruction( $instruction )
				->using_temperature( 0.8 )
				->using_max_tokens( 700 )
				->as_json_response( $schema )
				->generate_text();
		} catch ( Throwable $e ) {
			return new WP_Error( 'wps_ubo_ai_copy_failed', $e->getMessage() );
		}
		return is_wp_error( $text ) ? $text : self::parse( (string) $text );
	}

	/**
	 * Parse and clean the model reply.
	 *
	 * @param string $text Raw reply.
	 * @return array|WP_Error
	 */
	public static function parse( $text ) {
		$text = trim( (string) $text );
		// Strip a ```json fence if the model added one.
		$text = preg_replace( '/^```(?:json)?\s*|\s*```$/', '', $text );
		$data = json_decode( $text, true );
		if ( ! is_array( $data ) && preg_match( '/\{.*\}/s', $text, $m ) ) {
			$data = json_decode( $m[0], true );
		}
		if ( ! is_array( $data ) || empty( $data['variants'] ) || ! is_array( $data['variants'] ) ) {
			return new WP_Error( 'wps_ubo_ai_copy_bad_reply', __( 'The AI provider returned an unexpected response. Please try again.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}

		$out = array();
		foreach ( $data['variants'] as $variant ) {
			if ( ! is_array( $variant ) ) {
				continue;
			}
			$row = array();
			foreach ( self::MAX_LEN as $key => $max ) {
				$value       = isset( $variant[ $key ] ) && is_string( $variant[ $key ] ) ? $variant[ $key ] : '';
				$value       = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $value ) ), " \t\n\r\0\x0B\"'" );
				$row[ $key ] = mb_substr( $value, 0, $max );
			}
			if ( '' !== $row['headline'] || '' !== $row['description'] ) {
				$out[] = $row;
			}
			if ( count( $out ) >= 3 ) {
				break;
			}
		}
		return $out ? $out : new WP_Error( 'wps_ubo_ai_copy_empty', __( 'The AI provider returned no usable text. Please try again.', 'upsell-order-bump-offer-for-woocommerce' ) );
	}

	/**
	 * AJAX: generate copy variants.
	 *
	 * @return void
	 */
	public static function ajax_generate() {
		check_ajax_referer( self::NONCE_ACTION, 'nonce' );
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'upsell-order-bump-offer-for-woocommerce' ) ), 403 );
		}

		$key   = 'wps_ubo_ai_copy_rate_' . get_current_user_id();
		$count = (int) get_transient( $key );
		if ( $count >= self::RATE_LIMIT ) {
			wp_send_json_error( array( 'message' => __( 'Too many requests. Please wait a minute and try again.', 'upsell-order-bump-offer-for-woocommerce' ) ), 429 );
		}
		set_transient( $key, $count + 1, MINUTE_IN_SECONDS );

		$payload = self::payload(
			isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0,
			isset( $_POST['discount'] ) ? sanitize_text_field( wp_unslash( $_POST['discount'] ) ) : '',
			isset( $_POST['discount_type'] ) ? sanitize_text_field( wp_unslash( $_POST['discount_type'] ) ) : '',
			isset( $_POST['tone'] ) ? sanitize_key( wp_unslash( $_POST['tone'] ) ) : '',
			isset( $_POST['keywords'] ) ? sanitize_text_field( wp_unslash( $_POST['keywords'] ) ) : ''
		);
		if ( is_wp_error( $payload ) ) {
			wp_send_json_error( array( 'message' => $payload->get_error_message() ), 400 );
		}

		$variants = self::generate( $payload );
		if ( is_wp_error( $variants ) ) {
			wp_send_json_error( array( 'message' => $variants->get_error_message() ), 502 );
		}
		wp_send_json_success( array( 'variants' => $variants ) );
	}

	/**
	 * Bump edit screen: the editor opened from the bump list ( creation-setting tab ) or its older
	 * pre-save-offer-section screen.
	 *
	 * @return bool
	 */
	private static function is_bump_editor() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only routing.
		$page    = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$tab     = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
		$sub_tab = isset( $_GET['sub_tab'] ) ? sanitize_key( wp_unslash( $_GET['sub_tab'] ) ) : '';
		// phpcs:enable
		return 'upsell-order-bump-offer-for-woocommerce-setting' === $page && ( 'creation-setting' === $tab || 'pre-save-offer-section' === $sub_tab );
	}

	/**
	 * Action: admin_enqueue_scripts - on the bump edit screen.
	 *
	 * @return void
	 */
	public static function enqueue_assets() {
		if ( ! self::is_bump_editor() || ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		$base    = plugin_dir_url( __DIR__ );
		$version = defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION' ) ? UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION : '3.2.0';
		$status  = self::status();

		wp_enqueue_style( 'wps-ubo-ai-copy', $base . 'admin/css/wps-ubo-ai-copy.css', array(), $version );
		wp_enqueue_script( 'wps-ubo-ai-copy', $base . 'admin/js/wps-ubo-ai-copy.js', array( 'jquery' ), $version, true );
		wp_localize_script(
			'wps-ubo-ai-copy',
			'wpsUboAiCopy',
			array(
				'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
				'action'      => self::AJAX_ACTION,
				'nonce'       => wp_create_nonce( self::NONCE_ACTION ),
				'available'   => $status['available'],
				'reason'      => $status['reason'],
				'settingsUrl' => $status['settings_url'],
				'tones'       => self::tones(),
				'i18n'        => array(
					'button'      => __( 'Write with AI', 'upsell-order-bump-offer-for-woocommerce' ),
					'title'       => __( 'AI offer copy', 'upsell-order-bump-offer-for-woocommerce' ),
					'tone'            => __( 'Tone', 'upsell-order-bump-offer-for-woocommerce' ),
					'keywords'        => __( 'Words to include (optional)', 'upsell-order-bump-offer-for-woocommerce' ),
					'generate'    => __( 'Generate', 'upsell-order-bump-offer-for-woocommerce' ),
					'again'       => __( 'Try again', 'upsell-order-bump-offer-for-woocommerce' ),
					'working'     => __( 'Writing…', 'upsell-order-bump-offer-for-woocommerce' ),
					'use'         => __( 'Use this', 'upsell-order-bump-offer-for-woocommerce' ),
					'close'       => __( 'Close', 'upsell-order-bump-offer-for-woocommerce' ),
					'headline'    => __( 'Lead title', 'upsell-order-bump-offer-for-woocommerce' ),
					'description' => __( 'Offer description', 'upsell-order-bump-offer-for-woocommerce' ),
					'product'     => __( 'Product description', 'upsell-order-bump-offer-for-woocommerce' ),
					'connect'     => __( 'Connect an AI provider', 'upsell-order-bump-offer-for-woocommerce' ),
					'error'       => __( 'Something went wrong. Please try again.', 'upsell-order-bump-offer-for-woocommerce' ),
					'review'      => __( 'Review the text before saving: AI can make mistakes.', 'upsell-order-bump-offer-for-woocommerce' ),
				),
			)
		);
	}
}
