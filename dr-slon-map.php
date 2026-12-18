<?php
/**
 * Plugin Name:       Dr.Slon Map
 * Description:       Consent-friendly map embeds. A map loads only after a click, so the provider sets no cookies until the visitor agrees. Block, shortcode, and a settings screen.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Aleksey Krivoshein
 * Author URI:        https://krivoshein.site
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dr-slon-map
 * Domain Path:       /languages
 *
 * @package Dr_Slon_Map
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( defined( 'DR_SLON_MAP_LOADED' ) ) {
	return;
}

define( 'DR_SLON_MAP_LOADED', true );
define( 'DR_SLON_MAP_VERSION', '1.0.0' );
define( 'DR_SLON_MAP_FILE', __FILE__ );
define( 'DR_SLON_MAP_DIR', plugin_dir_path( __FILE__ ) );
define( 'DR_SLON_MAP_URL', plugin_dir_url( __FILE__ ) );
define( 'DR_SLON_MAP_OPTION', 'dr_slon_map_options' );

require_once DR_SLON_MAP_DIR . 'includes/class-dr-slon-map-settings.php';
require_once DR_SLON_MAP_DIR . 'includes/class-dr-slon-map-renderer.php';
require_once DR_SLON_MAP_DIR . 'includes/class-dr-slon-map-shortcode.php';
require_once DR_SLON_MAP_DIR . 'includes/class-dr-slon-map-block.php';
require_once DR_SLON_MAP_DIR . 'includes/class-dr-slon-map-plugin.php';

Dr_Slon_Map_Plugin::init();
