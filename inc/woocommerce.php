<?php
/**
 * WooCommerce Support
 *
 * @package Vilor
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Declare WooCommerce support
 */
function vilor_woocommerce_setup() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'vilor_woocommerce_setup');

/**
 * Disable WooCommerce marketing hub
 */
function vilor_disable_woocommerce_marketing() {
    // Remove marketing menu
    remove_submenu_page('woocommerce', 'wc-admin');
}
add_action('admin_menu', 'vilor_disable_woocommerce_marketing', 99);

/**
 * Disable WooCommerce admin bar menu
 */
function vilor_disable_woocommerce_admin_bar() {
    if (class_exists('WooCommerce')) {
        remove_action('admin_bar_menu', 'wc_admin_bar_menu', 31);
    }
}
add_action('init', 'vilor_disable_woocommerce_admin_bar');

/**
 * Disable WooCommerce setup wizard redirect
 */
add_filter('woocommerce_enable_setup_wizard', '__return_false');

/**
 * Disable WooCommerce admin notices
 */
function vilor_disable_woocommerce_admin_notices() {
    if (class_exists('WooCommerce')) {
        remove_action('admin_notices', array('WC_Admin_Notices', 'output_notices'));
    }
}
add_action('admin_init', 'vilor_disable_woocommerce_admin_notices', 1);

