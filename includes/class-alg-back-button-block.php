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
				$color = ( isset( $attributes[ $id ] ) ? sanitize_hex_color( $attributes[ $id ] ) : '' );
				if ( $color ) {
					$style .= $property . ':' . $color . ';';
				}
			}

			$is_simple = ( isset( $attributes['type'] ) && 'simple' === $attributes['type'] );

			$button = alg_back_button_shortcode(
				array(
					'label'    => ( isset( $attributes['label'] ) ? $attributes['label'] : '' ),
					'type'     => ( $is_simple ? 'simple' : 'input' ),
					'class'    => ( $is_simple ? '' : 'wp-element-button' ), // The button style of the theme.
					'style'    => $style,
					'fallback' => ( isset( $attributes['fallback'] ) ? $attributes['fallback'] : '' ),
				)
			);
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
	}

endif;

return new Alg_Back_Button_Block();
