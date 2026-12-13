<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_homepage_get_categories()
{
    if (!taxonomy_exists('product_cat')) {
        return array();
    }

    $limit = 4;
    $category_slots = sm_homepage_value('category_ids');
    $category_slots = is_array($category_slots)
        ? array_slice(array_map('absint', array_values($category_slots)), 0, $limit)
        : array();
    $category_slots = array_pad($category_slots, $limit, 0);
    $selected_ids = array_values(array_unique(array_filter($category_slots)));
    $selected_categories = array();

    if ($selected_ids) {
        $terms = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'include' => $selected_ids,
            'orderby' => 'include',
        ));

        if (!is_wp_error($terms) && is_array($terms)) {
            foreach ($terms as $term) {
                $selected_categories[(int) $term->term_id] = $term;
            }
        }
    }

    $automatic_categories = get_terms(array(
        'taxonomy' => 'product_cat',
        'hide_empty' => true,
        'orderby' => 'name',
        'order' => 'ASC',
        'number' => $limit * 2,
    ));

    if (is_wp_error($automatic_categories) || !is_array($automatic_categories)) {
        $automatic_categories = array();
    }

    $categories = array();
    $used_ids = array();
    $automatic_index = 0;

    foreach ($category_slots as $selected_id) {
        $category = isset($selected_categories[$selected_id]) && !isset($used_ids[$selected_id])
            ? $selected_categories[$selected_id]
            : null;

        if (!$category) {
            while (isset($automatic_categories[$automatic_index])) {
                $automatic_category = $automatic_categories[$automatic_index];
                $automatic_index++;
                $automatic_id = (int) $automatic_category->term_id;

                if (!isset($selected_categories[$automatic_id]) && !isset($used_ids[$automatic_id])) {
                    $category = $automatic_category;
                    break;
                }
            }
        }

        if ($category) {
            $category_id = (int) $category->term_id;
            $categories[] = $category;
            $used_ids[$category_id] = true;
        }
    }

    return $categories;
}

function sm_homepage_get_featured_products()
{
    if (!function_exists('wc_get_products')) {
        return array();
    }

    $limit = min(8, max(1, absint(sm_homepage_value('featured_limit'))));
    $batch_size = 12;
    $page = 1;
    $with_images = array();

    do {
        $products = wc_get_products(array(
            'status' => 'publish',
            'visibility' => 'visible',
            'featured' => true,
            'limit' => $batch_size,
            'page' => $page,
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'return' => 'objects',
        ));

        if (!is_array($products)) {
            return array();
        }

        foreach ($products as $product) {
            if ($product instanceof WC_Product
                && $product->get_image_id()
                && wp_attachment_is_image($product->get_image_id())) {
                $with_images[] = $product;
                if (count($with_images) >= $limit) {
                    break;
                }
            }
        }

        $has_more = count($products) === $batch_size;
        $page++;
    } while ($has_more && count($with_images) < $limit);

    return $with_images;
}

function sm_woocommerce_body_classes($classes)
{
    if (!function_exists('is_shop')) {
        return $classes;
    }

    if (is_shop() || is_product_taxonomy()) {
        $classes[] = 'sm-woocommerce-catalog';
    }

    if (is_product()) {
        $classes[] = 'sm-woocommerce-product';
    }

    if (is_cart()) {
        $classes[] = 'sm-woocommerce-cart';
    }

    if (is_checkout()) {
        $classes[] = 'sm-woocommerce-checkout';
    }

    if (function_exists('is_account_page') && is_account_page()) {
        $classes[] = 'sm-woocommerce-account';
    }

    return $classes;
}
add_filter('body_class', 'sm_woocommerce_body_classes');

function sm_woocommerce_hide_empty_categories($args)
{
    $args['hide_empty'] = true;

    return $args;
}
add_filter('woocommerce_product_subcategories_args', 'sm_woocommerce_hide_empty_categories');

function sm_woocommerce_loop_availability()
{
    global $product;

    if (!($product instanceof WC_Product) || !function_exists('wc_get_stock_html')) {
        return;
    }

    $availability = wc_get_stock_html($product);

    if ('' !== $availability) {
        echo wp_kses_post($availability);
    }
}
add_action('woocommerce_after_shop_loop_item_title', 'sm_woocommerce_loop_availability', 11);

function sm_woocommerce_cart_continue_shopping()
{
    if (!function_exists('is_cart') || !is_cart() || !function_exists('WC')) {
        return;
    }

    $woocommerce = WC();
    if (!$woocommerce || !$woocommerce->cart || $woocommerce->cart->is_empty()) {
        return;
    }

    $shop_url = wc_get_page_permalink('shop');
    if (!$shop_url) {
        $shop_url = home_url('/');
    }
    ?>
    <p class="sm-cart-continue">
        <a class="sm-button sm-button--secondary" href="<?php echo esc_url($shop_url); ?>">
            <?php esc_html_e('Continuar comprando', 'skinmovil-child'); ?>
        </a>
    </p>
    <?php
}
add_action('woocommerce_after_cart_table', 'sm_woocommerce_cart_continue_shopping', 10);

function sm_woocommerce_get_catalog_attribute_filters()
{
    if (!function_exists('wc_get_attribute_taxonomies') || !function_exists('wc_attribute_taxonomy_name')) {
        return array();
    }

    $attributes = wc_get_attribute_taxonomies();
    if (!is_array($attributes)) {
        return array();
    }

    $filters = array();

    foreach ($attributes as $attribute) {
        if (empty($attribute->attribute_name)) {
            continue;
        }

        $taxonomy = wc_attribute_taxonomy_name($attribute->attribute_name);
        if (!taxonomy_exists($taxonomy)) {
            continue;
        }

        $terms = get_terms(array(
            'taxonomy' => $taxonomy,
            'hide_empty' => true,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        if (is_wp_error($terms) || !$terms) {
            continue;
        }

        $filters[$taxonomy] = array(
            'label' => wc_attribute_label($taxonomy),
            'terms' => $terms,
        );
    }

    return $filters;
}

function sm_woocommerce_get_catalog_brand_filters($attribute_filters = array())
{
    $taxonomies = get_object_taxonomies('product', 'objects');
    if (!$taxonomies) {
        return array();
    }

    $attribute_taxonomies = array_fill_keys(array_keys($attribute_filters), true);
    $filters = array();

    foreach ($taxonomies as $taxonomy) {
        if (empty($taxonomy->public)
            || isset($attribute_taxonomies[$taxonomy->name])
            || (!preg_match('/brand|marca/i', $taxonomy->name)
                && !preg_match('/brand|marca/i', $taxonomy->labels->name))) {
            continue;
        }

        $terms = get_terms(array(
            'taxonomy' => $taxonomy->name,
            'hide_empty' => true,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        if (is_wp_error($terms) || !$terms) {
            continue;
        }

        $filters[$taxonomy->name] = array(
            'label' => $taxonomy->labels->name,
            'terms' => $terms,
        );
    }

    return $filters;
}

function sm_woocommerce_catalog_selected_term($query_key, $taxonomy, $fallback = '')
{
    $value = isset($_GET[$query_key]) && is_scalar($_GET[$query_key])
        ? sanitize_title(wp_unslash($_GET[$query_key]))
        : sanitize_title($fallback);

    if ('' === $value || !taxonomy_exists($taxonomy)) {
        return '';
    }

    $term = get_term_by('slug', $value, $taxonomy);

    return $term && !is_wp_error($term) ? $term->slug : '';
}

function sm_woocommerce_normalize_catalog_price_filter($value)
{
    if (!function_exists('wc_format_decimal') || !is_scalar($value)) {
        return '';
    }

    $value = trim((string) wp_unslash($value));
    if ('' === $value || !is_numeric($value) || !is_finite((float) $value) || (float) $value < 0) {
        return '';
    }

    $value = wc_format_decimal($value);

    return is_numeric($value) && is_finite((float) $value) && (float) $value >= 0
        ? $value
        : '';
}

function sm_woocommerce_sanitize_catalog_price_filters($wp)
{
    if (is_admin() || !function_exists('wc_format_decimal')) {
        return;
    }

    $min_price = isset($_GET['min_price'])
        ? sm_woocommerce_normalize_catalog_price_filter($_GET['min_price'])
        : '';
    $max_price = isset($_GET['max_price'])
        ? sm_woocommerce_normalize_catalog_price_filter($_GET['max_price'])
        : '';

    if ('' !== $min_price) {
        $_GET['min_price'] = $min_price;
    } else {
        unset($_GET['min_price']);
    }

    if ('' !== $max_price) {
        $_GET['max_price'] = $max_price;
    } else {
        unset($_GET['max_price']);
    }

    if ('' !== $min_price && '' !== $max_price && (float) $min_price > (float) $max_price) {
        unset($_GET['min_price'], $_GET['max_price']);
        $min_price = '';
        $max_price = '';
    }

    if (isset($wp->query_vars) && is_array($wp->query_vars)) {
        foreach (array('min_price' => $min_price, 'max_price' => $max_price) as $key => $value) {
            if (!array_key_exists($key, $wp->query_vars)) {
                continue;
            }

            if ('' === $value) {
                unset($wp->query_vars[$key]);
            } else {
                $wp->query_vars[$key] = $value;
            }
        }
    }
}
add_action('parse_request', 'sm_woocommerce_sanitize_catalog_price_filters', -1);

function sm_woocommerce_render_catalog_filters()
{
    if (!function_exists('is_shop') || (!is_shop() && !is_product_taxonomy())) {
        return;
    }

    $categories = taxonomy_exists('product_cat')
        ? get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'orderby' => 'name',
            'order' => 'ASC',
        ))
        : array();

    if (is_wp_error($categories)) {
        $categories = array();
    }

    $attributes = sm_woocommerce_get_catalog_attribute_filters();
    $brands = sm_woocommerce_get_catalog_brand_filters($attributes);
    $current_product_term = is_product_taxonomy() ? get_queried_object() : null;
    if (!($current_product_term instanceof WP_Term)) {
        $current_product_term = null;
    }
    $category_fallback = $current_product_term && 'product_cat' === $current_product_term->taxonomy
        ? $current_product_term->slug
        : '';
    $selected_category = sm_woocommerce_catalog_selected_term('product_cat', 'product_cat', $category_fallback);
    $search = isset($_GET['s']) && is_scalar($_GET['s'])
        ? sanitize_text_field(wp_unslash($_GET['s']))
        : '';
    $min_price = isset($_GET['min_price']) && is_scalar($_GET['min_price'])
        ? sm_woocommerce_normalize_catalog_price_filter($_GET['min_price'])
        : '';
    $max_price = isset($_GET['max_price']) && is_scalar($_GET['max_price'])
        ? sm_woocommerce_normalize_catalog_price_filter($_GET['max_price'])
        : '';
    $orderby = isset($_GET['orderby']) && is_scalar($_GET['orderby'])
        ? sanitize_key(wp_unslash($_GET['orderby']))
        : '';
    $catalog_url = wc_get_page_permalink('shop');

    if (!$catalog_url) {
        $catalog_url = home_url('/');
    }

    if ($current_product_term && 'product_tag' === $current_product_term->taxonomy) {
        $tag_url = get_term_link($current_product_term);
        if (!is_wp_error($tag_url)) {
            $catalog_url = $tag_url;
        }
    }
    ?>
    <section class="sm-catalog-filters" aria-label="<?php esc_attr_e('Búsqueda y filtros de productos', 'skinmovil-child'); ?>">
        <button class="sm-catalog-filters__toggle" type="button" aria-expanded="true" aria-controls="sm-catalog-filters-panel">
            <?php esc_html_e('Buscar y filtrar', 'skinmovil-child'); ?>
        </button>
        <div class="sm-catalog-filters__panel" id="sm-catalog-filters-panel">
            <form class="sm-catalog-filters__form" method="get" action="<?php echo esc_url($catalog_url); ?>">
                <input type="hidden" name="post_type" value="product">
                <div class="sm-catalog-filters__field sm-catalog-filters__field--search">
                    <label for="sm-catalog-search"><?php esc_html_e('Buscar productos', 'skinmovil-child'); ?></label>
                    <input id="sm-catalog-search" type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="<?php esc_attr_e('Nombre o SKU', 'skinmovil-child'); ?>">
                </div>
                <?php if ($categories && !is_wp_error($categories)) : ?>
                    <div class="sm-catalog-filters__field">
                        <label for="sm-catalog-category"><?php esc_html_e('Categoría', 'skinmovil-child'); ?></label>
                        <select id="sm-catalog-category" name="product_cat">
                            <option value=""><?php esc_html_e('Todas las categorías', 'skinmovil-child'); ?></option>
                            <?php foreach ($categories as $category) : ?>
                                <?php
                                $depth = count(get_ancestors($category->term_id, 'product_cat', 'taxonomy'));
                                $category_label = str_repeat('— ', $depth) . $category->name;
                                ?>
                                <option value="<?php echo esc_attr($category->slug); ?>" <?php selected($selected_category, $category->slug); ?>>
                                    <?php echo esc_html($category_label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <?php foreach ($attributes as $taxonomy => $filter) : ?>
                    <?php
                    $filter_key = 'filter_' . $taxonomy;
                    $attribute_fallback = $current_product_term && $taxonomy === $current_product_term->taxonomy
                        ? $current_product_term->slug
                        : '';
                    $selected_attribute = sm_woocommerce_catalog_selected_term($filter_key, $taxonomy, $attribute_fallback);
                    ?>
                    <div class="sm-catalog-filters__field">
                        <label for="<?php echo esc_attr('sm-catalog-' . $taxonomy); ?>"><?php echo esc_html($filter['label']); ?></label>
                        <select id="<?php echo esc_attr('sm-catalog-' . $taxonomy); ?>" name="<?php echo esc_attr($filter_key); ?>">
                            <option value=""><?php echo esc_html(sprintf(__('Todos: %s', 'skinmovil-child'), $filter['label'])); ?></option>
                            <?php foreach ($filter['terms'] as $term) : ?>
                                <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($selected_attribute, $term->slug); ?>>
                                    <?php echo esc_html($term->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="<?php echo esc_attr('query_type_' . $taxonomy); ?>" value="or">
                    </div>
                <?php endforeach; ?>
                <?php foreach ($brands as $taxonomy => $filter) : ?>
                    <?php
                    $brand_key = 'sm_brand_' . sanitize_key($taxonomy);
                    $brand_fallback = $current_product_term && $taxonomy === $current_product_term->taxonomy
                        ? $current_product_term->slug
                        : '';
                    $selected_brand = sm_woocommerce_catalog_selected_term($brand_key, $taxonomy, $brand_fallback);
                    ?>
                    <div class="sm-catalog-filters__field">
                        <label for="<?php echo esc_attr($brand_key); ?>"><?php echo esc_html($filter['label']); ?></label>
                        <select id="<?php echo esc_attr($brand_key); ?>" name="<?php echo esc_attr($brand_key); ?>">
                            <option value=""><?php echo esc_html(sprintf(__('Todas: %s', 'skinmovil-child'), $filter['label'])); ?></option>
                            <?php foreach ($filter['terms'] as $term) : ?>
                                <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($selected_brand, $term->slug); ?>>
                                    <?php echo esc_html($term->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
                <fieldset class="sm-catalog-filters__field sm-catalog-filters__price">
                    <legend><?php esc_html_e('Precio', 'skinmovil-child'); ?></legend>
                    <div class="sm-catalog-filters__price-inputs">
                        <label class="screen-reader-text" for="sm-catalog-min-price"><?php esc_html_e('Precio mínimo', 'skinmovil-child'); ?></label>
                        <input id="sm-catalog-min-price" type="number" min="0" step="any" name="min_price" value="<?php echo esc_attr($min_price); ?>" placeholder="<?php esc_attr_e('Mínimo', 'skinmovil-child'); ?>">
                        <label class="screen-reader-text" for="sm-catalog-max-price"><?php esc_html_e('Precio máximo', 'skinmovil-child'); ?></label>
                        <input id="sm-catalog-max-price" type="number" min="0" step="any" name="max_price" value="<?php echo esc_attr($max_price); ?>" placeholder="<?php esc_attr_e('Máximo', 'skinmovil-child'); ?>">
                    </div>
                </fieldset>
                <?php if ('' !== $orderby && in_array($orderby, array('menu_order', 'popularity', 'rating', 'date', 'price', 'price-desc'), true)) : ?>
                    <input type="hidden" name="orderby" value="<?php echo esc_attr($orderby); ?>">
                <?php endif; ?>
                <div class="sm-catalog-filters__actions">
                    <button class="sm-button sm-button--primary" type="submit"><?php esc_html_e('Aplicar filtros', 'skinmovil-child'); ?></button>
                    <a class="sm-catalog-filters__clear" href="<?php echo esc_url($catalog_url); ?>"><?php esc_html_e('Limpiar filtros', 'skinmovil-child'); ?></a>
                </div>
            </form>
        </div>
    </section>
    <?php
}
add_action('woocommerce_before_shop_loop', 'sm_woocommerce_render_catalog_filters', 15);

function sm_woocommerce_filter_brand_tax_query($tax_query)
{
    if (is_admin() || !function_exists('is_shop') || (!is_shop() && !is_product_taxonomy())) {
        return $tax_query;
    }

    foreach (sm_woocommerce_get_catalog_brand_filters(sm_woocommerce_get_catalog_attribute_filters()) as $taxonomy => $filter) {
        $query_key = 'sm_brand_' . sanitize_key($taxonomy);
        $term_slug = sm_woocommerce_catalog_selected_term($query_key, $taxonomy);
        if ('' === $term_slug) {
            continue;
        }

        $term = get_term_by('slug', $term_slug, $taxonomy);
        if ($term && !is_wp_error($term)) {
            $tax_query[] = array(
                'taxonomy' => $taxonomy,
                'field' => 'term_id',
                'terms' => array((int) $term->term_id),
                'include_children' => false,
            );
        }
    }

    return $tax_query;
}
add_filter('woocommerce_product_query_tax_query', 'sm_woocommerce_filter_brand_tax_query', 10, 2);

function sm_woocommerce_search_products_by_sku($search, $query)
{
    global $wpdb;

    if (is_admin() || !$query->is_main_query()) {
        return $search;
    }

    $post_type = $query->get('post_type');
    $is_product_search = 'product' === $post_type
        || (is_array($post_type) && in_array('product', $post_type, true))
        || (function_exists('is_shop') && (is_shop() || is_product_taxonomy()));
    $search_term = $query->get('s');

    if (!$is_product_search || !is_string($search_term) || '' === trim($search_term) || '' === $search) {
        return $search;
    }

    $sku_pattern = '%' . $wpdb->esc_like(sanitize_text_field($search_term)) . '%';
    $sku_search = $wpdb->prepare(
        "{$wpdb->posts}.ID IN (
            SELECT sm_sku_meta.post_id
            FROM {$wpdb->postmeta} AS sm_sku_meta
            WHERE sm_sku_meta.meta_key = '_sku'
                AND sm_sku_meta.meta_value LIKE %s
        )",
        $sku_pattern
    );
    $variation_sku_search = $wpdb->prepare(
        "{$wpdb->posts}.ID IN (
            SELECT sm_variation.post_parent
            FROM {$wpdb->posts} AS sm_variation
            INNER JOIN {$wpdb->postmeta} AS sm_variation_sku
                ON sm_variation.ID = sm_variation_sku.post_id
            WHERE sm_variation.post_type = 'product_variation'
                AND sm_variation.post_status = 'publish'
                AND sm_variation.post_parent > 0
                AND sm_variation_sku.meta_key = '_sku'
                AND sm_variation_sku.meta_value LIKE %s
        )",
        $sku_pattern
    );

    return ' AND (' . substr($search, 5) . ' OR ' . $sku_search . ' OR ' . $variation_sku_search . ')';
}
add_filter('posts_search', 'sm_woocommerce_search_products_by_sku', 10, 2);

function sm_woocommerce_catalog_pagination_args($args)
{
    if (!function_exists('is_shop') || (!is_shop() && !is_product_taxonomy())) {
        return $args;
    }

    $query_args = array();
    $simple_args = array('s', 'min_price', 'max_price', 'orderby', 'rating_filter');

    foreach ($simple_args as $key) {
        if (!isset($_GET[$key]) || !is_scalar($_GET[$key])) {
            continue;
        }

        if ('s' === $key) {
            $value = sanitize_text_field(wp_unslash($_GET[$key]));
        } elseif ('orderby' === $key) {
            $value = sanitize_key(wp_unslash($_GET[$key]));
            if (!in_array($value, array('menu_order', 'popularity', 'rating', 'date', 'price', 'price-desc'), true)) {
                continue;
            }
        } elseif ('rating_filter' === $key) {
            $value = absint(wp_unslash($_GET[$key]));
        } else {
            $value = sm_woocommerce_normalize_catalog_price_filter($_GET[$key]);
            if ('' === $value) {
                continue;
            }
        }

        $query_args[$key] = $value;
    }

    if (isset($_GET['post_type'])) {
        $requested_post_type = is_scalar($_GET['post_type'])
            ? sanitize_key(wp_unslash($_GET['post_type']))
            : '';

        if ('product' === $requested_post_type) {
            $query_args['post_type'] = 'product';
        } elseif (isset($args['base']) && is_string($args['base'])) {
            $args['base'] = remove_query_arg('post_type', $args['base']);
        }
    }

    $category = sm_woocommerce_catalog_selected_term('product_cat', 'product_cat');
    if ('' !== $category) {
        $query_args['product_cat'] = $category;
    }

    $attributes = sm_woocommerce_get_catalog_attribute_filters();
    foreach ($attributes as $taxonomy => $filter) {
        $filter_key = 'filter_' . $taxonomy;
        $selected = sm_woocommerce_catalog_selected_term($filter_key, $taxonomy);
        if ('' !== $selected) {
            $query_args[$filter_key] = $selected;
            $query_type_key = 'query_type_' . $taxonomy;
            $query_type = isset($_GET[$query_type_key]) && is_scalar($_GET[$query_type_key])
                ? sanitize_key(wp_unslash($_GET[$query_type_key]))
                : 'or';
            $query_args[$query_type_key] = in_array($query_type, array('and', 'or'), true) ? $query_type : 'or';
        }
    }

    foreach (sm_woocommerce_get_catalog_brand_filters($attributes) as $taxonomy => $filter) {
        $key = 'sm_brand_' . sanitize_key($taxonomy);
        $selected = sm_woocommerce_catalog_selected_term($key, $taxonomy);
        if ('' !== $selected) {
            $query_args[$key] = $selected;
        }
    }

    if (!isset($args['add_args']) || !is_array($args['add_args'])) {
        $args['add_args'] = array();
    }
    $args['add_args'] = array_merge($args['add_args'], $query_args);

    return $args;
}
add_filter('woocommerce_pagination_args', 'sm_woocommerce_catalog_pagination_args');
