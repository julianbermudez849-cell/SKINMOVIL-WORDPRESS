<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_enqueue_assets()
{
    $sm_theme = wp_get_theme();
    $sm_version = $sm_theme->get('Version');
    $sm_theme_uri = get_stylesheet_directory_uri();
    $sm_is_homepage = is_front_page();
    $sm_is_catalog = function_exists('is_shop') && is_shop();
    $sm_is_catalog = $sm_is_catalog
        || (function_exists('is_product_taxonomy') && is_product_taxonomy());
    $sm_is_product = function_exists('is_product') && is_product();
    $sm_is_cart = function_exists('is_cart') && is_cart();
    $sm_is_checkout = function_exists('is_checkout') && is_checkout();
    $sm_is_account = function_exists('is_account_page') && is_account_page();
    $sm_needs_woocommerce_common = $sm_is_cart
        || $sm_is_checkout
        || $sm_is_account;

    wp_enqueue_style(
        'sm-theme-base',
        $sm_theme_uri . '/assets/css/theme-base.css',
        array(),
        $sm_version
    );

    if ($sm_is_homepage) {
        wp_enqueue_style(
            'sm-theme-home',
            $sm_theme_uri . '/assets/css/theme-home.css',
            array('sm-theme-base'),
            $sm_version
        );
    }

    if ($sm_needs_woocommerce_common) {
        wp_enqueue_style(
            'sm-theme-woocommerce-common',
            $sm_theme_uri . '/assets/css/theme-woocommerce-common.css',
            array('sm-theme-base'),
            $sm_version
        );
    }

    if ($sm_is_catalog) {
        wp_enqueue_style(
            'sm-theme-catalog',
            $sm_theme_uri . '/assets/css/theme-catalog.css',
            array('sm-theme-base'),
            $sm_version
        );
    }

    if ($sm_is_product) {
        wp_enqueue_style(
            'sm-theme-product',
            $sm_theme_uri . '/assets/css/theme-product.css',
            array('sm-theme-base'),
            $sm_version
        );
    }

    if ($sm_is_cart || $sm_is_checkout) {
        wp_enqueue_style(
            'sm-theme-cart-checkout',
            $sm_theme_uri . '/assets/css/theme-cart-checkout.css',
            array('sm-theme-base', 'sm-theme-woocommerce-common'),
            $sm_version
        );
    }

    if ($sm_is_account) {
        wp_enqueue_style(
            'sm-theme-account',
            $sm_theme_uri . '/assets/css/theme-account.css',
            array('sm-theme-base', 'sm-theme-woocommerce-common'),
            $sm_version
        );
    }

    wp_enqueue_script(
        'sm-theme-script',
        $sm_theme_uri . '/assets/js/theme.js',
        array(),
        $sm_version,
        true
    );

    if ($sm_is_catalog) {
        wp_enqueue_script(
            'sm-catalog-filters',
            $sm_theme_uri . '/assets/js/catalog-filters.js',
            array(),
            $sm_version,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'sm_enqueue_assets', 20);
