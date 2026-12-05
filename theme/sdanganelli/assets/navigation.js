(() => {
    const button = document.querySelector('.sd-menu-toggle');
    const nav = document.getElementById('sd-primary-navigation');
    if (!button || !nav) return;
    const mobile = window.matchMedia('(max-width: 1050px)');
    function setExpanded(expanded) {
        button.setAttribute('aria-expanded', String(expanded));
        nav.hidden = !expanded;
    }
    function sync() {
        button.hidden = !mobile.matches;
        setExpanded(!mobile.matches);
    }
    button.addEventListener('click', () => setExpanded(button.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobile.matches) {
            setExpanded(false);
            button.focus();
        }
    });
    mobile.addEventListener('change', sync);
    sync();
})();

/* Progressive enhancement: link to real curriculum headings, without changing stored content. */
(() => {
    const content = document.querySelector('.sd-cv-copy .sd-content');
    const index = document.querySelector('.sd-cv-index');
    if (!content || !index) return;
    const list = index.querySelector('ul');
    if (!list) return;
    const headings = [...content.querySelectorAll('h2')].filter(h => h.textContent.trim());
    if (headings.length < 2) return;
    const occupied = new Set([...document.querySelectorAll('[id]')].map(el => el.id));
    let sequence = 0;
    for (const heading of headings) {
        if (!heading.id) {
            let id;
            do { id = 'sd-cv-section-' + (++sequence); } while (occupied.has(id));
            heading.id = id;
            occupied.add(id);
        }
        if (document.getElementById(heading.id) !== heading) continue;
        const li = document.createElement('li');
        const a = document.createElement('a');
        a.setAttribute('href', '#' + encodeURIComponent(heading.id));
        a.textContent = heading.textContent.trim();
        li.appendChild(a);
        list.appendChild(li);
    }
    if (list.children.length >= 2) index.hidden = false;
})();
