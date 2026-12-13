<?php

if (!defined('ABSPATH')) {
    exit;
}

$sm_featured_products = sm_homepage_get_featured_products();
?>
<section class="sm-section sm-section--light sm-home-featured" id="destacados" aria-labelledby="sm-featured-title">
    <div class="sm-container">
        <div class="sm-home-section-heading">
            <div>
                <?php if ('' !== sm_homepage_value('featured_eyebrow')) : ?>
                    <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('featured_eyebrow')); ?></p>
                <?php endif; ?>
                <h2 class="sm-h2" id="sm-featured-title"><?php echo esc_html(sm_homepage_value('featured_title')); ?></h2>
            </div>
            <?php if ('' !== sm_homepage_value('featured_text')) : ?>
                <p class="sm-subtitle"><?php echo esc_html(sm_homepage_value('featured_text')); ?></p>
            <?php endif; ?>
        </div>
        <?php if ($sm_featured_products) : ?>
            <div class="sm-grid sm-grid--products sm-home-product-grid">
                <?php foreach ($sm_featured_products as $sm_product) : ?>
                    <?php
                    $sm_product_url = get_permalink($sm_product->get_id());
                    $sm_product_name = $sm_product->get_name();
                    $sm_product_image = wp_get_attachment_image(
                        $sm_product->get_image_id(),
                        'woocommerce_thumbnail',
                        false,
                        array(
                            'alt' => $sm_product_name,
                            'loading' => 'lazy',
                            'decoding' => 'async',
                        )
                    );
                    $sm_product_price = $sm_product->get_price_html();
                    if ($sm_product->is_on_backorder()) {
                        $sm_product_availability = __('Disponible bajo pedido', 'skinmovil-child');
                    } elseif ($sm_product->is_in_stock()) {
                        $sm_product_availability = __('Disponible', 'skinmovil-child');
                    } else {
                        $sm_product_availability = __('Agotado', 'skinmovil-child');
                    }
                    ?>
                    <article class="sm-product-card sm-home-product">
                        <a class="sm-product-card__image sm-image-zoom" href="<?php echo esc_url($sm_product_url); ?>">
                            <?php echo wp_kses_post($sm_product_image); ?>
                        </a>
                        <div class="sm-product-card__content">
                            <h3 class="sm-product-card__title"><a href="<?php echo esc_url($sm_product_url); ?>"><?php echo esc_html($sm_product_name); ?></a></h3>
                            <?php if ('' !== $sm_product_price) : ?>
                                <p class="sm-price"><?php echo wp_kses_post($sm_product_price); ?></p>
                            <?php endif; ?>
                            <p class="sm-product-card__description"><?php echo esc_html($sm_product_availability); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="sm-home-demo-note"><?php esc_html_e('No hay productos destacados con fotografía para mostrar.', 'skinmovil-child'); ?></p>
        <?php endif; ?>
    </div>
</section>
