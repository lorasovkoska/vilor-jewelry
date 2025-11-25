<?php
/**
 * Enqueue Scripts and Styles
 *
 * @package Vilor
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Enqueue theme styles and scripts
 */
function vilor_enqueue_assets() {
    // Enqueue main stylesheet
    $css_file = VILOR_ASSETS_URI . '/dist/main.css';
    $css_path = VILOR_ASSETS_DIR . '/dist/main.css';
    
    if (file_exists($css_path)) {
        wp_enqueue_style(
            'vilor-style',
            $css_file,
            array(),
            filemtime($css_path)
        );
    }

    // Enqueue main JavaScript
    $js_file = VILOR_ASSETS_URI . '/dist/main.js';
    $js_path = VILOR_ASSETS_DIR . '/dist/main.js';
    
    if (file_exists($js_path)) {
        wp_enqueue_script(
            'vilor-script',
            $js_file,
            array(),
            filemtime($js_path),
            true
        );
    }

    // Localize script for AJAX if needed
    wp_localize_script(
        'vilor-script',
        'vilorData',
        array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('vilor-nonce'),
        )
    );
}
add_action('wp_enqueue_scripts', 'vilor_enqueue_assets');

/**
 * Enqueue editor styles
 */
function vilor_editor_styles() {
    $css_file = VILOR_ASSETS_URI . '/dist/main.css';
    $css_path = VILOR_ASSETS_DIR . '/dist/main.css';
    
    if (file_exists($css_path)) {
        add_editor_style($css_file);
    }
}
add_action('admin_init', 'vilor_editor_styles');

