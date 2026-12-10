# Pembagian Tugas — 3 Orang

**Proyek:** Sistem Manajemen Pesanan Jasa Laundry Kiloan & Satuan
**Stack:** PHP Native, MySQL/MariaDB, HTML, CSS, JavaScript vanilla

---

## 1. Prinsip Pembagian

Pembagian mengikuti tiga pilar requirement:

1. **Database & Model** → Anggota 1
2. **Controller & Business Logic** → Anggota 2
3. **View, CSS & JavaScript** → Anggota 3

Setiap orang punya **area file utama** sendiri agar tidak saling menimpa. Semua tetap
terlibat di integrasi, testing, dan presentasi.

| Anggota | Peran | Area file utama | Output |
|---------|-------|-----------------|--------|
| **Anggota 1** | Database & Model | `database/`, `config/database.php`, `models/` | ERD, SQL, model PDO, seed |
| **Anggota 2** | Controller & Business Logic | `controllers/`, entry file root, `helpers/` | Alur order, nota, status, validasi |
| **Anggota 3** | View, CSS & JavaScript | `views/`, `assets/` | Layout, form, kalkulator, nota cetak |

> Jangan mengedit area file anggota lain tanpa koordinasi. Perubahan kontrak (nama kolom,
> variabel view, signature method) harus disepakati bertiga.

---

## 2. Detail Tugas

### Anggota 1 — Database & Model (Backbone)

**Fokus:** data tersimpan benar, relasi konsisten, query aman.

**Checklist:**

- [x] Finalisasi ERD di `docs/ERD.md`.
- [x] Rapikan `database/laundry_db.sql`: 3 tabel inti + tabel `users`, PK/FK,
      `UNIQUE(nomor_nota)`, index status/tanggal, kolom `berat` + `jumlah_item`,
      data contoh, dan 3 akun pengelola ber-hash.
- [x] Pastikan `config/database.php` memakai PDO: `ERRMODE_EXCEPTION`,
      `FETCH_ASSOC`, `EMULATE_PREPARES = false`, charset `utf8mb4`.
- [x] Lengkapi `models/Model.php` (base CRUD: `all`, `find`, `delete`, `count`).
- [x] `models/Pelanggan.php`: `cari()`, `simpan()`, `ubah()`, `hapus()`.
- [x] `models/PaketLayanan.php`: `semua()`, `aktif()`, `find()`, `simpan()`,
      `ubah()`, `setAktif()`.
- [x] `models/OrderLaundry.php`: `buat()`, `find()`, `findDetail()`,
      `findByNomorNota()`, `semuaDenganFilter()`, `ubahStatus()`, `ringkasanDashboard()`.
- [x] `models/User.php`: `findByUsername()`, `verifikasi()`, `ubahPassword()`.
- [x] Semua query memakai prepared statement; tidak ada input masuk ke SQL string.
- [x] Uji query lewat phpMyAdmin atau skrip PHP sederhana.
- [x] Pastikan `berat` hanya untuk kiloan dan `jumlah_item` hanya untuk satuan
      (validasi tambahan di controller).

**Definition of Done:** import SQL bersih, relasi jalan, CRUD model teruji, tidak ada
query error, data seed bisa dipakai untuk demo.

> **Progress per 4 Desember 2026:** seluruh checklist Anggota 1 selesai. Rincian
> deliverable dan bukti pengujian ada di [`docs/PROGRESS.md`](docs/PROGRESS.md).

---

### Anggota 2 — Controller & Business Logic

**Fokus:** alur request, validasi, perhitungan, nota, status.

**Checklist:**

- [ ] Entry file root: `index.php`, `pelanggan.php`, `paket.php`, `order.php`,
      `order-baru.php`, `order-detail.php`, `nota.php`, `cek-status.php`,
      `update-status.php`, `login.php`, `logout.php`, `reset-password.php`.
- [ ] `AuthController`: login 3 akun, logout, reset password, session + CSRF.
- [ ] `DashboardController`: ringkasan order hari ini, order aktif, pendapatan
      harian berdasarkan tanggal pilihan, dan pendapatan bulan ini.
- [ ] `PelangganController`: list, form, simpan, ubah, hapus (POST + CSRF).
- [ ] `PaketController`: list, form, simpan, ubah, aktif/nonaktif.
- [ ] `OrderController`:
  - [ ] Validasi pelanggan, paket aktif, kuantitas sesuai jenis.
  - [ ] Hitung total **di server**: `round(harga_satuan × kuantitas, 2)`.
  - [ ] Generate `nomor_nota` dalam transaksi + retry jika benturan.
  - [ ] Simpan snapshot `harga_satuan`.
  - [ ] Redirect ke nota/detail setelah sukses (PRG).
- [ ] `StatusController`:
  - [ ] `cek()`: trim + uppercase nomor nota, exact match via prepared statement.
  - [ ] `perbarui()`: validasi status enum, update `status_cucian`,
        isi `tanggal_selesai` saat `diambil`.
- [ ] Semua POST memakai `csrf_field()` dan `verify_csrf()`.
- [ ] Flash message sukses/gagal; simpan old input saat validasi gagal.
- [ ] 404/empty state jika order/nota tidak ditemukan.
- [ ] Pastikan controller mengirim variabel sesuai **Kontrak Integrasi**.

**Aturan validasi minimal:**

| Field | Aturan |
|-------|--------|
| `nama` pelanggan | wajib, 3–100 karakter |
| `no_hp` | wajib, 8–20 karakter, angka/`+`/`-`/spasi |
| `nama_paket` | wajib, maks 100 |
| `jenis` | `kiloan` atau `satuan` |
| `harga` | wajib, angka > 0 |
| `estimasi_hari` | 1–30 |
| `berat` | wajib jika kiloan, angka > 0 |
| `jumlah_item` | wajib jika satuan, bilangan bulat ≥ 1 |
| `catatan` | opsional, maks 500 |

**Definition of Done:** alur order → nota → update status → cek status berjalan
end-to-end, validasi menolak input salah, tidak ada data yang LOLOS tanpa validasi.

---

### Anggota 3 — View, CSS & JavaScript

**Fokus:** tampilan jelas, form nyaman, kalkulator akurat, nota siap cetak.

**Checklist:**

- [ ] Layout admin: `views/layouts/header.php`, `sidebar.php`, `footer.php`.
- [ ] Dashboard: kartu ringkasan + tabel order terbaru.
- [ ] Pelanggan: tabel, pencarian, form tambah/ubah, konfirmasi hapus.
- [ ] Paket: tabel, badge jenis, form tambah/ubah, toggle aktif.
- [ ] Order: tabel + filter status, form order baru, detail + timeline status.
- [ ] `order/create.php`: select pelanggan, select paket dengan
      `data-harga`/`data-jenis`, input berat/jumlah, preview total.
- [ ] `assets/js/kalkulator.js`: tampilkan input sesuai jenis, hitung otomatis,
      format Rupiah, tangani input kosong/desimal koma.
- [ ] `views/nota/print.php`: nota rapi, identitas toko, rincian, total, tombol print,
      `@media print`.
- [ ] `views/status/cek.php` + `hasil.php`: form publik mobile-friendly, timeline status.
- [ ] `assets/css/style.css`: variabel warna, layout, tabel, badge, form, tombol,
      responsive, print.
- [ ] Empty state, pesan error, dan flash message.
- [ ] Uji di Chrome + Firefox/Edge, zoom 100% dan mobile width.

**Definition of Done:** semua halaman bisa dibuka, kalkulator berubah real-time,
nota tercetak rapi, halaman cek status enak dipakai di HP.

---

## 3. Tugas Bersama

- **Hari 1:** kickoff, sepakati ERD + nama kolom + kontrak variabel view.
- **Integrasi:** gabungkan model → controller → view, uji satu alur penuh.
- **Testing:** jalankan checklist di `README.md`, catat bug di issue/chat.
- **Dokumentasi:** update `README.md` bila ada perubahan cara setup.
- **Presentasi:** setiap orang menjelaskan bagiannya + demo alur.

---

## 4. Timeline 4 Minggu

| Minggu | Fokus | Target |
|--------|-------|--------|
| 1 | Perencanaan | ERD final, SQL, wireframe, repo + branch siap |
| 2 | Implementasi paralel | Model selesai; controller dengan data dummy; view + kalkulator |
| 3 | Integrasi | Order → nota → update status → cek status berjalan |
| 4 | Testing & polish | Bug fixing, responsive, nota print, dokumentasi, latihan demo |

**Milestone penting:**

- **Akhir Minggu 1:** schema freeze — nama tabel/kolom tidak berubah tanpa kesepakatan.
- **Akhir Minggu 2:** semua halaman bisa dirender dengan data dummy.
- **Akhir Minggu 3:** satu alur end-to-end sukses.
- **Hari sebelum presentasi:** backup SQL + ZIP project + video demo cadangan.

---

## 5. Alur Kerja Git

Branch:

```text
main        → versi stabil / siap dikumpulkan
develop     → integrasi harian
feat/db-models      → Anggota 1
feat/controllers    → Anggota 2
feat/views-js       → Anggota 3
```

Aturan:

1. `git pull origin develop` sebelum mulai kerja.
2. Commit kecil dengan pesan jelas, contoh:
   `feat(order): hitung total kiloan di server`.
3. Push branch sendiri, buat Pull Request ke `develop`.
4. Minimal 1 reviewer dari anggota lain.
5. Jangan push langsung ke `main`.
6. Selesaikan konflik bersama pemilik file; jangan menimpa pekerjaan orang lain.

---

## 6. Kontrak Integrasi

### 6.1 Variabel controller → view

| View | Variabel |
|------|----------|
| `views/dashboard/index.php` | `$ringkasan`, `$tanggalPendapatan` |
| `views/pelanggan/index.php` | `$pelangganList`, `$keyword` |
| `views/pelanggan/form.php` | `$pelanggan` (array/null), `$errors`, `$old` |
| `views/paket/index.php` | `$paketList` |
| `views/paket/form.php` | `$paket`, `$errors`, `$old` |
| `views/order/index.php` | `$orderList`, `$filter`, `$keyword` |
| `views/order/create.php` | `$pelangganList`, `$paketList`, `$errors`, `$old` |
| `views/order/detail.php` | `$order`, `$statusFlow`, `$errors` |
| `views/status/cek.php` | `$errors`, `$old` |
| `views/status/hasil.php` | `$order` |
| `views/nota/print.php` | `$order` |

Bentuk `$ringkasan` untuk dashboard:

```php
[
  'order_hari_ini'       => int,
  'order_aktif'          => int,   // status belum 'diambil'
  'tanggal_pendapatan'   => string, // Y-m-d pilihan filter
  'pendapatan_harian'    => float,  // total order pada tanggal tsb
  'order_tanggal'        => int,    // jumlah order pada tanggal tsb
  'pendapatan_bulan_ini' => float,
  'order_terbaru'        => array,  // maksimal 5 order
]
```

### 6.2 Helper yang tersedia

`e()`, `url()`, `asset()`, `redirect()`, `rupiah()`, `flash()`, `old()`,
`set_old()`, `clear_old()`, `csrf_token()`, `csrf_field()`, `verify_csrf()`,
`status_flow()`, `status_label()`, `status_badge_class()`.

Auth (`helpers/auth.php`): `auth_user()`, `auth_check()`, `auth_login()`,
`auth_logout()`, `require_login()`, `require_guest()`.

### 6.3 Bentuk data `$order`

Minimal berisi:

```php
[
  'id_order', 'nomor_nota', 'id_pelanggan', 'id_paket',
  'nama_pelanggan', 'no_hp', 'alamat',
  'nama_paket', 'jenis', 'harga_satuan',
  'berat', 'jumlah_item', 'total_biaya',
  'status_cucian', 'tanggal_masuk', 'estimasi_selesai',
  'tanggal_selesai', 'catatan',
]
```

### 6.4 Aturan status

- Nilai valid: `menunggu`, `dicuci`, `dikeringkan`, `disetrika`, `selesai`, `diambil`.
- Minimal: validasi enum saat update.
- Nilai tambah: hanya boleh maju satu tahap.
- `tanggal_selesai` diisi saat status `diambil`; dikosongkan jika status dimundurkan.

---

## 7. Definition of Done Proyek

- [ ] Semua fitur wajib berjalan.
- [ ] Tidak ada error/warning PHP.
- [ ] SQL bisa di-import dari nol.
- [ ] Form memakai CSRF dan validasi server-side.
- [ ] Output di-escape.
- [ ] Tampilan responsive dan nota bisa dicetak.
- [ ] `README.md` sesuai kondisi akhir.
- [ ] Setiap anggota bisa menjelaskan kode di area yang bukan miliknya secara garis besar.
