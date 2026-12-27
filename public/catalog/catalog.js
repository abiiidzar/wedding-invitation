for (const image of document.querySelectorAll('.cover img')) {
    const fallback = () => {
        image.hidden = true;
        image.nextElementSibling.hidden = false;
    };
    image.addEventListener('error', fallback);
    if (image.complete && !image.naturalWidth) fallback();
}

const gallery = document.querySelector('.gallery');
if (gallery) {
    const key = 'catalog:' + JSON.stringify([...gallery.querySelectorAll('article')].map(item => item.id));
    gallery.addEventListener('click', event => {
        const link = event.target.closest('a');
        if (!link) return;
        const article = link.closest('article');
        try {
            sessionStorage.setItem(key, JSON.stringify({ id: article.id, y: scrollY,
                index: [...article.querySelectorAll('a')].indexOf(link) }));
        } catch { /* The fragment still targets the design without storage. */ }
    });
    window.addEventListener('pageshow', event => {
        try {
            const saved = JSON.parse(sessionStorage.getItem(key));
            if (!saved || !(event.persisted || location.hash === '#' + saved.id ||
                performance.getEntriesByType('navigation')[0]?.type === 'back_forward')) return;
            const link = document.getElementById(saved.id)?.querySelectorAll('a')[saved.index];
            // Let native fragment navigation finish before restoring the exact link.
            if (link) requestAnimationFrame(() => requestAnimationFrame(() => {
                link.focus({ preventScroll: true });
                scrollTo(0, saved.y);
            }));
        } catch { /* Native history restoration remains available. */ }
    });
}

const summary = document.querySelector('#ringkasan');
if (summary) {
    const sync = () => {
        summary.hidden = document.querySelector('input[name=service_type]:checked')?.value !== summary.dataset.service;
    };
    document.querySelector('form').addEventListener('change', sync);
    window.addEventListener('pageshow', sync);
    const copy = summary.querySelector('button');
    if (copy) {
        copy.hidden = false;
        copy.addEventListener('click', async () => {
            const text = summary.querySelector('textarea');
            const status = summary.querySelector('[role=status]');
            try {
                await navigator.clipboard.writeText(text.value);
                status.textContent = 'Draf disalin.';
            } catch {
                text.select();
                status.textContent = 'Pilih Salin pada teks yang disorot.';
            }
        });
    }
}
