<?php
/**
 * Removes the plugin's one setting when the plugin is deleted.
 *
 * @package Asktopus
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'asktopus_site_id' );
