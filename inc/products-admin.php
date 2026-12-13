<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_products_admin_category_definitions()
{
    return array(
        'iphone-nuevos' => __('iPhone nuevos', 'skinmovil-child'),
        'iphone-de-exhibicion' => __('iPhone de exhibición', 'skinmovil-child'),
        'accesorios' => __('Accesorios', 'skinmovil-child'),
    );
}

function sm_products_admin_category_terms()
{
    if (!taxonomy_exists('product_cat')) {
        return new WP_Error(
            'sm_products_categories_unavailable',
            __('WooCommerce no tiene disponible la taxonomía de categorías de producto.', 'skinmovil-child')
        );
    }

    $terms = get_terms(array(
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
        'orderby' => 'name',
        'order' => 'ASC',
    ));

    if (is_wp_error($terms)) {
        return $terms;
    }

    $allowed = array();
    foreach (sm_products_admin_category_definitions() as $key => $label) {
        $matches = array();
        foreach ($terms as $term) {
            $term_name = sanitize_title(remove_accents($term->name));
            if ($key === $term->slug || $key === $term_name) {
                $matches[] = $term;
            }
        }

        if (1 === count($matches)) {
            $allowed[$key] = $matches[0];
        }
    }

    return $allowed;
}

function sm_products_admin_add_menu()
{
    global $sm_products_admin_hook;

    $sm_products_admin_hook = add_submenu_page(
        'skinmovil',
        __('Administrar mi tienda', 'skinmovil-child'),
        __('Administrar mi tienda', 'skinmovil-child'),
        'edit_products',
        'skinmovil-products',
        'sm_products_admin_render_page'
    );
}
add_action('admin_menu', 'sm_products_admin_add_menu');

function sm_products_admin_root_page()
{
    if (current_user_can('manage_options')) {
        sm_homepage_render_admin_page();
        return;
    }

    sm_products_admin_render_page();
}

function sm_products_admin_enqueue_assets($hook_suffix)
{
    global $sm_products_admin_hook;

    if ($hook_suffix !== $sm_products_admin_hook || !current_user_can('upload_files')) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script(
        'sm-homepage-admin',
        get_stylesheet_directory_uri() . '/assets/js/homepage-admin.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('admin_enqueue_scripts', 'sm_products_admin_enqueue_assets');

function sm_products_admin_redirect($notice, $product_id = 0)
{
    $args = array(
        'page' => 'skinmovil-products',
        'sm_notice' => sanitize_key($notice),
    );

    if ($product_id) {
        $args['product_id'] = absint($product_id);
    }

    wp_safe_redirect(add_query_arg($args, admin_url('admin.php')));
    exit;
}

function sm_products_admin_notice()
{
    $notice = isset($_GET['sm_notice']) && is_scalar($_GET['sm_notice'])
        ? sanitize_key(wp_unslash($_GET['sm_notice']))
        : '';
    $messages = array(
        'saved' => array('success', __('Producto guardado.', 'skinmovil-child')),
        'retired' => array('success', __('Producto retirado. Puedes recuperarlo desde WooCommerce > Productos > Papelera.', 'skinmovil-child')),
        'categories_missing' => array('error', __('No hay categorías de producto disponibles en WooCommerce. Crea o revisa las categorías antes de guardar.', 'skinmovil-child')),
        'categories_error' => array('error', __('No se pudieron cargar las categorías de WooCommerce.', 'skinmovil-child')),
        'invalid_product' => array('error', __('No se encontró el producto solicitado.', 'skinmovil-child')),
        'forbidden' => array('error', __('No tienes permiso para realizar esta acción.', 'skinmovil-child')),
        'invalid_name' => array('error', __('Escribe el nombre del producto.', 'skinmovil-child')),
        'invalid_price' => array('error', __('Escribe un precio válido, igual o mayor que cero.', 'skinmovil-child')),
        'invalid_image' => array('error', __('Selecciona una imagen válida de la Biblioteca de medios.', 'skinmovil-child')),
        'invalid_category' => array('error', __('Selecciona una de las categorías disponibles.', 'skinmovil-child')),
        'invalid_quantity' => array('error', __('La cantidad debe ser un número entero igual o mayor que cero, o dejarse vacía.', 'skinmovil-child')),
        'invalid_availability' => array('error', __('Selecciona una disponibilidad válida.', 'skinmovil-child')),
        'invalid_status' => array('error', __('Selecciona un estado de publicación válido.', 'skinmovil-child')),
        'publish_forbidden' => array('error', __('Tu cuenta no tiene permiso para publicar productos.', 'skinmovil-child')),
        'save_failed' => array('error', __('WooCommerce no pudo guardar el producto. Revisa los datos e inténtalo de nuevo.', 'skinmovil-child')),
        'retire_failed' => array('error', __('WooCommerce no pudo retirar el producto.', 'skinmovil-child')),
    );

    if (!isset($messages[$notice])) {
        return;
    }

    $message = $messages[$notice];
    printf(
        '<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
        esc_attr($message[0]),
        esc_html($message[1])
    );
}

function sm_products_admin_status_options($product = null)
{
    $options = array(
        'publish' => __('Publicado', 'skinmovil-child'),
        'draft' => __('Borrador', 'skinmovil-child'),
        'pending' => __('Pendiente de revisión', 'skinmovil-child'),
        'private' => __('Privado', 'skinmovil-child'),
    );

    if ($product instanceof WC_Product && !isset($options[$product->get_status()])) {
        $status = $product->get_status();
        $status_object = get_post_status_object($status);
        $options[$status] = $status_object
            ? $status_object->label
            : $status;
    }

    return $options;
}

function sm_products_admin_render_list()
{
    $page = isset($_GET['paged']) && is_scalar($_GET['paged'])
        ? max(1, absint(wp_unslash($_GET['paged'])))
        : 1;
    $post_statuses = get_post_statuses();
    $products_page = wc_get_products(array(
        'status' => array_keys($post_statuses),
        'limit' => 20,
        'page' => $page,
        'paginate' => true,
        'orderby' => 'date',
        'order' => 'DESC',
        'return' => 'objects',
    ));

    if (is_wp_error($products_page)
        || !is_object($products_page)
        || !isset($products_page->products, $products_page->max_num_pages)
        || !is_array($products_page->products)) {
        echo '<div class="notice notice-error"><p>';
        esc_html_e('No se pudo cargar la lista de productos de WooCommerce.', 'skinmovil-child');
        echo '</p></div>';
        return;
    }

    $status_options = sm_products_admin_status_options();
    $stock_status_options = wc_get_product_stock_status_options();
    ?>
    <p>
        <a class="button button-primary" href="<?php echo esc_url(admin_url('admin.php?page=skinmovil-products&sm_action=add')); ?>">
            <?php esc_html_e('Agregar producto', 'skinmovil-child'); ?>
        </a>
    </p>
    <?php if (!$products_page->products) : ?>
        <p><?php esc_html_e('Todavía no hay productos para mostrar.', 'skinmovil-child'); ?></p>
    <?php else : ?>
        <table class="widefat striped">
            <thead>
                <tr>
                    <th scope="col"><?php esc_html_e('Fotografía', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Producto', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Precio de venta', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Inventario', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Estado', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Destacado', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Acciones', 'skinmovil-child'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products_page->products as $product) : ?>
                    <?php if (!($product instanceof WC_Product)) : ?>
                        <?php continue; ?>
                    <?php endif; ?>
                    <?php
                    $product_status = $product->get_status();
                    $status_label = isset($status_options[$product_status])
                        ? $status_options[$product_status]
                        : $product_status;
                    $product_stock_status = $product->get_stock_status();
                    $stock_label = $product->managing_stock()
                        ? sprintf(
                            __('Controlado: %s unidades', 'skinmovil-child'),
                            (string) $product->get_stock_quantity()
                        )
                        : (isset($stock_status_options[$product_stock_status])
                            ? $stock_status_options[$product_stock_status]
                            : $product_stock_status);
                    $product_categories = wp_get_post_terms(
                        $product->get_id(),
                        'product_cat',
                        array('fields' => 'names')
                    );
                    $category_names = is_wp_error($product_categories)
                        ? array()
                        : $product_categories;
                    $price_html = $product->get_price_html();
                    ?>
                    <tr>
                        <td style="width: 72px; text-align: center; vertical-align: middle;">
                            <?php
                            echo $product->get_image(
                                'thumbnail',
                                array(
                                    'class' => 'sm-products-admin-thumbnail',
                                    'alt' => sprintf(
                                        __('Fotografía de %s', 'skinmovil-child'),
                                        $product->get_name()
                                    ),
                                    'style' => 'width:60px;height:60px;object-fit:cover;object-position:center;display:block;margin:0 auto;',
                                )
                            );
                            ?>
                        </td>
                        <td>
                            <strong><?php echo esc_html($product->get_name()); ?></strong>
                            <br><span><?php echo esc_html(implode(', ', $category_names)); ?></span>
                        </td>
                        <td><?php echo '' !== $price_html ? wp_kses_post($price_html) : '&mdash;'; ?></td>
                        <td><?php echo esc_html($stock_label); ?></td>
                        <td><?php echo esc_html($status_label); ?></td>
                        <td><?php echo $product->is_featured() ? esc_html__('Sí', 'skinmovil-child') : esc_html__('No', 'skinmovil-child'); ?></td>
                        <td>
                            <?php if (current_user_can('edit_post', $product->get_id())) : ?>
                                <a class="button button-small" href="<?php echo esc_url(add_query_arg(array('page' => 'skinmovil-products', 'product_id' => $product->get_id()), admin_url('admin.php'))); ?>">
                                    <?php esc_html_e('Editar', 'skinmovil-child'); ?>
                                </a>
                            <?php else : ?>
                                <span aria-label="<?php esc_attr_e('Sin permiso para editar', 'skinmovil-child'); ?>">—</span>
                            <?php endif; ?>
                            <?php if (current_user_can('delete_post', $product->get_id())) : ?>
                                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                    <input type="hidden" name="action" value="sm_products_retire">
                                    <input type="hidden" name="product_id" value="<?php echo esc_attr((string) $product->get_id()); ?>">
                                    <?php wp_nonce_field('sm_products_retire_' . $product->get_id(), 'sm_products_retire_nonce'); ?>
                                    <button type="submit" class="button button-small"><?php esc_html_e('Retirar de la tienda', 'skinmovil-child'); ?></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if ((int) $products_page->max_num_pages > 1) : ?>
            <div class="tablenav">
                <div class="tablenav-pages">
                    <?php
                    echo wp_kses_post(paginate_links(array(
                        'base' => add_query_arg(array('page' => 'skinmovil-products', 'paged' => '%#%'), admin_url('admin.php')),
                        'format' => '',
                        'current' => $page,
                        'total' => (int) $products_page->max_num_pages,
                        'type' => 'list',
                    )));
                    ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    <?php
}

function sm_products_admin_render_form($product = null)
{
    $is_editing = $product instanceof WC_Product;
    $product_id = $is_editing ? $product->get_id() : 0;
    $categories = sm_products_admin_category_terms();
    $category_definitions = sm_products_admin_category_definitions();
    $category_error = is_wp_error($categories);
    $image_id = $is_editing ? $product->get_image_id() : 0;
    $image_preview = $image_id && wp_attachment_is_image($image_id)
        ? wp_get_attachment_image($image_id, 'medium', false, array('class' => 'sm-homepage-image-preview'))
        : '';
    $stock_quantity = $is_editing && $product->managing_stock()
        ? $product->get_stock_quantity()
        : '';
    $stock_status = $is_editing ? $product->get_stock_status() : 'instock';
    $status = $is_editing ? $product->get_status() : 'draft';
    ?>
    <p><a href="<?php echo esc_url(admin_url('admin.php?page=skinmovil-products')); ?>"><?php esc_html_e('← Volver a mis productos', 'skinmovil-child'); ?></a></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="sm_products_save">
        <input type="hidden" name="product_id" value="<?php echo esc_attr((string) $product_id); ?>">
        <?php wp_nonce_field('sm_products_save', 'sm_products_nonce'); ?>
        <table class="form-table" role="presentation">
            <tbody>
                <tr>
                    <th scope="row"><label for="sm-product-name"><?php esc_html_e('Nombre del producto', 'skinmovil-child'); ?></label></th>
                    <td><input class="regular-text" type="text" id="sm-product-name" name="product_name" value="<?php echo esc_attr($is_editing ? $product->get_name() : ''); ?>" required></td>
                </tr>
                <tr>
                    <th scope="row"><label for="sm-product-description"><?php esc_html_e('Descripción', 'skinmovil-child'); ?></label></th>
                    <td><textarea class="large-text" rows="6" id="sm-product-description" name="product_description"><?php echo esc_textarea($is_editing ? $product->get_description() : ''); ?></textarea><p class="description"><?php esc_html_e('Cuenta brevemente qué hace especial este producto.', 'skinmovil-child'); ?></p></td>
                </tr>
                <tr>
                    <th scope="row"><label for="sm-product-price"><?php esc_html_e('Precio de venta', 'skinmovil-child'); ?></label></th>
                    <td><input class="regular-text" type="number" min="0" step="any" id="sm-product-price" name="regular_price" value="<?php echo esc_attr($is_editing ? $product->get_regular_price() : ''); ?>"><p class="description"><?php esc_html_e('Escribe el precio normal del producto. WooCommerce mostrará la moneda configurada en la tienda.', 'skinmovil-child'); ?></p></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Foto del producto', 'skinmovil-child'); ?></th>
                    <td>
                        <?php if (current_user_can('upload_files')) : ?>
                            <div class="sm-homepage-media-control">
                                <input type="hidden" id="sm-product-image-id" name="image_id" value="<?php echo esc_attr((string) $image_id); ?>">
                                <div class="sm-homepage-media-preview"><?php echo wp_kses_post($image_preview); ?></div>
                                <button type="button" class="button sm-homepage-select-image" data-target="sm-product-image-id"><?php esc_html_e('Elegir foto', 'skinmovil-child'); ?></button>
                                <button type="button" class="button sm-homepage-clear-image" data-target="sm-product-image-id"><?php esc_html_e('Quitar foto', 'skinmovil-child'); ?></button>
                                <p class="description"><?php esc_html_e('Elige una imagen de la Biblioteca de medios de WordPress.', 'skinmovil-child'); ?></p>
                            </div>
                        <?php else : ?>
                            <input type="hidden" name="image_id" value="<?php echo esc_attr((string) $image_id); ?>">
                            <?php echo wp_kses_post($image_preview); ?>
                            <p class="description"><?php esc_html_e('Tu cuenta no tiene permiso para cambiar la foto.', 'skinmovil-child'); ?></p>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sm-product-category"><?php esc_html_e('¿A qué categoría pertenece?', 'skinmovil-child'); ?></label></th>
                    <td>
                        <?php if ($category_error) : ?>
                            <p class="notice notice-error inline"><?php esc_html_e('No se pudieron cargar las categorías de WooCommerce.', 'skinmovil-child'); ?></p>
                        <?php else : ?>
                            <?php
                            $selected_category = '';
                            if ($is_editing) {
                                foreach ($categories as $key => $term) {
                                    if (in_array((int) $term->term_id, $product->get_category_ids(), true)) {
                                        $selected_category = $key;
                                        break;
                                    }
                                }
                            }
                            ?>
                            <select id="sm-product-category" name="category" required>
                                <option value=""><?php esc_html_e('Selecciona la categoría del producto', 'skinmovil-child'); ?></option>
                                <?php foreach ($category_definitions as $key => $label) : ?>
                                    <?php if (isset($categories[$key])) : ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected($selected_category, $key); ?>><?php echo esc_html($label); ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                            <p class="description"><?php esc_html_e('Elige la categoría que mejor describe el producto.', 'skinmovil-child'); ?></p>
                            <?php
                            $missing_categories = array_diff_key($category_definitions, $categories);
                            if ($missing_categories) :
                                ?>
                                <p class="description"><?php esc_html_e('Algunas categorías solicitadas no existen o son ambiguas. Créelas o revíselas en Productos > Categorías de WooCommerce antes de usarlas:', 'skinmovil-child'); ?> <?php echo esc_html(implode(', ', $missing_categories)); ?></p>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sm-product-quantity"><?php esc_html_e('¿Cuántas unidades tienes?', 'skinmovil-child'); ?></label></th>
                    <td><input class="small-text" type="number" min="0" step="1" id="sm-product-quantity" name="stock_quantity" value="<?php echo esc_attr((string) $stock_quantity); ?>"><p class="description"><?php esc_html_e('Si escribes una cantidad, WooCommerce controlará las existencias automáticamente. Déjalo vacío para elegir la disponibilidad manualmente.', 'skinmovil-child'); ?></p></td>
                </tr>
                <tr>
                    <th scope="row"><label for="sm-product-stock-status"><?php esc_html_e('Disponibilidad del producto', 'skinmovil-child'); ?></label></th>
                    <td>
                        <select id="sm-product-stock-status" name="stock_status">
                            <option value="instock" <?php selected($stock_status, 'instock'); ?>><?php esc_html_e('Disponible', 'skinmovil-child'); ?></option>
                            <option value="outofstock" <?php selected($stock_status, 'outofstock'); ?>><?php esc_html_e('Agotado', 'skinmovil-child'); ?></option>
                            <option value="onbackorder" <?php selected($stock_status, 'onbackorder'); ?>><?php esc_html_e('Bajo pedido', 'skinmovil-child'); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e('Si indicas una cantidad arriba, WooCommerce ajustará la disponibilidad según las existencias.', 'skinmovil-child'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Producto destacado', 'skinmovil-child'); ?></th>
                    <td><label><input type="checkbox" name="featured" value="1" <?php checked($is_editing && $product->is_featured()); ?>> <?php esc_html_e('Mostrar como destacado en la tienda', 'skinmovil-child'); ?></label></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('¿Qué quieres hacer?', 'skinmovil-child'); ?></th>
                    <td>
                        <button type="submit" class="button" name="product_status" value="draft"><?php esc_html_e('Guardar como borrador', 'skinmovil-child'); ?></button>
                        <?php if (current_user_can('publish_products') || 'publish' === $status) : ?>
                            <button type="submit" class="button button-primary" name="product_status" value="publish"><?php esc_html_e('Publicar producto', 'skinmovil-child'); ?></button>
                        <?php else : ?>
                            <p class="description"><?php esc_html_e('Tu cuenta no tiene permiso para publicar productos. Puedes guardarlo como borrador.', 'skinmovil-child'); ?></p>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>

    <?php if ($is_editing && current_user_can('delete_post', $product_id)) : ?>
        <hr>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="sm_products_retire">
            <input type="hidden" name="product_id" value="<?php echo esc_attr((string) $product_id); ?>">
            <?php wp_nonce_field('sm_products_retire_' . $product_id, 'sm_products_retire_nonce'); ?>
            <p><?php esc_html_e('Retirar mueve el producto a la papelera de WooCommerce; no lo elimina permanentemente.', 'skinmovil-child'); ?></p>
            <?php submit_button(__('Retirar de la tienda', 'skinmovil-child'), 'delete'); ?>
        </form>
    <?php endif; ?>
    <?php
}

function sm_products_admin_render_page()
{
    if (!current_user_can('edit_products')) {
        wp_die(esc_html__('No tienes permiso para administrar productos.', 'skinmovil-child'));
    }

    if (!function_exists('wc_get_products') || !class_exists('WC_Product_Simple')) {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Administrar mi tienda', 'skinmovil-child'); ?></h1>
            <div class="notice notice-error"><p><?php esc_html_e('WooCommerce debe estar activo para administrar productos.', 'skinmovil-child'); ?></p></div>
        </div>
        <?php
        return;
    }

    $product_id = isset($_GET['product_id']) && is_scalar($_GET['product_id'])
        ? absint(wp_unslash($_GET['product_id']))
        : 0;
    $is_adding = isset($_GET['sm_action']) && is_scalar($_GET['sm_action'])
        && 'add' === sanitize_key(wp_unslash($_GET['sm_action']));
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Administrar mi tienda', 'skinmovil-child'); ?></h1>
        <?php sm_products_admin_notice(); ?>
        <?php
        if ($product_id || $is_adding) {
            $product = $product_id ? wc_get_product($product_id) : null;
            if ($product_id && !($product instanceof WC_Product)) {
                echo '<div class="notice notice-error"><p>';
                esc_html_e('No se encontró el producto solicitado.', 'skinmovil-child');
                echo '</p></div>';
                sm_products_admin_render_list();
            } elseif ($product_id && !current_user_can('edit_post', $product_id)) {
                wp_die(esc_html__('No tienes permiso para editar este producto.', 'skinmovil-child'));
            } elseif (!current_user_can('assign_product_terms')) {
                wp_die(esc_html__('Tu cuenta necesita permiso para asignar categorías de producto.', 'skinmovil-child'));
            } elseif ($product_id && !$product->is_type('simple')) {
                echo '<div class="notice notice-info"><p>';
                esc_html_e('Este producto tiene variaciones u opciones avanzadas. Para modificarlo sin perder su configuración, usa el editor nativo de WooCommerce.', 'skinmovil-child');
                echo '</p><p><a class="button" href="' . esc_url(get_edit_post_link($product_id)) . '">';
                esc_html_e('Abrir editor de WooCommerce', 'skinmovil-child');
                echo '</a></p></div>';
            } else {
                echo '<h2>' . esc_html($product_id ? __('Editar producto', 'skinmovil-child') : __('Agregar producto', 'skinmovil-child')) . '</h2>';
                sm_products_admin_render_form($product);
            }
        } else {
            echo '<p>' . esc_html__('Consulta tus productos o agrega uno nuevo. Los cambios se guardan en WooCommerce.', 'skinmovil-child') . '</p>';
            sm_products_admin_render_list();
        }
        ?>
    </div>
    <?php
}

function sm_products_admin_save_product()
{
    if (!function_exists('wc_get_product') || !class_exists('WC_Product_Simple')) {
        wp_die(esc_html__('WooCommerce debe estar activo para guardar productos.', 'skinmovil-child'));
    }
    if (!current_user_can('edit_products')) {
        wp_die(esc_html__('No tienes permiso para guardar productos.', 'skinmovil-child'));
    }
    check_admin_referer('sm_products_save', 'sm_products_nonce');

    $raw_product_id = isset($_POST['product_id']) && is_scalar($_POST['product_id'])
        ? (string) wp_unslash($_POST['product_id'])
        : '';
    if (!preg_match('/^\d+$/', $raw_product_id)) {
        sm_products_admin_redirect('invalid_product');
    }
    $product_id = (int) $raw_product_id;
    if ($product_id) {
        $product = wc_get_product($product_id);
        if (!($product instanceof WC_Product)) {
            sm_products_admin_redirect('invalid_product');
        }
        if (!current_user_can('edit_post', $product_id)) {
            sm_products_admin_redirect('forbidden');
        }
        if (!$product->is_type('simple')) {
            wp_die(esc_html__('Este tipo de producto debe editarse desde el editor nativo de WooCommerce.', 'skinmovil-child'));
        }
    } else {
        $product = new WC_Product_Simple();
    }

    $raw_name = isset($_POST['product_name']) && is_scalar($_POST['product_name'])
        ? wp_unslash($_POST['product_name'])
        : '';
    $name = trim(sanitize_text_field($raw_name));
    if ('' === $name) {
        sm_products_admin_redirect('invalid_name', $product_id);
    }

    $raw_description = isset($_POST['product_description']) && is_scalar($_POST['product_description'])
        ? wp_unslash($_POST['product_description'])
        : '';
    $description = wp_kses_post($raw_description);

    $raw_price = isset($_POST['regular_price']) && is_scalar($_POST['regular_price'])
        ? trim((string) wp_unslash($_POST['regular_price']))
        : '';
    if ('' !== $raw_price
        && (!is_numeric($raw_price) || !is_finite((float) $raw_price) || (float) $raw_price < 0)) {
        sm_products_admin_redirect('invalid_price', $product_id);
    }
    $price = '' === $raw_price ? '' : wc_format_decimal($raw_price);

    $raw_image_id = isset($_POST['image_id']) && is_scalar($_POST['image_id'])
        ? (string) wp_unslash($_POST['image_id'])
        : '';
    if (!preg_match('/^\d+$/', $raw_image_id)) {
        sm_products_admin_redirect('invalid_image', $product_id);
    }
    $image_id = (int) $raw_image_id;
    if ($image_id && !wp_attachment_is_image($image_id)) {
        sm_products_admin_redirect('invalid_image', $product_id);
    }
    if ($image_id !== $product->get_image_id() && !current_user_can('upload_files')) {
        wp_die(esc_html__('No tienes permiso para cambiar fotografías.', 'skinmovil-child'));
    }

    $category_key = isset($_POST['category']) && is_scalar($_POST['category'])
        ? sanitize_key(wp_unslash($_POST['category']))
        : '';
    $categories = sm_products_admin_category_terms();
    if (is_wp_error($categories)) {
        sm_products_admin_redirect('categories_error', $product_id);
    }
    if (!$categories) {
        sm_products_admin_redirect('categories_missing', $product_id);
    }
    if (!isset($categories[$category_key])) {
        sm_products_admin_redirect('invalid_category', $product_id);
    }
    if (!current_user_can('assign_product_terms')) {
        wp_die(esc_html__('Tu cuenta no tiene permiso para asignar categorías de producto.', 'skinmovil-child'));
    }

    $raw_quantity = isset($_POST['stock_quantity']) && is_scalar($_POST['stock_quantity'])
        ? trim((string) wp_unslash($_POST['stock_quantity']))
        : '';
    $quantity = null;
    if ('' !== $raw_quantity) {
        if (!preg_match('/^\d+$/', $raw_quantity)) {
            sm_products_admin_redirect('invalid_quantity', $product_id);
        }
        $quantity = filter_var($raw_quantity, FILTER_VALIDATE_INT, array(
            'options' => array('min_range' => 0),
        ));
        if (false === $quantity) {
            sm_products_admin_redirect('invalid_quantity', $product_id);
        }
    }

    $stock_status = isset($_POST['stock_status']) && is_scalar($_POST['stock_status'])
        ? sanitize_key(wp_unslash($_POST['stock_status']))
        : '';
    if (!in_array($stock_status, array('', 'instock', 'outofstock', 'onbackorder'), true)) {
        sm_products_admin_redirect('invalid_availability', $product_id);
    }
    if (null === $quantity && '' === $stock_status) {
        sm_products_admin_redirect('invalid_availability', $product_id);
    }
    if (null !== $quantity && '' === $stock_status) {
        $stock_status = $quantity > 0 ? 'instock' : 'outofstock';
    }

    $status_options = sm_products_admin_status_options($product);
    $status = isset($_POST['product_status']) && is_scalar($_POST['product_status'])
        ? sanitize_key(wp_unslash($_POST['product_status']))
        : ($product_id ? $product->get_status() : 'draft');
    if (!isset($status_options[$status])) {
        sm_products_admin_redirect('invalid_status', $product_id);
    }
    if ('publish' === $status
        && (!$product_id || 'publish' !== $product->get_status())
        && !current_user_can('publish_products')) {
        sm_products_admin_redirect('publish_forbidden', $product_id);
    }

    try {
        $product->set_name($name);
        $product->set_description($description);
        $product->set_regular_price($price);
        $product->set_image_id($image_id);
        $product->set_category_ids(array((int) $categories[$category_key]->term_id));
        $is_featured = isset($_POST['featured']) && is_scalar($_POST['featured'])
            && '1' === (string) wp_unslash($_POST['featured']);
        $product->set_featured($is_featured);
        $product->set_catalog_visibility('visible');
        $product->set_status($status);

        if (null === $quantity) {
            $product->set_manage_stock(false);
            $product->set_stock_status($stock_status);
            $product->set_backorders('onbackorder' === $stock_status ? 'yes' : 'no');
        } else {
            $product->set_manage_stock(true);
            $product->set_stock_quantity($quantity);
            $product->set_backorders('onbackorder' === $stock_status ? 'yes' : 'no');
            if ($quantity > 0) {
                $product->set_stock_status('instock');
            } else {
                $product->set_stock_status('onbackorder' === $stock_status ? 'onbackorder' : 'outofstock');
            }
        }

        $saved_product_id = $product->save();
    } catch (WC_Data_Exception $exception) {
        wp_die(
            esc_html($exception->getMessage()),
            esc_html__('No se pudo guardar el producto', 'skinmovil-child'),
            array('response' => 400)
        );
    }

    if (!$saved_product_id) {
        sm_products_admin_redirect('save_failed', $product_id);
    }

    sm_products_admin_redirect('saved', $saved_product_id);
}
add_action('admin_post_sm_products_save', 'sm_products_admin_save_product');

function sm_products_admin_retire_product()
{
    if (!function_exists('wc_get_product')) {
        wp_die(esc_html__('WooCommerce debe estar activo para retirar productos.', 'skinmovil-child'));
    }
    $raw_product_id = isset($_POST['product_id']) && is_scalar($_POST['product_id'])
        ? (string) wp_unslash($_POST['product_id'])
        : '';
    if (!preg_match('/^[1-9]\d*$/', $raw_product_id)) {
        sm_products_admin_redirect('invalid_product');
    }
    $product_id = (int) $raw_product_id;
    if (!current_user_can('delete_post', $product_id)) {
        wp_die(esc_html__('No tienes permiso para retirar este producto.', 'skinmovil-child'));
    }
    check_admin_referer('sm_products_retire_' . $product_id, 'sm_products_retire_nonce');

    $product = wc_get_product($product_id);
    if (!($product instanceof WC_Product)) {
        sm_products_admin_redirect('invalid_product');
    }

    try {
        $retired = $product->delete(false);
    } catch (WC_Data_Exception $exception) {
        wp_die(
            esc_html($exception->getMessage()),
            esc_html__('No se pudo retirar el producto', 'skinmovil-child'),
            array('response' => 400)
        );
    }

    if (!$retired) {
        sm_products_admin_redirect('retire_failed');
    }

    sm_products_admin_redirect('retired');
}
add_action('admin_post_sm_products_retire', 'sm_products_admin_retire_product');
