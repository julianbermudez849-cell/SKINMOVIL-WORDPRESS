<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_orders_admin_managed_statuses()
{
    return array(
        'pending' => __('Pendiente de pago', 'skinmovil-child'),
        'on-hold' => __('En espera', 'skinmovil-child'),
        'processing' => __('Procesando', 'skinmovil-child'),
        'completed' => __('Completado', 'skinmovil-child'),
        'cancelled' => __('Cancelado', 'skinmovil-child'),
        'failed' => __('Fallido', 'skinmovil-child'),
    );
}

function sm_orders_admin_status_labels()
{
    $labels = array(
        'pending' => __('Pendiente de pago', 'skinmovil-child'),
        'on-hold' => __('En espera', 'skinmovil-child'),
        'processing' => __('Procesando', 'skinmovil-child'),
        'completed' => __('Completado', 'skinmovil-child'),
        'cancelled' => __('Cancelado', 'skinmovil-child'),
        'refunded' => __('Reembolsado', 'skinmovil-child'),
        'failed' => __('Fallido', 'skinmovil-child'),
        'checkout-draft' => __('Borrador de pago', 'skinmovil-child'),
    );
    $registered_statuses = wc_get_order_statuses();
    $registered_labels = array();

    foreach ($registered_statuses as $status_key => $label) {
        $status = substr($status_key, 3);
        $registered_labels[$status] = isset($labels[$status])
            ? $labels[$status]
            : $label;
    }

    return $registered_labels;
}

function sm_orders_admin_user_can_manage()
{
    return current_user_can('manage_woocommerce')
        || current_user_can('edit_shop_orders');
}

function sm_orders_admin_add_menu()
{
    add_submenu_page(
        'skinmovil',
        __('Mis pedidos', 'skinmovil-child'),
        __('Mis pedidos', 'skinmovil-child'),
        'edit_shop_orders',
        'skinmovil-orders',
        'sm_orders_admin_render_page'
    );
}
add_action('admin_menu', 'sm_orders_admin_add_menu');

function sm_orders_admin_url($args = array())
{
    return add_query_arg(
        array_merge(array('page' => 'skinmovil-orders'), $args),
        admin_url('admin.php')
    );
}

function sm_orders_admin_notice()
{
    $notice = isset($_GET['sm_orders_notice']) && is_scalar($_GET['sm_orders_notice'])
        ? sanitize_key(wp_unslash($_GET['sm_orders_notice']))
        : '';

    if ('updated' === $notice) {
        echo '<div class="notice notice-success is-dismissible"><p>';
        esc_html_e('El estado del pedido se actualizó correctamente.', 'skinmovil-child');
        echo '</p></div>';
    }
}

function sm_orders_admin_order_list($search, $status_filter, $page)
{
    $query = array(
        'limit' => 20,
        'paged' => $page,
        'paginate' => true,
        'orderby' => 'date',
        'order' => 'DESC',
        'status' => array_keys(wc_get_order_statuses()),
        'return' => 'objects',
    );

    if ('' !== $search) {
        $search_query = $search;
        if (preg_match('/^\s*#?\s*(\d+)\s*$/', $search, $matches)) {
            $search_query = (string) absint($matches[1]);
        }
        $query['s'] = $search_query;
        $query['search_filter'] = 'customers';
    }

    if ('all' !== $status_filter) {
        $query['status'] = array('wc-' . $status_filter);
    }

    $orders_page = wc_get_orders($query);
    if (is_wp_error($orders_page)
        || !is_object($orders_page)
        || !isset($orders_page->orders, $orders_page->max_num_pages)
        || !is_array($orders_page->orders)) {
        echo '<div class="notice notice-error"><p>';
        esc_html_e('No se pudieron cargar los pedidos de WooCommerce.', 'skinmovil-child');
        echo '</p></div>';
        return;
    }

    $status_labels = sm_orders_admin_status_labels();
    ?>
    <form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>" class="sm-orders-admin-filters">
        <input type="hidden" name="page" value="skinmovil-orders">
        <p class="search-box">
            <label class="screen-reader-text" for="sm-orders-search"><?php esc_html_e('Buscar pedidos', 'skinmovil-child'); ?></label>
            <input type="search" id="sm-orders-search" name="sm_orders_search" value="<?php echo esc_attr($search); ?>" placeholder="<?php esc_attr_e('Número o nombre del cliente', 'skinmovil-child'); ?>">
        </p>
        <label for="sm-orders-status"><?php esc_html_e('Estado', 'skinmovil-child'); ?></label>
        <select id="sm-orders-status" name="sm_orders_status">
            <option value="all" <?php selected($status_filter, 'all'); ?>><?php esc_html_e('Todos los estados', 'skinmovil-child'); ?></option>
            <?php foreach ($status_labels as $status => $label) : ?>
                <option value="<?php echo esc_attr($status); ?>" <?php selected($status_filter, $status); ?>><?php echo esc_html($label); ?></option>
            <?php endforeach; ?>
        </select>
        <?php submit_button(__('Buscar pedidos', 'skinmovil-child'), 'secondary', 'submit', false); ?>
        <?php if ('' !== $search || 'all' !== $status_filter) : ?>
            <a class="button" href="<?php echo esc_url(sm_orders_admin_url()); ?>"><?php esc_html_e('Limpiar filtros', 'skinmovil-child'); ?></a>
        <?php endif; ?>
    </form>

    <?php if (!$orders_page->orders) : ?>
        <p><?php esc_html_e('No se encontraron pedidos con esos criterios.', 'skinmovil-child'); ?></p>
    <?php else : ?>
        <table class="widefat striped">
            <thead>
                <tr>
                    <th scope="col"><?php esc_html_e('Pedido', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Fecha', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Cliente', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Total', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Método de pago', 'skinmovil-child'); ?></th>
                    <th scope="col"><?php esc_html_e('Estado', 'skinmovil-child'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders_page->orders as $order) : ?>
                    <?php if (!($order instanceof WC_Order)) : ?>
                        <?php continue; ?>
                    <?php endif; ?>
                    <?php
                    $date_created = $order->get_date_created();
                    $date_label = $date_created
                        ? wc_format_datetime($date_created, wc_date_format() . ' ' . wc_time_format())
                        : '—';
                    $customer_name = trim($order->get_formatted_billing_full_name());
                    if ('' === $customer_name) {
                        $customer_name = __('Cliente invitado', 'skinmovil-child');
                    }
                    $detail_url = sm_orders_admin_url(array(
                        'order_id' => $order->get_id(),
                        'sm_orders_search' => $search,
                        'sm_orders_status' => $status_filter,
                        'paged' => $page,
                    ));
                    $status = $order->get_status();
                    $status_label = isset($status_labels[$status])
                        ? $status_labels[$status]
                        : $status;
                    ?>
                    <tr>
                        <td>
                            <a href="<?php echo esc_url($detail_url); ?>">
                                <strong><?php echo esc_html(sprintf(__('Pedido #%s', 'skinmovil-child'), $order->get_order_number())); ?></strong>
                            </a>
                        </td>
                        <td><?php echo esc_html($date_label); ?></td>
                        <td>
                            <?php echo esc_html($customer_name); ?>
                            <?php if ($order->get_billing_email()) : ?>
                                <br><span><?php echo esc_html($order->get_billing_email()); ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo wp_kses_post($order->get_formatted_order_total()); ?></td>
                        <td><?php echo esc_html($order->get_payment_method_title() ?: '—'); ?></td>
                        <td><?php echo esc_html($status_label); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ((int) $orders_page->max_num_pages > 1) : ?>
            <div class="tablenav">
                <div class="tablenav-pages">
                    <?php
                    echo wp_kses_post(paginate_links(array(
                        'base' => sm_orders_admin_url(array(
                            'sm_orders_search' => $search,
                            'sm_orders_status' => $status_filter,
                            'paged' => '%#%',
                        )),
                        'format' => '',
                        'current' => $page,
                        'total' => (int) $orders_page->max_num_pages,
                        'type' => 'list',
                    )));
                    ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    <?php
}

function sm_orders_admin_render_order($order, $search, $status_filter, $page)
{
    $managed_statuses = sm_orders_admin_managed_statuses();
    $status_labels = sm_orders_admin_status_labels();
    $status = $order->get_status();
    $customer_name = trim($order->get_formatted_billing_full_name());
    if ('' === $customer_name) {
        $customer_name = __('Cliente invitado', 'skinmovil-child');
    }
    $shipping_address = $order->get_formatted_shipping_address();
    $back_url = sm_orders_admin_url(array(
        'sm_orders_search' => $search,
        'sm_orders_status' => $status_filter,
        'paged' => $page,
    ));
    ?>
    <p><a class="button" href="<?php echo esc_url($back_url); ?>"><?php esc_html_e('Volver a mis pedidos', 'skinmovil-child'); ?></a></p>
    <?php sm_orders_admin_notice(); ?>
    <h2><?php echo esc_html(sprintf(__('Pedido #%s', 'skinmovil-child'), $order->get_order_number())); ?></h2>
    <p><strong><?php esc_html_e('Estado actual:', 'skinmovil-child'); ?></strong>
        <?php echo esc_html(isset($status_labels[$status]) ? $status_labels[$status] : $status); ?>
    </p>

    <h3><?php esc_html_e('Productos del pedido', 'skinmovil-child'); ?></h3>
    <table class="widefat striped">
        <thead>
            <tr>
                <th scope="col"><?php esc_html_e('Producto', 'skinmovil-child'); ?></th>
                <th scope="col"><?php esc_html_e('Cantidad', 'skinmovil-child'); ?></th>
                <th scope="col"><?php esc_html_e('Importe', 'skinmovil-child'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order->get_items('line_item') as $item) : ?>
                <?php if (!($item instanceof WC_Order_Item_Product)) : ?>
                    <?php continue; ?>
                <?php endif; ?>
                <tr>
                    <td><?php echo esc_html($item->get_name()); ?></td>
                    <td><?php echo esc_html((string) $item->get_quantity()); ?></td>
                    <td><?php echo wp_kses_post($order->get_formatted_line_subtotal($item)); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3><?php esc_html_e('Datos del comprador', 'skinmovil-child'); ?></h3>
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <th scope="row"><?php esc_html_e('Nombre', 'skinmovil-child'); ?></th>
                <td><?php echo esc_html($customer_name); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e('Correo electrónico', 'skinmovil-child'); ?></th>
                <td><?php echo esc_html($order->get_billing_email() ?: '—'); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e('Teléfono', 'skinmovil-child'); ?></th>
                <td><?php echo esc_html($order->get_billing_phone() ?: '—'); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e('Dirección de entrega', 'skinmovil-child'); ?></th>
                <td>
                    <?php if ($shipping_address) : ?>
                        <?php echo wp_kses_post($shipping_address); ?>
                    <?php else : ?>
                        <?php esc_html_e('No se indicó una dirección de entrega.', 'skinmovil-child'); ?>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e('Método de pago', 'skinmovil-child'); ?></th>
                <td><?php echo esc_html($order->get_payment_method_title() ?: '—'); ?></td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e('Total del pedido', 'skinmovil-child'); ?></th>
                <td><?php echo wp_kses_post($order->get_formatted_order_total()); ?></td>
            </tr>
        </tbody>
    </table>

    <?php if (isset($managed_statuses[$status])) : ?>
        <h3><?php esc_html_e('Actualizar estado del pedido', 'skinmovil-child'); ?></h3>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="sm_orders_update_status">
            <input type="hidden" name="order_id" value="<?php echo esc_attr((string) $order->get_id()); ?>">
            <?php wp_nonce_field('sm_orders_update_status_' . $order->get_id(), 'sm_orders_nonce'); ?>
            <label for="sm-orders-new-status"><?php esc_html_e('Nuevo estado', 'skinmovil-child'); ?></label>
            <select id="sm-orders-new-status" name="order_status">
                <?php foreach ($managed_statuses as $status_value => $label) : ?>
                    <option value="<?php echo esc_attr($status_value); ?>" <?php selected($status, $status_value); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
            <?php submit_button(__('Guardar estado', 'skinmovil-child'), 'primary', 'submit', false); ?>
        </form>
    <?php else : ?>
        <p class="description"><?php esc_html_e('Este pedido se puede consultar, pero su estado no se puede cambiar desde este panel.', 'skinmovil-child'); ?></p>
    <?php endif; ?>
    <?php
}

function sm_orders_admin_render_page()
{
    if (!sm_orders_admin_user_can_manage()) {
        wp_die(esc_html__('No tienes permiso para administrar pedidos.', 'skinmovil-child'));
    }

    if (!function_exists('wc_get_orders')
        || !function_exists('wc_get_order')
        || !function_exists('wc_get_order_statuses')
        || !class_exists('WC_Order')) {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Mis pedidos', 'skinmovil-child'); ?></h1>
            <div class="notice notice-error"><p><?php esc_html_e('WooCommerce debe estar activo para consultar los pedidos.', 'skinmovil-child'); ?></p></div>
        </div>
        <?php
        return;
    }

    $search = isset($_GET['sm_orders_search']) && is_scalar($_GET['sm_orders_search'])
        ? sanitize_text_field(wp_unslash($_GET['sm_orders_search']))
        : '';
    $status_filter = isset($_GET['sm_orders_status']) && is_scalar($_GET['sm_orders_status'])
        ? sanitize_key(wp_unslash($_GET['sm_orders_status']))
        : 'all';
    if ('all' !== $status_filter && !isset(sm_orders_admin_status_labels()[$status_filter])) {
        wp_die(esc_html__('El filtro de estado no es válido.', 'skinmovil-child'), '', array('response' => 400));
    }
    $page = isset($_GET['paged']) && is_scalar($_GET['paged'])
        ? max(1, absint(wp_unslash($_GET['paged'])))
        : 1;
    $order_id = isset($_GET['order_id']) && is_scalar($_GET['order_id'])
        ? absint(wp_unslash($_GET['order_id']))
        : 0;
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Mis pedidos', 'skinmovil-child'); ?></h1>
        <?php
        if ($order_id) {
            $order = wc_get_order($order_id);
            if (!($order instanceof WC_Order)) {
                echo '<div class="notice notice-error"><p>';
                esc_html_e('No se encontró el pedido solicitado.', 'skinmovil-child');
                echo '</p></div>';
                sm_orders_admin_order_list($search, $status_filter, $page);
            } else {
                sm_orders_admin_render_order($order, $search, $status_filter, $page);
            }
        } else {
            sm_orders_admin_notice();
            echo '<p>' . esc_html__('Consulta los pedidos de tu tienda y actualiza su estado.', 'skinmovil-child') . '</p>';
            sm_orders_admin_order_list($search, $status_filter, $page);
        }
        ?>
    </div>
    <?php
}

function sm_orders_admin_update_status()
{
    if (!sm_orders_admin_user_can_manage()) {
        wp_die(esc_html__('No tienes permiso para administrar pedidos.', 'skinmovil-child'));
    }

    if (!function_exists('wc_get_order') || !class_exists('WC_Order')) {
        wp_die(esc_html__('WooCommerce debe estar activo para actualizar pedidos.', 'skinmovil-child'));
    }

    $raw_order_id = isset($_POST['order_id']) && is_scalar($_POST['order_id'])
        ? (string) wp_unslash($_POST['order_id'])
        : '';
    if (!preg_match('/^[1-9]\d*$/', $raw_order_id)) {
        wp_die(esc_html__('El número de pedido no es válido.', 'skinmovil-child'), '', array('response' => 400));
    }
    $order_id = (int) $raw_order_id;
    check_admin_referer('sm_orders_update_status_' . $order_id, 'sm_orders_nonce');

    $order = wc_get_order($order_id);
    if (!($order instanceof WC_Order)) {
        wp_die(esc_html__('No se encontró el pedido solicitado.', 'skinmovil-child'), '', array('response' => 404));
    }
    if (!current_user_can('manage_woocommerce')
        && !current_user_can('edit_shop_orders')
        && !current_user_can('edit_post', $order_id)) {
        wp_die(esc_html__('No tienes permiso para cambiar este pedido.', 'skinmovil-child'), '', array('response' => 403));
    }

    $raw_status = isset($_POST['order_status']) && is_scalar($_POST['order_status'])
        ? sanitize_key(wp_unslash($_POST['order_status']))
        : '';
    $managed_statuses = sm_orders_admin_managed_statuses();
    if (!isset($managed_statuses[$raw_status])) {
        wp_die(esc_html__('El estado seleccionado no es válido.', 'skinmovil-child'), '', array('response' => 400));
    }
    if (!isset($managed_statuses[$order->get_status()])) {
        wp_die(esc_html__('Este estado de pedido no se puede cambiar desde este panel.', 'skinmovil-child'), '', array('response' => 400));
    }

    if (!$order->update_status(
        $raw_status,
        __('Estado actualizado desde el panel Mis pedidos.', 'skinmovil-child'),
        true
    )) {
        wp_die(
            esc_html__('WooCommerce no pudo guardar el nuevo estado del pedido.', 'skinmovil-child'),
            '',
            array('response' => 500)
        );
    }

    wp_safe_redirect(sm_orders_admin_url(array(
        'order_id' => $order_id,
        'sm_orders_notice' => 'updated',
    )));
    exit;
}
add_action('admin_post_sm_orders_update_status', 'sm_orders_admin_update_status');
