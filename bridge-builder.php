<?php
/**
 * Plugin Name: Bridge Builder
 * Description: A custom React-based page builder.
 * Version: 1.0.0
 * Author: Mouad
 * Text Domain: bridge-builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRIDGE_BUILDER_PATH', plugin_dir_path( __FILE__ ) );
define( 'BRIDGE_BUILDER_URL', plugin_dir_url( __FILE__ ) );

/**
 * Initialize the plugin.
 */
function bridge_builder_init() {
    // Initialization code will go here.
}
add_action( 'plugins_loaded', 'bridge_builder_init' );

/**
 * Add Admin Menu.
 */
function bridge_builder_admin_menu() {
    add_menu_page(
        __( 'Bridge Builder', 'bridge-builder' ),
        __( 'Bridge Builder', 'bridge-builder' ),
        'manage_options',
        'bridge-builder',
        'bridge_builder_render_admin_page',
        'dashicons-layout',
        20
    );
}
add_action( 'admin_menu', 'bridge_builder_admin_menu' );

/**
 * Render Admin Page.
 */
function bridge_builder_render_admin_page() {
    echo '<div id="bridge-builder-root"></div>';
}

/**
 * Enqueue Admin Scripts and Styles.
 */
function bridge_builder_enqueue_admin_assets( $hook ) {
    // Only load on our plugin page
    if ( $hook !== 'toplevel_page_bridge-builder' ) {
        return;
    }

    // Enqueue CSS
    wp_enqueue_style(
        'bridge-builder-css',
        BRIDGE_BUILDER_URL . 'dist/builder.css',
        array(),
        '1.0.0'
    );

    // Enqueue JS
    wp_enqueue_script(
        'bridge-builder-js',
        BRIDGE_BUILDER_URL . 'dist/builder.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'admin_enqueue_scripts', 'bridge_builder_enqueue_admin_assets' );

