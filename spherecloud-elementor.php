<?php
/**
 * Plugin Name: SphereCloud Elementor
 * Plugin URI: https://bestgoogleseo.com
 * Description: Interactive rotating sphere of icons, letters, or images for Elementor with full branding, customization options, and hacker protection.
 * Version: 1.0.0
 * Author: Jhun B
 * Author URI: https://bestgoogleseo.com
 * License: GPL2
 * Text Domain: spherecloud-elementor
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Define constants
define( 'SC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Includes
require_once SC_PLUGIN_DIR . 'includes/class-admin-settings.php';
require_once SC_PLUGIN_DIR . 'includes/class-elementor-widget.php';
require_once SC_PLUGIN_DIR . 'includes/class-updater.php';

// Enqueue assets
function sc_enqueue_assets() {
    wp_enqueue_style( 'sc-style', SC_PLUGIN_URL . 'assets/css/sc-style.css', [], '1.0.0' );
    wp_enqueue_script( 'sc-sphere', SC_PLUGIN_URL . 'assets/js/sc-magic-sphere.js', ['jquery'], '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'sc_enqueue_assets' );

// Add settings link on Plugins page
function sc_plugin_action_links( $links ) {
    $settings_link = '<a href="' . admin_url( 'options-general.php?page=sc-settings' ) . '">Settings</a>';
    array_unshift( $links, $settings_link );
    return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename(__FILE__), 'sc_plugin_action_links' );

// Security: WordPress core integrity check
register_activation_hook( __FILE__, 'sc_store_core_checksums' );
function sc_store_core_checksums() {
    global $wp_version;
    require_once ABSPATH . 'wp-admin/includes/update.php';
    $checksums = get_core_checksums($wp_version, 'en_US');
    update_option( 'sc_core_checksums', $checksums );
}

add_action( 'init', 'sc_verify_core_integrity' );
function sc_verify_core_integrity() {
    if ( ! is_admin() ) return;
    global $wp_version;
    require_once ABSPATH . 'wp-admin/includes/update.php';
    $checksums = get_core_checksums($wp_version, 'en_US');
    $stored = get_option( 'sc_core_checksums', [] );
    if ( $checksums && $stored && $checksums !== $stored ) {
        deactivate_plugins( plugin_basename(__FILE__) );
        add_action( 'admin_notices', function() {
            echo '<div class="notice notice-error"><p><b>SphereCloud Elementor disabled:</b> WordPress core integrity check failed!</p></div>';
        });
    }
}
