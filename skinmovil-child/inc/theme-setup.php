<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_theme_setup()
{
    load_child_theme_textdomain(
        'skinmovil-child',
        get_stylesheet_directory() . '/languages'
    );
}
add_action('after_setup_theme', 'sm_theme_setup');
