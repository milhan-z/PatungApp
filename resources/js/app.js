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

Alpine.data('expenseForm', (config) => ({
    members: config.members,
    amountText: window.formatThousands(config.amount),
    title: config.title,
    categoryId: String(config.categoryId ?? ''),
    split: config.split,
    participants: config.participants.map(String),
    shareTexts: Object.fromEntries(config.members.map((m) => [m.id, window.formatThousands(config.shares[m.id] ?? '')])),
    receiptPreview: null,

    get amount() {
        return window.parseThousands(this.amountText);
    },
    // Sama dengan BalanceService::splitEqually: sisa Rp1 diberikan ke id terkecil lebih dulu.
    get equalShares() {
        const ids = this.participants.map(Number).sort((a, b) => a - b);
        if (!ids.length) return {};
        const base = Math.floor(this.amount / ids.length);
        const remainder = this.amount % ids.length;
        return Object.fromEntries(ids.map((id, index) => [id, base + (index < remainder ? 1 : 0)]));
    },
    get exactTotal() {
        return this.members.reduce((sum, m) => sum + window.parseThousands(this.shareTexts[m.id]), 0);
    },
    get remaining() {
        return this.amount - this.exactTotal;
    },
    // Alasan tombol simpan belum aktif; kosong berarti form siap disimpan.
    get missing() {
        if (this.amount < 500) return 'Isi total pengeluaran, minimal Rp500.';
        if (!this.title.trim()) return 'Isi untuk apa pengeluaran ini.';
        if (!this.categoryId) return 'Pilih kategori.';
        if (this.split === 'equal') return this.participants.length ? '' : 'Pilih minimal satu orang yang ikut patungan.';
        if (this.remaining > 0) return 'Masih ada ' + this.format(this.remaining) + ' yang belum dibagi.';
        if (this.remaining < 0) return 'Bagian tiap orang melebihi total ' + this.format(-this.remaining) + '.';
        return '';
    },
    get valid() {
        return this.missing === '';
    },
    format(value) {
        return window.rupiah(value);
    },
    onAmount(event) {
        this.amountText = window.formatThousands(event.target.value);
        event.target.value = this.amountText;
    },
    onShare(id, event) {
        this.shareTexts[id] = window.formatThousands(event.target.value);
        event.target.value = this.shareTexts[id];
    },
    fillRemaining(id) {
        const current = window.parseThousands(this.shareTexts[id]);
        this.shareTexts[id] = window.formatThousands(Math.max(0, current + this.remaining));
    },
    previewReceipt(event) {
        const file = event.target.files[0];
        this.receiptPreview = file && file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
    },
}));

Alpine.start();
