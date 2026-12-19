/* universities.educationdunia.com — theme behaviour (no framework needed beyond jQuery already loaded) */
(function () {
    'use strict';

    var doc = document;
    var header = doc.querySelector('.ud-header');

    /* Header border once the page scrolls */
    function onScroll() {
        var y = window.scrollY || window.pageYOffset;
        if (header) header.classList.toggle('is-scrolled', y > 4);
        var btt = doc.querySelector('.back-to-top');
        if (btt) btt.classList.toggle('show', y > 500);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* Mobile menu */
    var burger = doc.querySelector('.ud-burger');
    var nav = doc.getElementById('ud-nav');
    if (burger && nav) {
        burger.addEventListener('click', function () {
            var open = !nav.classList.contains('is-open');
            nav.classList.toggle('is-open', open);
            doc.body.classList.toggle('ud-nav-open', open);
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
            burger.setAttribute('aria-label', open ? burger.dataset.closeLabel : burger.dataset.openLabel);
        });
    }

    /* Submenu toggles (mobile) */
    doc.querySelectorAll('.ud-nav__toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var sub = doc.getElementById(btn.getAttribute('aria-controls'));
            if (!sub) return;
            var open = btn.getAttribute('aria-expanded') !== 'true';
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            sub.classList.toggle('is-open', open);
        });
    });

    /* Search overlay */
    var search = doc.getElementById('ud-search');
    var lastFocus = null;
    function openSearch() {
        if (!search) return;
        lastFocus = doc.activeElement;
        search.classList.add('is-open');
        search.setAttribute('aria-hidden', 'false');
        var input = search.querySelector('input');
        if (input) setTimeout(function () { input.focus(); }, 30);
    }
    function closeSearch() {
        if (!search) return;
        search.classList.remove('is-open');
        search.setAttribute('aria-hidden', 'true');
        if (lastFocus) lastFocus.focus();
    }
    doc.querySelectorAll('[data-ud-search-open]').forEach(function (b) { b.addEventListener('click', openSearch); });
    doc.querySelectorAll('[data-ud-search-close]').forEach(function (b) { b.addEventListener('click', closeSearch); });
    if (search) {
        search.addEventListener('click', function (e) { if (e.target === search) closeSearch(); });
    }
    doc.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeSearch();
            if (nav && nav.classList.contains('is-open') && burger) burger.click();
        }
        if (e.key === '/' && !/input|textarea|select/i.test((doc.activeElement || {}).tagName || '')) {
            e.preventDefault();
            openSearch();
        }
    });

    /* Search forms: go to /blog/search/{text} */
    doc.querySelectorAll('form[data-ud-search]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var input = form.querySelector('input[type="search"], input[type="text"]');
            var text = input ? input.value.trim() : '';
            if (!text) { if (input) input.focus(); return; }
            var url = form.getAttribute('data-ud-search').replace('searchText', encodeURIComponent(text));
            window.location.href = url;
        });
    });

    /* Back to top */
    var btt = doc.querySelector('.back-to-top');
    if (btt) {
        btt.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* Make editor tables in article content scroll sideways on phones */
    doc.querySelectorAll('.ud-prose table').forEach(function (table) {
        if (table.parentElement && table.parentElement.classList.contains('ud-table-scroll')) return;
        var wrap = doc.createElement('div');
        wrap.className = 'ud-table-scroll';
        table.parentNode.insertBefore(wrap, table);
        wrap.appendChild(table);
        table.style.display = 'table';
    });

    /* Preloader */
    window.addEventListener('load', function () {
        var pre = doc.querySelector('.preloader');
        if (pre) {
            pre.style.transition = 'opacity .4s ease';
            pre.style.opacity = '0';
            setTimeout(function () { pre.remove(); }, 450);
        }
    });
})();
