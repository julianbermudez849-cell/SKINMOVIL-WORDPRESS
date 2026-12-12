<?php

if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="sm-home-universe sm-section sm-section--light" id="accesorios" aria-labelledby="sm-accessories-title">
    <div class="sm-container">
        <div class="sm-home-universe__heading">
            <?php if ('' !== sm_homepage_value('accessories_eyebrow')) : ?>
                <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('accessories_eyebrow')); ?></p>
            <?php endif; ?>
            <h2 class="sm-editorial-title" id="sm-accessories-title"><?php echo esc_html(sm_homepage_value('accessories_title')); ?></h2>
            <?php if ('' !== sm_homepage_value('accessories_text')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('accessories_text')); ?></p>
            <?php endif; ?>
        </div>
        <figure class="sm-home-universe__art sm-image">
            <?php echo wp_kses_post(sm_homepage_render_image('accessories_image_id', 'accessory-world.svg', 'accessories_image_alt', '', 1500, 760)); ?>
            <?php if ('' !== sm_homepage_value('accessories_caption')) : ?>
                <figcaption><?php echo esc_html(sm_homepage_value('accessories_caption')); ?></figcaption>
            <?php endif; ?>
        </figure>
        <?php if ('' !== sm_homepage_value('accessories_link_text') && '' !== sm_homepage_value('accessories_link_url')) : ?>
            <div class="sm-home-universe__action">
                <a class="sm-link" href="<?php echo esc_url(sm_homepage_value('accessories_link_url')); ?>"><?php echo esc_html(sm_homepage_value('accessories_link_text')); ?> <span aria-hidden="true">↗</span></a>
            </div>
        <?php endif; ?>
    </div>
</section>
