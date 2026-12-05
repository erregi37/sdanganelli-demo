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
