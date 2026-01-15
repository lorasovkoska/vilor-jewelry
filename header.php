<?php
/**
 * The header template file
 *
 * @package Vilor
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <header id="masthead" class="site-header">
        <nav class="navbar">
            <div class="navbar-container container mx-auto px-4 flex items-center justify-between max-w-7xl">
                <!-- LOGO AREA -->
                <div class="navbar-brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="logo-link no-underline">
                        <?php
                        $logo_path = get_template_directory() . '/assets/images/logo-icon-black.svg';
                        $logo_url = get_template_directory_uri() . '/assets/images/logo-icon-black.svg';
                        
                        if (file_exists($logo_path)) {
                            ?>
                            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>" class="logo-image max-h-10 w-auto">
                            <?php
                        } else {
                            // Text logo (fallback)
                            ?>
                            <span class="logo-text text-xl font-bold text-gray-900"><?php bloginfo('name'); ?></span>
                            <?php
                        }
                        ?>
                    </a>
                </div>

                <!-- DESKTOP MENU - Styling in main.scss -->
                <div class="navbar-menu hidden md:flex">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'menu_class'     => 'navbar-menu-list flex items-center space-x-6 list-none m-0 p-0',
                            'container'      => false,
                            'fallback_cb'    => false,
                        )
                    );
                    ?>
                </div>

                <!-- MOBILE MENU TOGGLE - Add mobile menu functionality in main.js -->
                <button class="navbar-toggle md:hidden flex flex-col justify-center items-center w-8 h-8 bg-transparent border-none cursor-pointer" aria-label="Toggle menu" aria-expanded="false">
                    <span class="navbar-toggle-icon w-6 h-0.5 bg-gray-900 mb-1"></span>
                    <span class="navbar-toggle-icon w-6 h-0.5 bg-gray-900 mb-1"></span>
                    <span class="navbar-toggle-icon w-6 h-0.5 bg-gray-900"></span>
                </button>
            </div>
        </nav>
    </header>

