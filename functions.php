<?php
/**
 * Vilor Theme Functions
 *
 * @package Vilor
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Define theme constants
define('VILOR_VERSION', '1.0.0');
define('VILOR_THEME_DIR', get_template_directory());
define('VILOR_THEME_URI', get_template_directory_uri());
define('VILOR_ASSETS_DIR', VILOR_THEME_DIR . '/assets');
define('VILOR_ASSETS_URI', VILOR_THEME_URI . '/assets');

// Include theme setup files
require_once VILOR_THEME_DIR . '/inc/setup.php';
require_once VILOR_THEME_DIR . '/inc/enqueue.php';
require_once VILOR_THEME_DIR . '/inc/woocommerce.php';
require_once VILOR_THEME_DIR . '/inc/blocks.php';

