<?php
/**
 * Plugin Name: Shop X - Pro Mobile ERP
 * Description: A professional, standalone Mobile Shop Management Software (ERP) with Inventory, Repairs, Billing, Ledgers, and more.
 * Version: 1.0.0
 * Author: Sikandar Hayat Baba
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'SHOP_X_ERP_PATH', plugin_dir_path( __FILE__ ) );
define( 'SHOP_X_ERP_URL', plugin_dir_url( __FILE__ ) );

// Include required files
require_once SHOP_X_ERP_PATH . 'includes/class-db-setup.php';
require_once SHOP_X_ERP_PATH . 'includes/class-ajax-handlers.php';

// Activation Hook
register_activation_hook( __FILE__, array( 'Shop_X_DB_Setup', 'activate' ) );

// Setup Page Shell
add_action( 'template_redirect', 'shop_x_erp_template_redirect' );
function shop_x_erp_template_redirect() {
    if ( is_page( 'shop-x-admin' ) ) {
        // Enqueue assets
        add_action('wp_enqueue_scripts', 'shop_x_erp_enqueue_assets');
        
        // Load custom shell overlay
        include SHOP_X_ERP_PATH . 'templates/app-shell.php';
        exit;
    }
}

function shop_x_erp_enqueue_assets() {
    wp_enqueue_style( 'shop-x-style', SHOP_X_ERP_URL . 'assets/css/style.css', array(), '1.0.0' );
    wp_enqueue_script( 'shop-x-app', SHOP_X_ERP_URL . 'assets/js/app.js', array( 'jquery' ), '1.0.0', true );
    wp_localize_script( 'shop-x-app', 'shop_x_ajax', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'shop_x_nonce' )
    ) );
}

// Shortcode
add_shortcode( 'shop_x_master_app', 'shop_x_master_app_shortcode' );
function shop_x_master_app_shortcode() {
    // We handle the app mostly via template_redirect, but provide a fallback shortcode text
    return '<!-- Shop X App loaded via template_redirect -> shop-x-admin page -->';
}
