<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_enqueue_assets()
{
    $sm_theme = wp_get_theme();
    $sm_version = $sm_theme->get('Version');
    $sm_theme_uri = get_stylesheet_directory_uri();

    wp_enqueue_style(
        'sm-theme-style',
        $sm_theme_uri . '/assets/css/theme.css',
        array(),
        $sm_version
    );

    wp_enqueue_script(
        'sm-theme-script',
        $sm_theme_uri . '/assets/js/theme.js',
        array(),
        $sm_version,
        true
    );
}
add_action('wp_enqueue_scripts', 'sm_enqueue_assets', 20);
