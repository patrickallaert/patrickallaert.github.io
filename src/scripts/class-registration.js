import QRCode from 'qrcode';

const form = document.querySelector('#class-registration');
const application = document.querySelector('#application');
const [first, firstRole, second, secondRole] = form.querySelectorAll('.groups select');
const plan = form.querySelector('#class-plan');
const supporter = form.querySelector('#supporter-rate');
const option = form.elements.namedItem('entry.1231240150');
const plans = JSON.parse(form.dataset.plans);
const planDescription = form.querySelector('[data-plan-description]');
const output = form.querySelector('output');
const button = application.querySelector('button');
const directLink = application.querySelector('[data-registration-link]');
const status = application.querySelector('[data-registration-status]');
const frame = application.querySelector('iframe');
const desktop = window.matchMedia('(min-width: 42rem)');
const secondGroup = second.closest('fieldset');
const payment = document.querySelector('#bank-transfer');
const selectionAmount = payment.querySelector('[data-selection-amount]');
const amountNotice = payment.querySelector('[data-amount-notice]');
const amount = payment.querySelector('[data-amount]');
const iban = payment.querySelector('[data-iban]').textContent.replaceAll(' ', '');
const qr = payment.querySelector('figure');
const copyStatus = payment.querySelector('[data-copy-status]');

const updateQr = () => {
    qr.hidden = !desktop.matches || !payment.open || selectionAmount.hidden;
    if (qr.hidden) return;
    const payload = [
        'BCD', '002', '1', 'SCT', payment.querySelector('[data-bic]').textContent,
        payment.querySelector('[data-beneficiary]').textContent, iban, `EUR${amount.textContent}`,
    ].join('\n');
    QRCode.toCanvas(qr.querySelector('canvas'), payload, { errorCorrectionLevel: 'M', scale: 5 })
        .catch(() => { qr.hidden = true; });
};

payment.addEventListener('toggle', updateQr);
desktop.addEventListener('change', updateQr);
payment.addEventListener('click', async event => {
    const copy = event.target.dataset.copy;
    if (!copy) return;
    try {
        await navigator.clipboard.writeText(copy === 'iban' ? iban : amount.textContent);
        copyStatus.textContent = copy === 'iban' ? 'IBAN copied.' : 'Amount copied.';
    } catch {
        copyStatus.textContent = 'Could not copy. Select and copy the value manually.';
    }
});

const selectionUrl = () => {
    const url = new URL(form.action);
    for (const [name, value] of new FormData(form)) {
        if (value) url.searchParams.set(name, value);
    }
    return url;
};

const update = () => {
    firstRole.disabled = !first.value;
    const double = plan.value === 'double';
    secondGroup.hidden = secondGroup.disabled = !double;
    if (!double) second.value = '';
    secondRole.disabled = !second.value;
    if (!second.value) secondRole.value = '';

    const [label, description, standard, support] = plans[plan.value];
    planDescription.textContent = description;
    option.value = `${label} - ${supporter.checked ? 'Supporter' : 'Standard'}`;
    const duplicate = first.value !== '' && first.value === second.value;
    const selections = [[first, firstRole], [second, secondRole]].filter(([group]) => group.value);
    const valid = first.value && (!double || second.value) && !duplicate && selections.every(([, role]) => role.value);
    button.disabled = !valid;
    directLink.hidden = !valid;
    if (valid) directLink.href = selectionUrl();

    const summary = selections.map(([group, role]) => {
        const line = document.createElement('span');
        line.textContent = `${group.value}${role.value ? ` (${role.value})` : ''} · ${group.selectedOptions[0].dataset.venue}`;
        return line;
    });
    const total = document.createElement('strong');
    amount.textContent = supporter.checked ? support : standard;
    total.textContent = `Total: €${amount.textContent}`;
    selectionAmount.hidden = amountNotice.hidden = !valid;
    copyStatus.textContent = '';
    updateQr();
    if (duplicate) {
        output.textContent = 'Choose two different classes.';
    } else if (selections.length) {
        output.replaceChildren(...summary, total);
    } else {
        output.textContent = 'Choose a class to see your total.';
    }
};

form.addEventListener('change', () => {
    update();
    if (!frame.hidden) {
        frame.hidden = true;
        frame.removeAttribute('src');
        status.textContent = 'Selection changed. Continue again to open the form with your new choices.';
    }
});

form.addEventListener('submit', event => {
    event.preventDefault();
    if (button.disabled) return;
    const url = selectionUrl();
    if (!desktop.matches) {
        window.open(url, '_blank', 'noopener');
        return;
    }

    url.searchParams.set('embedded', 'true');
    if (frame.src !== url.href) frame.src = url.href;
    frame.hidden = false;
    status.textContent = second.value
        ? 'Both classes are prefilled. Your choices are shown in the summary above.'
        : 'Your class, role and registration option are prefilled below.';
    status.focus();
});

update();
form.hidden = false;
button.hidden = false;
payment.querySelector('[data-copy="iban"]').hidden = false;
