<?php

if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="sm-home-editorial sm-home-editorial--new" id="iphone-nuevos" aria-labelledby="sm-new-title">
    <div class="sm-home-editorial__inner sm-container">
        <div class="sm-home-editorial__copy">
            <?php if ('' !== sm_homepage_value('new_eyebrow')) : ?>
                <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('new_eyebrow')); ?></p>
            <?php endif; ?>
            <h2 class="sm-editorial-title" id="sm-new-title"><?php echo esc_html(sm_homepage_value('new_title')); ?></h2>
            <?php if ('' !== sm_homepage_value('new_text')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('new_text')); ?></p>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('new_disclaimer')) : ?>
                <p class="sm-home-editorial__disclaimer"><?php echo esc_html(sm_homepage_value('new_disclaimer')); ?></p>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('new_button_text') && '' !== sm_homepage_value('new_button_url')) : ?>
                <a class="sm-button sm-button--secondary" href="<?php echo esc_url(sm_homepage_value('new_button_url')); ?>"><?php echo esc_html(sm_homepage_value('new_button_text')); ?></a>
            <?php endif; ?>
        </div>
        <figure class="sm-home-editorial__image sm-image sm-image-zoom">
            <?php echo wp_kses_post(sm_homepage_render_image('new_image_id', 'editorial-new-phone.svg', 'new_image_alt', '', 960, 720)); ?>
            <?php if ('' !== sm_homepage_value('new_caption')) : ?>
                <figcaption><?php echo esc_html(sm_homepage_value('new_caption')); ?></figcaption>
            <?php endif; ?>
        </figure>
    </div>
</section>
