/**
 * Kalkulator estimasi harga — kerangka.
 * Pemilik: Anggota 3.
 *
 * Kontrak markup (lihat README.md bagian 7):
 * - form[data-kalkulator]
 * - select#id_paket dengan option[data-harga][data-jenis]
 * - input#berat (kiloan)
 * - input#jumlah_item (satuan)
 * - output#estimasi_harga
 *
 * TODO Anggota 3:
 * 1. Tampilkan input berat atau jumlah_item sesuai data-jenis.
 * 2. Hitung harga * kuantitas saat paket/input berubah.
 * 3. Format hasil sebagai Rupiah (id-ID).
 * 4. Tangani input kosong, negatif, desimal koma, dan pembulatan.
 * 5. Pastikan submit tetap bisa dilakukan tanpa JavaScript (server validasi).
 */
(() => {
    'use strict';

    const form = document.querySelector('[data-kalkulator]');
    if (!form) return;

    const paket = form.querySelector('#id_paket');
    const berat = form.querySelector('#berat');
    const jumlahItem = form.querySelector('#jumlah_item');
    const output = form.querySelector('#estimasi_harga');

    if (!paket || !berat || !jumlahItem || !output) return;

    // TODO: implementasi kalkulator di sini.
    // Contoh alur:
    // const opsi = paket.options[paket.selectedIndex];
    // const harga = Number(opsi.dataset.harga || 0);
    // const jenis = opsi.dataset.jenis || '';
    // ... hitung dan tampilkan.
})();
