<?php
/**
 * Uninstall cleanup for PassGEO — AI Search, llms.txt & AI Crawler Manager.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'passgeo_ai_search_settings' );
flush_rewrite_rules();
