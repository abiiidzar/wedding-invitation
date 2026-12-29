for (const picker of document.querySelectorAll('[data-color-picker]')) {
    const card = picker.closest('article');
    const links = card ? card.querySelectorAll('a') : document.querySelectorAll('[data-demo-links] a');
    function selectColor(input) {
        picker.querySelector('span').textContent = input.getAttribute('aria-label');
        for (const link of links) {
            const url = new URL(link.href);
            url.searchParams.set('variant', input.value);
            link.href = url;
        }
        if (card) {
            const image = card.querySelector('.cover img');
            image.hidden = false;
            image.nextElementSibling.hidden = true;
            image.src = input.dataset.previewSrc;
        } else {
            document.documentElement.dataset.variant = input.value;
            const url = new URL(location.href);
            url.searchParams.set('variant', input.value);
            history.replaceState(history.state, '', url);
        }
    }
    picker.addEventListener('change', event => selectColor(event.target));
    window.addEventListener('pageshow', () => {
        const selected = picker.querySelector(':checked');
        if (selected && !selected.defaultChecked) selectColor(selected);
    });
}
