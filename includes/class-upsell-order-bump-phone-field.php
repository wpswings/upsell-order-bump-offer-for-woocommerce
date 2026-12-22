<?php
/**
 * Advanced checkout phone field: country code + validation.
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
 * Adds a country dial-code picker to the checkout phone fields, validates the number
 * (inline in the browser and on the server) and stores it in international format
 * (+44 7911 123456 → +447911123456), on the classic checkout and the Checkout block.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Phone_Field {

	/**
	 * Option, tab, page, nonce, capability.
	 *
	 * @var string
	 */
	const OPTION       = 'wps_ubo_phone_field';
	const TAB          = 'phone-field';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_phone_field';
	const CAPABILITY   = 'manage_woocommerce';
	const CC_FIELD     = 'wps_ubo_phone_cc';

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
	 * Defaults.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'    => 'off',
			'required'   => 'off',
			'min_digits' => 7,
			'max_digits' => 15,
			'format'     => 'international',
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
		$d   = self::defaults();
		$min = isset( $raw['min_digits'] ) ? max( 4, min( 15, absint( $raw['min_digits'] ) ) ) : $d['min_digits'];
		$max = isset( $raw['max_digits'] ) ? max( 4, min( 15, absint( $raw['max_digits'] ) ) ) : $d['max_digits'];
		return array(
			'enabled'    => isset( $raw['enabled'] ) && 'on' === $raw['enabled'] ? 'on' : 'off',
			'required'   => isset( $raw['required'] ) && 'on' === $raw['required'] ? 'on' : 'off',
			'min_digits' => min( $min, $max ),
			'max_digits' => max( $min, $max ),
			'format'     => isset( $raw['format'] ) && 'as_typed' === $raw['format'] ? 'as_typed' : 'international',
		);
	}

	/**
	 * Active.
	 *
	 * @return bool
	 */
	public static function is_active() {
		return 'on' === self::get_settings()['enabled'] && function_exists( 'WC' );
	}

	/**
	 * Calling code for a country, e.g. "+44" ('' when unknown).
	 *
	 * @param string $country Country code.
	 * @return string
	 */
	public static function calling_code( $country ) {
		$country = strtoupper( (string) $country );
		if ( '' === $country || ! function_exists( 'WC' ) || ! WC()->countries ) {
			return '';
		}
		$code = (string) WC()->countries->get_country_calling_code( $country );
		return '' !== $code ? '+' . ltrim( $code, '+' ) : '';
	}

	/**
	 * Calling codes whose national numbers start with a 0 that is part of the number
	 * (Italy, San Marino, Ivory Coast, Benin, Burkina Faso, Congo).
	 *
	 * @var string[]
	 */
	const KEEP_ZERO = array( '39', '378', '225', '229', '226', '242' );

	/**
	 * National (trunk) prefixes other than 0: calling code => pattern, the number is group 1.
	 * Russia / Kazakhstan, Hungary, Belarus, Lithuania, Turkmenistan, Mexico (old prefixes).
	 *
	 * @var array
	 */
	const TRUNK_PREFIXES = array(
		'7'   => '/^8(\d{10})$/',
		'36'  => '/^06(\d{8,9})$/',
		'375' => '/^80(\d{9})$/',
		'370' => '/^8(\d{8})$/',
		'993' => '/^8(\d{8})$/',
		'52'  => '/^(?:01|04[45])(\d{10})$/',
	);

	/**
	 * Longest national number where it is not the usual 10 digits: a longer one that starts
	 * with the calling code was typed with it (Brazil, Norway, Denmark, Singapore).
	 *
	 * @var int[]
	 */
	const NATIONAL_DIGITS = array(
		'55' => 11,
		'47' => 8,
		'45' => 8,
		'65' => 8,
	);

	/**
	 * Normalise a phone number to +<country code><digits>.
	 *
	 * Numbers already starting with + or 00 keep their own country code; otherwise the
	 * dial code (or the country's) is added and the national trunk prefix is dropped, by country.
	 * An extension ("ext 12") is not part of an international number and is left out.
	 *
	 * @param string $phone     Phone as typed.
	 * @param string $dial_code Dial code chosen ("+44"), may be ''.
	 * @param string $country   Country to fall back to for the dial code.
	 * @return string '' when there are no digits.
	 */
	public static function normalize( $phone, $dial_code = '', $country = '' ) {
		$phone  = trim( preg_replace( '/(\d)[\s,;]*(?:extension|ext\.?|x|#)\s*\d{1,6}\s*$/i', '$1', (string) $phone ) );
		$digits = preg_replace( '/\D+/', '', $phone );
		if ( '' === $digits ) {
			return '';
		}
		if ( 0 === strpos( $phone, '+' ) ) {
			return '+' . $digits;
		}
		if ( 0 === strpos( $digits, '00' ) ) {
			return '+' . substr( $digits, 2 );
		}
		$code = preg_replace( '/\D+/', '', '' !== (string) $dial_code ? (string) $dial_code : self::calling_code( $country ) );
		if ( '' === $code ) {
			return $digits;
		}
		// Codes that include an area code (+1876 Jamaica, +441481 Guernsey, +35818 Åland): a number
		// typed with its area code only needs the country part.
		if ( preg_match( '/^(1)\d{3}$|^(44)\d{4}$|^(358)18$/', $code, $m ) && ( '0' === $digits[0] || strlen( $digits ) > 7 ) ) {
			$code = end( $m );
		}
		// A number typed with its own country code but no "+" ("447911…" with +44 chosen).
		$national = isset( self::NATIONAL_DIGITS[ $code ] ) ? self::NATIONAL_DIGITS[ $code ] : 10;
		if ( 0 === strpos( $digits, $code ) && strlen( $digits ) > $national ) {
			return '+' . $digits;
		}
		if ( isset( self::TRUNK_PREFIXES[ $code ] ) && preg_match( self::TRUNK_PREFIXES[ $code ], $digits, $m ) ) {
			return '+' . $code . $m[1];
		}
		return '+' . $code . ( in_array( $code, self::KEEP_ZERO, true ) ? $digits : ltrim( $digits, '0' ) );
	}

	/**
	 * Whether a (normalised) number has a valid length (E.164: max 15 digits).
	 *
	 * @param string $phone Phone.
	 * @return bool
	 */
	public static function is_valid( $phone ) {
		$s      = self::get_settings();
		$digits = strlen( preg_replace( '/\D+/', '', (string) $phone ) );
		$valid  = $digits >= $s['min_digits'] && $digits <= $s['max_digits'];
		/**
		 * Filter whether a checkout phone number is valid.
		 *
		 * @since 3.2.0
		 * @param bool   $valid Valid.
		 * @param string $phone Phone (normalised when the international format is on).
		 */
		return (bool) apply_filters( 'wps_ubo_phone_is_valid', $valid, $phone );
	}

	/**
	 * Value to store for a typed number.
	 *
	 * @param string $phone     Typed.
	 * @param string $dial_code Chosen dial code.
	 * @param string $country   Fallback country.
	 * @return string
	 */
	public static function stored_value( $phone, $dial_code, $country ) {
		if ( 'as_typed' === self::get_settings()['format'] ) {
			return trim( (string) $phone );
		}
		return self::normalize( $phone, $dial_code, $country );
	}

	/**
	 * Filter: woocommerce_billing_fields / woocommerce_shipping_fields - required flag.
	 *
	 * @param array $fields Fields.
	 * @return array
	 */
	public function phone_fields( $fields ) {
		if ( ! self::is_active() ) {
			return $fields;
		}
		foreach ( array( 'billing_phone', 'shipping_phone' ) as $key ) {
			if ( isset( $fields[ $key ] ) ) {
				if ( 'billing_phone' === $key && 'on' === self::get_settings()['required'] ) {
					$fields[ $key ]['required'] = true;
				}
				$fields[ $key ]['class'][]         = 'wps-ubo-phone';
				$fields[ $key ]['custom_attributes'] = array_merge( isset( $fields[ $key ]['custom_attributes'] ) ? (array) $fields[ $key ]['custom_attributes'] : array(), array( 'autocomplete' => 'tel-national' ) );
			}
		}
		return $fields;
	}

	/**
	 * Filter: woocommerce_checkout_posted_data - store the number in the chosen format.
	 *
	 * @param array $data Posted data.
	 * @return array
	 */
	public function posted_data( $data ) {
		if ( ! self::is_active() ) {
			return $data;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verified the checkout nonce.
		$codes = isset( $_POST[ self::CC_FIELD ] ) && is_array( $_POST[ self::CC_FIELD ] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST[ self::CC_FIELD ] ) ) : array();
		foreach ( array( 'billing', 'shipping' ) as $type ) {
			$key = $type . '_phone';
			if ( ! empty( $data[ $key ] ) ) {
				$country      = ! empty( $data[ $type . '_country' ] ) ? $data[ $type . '_country' ] : ( isset( $data['billing_country'] ) ? $data['billing_country'] : '' );
				$data[ $key ] = self::stored_value( $data[ $key ], isset( $codes[ $type ] ) ? $codes[ $type ] : '', $country );
			}
		}
		return $data;
	}

	/**
	 * Action: woocommerce_after_checkout_validation - classic checkout.
	 *
	 * @param array    $data   Posted data.
	 * @param WP_Error $errors Errors.
	 * @return void
	 */
	public function validate_classic( $data, $errors ) {
		if ( ! self::is_active() ) {
			return;
		}
		// Without a separate shipping address WooCommerce copies the billing phone to the shipping phone.
		$types = empty( $data['ship_to_different_address'] ) ? array( 'billing' ) : array( 'billing', 'shipping' );
		foreach ( $types as $type ) {
			$key = $type . '_phone';
			if ( ! empty( $data[ $key ] ) && ! self::is_valid( self::normalize( $data[ $key ], '', isset( $data[ $type . '_country' ] ) ? $data[ $type . '_country' ] : '' ) ) ) {
				$errors->add( $key . '_validation', self::error_message( $type ), array( 'id' => $key ) );
			}
		}
	}

	/**
	 * Error message.
	 *
	 * @param string $type billing|shipping.
	 * @return string
	 */
	private static function error_message( $type ) {
		return 'shipping' === $type
			? __( 'Please enter a valid shipping phone number, including the area code.', 'upsell-order-bump-offer-for-woocommerce' )
			: __( 'Please enter a valid phone number, including the area code.', 'upsell-order-bump-offer-for-woocommerce' );
	}

	/**
	 * Action: woocommerce_store_api_checkout_update_order_from_request - Checkout block.
	 *
	 * @param WC_Order        $order   Order.
	 * @param WP_REST_Request $request Request.
	 * @return void
	 * @throws \Automattic\WooCommerce\StoreApi\Exceptions\RouteException Invalid number.
	 */
	public function validate_block( $order, $request = null ) {
		if ( ! self::is_active() || ! $order instanceof WC_Order || 'POST' !== ( $request ? $request->get_method() : 'POST' ) ) {
			return;
		}
		foreach ( array( 'billing', 'shipping' ) as $type ) {
			$phone = (string) $order->{"get_{$type}_phone"}();
			if ( '' === $phone ) {
				continue;
			}
			$country = (string) $order->{"get_{$type}_country"}();
			$country = '' !== $country ? $country : (string) $order->get_billing_country();
			if ( ! self::is_valid( self::normalize( $phone, '', $country ) ) ) {
				$message = self::error_message( $type );
				if ( class_exists( '\Automattic\WooCommerce\StoreApi\Exceptions\RouteException' ) ) {
					throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'wps_ubo_invalid_phone', esc_html( $message ), 400 );
				}
				return;
			}
			$order->{"set_{$type}_phone"}( self::stored_value( $phone, '', $country ) );
		}
	}

	/**
	 * Countries for the picker: [ code, name, dial ].
	 *
	 * @return array[]
	 */
	public static function picker_countries() {
		$out = array();
		foreach ( WC()->countries->get_allowed_countries() as $code => $name ) {
			$dial = self::calling_code( $code );
			if ( '' !== $dial ) {
				$out[] = array( $code, html_entity_decode( wp_strip_all_tags( $name ) ), $dial );
			}
		}
		return $out;
	}

	/**
	 * Action: wp_enqueue_scripts - classic checkout only (the block has its own phone input).
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( ! self::is_active() || ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url() || has_block( 'woocommerce/checkout' ) ) {
			return;
		}
		$base = plugin_dir_url( __DIR__ );
		$s    = self::get_settings();
		wp_enqueue_style( 'wps-ubo-phone-field', $base . 'public/css/wps-ubo-phone-field.css', array(), $this->version );
		wp_enqueue_script( 'wps-ubo-phone-field', $base . 'public/js/wps-ubo-phone-field.js', array( 'jquery' ), $this->version, true );
		wp_localize_script(
			'wps-ubo-phone-field',
			'wpsUboPhone',
			array(
				'countries' => self::picker_countries(),
				'field'     => self::CC_FIELD,
				'min'       => $s['min_digits'],
				'max'       => $s['max_digits'],
				'base'      => WC()->countries->get_base_country(),
				'i18n'      => array(
					'label'   => __( 'Country code', 'upsell-order-bump-offer-for-woocommerce' ),
					'invalid' => __( 'Please enter a valid phone number, including the area code.', 'upsell-order-bump-offer-for-woocommerce' ),
				),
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
<rect x="7" y="3" width="10" height="18" rx="2" stroke="#303030"/><path d="M11 18H13" stroke="#303030" stroke-linecap="round"/>
</svg>
		<?php esc_html_e( 'Phone Field', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Action: admin_init - save.
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( ! isset( $_POST['wps_ubo_phone_field_save'] ) ) {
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
					'enabled'    => isset( $_POST['enabled'] ) ? 'on' : 'off',
					'required'   => isset( $_POST['required'] ) ? 'on' : 'off',
					'min_digits' => isset( $_POST['min_digits'] ) ? absint( $_POST['min_digits'] ) : 7,
					'max_digits' => isset( $_POST['max_digits'] ) ? absint( $_POST['max_digits'] ) : 15,
					'format'     => isset( $_POST['format'] ) ? sanitize_key( wp_unslash( $_POST['format'] ) ) : '',
				)
			)
		);
		wp_safe_redirect( self::url( array( 'wps_notice' => 'saved' ) ) );
		exit;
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
		?>
		<div class="wps-ubo-phone-admin wrap">
			<h2><?php esc_html_e( 'Advanced Phone Field', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
			<p><?php esc_html_e( 'Adds a country code picker to the checkout phone field, checks the number while the shopper types and before the order is placed, and saves it in international format (+447911123456) so it works for SMS, WhatsApp and couriers.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<?php if ( 'saved' === $notice ) : ?>
				<div class="notice notice-success inline is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
			<?php endif; ?>
			<form method="post" action="">
				<?php wp_nonce_field( self::NONCE_ACTION ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
						<td>
							<label><input type="checkbox" name="enabled" value="on" <?php checked( 'on', $settings['enabled'] ); ?>> <?php esc_html_e( 'Use the advanced phone field on checkout', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
							<label><input type="checkbox" name="required" value="on" <?php checked( 'on', $settings['required'] ); ?>> <?php esc_html_e( 'Make the billing phone required', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Number length (digits, with country code)', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
						<td>
							<label><?php esc_html_e( 'Min', 'upsell-order-bump-offer-for-woocommerce' ); ?> <input type="number" min="4" max="15" class="small-text" name="min_digits" value="<?php echo esc_attr( $settings['min_digits'] ); ?>"></label>
							<label><?php esc_html_e( 'Max', 'upsell-order-bump-offer-for-woocommerce' ); ?> <input type="number" min="4" max="15" class="small-text" name="max_digits" value="<?php echo esc_attr( $settings['max_digits'] ); ?>"></label>
							<p class="description"><?php esc_html_e( 'International numbers have at most 15 digits.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Save number as', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
						<td>
							<label><input type="radio" name="format" value="international" <?php checked( 'international', $settings['format'] ); ?>> <?php esc_html_e( 'International format, e.g. +447911123456 (recommended)', 'upsell-order-bump-offer-for-woocommerce' ); ?></label><br>
							<label><input type="radio" name="format" value="as_typed" <?php checked( 'as_typed', $settings['format'] ); ?>> <?php esc_html_e( 'As typed by the customer', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
						</td>
					</tr>
				</table>
				<p class="description"><?php esc_html_e( 'The country code picker is shown on the classic checkout. The Checkout block keeps its own phone input; numbers entered there are validated and saved in the same format.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				<p class="submit"><button type="submit" name="wps_ubo_phone_field_save" value="1" class="button-primary woocommerce-save-button"><?php esc_html_e( 'Save Changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
			</form>
		</div>
		<?php
	}
}
