<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Update manifest check
 */

add_filter('pre_set_site_transient_update_plugins', 'sc_check_for_plugin_update');
add_filter('plugins_api', 'sc_plugins_api_call', 10, 3);

function sc_get_update_manifest_url() {
    $opts = get_option('sc_settings', array());
    return $opts['update_json_url'] ?? 'https://bestgoogleseo.com/jhunb-spherecloud.json';
}

function sc_check_for_plugin_update( $transient ) {
    if ( empty( $transient->checked ) ) return $transient;

    $manifest_url = sc_get_update_manifest_url();
    $response = wp_remote_get( $manifest_url, array( 'timeout' => 10 ) );
    if ( is_wp_error( $response ) ) return $transient;

    $body = wp_remote_retrieve_body( $response );
    $data = json_decode( $body, true );
    if ( ! is_array($data) || empty($data['version']) || empty($data['download_url']) ) return $transient;

    $plugin_file = plugin_basename( SC_PLUGIN_FILE );
    $current = SC_PLUGIN_VERSION;

    if ( version_compare( $data['version'], $current, '>' ) ) {
        $obj = new stdClass();
        $obj->slug = 'jhunb-spherecloud-elementor';
        $obj->new_version = $data['version'];
        $obj->url = $data['sections']['description'] ?? '';
        $obj->package = $data['download_url'];
        $transient->response[ $plugin_file ] = $obj;
    }

    return $transient;
}

function sc_plugins_api_call( $res, $action, $args ) {
    if ( 'plugin_information' !== $action ) return $res;
    if ( empty($args->slug) || $args->slug !== 'jhunb-spherecloud-elementor' ) return $res;

    $manifest_url = sc_get_update_manifest_url();
    $response = wp_remote_get( $manifest_url, array( 'timeout' => 10 ) );
    if ( is_wp_error( $response ) ) return $res;

    $body = wp_remote_retrieve_body( $response );
    $data = json_decode( $body, true );
    if ( ! is_array( $data ) ) return $res;

    $obj = new stdClass();
    $obj->name = 'SphereCloud for Elementor';
    $obj->slug = 'jhunb-spherecloud-elementor';
    $obj->version = $data['version'] ?? '1.0.0';
    $obj->author = 'Jhun.B';
    $obj->homepage = $data['download_url'] ?? '';
    $obj->short_description = $data['sections']['description'] ?? '';
    $obj->sections = $data['sections'] ?? array();
    $obj->download_link = $data['download_url'] ?? '';

    return $obj;
}
