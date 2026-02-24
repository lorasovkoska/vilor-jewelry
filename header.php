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
            <div class="navbar-container">
                <!-- LOGO AREA -->
                <div class="navbar-brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="logo-link">
                        <?php
                        $logo_path = get_template_directory() . '/assets/images/logo-icon-black.svg';
                        $logo_url = get_template_directory_uri() . '/assets/images/logo-icon-black.svg';
                        
                        if (file_exists($logo_path)) {
                            ?>
                            <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>" class="logo-image">
            <?php
                        } else {
                ?>
                            <span class="logo-text"><?php bloginfo('name'); ?></span>
                <?php
            }
            ?>
                    </a>
        </div>

                <!-- DESKTOP MENU -->
                <div class="navbar-menu hidden md:flex">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                            'menu_class'     => 'navbar-menu-list',
                    'container'      => false,
                            'fallback_cb'    => false,
                )
            );
            ?>
                </div>

                <!-- ICONS AREA -->
                <div class="navbar-icons">
                    <!-- User Icon -->
                    <a href="<?php echo class_exists('WooCommerce') ? esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))) : esc_url(wp_login_url()); ?>" class="navbar-icon" aria-label="Акаунт">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 13C15.7614 13 18 10.7614 18 8C18 5.23858 15.7614 3 13 3C10.2386 3 8 5.23858 8 8C8 10.7614 10.2386 13 13 13Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M23 23C23 19.134 18.5228 16 13 16C7.47715 16 3 19.134 3 23" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>

                    <!-- Cart Icon -->
                    <a href="<?php echo class_exists('WooCommerce') ? esc_url(wc_get_cart_url()) : '#'; ?>" class="navbar-icon navbar-cart" aria-label="Кошничка">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 23C9.55228 23 10 22.5523 10 22C10 21.4477 9.55228 21 9 21C8.44772 21 8 21.4477 8 22C8 22.5523 8.44772 23 9 23Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 23C20.5523 23 21 22.5523 21 22C21 21.4477 20.5523 21 20 21C19.4477 21 19 21.4477 19 22C19 22.5523 19.4477 23 20 23Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M1 1H5L7.68 14.39C7.77144 14.8504 8.02191 15.264 8.38755 15.5583C8.75318 15.8526 9.2107 16.009 9.68 16H19.4C19.8693 16.009 20.3268 15.8526 20.6925 15.5583C21.0581 15.264 21.3086 14.8504 21.4 14.39L23 6H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <?php if (class_exists('WooCommerce') && WC()->cart) : ?>
                            <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- MOBILE MENU TOGGLE -->
                <button class="navbar-toggle md:hidden" aria-label="Toggle menu" aria-expanded="false">
                    <span class="navbar-toggle-icon"></span>
                    <span class="navbar-toggle-icon"></span>
                    <span class="navbar-toggle-icon"></span>
                </button>
            </div>
        </nav>
    </header>

