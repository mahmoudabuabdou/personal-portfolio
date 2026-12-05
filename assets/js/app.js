(() => {
    const root = document.documentElement;
    const toggle = document.getElementById('theme-toggle');
    const meta = document.querySelector('meta[name="theme-color"]');
    function applyTheme(theme) {
        root.dataset.theme = theme;
        if (meta) meta.content = theme === 'dark' ? '#0b111e' : '#f7f9fd';
        if (toggle) toggle.setAttribute('aria-pressed', String(theme === 'light'));
    }
    applyTheme(root.dataset.theme === 'light' ? 'light' : 'dark');
    if (toggle) toggle.addEventListener('click', () => {
        const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(theme);
        try { localStorage.setItem('portfolio-theme', theme); } catch (_) {}
    });
    // No content is hidden until the observer is active. Respect reduced motion.
    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observer = new IntersectionObserver(entries => {
            for (const entry of entries) if (entry.isIntersecting) {
                entry.target.classList.remove('reveal-pending');
                observer.unobserve(entry.target);
            }
        }, {threshold: 0.07});
        document.querySelectorAll('.reveal').forEach(item => {
            if (item.getBoundingClientRect().top > window.innerHeight) item.classList.add('reveal-pending');
            observer.observe(item);
        });
        document.addEventListener('focusin', event => event.target.closest('.reveal')?.classList.remove('reveal-pending'));
    }
})();
