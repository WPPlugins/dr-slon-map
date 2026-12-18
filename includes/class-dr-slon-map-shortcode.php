<?php
/**
 * Shortcodes: the current one and the legacy alias.
 *
 * @package Dr_Slon_Map
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers [dr_slon_map] and the legacy [dr_slon_map_legacy].
 */
class Dr_Slon_Map_Shortcode {

	/**
	 * Hook the shortcodes.
	 */
	public static function register() {
		add_shortcode( 'dr_slon_map', array( __CLASS__, 'render' ) );
		add_shortcode( 'dr_slon_map_legacy', array( __CLASS__, 'render_legacy' ) );
	}

	/**
	 * [dr_slon_map] renderer.
	 *
	 * @param array<string,mixed>|string $atts Attributes.
	 * @return string
	 */
	public static function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'src'          => '',
				'height'       => '',
				'consent_text' => '',
				'button_label' => '',
				'privacy_note' => '',
				'title'        => '',
			),
			is_array( $atts ) ? $atts : array(),
			'dr_slon_map'
		);

		$args = array();
		foreach ( $atts as $key => $value ) {
			if ( '' !== $value ) {
				$args[ $key ] = $value;
			}
		}

		return Dr_Slon_Map_Renderer::render( $args );
	}

	/**
	 * Legacy [dr_slon_map_legacy]. The old plugin took an iframe string or a src.
	 * The iframe source is extracted and rendered with the consent placeholder.
	 *
	 * @param array<string,mixed>|string $atts Attributes.
	 * @return string
	 */
	public static function render_legacy( $atts ) {
		$atts = shortcode_atts(
			array(
				'iframe' => '',
				'src'    => '',
				'width'  => '',
				'height' => '',
			),
			is_array( $atts ) ? $atts : array(),
			'dr_slon_map_legacy'
		);

		$src = '';

		if ( '' !== $atts['iframe'] ) {
			$src = self::extract_src( (string) $atts['iframe'] );
		}

		if ( '' === $src && '' !== $atts['src'] ) {
			$src = (string) $atts['src'];
		}

		return Dr_Slon_Map_Renderer::render(
			array(
				'src'    => $src,
				'height' => $atts['height'],
			)
		);
	}

	/**
	 * Pull the src attribute out of a raw iframe string.
	 *
	 * @param string $html Raw iframe markup.
	 * @return string
	 */
	private static function extract_src( $html ) {
		if ( preg_match( '/\bsrc\s*=\s*(["\'])(.*?)\1/is', $html, $matches ) ) {
			return trim( $matches[2] );
		}
		return '';
	}
}
