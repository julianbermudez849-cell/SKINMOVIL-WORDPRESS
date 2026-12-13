<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_woocommerce_cod_scalar_text($value)
{
    if (!is_scalar($value)) {
        return '';
    }

    return trim(sanitize_text_field((string) $value));
}

function sm_woocommerce_cod_address_from_data($data)
{
    if (!is_array($data)) {
        return array();
    }

    $use_shipping_address = !empty($data['ship_to_different_address'])
        && (!function_exists('wc_ship_to_billing_address_only') || !wc_ship_to_billing_address_only());
    $prefix = $use_shipping_address ? 'shipping_' : 'billing_';

    return array(
        'address_1' => isset($data[$prefix . 'address_1']) ? $data[$prefix . 'address_1'] : '',
        'city' => isset($data[$prefix . 'city']) ? $data[$prefix . 'city'] : '',
        'state' => isset($data[$prefix . 'state']) ? $data[$prefix . 'state'] : '',
        'country' => isset($data[$prefix . 'country']) ? $data[$prefix . 'country'] : '',
    );
}

function sm_woocommerce_cod_posted_checkout_data()
{
    if (isset($_POST['post_data'])) {
        if (!is_string($_POST['post_data'])) {
            return array();
        }

        $data = array();
        parse_str(wp_unslash($_POST['post_data']), $data);

        return is_array($data) ? $data : array();
    }

    $keys = array(
        'ship_to_different_address',
        'billing_address_1',
        'billing_city',
        'billing_state',
        'billing_country',
        'shipping_address_1',
        'shipping_city',
        'shipping_state',
        'shipping_country',
    );
    $data = array();
    $has_checkout_address = false;

    foreach ($keys as $key) {
        if (!array_key_exists($key, $_POST)) {
            continue;
        }

        $has_checkout_address = true;
        $value = $_POST[$key];
        $data[$key] = is_scalar($value) ? wp_unslash($value) : '';
    }

    return $has_checkout_address ? $data : null;
}

function sm_woocommerce_cod_is_store_api_request()
{
    if (!defined('REST_REQUEST') || !REST_REQUEST) {
        return false;
    }

    if (function_exists('rest_get_server')) {
        $server = rest_get_server();
        if (is_object($server) && method_exists($server, 'get_current_request')) {
            $request = $server->get_current_request();
            if (is_object($request) && method_exists($request, 'get_route')) {
                return 0 === strpos($request->get_route(), '/wc/store/');
            }
        }
    }

    global $wp;
    if (isset($wp->query_vars['rest_route']) && is_string($wp->query_vars['rest_route'])) {
        return 0 === strpos($wp->query_vars['rest_route'], '/wc/store/');
    }

    return false;
}

function sm_woocommerce_cod_store_api_request_address()
{
    if (!sm_woocommerce_cod_is_store_api_request() || !function_exists('rest_get_server')) {
        return null;
    }

    $server = rest_get_server();
    if (!is_object($server) || !method_exists($server, 'get_current_request')) {
        return null;
    }

    $request = $server->get_current_request();
    if (!is_object($request)
        || !method_exists($request, 'get_route')
        || !method_exists($request, 'get_method')
        || !method_exists($request, 'get_json_params')
        || 'POST' !== $request->get_method()) {
        return null;
    }

    $route = $request->get_route();
    if (false === strpos($route, '/checkout') && false === strpos($route, '/cart/update-customer')) {
        return null;
    }

    $data = $request->get_json_params();
    if (!is_array($data)) {
        return array();
    }

    if (array_key_exists('shipping_address', $data)) {
        $address = $data['shipping_address'];
    } elseif (array_key_exists('billing_address', $data)) {
        $address = $data['billing_address'];
    } else {
        return array();
    }

    if (!is_array($address)) {
        return array();
    }

    return array(
        'address_1' => isset($address['address_1']) ? $address['address_1'] : '',
        'city' => isset($address['city']) ? $address['city'] : '',
        'state' => isset($address['state']) ? $address['state'] : '',
        'country' => isset($address['country']) ? $address['country'] : '',
    );
}

function sm_woocommerce_cod_customer_address($address_type)
{
    $woocommerce = function_exists('WC') ? WC() : null;
    if (!$woocommerce || !$woocommerce->customer || !in_array($address_type, array('billing', 'shipping'), true)) {
        return array();
    }

    $customer = $woocommerce->customer;

    return array(
        'address_1' => $customer->{"get_{$address_type}_address_1"}(),
        'city' => $customer->{"get_{$address_type}_city"}(),
        'state' => $customer->{"get_{$address_type}_state"}(),
        'country' => $customer->{"get_{$address_type}_country"}(),
    );
}

function sm_woocommerce_cod_availability_address()
{
    $posted_data = sm_woocommerce_cod_posted_checkout_data();
    if (is_array($posted_data)) {
        return sm_woocommerce_cod_address_from_data($posted_data);
    }

    if (sm_woocommerce_cod_is_store_api_request()) {
        $request_address = sm_woocommerce_cod_store_api_request_address();
        if (is_array($request_address)) {
            return $request_address;
        }

        return sm_woocommerce_cod_customer_address('shipping');
    }

    $shipping_is_default = 'shipping' === get_option('woocommerce_ship_to_destination');
    $shipping_is_default = apply_filters(
        'woocommerce_ship_to_different_address_checked',
        $shipping_is_default ? 1 : 0
    );
    $use_shipping_address = !empty($shipping_is_default)
        && (!function_exists('wc_ship_to_billing_address_only') || !wc_ship_to_billing_address_only());

    return sm_woocommerce_cod_customer_address($use_shipping_address ? 'shipping' : 'billing');
}

function sm_woocommerce_cod_address_is_eligible($address)
{
    if (!is_array($address)) {
        return false;
    }

    $address_1 = sm_woocommerce_cod_scalar_text(isset($address['address_1']) ? $address['address_1'] : '');
    $country = strtoupper(sm_woocommerce_cod_scalar_text(isset($address['country']) ? $address['country'] : ''));
    $state = strtoupper(sm_woocommerce_cod_scalar_text(isset($address['state']) ? $address['state'] : ''));
    $city = sm_woocommerce_cod_scalar_text(isset($address['city']) ? $address['city'] : '');
    $city = remove_accents($city);
    $city = preg_replace('/\s+/u', ' ', trim($city));

    return '' !== $address_1
        && 'CO' === $country
        && 'CO-ANT' === $state
        && is_string($city)
        && 'medellin' === strtolower($city);
}

function sm_woocommerce_cod_delivery_is_eligible($address)
{
    $woocommerce = function_exists('WC') ? WC() : null;

    return $woocommerce
        && $woocommerce->cart
        && $woocommerce->cart->needs_shipping()
        && sm_woocommerce_cod_address_is_eligible($address);
}

function sm_woocommerce_filter_cod_gateway_availability($gateways)
{
    if (!is_array($gateways) || !isset($gateways['cod'])) {
        return $gateways;
    }

    if (is_admin() && !wp_doing_ajax() && !sm_woocommerce_cod_is_store_api_request()) {
        return $gateways;
    }

    if (!class_exists('WC_Gateway_COD') || !($gateways['cod'] instanceof WC_Gateway_COD)) {
        unset($gateways['cod']);
        return $gateways;
    }

    if (!sm_woocommerce_cod_delivery_is_eligible(sm_woocommerce_cod_availability_address())) {
        unset($gateways['cod']);
        return $gateways;
    }

    $gateways['cod']->title = __('Contraentrega en Medellín', 'skinmovil-child');
    $gateways['cod']->description = __('Paga cuando recibas tu pedido.', 'skinmovil-child');

    return $gateways;
}
add_filter('woocommerce_available_payment_gateways', 'sm_woocommerce_filter_cod_gateway_availability', 20);

function sm_woocommerce_validate_cod_checkout_address($data, $errors)
{
    if (!is_array($data)
        || !isset($data['payment_method'])
        || !is_scalar($data['payment_method'])
        || 'cod' !== sanitize_key((string) $data['payment_method'])
        || !($errors instanceof WP_Error)) {
        return;
    }

    if (!sm_woocommerce_cod_delivery_is_eligible(sm_woocommerce_cod_address_from_data($data))) {
        $errors->add(
            'sm_cod_delivery_address',
            __('La contraentrega solo está disponible para direcciones completas en Medellín, Antioquia.', 'skinmovil-child')
        );
    }
}
add_action('woocommerce_after_checkout_validation', 'sm_woocommerce_validate_cod_checkout_address', 10, 2);

function sm_woocommerce_validate_store_api_cod_address($order)
{
    if (!($order instanceof WC_Order) || 'cod' !== $order->get_payment_method()) {
        return;
    }

    $address = sm_woocommerce_cod_store_api_request_address();
    if (!is_array($address)) {
        $address = array(
            'address_1' => $order->get_shipping_address_1(),
            'city' => $order->get_shipping_city(),
            'state' => $order->get_shipping_state(),
            'country' => $order->get_shipping_country(),
        );
    }

    if (!sm_woocommerce_cod_delivery_is_eligible($address)) {
        throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException(
            'sm_cod_delivery_address',
            __('La contraentrega solo está disponible para direcciones completas en Medellín, Antioquia.', 'skinmovil-child'),
            400
        );
    }
}
add_action('woocommerce_store_api_checkout_order_processed', 'sm_woocommerce_validate_store_api_cod_address', 10, 1);
