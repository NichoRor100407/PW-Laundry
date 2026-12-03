(() => {
    'use strict';

    const form = document.querySelector('[data-kalkulator]');
    if (!form) return;

    const paketSelect = form.querySelector('#id_paket');
    const beratGroup = form.querySelector('#grup-berat');
    const jumlahGroup = form.querySelector('#grup-jumlah-item');
    const beratInput = form.querySelector('#berat');
    const jumlahInput = form.querySelector('#jumlah_item');
    const output = form.querySelector('#estimasi_harga');
    const unitOutput = form.querySelector('[data-preview-unit]');
    const priceOutput = form.querySelector('[data-preview-price]');

    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    function parseDecimal(value) {
        if (typeof value !== 'string') value = String(value ?? '');
        let normalized = value.trim().replace(/\s/g, '');
        if (!normalized) return 0;

        // Input HTML dapat berisi koma saat pengguna mengetik desimal lokal.
        if (normalized.includes(',') && normalized.includes('.')) {
            // Format 1.250,5 -> 1250.5
            normalized = normalized.replace(/\./g, '').replace(',', '.');
        } else {
            normalized = normalized.replace(',', '.');
        }

        const parsed = Number(normalized);
        return Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
    }

    function getSelectedPackage() {
        const option = paketSelect?.selectedOptions?.[0];
        if (!option || !option.value) return { price: 0, type: '' };

        const price = parseDecimal(option.dataset.harga || '0');
        const type = option.dataset.jenis || '';
        return { price, type };
    }

    function updateCalculator() {
        const { price, type } = getSelectedPackage();
        const isKiloan = type === 'kiloan';
        const isSatuan = type === 'satuan';

        beratGroup.hidden = !isKiloan;
        jumlahGroup.hidden = !isSatuan;

        beratInput.disabled = !isKiloan;
        beratInput.required = isKiloan;
        jumlahInput.disabled = !isSatuan;
        jumlahInput.required = isSatuan;

        const quantity = isKiloan
            ? parseDecimal(beratInput.value)
            : (isSatuan ? Math.floor(parseDecimal(jumlahInput.value)) : 0);

        // Pembulatan dua desimal mengikuti pembulatan nominal uang.
        const total = Math.round((price * quantity + Number.EPSILON) * 100) / 100;

        if (output) output.textContent = rupiah.format(total);
        if (unitOutput) unitOutput.textContent = isKiloan ? 'kg' : (isSatuan ? 'pcs' : '—');
        if (priceOutput) priceOutput.textContent = rupiah.format(price);
    }

    paketSelect?.addEventListener('change', updateCalculator);
    beratInput?.addEventListener('input', updateCalculator);
    jumlahInput?.addEventListener('input', updateCalculator);

    updateCalculator();
})();