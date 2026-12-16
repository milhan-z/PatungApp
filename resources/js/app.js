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

Alpine.data('codeInput', (initial = '') => ({
    boxes: Array.from({ length: 6 }, (_, i) => (initial[i] || '').toUpperCase()),
    get code() {
        return this.boxes.join('');
    },
    clean(value) {
        return String(value).toUpperCase().replace(/[^A-Z0-9]/g, '');
    },
    box(index) {
        return this.$refs.row.querySelectorAll('input')[index];
    },
    onInput(index, event) {
        const chars = this.clean(event.target.value);
        if (chars.length > 1) {
            this.fill(index, chars);
            return;
        }
        this.boxes[index] = chars;
        event.target.value = chars;
        if (chars && index < 5) {
            this.box(index + 1).focus();
        }
    },
    onBackspace(index, event) {
        if (!this.boxes[index] && index > 0) {
            event.preventDefault();
            this.boxes[index - 1] = '';
            this.box(index - 1).focus();
        }
    },
    onPaste(index, event) {
        this.fill(index, this.clean(event.clipboardData.getData('text')));
    },
    fill(start, chars) {
        const from = chars.length >= 6 ? 0 : start;
        [...chars].slice(0, 6 - from).forEach((char, offset) => {
            this.boxes[from + offset] = char;
        });
        this.box(Math.min(from + chars.length, 5)).focus();
    },
}));

Alpine.data('copyText', (text) => ({
    copied: false,
    async copy() {
        try {
            await navigator.clipboard.writeText(text);
        } catch {
            const area = document.createElement('textarea');
            area.value = text;
            document.body.appendChild(area);
            area.select();
            document.execCommand('copy');
            area.remove();
        }
        this.copied = true;
        setTimeout(() => (this.copied = false), 2000);
    },
}));

Alpine.start();
