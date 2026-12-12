<?php

if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="sm-home">
    <a class="sm-home-skip" href="#contenido"><?php esc_html_e('Saltar al contenido', 'skinmovil-child'); ?></a>
    <?php if (sm_homepage_value('notice_enabled') && '' !== sm_homepage_value('notice_text')) : ?>
        <div class="sm-home-notice">
            <p><?php echo esc_html(sm_homepage_value('notice_text')); ?></p>
            <?php if ('' !== sm_homepage_value('notice_link_text') && '' !== sm_homepage_value('notice_link_url')) : ?>
                <a href="<?php echo esc_url(sm_homepage_value('notice_link_url')); ?>"><?php echo esc_html(sm_homepage_value('notice_link_text')); ?></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
