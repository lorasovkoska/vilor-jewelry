<?php
/**
 * Page Template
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
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('py-20'); ?>>
                <div class="container mx-auto px-4 max-w-4xl">
                    <header class="entry-header mb-8">
                        <?php the_title('<h1 class="text-4xl font-bold font-secondary">', '</h1>'); ?>
                    </header>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </article>
            <?php
            
        endwhile;
    endif;
    ?>

</main>

<?php
get_footer();
