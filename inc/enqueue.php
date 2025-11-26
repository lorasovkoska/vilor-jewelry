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
    // Check if Vite dev server is running (development mode)
    $vite_dev_server = 'http://localhost:3000';
    $is_dev = false;
    
    // Detect if Vite dev server is accessible
    if (defined('WP_DEBUG') && WP_DEBUG) {
        $connection = @fsockopen('localhost', 3000, $errno, $errstr, 1);
        if ($connection) {
            $is_dev = true;
            fclose($connection);
        }
    }
    
    if ($is_dev) {
        // Development: Load from Vite dev server with HMR
        // CSS is imported in main.js and Vite injects it automatically
        wp_enqueue_script(
            'vilor-script',
            $vite_dev_server . '/js/main.js',
            array(),
            time(),
            true
        );
        
        // Tell WordPress this script should be type="module"
        add_filter('script_loader_tag', function($tag, $handle) {
            if ('vilor-script' === $handle) {
                return str_replace('<script', '<script type="module"', $tag);
            }
            return $tag;
        }, 10, 2);
    } else {
        // Production: Load from built files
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

