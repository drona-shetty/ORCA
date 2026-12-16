(function () {
    'use strict';

    var overlay = document.getElementById('orca-command-overlay');
    var openButton = document.getElementById('orca-command-open');
    var input = document.getElementById('orca-command-input');
    var results = document.getElementById('orca-command-results');
    var backdrop = document.getElementById('orca-sidebar-backdrop');

    function visibleItems() {
        if (!results) return [];
        return Array.prototype.slice.call(results.querySelectorAll('a')).filter(function (item) {
            return item.style.display !== 'none';
        });
    }

    function closePalette() {
        if (!overlay) return;
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        if (input) input.value = '';
        filterPalette('');
    }

    function filterPalette(query) {
        if (!results) return;
        var term = (query || '').toLowerCase().trim();
        results.querySelectorAll('a').forEach(function (item) {
            var haystack = (item.textContent + ' ' + (item.getAttribute('data-search') || '')).toLowerCase();
            item.style.display = haystack.indexOf(term) !== -1 ? 'flex' : 'none';
            item.classList.remove('is-active');
        });
        var first = visibleItems()[0];
        if (first) first.classList.add('is-active');
    }

    function openPalette() {
        if (!overlay || !input) return;
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        input.value = '';
        filterPalette('');
        window.setTimeout(function () { input.focus(); }, 30);
    }

    if (openButton) openButton.addEventListener('click', openPalette);
    if (overlay) {
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) closePalette();
        });
    }
    if (input) input.addEventListener('input', function () { filterPalette(input.value); });

    document.addEventListener('keydown', function (event) {
        var target = event.target;
        var typing = target && (/INPUT|TEXTAREA|SELECT/.test(target.tagName) || target.isContentEditable);
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            if (overlay && overlay.classList.contains('is-open')) closePalette();
            else openPalette();
            return;
        }
        if (overlay && overlay.classList.contains('is-open')) {
            if (event.key === 'Escape') {
                event.preventDefault();
                closePalette();
                return;
            }
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                var items = visibleItems();
                if (!items.length) return;
                var activeIndex = items.findIndex(function (item) { return item.classList.contains('is-active'); });
                if (activeIndex < 0) activeIndex = 0;
                items[activeIndex].classList.remove('is-active');
                var nextIndex = event.key === 'ArrowDown'
                    ? (activeIndex + 1) % items.length
                    : (activeIndex - 1 + items.length) % items.length;
                items[nextIndex].classList.add('is-active');
                items[nextIndex].scrollIntoView({ block: 'nearest' });
                return;
            }
            if (event.key === 'Enter') {
                var selected = results && results.querySelector('a.is-active');
                if (selected) window.location.href = selected.href;
            }
        } else if (!typing && event.key === '/') {
            event.preventDefault();
            openPalette();
        }
    });

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            document.body.classList.remove('toggle-sidebar');
        });
    }

    var sidebarToggle = document.querySelector('.toggle-sidebar-btn');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth < 1200) {
                document.body.classList.toggle('toggle-sidebar');
            }
        });
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1200) document.body.classList.remove('toggle-sidebar');
    });
})();
