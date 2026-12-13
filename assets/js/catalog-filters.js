(function () {
    'use strict';

    function sm_init_catalog_filters() {
        var panels = document.querySelectorAll('.sm-catalog-filters');

        if (!panels.length) {
            return;
        }

        document.documentElement.classList.add('sm-catalog-filters-js');

        function setPanelState(panel, isMobile) {
            var toggle = panel.querySelector('.sm-catalog-filters__toggle');
            var content = panel.querySelector('.sm-catalog-filters__panel');

            if (!toggle || !content) {
                return;
            }

            var expanded = !isMobile;
            toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            content.hidden = !expanded;
        }

        var index;

        for (index = 0; index < panels.length; index += 1) {
            (function (panel) {
                var toggle = panel.querySelector('.sm-catalog-filters__toggle');
                var content = panel.querySelector('.sm-catalog-filters__panel');
                var mobileQuery = window.matchMedia
                    ? window.matchMedia('(max-width: 767px)')
                    : null;

                if (!toggle || !content) {
                    return;
                }

                setPanelState(panel, mobileQuery ? mobileQuery.matches : false);

                toggle.addEventListener('click', function () {
                    var expanded = 'true' === toggle.getAttribute('aria-expanded');
                    toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                    content.hidden = expanded;
                });

                if (mobileQuery && mobileQuery.addEventListener) {
                    mobileQuery.addEventListener('change', function (event) {
                        setPanelState(panel, event.matches);
                    });
                } else if (mobileQuery && mobileQuery.addListener) {
                    mobileQuery.addListener(function (event) {
                        setPanelState(panel, event.matches);
                    });
                }
            }(panels[index]));
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', sm_init_catalog_filters);
    } else {
        sm_init_catalog_filters();
    }
}());
