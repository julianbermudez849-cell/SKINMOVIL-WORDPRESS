<?php

if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="sm-section sm-section--light sm-home-accessory-detail" id="carga" aria-labelledby="sm-charging-title">
    <div class="sm-container sm-home-detail-layout sm-home-detail-layout--reverse">
        <div class="sm-home-detail-copy">
            <?php if ('' !== sm_homepage_value('charging_eyebrow')) : ?>
                <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('charging_eyebrow')); ?></p>
            <?php endif; ?>
            <h2 class="sm-h2" id="sm-charging-title"><?php echo esc_html(sm_homepage_value('charging_title')); ?></h2>
            <?php if ('' !== sm_homepage_value('charging_text')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('charging_text')); ?></p>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('charging_disclaimer')) : ?>
                <p class="sm-home-demo-note"><?php echo esc_html(sm_homepage_value('charging_disclaimer')); ?></p>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('charging_button_text') && '' !== sm_homepage_value('charging_button_url')) : ?>
                <a class="sm-button sm-button--secondary" href="<?php echo esc_url(sm_homepage_value('charging_button_url')); ?>"><?php echo esc_html(sm_homepage_value('charging_button_text')); ?></a>
            <?php endif; ?>
        </div>
        <figure class="sm-home-detail-image sm-image sm-image-zoom">
            <?php echo wp_kses_post(sm_homepage_render_image('charging_image_id', 'category-charging.svg', 'charging_image_alt', '', 720, 520)); ?>
        </figure>
    </div>
</section>
