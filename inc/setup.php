<?php
/**
 * Theme Setup
 *
 * @package Vilor
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function vilor_setup() {
    // Make theme available for translation
    load_theme_textdomain('vilor', VILOR_THEME_DIR . '/languages');

    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');

    // Register navigation menus
    register_nav_menus(
        array(
            'primary' => esc_html__('Primary Menu', 'vilor'),
        )
    );

    // Switch default core markup for search form, comment form, and comments to output valid HTML5
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for Block Styles
    add_theme_support('wp-block-styles');

    // Add support for full and wide align images
    add_theme_support('align-wide');

    // Add support for editor styles
    add_theme_support('editor-styles');

    // Add support for responsive embedded content
    add_theme_support('responsive-embeds');

    // Add support for custom line height
    add_theme_support('custom-line-height');

    // Add support for experimental link color
    add_theme_support('experimental-link-color');

    // Add support for custom units
    add_theme_support('custom-units');
}
add_action('after_setup_theme', 'vilor_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 */
function vilor_content_width() {
    $GLOBALS['content_width'] = apply_filters('vilor_content_width', 1200);
}
add_action('after_setup_theme', 'vilor_content_width', 0);

/**
 * Register widget areas
 */
function vilor_widgets_init() {
    register_sidebar(
        array(
            'name'          => esc_html__('Sidebar', 'vilor'),
            'id'            => 'sidebar-1',
            'description'   => esc_html__('Add widgets here.', 'vilor'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        )
    );
}
add_action('widgets_init', 'vilor_widgets_init');

/**
 * Clean up WordPress defaults
 */
function vilor_cleanup() {
    // Remove emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');

    // Remove oEmbed discovery links
    remove_action('wp_head', 'wp_oembed_add_discovery_links');

    // Remove oEmbed-specific JavaScript from the front-end and back-end
    remove_action('wp_head', 'wp_oembed_add_host_js');

    // Remove REST API link
    remove_action('wp_head', 'rest_output_link_wp_head', 10);
    remove_action('wp_head', 'wp_shortlink_wp_head', 10);

    // Remove RSD link
    remove_action('wp_head', 'rsd_link');

    // Remove wlwmanifest.xml
    remove_action('wp_head', 'wlwmanifest_link');

    // Remove generator tag
    remove_action('wp_head', 'wp_generator');
}
add_action('init', 'vilor_cleanup');

/**
 * Clean admin menu
 */
function vilor_clean_admin_menu() {
    // Remove unnecessary menu items
    remove_menu_page('edit-comments.php'); // Comments
}
add_action('admin_menu', 'vilor_clean_admin_menu', 999);

