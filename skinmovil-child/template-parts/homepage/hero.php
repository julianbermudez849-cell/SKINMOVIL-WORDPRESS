<?php

if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="sm-home-hero" id="inicio" aria-labelledby="sm-home-title">
    <div class="sm-home-hero__glow" aria-hidden="true"></div>
    <div class="sm-home-hero__inner sm-container">
        <div class="sm-home-hero__copy">
            <?php if ('' !== sm_homepage_value('hero_eyebrow')) : ?>
                <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('hero_eyebrow')); ?></p>
            <?php endif; ?>
            <h1 class="sm-h1" id="sm-home-title"><?php echo esc_html(sm_homepage_value('hero_title')); ?></h1>
            <?php if ('' !== sm_homepage_value('hero_text')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('hero_text')); ?></p>
            <?php endif; ?>
            <div class="sm-home-hero__buttons">
                <?php if ('' !== sm_homepage_value('hero_primary_text') && '' !== sm_homepage_value('hero_primary_url')) : ?>
                    <a class="sm-button sm-button--primary" href="<?php echo esc_url(sm_homepage_value('hero_primary_url')); ?>"><?php echo esc_html(sm_homepage_value('hero_primary_text')); ?></a>
                <?php endif; ?>
                <?php if ('' !== sm_homepage_value('hero_secondary_text') && '' !== sm_homepage_value('hero_secondary_url')) : ?>
                    <a class="sm-home-text-link" href="<?php echo esc_url(sm_homepage_value('hero_secondary_url')); ?>"><?php echo esc_html(sm_homepage_value('hero_secondary_text')); ?> <span aria-hidden="true">↗</span></a>
                <?php endif; ?>
            </div>
            <?php if ('' !== sm_homepage_value('hero_art_note')) : ?>
                <p class="sm-home-art-note"><?php echo esc_html(sm_homepage_value('hero_art_note')); ?></p>
            <?php endif; ?>
        </div>
        <figure class="sm-home-hero__art sm-image sm-image-zoom">
            <?php echo wp_kses_post(sm_homepage_render_image('hero_image_id', 'hero-visual.svg', 'hero_image_alt', '', 1400, 1000, 'eager')); ?>
        </figure>
        <div class="sm-home-hero__index" aria-hidden="true"><span>01</span><i></i><span>SKIN MÓVIL</span></div>
    </div>
</section>
