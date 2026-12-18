<?php
/**
 * Remove plugin data on uninstall.
 *
 * @package Dr_Slon_Map
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete this plugin's options on one site.
 */
function dr_slon_map_delete_site_options() {
	delete_option( 'dr_slon_map_options' );
	delete_transient( 'dr_slon_map_notice' );
}

if ( is_multisite() ) {
	$dr_slon_map_offset = 0;
	do {
		$dr_slon_map_site_ids = get_sites(
			array(
				'fields' => 'ids',
				'number' => 100,
				'offset' => $dr_slon_map_offset,
			)
		);
		foreach ( $dr_slon_map_site_ids as $dr_slon_map_site_id ) {
			switch_to_blog( (int) $dr_slon_map_site_id );
			dr_slon_map_delete_site_options();
			restore_current_blog();
		}
		$dr_slon_map_found   = count( $dr_slon_map_site_ids );
		$dr_slon_map_offset += 100;
	} while ( 100 === $dr_slon_map_found );
} else {
	dr_slon_map_delete_site_options();
}
