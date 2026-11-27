/* Ibrahim Ngugi Gatimu — site behavior (v7)
   Quiet by design: nav state, menu, gentle reveals, FAQ accordion. */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---- Navigation: solid after scroll, hide on long scroll down ---- */
    var nav = document.querySelector('[data-nav]');
    var lastY = window.pageYOffset;
    function onScroll() {
        var y = window.pageYOffset;
        if (nav) {
            nav.classList.toggle('is-solid', y > 16);
            nav.classList.toggle('is-hidden', y > 480 && y > lastY);
        }
        lastY = y;
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ---- Mobile menu ---- */
    var menu = document.querySelector('[data-menu]');
    var openBtn = document.querySelector('[data-menu-open]');
    if (menu && openBtn) {
        menu.querySelectorAll('.site-menu__links a').forEach(function (a, i) {
            a.style.setProperty('--i', i);
        });
        function setMenu(open) {
            menu.classList.toggle('is-open', open);
            document.body.classList.toggle('no-scroll', open);
            openBtn.setAttribute('aria-expanded', String(open));
            if (open) menu.querySelector('.site-menu__close').focus();
            else openBtn.focus();
        }
        openBtn.addEventListener('click', function () { setMenu(true); });
        menu.addEventListener('click', function (e) {
            if (e.target.closest('[data-menu-close]') || e.target.closest('a')) setMenu(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && menu.classList.contains('is-open')) setMenu(false);
        });
    }

    /* ---- Scroll reveals ---- */
    var revealed = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && !reduceMotion) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -5% 0px' });
        revealed.forEach(function (el) { io.observe(el); });
    } else {
        revealed.forEach(function (el) { el.classList.add('in-view'); });
    }

    /* ---- FAQ accordion ---- */
    document.querySelectorAll('.faq__item').forEach(function (item) {
        var btn = item.querySelector('.faq__q');
        if (!btn) return;
        btn.addEventListener('click', function () {
            var isOpen = item.classList.contains('is-open');
            item.parentElement.querySelectorAll('.faq__item.is-open').forEach(function (other) {
                other.classList.remove('is-open');
                other.querySelector('.faq__q').setAttribute('aria-expanded', 'false');
            });
            item.classList.toggle('is-open', !isOpen);
            btn.setAttribute('aria-expanded', String(!isOpen));
        });
    });

    /* ---- Back to top ---- */
    var toTop = document.querySelector('[data-to-top]');
    if (toTop) {
        toTop.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }
})();
