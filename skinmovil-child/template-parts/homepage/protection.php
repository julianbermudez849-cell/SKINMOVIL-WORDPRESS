<?php

if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="sm-section sm-home-accessory-detail" id="proteccion" aria-labelledby="sm-protection-title">
    <div class="sm-container sm-home-detail-layout">
        <div class="sm-home-detail-copy">
            <?php if ('' !== sm_homepage_value('protection_eyebrow')) : ?>
                <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('protection_eyebrow')); ?></p>
            <?php endif; ?>
            <h2 class="sm-h2" id="sm-protection-title"><?php echo esc_html(sm_homepage_value('protection_title')); ?></h2>
            <?php if ('' !== sm_homepage_value('protection_text')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('protection_text')); ?></p>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('protection_disclaimer')) : ?>
                <p class="sm-home-demo-note"><?php echo esc_html(sm_homepage_value('protection_disclaimer')); ?></p>
            <?php endif; ?>
            <?php if ('' !== sm_homepage_value('protection_button_text') && '' !== sm_homepage_value('protection_button_url')) : ?>
                <a class="sm-button sm-button--secondary" href="<?php echo esc_url(sm_homepage_value('protection_button_url')); ?>"><?php echo esc_html(sm_homepage_value('protection_button_text')); ?></a>
            <?php endif; ?>
        </div>
        <figure class="sm-home-detail-image sm-image sm-image-zoom">
            <?php echo wp_kses_post(sm_homepage_render_image('protection_image_id', 'category-cases.svg', 'protection_image_alt', '', 720, 520)); ?>
        </figure>
    </div>
</section>
