(function () {
    'use strict';

    function sm_init_reveals() {
        var reducedMotion = window.matchMedia &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (reducedMotion || !('IntersectionObserver' in window)) {
            return;
        }

        var elements = document.querySelectorAll('.sm-reveal');

        if (!elements.length) {
            return;
        }

        document.documentElement.classList.add('sm-motion-ready');

        var observer = new IntersectionObserver(function (entries, activeObserver) {
            var index;

            for (index = 0; index < entries.length; index += 1) {
                if (entries[index].isIntersecting) {
                    entries[index].target.classList.add('sm-is-visible');
                    activeObserver.unobserve(entries[index].target);
                }
            }
        }, {
            rootMargin: '0px 0px -48px 0px',
            threshold: 0.1
        });

        var elementIndex;

        for (elementIndex = 0; elementIndex < elements.length; elementIndex += 1) {
            observer.observe(elements[elementIndex]);
        }
    }

    function sm_init_theme() {
        sm_init_reveals();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', sm_init_theme);
    } else {
        sm_init_theme();
    }
}());
