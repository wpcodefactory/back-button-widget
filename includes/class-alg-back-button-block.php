<?php
/**
 * Back Button Widget - Block.
 *
 * @version 2.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\Back_Button_Widget
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_Back_Button_Block' ) ) :

	/**
	 * Alg_Back_Button_Block class.
	 *
	 * @version 2.0.0
	 * @since   2.0.0
	 */
	class Alg_Back_Button_Block {

		/**
		 * Constructor.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'register' ) );
		}

		/**
		 * Register the block.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function register() {
			if ( ! function_exists( 'register_block_type_from_metadata' ) ) {
				return; // WordPress before v5.5.
			}

			wp_register_script(
				'alg-back-button-block',
				alg_back_button_widget()->plugin_url() . '/assets/js/alg-back-button-block.js',
				array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n', 'wp-server-side-render' ),
				alg_back_button_widget()->get_asset_version( 'assets/js/alg-back-button-block.js' ),
				true
			);
			wp_set_script_translations( 'alg-back-button-block', 'back-button-widget' );

			register_block_type_from_metadata(
				alg_back_button_widget()->plugin_path() . '/blocks/back-button',
				array( 'render_callback' => array( $this, 'render' ) )
			);
		}

		/**
		 * Render the block.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param array $attributes Block attributes.
		 *
		 * @return string
		 */
		public function render( $attributes ) {
			$style = '';
			foreach ( array(
				'color'      => 'color',
				'background' => 'background-color',
			) as $id => $property ) {
				$color = ( isset( $attributes[ $id ] ) ? $this->get_color( $attributes[ $id ] ) : '' );
				if ( $color ) {
					$style .= $property . ':' . $color . ';';
				}
			}

			$is_simple = ( isset( $attributes['type'] ) && 'simple' === $attributes['type'] );

			add_filter( 'safecss_filter_attr_allow_css', array( $this, 'allow_color' ), 10, 2 );
			$button = alg_back_button_shortcode(
				array(
					'label'    => ( isset( $attributes['label'] ) ? $attributes['label'] : '' ),
					'type'     => ( $is_simple ? 'simple' : 'input' ),
					'class'    => ( $is_simple ? '' : 'wp-element-button' ), // The button style of the theme.
					'style'    => $style,
					'fallback' => ( isset( $attributes['fallback'] ) ? $attributes['fallback'] : '' ),
				)
			);
			remove_filter( 'safecss_filter_attr_allow_css', array( $this, 'allow_color' ), 10 );
			if ( '' === $button ) {
				return '';
			}

			$align = ( isset( $attributes['textAlign'] ) ? $attributes['textAlign'] : '' );
			$atts  = get_block_wrapper_attributes(
				in_array( $align, array( 'left', 'center', 'right' ), true ) ?
				array( 'class' => 'has-text-align-' . $align ) :
				array()
			);

			return '<div ' . $atts . '>' . $button . '</div>';
		}

		/**
		 * Get a safe CSS color. Themes also use colors like `rgb()`, `var()` and `color-mix()` in their palettes.
		 *
		 * @version 2.0.1
		 * @since   2.0.1
		 *
		 * @param string $color Color.
		 *
		 * @return string Empty if this is not a color.
		 */
		public function get_color( $color ) {
			$color = ( is_string( $color ) ? trim( $color ) : '' );
			if ( preg_match( '/^(#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})|[a-z]+)$/i', $color ) ) {
				return $color;
			}
			return (
				preg_match( '/^(?:rgba?|hsla?|hwb|lab|lch|oklab|oklch|color|color-mix|var)(\((?:[a-z0-9\s.,%#\/+_-]|(?:rgba?|hsla?|hwb|lab|lch|oklab|oklch|color|color-mix|var|calc)(?1))*\))$/i', $color ) ?
				$color :
				''
			);
		}

		/**
		 * Let WordPress keep the colors that `get_color()` accepts in the style of the button.
		 *
		 * @version 2.0.1
		 * @since   2.0.1
		 *
		 * @param bool   $allow Whether the CSS is allowed.
		 * @param string $css   One CSS declaration.
		 *
		 * @return bool
		 */
		public function allow_color( $allow, $css ) {
			return (
				$allow ||
				(
					preg_match( '/^\s*(?:background-)?color\s*:(.+)$/is', $css, $matches ) &&
					'' !== $this->get_color( $matches[1] )
				)
			);
		}
	}

endif;

return new Alg_Back_Button_Block();
