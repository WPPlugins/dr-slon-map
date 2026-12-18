<?php
/**
 * Gutenberg block: consent map in one block.
 *
 * @package Dr_Slon_Map
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Dr.Slon Map block.
 */
class Dr_Slon_Map_Block {

	/**
	 * Register the editor script and the block type.
	 */
	public static function register() {
		Dr_Slon_Map_Renderer::register_assets();

		wp_register_script(
			'dr-slon-map-editor',
			DR_SLON_MAP_URL . 'blocks/map/edit.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
			DR_SLON_MAP_VERSION,
			true
		);
		wp_set_script_translations( 'dr-slon-map-editor', 'dr-slon-map', DR_SLON_MAP_DIR . 'languages' );

		register_block_type(
			DR_SLON_MAP_DIR . 'blocks/map',
			array(
				'render_callback' => array( __CLASS__, 'render' ),
			)
		);
	}

	/**
	 * Server render.
	 *
	 * @param array<string,mixed> $attributes Block attributes.
	 * @return string
	 */
	public static function render( $attributes ) {
		$attributes = is_array( $attributes ) ? $attributes : array();

		// Block attributes are camelCase; the renderer reads snake_case.
		$map = array(
			'src'          => 'src',
			'height'       => 'height',
			'consent_text' => 'consentText',
			'button_label' => 'buttonLabel',
			'privacy_note' => 'privacyNote',
			'title'        => 'title',
		);

		$args = array();
		foreach ( $map as $arg => $attribute ) {
			$value = null;
			if ( isset( $attributes[ $attribute ] ) ) {
				$value = $attributes[ $attribute ];
			} elseif ( isset( $attributes[ $arg ] ) ) {
				$value = $attributes[ $arg ];
			}
			if ( null !== $value && '' !== $value ) {
				$args[ $arg ] = $value;
			}
		}

		return Dr_Slon_Map_Renderer::render( $args );
	}
}
