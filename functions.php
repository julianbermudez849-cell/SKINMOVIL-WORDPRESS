<?php

if (!defined('ABSPATH')) {
    exit;
}

$sm_theme_dir = get_stylesheet_directory();

require_once $sm_theme_dir . '/inc/theme-setup.php';
require_once $sm_theme_dir . '/inc/enqueue-assets.php';
require_once $sm_theme_dir . '/inc/homepage.php';
require_once $sm_theme_dir . '/inc/homepage-admin.php';
require_once $sm_theme_dir . '/inc/products-admin.php';
require_once $sm_theme_dir . '/inc/orders-admin.php';
require_once $sm_theme_dir . '/inc/woocommerce.php';
require_once $sm_theme_dir . '/inc/woocommerce-payments.php';
