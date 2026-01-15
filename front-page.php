<?php
/**
 * Front Page Template
 *
 * @package Vilor
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            
            // Display page content
            the_content();
            
        endwhile;
    endif;
    ?>

</main>

<?php
get_footer();
