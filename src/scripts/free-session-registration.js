const form = document.querySelector('#free-session-registration');
const button = form.querySelector('button');
const container = form.closest('.free-intro-registration');
const frame = container.querySelector('iframe');
const directLink = container.querySelector('[data-registration-link]');
const status = container.querySelector('[data-registration-status]');
const desktop = window.matchMedia('(min-width: 42rem)');

const selectionUrl = () => {
    const url = new URL(form.action);
    url.search = new URLSearchParams(new FormData(form));
    return url;
};

const updateSelection = () => {
    const url = selectionUrl();
    button.disabled = !url.search;
    directLink.href = url.href;

    if (!frame.hidden) {
        url.searchParams.set('embedded', 'true');
        status.textContent = frame.src === url.href
            ? ''
            : 'Selection changed. Continue again to update the form below.';
    }
};

for (const input of form.elements) {
    if (input.type === 'checkbox') input.addEventListener('change', updateSelection);
}

form.addEventListener('submit', event => {
    if (!desktop.matches) return;

    event.preventDefault();
    const url = selectionUrl();
    url.searchParams.set('embedded', 'true');
    if (frame.src !== url.href) frame.src = url.href;
    frame.hidden = false;
    status.textContent = 'Your selected sessions are prefilled below.';
    status.focus();
});

updateSelection();
