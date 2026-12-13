<?php

if (!defined('ABSPATH')) {
    exit;
}

$sm_hero_image_id = absint(sm_homepage_value('hero_image_id'));
if (!$sm_hero_image_id || !wp_attachment_is_image($sm_hero_image_id)) {
    // Use the newly uploaded 1600 × 650 hero image if the panel field is empty.
    $sm_hero_image_id = wp_attachment_is_image(2390) ? 2390 : 0;
}
?>
<section class="sm-home-hero" id="inicio" aria-labelledby="sm-home-title">
    <div class="sm-home-hero__inner">
        <h1 class="sm-visually-hidden" id="sm-home-title">Tecnología que va contigo.</h1>

        <figure class="sm-home-hero__art">
            <?php if ($sm_hero_image_id && wp_attachment_is_image($sm_hero_image_id)) : ?>
                <?php
                echo wp_get_attachment_image(
                    $sm_hero_image_id,
                    'full',
                    false,
                    array(
                        'class' => 'sm-home-hero__image',
                        'alt' => 'SKIN MÓVIL: tecnología que va contigo. iPhone nuevos y de exhibición y accesorios para distintas marcas.',
                        'loading' => 'eager',
                        'decoding' => 'async',
                        'fetchpriority' => 'high',
                    )
                );
                ?>
            <?php else : ?>
                <?php echo wp_kses_post(sm_homepage_render_image('hero_image_id', 'hero-visual.svg', 'hero_image_alt', 'sm-home-hero__image', 1600, 650, 'eager')); ?>
            <?php endif; ?>
        </figure>

        <div class="sm-home-hero__buttons">
            <?php if ('' !== sm_homepage_value('hero_primary_text') && '' !== sm_homepage_value('hero_primary_url')) : ?>
                <a class="sm-button sm-button--primary" href="<?php echo esc_url(sm_homepage_value('hero_primary_url')); ?>"><?php echo esc_html(sm_homepage_value('hero_primary_text')); ?></a>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('hero_secondary_text') && '' !== sm_homepage_value('hero_secondary_url')) : ?>
                <a class="sm-home-text-link" href="<?php echo esc_url(sm_homepage_value('hero_secondary_url')); ?>"><?php echo esc_html(sm_homepage_value('hero_secondary_text')); ?> <span aria-hidden="true">↗</span></a>
            <?php endif; ?>
        </div>
    </div>
</section>
