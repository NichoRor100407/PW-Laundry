/**
 * Kalkulator estimasi harga.
 * Pemilik: Anggota 3.
 *
 * Kontrak markup (lihat README.md bagian 7):
 * - form[data-kalkulator]
 * - select#id_paket dengan option[data-harga][data-jenis]
 * - input#berat (kiloan)
 * - input#jumlah_item (satuan)
 * - output#estimasi_harga
 *
 * Perilaku:
 * 1. Tampilkan input berat atau jumlah_item sesuai data-jenis paket.
 * 2. Hitung harga * kuantitas saat paket/input berubah.
 * 3. Format hasil sebagai Rupiah (id-ID).
 * 4. Input kosong, negatif, atau tidak valid dianggap 0.
 * 5. Server tetap menghitung ulang total saat order disimpan.
 */
(() => {
    'use strict';

    const form = document.querySelector('[data-kalkulator]');
    if (!form) return;

    const paket = form.querySelector('#id_paket');
    const berat = form.querySelector('#berat');
    const jumlahItem = form.querySelector('#jumlah_item');
    const grupBerat = form.querySelector('#grup-berat');
    const grupJumlahItem = form.querySelector('#grup-jumlah-item');
    const output = form.querySelector('#estimasi_harga');

    if (!paket || !berat || !jumlahItem || !output) return;

    /**
     * Ubah input teks menjadi angka. Menerima desimal koma maupun titik.
     */
    const parseAngka = (nilai) => {
        const teks = String(nilai ?? '').trim().replace(',', '.');

        if (teks === '') return 0;

        const angka = Number(teks);

        return Number.isFinite(angka) ? angka : 0;
    };

    const formatRupiah = (angka) => {
        const bulat = Math.round(angka);
        const teks = Math.abs(bulat).toLocaleString('id-ID', {
            maximumFractionDigits: 0,
        });

        return `${bulat < 0 ? '-' : ''}Rp ${teks}`;
    };

    const opsiTerpilih = () => paket.options[paket.selectedIndex] ?? null;

    /**
     * Number input pada browser ber-locale en-US mengabaikan koma. Ubah
     * koma menjadi titik saat diketik/di-paste agar "2,5" tidak jadi "25".
     */
    const sisipkanTeks = (teks) => {
        if (typeof document.execCommand === 'function') {
            document.execCommand('insertText', false, teks);
        }
    };

    berat.addEventListener('keydown', (event) => {
        if (event.key !== ',') return;

        event.preventDefault();
        sisipkanTeks('.');
    });

    berat.addEventListener('paste', (event) => {
        const teks = event.clipboardData?.getData('text') ?? '';

        if (!teks.includes(',')) return;

        event.preventDefault();
        sisipkanTeks(teks.replace(',', '.'));
    });

    const perbarui = () => {
        const opsi = opsiTerpilih();
        const jenis = opsi?.dataset.jenis ?? '';
        const harga = parseAngka(opsi?.dataset.harga ?? 0);
        const kiloan = jenis === 'kiloan';
        const satuan = jenis === 'satuan';

        if (grupBerat) grupBerat.hidden = !kiloan;
        if (grupJumlahItem) grupJumlahItem.hidden = !satuan;

        let kuantitas = 0;

        if (kiloan) {
            kuantitas = parseAngka(berat.value);
        } else if (satuan) {
            kuantitas = Math.trunc(parseAngka(jumlahItem.value));
        }

        if (!Number.isFinite(kuantitas) || kuantitas <= 0) {
            kuantitas = 0;
        }

        const total = harga > 0 ? harga * kuantitas : 0;

        output.textContent = formatRupiah(total);
    };

    paket.addEventListener('change', perbarui);
    berat.addEventListener('input', perbarui);
    jumlahItem.addEventListener('input', perbarui);

    perbarui();
})();
