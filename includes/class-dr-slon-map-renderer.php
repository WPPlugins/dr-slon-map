<?php
/**
 * Builds the consent placeholder and the deferred iframe.
 *
 * @package Dr_Slon_Map
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * HTML for one map instance.
 */
class Dr_Slon_Map_Renderer {

	/**
	 * Counter for unique ids.
	 *
	 * @var int
	 */
	private static $index = 0;

	/**
	 * Register the front-end style and script.
	 */
	public static function register_assets() {
		wp_register_style(
			'dr-slon-map',
			DR_SLON_MAP_URL . 'assets/css/map.css',
			array(),
			DR_SLON_MAP_VERSION
		);

		wp_register_script(
			'dr-slon-map',
			DR_SLON_MAP_URL . 'assets/js/map.js',
			array(),
			DR_SLON_MAP_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	/**
	 * Enqueue assets on demand.
	 */
	public static function enqueue() {
		wp_enqueue_style( 'dr-slon-map' );
		wp_enqueue_script( 'dr-slon-map' );
	}

	/**
	 * Only http(s) URLs are accepted for the iframe source.
	 *
	 * @param string $url Raw URL.
	 * @return string Empty string when the URL is not safe.
	 */
	public static function safe_url( $url ) {
		$url = trim( (string) $url );
		if ( '' === $url ) {
			return '';
		}

		$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
		if ( ! in_array( strtolower( (string) $scheme ), array( 'http', 'https' ), true ) ) {
			return '';
		}

		/**
		 * Filter the final iframe URL. Return an empty string to block the map.
		 *
		 * @param string $url The validated URL.
		 */
		return (string) apply_filters( 'dr_slon_map_safe_url', esc_url_raw( $url, array( 'http', 'https' ) ) );
	}

	/**
	 * Render one map.
	 *
	 * @param array<string,mixed> $args Map attributes.
	 * @return string
	 */
	public static function render( $args ) {
		$options = Dr_Slon_Map_Settings::get();

		$defaults = array(
			'src'          => (string) $options['default_src'],
			'height'       => (int) $options['default_height'],
			'consent_text' => (string) $options['consent_text'],
			'button_label' => (string) $options['button_label'],
			'privacy_note' => (string) $options['privacy_note'],
			'title'        => __( 'Map', 'dr-slon-map' ),
		);

		$args = wp_parse_args( $args, $defaults );

		/**
		 * Filter the map arguments before rendering.
		 *
		 * @param array<string,mixed> $args Map arguments.
		 */
		$args = apply_filters( 'dr_slon_map_args', $args );

		$src = self::safe_url( $args['src'] );
		if ( '' === $src ) {
			return '';
		}

		$height       = Dr_Slon_Map_Settings::clamp_height( $args['height'] );
		$consent_text = trim( (string) $args['consent_text'] );
		$button_label = trim( (string) $args['button_label'] );
		$privacy_note = trim( (string) $args['privacy_note'] );
		$title        = trim( (string) $args['title'] );

		if ( '' === $consent_text ) {
			$consent_text = $defaults['consent_text'];
		}
		if ( '' === $button_label ) {
			$button_label = $defaults['button_label'];
		}

		++self::$index;
		$uid = 'dr-slon-map-' . self::$index . '-' . wp_rand( 1000, 9999 );

		self::enqueue();

		$style = sprintf( '--dr-slon-map-height:%dpx;', $height );

		ob_start();
		?>
		<div
			class="dr-slon-map"
			id="<?php echo esc_attr( $uid ); ?>"
			style="<?php echo esc_attr( $style ); ?>"
			data-src="<?php echo esc_attr( $src ); ?>"
			data-title="<?php echo esc_attr( $title ); ?>"
		>
			<div class="dr-slon-map__placeholder">
				<p class="dr-slon-map__text"><?php echo esc_html( $consent_text ); ?></p>
				<button type="button" class="dr-slon-map__button">
					<?php echo esc_html( $button_label ); ?>
				</button>
				<?php if ( '' !== $privacy_note ) : ?>
					<p class="dr-slon-map__note"><?php echo esc_html( $privacy_note ); ?></p>
				<?php endif; ?>
				<noscript>
					<p><a href="<?php echo esc_url( $src ); ?>" rel="noopener noreferrer nofollow" target="_blank"><?php esc_html_e( 'Open the map in a new tab', 'dr-slon-map' ); ?></a></p>
				</noscript>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
