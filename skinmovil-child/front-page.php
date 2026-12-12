<?php

if (!defined('ABSPATH')) {
    exit;
}

if (is_home()) {
    get_template_part('index');
    return;
}

$sm_use_panel = sm_homepage_is_managed_front_page();
$sm_notice_rendered = false;

add_action('wp_body_open', function () use (&$sm_notice_rendered) {
    if ($sm_notice_rendered) {
        return;
    }

    $sm_notice_rendered = true;
    get_template_part('template-parts/homepage/notice');
}, 1);

get_header();
?>
<main id="contenido" class="sm-home">
    <?php
    if (!$sm_notice_rendered) {
        $sm_notice_rendered = true;
        get_template_part('template-parts/homepage/notice');
    }

    if (!$sm_use_panel && have_posts()) {
        while (have_posts()) {
            the_post();
            the_content();
        }
    }

    if ($sm_use_panel) {
        $sm_home_sections = array(
            'hero',
            'categories',
            'featured',
            'editorial-new',
            'editorial-display',
            'accessories',
            'protection',
            'charging',
            'audio',
            'policies',
            'faq',
        );

        foreach ($sm_home_sections as $sm_home_section) {
            get_template_part('template-parts/homepage/' . $sm_home_section);
        }
    }
    ?>
</main>
<?php

get_footer();
