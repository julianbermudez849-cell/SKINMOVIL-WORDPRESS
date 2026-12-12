<?php

if (!defined('ABSPATH')) {
    exit;
}

$sm_faqs = sm_homepage_value('faqs');
$sm_faqs = is_array($sm_faqs) ? $sm_faqs : array();
?>
<section class="sm-section sm-section--light sm-home-faq" id="preguntas" aria-labelledby="sm-faq-title">
    <div class="sm-container sm-container--narrow">
        <?php if ('' !== sm_homepage_value('faq_eyebrow')) : ?>
            <p class="sm-eyebrow"><?php echo esc_html(sm_homepage_value('faq_eyebrow')); ?></p>
        <?php endif; ?>
        <h2 class="sm-h2" id="sm-faq-title"><?php echo esc_html(sm_homepage_value('faq_title')); ?></h2>
        <?php if ($sm_faqs) : ?>
            <div class="sm-home-faq__list">
                <?php foreach ($sm_faqs as $sm_faq) : ?>
                    <?php if (!empty($sm_faq['question']) && !empty($sm_faq['answer'])) : ?>
                        <details class="sm-home-faq__item">
                            <summary><?php echo esc_html($sm_faq['question']); ?></summary>
                            <p><?php echo esc_html($sm_faq['answer']); ?></p>
                        </details>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="sm-home-demo-note"><?php esc_html_e('Preguntas frecuentes pendientes de configuración.', 'skinmovil-child'); ?></p>
        <?php endif; ?>
    </div>
</section>
