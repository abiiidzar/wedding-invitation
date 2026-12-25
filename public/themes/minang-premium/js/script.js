(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('[data-scroll-target]');

        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                const target = document.getElementById(link.dataset.scrollTarget);
                if (!target) return;

                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        const shimmer = document.querySelector('[data-loading]');
        if (shimmer) {
            setTimeout(function () {
                shimmer.classList.add('opacity-0');
                shimmer.classList.add('pointer-events-none');
            }, 1200);
        }
    });
})();
