<?php
/**
 * Checkout optimizations: collapsible coupon, inline validation, trust badges.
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
 * Three small conversion fixes for the classic checkout:
 *
 * - Collapsible coupon: the "Have a coupon? Click here" banner at the top is replaced by a
 *   discreet "Have a discount code?" link in the order summary that expands to a field.
 * - Inline validation: messages under fields as soon as the shopper leaves them (required,
 *   email format) plus "Did you mean …@gmail.com?" for common email typos.
 * - Trust badges: a row of reassurance badges under the Place order button (also under the
 *   Checkout block).
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Checkout_Optimizations {

	/**
	 * Option, tab, page, nonce, capability.
	 *
	 * @var string
	 */
	const OPTION       = 'wps_ubo_checkout_optimizations';
	const TAB          = 'checkout-optimizations';
	const PAGE         = 'upsell-order-bump-offer-for-woocommerce-setting';
	const NONCE_ACTION = 'wps_ubo_checkout_optimizations';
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
	 * Available badges: key => [ label, svg path ].
	 *
	 * @return array
	 */
	public static function badges() {
		return array(
			'secure'    => array( __( 'Secure checkout', 'upsell-order-bump-offer-for-woocommerce' ), 'M7 11V8a5 5 0 0 1 10 0v3M5 11h14v10H5z' ),
			'ssl'       => array( __( 'SSL encrypted', 'upsell-order-bump-offer-for-woocommerce' ), 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM9 12l2 2 4-4' ),
			'returns'   => array( __( 'Free returns', 'upsell-order-bump-offer-for-woocommerce' ), 'M4 12a8 8 0 1 0 3-6.2M4 4v5h5' ),
			'guarantee' => array( __( 'Money-back guarantee', 'upsell-order-bump-offer-for-woocommerce' ), 'M12 2l2.5 5 5.5.8-4 3.9.9 5.5-4.9-2.6-4.9 2.6.9-5.5-4-3.9 5.5-.8z' ),
			'shipping'  => array( __( 'Fast shipping', 'upsell-order-bump-offer-for-woocommerce' ), 'M3 6h11v10H3zM14 9h4l3 3v4h-7M7 19a2 2 0 1 0 0-.1M17 19a2 2 0 1 0 0-.1' ),
			'support'   => array( __( '24/7 support', 'upsell-order-bump-offer-for-woocommerce' ), 'M4 13v-1a8 8 0 0 1 16 0v1M4 13h3v6H4zM17 13h3v6h-3z' ),
		);
	}

	/**
	 * Defaults.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'coupon'     => 'off',
			'validation' => 'off',
			'badges'     => 'off',
			'items'      => array( 'secure', 'returns', 'guarantee' ),
			'note'       => '',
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
		$out = array();
		foreach ( array( 'coupon', 'validation', 'badges' ) as $key ) {
			$out[ $key ] = isset( $raw[ $key ] ) && 'on' === $raw[ $key ] ? 'on' : 'off';
		}
		$items        = isset( $raw['items'] ) ? array_values( array_intersect( array_map( 'sanitize_key', (array) $raw['items'] ), array_keys( self::badges() ) ) ) : $d['items'];
		$out['items'] = $items;
		$out['note']  = isset( $raw['note'] ) ? mb_substr( sanitize_text_field( $raw['note'] ), 0, 160 ) : $d['note'];
		return $out;
	}

	/**
	 * Classic checkout form page (not endpoints, not the block).
	 *
	 * @return bool
	 */
	public static function on_classic_checkout() {
		return function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url() && ! has_block( 'woocommerce/checkout' );
	}

	/**
	 * Action: wp_enqueue_scripts.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		$s       = self::get_settings();
		$classic = self::on_classic_checkout();
		$badges  = 'on' === $s['badges'] && function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url();
		$scripts = $classic && ( 'on' === $s['coupon'] || 'on' === $s['validation'] );
		if ( ! $badges && ! $scripts ) {
			return;
		}
		$base = plugin_dir_url( __DIR__ );
		wp_enqueue_style( 'wps-ubo-checkout-optimizations', $base . 'public/css/wps-ubo-checkout-optimizations.css', array(), $this->version );
		if ( $scripts ) {
			wp_enqueue_script( 'wps-ubo-checkout-optimizations', $base . 'public/js/wps-ubo-checkout-optimizations.js', array( 'jquery', 'wc-checkout' ), $this->version, true );
			wp_localize_script(
				'wps-ubo-checkout-optimizations',
				'wpsUboCheckoutOpt',
				array(
					'coupon'     => 'on' === $s['coupon'] && wc_coupons_enabled(),
					'validation' => 'on' === $s['validation'],
					'domains'    => self::email_domains(),
					'valid'      => self::valid_email_domains(),
					'i18n'       => array(
						'haveCode'   => __( 'Have a discount code?', 'upsell-order-bump-offer-for-woocommerce' ),
						'placeholder' => __( 'Discount code', 'upsell-order-bump-offer-for-woocommerce' ),
						'apply'      => __( 'Apply', 'upsell-order-bump-offer-for-woocommerce' ),
						/* translators: %s: field label. */
						'required'   => __( '%s is a required field.', 'upsell-order-bump-offer-for-woocommerce' ),
						'email'      => __( 'Please enter a valid email address.', 'upsell-order-bump-offer-for-woocommerce' ),
						/* translators: %s: suggested email address. */
						'didYouMean' => __( 'Did you mean %s?', 'upsell-order-bump-offer-for-woocommerce' ),
						'fix'        => __( 'Use it', 'upsell-order-bump-offer-for-woocommerce' ),
					),
				)
			);
		}
	}

	/**
	 * Well-known email domains for typo suggestions.
	 *
	 * @return string[]
	 */
	public static function email_domains() {
		/**
		 * Filter the email domains used for "Did you mean …?" suggestions.
		 *
		 * @since 3.2.0
		 * @param string[] $domains Domains.
		 */
		return array_values(
			(array) apply_filters(
				'wps_ubo_checkout_email_domains',
				array( 'gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'icloud.com', 'aol.com', 'live.com', 'msn.com', 'yahoo.co.in', 'rediffmail.com', 'protonmail.com', 'gmx.com', 'yandex.com', 'mail.com', 'hotmail.co.uk', 'yahoo.co.uk', 'btinternet.com', 'comcast.net', 'me.com' )
			)
		);
	}

	/**
	 * Real email domains that look like a typo of a suggested one: never corrected.
	 *
	 * @return string[]
	 */
	public static function valid_email_domains() {
		/**
		 * Filter the email domains that never get a "Did you mean …?" suggestion.
		 *
		 * @since 3.2.0
		 * @param string[] $domains Domains.
		 */
		return array_values(
			(array) apply_filters(
				'wps_ubo_checkout_valid_email_domains',
				array( 'ymail.com', 'email.com', 'googlemail.com', 'rocketmail.com', 'fastmail.com', 'mac.com', 'qq.com', 'q.com', 'aim.com', 'gmx.net', 'gmx.us', 'mail.ee', 'proton.me', 'pm.me', 'hey.com', 'ge.com', 'hp.com', 'bol.com', 'love.com', 'zoho.com', 'inbox.com' )
			)
		);
	}

	/**
	 * Closest known domain for a typed email, or '' (Levenshtein ≤ 2, not exact; ≤ 1 for
	 * short names like me.com). Regional domains of a provider (yahoo.ca, hotmail.co.uk) are
	 * left alone.
	 *
	 * Mirrors the browser logic so it can be tested; the browser uses its own copy.
	 *
	 * @param string $email Email.
	 * @return string Suggested full address.
	 */
	public static function suggest_email( $email ) {
		$email = strtolower( trim( (string) $email ) );
		$at    = strrpos( $email, '@' );
		if ( false === $at ) {
			return '';
		}
		$user   = substr( $email, 0, $at );
		$domain = substr( $email, $at + 1 );
		if ( '' === $user || '' === $domain ) {
			return '';
		}
		$known_domains = self::email_domains();
		if ( in_array( $domain, $known_domains, true ) || in_array( $domain, self::valid_email_domains(), true ) ) {
			return '';
		}
		$name = strtok( $domain, '.' );
		// "yahoo.co.id", "hotmail.ca": two-letter country endings, except the usual typos of ".com".
		$regional = 'gmail' !== $name && preg_match( '/^[^.]+\.(?:com?\.)?(?!(?:co|cm|om)$)[a-z]{2}$/', $domain );
		$best     = '';
		$score    = 3;
		foreach ( $known_domains as $known ) {
			$known_name = strtok( $known, '.' );
			if ( $regional && $name === $known_name ) {
				return '';
			}
			$d = levenshtein( $domain, $known );
			if ( $d < $score && ( $d < 2 || strlen( $known_name ) > 4 ) ) {
				$score = $d;
				$best  = $known;
			}
		}
		return '' !== $best ? $user . '@' . $best : '';
	}

	/**
	 * Filter: body_class - lets the stylesheet hide the top coupon banner (the coupon form
	 * itself stays in the page: it still does the applying).
	 *
	 * @param array $classes Classes.
	 * @return array
	 */
	public function body_class( $classes ) {
		if ( 'on' === self::get_settings()['coupon'] && self::on_classic_checkout() && wc_coupons_enabled() ) {
			$classes[] = 'wps-ubo-co-coupon';
		}
		return $classes;
	}

	/**
	 * Badges HTML.
	 *
	 * @return string
	 */
	public static function badges_html() {
		$s = self::get_settings();
		if ( 'on' !== $s['badges'] || ( ! $s['items'] && '' === $s['note'] ) ) {
			return '';
		}
		$all  = self::badges();
		$html = '<div class="wps-ubo-co-badges" role="list">';
		foreach ( $s['items'] as $key ) {
			$html .= '<span class="wps-ubo-co-badge" role="listitem"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="' . esc_attr( $all[ $key ][1] ) . '"/></svg>' . esc_html( $all[ $key ][0] ) . '</span>';
		}
		$html .= '</div>';
		if ( '' !== $s['note'] ) {
			$html .= '<p class="wps-ubo-co-note">' . esc_html( $s['note'] ) . '</p>';
		}
		/**
		 * Filter the trust badges HTML.
		 *
		 * @since 3.2.0
		 * @param string $html     HTML.
		 * @param array  $settings Settings.
		 */
		return (string) apply_filters( 'wps_ubo_checkout_trust_badges_html', $html, $s );
	}

	/**
	 * Action: woocommerce_review_order_after_submit - badges under Place order (classic).
	 *
	 * @return void
	 */
	public function output_badges() {
		echo wp_kses( self::badges_html(), self::allowed_html() );
	}

	/**
	 * Allowed markup for the badges (post HTML plus the inline SVG icons).
	 *
	 * @return array
	 */
	public static function allowed_html() {
		$allowed         = wp_kses_allowed_html( 'post' );
		$allowed['svg']  = array(
			'viewbox'         => true,
			'width'           => true,
			'height'          => true,
			'aria-hidden'     => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'class'           => true,
		);
		$allowed['path'] = array( 'd' => true );
		return $allowed;
	}

	/**
	 * Filter: render_block - badges under the Checkout block's Place order button.
	 *
	 * @param string $content Block HTML.
	 * @param array  $block   Block.
	 * @return string
	 */
	public function render_block( $content, $block ) {
		if ( ! empty( $block['blockName'] ) && 'woocommerce/checkout-actions-block' === $block['blockName'] ) {
			$content .= wp_kses( self::badges_html(), self::allowed_html() );
		}
		return $content;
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
<path d="M5 12L10 17L19 7" stroke="#303030" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
		<?php esc_html_e( 'Checkout Optimizations', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		<?php
	}

	/**
	 * Action: admin_init - save.
	 *
	 * @return void
	 */
	public function handle_post() {
		if ( ! isset( $_POST['wps_ubo_checkout_optimizations_save'] ) ) {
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
					'coupon'     => isset( $_POST['coupon'] ) ? 'on' : 'off',
					'validation' => isset( $_POST['validation'] ) ? 'on' : 'off',
					'badges'     => isset( $_POST['badges'] ) ? 'on' : 'off',
					'items'      => isset( $_POST['items'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['items'] ) ) : array(),
					'note'       => isset( $_POST['note'] ) ? sanitize_text_field( wp_unslash( $_POST['note'] ) ) : '',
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
		<div class="wps-ubo-co-admin wrap">
			<h2><?php esc_html_e( 'Checkout Optimizations', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
			<p><?php esc_html_e( 'Small changes that remove friction and add reassurance at checkout.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<?php if ( 'saved' === $notice ) : ?>
				<div class="notice notice-success inline is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></div>
			<?php endif; ?>
			<form method="post" action="">
				<?php wp_nonce_field( self::NONCE_ACTION ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Collapsible coupon', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
						<td>
							<label><input type="checkbox" name="coupon" value="on" <?php checked( 'on', $settings['coupon'] ); ?>> <?php esc_html_e( 'Replace the "Have a coupon? Click here" banner with a "Have a discount code?" link in the order summary', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
							<p class="description"><?php esc_html_e( 'A big coupon banner at the top sends shoppers hunting for codes. The Checkout block already has a collapsible coupon.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Inline validation', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
						<td>
							<label><input type="checkbox" name="validation" value="on" <?php checked( 'on', $settings['validation'] ); ?>> <?php esc_html_e( 'Show error messages under fields as soon as the shopper leaves them, and suggest fixes for mistyped email addresses ("Did you mean ana@gmail.com?")', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
							<p class="description"><?php esc_html_e( 'Classic checkout. The Checkout block validates fields inline by itself.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Trust badges', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
						<td>
							<label><input type="checkbox" name="badges" value="on" <?php checked( 'on', $settings['badges'] ); ?>> <?php esc_html_e( 'Show trust badges under the Place order button', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
							<fieldset style="margin-top:8px">
								<?php foreach ( self::badges() as $wps_key => $wps_badge ) : ?>
									<label style="display:inline-block;margin-right:14px"><input type="checkbox" name="items[]" value="<?php echo esc_attr( $wps_key ); ?>" <?php checked( in_array( $wps_key, $settings['items'], true ) ); ?>> <?php echo esc_html( $wps_badge[0] ); ?></label>
								<?php endforeach; ?>
							</fieldset>
							<p><label><?php esc_html_e( 'Note under the badges (optional)', 'upsell-order-bump-offer-for-woocommerce' ); ?><br><input type="text" class="large-text" maxlength="160" name="note" value="<?php echo esc_attr( $settings['note'] ); ?>" placeholder="<?php esc_attr_e( '30-day returns. Questions? support@example.com', 'upsell-order-bump-offer-for-woocommerce' ); ?>"></label></p>
							<p class="description"><?php esc_html_e( 'Only promise what your store offers (returns, guarantee, support).', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
						</td>
					</tr>
				</table>
				<p class="submit"><button type="submit" name="wps_ubo_checkout_optimizations_save" value="1" class="button-primary woocommerce-save-button"><?php esc_html_e( 'Save Changes', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></p>
			</form>
		</div>
		<?php
	}
}
