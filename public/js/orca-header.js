/* Mobile-only direction-aware header behaviour. Desktop remains in normal flow. */
(function () {
    'use strict';
    function initOrcaHeader() {
        var header = document.querySelector('.orca-site-header');
        var nav = document.querySelector('.orca-header-nav');
        if (!header || !nav) return;

        var mobile = window.matchMedia('(max-width: 991.98px)');
        var lastY = window.pageYOffset || 0;
        var ticking = false;
        var threshold = 110;
        var directionDelta = 7;

        function resetDesktop() {
            nav.classList.remove('orca-mobile-header-fixed', 'orca-mobile-header-visible');
            nav.style.removeProperty('top');
            lastY = window.pageYOffset || 0;
        }

        function updateHeader() {
            var currentY = window.pageYOffset || document.documentElement.scrollTop || 0;
            if (!mobile.matches) {
                resetDesktop();
                ticking = false;
                return;
            }

            if (currentY <= threshold) {
                nav.classList.remove('orca-mobile-header-fixed', 'orca-mobile-header-visible');
            } else {
                nav.classList.add('orca-mobile-header-fixed');
                if (currentY < lastY - directionDelta) {
                    nav.classList.add('orca-mobile-header-visible');
                } else if (currentY > lastY + directionDelta) {
                    nav.classList.remove('orca-mobile-header-visible');
                    var menu = document.getElementById('navbar-items');
                    if (menu && menu.classList.contains('show') && window.bootstrap) {
                        var collapse = window.bootstrap.Collapse.getOrCreateInstance(menu);
                        collapse.hide();
                    }
                }
            }
            lastY = currentY;
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(updateHeader);
                ticking = true;
            }
        }, { passive: true });

        window.addEventListener('resize', function () {
            if (!mobile.matches) resetDesktop();
            else updateHeader();
        });

        updateHeader();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initOrcaHeader);
    } else {
        initOrcaHeader();
    }
})();