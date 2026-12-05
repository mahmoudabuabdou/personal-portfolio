(() => {
    const header = document.querySelector('.site-header');
    const menu = document.getElementById('nav-menu');
    const toggle = document.getElementById('menu-toggle');
    if (!header || !menu || !toggle) return;
    const links = [...menu.querySelectorAll('a')];
    const mobile = matchMedia('(max-width: 980px)');
    const setMenu = open => {
        header.classList.toggle('menu-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? toggle.dataset.closeLabel : toggle.dataset.openLabel);
    };
    header.classList.add('nav-ready');
    toggle.addEventListener('click', () => setMenu(!header.classList.contains('menu-open')));
    mobile.addEventListener('change', () => setMenu(false));
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && header.classList.contains('menu-open')) { setMenu(false); toggle.focus(); } });
    document.addEventListener('click', event => { if (!header.contains(event.target)) setMenu(false); });
    links.forEach(link => link.addEventListener('click', () => setMenu(false)));
    const sections = links.map(link => link.getAttribute('href').startsWith('#') ? document.getElementById(link.hash.slice(1)) : null).filter(Boolean);
    function update() {
        header.classList.toggle('scrolled', window.scrollY > 24);
        if (!sections.length) return;
        let active = sections[0];
        for (const section of sections) if (section.getBoundingClientRect().top <= 155) active = section;
        if (window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 12) active = sections[sections.length-1];
        for (const link of links) {
            if (link.hash === '#' + active.id) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        }
    }
    window.addEventListener('scroll', update, {passive:true});
    update();
})();
