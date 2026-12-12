<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_homepage_defaults()
{
    return array(
        'display_mode' => 'panel',
        'seo_title' => 'SKIN MÓVIL | Celulares y accesorios',
        'seo_description' => 'Explora celulares y accesorios en SKIN MÓVIL. Consulta el catálogo y la información disponible de cada producto.',
        'notice_enabled' => 0,
        'notice_text' => 'Aviso de vista previa: contenido e ilustraciones provisionales; no es una oferta ni una política comercial.',
        'notice_link_text' => 'Ver información comercial',
        'notice_link_url' => '#informacion',
        'hero_eyebrow' => 'SKIN MÓVIL · TECNOLOGÍA Y ACCESORIOS',
        'hero_title' => 'Tecnología para moverte a tu manera.',
        'hero_text' => 'Celulares y accesorios de distintas marcas, reunidos en un espacio pensado para elegir con calma.',
        'hero_primary_text' => 'Explorar categorías',
        'hero_primary_url' => '#categorias',
        'hero_secondary_text' => 'Descubrir accesorios',
        'hero_secondary_url' => '#accesorios',
        'hero_art_note' => 'Ilustración conceptual original · No representa un modelo comercial',
        'hero_image_id' => 0,
        'hero_image_alt' => 'Ilustración conceptual de un dispositivo móvil genérico sobre reflejos azulados',
        'categories_eyebrow' => 'Explora el universo móvil',
        'categories_title' => 'Todo empieza aquí.',
        'categories_text' => 'Encuentra una categoría y descubre opciones para tu día a día.',
        'category_ids' => array(0, 0, 0, 0),
        'featured_eyebrow' => 'Selección de la tienda',
        'featured_title' => 'Destacados.',
        'featured_text' => 'Productos destacados del catálogo de la tienda.',
        'featured_limit' => 4,
        'new_eyebrow' => 'Selección por confirmar',
        'new_title' => 'iPhone nuevos.',
        'new_text' => 'Una sección editorial para explorar los equipos nuevos que estén disponibles en el catálogo.',
        'new_disclaimer' => 'La imagen es una ilustración genérica. No representa un producto oficial, modelo, precio ni disponibilidad.',
        'new_button_text' => 'Ver espacio de catálogo',
        'new_button_url' => '#destacados',
        'new_image_id' => 0,
        'new_image_alt' => 'Ilustración artística conceptual de un celular sin marca, no correspondiente a un modelo comercial',
        'new_caption' => 'Ilustración conceptual · Sin logotipo ni identificación de modelo',
        'display_eyebrow' => 'Una categoría para consultar',
        'display_title' => 'iPhone de exhibición.',
        'display_text' => 'Cada equipo deberá mostrar con claridad su estado, detalles, cobertura y disponibilidad en su propia ficha.',
        'display_disclaimer' => 'No se presentan aquí condiciones, precios ni garantías. La ilustración no corresponde a un equipo real.',
        'display_button_text' => 'Consultar información de muestra',
        'display_button_url' => '#informacion',
        'display_image_id' => 0,
        'display_image_alt' => 'Ilustración conceptual de dispositivos genéricos en una vitrina, sin indicar estado real',
        'display_caption' => 'Ilustración conceptual · El estado real debe constar en cada ficha',
        'accessories_eyebrow' => 'Pequeños detalles, muchas posibilidades',
        'accessories_title' => 'El universo de los accesorios.',
        'accessories_text' => 'Complementos para acompañar tus dispositivos, según el catálogo real de la tienda.',
        'accessories_link_text' => 'Explorar familias de accesorios',
        'accessories_link_url' => '#proteccion',
        'accessories_image_id' => 0,
        'accessories_image_alt' => 'Composición ilustrativa de accesorios y dispositivos genéricos, sin marcas ni especificaciones',
        'accessories_caption' => 'Composición vectorial conceptual · No representa referencias comerciales',
        'protection_eyebrow' => '01 · Protección',
        'protection_title' => 'Fundas y protección.',
        'protection_text' => 'Diseños, materiales y compatibilidad se mostrarán según las referencias publicadas en WooCommerce.',
        'protection_disclaimer' => 'Imagen ilustrativa; no indica compatibilidad con un dispositivo específico.',
        'protection_button_text' => 'Ver espacio de catálogo',
        'protection_button_url' => '#destacados',
        'protection_image_id' => 0,
        'protection_image_alt' => 'Funda protectora genérica ilustrada, sin marca ni compatibilidad especificada',
        'charging_eyebrow' => '02 · Energía',
        'charging_title' => 'Cargadores y cables.',
        'charging_text' => 'Potencia, conectores y compatibilidad deben verificarse en cada producto del catálogo.',
        'charging_disclaimer' => 'Ilustración conceptual; no se atribuyen especificaciones técnicas.',
        'charging_button_text' => 'Ver espacio de catálogo',
        'charging_button_url' => '#destacados',
        'charging_image_id' => 0,
        'charging_image_alt' => 'Ilustración genérica de un cargador y cable, sin especificaciones técnicas',
        'audio_eyebrow' => '03 · Audio',
        'audio_title' => 'Audífonos y audio.',
        'audio_text' => 'Una selección visual para productos de audio de distintas marcas, sin asumir modelos ni prestaciones.',
        'audio_disclaimer' => 'La imagen es ilustrativa y no representa un producto oficial.',
        'audio_button_text' => 'Ver espacio de catálogo',
        'audio_button_url' => '#destacados',
        'audio_image_id' => 0,
        'audio_image_alt' => 'Ilustración de audífonos genéricos sin marca ni modelo',
        'policy_eyebrow' => 'Información antes de comprar',
        'policy_title' => 'Envíos y garantías.',
        'policy_intro' => 'La información de envíos y garantías está pendiente de confirmación oficial. Esta sección no constituye una política vigente.',
        'shipping_title' => 'Envíos',
        'shipping_text' => 'Información de envíos pendiente de confirmación oficial. No publicar como política vigente.',
        'shipping_link_text' => '',
        'shipping_link_url' => '',
        'warranty_title' => 'Garantías',
        'warranty_text' => 'Información de garantías pendiente de confirmación oficial. No publicar como política vigente.',
        'warranty_link_text' => '',
        'warranty_link_url' => '',
        'policy_warning' => 'Pendiente de confirmación oficial. No comunicar plazos, costos, cobertura ni promesas comerciales hasta validar la información.',
        'faq_eyebrow' => 'Respuestas claras',
        'faq_title' => 'Preguntas frecuentes.',
        'faqs' => array(
            array(
                'question' => '¿Las imágenes muestran productos oficiales?',
                'answer' => 'No. Son ilustraciones vectoriales originales y conceptuales, creadas para visualizar el diseño; no representan marcas, modelos ni referencias comerciales.',
            ),
            array(
                'question' => '¿Dónde aparecerán precios y disponibilidad?',
                'answer' => 'Solo deben mostrarse datos publicados y confirmados en WooCommerce. Esta portada no incluye precios ni disponibilidad de muestra.',
            ),
            array(
                'question' => '¿Cómo se identificará un equipo de exhibición?',
                'answer' => 'La información está pendiente de confirmación oficial. Esta portada no define el estado, la cobertura ni las condiciones de equipos de exhibición.',
            ),
            array(
                'question' => '¿Cuáles son las condiciones de envío y garantía?',
                'answer' => 'Las políticas oficiales están pendientes de confirmación. No se han configurado condiciones vigentes en esta portada.',
            ),
        ),
    );
}

function sm_homepage_get_options()
{
    static $options = null;

    if (null === $options) {
        $saved = get_option('sm_homepage_options', array());
        $options = array_replace(
            sm_homepage_defaults(),
            is_array($saved) ? $saved : array()
        );
        if (!isset($options['category_ids']) || !is_array($options['category_ids'])) {
            $options['category_ids'] = array(0, 0, 0, 0);
        }
        if (!isset($options['faqs']) || !is_array($options['faqs'])) {
            $options['faqs'] = array();
        }
    }

    return $options;
}

function sm_homepage_value($key)
{
    $options = sm_homepage_get_options();

    return isset($options[$key]) ? $options[$key] : '';
}

function sm_homepage_is_managed_front_page()
{
    if (is_home() || !is_front_page()) {
        return false;
    }

    if ('panel' === sm_homepage_value('display_mode')) {
        return true;
    }

    $page_content = get_post_field('post_content', get_queried_object_id());

    return '' === trim((string) $page_content);
}

function sm_homepage_sanitize_meta_text($value, $max_length)
{
    if (!is_scalar($value)) {
        return '';
    }

    $value = sanitize_text_field((string) $value);
    $characters = preg_split('//u', $value, -1, PREG_SPLIT_NO_EMPTY);

    if (false === $characters) {
        return '';
    }

    return implode('', array_slice($characters, 0, absint($max_length)));
}

function sm_homepage_sanitize_options($input)
{
    $input = is_array($input) ? $input : array();
    $defaults = sm_homepage_defaults();
    $clean = $defaults;
    $stored_options = get_option('sm_homepage_options', array());
    $stored_options = is_array($stored_options) ? $stored_options : array();
    $seo_title = array_key_exists('seo_title', $input)
        ? $input['seo_title']
        : (array_key_exists('seo_title', $stored_options)
            ? $stored_options['seo_title']
            : $defaults['seo_title']);
    $seo_description = array_key_exists('seo_description', $input)
        ? $input['seo_description']
        : (array_key_exists('seo_description', $stored_options)
            ? $stored_options['seo_description']
            : $defaults['seo_description']);

    $clean['seo_title'] = sm_homepage_sanitize_meta_text(
        $seo_title,
        60
    );
    $clean['seo_description'] = sm_homepage_sanitize_meta_text(
        $seo_description,
        160
    );

    $text_fields = array(
        'notice_text',
        'notice_link_text',
        'hero_eyebrow',
        'hero_title',
        'hero_primary_text',
        'hero_secondary_text',
        'hero_art_note',
        'hero_image_alt',
        'categories_eyebrow',
        'categories_title',
        'featured_eyebrow',
        'featured_title',
        'new_eyebrow',
        'new_title',
        'new_button_text',
        'new_image_alt',
        'new_caption',
        'display_eyebrow',
        'display_title',
        'display_button_text',
        'display_image_alt',
        'display_caption',
        'accessories_eyebrow',
        'accessories_title',
        'accessories_link_text',
        'accessories_image_alt',
        'accessories_caption',
        'protection_eyebrow',
        'protection_title',
        'protection_button_text',
        'protection_image_alt',
        'charging_eyebrow',
        'charging_title',
        'charging_button_text',
        'charging_image_alt',
        'audio_eyebrow',
        'audio_title',
        'audio_button_text',
        'audio_image_alt',
        'policy_eyebrow',
        'policy_title',
        'shipping_title',
        'shipping_link_text',
        'warranty_title',
        'warranty_link_text',
        'faq_eyebrow',
        'faq_title',
    );

    $textarea_fields = array(
        'hero_text',
        'categories_text',
        'featured_text',
        'new_text',
        'new_disclaimer',
        'display_text',
        'display_disclaimer',
        'accessories_text',
        'protection_text',
        'protection_disclaimer',
        'charging_text',
        'charging_disclaimer',
        'audio_text',
        'audio_disclaimer',
        'policy_intro',
        'shipping_text',
        'warranty_text',
        'policy_warning',
    );

    $url_fields = array(
        'notice_link_url',
        'hero_primary_url',
        'hero_secondary_url',
        'new_button_url',
        'display_button_url',
        'accessories_link_url',
        'protection_button_url',
        'charging_button_url',
        'audio_button_url',
        'shipping_link_url',
        'warranty_link_url',
    );

    foreach ($text_fields as $key) {
        if (isset($input[$key]) && is_scalar($input[$key])) {
            $clean[$key] = sanitize_text_field($input[$key]);
        } else {
            $clean[$key] = '';
        }
    }

    foreach ($textarea_fields as $key) {
        if (isset($input[$key]) && is_scalar($input[$key])) {
            $clean[$key] = sanitize_textarea_field($input[$key]);
        } else {
            $clean[$key] = '';
        }
    }

    foreach (array(
        'hero_title',
        'categories_title',
        'featured_title',
        'new_title',
        'display_title',
        'accessories_title',
        'protection_title',
        'charging_title',
        'audio_title',
        'policy_title',
        'faq_title',
    ) as $required_title) {
        if ('' === $clean[$required_title]) {
            $clean[$required_title] = $defaults[$required_title];
        }
    }

    foreach ($url_fields as $key) {
        $clean[$key] = isset($input[$key]) && is_scalar($input[$key])
            ? esc_url_raw($input[$key])
            : '';
    }

    $stored_display_mode = isset($stored_options['display_mode'])
        && is_scalar($stored_options['display_mode'])
        && in_array($stored_options['display_mode'], array('auto', 'panel'), true)
            ? $stored_options['display_mode']
            : $defaults['display_mode'];
    $clean['display_mode'] = current_user_can('manage_options')
        && isset($input['display_mode'])
        && is_scalar($input['display_mode'])
        && in_array($input['display_mode'], array('auto', 'panel'), true)
            ? $input['display_mode']
            : $stored_display_mode;
    $clean['notice_enabled'] = isset($input['notice_enabled']) && is_scalar($input['notice_enabled'])
        && '1' === (string) $input['notice_enabled'] ? 1 : 0;
    $clean['featured_limit'] = isset($input['featured_limit']) && is_scalar($input['featured_limit'])
        ? min(8, max(1, absint($input['featured_limit'])))
        : 4;

    foreach (array(
        'hero_image_id',
        'new_image_id',
        'display_image_id',
        'accessories_image_id',
        'protection_image_id',
        'charging_image_id',
        'audio_image_id',
    ) as $key) {
        $image_id = isset($input[$key]) && is_scalar($input[$key]) ? absint($input[$key]) : 0;
        $clean[$key] = $image_id && wp_attachment_is_image($image_id) ? $image_id : 0;
    }

    $clean['category_ids'] = array();
    $input_category_ids = isset($input['category_ids']) && is_array($input['category_ids'])
        ? $input['category_ids']
        : array();
    for ($index = 0; $index < 4; $index++) {
        $clean['category_ids'][$index] = isset($input_category_ids[$index]) && is_scalar($input_category_ids[$index])
            ? absint($input_category_ids[$index])
            : 0;
    }

    $clean['faqs'] = array();
    if (isset($input['faqs']) && is_array($input['faqs'])) {
        foreach (array_slice($input['faqs'], 0, 8) as $faq) {
            if (!is_array($faq)) {
                continue;
            }

            $question = isset($faq['question']) && is_scalar($faq['question'])
                ? sanitize_text_field($faq['question'])
                : '';
            $answer = isset($faq['answer']) && is_scalar($faq['answer'])
                ? sanitize_textarea_field($faq['answer'])
                : '';

            if ('' !== $question && '' !== $answer) {
                $clean['faqs'][] = array(
                    'question' => $question,
                    'answer' => $answer,
                );
            }
        }
    }

    return $clean;
}

function sm_homepage_render_image($image_key, $fallback_file, $alt_key, $class, $width, $height, $loading = 'lazy')
{
    $image_id = absint(sm_homepage_value($image_key));
    $alt = sanitize_text_field((string) sm_homepage_value($alt_key));

    if ($image_id && wp_attachment_is_image($image_id)) {
        if ('' === $alt) {
            $alt = (string) get_post_meta($image_id, '_wp_attachment_image_alt', true);
        }

        return wp_get_attachment_image(
            $image_id,
            'large',
            false,
            array(
                'class' => $class,
                'alt' => $alt,
                'loading' => $loading,
                'decoding' => 'async',
            )
        );
    }

    if ('' === $alt) {
        $defaults = sm_homepage_defaults();
        $alt = isset($defaults[$alt_key]) ? $defaults[$alt_key] : '';
    }

    return sprintf(
        '<img src="%1$s" alt="%2$s" class="%3$s" width="%4$d" height="%5$d" loading="%6$s" decoding="async">',
        esc_url(get_stylesheet_directory_uri() . '/assets/images/' . $fallback_file),
        esc_attr($alt),
        esc_attr($class),
        absint($width),
        absint($height),
        esc_attr($loading)
    );
}

function sm_homepage_has_seo_metadata_provider()
{
    static $has_provider = null;

    if (null !== $has_provider) {
        return $has_provider;
    }

    $has_provider = false;
    $provider_directories = array(
        'wordpress-seo/',
        'seo-by-rank-math/',
        'all-in-one-seo-pack/',
        'aioseo/',
        'wp-seopress/',
        'seopress/',
        'autodescription/',
        'slim-seo/',
    );
    $active_plugins = get_option('active_plugins', array());
    $active_plugins = is_array($active_plugins) ? $active_plugins : array();

    if (is_multisite()) {
        $network_plugins = get_site_option('active_sitewide_plugins', array());
        if (is_array($network_plugins)) {
            $active_plugins = array_merge($active_plugins, array_keys($network_plugins));
        }
    }

    foreach ($active_plugins as $plugin_file) {
        if (!is_string($plugin_file)) {
            continue;
        }

        foreach ($provider_directories as $provider_directory) {
            if (0 === strpos($plugin_file, $provider_directory)) {
                $has_provider = true;
                break 2;
            }
        }
    }

    if (!$has_provider) {
        $has_provider = defined('WPSEO_VERSION')
            || class_exists('WPSEO_Options')
            || defined('RANK_MATH_VERSION')
            || class_exists('\RankMath\Helper')
            || defined('AIOSEO_VERSION')
            || function_exists('aioseo')
            || defined('SEOPRESS_VERSION')
            || defined('SEOPRESS_WP_VERSION')
            || function_exists('seopress_init')
            || class_exists('SEOPress')
            || defined('THE_SEO_FRAMEWORK_VERSION')
            || defined('SLIM_SEO_VERSION');
    }

    $has_provider = (bool) apply_filters('sm_homepage_seo_provider_active', $has_provider);

    return $has_provider;
}

function sm_homepage_filter_document_title($title)
{
    if (!sm_homepage_is_managed_front_page() || sm_homepage_has_seo_metadata_provider()) {
        return $title;
    }

    $seo_title = sm_homepage_sanitize_meta_text(sm_homepage_value('seo_title'), 60);

    return '' !== $seo_title ? $seo_title : $title;
}
add_filter('pre_get_document_title', 'sm_homepage_filter_document_title', 20);

function sm_homepage_print_seo_metadata()
{
    if (!sm_homepage_is_managed_front_page() || sm_homepage_has_seo_metadata_provider()) {
        return;
    }

    $seo_title = sm_homepage_sanitize_meta_text(sm_homepage_value('seo_title'), 60);
    $seo_description = sm_homepage_sanitize_meta_text(sm_homepage_value('seo_description'), 160);

    if ('' === $seo_title && '' === $seo_description) {
        return;
    }

    if ('' === $seo_title) {
        $seo_title = wp_get_document_title();
    }

    $home_url = home_url('/');
    $site_name = get_bloginfo('name');
    $hero_image_id = absint(sm_homepage_value('hero_image_id'));
    $hero_image_url = $hero_image_id && wp_attachment_is_image($hero_image_id)
        ? wp_get_attachment_image_url($hero_image_id, 'full')
        : '';
    $hero_image_alt = sm_homepage_sanitize_meta_text(sm_homepage_value('hero_image_alt'), 500);

    if ('' === $hero_image_alt && $hero_image_id) {
        $hero_image_alt = sm_homepage_sanitize_meta_text(
            get_post_meta($hero_image_id, '_wp_attachment_image_alt', true),
            500
        );
    }
    ?>
    <?php if ('' !== $seo_description) : ?>
        <meta name="description" content="<?php echo esc_attr($seo_description); ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo esc_attr($seo_title); ?>">
    <?php if ('' !== $seo_description) : ?>
        <meta property="og:description" content="<?php echo esc_attr($seo_description); ?>">
    <?php endif; ?>
    <meta property="og:url" content="<?php echo esc_url($home_url); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>">
    <?php if (is_string($hero_image_url) && '' !== $hero_image_url) : ?>
        <meta property="og:image" content="<?php echo esc_url($hero_image_url); ?>">
        <?php if ('' !== $hero_image_alt) : ?>
            <meta property="og:image:alt" content="<?php echo esc_attr($hero_image_alt); ?>">
            <meta name="twitter:image:alt" content="<?php echo esc_attr($hero_image_alt); ?>">
        <?php endif; ?>
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="<?php echo esc_url($hero_image_url); ?>">
    <?php else : ?>
        <meta name="twitter:card" content="summary">
    <?php endif; ?>
    <meta name="twitter:title" content="<?php echo esc_attr($seo_title); ?>">
    <?php if ('' !== $seo_description) : ?>
        <meta name="twitter:description" content="<?php echo esc_attr($seo_description); ?>">
    <?php endif; ?>
    <?php
}
add_action('wp_head', 'sm_homepage_print_seo_metadata', 5);
