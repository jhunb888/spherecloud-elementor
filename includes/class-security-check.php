<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SC_Security_Check {

    private static $files = array(
        'jhunb-spherecloud-elementor.php',
        'includes/class-elementor-widget.php',
        'includes/class-admin-settings.php',
        'includes/class-updater.php',
        'assets/js/sc-magic-sphere.js',
        'assets/css/sc-style.css'
    );

    public static function init() {
        // Early verification (after plugins_loaded)
        add_action( 'plugins_loaded', array( __CLASS__, 'verify_integrity' ), 1 );
        register_activation_hook( SC_PLUGIN_FILE, array( __CLASS__, 'store_hashes_on_activation' ) );
    }

    public static function store_hashes_on_activation() {
        foreach ( self::$files as $rel ) {
            $path = plugin_dir_path( SC_PLUGIN_FILE ) . $rel;
            if ( file_exists( $path ) ) {
                $h = hash_file( 'sha256', $path );
                update_option( 'sc_hash_' . md5( $rel ), $h );
            }
        }
    }

    public static function verify_integrity() {
        // Allow disabling checks during dev with define('SC_SKIP_SECURITY_CHECK', true)
        if ( defined( 'SC_SKIP_SECURITY_CHECK' ) && SC_SKIP_SECURITY_CHECK ) {
            return;
        }

        foreach ( self::$files as $rel ) {
            $path = plugin_dir_path( SC_PLUGIN_FILE ) . $rel;
            if ( ! file_exists( $path ) ) {
                self::disable_plugin( 'Missing plugin file: ' . esc_html( $rel ) );
                return;
            }
            $current = @hash_file( 'sha256', $path );
            $stored  = get_option( 'sc_hash_' . md5( $rel ), '' );
            if ( ! $stored ) {
                // First time after activation - store so we don't false-positive
                update_option( 'sc_hash_' . md5( $rel ), $current );
                continue;
            }
            if ( $current !== $stored ) {
                self::disable_plugin( 'File integrity check failed for: ' . esc_html( $rel ) );
                return;
            }
        }
    }

    private static function disable_plugin( $reason ) {
        // Deactivate plugin (if permitted)
        if ( is_admin() && current_user_can( 'activate_plugins' ) ) {
            deactivate_plugins( plugin_basename( SC_PLUGIN_FILE ) );
        }

        // Admin notice
        add_action( 'admin_notices', function() use ( $reason ) {
            echo '<div class="notice notice-error"><p><strong>SphereCloud for Elementor</strong> has been disabled for security reasons: ' . esc_html( $reason ) . '. Please reinstall from a known-good copy.</p></div>';
        } );

        // Email admin
        $admin_email = get_site_option( 'admin_email' );
        if ( $admin_email ) {
            wp_mail( $admin_email, 'SphereCloud plugin disabled (integrity failure)', "SphereCloud for Elementor was disabled on " . home_url() . " due to integrity check failure: {$reason}" );
        }
    }
}

SC_Security_Check::init();
