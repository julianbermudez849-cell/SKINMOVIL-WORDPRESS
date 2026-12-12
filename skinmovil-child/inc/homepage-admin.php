<?php

if (!defined('ABSPATH')) {
    exit;
}

function sm_homepage_register_setting()
{
    register_setting(
        'sm_homepage_group',
        'sm_homepage_options',
        array(
            'type' => 'array',
            'sanitize_callback' => 'sm_homepage_sanitize_options',
            'default' => sm_homepage_defaults(),
        )
    );
}
add_action('admin_init', 'sm_homepage_register_setting');

function sm_homepage_add_shop_manager_capability()
{
    $shop_manager = get_role('shop_manager');

    if ($shop_manager && !$shop_manager->has_cap('sm_manage_homepage')) {
        $shop_manager->add_cap('sm_manage_homepage');
    }
}
add_action('admin_init', 'sm_homepage_add_shop_manager_capability', 1);

function sm_homepage_admin_user_can_manage()
{
    return current_user_can('manage_options')
        || current_user_can('sm_manage_homepage');
}

function sm_homepage_settings_page_capability($default_capability)
{
    return current_user_can('manage_options')
        ? $default_capability
        : 'sm_manage_homepage';
}
add_filter('option_page_capability_sm_homepage_group', 'sm_homepage_settings_page_capability');

function sm_homepage_add_admin_menu()
{
    global $sm_homepage_admin_hooks;

    $sm_homepage_admin_hooks = array();
    $sm_homepage_admin_hooks[] = add_menu_page(
        __('SKIN MÓVIL', 'skinmovil-child'),
        __('SKIN MÓVIL', 'skinmovil-child'),
        'edit_products',
        'skinmovil',
        'sm_products_admin_root_page',
        'dashicons-smartphone'
    );
    $sm_homepage_admin_hooks[] = add_submenu_page(
        'skinmovil',
        __('Portada — SKIN MÓVIL', 'skinmovil-child'),
        __('Portada', 'skinmovil-child'),
        current_user_can('manage_options') ? 'manage_options' : 'sm_manage_homepage',
        'skinmovil-portada',
        'sm_homepage_render_admin_page'
    );
}
add_action('admin_menu', 'sm_homepage_add_admin_menu');

function sm_homepage_enqueue_admin_assets($hook_suffix)
{
    global $sm_homepage_admin_hooks;

    if (!is_array($sm_homepage_admin_hooks) || !in_array($hook_suffix, $sm_homepage_admin_hooks, true)) {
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

    if (isset($sm_homepage_admin_hooks[1]) && $hook_suffix === $sm_homepage_admin_hooks[1]) {
        wp_enqueue_style(
            'sm-homepage-admin',
            get_stylesheet_directory_uri() . '/assets/css/homepage-admin.css',
            array(),
            wp_get_theme()->get('Version')
        );
    }
}
add_action('admin_enqueue_scripts', 'sm_homepage_enqueue_admin_assets');

function sm_homepage_admin_field($key, $label, $type = 'text', $description = '', $maxlength = 0)
{
    $value = sm_homepage_value($key);
    $name = 'sm_homepage_options[' . $key . ']';
    $id = 'sm-homepage-' . $key;
    $maxlength_attribute = $maxlength ? ' maxlength="' . esc_attr((string) absint($maxlength)) . '"' : '';
    ?>
    <tr>
        <th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label></th>
        <td>
            <?php if ('textarea' === $type) : ?>
                <textarea class="large-text" rows="3" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>"<?php echo $maxlength_attribute; ?>><?php echo esc_textarea((string) $value); ?></textarea>
            <?php elseif ('number' === $type) : ?>
                <input class="small-text" type="number" min="1" max="8" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr((string) $value); ?>">
            <?php else : ?>
                <input class="regular-text" type="text" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr((string) $value); ?>"<?php echo $maxlength_attribute; ?>>
            <?php endif; ?>
            <?php if ('' !== $description) : ?>
                <p class="description"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </td>
    </tr>
    <?php
}

function sm_homepage_admin_image_field($key, $label)
{
    $value = absint(sm_homepage_value($key . '_id'));
    $alt_id = 'sm-homepage-' . $key . '_alt';
    $image = $value && wp_attachment_is_image($value)
        ? wp_get_attachment_image($value, 'medium', false, array('class' => 'sm-homepage-image-preview'))
        : '';
    $id = 'sm-homepage-' . $key . '-id';
    ?>
    <tr>
        <th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label></th>
        <td>
            <div class="sm-homepage-media-control">
                <input type="hidden" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr('sm_homepage_options[' . $key . '_id]'); ?>" value="<?php echo esc_attr((string) $value); ?>">
                <p class="sm-homepage-image-preview-label"><?php esc_html_e('Vista previa', 'skinmovil-child'); ?></p>
                <div class="sm-homepage-media-preview" aria-live="polite"><?php echo wp_kses_post($image); ?></div>
                <p>
                    <button type="button" class="button button-secondary sm-homepage-select-image" data-target="<?php echo esc_attr($id); ?>" data-alt-target="<?php echo esc_attr($alt_id); ?>"><?php esc_html_e('Seleccionar imagen', 'skinmovil-child'); ?></button>
                    <button type="button" class="button sm-homepage-clear-image" data-target="<?php echo esc_attr($id); ?>"><?php esc_html_e('Quitar imagen', 'skinmovil-child'); ?></button>
                </p>
                <p class="description"><?php esc_html_e('Elige una imagen de la Biblioteca de medios. Si no eliges ninguna, se conserva la ilustración del tema.', 'skinmovil-child'); ?></p>
            </div>
        </td>
    </tr>
    <?php
}

function sm_homepage_admin_category_field($index)
{
    static $terms = null;

    $options = sm_homepage_get_options();
    $selected = isset($options['category_ids'][$index])
        ? absint($options['category_ids'][$index])
        : 0;
    if (null === $terms) {
        $terms = taxonomy_exists('product_cat')
            ? get_terms(array(
                'taxonomy' => 'product_cat',
                'hide_empty' => false,
                'orderby' => 'name',
                'order' => 'ASC',
            ))
            : array();
        if (is_wp_error($terms) || !is_array($terms)) {
            $terms = array();
        }
    }
    $name = 'sm_homepage_options[category_ids][' . $index . ']';
    ?>
    <tr>
        <th scope="row"><label for="<?php echo esc_attr('sm-homepage-category-' . $index); ?>"><?php echo esc_html(sprintf(__('Categoría %d', 'skinmovil-child'), $index + 1)); ?></label></th>
        <td>
            <select id="<?php echo esc_attr('sm-homepage-category-' . $index); ?>" name="<?php echo esc_attr($name); ?>">
                <option value="0"><?php esc_html_e('Automática (orden alfabético)', 'skinmovil-child'); ?></option>
                <?php if (!is_wp_error($terms) && is_array($terms)) : ?>
                    <?php foreach ($terms as $term) : ?>
                        <option value="<?php echo esc_attr((string) $term->term_id); ?>" <?php selected($selected, (int) $term->term_id); ?>><?php echo esc_html($term->name); ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <p class="description"><?php esc_html_e('Solo se mostrarán categorías con productos publicados. Las categorías automáticas completan los espacios restantes sin repetir las seleccionadas.', 'skinmovil-child'); ?></p>
        </td>
    </tr>
    <?php
}

function sm_homepage_admin_faq_fields()
{
    $faqs = sm_homepage_value('faqs');
    $faqs = is_array($faqs) ? array_slice($faqs, 0, 8) : array();
    $count = max(4, count($faqs));

    for ($index = 0; $index < $count; $index++) {
        $question = isset($faqs[$index]['question']) ? $faqs[$index]['question'] : '';
        $answer = isset($faqs[$index]['answer']) ? $faqs[$index]['answer'] : '';
        ?>
        <tr>
            <th scope="row"><label for="<?php echo esc_attr('sm-homepage-faq-question-' . $index); ?>"><?php echo esc_html(sprintf(__('Pregunta %d', 'skinmovil-child'), $index + 1)); ?></label></th>
            <td><input class="large-text" type="text" id="<?php echo esc_attr('sm-homepage-faq-question-' . $index); ?>" name="<?php echo esc_attr('sm_homepage_options[faqs][' . $index . '][question]'); ?>" value="<?php echo esc_attr($question); ?>"></td>
        </tr>
        <tr>
            <th scope="row"><label for="<?php echo esc_attr('sm-homepage-faq-answer-' . $index); ?>"><?php echo esc_html(sprintf(__('Respuesta %d', 'skinmovil-child'), $index + 1)); ?></label></th>
            <td><textarea class="large-text" rows="2" id="<?php echo esc_attr('sm-homepage-faq-answer-' . $index); ?>" name="<?php echo esc_attr('sm_homepage_options[faqs][' . $index . '][answer]'); ?>"><?php echo esc_textarea($answer); ?></textarea></td>
        </tr>
        <?php
    }
    ?>
    <tr>
        <th scope="row"></th>
        <td><p class="description"><?php esc_html_e('Se admiten hasta 8 preguntas. Deja ambos campos vacíos para no mostrar una pregunta. El texto se guarda como texto plano.', 'skinmovil-child'); ?></p></td>
    </tr>
    <?php
}

function sm_homepage_admin_section($title, $intro = '', $open = false)
{
    ?>
    <details class="sm-homepage-admin-card"<?php echo $open ? ' open' : ''; ?>>
        <summary><?php echo esc_html($title); ?></summary>
        <div class="sm-homepage-admin-card__content">
            <?php if ('' !== $intro) : ?>
                <p class="description"><?php echo esc_html($intro); ?></p>
            <?php endif; ?>
            <table class="form-table" role="presentation"><tbody>
    <?php
}

function sm_homepage_admin_end_section()
{
    ?>
            </tbody></table>
        </div>
    </details>
    <?php
}

function sm_homepage_admin_saved_notice()
{
    $updated = isset($_GET['settings-updated']) && is_scalar($_GET['settings-updated'])
        ? sanitize_text_field(wp_unslash($_GET['settings-updated']))
        : '';

    if ('true' === $updated) {
        echo '<div class="notice notice-success is-dismissible"><p>';
        esc_html_e('Los cambios de la portada se guardaron correctamente.', 'skinmovil-child');
        echo '</p></div>';
    }
}

function sm_homepage_render_admin_page()
{
    if (!sm_homepage_admin_user_can_manage()) {
        wp_die(esc_html__('No tienes permisos para administrar esta portada.', 'skinmovil-child'));
    }
    $display_mode = 'panel' === sm_homepage_value('display_mode') ? 'panel' : 'auto';
    ?>
    <div class="wrap sm-homepage-admin-page">
        <h1><?php esc_html_e('SKIN MÓVIL — Portada', 'skinmovil-child'); ?></h1>
        <?php settings_errors('sm_homepage_group'); ?>
        <?php sm_homepage_admin_saved_notice(); ?>
        <p><?php esc_html_e('Administra los textos, enlaces e imágenes de la portada. Las imágenes se seleccionan desde la Biblioteca de medios; los productos y categorías se leen de WooCommerce.', 'skinmovil-child'); ?></p>
        <div class="notice notice-warning inline"><p><?php esc_html_e('Los textos iniciales reproducen la maqueta aprobada. Revisa los avisos de vista previa, las ilustraciones y toda la información legal o comercial pendiente antes de publicar.', 'skinmovil-child'); ?></p></div>
        <form action="options.php" method="post">
            <?php settings_fields('sm_homepage_group'); ?>

            <?php sm_homepage_admin_section(__('Modo de portada', 'skinmovil-child')); ?>
            <?php if (current_user_can('manage_options')) : ?>
                <tr>
                    <th scope="row"><label for="sm-homepage-display-mode"><?php esc_html_e('Cómo mostrar la portada', 'skinmovil-child'); ?></label></th>
                    <td>
                        <select id="sm-homepage-display-mode" name="sm_homepage_options[display_mode]">
                            <option value="auto" <?php selected($display_mode, 'auto'); ?>><?php esc_html_e('Automático: conservar el contenido existente', 'skinmovil-child'); ?></option>
                            <option value="panel" <?php selected($display_mode, 'panel'); ?>><?php esc_html_e('Usar la portada de SKIN MÓVIL', 'skinmovil-child'); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e('Solo un administrador puede cambiar este ajuste.', 'skinmovil-child'); ?></p>
                    </td>
                </tr>
            <?php else : ?>
                <tr>
                    <th scope="row"><?php esc_html_e('Modo actual', 'skinmovil-child'); ?></th>
                    <td>
                        <strong><?php echo esc_html('panel' === $display_mode ? __('Portada de SKIN MÓVIL', 'skinmovil-child') : __('Automático', 'skinmovil-child')); ?></strong>
                        <p class="description"><?php esc_html_e('Este ajuste solo lo puede cambiar un administrador.', 'skinmovil-child'); ?></p>
                    </td>
                </tr>
            <?php endif; ?>
            <?php sm_homepage_admin_end_section(); ?>

            <?php sm_homepage_admin_section(__('SEO de la portada', 'skinmovil-child'), __('Estos campos solo se imprimen cuando no hay un proveedor SEO compatible activo. No cambian el H1 visible ni el título editorial del hero.', 'skinmovil-child')); ?>
            <?php if (sm_homepage_has_seo_metadata_provider()) : ?>
                <tr>
                    <td colspan="2">
                        <div class="notice notice-info inline"><p><?php esc_html_e('Se detectó un proveedor SEO. Configura el título y la descripción en ese proveedor; SKIN MÓVIL no imprimirá metadatos duplicados.', 'skinmovil-child'); ?></p></div>
                    </td>
                </tr>
            <?php else : ?>
                <?php
                sm_homepage_admin_field(
                    'seo_title',
                    __('Título SEO', 'skinmovil-child'),
                    'text',
                    __('Hasta 60 caracteres. Es independiente del H1 visible.', 'skinmovil-child'),
                    60
                );
                sm_homepage_admin_field(
                    'seo_description',
                    __('Meta descripción', 'skinmovil-child'),
                    'textarea',
                    __('Hasta 160 caracteres. Resume la portada con información natural y verificable.', 'skinmovil-child'),
                    160
                );
                ?>
            <?php endif; ?>
            <?php sm_homepage_admin_end_section(); ?>

            <?php sm_homepage_admin_section(__('Barra de aviso', 'skinmovil-child')); ?>
            <tr>
                <th scope="row"><?php esc_html_e('Mostrar barra', 'skinmovil-child'); ?></th>
                <td><label><input type="checkbox" name="sm_homepage_options[notice_enabled]" value="1" <?php checked(sm_homepage_value('notice_enabled'), 1); ?>> <?php esc_html_e('Activar la barra superior', 'skinmovil-child'); ?></label></td>
            </tr>
            <?php
            sm_homepage_admin_field('notice_text', __('Texto', 'skinmovil-child'));
            sm_homepage_admin_field('notice_link_text', __('Texto del enlace', 'skinmovil-child'));
            sm_homepage_admin_field('notice_link_url', __('Destino del enlace', 'skinmovil-child'), 'text', __('Acepta enlaces del sitio o anclas como #informacion.', 'skinmovil-child'));
            sm_homepage_admin_end_section();

            sm_homepage_admin_section(__('Hero principal', 'skinmovil-child'));
            sm_homepage_admin_field('hero_eyebrow', __('Texto superior', 'skinmovil-child'));
            sm_homepage_admin_field('hero_title', __('Título', 'skinmovil-child'));
            sm_homepage_admin_field('hero_text', __('Texto', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('hero_primary_text', __('Botón principal: texto', 'skinmovil-child'));
            sm_homepage_admin_field('hero_primary_url', __('Botón principal: enlace', 'skinmovil-child'), 'text');
            sm_homepage_admin_field('hero_secondary_text', __('Enlace secundario: texto', 'skinmovil-child'));
            sm_homepage_admin_field('hero_secondary_url', __('Enlace secundario: destino', 'skinmovil-child'), 'text');
            sm_homepage_admin_field('hero_art_note', __('Nota de la imagen', 'skinmovil-child'));
            sm_homepage_admin_image_field('hero_image', __('Imagen del hero', 'skinmovil-child'));
            sm_homepage_admin_field('hero_image_alt', __('Texto alternativo de la imagen', 'skinmovil-child'));
            sm_homepage_admin_end_section();

            sm_homepage_admin_section(__('Categorías', 'skinmovil-child'), __('Los mosaicos provienen de categorías reales de WooCommerce con productos publicados. Si no seleccionas categorías, se muestran hasta cuatro en orden alfabético.', 'skinmovil-child'));
            sm_homepage_admin_field('categories_eyebrow', __('Texto superior', 'skinmovil-child'));
            sm_homepage_admin_field('categories_title', __('Título', 'skinmovil-child'));
            sm_homepage_admin_field('categories_text', __('Texto', 'skinmovil-child'), 'textarea');
            for ($index = 0; $index < 4; $index++) {
                sm_homepage_admin_category_field($index);
            }
            sm_homepage_admin_end_section();

            sm_homepage_admin_section(__('Productos destacados', 'skinmovil-child'), __('Se muestran productos publicados y marcados como destacados en WooCommerce. El nombre, la fotografía, el precio, las ofertas y la disponibilidad no se mantienen en este panel.', 'skinmovil-child'));
            sm_homepage_admin_field('featured_eyebrow', __('Texto superior', 'skinmovil-child'));
            sm_homepage_admin_field('featured_title', __('Título', 'skinmovil-child'));
            sm_homepage_admin_field('featured_text', __('Texto', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('featured_limit', __('Cantidad máxima de productos', 'skinmovil-child'), 'number');
            sm_homepage_admin_end_section();

            sm_homepage_admin_section(__('Editorial: iPhone nuevos', 'skinmovil-child'));
            sm_homepage_admin_field('new_eyebrow', __('Texto superior', 'skinmovil-child'));
            sm_homepage_admin_field('new_title', __('Título', 'skinmovil-child'));
            sm_homepage_admin_field('new_text', __('Texto', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('new_disclaimer', __('Nota editorial', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('new_button_text', __('Botón: texto', 'skinmovil-child'));
            sm_homepage_admin_field('new_button_url', __('Botón: destino', 'skinmovil-child'), 'text');
            sm_homepage_admin_image_field('new_image', __('Imagen editorial', 'skinmovil-child'));
            sm_homepage_admin_field('new_image_alt', __('Texto alternativo de la imagen', 'skinmovil-child'));
            sm_homepage_admin_field('new_caption', __('Pie de imagen', 'skinmovil-child'));
            sm_homepage_admin_end_section();

            sm_homepage_admin_section(__('Editorial: iPhone de exhibición', 'skinmovil-child'));
            sm_homepage_admin_field('display_eyebrow', __('Texto superior', 'skinmovil-child'));
            sm_homepage_admin_field('display_title', __('Título', 'skinmovil-child'));
            sm_homepage_admin_field('display_text', __('Texto', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('display_disclaimer', __('Nota editorial', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('display_button_text', __('Botón: texto', 'skinmovil-child'));
            sm_homepage_admin_field('display_button_url', __('Botón: destino', 'skinmovil-child'), 'text');
            sm_homepage_admin_image_field('display_image', __('Imagen editorial', 'skinmovil-child'));
            sm_homepage_admin_field('display_image_alt', __('Texto alternativo de la imagen', 'skinmovil-child'));
            sm_homepage_admin_field('display_caption', __('Pie de imagen', 'skinmovil-child'));
            sm_homepage_admin_end_section();

            sm_homepage_admin_section(__('Universo de accesorios', 'skinmovil-child'));
            sm_homepage_admin_field('accessories_eyebrow', __('Texto superior', 'skinmovil-child'));
            sm_homepage_admin_field('accessories_title', __('Título', 'skinmovil-child'));
            sm_homepage_admin_field('accessories_text', __('Texto', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('accessories_link_text', __('Enlace: texto', 'skinmovil-child'));
            sm_homepage_admin_field('accessories_link_url', __('Enlace: destino', 'skinmovil-child'), 'text');
            sm_homepage_admin_image_field('accessories_image', __('Imagen panorámica', 'skinmovil-child'));
            sm_homepage_admin_field('accessories_image_alt', __('Texto alternativo de la imagen', 'skinmovil-child'));
            sm_homepage_admin_field('accessories_caption', __('Pie de imagen', 'skinmovil-child'));
            sm_homepage_admin_end_section();

            foreach (array(
                'protection' => __('Protección y fundas', 'skinmovil-child'),
                'charging' => __('Cargadores y cables', 'skinmovil-child'),
                'audio' => __('Audio', 'skinmovil-child'),
            ) as $prefix => $title) {
                sm_homepage_admin_section($title);
                sm_homepage_admin_field($prefix . '_eyebrow', __('Texto superior', 'skinmovil-child'));
                sm_homepage_admin_field($prefix . '_title', __('Título', 'skinmovil-child'));
                sm_homepage_admin_field($prefix . '_text', __('Texto', 'skinmovil-child'), 'textarea');
                sm_homepage_admin_field($prefix . '_disclaimer', __('Nota editorial', 'skinmovil-child'), 'textarea');
                sm_homepage_admin_field($prefix . '_button_text', __('Botón: texto', 'skinmovil-child'));
                sm_homepage_admin_field($prefix . '_button_url', __('Botón: destino', 'skinmovil-child'), 'text');
                sm_homepage_admin_image_field($prefix . '_image', __('Imagen de sección', 'skinmovil-child'));
                sm_homepage_admin_field($prefix . '_image_alt', __('Texto alternativo de la imagen', 'skinmovil-child'));
                sm_homepage_admin_end_section();
            }

            sm_homepage_admin_section(__('Envíos y garantías', 'skinmovil-child'), __('No publiques plazos, costos, coberturas ni promesas sin confirmar las políticas oficiales. Los campos actuales son textos de pendiente heredados de la maqueta.', 'skinmovil-child'));
            sm_homepage_admin_field('policy_eyebrow', __('Texto superior', 'skinmovil-child'));
            sm_homepage_admin_field('policy_title', __('Título', 'skinmovil-child'));
            sm_homepage_admin_field('policy_intro', __('Introducción', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('shipping_title', __('Tarjeta de envíos: título', 'skinmovil-child'));
            sm_homepage_admin_field('shipping_text', __('Tarjeta de envíos: texto', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('shipping_link_text', __('Tarjeta de envíos: texto del enlace (opcional)', 'skinmovil-child'));
            sm_homepage_admin_field('shipping_link_url', __('Tarjeta de envíos: destino (opcional)', 'skinmovil-child'), 'text');
            sm_homepage_admin_field('warranty_title', __('Tarjeta de garantías: título', 'skinmovil-child'));
            sm_homepage_admin_field('warranty_text', __('Tarjeta de garantías: texto', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_field('warranty_link_text', __('Tarjeta de garantías: texto del enlace (opcional)', 'skinmovil-child'));
            sm_homepage_admin_field('warranty_link_url', __('Tarjeta de garantías: destino (opcional)', 'skinmovil-child'), 'text');
            sm_homepage_admin_field('policy_warning', __('Aviso de pendiente', 'skinmovil-child'), 'textarea');
            sm_homepage_admin_end_section();

            sm_homepage_admin_section(__('Preguntas frecuentes', 'skinmovil-child'), __('Las preguntas y respuestas se muestran como texto plano. No incluyas condiciones comerciales que no hayan sido confirmadas.', 'skinmovil-child'));
            sm_homepage_admin_field('faq_eyebrow', __('Texto superior', 'skinmovil-child'));
            sm_homepage_admin_field('faq_title', __('Título', 'skinmovil-child'));
            sm_homepage_admin_faq_fields();
            sm_homepage_admin_end_section();

            submit_button(__('Guardar portada', 'skinmovil-child'));
            ?>
        </form>
    </div>
    <?php
}
