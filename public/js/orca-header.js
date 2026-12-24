/* Mobile header: normal flow at page top, fixed and revealed only on upward scroll. */
(function () {
    'use strict';
    function initOrcaHeader() {
        var header = document.querySelector('.orca-site-header');
        var nav = document.querySelector('.orca-header-nav');
        if (!header || !nav) return;

        var mobile = window.matchMedia('(max-width: 991.98px)');
        var lastY = window.pageYOffset || 0;
        var ticking = false;
        var threshold = 100;
        var delta = 7;

        function reset() {
            nav.classList.remove('orca-mobile-header-fixed', 'orca-mobile-header-visible');
            lastY = window.pageYOffset || 0;
        }
        function update() {
            var y = window.pageYOffset || document.documentElement.scrollTop || 0;
            if (!mobile.matches) {
                reset();
                ticking = false;
                return;
            }
            if (y <= threshold) {
                nav.classList.remove('orca-mobile-header-fixed', 'orca-mobile-header-visible');
            } else {
                nav.classList.add('orca-mobile-header-fixed');
                if (y < lastY - delta) {
                    nav.classList.add('orca-mobile-header-visible');
                } else if (y > lastY + delta) {
                    nav.classList.remove('orca-mobile-header-visible');
                }
            }
            lastY = y;
            ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });
        window.addEventListener('resize', function () {
            if (!mobile.matches) reset();
            else update();
        });
        update();
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initOrcaHeader);
    } else {
        initOrcaHeader();
    }
})();