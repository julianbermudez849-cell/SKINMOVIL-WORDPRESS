<?php

if (!defined('ABSPATH')) {
    exit;
}

$sm_categories = sm_homepage_get_categories();
$sm_category_fallbacks = array(
    'audio' => 'category-audio.svg',
    'carg' => 'category-charging.svg',
    'cable' => 'category-charging.svg',
    'fund' => 'category-cases.svg',
    'prote' => 'category-cases.svg',
);
?>
<section class="sm-section sm-home-categories" id="categorias" aria-labelledby="sm-categories-title">
    <div class="sm-container">
        <div class="sm-home-section-heading">
            <div>
                <?php if ('' !== sm_homepage_value('categories_eyebrow')) : ?>
                    <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('categories_eyebrow')); ?></p>
                <?php endif; ?>
                <h2 class="sm-h2" id="sm-categories-title"><?php echo esc_html(sm_homepage_value('categories_title')); ?></h2>
            </div>
            <?php if ('' !== sm_homepage_value('categories_text')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('categories_text')); ?></p>
            <?php endif; ?>
        </div>
        <?php if ($sm_categories) : ?>
            <div class="sm-grid sm-grid--4 sm-home-category-grid">
                <?php foreach ($sm_categories as $sm_category) : ?>
                    <?php
                    $sm_category_url = get_term_link($sm_category);
                    if (is_wp_error($sm_category_url)) {
                        continue;
                    }
                    $sm_fallback = 'category-phones.svg';
                    foreach ($sm_category_fallbacks as $sm_match => $sm_file) {
                        if (false !== strpos(strtolower($sm_category->slug), $sm_match)) {
                            $sm_fallback = $sm_file;
                            break;
                        }
                    }
                    $sm_thumbnail_id = absint(get_term_meta($sm_category->term_id, 'thumbnail_id', true));
                    ?>
                    <a class="sm-category sm-hover-lift" href="<?php echo esc_url($sm_category_url); ?>">
                        <span class="sm-category__image sm-image-zoom">
                            <?php if ($sm_thumbnail_id && wp_attachment_is_image($sm_thumbnail_id)) : ?>
                                <?php echo wp_kses_post(wp_get_attachment_image($sm_thumbnail_id, 'woocommerce_thumbnail', false, array('alt' => $sm_category->name, 'loading' => 'lazy', 'decoding' => 'async'))); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/' . $sm_fallback); ?>" alt="<?php echo esc_attr($sm_category->name); ?>" width="720" height="520" loading="lazy" decoding="async">
                            <?php endif; ?>
                        </span>
                        <span class="sm-category__title"><?php echo esc_html($sm_category->name); ?> <span aria-hidden="true">↗</span></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="sm-home-demo-note"><?php esc_html_e('No hay categorías con productos publicados para mostrar.', 'skinmovil-child'); ?></p>
        <?php endif; ?>
    </div>
</section>
