<?php

if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="sm-section sm-section--dark sm-home-policies" id="informacion" aria-labelledby="sm-policy-title">
    <div class="sm-container">
        <div class="sm-home-section-heading">
            <div>
                <?php if ('' !== sm_homepage_value('policy_eyebrow')) : ?>
                    <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('policy_eyebrow')); ?></p>
                <?php endif; ?>
                <h2 class="sm-h2" id="sm-policy-title"><?php echo esc_html(sm_homepage_value('policy_title')); ?></h2>
            </div>
            <?php if ('' !== sm_homepage_value('policy_intro')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('policy_intro')); ?></p>
            <?php endif; ?>
        </div>
        <div class="sm-grid sm-grid--2 sm-home-policy-grid">
            <article class="sm-card sm-home-policy-card">
                <span class="sm-home-policy-icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48"><path d="M5 13h24v22H5zM29 21h8l7 8v6H29z"></path><circle cx="15" cy="37" r="4"></circle><circle cx="36" cy="37" r="4"></circle></svg>
                </span>
                <?php if ('' !== sm_homepage_value('shipping_title')) : ?>
                    <h3 class="sm-h3"><?php echo esc_html(sm_homepage_value('shipping_title')); ?></h3>
                <?php endif; ?>
                <p class="sm-copy"><?php echo '' !== sm_homepage_value('shipping_text') ? esc_html(sm_homepage_value('shipping_text')) : esc_html__('Información pendiente de configuración.', 'skinmovil-child'); ?></p>
                <?php if ('' !== sm_homepage_value('shipping_link_text') && '' !== sm_homepage_value('shipping_link_url')) : ?>
                    <p class="sm-copy"><a href="<?php echo esc_url(sm_homepage_value('shipping_link_url')); ?>"><?php echo esc_html(sm_homepage_value('shipping_link_text')); ?></a></p>
                <?php endif; ?>
            </article>
            <article class="sm-card sm-home-policy-card">
                <span class="sm-home-policy-icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48"><path d="M24 5 39 11v11c0 10-6 17-15 21C15 39 9 32 9 22V11z"></path><path d="m17 24 5 5 10-11"></path></svg>
                </span>
                <?php if ('' !== sm_homepage_value('warranty_title')) : ?>
                    <h3 class="sm-h3"><?php echo esc_html(sm_homepage_value('warranty_title')); ?></h3>
                <?php endif; ?>
                <p class="sm-copy"><?php echo '' !== sm_homepage_value('warranty_text') ? esc_html(sm_homepage_value('warranty_text')) : esc_html__('Información pendiente de configuración.', 'skinmovil-child'); ?></p>
                <?php if ('' !== sm_homepage_value('warranty_link_text') && '' !== sm_homepage_value('warranty_link_url')) : ?>
                    <p class="sm-copy"><a href="<?php echo esc_url(sm_homepage_value('warranty_link_url')); ?>"><?php echo esc_html(sm_homepage_value('warranty_link_text')); ?></a></p>
                <?php endif; ?>
            </article>
        </div>
        <?php if ('' !== sm_homepage_value('policy_warning')) : ?>
            <p class="sm-home-policy-warning"><?php echo esc_html(sm_homepage_value('policy_warning')); ?></p>
        <?php endif; ?>
    </div>
</section>
