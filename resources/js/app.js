import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

Alpine.plugin(focus);

window.Alpine = Alpine;

window.formatThousands = (value) => {
    const digits = String(value ?? '').replace(/\D/g, '').replace(/^0+(?=\d)/, '');
    return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};

window.parseThousands = (value) => parseInt(String(value ?? '').replace(/\D/g, ''), 10) || 0;

window.rupiah = (value) => 'Rp' + window.formatThousands(Math.abs(value));

// Cegah submit ganda: tombol yang menekan submit langsung dimatikan dan diberi label proses.
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form.method.toLowerCase() === 'get') {
        return;
    }
    if (form.dataset.submitting) {
        event.preventDefault();
        return;
    }
    form.dataset.submitting = '1';
    const button = event.submitter;
    if (button) {
        button.disabled = true;
        button.textContent = button.dataset.loading || 'Menyimpan...';
    }
});

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});

Alpine.start();
