/* Mobile header: normal flow at page top, fixed and revealed only on upward scroll. */
(function () {
    'use strict';
    function initOrcaHeader() {
        var header = document.querySelector('.orca-site-header');
        var nav = document.querySelector('.orca-header-nav');
        if (!header || !nav) return;
        initOrcaSearchDismiss();

        var mobile = window.matchMedia('(max-width: 991.98px)');
        var lastY = window.pageYOffset || 0;
        var ticking = false;
        var threshold = 100;
        var delta = 7;

        function reset() {
            nav.classList.remove('orca-mobile-header-fixed', 'orca-mobile-header-visible');
            header.classList.remove('orca-mobile-header-scrolling');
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
                header.classList.remove('orca-mobile-header-scrolling');
            } else {
                nav.classList.add('orca-mobile-header-fixed');
                header.classList.add('orca-mobile-header-scrolling');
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

    /* Close the compact search panel when the user clicks anywhere outside it. */
    function initOrcaSearchDismiss() {
        var panel = document.getElementById('shock-search-bar');
        if (!panel) return;

        document.addEventListener('click', function (event) {
            if (!panel.classList.contains('show')) return;

            var target = event.target;
            if (panel.contains(target)) return;
            if (target.closest && target.closest('[data-bs-target="#shock-search-bar"], [href="#shock-search-bar"]')) return;

            if (window.bootstrap && window.bootstrap.Offcanvas) {
                window.bootstrap.Offcanvas.getOrCreateInstance(panel).hide();
            } else {
                panel.classList.remove('show');
                panel.setAttribute('aria-hidden', 'true');
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initOrcaHeader);
    } else {
        initOrcaHeader();
    }
})();