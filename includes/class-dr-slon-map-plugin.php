<?php
/**
 * Hooks the pieces together.
 *
 * @package Dr_Slon_Map
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin bootstrap.
 */
class Dr_Slon_Map_Plugin {

	/**
	 * Settings page hook from add_options_page().
	 *
	 * @var string
	 */
	private static $hook = '';

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'init', array( 'Dr_Slon_Map_Block', 'register' ) );
		add_action( 'init', array( 'Dr_Slon_Map_Shortcode', 'register' ) );
		add_action( 'init', array( 'Dr_Slon_Map_Renderer', 'register_assets' ) );
		add_action( 'admin_init', array( 'Dr_Slon_Map_Settings', 'register' ) );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( DR_SLON_MAP_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Settings → Dr.Slon Map.
	 */
	public static function menu() {
		self::$hook = (string) add_options_page(
			__( 'Dr.Slon Map', 'dr-slon-map' ),
			__( 'Dr.Slon Map', 'dr-slon-map' ),
			'manage_options',
			Dr_Slon_Map_Settings::PAGE,
			array( 'Dr_Slon_Map_Settings', 'render' )
		);
	}

	/**
	 * Plugins list shortcut.
	 *
	 * @param array<int,string> $links Existing links.
	 * @return array<int,string>
	 */
	public static function action_links( $links ) {
		$url      = admin_url( 'options-general.php?page=' . Dr_Slon_Map_Settings::PAGE );
		$settings = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'dr-slon-map' ) . '</a>';
		array_unshift( $links, $settings );
		return $links;
	}
}
