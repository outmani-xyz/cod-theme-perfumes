<?php

/**
 * Hero Organism
 *
 * @package perfums
 */

$title = $args['title'] ?? __('Luxury Moroccan Fragrances', 'perfums');
$subtitle = $args['subtitle'] ?? __('Discover our exclusive collection of premium perfumes, crafted for the modern individual.', 'perfums');
$button_text = $args['button_text'] ?? __('View Collection', 'perfums');
$button_url = $args['button_url'] ?? '/shop';
?>

<section class="hero-section py-5 bg-dark text-center" style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-perfume.png'); background-size: cover; background-position: center; min-height: 600px; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 text-white">
                <h1 class="hero-title display-4 fw-bold text-white"><?php echo esc_html($title); ?></h1>
                <p class="hero-subtitle lead mt-3 text-white"><?php echo esc_html($subtitle); ?></p>
                <div class="hero-actions mt-4">
                    <?php
                    get_template_part('template-parts/atoms/button', '', array(
                        'text' => $button_text,
                        'url' => $button_url,
                        'class' => 'btn btn-primary btn-lg px-5'
                    ));
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>