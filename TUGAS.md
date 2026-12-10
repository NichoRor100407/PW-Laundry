# Laporan Pembagian Tugas — 3 Orang

**Proyek:** Sistem Manajemen Pesanan Jasa Laundry Kiloan & Satuan
**Aplikasi:** RUNISI LAUNDRY
**Stack:** PHP Native, MySQL/MariaDB, HTML, CSS, JavaScript vanilla
**Status akhir:** Selesai dan sudah diuji
**Tanggal pembaruan:** 10 Desember 2026

---

## 1. Ringkasan akhir

| Anggota | Peran | Status | Hasil utama |
|---------|-------|--------|-------------|
| **Anggota 1** | Database, Model & Master Data | **Selesai** | Schema, seed, model PDO, CRUD pelanggan dan paket, validasi data |
| **Anggota 2** | Controller & Business Logic | **Selesai** | Login, order, nota, status, dashboard, CSRF, validasi server |
| **Anggota 3** | View, CSS & JavaScript | **Selesai** | Layout, form, kalkulator, nota cetak, tampilan responsif, palet warna |

Alur utama **login → order → nota → update status → cek status publik** sudah
berjalan end-to-end. Seluruh fitur wajib dan fitur pendukung sudah diimplementasikan.

---

## 2. Prinsip pembagian

Pembagian mengikuti tiga pilar requirement:

1. **Database & Model** → Anggota 1
2. **Controller & Business Logic** → Anggota 2
3. **View, CSS & JavaScript** → Anggota 3

Setiap anggota memiliki area file utama sendiri agar pekerjaan tidak saling
menimpa. Integrasi, pengujian, dan presentasi tetap dilakukan bersama.

| Anggota | Area file utama |
|---------|-----------------|
| **Anggota 1** | `database/`, `config/database.php`, `models/`, `docs/ERD.md` |
| **Anggota 2** | `controllers/`, entry file root, `helpers/` |
| **Anggota 3** | `views/`, `assets/css/`, `assets/js/`, `assets/img/` |

---

## 3. Checklist akhir per anggota

### Anggota 1 — Database, Model & Master Data

**Fokus:** data tersimpan benar, relasi konsisten, query aman.

- [x] Finalisasi ERD di `docs/ERD.md`.
- [x] Membuat `database/laundry_db.sql` berisi tabel inti `pelanggan`,
      `paket_layanan`, dan `order_laundry`.
- [x] Menambahkan tabel `users` untuk 3 akun pengelola dengan password hash.
- [x] Menambahkan PK, FK, `UNIQUE(nomor_nota)`, index status/tanggal, serta kolom
      `berat` dan `jumlah_item`.
- [x] Menyediakan data contoh: 3 pelanggan, 6 paket layanan, dan 3 order.
- [x] Mengatur koneksi PDO di `config/database.php` dengan
      `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES = false`, dan
      charset `utf8mb4`.
- [x] Melengkapi base model `models/Model.php` dengan operasi dasar
      `all`, `find`, `delete`, dan `count`.
- [x] Mengimplementasikan `models/Pelanggan.php`:
      `cari()`, `simpan()`, `ubah()`, `hapus()`.
- [x] Mengimplementasikan `models/PaketLayanan.php`:
      `semua()`, `aktif()`, `find()`, `simpan()`, `ubah()`, `setAktif()`.
- [x] Mengimplementasikan `models/OrderLaundry.php`:
      `buat()`, `find()`, `findDetail()`, `findByNomorNota()`,
      `semuaDenganFilter()`, `ubahStatus()`, `ringkasanDashboard()`.
- [x] Mengimplementasikan `models/User.php`:
      `findByUsername()`, `verifikasi()`, `ubahPassword()`.
- [x] Memastikan seluruh query yang menerima input memakai prepared statement.
- [x] Memastikan `berat` hanya terisi untuk paket kiloan dan `jumlah_item` hanya
      terisi untuk paket satuan.
- [x] Melengkapi pengelolaan data pelanggan dan paket layanan, termasuk validasi,
      pencarian, dan proteksi data yang masih berelasi.

**Hasil:** import SQL berhasil, relasi berjalan, CRUD model teruji, dan data seed
dapat digunakan untuk demo.

---

### Anggota 2 — Controller & Business Logic

**Fokus:** alur request, validasi, perhitungan, nota, dan status.

- [x] Membuat seluruh entry file root:
      `index.php`, `pelanggan.php`, `paket.php`, `order.php`,
      `order-baru.php`, `order-detail.php`, `nota.php`, `cek-status.php`,
      `update-status.php`, `login.php`, `logout.php`, dan `reset-password.php`.
- [x] `AuthController`: login 3 akun, logout, reset password, session guard,
      dan CSRF.
- [x] `DashboardController`: ringkasan order hari ini, order aktif, pendapatan
      berdasarkan tanggal pilihan, dan pendapatan bulan ini.
- [x] `PelangganController`: list, pencarian, form, simpan, ubah, dan hapus.
- [x] `PaketController`: list, form, simpan, ubah, serta aktif/nonaktif paket.
- [x] `OrderController`:
  - [x] validasi pelanggan dan paket aktif,
  - [x] validasi kuantitas sesuai jenis paket,
  - [x] menghitung total di server dengan rumus
        `round(harga_satuan × kuantitas, 2)`,
  - [x] membuat `nomor_nota` dalam transaksi dengan retry jika benturan,
  - [x] menyimpan snapshot `harga_satuan`,
  - [x] redirect ke nota setelah order berhasil disimpan (PRG).
- [x] `StatusController`:
  - [x] `cek()`: trim, uppercase, validasi format, dan pencarian exact match,
  - [x] `perbarui()`: validasi status, update status, dan pengelolaan
        `tanggal_selesai`.
- [x] Semua POST memakai `csrf_field()` dan `verify_csrf()`.
- [x] Flash message sukses/gagal dan old input saat validasi gagal.
- [x] Redirect/empty state jika order atau nota tidak ditemukan.
- [x] Menjaga agar halaman admin hanya bisa dibuka setelah login, sementara
      halaman cek status tetap publik.

**Hasil:** alur order → nota → update status → cek status berjalan end-to-end,
validasi menolak input salah, dan request POST tanpa CSRF ditolak.

---

### Anggota 3 — View, CSS & JavaScript

**Fokus:** tampilan jelas, form nyaman, kalkulator akurat, dan nota siap cetak.

- [x] Layout admin: `views/layouts/header.php`, `sidebar.php`, dan `footer.php`.
- [x] Dashboard: kartu ringkasan, filter tanggal, dan tabel order terbaru.
- [x] Pelanggan: tabel, pencarian, form tambah/ubah, dan konfirmasi hapus.
- [x] Paket: tabel, badge jenis, form tambah/ubah, dan tombol aktif/nonaktif.
- [x] Order: tabel, filter status, form order baru, detail, dan timeline status.
- [x] `views/order/create.php`: select pelanggan, select paket dengan
      `data-harga`/`data-jenis`, input berat/jumlah, dan preview total.
- [x] `assets/js/kalkulator.js`: menampilkan input sesuai jenis paket, menghitung
      otomatis, memformat Rupiah, dan menangani input kosong atau desimal koma.
- [x] `views/nota/print.php`: nota rapi, identitas toko, rincian, total, tombol
      cetak, dan aturan `@media print` ukuran A5.
- [x] `views/status/cek.php` dan `hasil.php`: form publik mobile-friendly serta
      timeline status.
- [x] `assets/css/style.css`: variabel warna, layout, tabel, badge, form, tombol,
      responsive, dan print.
- [x] Empty state, pesan error, dan flash message pada seluruh halaman.
- [x] Login, reset password, dan halaman publik ikut ditata.
- [x] Palet warna akhir: primary `#2E6F5E`, aksen `#E07A5F`, latar `#FAF8F5`
      dan `#FFFFFF`, teks `#1F2937`.
- [x] Audit responsif pada lebar 1440px, 1024px, dan 390px.

**Hasil:** semua halaman dapat dibuka, kalkulator berubah real-time, nota tercetak
rapi, halaman cek status nyaman dipakai di HP, dan tidak ada overflow horizontal
maupun error console.

---

## 4. Hasil integrasi dan pengujian akhir

| Pengujian | Hasil |
|-----------|-------|
| PHP lint seluruh file | **43 file, 0 error** |
| Functional HTTP test suite 1 | **31 PASS, 0 FAIL** |
| Functional HTTP test suite 2 | **19 PASS, 0 FAIL** |
| Login 3 akun (`ruben`, `nico`, `shidqi`) | **Berhasil** |
| Alur status 6 tahap | **Berhasil** |
| Cek status publik | **Berhasil** |
| Revert status dari `diambil` | `tanggal_selesai` kembali kosong |
| Request POST tanpa CSRF | **Ditolak (403)** |
| Halaman admin tanpa login | **Dialihkan ke login** |
| Import ulang `database/laundry_db.sql` | **Berhasil** |
| Audit tampilan desktop dan mobile | **Tidak ada overflow atau error console** |
| Cetak nota A5 | **Berhasil** |

Fitur yang sudah teruji:

- login, logout, session guard, dan reset password,
- CRUD pelanggan dan paket layanan,
- pembuatan order kiloan dan satuan,
- perhitungan total di server,
- pembuatan nomor nota otomatis,
- pencarian dan filter order,
- pembaruan status cucian,
- pencarian status publik berdasarkan nomor nota,
- dashboard pendapatan per tanggal,
- nota siap cetak,
- validasi server-side dan proteksi CSRF.

---

## 5. Keputusan teknis final

1. **Status cucian** dapat diperbarui ke tahap mana pun sesuai kondisi sebenarnya,
   termasuk dikembalikan bila terjadi koreksi. Saat status menjadi `diambil`,
   `tanggal_selesai` diisi; jika status dimundurkan, `tanggal_selesai` dikosongkan.
2. **Paket layanan tidak dihapus**, tetapi dinonaktifkan. Tujuannya agar order lama
   tetap memiliki referensi paket yang valid.
3. **Pelanggan yang masih memiliki order tidak dapat dihapus** untuk menjaga
   integritas riwayat transaksi.
4. **Harga satuan disimpan sebagai snapshot** di order, sehingga perubahan tarif
   paket tidak mengubah total order lama.
5. **Nomor nota** dibuat otomatis dengan format `LDR-YYYYMMDD-XXXX` dan dijaga
   `UNIQUE`.
6. **Total biaya selalu dihitung ulang di server**. JavaScript hanya menampilkan
   estimasi.
7. **Dashboard** menerima filter `?tanggal=YYYY-MM-DD`, dengan default hari ini.
   Tanggal tidak valid kembali ke hari ini dan tanggal masa depan tidak dapat dipilih.
8. **Akun pengelola** berjumlah tepat 3, password disimpan sebagai hash, dan
   password tidak pernah ditampilkan. Penggantian password dilakukan melalui
   halaman reset.

---

## 6. Pembagian materi presentasi

| Anggota | Materi yang dijelaskan |
|---------|------------------------|
| **Anggota 1** | ERD, struktur tabel, relasi, seed, model PDO, keamanan query, integritas data |
| **Anggota 2** | Alur login, pembuatan order, perhitungan total, nota, status, dashboard, CSRF |
| **Anggota 3** | Layout, form, kalkulator JavaScript, responsive, nota cetak, palet warna |

**Urutan demo yang disarankan:**

1. Login menggunakan salah satu akun.
2. Tampilkan dashboard dan filter pendapatan harian.
3. Tambah pelanggan dan paket layanan.
4. Buat order kiloan atau satuan.
5. Tunjukkan nota dan nomor nota.
6. Perbarui status cucian.
7. Buka halaman cek status publik dan cari nomor nota tersebut.
8. Cetak nota.

---

## 7. Definition of Done proyek

- [x] Semua fitur wajib berjalan.
- [x] Tidak ada error atau warning PHP.
- [x] SQL dapat di-import dari nol.
- [x] Form memakai CSRF dan validasi server-side.
- [x] Seluruh output dinamis di-escape.
- [x] Tampilan responsif dan nota dapat dicetak.
- [x] `README.md` sudah diperbarui menjadi panduan penggunaan aplikasi.
- [x] Setiap anggota dapat menjelaskan area kerjanya dan alur aplikasi secara garis besar.
