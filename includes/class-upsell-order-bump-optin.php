<?php
/**
 * Opt-in / lead capture forms and pages.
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
 * Opt-in forms ( [wps_optin_form id="..."] ) that collect leads into wps_ubo_leads, optionally
 * reward them with a coupon and prefill the checkout email.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Optin {

	/**
	 * Schema version.
	 *
	 * @var string
	 */
	const DB_VERSION = '1.0.0';

	/**
	 * Schema version option.
	 *
	 * @var string
	 */
	const DB_VERSION_OPTION = 'wps_ubo_optin_db_version';

	/**
	 * Forms option.
	 *
	 * @var string
	 */
	const FORMS_OPTION = 'wps_ubo_optin_forms';

	/**
	 * Shortcode.
	 *
	 * @var string
	 */
	const SHORTCODE = 'wps_optin_form';

	/**
	 * AJAX / admin-post action.
	 *
	 * @var string
	 */
	const ACTION = 'wps_ubo_optin_submit';

	/**
	 * Submissions allowed per visitor per 10 minutes.
	 *
	 * @var int
	 */
	const RATE_LIMIT = 5;

	/**
	 * Leads table.
	 *
	 * @return string
	 */
	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'wps_ubo_leads';
	}

	/**
	 * Create / update the leads table.
	 *
	 * @return void
	 */
	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$collate = $wpdb->get_charset_collate();
		dbDelta(
			"CREATE TABLE {$table} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  email varchar(190) NOT NULL DEFAULT '',
  first_name varchar(100) NOT NULL DEFAULT '',
  form_id varchar(40) NOT NULL DEFAULT '',
  source_url varchar(255) NOT NULL DEFAULT '',
  consent tinyint(1) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email_form (email,form_id),
  KEY form_created (form_id,created_at)
) {$collate};"
		);
		update_option( self::DB_VERSION_OPTION, self::DB_VERSION, false );
	}

	/**
	 * Install when the schema is outdated.
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		if ( get_option( self::DB_VERSION_OPTION ) !== self::DB_VERSION ) {
			self::install();
		}
	}

	/**
	 * Drop data ( uninstall ).
	 *
	 * @return void
	 */
	public static function uninstall() {
		global $wpdb;
		$wpdb->query( 'DROP TABLE IF EXISTS ' . self::table() ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery -- Own table name.
		delete_option( self::DB_VERSION_OPTION );
		delete_option( self::FORMS_OPTION );
	}

	/**
	 * Default form values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'id'               => '',
			'title'            => __( 'Opt-in form', 'upsell-order-bump-offer-for-woocommerce' ),
			'heading'          => __( 'Get 10% off your first order', 'upsell-order-bump-offer-for-woocommerce' ),
			'text'             => __( 'Join our list for exclusive offers and new arrivals.', 'upsell-order-bump-offer-for-woocommerce' ),
			'button'           => __( 'Send me the code', 'upsell-order-bump-offer-for-woocommerce' ),
			'ask_name'         => 'yes',
			'consent'          => __( 'I agree to receive marketing emails. I can unsubscribe at any time.', 'upsell-order-bump-offer-for-woocommerce' ),
			'success'          => __( 'Thanks for joining!', 'upsell-order-bump-offer-for-woocommerce' ),
			'redirect'         => '',
			'coupon'           => '',
			'prefill_checkout' => 'yes',
			// Lightbox ( WPS-8866 ).
			'popup'            => 'no',
			'popup_type'       => get_option( 'wps_ubo_popup_type', 'lightbox' ),
			'popup_trigger'    => 'delay',
			'popup_delay'      => 5,
			'popup_scroll'     => 50,
			'popup_pages'      => array(),
			'popup_again_days' => 7,
			'popup_logged_in'  => 'yes',
		);
	}

	/**
	 * Popup types, the same as the order bump popup ( Popup Settings ).
	 *
	 * @return string[]
	 */
	public static function popup_types() {
		return array(
			'lightbox'   => __( 'Lightbox', 'upsell-order-bump-offer-for-woocommerce' ),
			'slidein'    => __( 'Slide-Down', 'upsell-order-bump-offer-for-woocommerce' ),
			'slideleft'  => __( 'Slide-Left', 'upsell-order-bump-offer-for-woocommerce' ),
			'slideright' => __( 'Slide-Right', 'upsell-order-bump-offer-for-woocommerce' ),
			'slideup'    => __( 'Slide-Up', 'upsell-order-bump-offer-for-woocommerce' ),
			'zoomout'    => __( 'Zoom-Out', 'upsell-order-bump-offer-for-woocommerce' ),
			'fullscreen' => __( 'Fullscreen', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * Clean one form.
	 *
	 * @param array $raw Raw form.
	 * @return array
	 */
	public static function sanitize_form( $raw ) {
		$raw  = is_array( $raw ) ? $raw : array();
		$d    = self::defaults();
		$text = static function ( $key ) use ( $raw, $d ) {
			return isset( $raw[ $key ] ) ? sanitize_text_field( wp_unslash( $raw[ $key ] ) ) : $d[ $key ];
		};
		$form = array(
			'id'               => isset( $raw['id'] ) ? substr( sanitize_key( $raw['id'] ), 0, 40 ) : '',
			'title'            => $text( 'title' ),
			'heading'          => $text( 'heading' ),
			'text'             => isset( $raw['text'] ) ? sanitize_textarea_field( wp_unslash( $raw['text'] ) ) : $d['text'],
			'button'           => $text( 'button' ),
			'ask_name'         => isset( $raw['ask_name'] ) ? ( 'yes' === $raw['ask_name'] ? 'yes' : 'no' ) : $d['ask_name'],
			'consent'          => $text( 'consent' ),
			'success'          => isset( $raw['success'] ) ? sanitize_textarea_field( wp_unslash( $raw['success'] ) ) : $d['success'],
			'redirect'         => isset( $raw['redirect'] ) ? esc_url_raw( wp_unslash( $raw['redirect'] ) ) : '',
			'coupon'           => isset( $raw['coupon'] ) ? wc_format_coupon_code( sanitize_text_field( wp_unslash( $raw['coupon'] ) ) ) : '',
			'prefill_checkout' => isset( $raw['prefill_checkout'] ) ? ( 'yes' === $raw['prefill_checkout'] ? 'yes' : 'no' ) : $d['prefill_checkout'],
			'popup'            => isset( $raw['popup'] ) ? ( 'yes' === $raw['popup'] ? 'yes' : 'no' ) : $d['popup'],
			'popup_type'       => isset( $raw['popup_type'] ) && isset( self::popup_types()[ $raw['popup_type'] ] ) ? (string) $raw['popup_type'] : ( isset( self::popup_types()[ $d['popup_type'] ] ) ? $d['popup_type'] : 'lightbox' ),
			'popup_trigger'    => isset( $raw['popup_trigger'] ) && in_array( $raw['popup_trigger'], array( 'delay', 'exit', 'scroll', 'click' ), true ) ? (string) $raw['popup_trigger'] : $d['popup_trigger'],
			'popup_delay'      => isset( $raw['popup_delay'] ) ? min( 600, absint( $raw['popup_delay'] ) ) : $d['popup_delay'],
			'popup_scroll'     => isset( $raw['popup_scroll'] ) ? max( 1, min( 100, absint( $raw['popup_scroll'] ) ) ) : $d['popup_scroll'],
			'popup_pages'      => isset( $raw['popup_pages'] ) ? array_values( array_unique( array_filter( array_map( 'absint', (array) $raw['popup_pages'] ) ) ) ) : $d['popup_pages'],
			'popup_again_days' => isset( $raw['popup_again_days'] ) ? min( 365, absint( $raw['popup_again_days'] ) ) : $d['popup_again_days'],
			'popup_logged_in'  => isset( $raw['popup_logged_in'] ) ? ( 'yes' === $raw['popup_logged_in'] ? 'yes' : 'no' ) : $d['popup_logged_in'],
		);
		if ( '' === $form['button'] ) {
			$form['button'] = $d['button'];
		}
		return $form;
	}

	/**
	 * All forms, keyed by id.
	 *
	 * @return array[]
	 */
	public static function forms() {
		$forms = get_option( self::FORMS_OPTION, array() );
		$out   = array();
		foreach ( is_array( $forms ) ? $forms : array() as $id => $form ) {
			$form = self::sanitize_form( array_merge( (array) $form, array( 'id' => $id ) ) );
			if ( '' !== $form['id'] ) {
				$out[ $form['id'] ] = $form;
			}
		}
		return $out;
	}

	/**
	 * One form ( null when missing ).
	 *
	 * @param string $id Form id.
	 * @return array|null
	 */
	public static function form( $id ) {
		$forms = self::forms();
		return isset( $forms[ $id ] ) ? $forms[ $id ] : null;
	}

	/**
	 * Save a form ( new when its id is empty ).
	 *
	 * @param array $raw Raw form.
	 * @return string Form id.
	 */
	public static function save_form( $raw ) {
		$form = self::sanitize_form( $raw );
		if ( '' === $form['id'] ) {
			$form['id'] = 'f' . strtolower( wp_generate_password( 8, false ) );
		}
		$forms                = self::forms();
		$forms[ $form['id'] ] = $form;
		update_option( self::FORMS_OPTION, $forms, false );
		return $form['id'];
	}

	/**
	 * Delete a form ( its leads are kept ).
	 *
	 * @param string $id Form id.
	 * @return void
	 */
	public static function delete_form( $id ) {
		$forms = self::forms();
		unset( $forms[ $id ] );
		update_option( self::FORMS_OPTION, $forms, false );
	}

	/**
	 * Store a lead ( the same email on the same form is updated, not duplicated ).
	 *
	 * @param array $lead [ email, first_name, form_id, source_url, consent ].
	 * @return int Lead id.
	 */
	public static function add_lead( $lead ) {
		global $wpdb;
		$now  = current_time( 'mysql', true );
		$data = array(
			'email'      => strtolower( sanitize_email( $lead['email'] ) ),
			'first_name' => substr( sanitize_text_field( isset( $lead['first_name'] ) ? $lead['first_name'] : '' ), 0, 100 ),
			'form_id'    => substr( sanitize_key( isset( $lead['form_id'] ) ? $lead['form_id'] : '' ), 0, 40 ),
			'source_url' => substr( esc_url_raw( isset( $lead['source_url'] ) ? $lead['source_url'] : '' ), 0, 255 ),
			'consent'    => empty( $lead['consent'] ) ? 0 : 1,
		);
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Own table.
		$id = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . self::table() . ' WHERE email = %s AND form_id = %s', $data['email'], $data['form_id'] ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Own table name.
		if ( $id ) {
			$wpdb->update( self::table(), array_merge( $data, array( 'updated_at' => $now ) ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Own table.
			return $id;
		}
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Own table.
			self::table(),
			array_merge(
				$data,
				array(
					'created_at' => $now,
					'updated_at' => $now,
				)
			)
		);
		return (int) $wpdb->insert_id;
	}

	/**
	 * Leads, newest first.
	 *
	 * @param array $args [ form_id, per_page, page ].
	 * @return array [ rows, total ].
	 */
	public static function leads( $args = array() ) {
		global $wpdb;
		$args  = wp_parse_args(
			$args,
			array(
				'form_id'  => '',
				'per_page' => 20,
				'page'     => 1,
			)
		);
		$where = '' !== $args['form_id'] ? $wpdb->prepare( 'WHERE form_id = %s', $args['form_id'] ) : '';
		$limit = (int) $args['per_page'] > 0 ? $wpdb->prepare( 'LIMIT %d OFFSET %d', (int) $args['per_page'], ( max( 1, (int) $args['page'] ) - 1 ) * (int) $args['per_page'] ) : '';
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.DirectDatabaseQuery -- Own table; parts prepared above.
		$rows  = $wpdb->get_results( 'SELECT * FROM ' . self::table() . " {$where} ORDER BY created_at DESC, id DESC {$limit}", ARRAY_A );
		$total = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . self::table() . " {$where}" );
		// phpcs:enable
		return array(
			'rows'  => (array) $rows,
			'total' => $total,
		);
	}

	/**
	 * Delete a lead.
	 *
	 * @param int $id Lead id.
	 * @return void
	 */
	public static function delete_lead( $id ) {
		global $wpdb;
		$wpdb->delete( self::table(), array( 'id' => absint( $id ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Own table.
	}

	/**
	 * Shortcode [wps_optin_form id="..."] ( without id: the first form ).
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts  = shortcode_atts( array( 'id' => '' ), $atts, self::SHORTCODE );
		$forms = self::forms();
		$form  = '' !== $atts['id'] ? self::form( sanitize_key( $atts['id'] ) ) : reset( $forms );
		if ( ! $form ) {
			return current_user_can( 'manage_woocommerce' ) ? '<p><em>' . esc_html__( 'Opt-in form not found.', 'upsell-order-bump-offer-for-woocommerce' ) . '</em></p>' : '';
		}
		return self::render( $form );
	}

	/**
	 * Form markup ( also used by landing pages and popups ).
	 *
	 * @param array $form Form.
	 * @return string
	 */
	public static function render( $form ) {
		wp_enqueue_style( 'wps-ubo-optin' );
		wp_enqueue_script( 'wps-ubo-optin' );
		$uid    = 'wps-optin-' . $form['id'] . '-' . wp_rand( 100, 999 );
		$notice = self::post_notice( $form['id'] );
		ob_start();
		?>
		<div class="wps-optin" id="<?php echo esc_attr( $uid ); ?>">
			<?php if ( '' !== $form['heading'] ) : ?>
				<h3 class="wps-optin__heading"><?php echo esc_html( $form['heading'] ); ?></h3>
			<?php endif; ?>
			<?php if ( '' !== $form['text'] ) : ?>
				<p class="wps-optin__text"><?php echo nl2br( esc_html( $form['text'] ) ); ?></p>
			<?php endif; ?>
			<form class="wps-optin__form<?php echo $notice['done'] ? ' is-done' : ''; ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
				<input type="hidden" name="form_id" value="<?php echo esc_attr( $form['id'] ); ?>">
				<input type="hidden" name="source_url" value="">
				<input type="hidden" name="wps_ts" value="<?php echo esc_attr( time() ); ?>">
				<p class="wps-optin__hp" aria-hidden="true"><label><?php esc_html_e( 'Leave this empty', 'upsell-order-bump-offer-for-woocommerce' ); ?><input type="text" name="wps_hp" tabindex="-1" autocomplete="off"></label></p>
				<div class="wps-optin__fields">
					<?php if ( 'yes' === $form['ask_name'] ) : ?>
						<label class="wps-optin__field"><span><?php esc_html_e( 'First name', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
							<input type="text" name="first_name" autocomplete="given-name" maxlength="100"></label>
					<?php endif; ?>
					<label class="wps-optin__field"><span><?php esc_html_e( 'Email', 'upsell-order-bump-offer-for-woocommerce' ); ?></span>
						<input type="email" name="email" autocomplete="email" required maxlength="190"></label>
				</div>
				<?php if ( '' !== $form['consent'] ) : ?>
					<label class="wps-optin__consent"><input type="checkbox" name="consent" value="1" required> <span><?php echo esc_html( $form['consent'] ); ?></span></label>
				<?php endif; ?>
				<button type="submit" class="wps-optin__button"><?php echo esc_html( $form['button'] ); ?></button>
				<p class="wps-optin__message<?php echo '' !== $notice['message'] ? ( $notice['done'] ? ' is-success' : ' is-error' ) : ''; ?>" role="status" aria-live="polite"><?php echo esc_html( $notice['message'] ); ?></p>
				<?php if ( '' !== $notice['coupon'] ) : ?>
					<p class="wps-optin__coupon">
						<?php
						/* translators: %s: coupon code */
						echo esc_html( sprintf( __( 'Your code: %s', 'upsell-order-bump-offer-for-woocommerce' ), $notice['coupon'] ) );
						?>
					</p>
				<?php endif; ?>
			</form>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Messages of refused submissions.
	 *
	 * @return string[]
	 */
	private static function errors() {
		return array(
			'wps_optin_form'    => __( 'This form is no longer available.', 'upsell-order-bump-offer-for-woocommerce' ),
			'wps_optin_spam'    => __( 'Please try again.', 'upsell-order-bump-offer-for-woocommerce' ),
			'wps_optin_email'   => __( 'Please enter a valid email address.', 'upsell-order-bump-offer-for-woocommerce' ),
			'wps_optin_consent' => __( 'Please tick the box to continue.', 'upsell-order-bump-offer-for-woocommerce' ),
			'wps_optin_rate'    => __( 'Too many attempts. Please try again in a few minutes.', 'upsell-order-bump-offer-for-woocommerce' ),
		);
	}

	/**
	 * Why the reward coupon cannot be given: 'missing', 'expired', 'used' ( usage limit reached )
	 * or '' when it can be used.
	 *
	 * @param string $code Coupon code.
	 * @return string
	 */
	public static function coupon_problem( $code ) {
		$id = wc_get_coupon_id_by_code( $code );
		if ( ! $id ) {
			return 'missing';
		}
		$coupon  = new WC_Coupon( $id );
		$expires = $coupon->get_date_expires();
		if ( $expires && time() > $expires->getTimestamp() ) {
			return 'expired';
		}
		if ( $coupon->get_usage_limit() > 0 && $coupon->get_usage_count() >= $coupon->get_usage_limit() ) {
			return 'used';
		}
		return '';
	}

	/**
	 * Result of a submission sent without JavaScript, for the form it belongs to.
	 *
	 * @param string $form_id Form id.
	 * @return array [ done, message, coupon ].
	 */
	private static function post_notice( $form_id ) {
		$notice = array(
			'done'    => false,
			'message' => '',
			'coupon'  => '',
		);
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Display state only.
		$result = isset( $_GET['wps_optin'] ) ? sanitize_key( wp_unslash( $_GET['wps_optin'] ) ) : '';
		$for    = isset( $_GET['wps_optin_form'] ) ? sanitize_key( wp_unslash( $_GET['wps_optin_form'] ) ) : '';
		$key    = isset( $_GET['wps_optin_key'] ) ? sanitize_key( wp_unslash( $_GET['wps_optin_key'] ) ) : '';
		// phpcs:enable
		if ( '' === $result || $for !== $form_id ) {
			return $notice;
		}
		if ( 'ok' === $result ) {
			$saved = '' !== $key ? get_transient( 'wps_ubo_optin_ok_' . $key ) : false;
			if ( is_array( $saved ) && $saved['form_id'] === $form_id ) {
				$notice['done']    = true;
				$notice['message'] = $saved['message'];
				$notice['coupon']  = $saved['coupon'];
			}
			return $notice;
		}
		$errors            = self::errors();
		$notice['message'] = isset( $errors[ $result ] ) ? $errors[ $result ] : '';
		return $notice;
	}

	/**
	 * Validate and store a submission.
	 *
	 * @param array $post Submitted fields ( unslashed ).
	 * @return array|WP_Error [ message, redirect, coupon, lead_id ].
	 */
	public static function handle( $post ) {
		// Every field is a single value ( email[]=x is not ).
		$post   = array_filter( (array) $post, 'is_scalar' );
		$errors = self::errors();
		$form = self::form( isset( $post['form_id'] ) ? sanitize_key( $post['form_id'] ) : '' );
		if ( ! $form ) {
			return new WP_Error( 'wps_optin_form', $errors['wps_optin_form'] );
		}
		// Bots: hidden field filled in, or sent faster than a person can type.
		$ts = isset( $post['wps_ts'] ) ? absint( $post['wps_ts'] ) : 0;
		if ( ! empty( $post['wps_hp'] ) || ! $ts || time() - $ts < 2 ) {
			return new WP_Error( 'wps_optin_spam', $errors['wps_optin_spam'] );
		}
		$email = isset( $post['email'] ) ? strtolower( sanitize_email( $post['email'] ) ) : '';
		if ( ! is_email( $email ) ) {
			return new WP_Error( 'wps_optin_email', $errors['wps_optin_email'] );
		}
		if ( '' !== $form['consent'] && empty( $post['consent'] ) ) {
			return new WP_Error( 'wps_optin_consent', $errors['wps_optin_consent'] );
		}
		$limit_key = 'wps_ubo_optin_rl_' . md5( self::visitor_ip() . wp_salt( 'nonce' ) );
		$count     = (int) get_transient( $limit_key );
		if ( $count >= self::RATE_LIMIT ) {
			return new WP_Error( 'wps_optin_rate', $errors['wps_optin_rate'] );
		}
		set_transient( $limit_key, $count + 1, 10 * MINUTE_IN_SECONDS );

		$lead    = array(
			'email'      => $email,
			'first_name' => isset( $post['first_name'] ) && 'yes' === $form['ask_name'] ? sanitize_text_field( $post['first_name'] ) : '',
			'form_id'    => $form['id'],
			'source_url' => isset( $post['source_url'] ) ? esc_url_raw( $post['source_url'] ) : '',
			'consent'    => ! empty( $post['consent'] ),
		);
		$lead_id = self::add_lead( $lead );

		$coupon = '' !== $form['coupon'] && '' === self::coupon_problem( $form['coupon'] ) ? $form['coupon'] : '';
		if ( 'yes' === $form['prefill_checkout'] ) {
			self::prefill_checkout( $lead );
		}
		if ( $coupon ) {
			self::email_coupon( $lead, $form, $coupon );
		}
		/**
		 * A lead was captured ( send it to a CRM / mailing list here ).
		 *
		 * @since 3.2.0
		 * @param int   $lead_id Lead id.
		 * @param array $lead    Lead.
		 * @param array $form    Form.
		 */
		do_action( 'wps_ubo_lead_captured', $lead_id, $lead, $form );

		return array(
			'message'  => $form['success'],
			'redirect' => $form['redirect'],
			'coupon'   => $coupon,
			'lead_id'  => $lead_id,
		);
	}

	/**
	 * Visitor IP ( only used, hashed, for rate limiting ).
	 *
	 * @return string
	 */
	private static function visitor_ip() {
		return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	}

	/**
	 * Fill the checkout email / name for this visitor.
	 *
	 * @param array $lead Lead.
	 * @return void
	 */
	private static function prefill_checkout( $lead ) {
		if ( is_user_logged_in() || ! function_exists( 'WC' ) || ! WC()->session || ! WC()->customer ) {
			return;
		}
		if ( ! WC()->session->has_session() ) {
			WC()->session->set_customer_session_cookie( true );
		}
		WC()->customer->set_billing_email( $lead['email'] );
		if ( '' !== $lead['first_name'] && '' === WC()->customer->get_billing_first_name() ) {
			WC()->customer->set_billing_first_name( $lead['first_name'] );
		}
		WC()->customer->save();
	}

	/**
	 * Email the reward coupon.
	 *
	 * @param array  $lead   Lead.
	 * @param array  $form   Form.
	 * @param string $coupon Coupon code.
	 * @return void
	 */
	private static function email_coupon( $lead, $form, $coupon ) {
		$heading = '' !== $form['heading'] ? $form['heading'] : get_bloginfo( 'name' );
		/* translators: %s: first name */
		$hello   = '' !== $lead['first_name'] ? sprintf( __( 'Hi %s,', 'upsell-order-bump-offer-for-woocommerce' ), $lead['first_name'] ) : __( 'Hi,', 'upsell-order-bump-offer-for-woocommerce' );
		/* translators: 1: greeting, 2: coupon code, 3: shop link */
		$body    = sprintf( __( '<p>%1$s</p><p>Thanks for joining! Here is your code: <strong>%2$s</strong></p><p>Use it at checkout: %3$s</p>', 'upsell-order-bump-offer-for-woocommerce' ), esc_html( $hello ), esc_html( $coupon ), '<a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a>' );
		$mailer  = WC()->mailer();
		$mailer->send( $lead['email'], $heading, $mailer->wrap_message( $heading, $body ) );
	}

	/**
	 * AJAX: wp_ajax(_nopriv)_wps_ubo_optin_submit.
	 *
	 * @return void
	 */
	public static function ajax_submit() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Public form on cached pages: honeypot, timing and rate limit instead of a nonce.
		$result = self::handle( wp_unslash( $_POST ) );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 400 );
		}
		unset( $result['lead_id'] );
		wp_send_json_success( $result );
	}

	/**
	 * admin-post fallback without JavaScript.
	 *
	 * @return void
	 */
	public static function post_submit() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- See ajax_submit().
		$post   = wp_unslash( $_POST );
		$result = self::handle( $post );
		$back   = remove_query_arg( array( 'wps_optin', 'wps_optin_form', 'wps_optin_key' ), wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
		if ( ! is_wp_error( $result ) && '' !== $result['redirect'] ) {
			wp_safe_redirect( $result['redirect'] );
			exit;
		}
		$args = array(
			'wps_optin'      => is_wp_error( $result ) ? $result->get_error_code() : 'ok',
			'wps_optin_form' => isset( $post['form_id'] ) ? sanitize_key( $post['form_id'] ) : '',
		);
		if ( ! is_wp_error( $result ) ) {
			// The coupon is only shown to the visitor who signed up, so it is not put in the URL.
			$args['wps_optin_key'] = strtolower( wp_generate_password( 20, false ) );
			set_transient(
				'wps_ubo_optin_ok_' . $args['wps_optin_key'],
				array(
					'form_id' => $args['wps_optin_form'],
					'message' => $result['message'],
					'coupon'  => $result['coupon'],
				),
				10 * MINUTE_IN_SECONDS
			);
		}
		wp_safe_redirect( add_query_arg( $args, $back ) );
		exit;
	}

	/**
	 * Register front assets.
	 *
	 * @return void
	 */
	public static function register_assets() {
		$base = plugin_dir_url( __DIR__ );
		$ver  = defined( 'UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION' ) ? UPSELL_ORDER_BUMP_OFFER_FOR_WOOCOMMERCE_VERSION : '3.2.0';
		wp_register_style( 'wps-ubo-optin', $base . 'public/css/wps-ubo-optin.css', array(), $ver );
		wp_register_script( 'wps-ubo-optin', $base . 'public/js/wps-ubo-optin.js', array(), $ver, true );
		wp_localize_script(
			'wps-ubo-optin',
			'wpsUboOptin',
			array(
				'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
				'action'     => self::ACTION,
				'sending'    => __( 'Sending…', 'upsell-order-bump-offer-for-woocommerce' ),
				'error'      => __( 'Something went wrong. Please try again.', 'upsell-order-bump-offer-for-woocommerce' ),
				/* translators: %s: coupon code */
				'couponText' => __( 'Your code: %s', 'upsell-order-bump-offer-for-woocommerce' ),
			)
		);
	}

	/**
	 * Filter: wp_privacy_personal_data_exporters.
	 *
	 * @param array $exporters Exporters.
	 * @return array
	 */
	public static function register_exporter( $exporters ) {
		$exporters['wps-ubo-leads'] = array(
			'exporter_friendly_name' => __( 'Opt-in leads', 'upsell-order-bump-offer-for-woocommerce' ),
			'callback'               => array( __CLASS__, 'export_personal_data' ),
		);
		return $exporters;
	}

	/**
	 * Filter: wp_privacy_personal_data_erasers.
	 *
	 * @param array $erasers Erasers.
	 * @return array
	 */
	public static function register_eraser( $erasers ) {
		$erasers['wps-ubo-leads'] = array(
			'eraser_friendly_name' => __( 'Opt-in leads', 'upsell-order-bump-offer-for-woocommerce' ),
			'callback'             => array( __CLASS__, 'erase_personal_data' ),
		);
		return $erasers;
	}

	/**
	 * Leads of an email.
	 *
	 * @param string $email Email.
	 * @return array[]
	 */
	private static function leads_of( $email ) {
		global $wpdb;
		return (array) $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . self::table() . ' WHERE email = %s', strtolower( $email ) ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery -- Own table.
	}

	/**
	 * Personal data export.
	 *
	 * @param string $email Email.
	 * @return array
	 */
	public static function export_personal_data( $email ) {
		$data = array();
		foreach ( self::leads_of( $email ) as $row ) {
			$data[] = array(
				'group_id'    => 'wps-ubo-leads',
				'group_label' => __( 'Opt-in leads', 'upsell-order-bump-offer-for-woocommerce' ),
				'item_id'     => 'wps-ubo-lead-' . $row['id'],
				'data'        => array(
					array(
						'name'  => __( 'Email', 'upsell-order-bump-offer-for-woocommerce' ),
						'value' => $row['email'],
					),
					array(
						'name'  => __( 'First name', 'upsell-order-bump-offer-for-woocommerce' ),
						'value' => $row['first_name'],
					),
					array(
						'name'  => __( 'Signed up on', 'upsell-order-bump-offer-for-woocommerce' ),
						'value' => $row['source_url'],
					),
					array(
						'name'  => __( 'Date', 'upsell-order-bump-offer-for-woocommerce' ),
						'value' => $row['created_at'],
					),
				),
			);
		}
		return array(
			'data' => $data,
			'done' => true,
		);
	}

	/**
	 * Personal data erase.
	 *
	 * @param string $email Email.
	 * @return array
	 */
	public static function erase_personal_data( $email ) {
		$rows = self::leads_of( $email );
		foreach ( $rows as $row ) {
			self::delete_lead( $row['id'] );
		}
		return array(
			'items_removed'  => count( $rows ) > 0,
			'items_retained' => false,
			'messages'       => array(),
			'done'           => true,
		);
	}
}
