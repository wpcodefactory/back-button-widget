<?php
/**
 * Back Button Widget - Settings.
 *
 * @version 2.0.0
 * @since   1.3.0
 *
 * @author WPFactory
 *
 * @package WPFactory\Back_Button_Widget\Settings
 *
 * @see https://codex.wordpress.org/Creating_Options_Pages
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_Back_Button_Settings' ) ) :

	/**
	 * Alg_Back_Button_Settings class.
	 *
	 * @version 2.0.0
	 * @since   1.3.0
	 */
	class Alg_Back_Button_Settings {

		/**
		 * Options.
		 *
		 * @version 1.3.0
		 * @since   1.3.0
		 *
		 * @var array
		 */
		private $options;

		/**
		 * Constructor.
		 *
		 * @version 1.3.0
		 * @since   1.3.0
		 *
		 * @todo (dev) Add "reset settings" link.
		 */
		public function __construct() {
			add_action( 'admin_menu', array( $this, 'add_plugin_page' ) );
			add_action( 'admin_init', array( $this, 'page_init' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_style' ) );
			add_filter( 'option_page_capability_alg_back_button_group', array( $this, 'get_capability' ) );
		}

		/**
		 * Get the capability to open the page and to save it.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return string
		 */
		public function get_capability() {
			return ( class_exists( 'WooCommerce' ) ? 'manage_woocommerce' : 'manage_options' );
		}

		/**
		 * Enqueue the style of the plugin's own page.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function enqueue_style() {
			$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( 'alg-back-button-settings' === $page ) {
				wp_enqueue_style(
					'alg-back-button-admin',
					alg_back_button_widget()->plugin_url() . '/assets/css/alg-back-button-admin.css',
					array(),
					alg_back_button_widget()->get_asset_version( 'assets/css/alg-back-button-admin.css' )
				);
			}
		}

		/**
		 * Add options page (under "WPFactory").
		 *
		 * @version 2.0.0
		 * @since   1.3.0
		 */
		public function add_plugin_page() {
			$admin_menu = WPFactory\WPFactory_Admin_Menu\WPFactory_Admin_Menu::get_instance();

			add_submenu_page(
				$admin_menu->get_menu_slug(),
				__( 'Back Button Settings', 'back-button-widget' ),
				__( 'Back Button', 'back-button-widget' ),
				$this->get_capability(),
				'alg-back-button-settings',
				array( $this, 'create_admin_page' ),
				30
			);
		}

		/**
		 * Get the URL of the Pro version.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return string
		 */
		public function get_pro_url() {
			return 'https://wpfactory.com/item/back-button-widget-wordpress-plugin/';
		}

		/**
		 * Are the Pro options locked?
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return bool
		 */
		public function is_locked() {
			return ( '' !== apply_filters( 'alg_back_button_widget_settings', 'disabled' ) );
		}

		/**
		 * Get "Pro" badge HTML.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return string
		 */
		public function get_pro_badge_html() {
			return ' <a class="alg-bbw-pro-badge" target="_blank" href="' . esc_url( $this->get_pro_url() ) . '">' .
				esc_html__( 'Pro', 'back-button-widget' ) .
			'</a>';
		}

		/**
		 * Output the bar at the top of the page: logo, name, version and links.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function output_header() {
			?>
			<div class="alg-bbw-header">
				<img src="<?php echo esc_url( alg_back_button_widget()->plugin_url() . '/assets/images/icon.svg' ); ?>" alt="" width="40" height="40">
				<div class="alg-bbw-header__name">
					<h1><?php esc_html_e( 'Back Button Widget', 'back-button-widget' ); ?></h1>
					<span>
						<?php
						/* Translators: %s: Version number. */
						echo esc_html( sprintf( __( 'Version %s', 'back-button-widget' ), alg_back_button_widget()->version ) );
						?>
					</span>
				</div>
				<div class="alg-bbw-header__links">
					<a href="https://wpfactory.com/docs/back-button-widget-wordpress-plugin/" target="_blank"><?php esc_html_e( 'Documentation', 'back-button-widget' ); ?></a>
					<a href="https://wpfactory.com/contact-us/" target="_blank"><?php esc_html_e( 'Support', 'back-button-widget' ); ?></a>
				</div>
			</div>
			<?php
		}

		/**
		 * Output the "Do more with Pro" box.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function output_pro_box() {
			$features = array(
				__( 'Add the back button to your menus', 'back-button-widget' ),
				__( 'A floating back button on every page', 'back-button-widget' ),
				__( 'Choose the corner and the distance from the edges', 'back-button-widget' ),
				__( 'Hide the button on the front page', 'back-button-widget' ),
				__( 'Hide it for visitors who land directly on a page', 'back-button-widget' ),
				__( 'Show or hide it by a word in the page address', 'back-button-widget' ),
			);
			?>
			<div class="alg-bbw-card alg-bbw-pro-box">
				<h2><?php esc_html_e( 'Do more with Pro', 'back-button-widget' ); ?></h2>
				<ul>
					<?php foreach ( $features as $feature ) : ?>
						<li><?php echo esc_html( $feature ); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="button button-primary" target="_blank" href="<?php echo esc_url( $this->get_pro_url() ); ?>"><?php esc_html_e( 'Get the Pro version', 'back-button-widget' ); ?></a>
			</div>
			<?php
		}

		/**
		 * Options page callback.
		 *
		 * @version 2.0.0
		 * @since   1.3.0
		 */
		public function create_admin_page() {
			$this->options = get_option( 'alg_back_button', array() );
			$is_locked     = $this->is_locked();
			$this->output_header();
			?>
			<div class="wrap alg-bbw">
				<hr class="wp-header-end">
				<?php settings_errors(); ?>
				<div class="alg-bbw-layout<?php echo ( $is_locked ? ' has-pro-box' : '' ); ?>">
					<?php
					if ( $is_locked ) {
						$this->output_pro_box();
					}
					?>
					<form method="post" action="options.php">
						<?php
						settings_fields( 'alg_back_button_group' );
						$this->output_sections();
						?>
						<div class="alg-bbw-actions">
							<?php submit_button( '', 'primary', 'submit', false ); ?>
						</div>
					</form>
				</div>
			</div>
			<?php
		}

		/**
		 * Output sections: one card for each. Same as `do_settings_sections()`, with other markup.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function output_sections() {
			global $wp_settings_sections, $wp_settings_fields;
			$page        = 'alg-back-button-settings';
			$is_locked   = $this->is_locked();
			$pro_section = array();
			foreach ( $this->get_settings() as $option ) {
				if ( 'section' === $option['type'] && ! empty( $option['pro'] ) ) {
					$pro_section[] = 'alg_back_button_section_' . $option['id'];
				}
			}
			foreach ( (array) $wp_settings_sections[ $page ] as $section ) {
				$is_pro = ( $is_locked && in_array( $section['id'], $pro_section, true ) );
				?>
				<div class="alg-bbw-card<?php echo ( $is_pro ? ' is-pro' : '' ); ?>">
					<div class="alg-bbw-card__head">
						<h2><?php echo wp_kses_post( $section['title'] . ( $is_pro ? $this->get_pro_badge_html() : '' ) ); ?></h2>
						<?php
						if ( $section['callback'] ) {
							call_user_func( $section['callback'], $section );
						}
						if ( $is_pro ) {
							?>
							<a class="button alg-bbw-pro-button" target="_blank" href="<?php echo esc_url( $this->get_pro_url() ); ?>"><?php esc_html_e( 'Unlock with Pro', 'back-button-widget' ); ?></a>
							<?php
						}
						?>
					</div>
					<?php if ( ! empty( $wp_settings_fields[ $page ][ $section['id'] ] ) ) : ?>
						<table class="form-table" role="presentation">
							<?php do_settings_fields( $page, $section['id'] ); ?>
						</table>
					<?php endif; ?>
				</div>
				<?php
			}
		}

		/**
		 * Register and add settings.
		 *
		 * @version 2.0.0
		 * @since   1.3.0
		 */
		public function page_init() {
			register_setting(
				'alg_back_button_group',
				'alg_back_button',
				array( $this, 'sanitize' )
			);
			$is_locked       = $this->is_locked();
			$current_section = false;
			$is_pro_section  = false;
			foreach ( $this->get_settings() as $option ) {
				if ( 'section' === $option['type'] ) {
					$current_section = $option['id'];
					$is_pro_section  = ! empty( $option['pro'] );
					add_settings_section(
						'alg_back_button_section_' . $option['id'],
						$option['title'],
						array( $this, 'section_desc' ),
						'alg-back-button-settings'
					);
				} else {
					$args = array( 'option' => $option );
					if ( 'multiselect' !== $option['type'] ) {
						$args['label_for'] = $option['id'];
					}
					add_settings_field(
						$option['id'],
						$option['title'] . ( $is_locked && ! empty( $option['pro'] ) && ! $is_pro_section ? $this->get_pro_badge_html() : '' ),
						array( $this, 'output' ),
						'alg-back-button-settings',
						'alg_back_button_section_' . $current_section,
						$args
					);
				}
			}
		}

		/**
		 * Sanitize each setting field as needed.
		 *
		 * @version 2.0.0
		 * @since   1.3.0
		 *
		 * @param array $input Contains all settings fields as array keys.
		 */
		public function sanitize( $input ) {
			$new_input = array();
			$is_locked = $this->is_locked();
			$saved     = get_option( 'alg_back_button', array() );
			foreach ( $this->get_settings() as $option ) {
				if ( 'section' === $option['type'] ) {
					continue;
				}
				if ( $is_locked && ! empty( $option['pro'] ) ) {
					// Locked fields are not sent: keep what was saved with Pro.
					if ( isset( $saved[ $option['id'] ] ) ) {
						$new_input[ $option['id'] ] = $saved[ $option['id'] ];
					}
					continue;
				}
				if ( isset( $input[ $option['id'] ] ) ) {
					switch ( $option['type'] ) {
						case 'multiselect':
							$new_input[ $option['id'] ] = array_map( 'sanitize_text_field', (array) $input[ $option['id'] ] );
							break;
						case 'url':
							$new_input[ $option['id'] ] = esc_url_raw( trim( wp_unslash( $input[ $option['id'] ] ) ), array( 'http', 'https' ) );
							break;
						case 'text':
							$new_input[ $option['id'] ] = wp_kses_post( trim( wp_unslash( $input[ $option['id'] ] ) ) );
							break;
						default: // e.g., `select`, `number`, etc.
							$new_input[ $option['id'] ] = sanitize_text_field( $input[ $option['id'] ] );
					}
				}
			}
			return $new_input;
		}

		/**
		 * Output.
		 *
		 * @version 2.0.0
		 * @since   1.4.0
		 *
		 * @param array $args Field arguments.
		 */
		public function output( $args ) {
			$option   = $args['option'];
			$id       = $option['id'];
			$name     = 'alg_back_button[' . $id . ']';
			$value    = ( isset( $this->options[ $id ] ) ? $this->options[ $id ] : $option['default'] );
			$disabled = disabled( $this->is_locked() && ! empty( $option['pro'] ), true, false );

			switch ( $option['type'] ) {

				case 'yes_no':
					// The hidden field is sent when the switch is off.
					$field = '<input type="hidden" name="' . $name . '" value="no"' . $disabled . '>' .
						'<input type="checkbox" class="alg-bbw-switch" id="' . $id . '" name="' . $name . '" value="yes"' .
							checked( 'yes', $value, false ) . $disabled . '>';
					break;

				case 'multiselect':
					$field = '';
					foreach ( $option['options'] as $option_id => $title ) {
						$field .= '<label>' .
							'<input type="checkbox" name="' . $name . '[]" value="' . esc_attr( $option_id ) . '"' .
								checked( in_array( (string) $option_id, array_map( 'strval', (array) $value ), true ), true, false ) . $disabled . '> ' .
							esc_html( $title ) .
						'</label>';
					}
					$field = (
						'' !== $field ?
						'<fieldset><legend class="screen-reader-text">' . esc_html( $option['title'] ) . '</legend>' . $field . '</fieldset>' :
						'<em>' . esc_html( $option['empty'] ) . '</em>'
					);
					break;

				case 'select':
					$field = '';
					foreach ( $option['options'] as $option_id => $title ) {
						$field .= '<option value="' . esc_attr( $option_id ) . '"' . selected( $value, $option_id, false ) . '>' . esc_html( $title ) . '</option>';
					}
					$field = '<select id="' . $id . '" name="' . $name . '"' . $disabled . '>' . $field . '</select>';
					break;

				default: // e.g., `text`, `number`, etc.
					$field = '<input type="' . ( 'number' === $option['type'] ? 'number" min="0" class="small-text' : 'text" class="regular-text' ) . '"' .
						' id="' . $id . '" name="' . $name . '" value="' . esc_attr( $value ) . '"' . $disabled . '>' .
						( isset( $option['desc_tip'] ) ? ' ' . $option['desc_tip'] : '' );

			}

			echo wp_kses(
				$field,
				alg_back_button_get_allowed_html_backend()
			);

			if ( ! empty( $option['desc'] ) ) {
				echo '<p class="description">' . wp_kses_post( $option['desc'] ) . '</p>';
			}
		}

		/**
		 * Section description.
		 *
		 * @version 2.0.0
		 * @since   1.4.0
		 *
		 * @param array $section Section.
		 */
		public function section_desc( $section ) {
			foreach ( $this->get_settings() as $option ) {
				if (
					'section' === $option['type'] &&
					'alg_back_button_section_' . $option['id'] === $section['id'] &&
					isset( $option['desc'] ) && '' !== $option['desc']
				) {
					echo '<p>' . wp_kses_post( $option['desc'] ) . '</p>' .
						( isset( $option['example'] ) ? '<pre>' . esc_html( $option['example'] ) . '</pre>' : '' );
					break;
				}
			}
		}

		/**
		 * Get settings.
		 *
		 * @version 2.0.0
		 * @since   1.4.0
		 *
		 * @todo (desc) `fontawesome`: Better desc?
		 * @todo (desc) `section_floating_button`: Better desc?
		 * @todo (desc) `section_shortcode`: Mention `alg_back_button()` function as well?
		 * @todo (desc) `menu_replace_url_enabled`: Better desc?
		 */
		public function get_settings() {
			return array(
				// Widget section.
				array(
					'title' => __( 'Widget', 'back-button-widget' ),
					'type'  => 'section',
					'id'    => 'widget',
					'desc'  => sprintf(
						/* Translators: %1$s: Widget name, %2$s: Link. */
						__( 'The plugin creates "%1$s" widget in %2$s. You can add and configure it there.', 'back-button-widget' ),
						__( 'Back Button', 'back-button-widget' ),
						'<a target="_blank" href="' . admin_url( 'widgets.php' ) . '">' .
							__( 'Appearance > Widgets', 'back-button-widget' ) .
						'</a>'
					),
				),

				// Shortcode section.
				array(
					'title'   => __( 'Shortcode', 'back-button-widget' ),
					'type'    => 'section',
					'id'      => 'shortcode',
					'desc'    => sprintf(
						/* Translators: %s: Shortcode name. */
						__( 'You can also add the button anywhere on your site with the %s shortcode, for example:', 'back-button-widget' ),
						'<code>[alg_back_button]</code>'
					),
					'example' => '[alg_back_button label="Go back"]',
				),

				// Block section.
				array(
					'title' => __( 'Block', 'back-button-widget' ),
					'type'  => 'section',
					'id'    => 'block',
					'desc'  => __( 'In the block editor and in the Site Editor, add the "Back Button" block. You can set its label, alignment and colors there.', 'back-button-widget' ),
				),

				// No earlier page section.
				array(
					'title' => __( 'No earlier page', 'back-button-widget' ),
					'type'  => 'section',
					'id'    => 'no_earlier_page',
					'desc'  => __( 'Visitors who come from a search engine, a link in an email or a new tab have no earlier page on your site. Then the button leaves your site or does nothing. You can change that here, for all your back buttons.', 'back-button-widget' ),
				),
				array(
					'title'   => __( 'Open this page instead', 'back-button-widget' ),
					'id'      => 'fallback_url',
					'default' => '',
					'type'    => 'url',
					'desc'    => (
						sprintf(
							/* Translators: %1$s: Address example, %2$s: Address example. */
							__( 'For example %1$s for the front page, or %2$s. If empty, the button works as before.', 'back-button-widget' ),
							'<code>/</code>',
							'<code>/shop/</code>'
						) .
						'<br>' .
						sprintf(
							/* Translators: %s: Shortcode example. */
							__( 'For one button only: %s.', 'back-button-widget' ),
							'<code>[alg_back_button fallback="/shop/"]</code>'
						)
					),
				),
				array(
					'title'   => __( 'Hide the button', 'back-button-widget' ),
					'id'      => 'hide_no_earlier_page',
					'pro'     => true,
					'default' => 'no',
					'type'    => 'yes_no',
					'desc'    => __( 'Visitors without an earlier page do not see the button.', 'back-button-widget' ),
				),

				// Menu Options section.
				array(
					'title' => __( 'Menu Options', 'back-button-widget' ),
					'type'  => 'section',
					'id'    => 'menu',
					'pro'   => true,
					'desc'  => __( 'Here you can add the back button to your menu(s).', 'back-button-widget' ),
				),
				array(
					'title'   => __( 'Enable section', 'back-button-widget' ),
					'id'      => 'menu_enabled',
					'pro'     => true,
					'default' => 'no',
					'type'    => 'yes_no',
				),
				array(
					'title'   => __( 'Menu location(s)', 'back-button-widget' ),
					'id'      => 'menu_theme_locations',
					'pro'     => true,
					'default' => array(),
					'type'    => 'multiselect',
					'options' => get_registered_nav_menus(),
					'empty'   => __( 'Your theme has no menu locations. Use the "Back Button" block instead.', 'back-button-widget' ),
					'desc'    => (
						sprintf(
							/* Translators: %s: Option name. */
							__( 'Alternatively you can use the "%s" option.', 'back-button-widget' ),
							__( 'Menu(s)', 'back-button-widget' )
						) .
						'<br>' .
						__( 'Button will be added as the last item in selected menu location(s).', 'back-button-widget' )
					),
				),
				array(
					'title'   => __( 'Menu(s)', 'back-button-widget' ),
					'id'      => 'menu_ids',
					'pro'     => true,
					'default' => array(),
					'type'    => 'multiselect',
					'options' => wp_list_pluck( wp_get_nav_menus(), 'name', 'term_id' ),
					'empty'   => __( 'You have no menus yet.', 'back-button-widget' ),
					'desc'    => (
						sprintf(
							/* Translators: %s: Option name. */
							__( 'Alternatively you can use the "%s" option.', 'back-button-widget' ),
							__( 'Menu location(s)', 'back-button-widget' )
						) .
						'<br>' .
						__( 'Button will be added as the last item in selected menu(s).', 'back-button-widget' )
					),
				),
				array(
					'title'   => __( 'Button', 'back-button-widget' ),
					'id'      => 'menu_button',
					'pro'     => true,
					'default' => '',
					'type'    => 'text',
					'desc'    => sprintf(
						/* Translators: %s: Shortcode. */
						__( 'If empty, then the default value will be used: %s.', 'back-button-widget' ),
						'<code>' . esc_html( '[alg_back_button label="Back" type="simple" class="menu-link"]' ) . '</code>'
					),
				),
				array(
					'title'   => __( 'Item template', 'back-button-widget' ),
					'id'      => 'menu_item_template',
					'pro'     => true,
					'default' => '',
					'type'    => 'text',
					'desc'    => sprintf(
						/* Translators: %s: Item template. */
						__( 'If empty, then the default value will be used: %s.', 'back-button-widget' ),
						'<code>' . esc_html( '<li class="menu-item">%button%</li>' ) . '</code>'
					),
				),
				array(
					'title'   => __( 'Replace URL', 'back-button-widget' ),
					'id'      => 'menu_replace_url_enabled',
					'pro'     => true,
					'default' => 'no',
					'type'    => 'yes_no',
					'desc'    => sprintf(
						/* Translators: %1$s: Link, %2$s: URL value. */
						__( 'This is an alternative method for adding the back button: add a "Custom Link" to your menu(s) (in %1$s), and set its "URL" to %2$s.', 'back-button-widget' ),
						'<a target="_blank" href="' . admin_url( 'nav-menus.php' ) . '">' . __( 'Appearance > Menus', 'back-button-widget' ) . '</a>',
						'<code>' . esc_html( '[ALG_BACK_BUTTON]' ) . '</code>'
					),
				),

				// Floating Button Options section.
				array(
					'title' => __( 'Floating Button Options', 'back-button-widget' ),
					'type'  => 'section',
					'id'    => 'floating_button',
					'pro'   => true,
					'desc'  => __( 'Here you can add the back button as a floating button.', 'back-button-widget' ),
				),
				array(
					'title'   => __( 'Enable section', 'back-button-widget' ),
					'id'      => 'floating_button_enabled',
					'pro'     => true,
					'default' => 'no',
					'type'    => 'yes_no',
				),
				array(
					'title'   => __( 'Label', 'back-button-widget' ),
					'id'      => 'floating_button_label',
					'pro'     => true,
					'default' => '',
					'type'    => 'text',
					'desc'    => sprintf(
						/* Translators: %s: Label text. */
						__( 'If empty, then the default value will be used: %s.', 'back-button-widget' ),
						'<code>' . esc_html( __( 'Back', 'back-button-widget' ) ) . '</code>'
					),
				),
				array(
					'title'   => __( 'Position', 'back-button-widget' ),
					'id'      => 'floating_button_position',
					'pro'     => true,
					'default' => 'bottom-right',
					'type'    => 'select',
					'options' => array(
						'bottom-right' => __( 'Bottom right', 'back-button-widget' ),
						'bottom-left'  => __( 'Bottom left', 'back-button-widget' ),
						'top-right'    => __( 'Top right', 'back-button-widget' ),
						'top-left'     => __( 'Top left', 'back-button-widget' ),
					),
				),
				array(
					'title'    => __( 'Horizontal margin', 'back-button-widget' ),
					'id'       => 'floating_button_h_margin',
					'pro'      => true,
					'default'  => '',
					'type'     => 'number',
					'desc'     => sprintf(
						/* Translators: %s: Number of pixels. */
						__( 'If empty, then the default value will be used: %s px.', 'back-button-widget' ),
						'<code>40</code>'
					),
					'desc_tip' => __( 'pixels', 'back-button-widget' ),
				),
				array(
					'title'    => __( 'Vertical margin', 'back-button-widget' ),
					'id'       => 'floating_button_v_margin',
					'pro'      => true,
					'default'  => '',
					'type'     => 'number',
					'desc'     => sprintf(
						/* Translators: %s: Number of pixels. */
						__( 'If empty, then the default value will be used: %s px.', 'back-button-widget' ),
						'<code>40</code>'
					),
					'desc_tip' => __( 'pixels', 'back-button-widget' ),
				),
				array(
					'title'   => __( 'Set as shortcode', 'back-button-widget' ),
					'id'      => 'floating_button_shortcode_enabled',
					'pro'     => true,
					'default' => 'no',
					'type'    => 'yes_no',
					'desc'    => sprintf(
						/* Translators: %s: Option name. */
						__( 'When enabled, "%s" option will be ignored.', 'back-button-widget' ),
						__( 'Label', 'back-button-widget' )
					),
				),
				array(
					'title'   => __( 'Shortcode', 'back-button-widget' ),
					'id'      => 'floating_button_shortcode',
					'pro'     => true,
					'default' => '',
					'type'    => 'text',
					'desc'    => (
						sprintf(
							/* Translators: %s: Shortcode. */
							__( 'If empty, then the default value will be used: %s.', 'back-button-widget' ),
							'<code>' . esc_html( '[alg_back_button label="Back" type="button" class="alg_back_button_floating"]' ) . '</code>'
						) .
						'<br>' .
						sprintf(
							/* Translators: %1$s: Attribute name, %2$s: Class name. */
							__( 'Please note: %1$s shortcode attribute <strong>must</strong> include %2$s class.', 'back-button-widget' ),
							'<code>class</code>',
							'<code>alg_back_button_floating</code>'
						)
					),
				),

				// Font Awesome section.
				array(
					'title' => __( 'Font Awesome', 'back-button-widget' ),
					'type'  => 'section',
					'id'    => 'fontawesome',
					'desc'  => sprintf(
						/* Translators: %s: Shortcode example. */
						__( 'If you are not loading Font Awesome anywhere else on your site, and using icon in the button, e.g., %s, you can load it here.', 'back-button-widget' ),
						'<code>[alg_back_button fa="fas fa-angle-double-left"]</code>'
					),
				),
				array(
					'title'   => __( 'Load', 'back-button-widget' ),
					'id'      => 'fontawesome_enabled',
					'default' => 'no',
					'type'    => 'yes_no',
				),
			);
		}
	}

endif;

return new Alg_Back_Button_Settings();
