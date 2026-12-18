<?php
/**
 * Settings screen and stored options.
 *
 * @package Dr_Slon_Map
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Options, defaults, sanitizing, and the admin screen.
 */
class Dr_Slon_Map_Settings {

	/**
	 * Settings page slug.
	 *
	 * @var string
	 */
	const PAGE = 'dr-slon-map';

	/**
	 * Default values.
	 *
	 * @return array<string,mixed>
	 */
	public static function defaults() {
		return array(
			'default_src'    => '',
			'default_height' => 400,
			'consent_text'   => __( 'Click to load the map', 'dr-slon-map' ),
			'privacy_note'   => __( 'The map is provided by a third party. Loading it may set cookies and share your IP address.', 'dr-slon-map' ),
			'button_label'   => __( 'Load map', 'dr-slon-map' ),
		);
	}

	/**
	 * Current options merged over the defaults.
	 *
	 * @return array<string,mixed>
	 */
	public static function get() {
		$stored = get_option( DR_SLON_MAP_OPTION, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		return wp_parse_args( $stored, self::defaults() );
	}

	/**
	 * Register the setting, section, and fields.
	 */
	public static function register() {
		register_setting(
			'dr_slon_map_group',
			DR_SLON_MAP_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);

		add_settings_section(
			'dr_slon_map_main',
			__( 'Map defaults', 'dr-slon-map' ),
			array( __CLASS__, 'section_intro' ),
			self::PAGE
		);

		add_settings_field(
			'default_src',
			__( 'Default map URL', 'dr-slon-map' ),
			array( __CLASS__, 'field_src' ),
			self::PAGE,
			'dr_slon_map_main'
		);

		add_settings_field(
			'default_height',
			__( 'Default height', 'dr-slon-map' ),
			array( __CLASS__, 'field_height' ),
			self::PAGE,
			'dr_slon_map_main'
		);

		add_settings_field(
			'consent_text',
			__( 'Consent text', 'dr-slon-map' ),
			array( __CLASS__, 'field_consent_text' ),
			self::PAGE,
			'dr_slon_map_main'
		);

		add_settings_field(
			'button_label',
			__( 'Button label', 'dr-slon-map' ),
			array( __CLASS__, 'field_button_label' ),
			self::PAGE,
			'dr_slon_map_main'
		);

		add_settings_field(
			'privacy_note',
			__( 'Privacy note', 'dr-slon-map' ),
			array( __CLASS__, 'field_privacy_note' ),
			self::PAGE,
			'dr_slon_map_main'
		);
	}

	/**
	 * Section description.
	 */
	public static function section_intro() {
		echo '<p>' . esc_html__( 'These values are used when a map block or shortcode leaves a field empty.', 'dr-slon-map' ) . '</p>';
	}

	/**
	 * Sanitize the whole option array.
	 *
	 * @param mixed $input Raw submitted value.
	 * @return array<string,mixed>
	 */
	public static function sanitize( $input ) {
		$out = self::defaults();

		if ( ! is_array( $input ) ) {
			return $out;
		}

		if ( isset( $input['default_src'] ) ) {
			$out['default_src'] = esc_url_raw( trim( (string) $input['default_src'] ), array( 'http', 'https' ) );
		}

		if ( isset( $input['default_height'] ) ) {
			$out['default_height'] = self::clamp_height( $input['default_height'] );
		}

		if ( isset( $input['consent_text'] ) ) {
			$out['consent_text'] = sanitize_text_field( (string) $input['consent_text'] );
		}

		if ( isset( $input['button_label'] ) ) {
			$out['button_label'] = sanitize_text_field( (string) $input['button_label'] );
		}

		if ( isset( $input['privacy_note'] ) ) {
			$out['privacy_note'] = sanitize_textarea_field( (string) $input['privacy_note'] );
		}

		return $out;
	}

	/**
	 * Keep the height inside a sane range.
	 *
	 * @param mixed $value Raw height.
	 * @return int
	 */
	public static function clamp_height( $value ) {
		$height = (int) $value;
		if ( $height < 120 ) {
			$height = 120;
		}
		if ( $height > 1600 ) {
			$height = 1600;
		}
		return $height;
	}

	/**
	 * Map URL field.
	 */
	public static function field_src() {
		$options = self::get();
		printf(
			'<input type="url" class="regular-text code" name="%1$s[default_src]" id="dr-slon-map-src" value="%2$s" placeholder="https://yandex.ru/map-widget/v1/?um=..." />',
			esc_attr( DR_SLON_MAP_OPTION ),
			esc_attr( (string) $options['default_src'] )
		);
		echo '<p class="description">' . esc_html__( 'The iframe source, for example a Yandex map-widget link or a Google Maps embed link. Only http and https links are accepted.', 'dr-slon-map' ) . '</p>';
	}

	/**
	 * Height field.
	 */
	public static function field_height() {
		$options = self::get();
		printf(
			'<input type="number" min="120" max="1600" step="10" name="%1$s[default_height]" id="dr-slon-map-height" value="%2$d" class="small-text" /> px',
			esc_attr( DR_SLON_MAP_OPTION ),
			(int) $options['default_height']
		);
	}

	/**
	 * Consent text field.
	 */
	public static function field_consent_text() {
		$options = self::get();
		printf(
			'<input type="text" class="regular-text" name="%1$s[consent_text]" id="dr-slon-map-consent" value="%2$s" />',
			esc_attr( DR_SLON_MAP_OPTION ),
			esc_attr( (string) $options['consent_text'] )
		);
		echo '<p class="description">' . esc_html__( 'Shown on the placeholder before the map is loaded.', 'dr-slon-map' ) . '</p>';
	}

	/**
	 * Button label field.
	 */
	public static function field_button_label() {
		$options = self::get();
		printf(
			'<input type="text" class="regular-text" name="%1$s[button_label]" id="dr-slon-map-button" value="%2$s" />',
			esc_attr( DR_SLON_MAP_OPTION ),
			esc_attr( (string) $options['button_label'] )
		);
		echo '<p class="description">' . esc_html__( 'Text on the button that loads the map.', 'dr-slon-map' ) . '</p>';
	}

	/**
	 * Privacy note field.
	 */
	public static function field_privacy_note() {
		$options = self::get();
		printf(
			'<textarea class="large-text" rows="3" name="%1$s[privacy_note]" id="dr-slon-map-note">%2$s</textarea>',
			esc_attr( DR_SLON_MAP_OPTION ),
			esc_textarea( (string) $options['privacy_note'] )
		);
	}

	/**
	 * Render the settings screen.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$shortcode = '[dr_slon_map src="https://yandex.ru/map-widget/v1/?um=..." height="400"]';
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<form action="options.php" method="post">
				<?php
				settings_fields( 'dr_slon_map_group' );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>

			<hr />

			<h2><?php esc_html_e( 'How to embed a map', 'dr-slon-map' ); ?></h2>
			<p><?php esc_html_e( 'Add the "Dr.Slon Map" block in the editor, or use the shortcode:', 'dr-slon-map' ); ?></p>
			<pre><code><?php echo esc_html( $shortcode ); ?></code></pre>
			<p class="description"><?php esc_html_e( 'Attributes: src, height, consent_text, button_label, title. Any attribute you leave out falls back to the defaults above.', 'dr-slon-map' ); ?></p>
		</div>
		<?php
	}
}
