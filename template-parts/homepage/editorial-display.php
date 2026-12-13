<?php

if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="sm-home-editorial sm-home-editorial--display sm-section--dark" id="iphone-exhibicion" aria-labelledby="sm-display-title">
    <div class="sm-home-editorial__inner sm-container sm-home-editorial__inner--reverse">
        <div class="sm-home-editorial__copy">
            <?php if ('' !== sm_homepage_value('display_eyebrow')) : ?>
                <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('display_eyebrow')); ?></p>
            <?php endif; ?>
            <h2 class="sm-editorial-title" id="sm-display-title"><?php echo esc_html(sm_homepage_value('display_title')); ?></h2>
            <?php if ('' !== sm_homepage_value('display_text')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('display_text')); ?></p>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('display_disclaimer')) : ?>
                <p class="sm-home-editorial__disclaimer"><?php echo esc_html(sm_homepage_value('display_disclaimer')); ?></p>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('display_button_text') && '' !== sm_homepage_value('display_button_url')) : ?>
                <a class="sm-button sm-button--secondary" href="<?php echo esc_url(sm_homepage_value('display_button_url')); ?>"><?php echo esc_html(sm_homepage_value('display_button_text')); ?></a>
            <?php endif; ?>
        </div>
        <figure class="sm-home-editorial__image sm-image sm-image-zoom">
            <?php echo wp_kses_post(sm_homepage_render_image('display_image_id', 'editorial-display-phone.svg', 'display_image_alt', '', 960, 720)); ?>
            <?php if ('' !== sm_homepage_value('display_caption')) : ?>
                <figcaption><?php echo esc_html(sm_homepage_value('display_caption')); ?></figcaption>
            <?php endif; ?>
        </figure>
    </div>
</section>
