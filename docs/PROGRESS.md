# Progress Report — LaundryKu

**Tanggal:** 4 Desember 2026
**Proyek:** Sistem Manajemen Pesanan Jasa Laundry Kiloan & Satuan
**Stack:** PHP Native, MySQL/MariaDB, HTML, CSS, JavaScript vanilla
**Tim:** 3 orang

---

## 1. Ringkasan Status

| Anggota | Peran | Status | Keterangan |
|---------|-------|--------|------------|
| **Anggota 1** | Database, Model & Master Data | **Selesai** | Schema, seed, model PDO, CRUD pelanggan & paket, validasi |
| **Anggota 2** | Controller & Business Logic | **Selesai (fitur inti)** | Order, nota, status, dashboard; sudah di-merge ke `main` |
| **Anggota 3** | View, CSS & JavaScript | **Selesai (fitur inti)** | Layout, form, kalkulator, nota cetak, responsive; sudah di-merge |

Alur utama **order → nota → update status → cek status** sudah berjalan end-to-end
setelah integrasi ketiga bagian.

---

## 2. Progress Anggota 1 — Database, Model & Master Data

### 2.1 Ruang lingkup

Anggota 1 bertanggung jawab pada fondasi data: struktur database, koneksi PDO,
model query, serta modul master data pelanggan dan paket layanan.

### 2.2 Deliverables

| No | Deliverable | File | Status |
|----|-------------|------|--------|
| 1 | ERD dan catatan relasi | `docs/ERD.md` | Selesai |
| 2 | Schema 3 tabel + relasi + seed | `database/laundry_db.sql` | Selesai |
| 3 | Koneksi PDO aman | `config/database.php` | Selesai |
| 4 | Base model CRUD | `models/Model.php` | Selesai |
| 5 | Model pelanggan | `models/Pelanggan.php` | Selesai |
| 6 | Model paket layanan | `models/PaketLayanan.php` | Selesai |
| 7 | Model order laundry | `models/OrderLaundry.php` | Selesai |
| 8 | Controller master data pelanggan | `controllers/PelangganController.php` | Selesai |
| 9 | Controller master data paket | `controllers/PaketController.php` | Selesai |
| 10 | Entry point master data | `pelanggan.php`, `paket.php` | Selesai |

### 2.3 Detail implementasi

**Database**

- Tabel `pelanggan`, `paket_layanan`, `order_laundry` dengan PK, FK, dan engine InnoDB.
- `order_laundry.nomor_nota` memakai `UNIQUE KEY` agar nomor nota tidak duplikat.
- Index untuk status, tanggal masuk, pelanggan, dan paket.
- Kolom `berat` (kiloan) dan `jumlah_item` (satuan) dijaga `CHECK` constraint agar
  saling eksklusif.
- `harga_satuan` disimpan sebagai snapshot harga saat order dibuat.
- Data contoh: 3 pelanggan, 6 paket layanan, 3 order.

**Koneksi database**

- PDO dengan `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES = false`,
  dan charset `utf8mb4`.
- Kredensial dapat dioverride lewat environment variable (`DB_HOST`, `DB_NAME`, dll).

**Model**

- `Model.php`: `all()`, `find()`, `delete()`, `count()`.
- `Pelanggan.php`: `cari()`, `simpan()`, `ubah()`, `hapus()`.
- `PaketLayanan.php`: `semua()`, `aktif()`, `find()`, `simpan()`, `ubah()`, `setAktif()`.
- `OrderLaundry.php`: `buat()`, `find()`, `findDetail()`, `findByNomorNota()`,
  `semuaDenganFilter()`, `ubahStatus()`, `ringkasanDashboard()`.
- Seluruh query yang menerima input memakai prepared statement.

**Master data (pengembangan scope Anggota 1)**

- CRUD pelanggan: list + pencarian nama/no HP, tambah, ubah, hapus.
- CRUD paket layanan: list, tambah, ubah, aktif/nonaktif.
- Validasi server-side: nama 3–100 karakter, no HP 8–20 karakter, harga > 0,
  estimasi 1–30 hari, jenis hanya `kiloan`/`satuan`.
- POST memakai CSRF token, flash message, dan old input saat validasi gagal.
- Pelanggan yang masih punya order tidak bisa dihapus (FK `ON DELETE RESTRICT`
  ditangani di controller).

### 2.4 Pengujian

| Uji | Hasil |
|-----|-------|
| `php -l` seluruh file PHP | Lolos (35 file, 0 error) |
| Import schema + seed | Berhasil, 3 tabel terbentuk |
| CRUD model pelanggan & paket | Lolos |
| Query join order + filter status/keyword | Lolos |
| CRUD via HTTP (tambah/ubah/hapus) | Lolos |
| Validasi input salah | Ditolak dengan pesan yang benar |
| CSRF token | POST tanpa token ditolak |
| Halaman master data | HTTP 200, tanpa warning PHP |

### 2.5 Commit terkait

- `7fb186e` — implementasi model `Pelanggan`, `PaketLayanan`, `OrderLaundry`,
  controller master data, dan wiring entry point.

---

## 3. Catatan dan Rencana Lanjutan

- Database saat demo sebaiknya di-import ulang dari `database/laundry_db.sql`
  agar data bersih dan konsisten.
- Sisa pekerjaan bersifat polish: aturan status hanya boleh maju satu tahap,
  respons 404 untuk nota/order yang tidak ditemukan, dan uji tampilan di
  Chrome + Firefox/Edge.
- Checklist Anggota 1 di `TUGAS.md` sudah ditandai selesai.
