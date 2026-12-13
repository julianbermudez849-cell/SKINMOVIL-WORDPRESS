(function ($) {
    'use strict';

    $(function () {
        var $page = $('.sm-homepage-admin-page');
        var $form = $page.find('form').first();

        if (!$form.length) {
            return;
        }

        var groups = [
            {
                title: 'Portada principal',
                sections: ['Barra de aviso', 'Hero principal']
            },
            {
                title: 'Categorías y productos destacados',
                sections: ['Categorías', 'Productos destacados']
            },
            {
                title: 'Colecciones de iPhone',
                sections: ['Editorial: iPhone nuevos', 'Editorial: iPhone de exhibición']
            },
            {
                title: 'Accesorios',
                sections: ['Universo de accesorios', 'Protección y fundas', 'Cargadores y cables', 'Audio']
            },
            {
                title: 'Envíos y garantías',
                sections: ['Envíos y garantías']
            },
            {
                title: 'Preguntas frecuentes',
                sections: ['Preguntas frecuentes']
            },
            {
                title: 'Opciones avanzadas',
                sections: ['Modo de portada', 'SEO de la portada']
            }
        ];
        var $cards = $form.children('details.sm-homepage-admin-card');

        groups.forEach(function (group, index) {
            var $group = $('<details class="sm-homepage-admin-card sm-homepage-admin-group"></details>');
            var $summary = $('<summary></summary>').text(group.title);

            if (index === 0) {
                $group.prop('open', true);
            }

            $group.append($summary);
            $cards.each(function () {
                var $card = $(this);
                var sectionTitle = $card.children('summary').text().trim();

                if (group.sections.indexOf(sectionTitle) !== -1) {
                    $group.append($card);
                }
            });

            if ($group.children('details').length) {
                var $submit = $form.find('p.submit').first();

                if ($submit.length) {
                    $group.insertBefore($submit);
                } else {
                    $form.append($group);
                }
            }
        });
    });

    $(document).on('click', '.sm-homepage-select-image', function (event) {
        event.preventDefault();

        var button = $(this);
        var target = $('#' + button.data('target'));
        var preview = button.closest('.sm-homepage-media-control').find('.sm-homepage-media-preview');
        var frame = wp.media({
            title: button.data('title') || 'Seleccionar imagen',
            button: {
                text: button.data('button') || 'Usar esta imagen'
            },
            library: {
                type: 'image'
            },
            multiple: false
        });

        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            var image = document.createElement('img');
            var previewUrl = attachment.sizes && attachment.sizes.medium
                ? attachment.sizes.medium.url
                : attachment.url;

            target.val(attachment.id).trigger('change');
            if (button.data('alt-target')) {
                $('#' + button.data('alt-target')).val(attachment.alt || '');
            }
            image.className = 'sm-homepage-image-preview';
            image.src = previewUrl;
            image.alt = attachment.alt || '';
            preview.empty().append(image);
        });

        frame.open();
    });

    $(document).on('click', '.sm-homepage-clear-image', function (event) {
        event.preventDefault();

        var button = $(this);
        var target = $('#' + button.data('target'));
        var preview = button.closest('.sm-homepage-media-control').find('.sm-homepage-media-preview');

        target.val('0').trigger('change');
        button.siblings('.sm-homepage-select-image').each(function () {
            var altTarget = $(this).data('alt-target');
            if (altTarget) {
                $('#' + altTarget).val('');
            }
        });
        preview.empty();
    });
}(jQuery));
