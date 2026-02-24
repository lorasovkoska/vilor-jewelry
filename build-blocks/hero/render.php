<?php
/**
 * Hero Block - Frontend Template
 *
 * @package Vilor
 * @since 1.0.0
 */

$heading = !empty($attributes['heading']) ? $attributes['heading'] : 'Откријте ја вашата приказна';
$button_text = !empty($attributes['buttonText']) ? $attributes['buttonText'] : 'Разгледај колекција';
$button_url = !empty($attributes['buttonUrl']) ? $attributes['buttonUrl'] : '#';
$image_url = !empty($attributes['imageUrl']) ? $attributes['imageUrl'] : '';
?>

<section <?php echo get_block_wrapper_attributes(['class' => 'hero-section bg-white py-20']); ?>>
    
    <div class="container mx-auto px-4 max-w-7xl">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
            
            <!-- Left Column: Heading + Button -->
            <div class="order-2 lg:order-1">
                
                <h1 class="hero-heading font-bold mb-8 font-secondary">
                    <?php echo esc_html($heading); ?>
                </h1>

                <a 
                    href="<?php echo esc_url($button_url); ?>" 
                    class="btn btn-primary ml-2"
                    aria-label="<?php echo esc_attr($button_text); ?>"
                >
                    <?php echo esc_html($button_text); ?>
                </a>

            </div>

            <!-- Right Column: Image -->
            <div class="order-1 lg:order-2">
                <?php if ($image_url): ?>
                    <div class="relative">
                        <img 
                            src="<?php echo esc_url($image_url); ?>" 
                            alt="<?php echo esc_attr($heading); ?>"
                            class="w-full h-auto object-cover"
                        >
                    </div>
                <?php else: ?>
                    <!-- Placeholder if no image -->
                    <div class="w-full h-96 bg-gray-100 rounded-lg flex items-center justify-center">
                        <p class="text-gray-400 font-primary">Додајте слика</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>

</section>
