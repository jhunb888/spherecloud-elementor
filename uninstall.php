<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) exit;

// Remove plugin options
delete_option( 'sc_settings' );
delete_option( 'sc_core_checksums' );

// If multisite, remove options from all sites
if ( is_multisite() ) {
    global $wpdb;
    $blog_ids = $wpdb->get_col("SELECT blog_id FROM $wpdb->blogs");
    foreach ( $blog_ids as $blog_id ) {
        switch_to_blog( $blog_id );
        delete_option( 'sc_settings' );
        delete_option( 'sc_core_checksums' );
        restore_current_blog();
    }
}

// Clear related transients
global $wpdb;
$wpdb->query( "DELETE FROM $wpdb->options WHERE option_name LIKE '_transient_sc_%' OR option_name LIKE '_transient_timeout_sc_%'" );
