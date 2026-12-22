<?php
/**
 * Opt-ins & Leads settings tab.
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
 * Forms editor, opt-in page creation and the leads list / CSV export.
 *
 * @since 3.2.0
 */
class Upsell_Order_Bump_Optin_Admin {

	/**
	 * Settings tab.
	 *
	 * @var string
	 */
	const TAB = 'optin-leads';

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
	 * Nonce action.
	 *
	 * @var string
	 */
	const NONCE = 'wps_ubo_optin_admin';

	/**
	 * Tab URL.
	 *
	 * @param array $args Extra query args.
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
		<a class="nav-tab <?php echo $this->is_tab() ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( self::url() ); ?>"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
<path d="M3 6L12 13L21 6M3 6H21V18H3z" stroke="#303030" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
		<?php esc_html_e( 'Opt-ins & Leads', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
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
		wp_enqueue_style( 'wps-ubo-optin-admin', plugin_dir_url( __FILE__ ) . 'css/wps-ubo-optin-admin.css', array(), $ver );
		// Live preview of the form uses the front styles.
		Upsell_Order_Bump_Optin::register_assets();
		wp_enqueue_style( 'wps-ubo-optin' );
	}

	/**
	 * Action: admin_init - form / page / lead actions.
	 *
	 * @return void
	 */
	public function handle_actions() {
		if ( empty( $_POST['wps_ubo_optin_do'] ) ) {
			return;
		}
		check_admin_referer( self::NONCE, 'wps_ubo_optin_nonce' );
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		$do      = sanitize_key( wp_unslash( $_POST['wps_ubo_optin_do'] ) );
		$form_id = isset( $_POST['form_id'] ) ? sanitize_key( wp_unslash( $_POST['form_id'] ) ) : '';
		$args    = array();
		switch ( $do ) {
			case 'save_form':
				// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized by sanitize_form().
				$raw          = isset( $_POST['form'] ) ? (array) $_POST['form'] : array();
				$raw['id']    = $form_id;
				// Unticked checkboxes are not sent.
				foreach ( array( 'ask_name', 'prefill_checkout', 'popup', 'popup_logged_in' ) as $toggle ) {
					$raw[ $toggle ] = isset( $raw[ $toggle ] ) ? $raw[ $toggle ] : 'no';
				}
				$raw['popup_pages'] = isset( $raw['popup_pages'] ) ? $raw['popup_pages'] : array();
				$args['form'] = Upsell_Order_Bump_Optin::save_form( $raw );
				$args['done'] = 'saved';
				break;
			case 'delete_form':
				Upsell_Order_Bump_Optin::delete_form( $form_id );
				$args['done'] = 'deleted';
				break;
			case 'create_page':
				$page = self::create_page( $form_id );
				if ( $page ) {
					wp_safe_redirect( admin_url( 'post.php?post=' . $page . '&action=edit' ) );
					exit;
				}
				break;
			case 'delete_lead':
				Upsell_Order_Bump_Optin::delete_lead( isset( $_POST['lead_id'] ) ? absint( $_POST['lead_id'] ) : 0 );
				$args['done'] = 'lead_deleted';
				break;
		}
		wp_safe_redirect( self::url( $args ) );
		exit;
	}

	/**
	 * Create a draft opt-in page for a form.
	 *
	 * @param string $form_id Form id.
	 * @return int Page id ( 0 on failure ).
	 */
	public static function create_page( $form_id ) {
		$form = Upsell_Order_Bump_Optin::form( $form_id );
		if ( ! $form ) {
			return 0;
		}
		$content = '<!-- wp:shortcode -->[' . Upsell_Order_Bump_Optin::SHORTCODE . ' id="' . $form['id'] . '"]<!-- /wp:shortcode -->';
		$page    = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => $form['heading'] ? $form['heading'] : $form['title'],
				'post_content' => $content,
			),
			true
		);
		return is_wp_error( $page ) ? 0 : (int) $page;
	}

	/**
	 * admin-post: CSV export of leads.
	 *
	 * @return void
	 */
	public function export_csv() {
		check_admin_referer( self::NONCE, 'wps_ubo_optin_nonce' );
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'upsell-order-bump-offer-for-woocommerce' ) );
		}
		$form_id = isset( $_GET['form_id'] ) ? sanitize_key( wp_unslash( $_GET['form_id'] ) ) : '';
		$leads   = Upsell_Order_Bump_Optin::leads(
			array(
				'form_id'  => $form_id,
				'per_page' => 0,
			)
		);
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=leads-' . gmdate( 'Y-m-d' ) . '.csv' );
		echo self::csv( $leads['rows'], Upsell_Order_Bump_Optin::forms() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSV download.
		exit;
	}

	/**
	 * CSV text of leads ( cells that could run as spreadsheet formulas are prefixed ).
	 *
	 * @param array[] $rows  Leads.
	 * @param array[] $forms Forms.
	 * @return string
	 */
	public static function csv( $rows, $forms ) {
		$cell = static function ( $value ) {
			$value = (string) $value;
			if ( '' !== $value && in_array( $value[0], array( '=', '+', '-', '@', "\t", "\r" ), true ) ) {
				$value = "'" . $value;
			}
			return '"' . str_replace( '"', '""', $value ) . '"';
		};
		$out = implode( ',', array_map( $cell, array( 'email', 'first_name', 'form', 'source_url', 'consent', 'created_at_utc' ) ) ) . "\n";
		foreach ( $rows as $row ) {
			$out .= implode(
				',',
				array_map(
					$cell,
					array(
						$row['email'],
						$row['first_name'],
						isset( $forms[ $row['form_id'] ] ) ? $forms[ $row['form_id'] ]['title'] : $row['form_id'],
						$row['source_url'],
						$row['consent'] ? 'yes' : 'no',
						$row['created_at'],
					)
				)
			) . "\n";
		}
		return $out;
	}

	/**
	 * Hidden fields of an action form.
	 *
	 * @param string $do      Action.
	 * @param string $form_id Form id.
	 * @return void
	 */
	private function action_fields( $do, $form_id = '' ) {
		wp_nonce_field( self::NONCE, 'wps_ubo_optin_nonce' );
		echo '<input type="hidden" name="wps_ubo_optin_do" value="' . esc_attr( $do ) . '">';
		echo '<input type="hidden" name="form_id" value="' . esc_attr( $form_id ) . '">';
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
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Display state only.
		$editing = isset( $_GET['form'] ) ? sanitize_key( wp_unslash( $_GET['form'] ) ) : '';
		$done    = isset( $_GET['done'] ) ? sanitize_key( wp_unslash( $_GET['done'] ) ) : '';
		$filter  = isset( $_GET['lead_form'] ) ? sanitize_key( wp_unslash( $_GET['lead_form'] ) ) : '';
		$paged   = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
		// phpcs:enable
		$forms    = Upsell_Order_Bump_Optin::forms();
		$messages = array(
			'saved'        => __( 'Form saved.', 'upsell-order-bump-offer-for-woocommerce' ),
			'deleted'      => __( 'Form deleted. Its leads were kept.', 'upsell-order-bump-offer-for-woocommerce' ),
			'lead_deleted' => __( 'Lead deleted.', 'upsell-order-bump-offer-for-woocommerce' ),
		);
		?>
		<div class="wps-ubo-optin-admin wrap">
			<h2><?php esc_html_e( 'Opt-ins & Leads', 'upsell-order-bump-offer-for-woocommerce' ); ?></h2>
			<?php if ( isset( $messages[ $done ] ) ) : ?>
				<div class="wps-ubo-optin-admin__saved" role="status"><p><?php echo esc_html( $messages[ $done ] ); ?></p></div>
			<?php endif; ?>
			<p class="description"><?php esc_html_e( 'Collect emails with opt-in forms: put a form on any page with its shortcode, or create a ready opt-in page. Leads can get a coupon, have their email filled in at checkout, and be exported as CSV.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>

			<?php
			if ( '' !== $editing ) {
				$this->render_editor( 'new' === $editing ? null : ( isset( $forms[ $editing ] ) ? $forms[ $editing ] : null ) );
			} else {
				$this->render_forms( $forms );
			}
			$this->render_leads( $forms, $filter, $paged );
			?>
		</div>
		<?php
	}

	/**
	 * Forms list.
	 *
	 * @param array[] $forms Forms.
	 * @return void
	 */
	private function render_forms( $forms ) {
		?>
		<h3><?php esc_html_e( 'Forms', 'upsell-order-bump-offer-for-woocommerce' ); ?> <a class="button" href="<?php echo esc_url( self::url( array( 'form' => 'new' ) ) ); ?>"><?php esc_html_e( 'Add form', 'upsell-order-bump-offer-for-woocommerce' ); ?></a></h3>
		<?php if ( ! $forms ) : ?>
			<p><?php esc_html_e( 'No forms yet. Add one to start collecting leads.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
			<?php
			return;
		endif;
		$counts = array();
		foreach ( $forms as $id => $form ) {
			$leads         = Upsell_Order_Bump_Optin::leads(
				array(
					'form_id'  => $id,
					'per_page' => 1,
				)
			);
			$counts[ $id ] = $leads['total'];
		}
		?>
		<div class="wps-ubo-optin-admin__scroll">
		<table class="widefat striped wps-ubo-optin-admin__forms">
			<thead><tr>
				<th><?php esc_html_e( 'Form', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Shortcode', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Reward', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Leads', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th></th>
			</tr></thead>
			<tbody>
			<?php foreach ( $forms as $id => $form ) : ?>
				<tr>
					<td><strong><a href="<?php echo esc_url( self::url( array( 'form' => $id ) ) ); ?>"><?php echo esc_html( $form['title'] ); ?></a></strong><br><span class="description"><?php echo esc_html( $form['heading'] ); ?></span><?php if ( 'yes' === $form['popup'] ) : ?> <span class="wps-ubo-optin-admin__badge"><?php echo esc_html( Upsell_Order_Bump_Optin::popup_types()[ $form['popup_type'] ] ); ?></span><?php endif; ?></td>
					<td><code>[<?php echo esc_html( Upsell_Order_Bump_Optin::SHORTCODE ); ?> id="<?php echo esc_html( $id ); ?>"]</code></td>
					<td><?php echo '' !== $form['coupon'] ? esc_html( $form['coupon'] ) : '—'; ?></td>
					<td><a href="<?php echo esc_url( self::url( array( 'lead_form' => $id ) ) ); ?>#wps-ubo-leads"><?php echo esc_html( number_format_i18n( $counts[ $id ] ) ); ?></a></td>
					<td class="wps-ubo-optin-admin__actions">
						<a class="button button-small" href="<?php echo esc_url( self::url( array( 'form' => $id ) ) ); ?>"><?php esc_html_e( 'Edit', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
						<form method="post"><?php $this->action_fields( 'create_page', $id ); ?><button class="button button-small"><?php esc_html_e( 'Create opt-in page', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></form>
						<form method="post" onsubmit="return confirm('<?php echo esc_js( __( 'Delete this form? Its leads are kept.', 'upsell-order-bump-offer-for-woocommerce' ) ); ?>');"><?php $this->action_fields( 'delete_form', $id ); ?><button class="button-link wps-ubo-optin-admin__delete"><?php esc_html_e( 'Delete', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></form>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		</div>
		<?php
	}

	/**
	 * Form editor with preview.
	 *
	 * @param array|null $form Form ( null = new ).
	 * @return void
	 */
	private function render_editor( $form ) {
		$is_new = null === $form;
		$form   = $is_new ? Upsell_Order_Bump_Optin::defaults() : $form;
		$field  = static function ( $key, $label, $type = 'text', $help = '' ) use ( $form ) {
			$name = 'form[' . $key . ']';
			echo '<tr><th scope="row"><label for="wps-optin-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
			if ( 'textarea' === $type ) {
				echo '<textarea id="wps-optin-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" rows="3" class="large-text">' . esc_textarea( $form[ $key ] ) . '</textarea>';
			} elseif ( 'toggle' === $type ) {
				echo '<label><input type="checkbox" id="wps-optin-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="yes" ' . checked( $form[ $key ], 'yes', false ) . '> ' . esc_html( $help ) . '</label>';
				$help = '';
			} else {
				echo '<input type="' . esc_attr( $type ) . '" id="wps-optin-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $form[ $key ] ) . '" class="regular-text">';
			}
			if ( '' !== $help ) {
				echo '<p class="description">' . esc_html( $help ) . '</p>';
			}
			echo '</td></tr>';
		};
		?>
		<h3><?php echo $is_new ? esc_html__( 'Add form', 'upsell-order-bump-offer-for-woocommerce' ) : esc_html__( 'Edit form', 'upsell-order-bump-offer-for-woocommerce' ); ?> <a class="button-link" href="<?php echo esc_url( self::url() ); ?>"><?php esc_html_e( '← All forms', 'upsell-order-bump-offer-for-woocommerce' ); ?></a></h3>
		<div class="wps-ubo-optin-admin__editor">
			<form method="post" class="wps-ubo-optin-admin__fields">
				<?php $this->action_fields( 'save_form', $is_new ? '' : $form['id'] ); ?>
				<table class="form-table" role="presentation">
					<?php
					$field( 'title', __( 'Form name', 'upsell-order-bump-offer-for-woocommerce' ), 'text', __( 'Only shown in the admin.', 'upsell-order-bump-offer-for-woocommerce' ) );
					$field( 'heading', __( 'Heading', 'upsell-order-bump-offer-for-woocommerce' ) );
					$field( 'text', __( 'Text', 'upsell-order-bump-offer-for-woocommerce' ), 'textarea' );
					$field( 'button', __( 'Button label', 'upsell-order-bump-offer-for-woocommerce' ) );
					$field( 'ask_name', __( 'Name field', 'upsell-order-bump-offer-for-woocommerce' ), 'toggle', __( 'Ask for the first name', 'upsell-order-bump-offer-for-woocommerce' ) );
					$field( 'consent', __( 'Consent checkbox', 'upsell-order-bump-offer-for-woocommerce' ), 'text', __( 'Required checkbox text. Leave empty for no checkbox.', 'upsell-order-bump-offer-for-woocommerce' ) );
					$field( 'coupon', __( 'Reward coupon', 'upsell-order-bump-offer-for-woocommerce' ), 'text', __( 'Code of an existing coupon: shown after signing up and emailed to the lead. Leave empty for no reward.', 'upsell-order-bump-offer-for-woocommerce' ) );
					$field( 'success', __( 'Success message', 'upsell-order-bump-offer-for-woocommerce' ), 'textarea' );
					$field( 'redirect', __( 'Redirect after sign-up', 'upsell-order-bump-offer-for-woocommerce' ), 'url', __( 'Optional: send the lead to this URL (e.g. a product or sales page) instead of showing the message.', 'upsell-order-bump-offer-for-woocommerce' ) );
					$field( 'prefill_checkout', __( 'Checkout', 'upsell-order-bump-offer-for-woocommerce' ), 'toggle', __( 'Fill in the lead\'s email at checkout', 'upsell-order-bump-offer-for-woocommerce' ) );
					?>
				</table>
				<?php $this->render_popup_fields( $form ); ?>
				<?php if ( ! $is_new && '' !== $form['coupon'] && ! wc_get_coupon_id_by_code( $form['coupon'] ) ) : ?>
					<p class="wps-ubo-optin-admin__warn"><?php esc_html_e( 'The reward coupon does not exist, so no code is given. Create it under Marketing > Coupons.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				<?php endif; ?>
				<?php $problem = ! $is_new && '' !== $form['coupon'] ? Upsell_Order_Bump_Optin::coupon_problem( $form['coupon'] ) : ''; ?>
				<?php if ( 'expired' === $problem ) : ?>
					<p class="wps-ubo-optin-admin__warn"><?php esc_html_e( 'The reward coupon has expired, so no code is given. Change its expiry date under Marketing > Coupons.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				<?php elseif ( 'used' === $problem ) : ?>
					<p class="wps-ubo-optin-admin__warn"><?php esc_html_e( 'The reward coupon has reached its usage limit, so no code is given. Raise the limit under Marketing > Coupons.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p>
				<?php endif; ?>
				<?php submit_button( __( 'Save form', 'upsell-order-bump-offer-for-woocommerce' ) ); ?>
			</form>
			<?php if ( ! $is_new ) : ?>
				<div class="wps-ubo-optin-admin__preview">
					<h4><?php esc_html_e( 'Preview', 'upsell-order-bump-offer-for-woocommerce' ); ?></h4>
					<?php echo Upsell_Order_Bump_Optin::render( $form ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in render(). ?>
					<p><code>[<?php echo esc_html( Upsell_Order_Bump_Optin::SHORTCODE ); ?> id="<?php echo esc_html( $form['id'] ); ?>"]</code></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Lightbox settings of a form.
	 *
	 * @param array $form Form.
	 * @return void
	 */
	private function render_popup_fields( $form ) {
		$triggers = array(
			'delay'  => __( 'After a delay', 'upsell-order-bump-offer-for-woocommerce' ),
			'exit'   => __( 'On exit intent (mouse leaves the page, or scrolling back up on a touch screen)', 'upsell-order-bump-offer-for-woocommerce' ),
			'scroll' => __( 'After scrolling', 'upsell-order-bump-offer-for-woocommerce' ),
			'click'  => __( 'Only when a button / link is clicked', 'upsell-order-bump-offer-for-woocommerce' ),
		);
		// Popups never show on these pages, so they are only listed when already picked.
		$never    = array_diff( array_map( 'wc_get_page_id', array( 'cart', 'checkout', 'myaccount' ) ), array_map( 'intval', $form['popup_pages'] ) );
		$pages    = get_pages(
			array(
				'sort_column' => 'post_title',
				'exclude'     => array_filter( $never, static fn( $id ) => $id > 0 ),
			)
		);
		?>
		<h3 class="wps-ubo-optin-admin__section"><?php esc_html_e( 'Lightbox', 'upsell-order-bump-offer-for-woocommerce' ); ?></h3>
		<table class="form-table wps-ubo-optin-admin__popup" role="presentation">
			<tr><th scope="row"><?php esc_html_e( 'Show as popup', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td><label><input type="checkbox" name="form[popup]" value="yes" <?php checked( $form['popup'], 'yes' ); ?>> <?php esc_html_e( 'Open this form in a popup on the store (never on cart, checkout or account pages)', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td></tr>
			<tr><th scope="row"><label for="wps-optin-popup_type"><?php esc_html_e( 'Popup type', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td><select id="wps-optin-popup_type" name="form[popup_type]">
					<?php foreach ( Upsell_Order_Bump_Optin::popup_types() as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $form['popup_type'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select><p class="description"><?php esc_html_e( 'The same effects as the order bump popup.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></td></tr>
			<tr><th scope="row"><label for="wps-optin-popup_trigger"><?php esc_html_e( 'Open', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td><select id="wps-optin-popup_trigger" name="form[popup_trigger]">
					<?php foreach ( $triggers as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $form['popup_trigger'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="wps-ubo-optin-admin__inline">
					<label><?php esc_html_e( 'Delay', 'upsell-order-bump-offer-for-woocommerce' ); ?> <input type="number" min="0" max="600" name="form[popup_delay]" value="<?php echo esc_attr( $form['popup_delay'] ); ?>"> <?php esc_html_e( 'seconds', 'upsell-order-bump-offer-for-woocommerce' ); ?></label>
					<label><?php esc_html_e( 'Scroll', 'upsell-order-bump-offer-for-woocommerce' ); ?> <input type="number" min="1" max="100" name="form[popup_scroll]" value="<?php echo esc_attr( $form['popup_scroll'] ); ?>"> %</label>
				</p>
				<p class="description">
					<?php
					printf(
						/* translators: 1: shortcode, 2: link example */
						esc_html__( 'Any popup can also be opened by a button: %1$s, or a link to %2$s.', 'upsell-order-bump-offer-for-woocommerce' ),
						'<code>[' . esc_html( Upsell_Order_Bump_Optin_Popup::SHORTCODE ) . ' id="' . esc_html( $form['id'] ? $form['id'] : '…' ) . '" label="…"]</code>',
						'<code>#wps-optin-' . esc_html( $form['id'] ? $form['id'] : '…' ) . '</code>'
					);
					?>
				</p></td></tr>
			<tr><th scope="row"><label for="wps-optin-popup_pages"><?php esc_html_e( 'Pages', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td><select id="wps-optin-popup_pages" name="form[popup_pages][]" multiple size="5">
					<?php foreach ( $pages as $page ) : ?>
						<option value="<?php echo esc_attr( $page->ID ); ?>" <?php selected( in_array( (int) $page->ID, array_map( 'intval', $form['popup_pages'] ), true ) ); ?>><?php echo esc_html( $page->post_title ? $page->post_title : '#' . $page->ID ); ?></option>
					<?php endforeach; ?>
				</select><p class="description"><?php esc_html_e( 'Leave empty to show it on every page of the store. Ctrl / Cmd + click to pick several.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></td></tr>
			<tr><th scope="row"><label for="wps-optin-popup_again_days"><?php esc_html_e( 'Show again after', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></th>
				<td><input type="number" id="wps-optin-popup_again_days" min="0" max="365" name="form[popup_again_days]" value="<?php echo esc_attr( $form['popup_again_days'] ); ?>"> <?php esc_html_e( 'days', 'upsell-order-bump-offer-for-woocommerce' ); ?>
				<p class="description"><?php esc_html_e( 'After a visitor closes the popup. 0 = on every visit. Visitors who signed up never see it again.', 'upsell-order-bump-offer-for-woocommerce' ); ?></p></td></tr>
			<tr><th scope="row"><?php esc_html_e( 'Logged-in customers', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<td><label><input type="checkbox" name="form[popup_logged_in]" value="yes" <?php checked( $form['popup_logged_in'], 'yes' ); ?>> <?php esc_html_e( 'Also show it to logged-in customers', 'upsell-order-bump-offer-for-woocommerce' ); ?></label></td></tr>
		</table>
		<?php
	}

	/**
	 * Leads list.
	 *
	 * @param array[] $forms  Forms.
	 * @param string  $filter Form filter.
	 * @param int     $paged  Page.
	 * @return void
	 */
	private function render_leads( $forms, $filter, $paged ) {
		$per   = 20;
		$leads = Upsell_Order_Bump_Optin::leads(
			array(
				'form_id'  => $filter,
				'per_page' => $per,
				'page'     => $paged,
			)
		);
		$pages = max( 1, (int) ceil( $leads['total'] / $per ) );
		$csv   = wp_nonce_url(
			add_query_arg(
				array(
					'action'  => 'wps_ubo_optin_export',
					'form_id' => $filter,
				),
				admin_url( 'admin-post.php' )
			),
			self::NONCE,
			'wps_ubo_optin_nonce'
		);
		?>
		<h3 id="wps-ubo-leads"><?php esc_html_e( 'Leads', 'upsell-order-bump-offer-for-woocommerce' ); ?> <span class="count">(<?php echo esc_html( number_format_i18n( $leads['total'] ) ); ?>)</span></h3>
		<form method="get" class="wps-ubo-optin-admin__filter">
			<input type="hidden" name="page" value="<?php echo esc_attr( self::PAGE ); ?>">
			<input type="hidden" name="tab" value="<?php echo esc_attr( self::TAB ); ?>">
			<select name="lead_form" onchange="this.form.submit()">
				<option value=""><?php esc_html_e( 'All forms', 'upsell-order-bump-offer-for-woocommerce' ); ?></option>
				<?php foreach ( $forms as $id => $form ) : ?>
					<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $filter, $id ); ?>><?php echo esc_html( $form['title'] ); ?></option>
				<?php endforeach; ?>
			</select>
			<a class="button" href="<?php echo esc_url( $csv ); ?>"><?php esc_html_e( 'Export CSV', 'upsell-order-bump-offer-for-woocommerce' ); ?></a>
		</form>
		<div class="wps-ubo-optin-admin__scroll">
		<table class="widefat striped wps-ubo-optin-admin__leads">
			<thead><tr>
				<th><?php esc_html_e( 'Email', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Name', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Form', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Signed up on', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Date', 'upsell-order-bump-offer-for-woocommerce' ); ?></th>
				<th></th>
			</tr></thead>
			<tbody>
			<?php if ( ! $leads['rows'] ) : ?>
				<tr><td colspan="6"><?php esc_html_e( 'No leads yet.', 'upsell-order-bump-offer-for-woocommerce' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $leads['rows'] as $row ) : ?>
				<tr>
					<td><a href="mailto:<?php echo esc_attr( $row['email'] ); ?>"><?php echo esc_html( $row['email'] ); ?></a></td>
					<td><?php echo esc_html( $row['first_name'] ); ?></td>
					<td><?php echo esc_html( isset( $forms[ $row['form_id'] ] ) ? $forms[ $row['form_id'] ]['title'] : $row['form_id'] ); ?></td>
					<td><?php echo $row['source_url'] ? '<a href="' . esc_url( $row['source_url'] ) . '" target="_blank" rel="noopener">' . esc_html( wp_parse_url( $row['source_url'], PHP_URL_PATH ) ? wp_parse_url( $row['source_url'], PHP_URL_PATH ) : '/' ) . '</a>' : '—'; ?></td>
					<td><?php echo esc_html( get_date_from_gmt( $row['created_at'], get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ); ?></td>
					<td><form method="post" onsubmit="return confirm('<?php echo esc_js( __( 'Delete this lead?', 'upsell-order-bump-offer-for-woocommerce' ) ); ?>');"><?php $this->action_fields( 'delete_lead' ); ?><input type="hidden" name="lead_id" value="<?php echo esc_attr( $row['id'] ); ?>"><button class="button-link wps-ubo-optin-admin__delete"><?php esc_html_e( 'Delete', 'upsell-order-bump-offer-for-woocommerce' ); ?></button></form></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		</div>
		<?php if ( $pages > 1 ) : ?>
			<p class="wps-ubo-optin-admin__pages">
				<?php
				echo wp_kses_post(
					paginate_links(
						array(
							'base'    => add_query_arg( 'paged', '%#%', self::url( array( 'lead_form' => $filter ) ) ) . '#wps-ubo-leads',
							'format'  => '',
							'current' => $paged,
							'total'   => $pages,
						)
					)
				);
				?>
			</p>
		<?php endif; ?>
		<?php
	}
}
