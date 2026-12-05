(() => {
    const filters = document.getElementById('project-filters');
    const grid = document.getElementById('projects-grid');
    const status = document.getElementById('filter-status');
    if (!filters || !grid) return;
    const buttons = [...filters.querySelectorAll('button')];
    const cards = [...grid.querySelectorAll('[data-tech]')];
    filters.hidden = false;
    filters.addEventListener('click', event => {
        const button = event.target.closest('button[data-filter]');
        if (!button) return;
        buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
        let count = 0;
        for (const card of cards) {
            const visible = button.dataset.filter === 'all' || card.dataset.tech.split('|').includes(button.dataset.filter);
            card.hidden = !visible;
            if (visible) { count++; card.classList.remove('reveal-pending'); }
        }
        if (status) status.textContent = `${status.dataset.label} ${count}`;
    });
})();
