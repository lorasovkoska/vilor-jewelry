<?php
/**
 * Custom Gutenberg Blocks Registration
 *
 * @package Vilor
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register custom blocks
 */
function vilor_register_blocks() {
    // Automatically register all blocks in build-blocks directory
    if (file_exists(get_template_directory() . '/build-blocks')) {
        $blocks_dir = get_template_directory() . '/build-blocks';
        
        foreach (glob($blocks_dir . '/*', GLOB_ONLYDIR) as $block_path) {
            if (file_exists($block_path . '/block.json')) {
                register_block_type($block_path);
            }
        }
    }
}
add_action('init', 'vilor_register_blocks');

/**
 * Add custom block category
 */
function vilor_block_category($categories) {
    return array_merge(
        array(
            array(
                'slug'  => 'vilor',
                'title' => __('Vilor Blocks', 'vilor'),
                'icon'  => 'star-filled',
            ),
        ),
        $categories
    );
}
add_filter('block_categories_all', 'vilor_block_category', 10, 1);
