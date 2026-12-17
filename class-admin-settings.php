<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * SphereCloud Elementor Admin Settings
 * Branding: SphereCloud
 * Customizations: Anti-hacking toggle + settings page
 */

class SphereCloud_Admin_Settings {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }

    // Add Settings Page under "Settings"
    public function add_settings_page() {
        add_options_page(
            'SphereCloud Settings',
            'SphereCloud',
            'manage_options',
            'spherecloud-settings',
            [ $this, 'render_settings_page' ]
        );
    }

    // Register settings
    public function register_settings() {
        register_setting( 'spherecloud_settings_group', 'spherecloud_options' );

        add_settings_section(
            'spherecloud_main_section',
            'Main Settings',
            null,
            'spherecloud-settings'
        );

        add_settings_field(
            'enable_security',
            'Enable Anti-Hacking Features',
            [ $this, 'render_enable_security_field' ],
            'spherecloud-settings',
            'spherecloud_main_section'
        );
    }

    // Render toggle field
    public function render_enable_security_field() {
        $options = get_option( 'spherecloud_options' );
        $checked = isset( $options['enable_security'] ) ? 'checked' : '';
        echo '<input type="checkbox" id="enable_security" name="spherecloud_options[enable_security]" value="1" ' . $checked . ' />';
        echo '<label for="enable_security"> Check to enable anti-hacker protections</label>';
    }

    // Render settings page
    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>SphereCloud Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( 'spherecloud_settings_group' );
                do_settings_sections( 'spherecloud-settings' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}

new SphereCloud_Admin_Settings();