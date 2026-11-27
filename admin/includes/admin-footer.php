    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) lucide.createIcons();

        var openBtn = document.querySelector('[data-nav-open]');
        var scrim = document.querySelector('[data-nav-close]');
        function setNav(open) {
            document.body.classList.toggle('nav-open', open);
            if (openBtn) openBtn.setAttribute('aria-expanded', String(open));
        }
        if (openBtn) openBtn.addEventListener('click', function () { setNav(true); });
        if (scrim) scrim.addEventListener('click', function () { setNav(false); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setNav(false);
        });
    });
</script>
</body>
</html>
