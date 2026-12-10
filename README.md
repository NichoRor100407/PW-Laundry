# LaundryKu — Sistem Manajemen Pesanan Jasa Laundry

Tugas Rancang mata kuliah **Pemrograman Web** — PHP Native + MySQL/MariaDB.

Aplikasi admin untuk mengelola pelanggan, paket layanan, pesanan laundry kiloan/satuan,
nota, dan tahapan status cucian. Pelanggan dapat mengecek status melalui form publik
berdasarkan nomor nota.

Panel admin dilindungi login. Dashboard menampilkan pemasukan **per tanggal** yang
bisa dipilih, sehingga pemilik usaha dapat melihat pendapatan harian tertentu.

> **Status repo: fitur inti sudah diimplementasikan.** Alur login → order → nota →
> update status → cek status berjalan. Panduan pengujian ada di bagian bawah.

---

## 1. Fitur Wajib

| No | Requirement | Implementasi |
|----|-------------|--------------|
| 1 | Database & Model | Tabel `pelanggan`, `paket_layanan`, `order_laundry`; model memakai PDO prepared statement |
| 2 | Controller | Pembuatan nota, pencarian status berdasarkan nomor nota, pembaruan tahapan cucian |
| 3 | View & JavaScript | Kalkulator estimasi harga otomatis saat paket dipilih dan berat/jumlah diketik |

Fitur pendukung: login 3 akun pengelola, reset password, dashboard pemasukan harian,
CRUD pelanggan/paket, filter order, nota siap cetak, timeline status, CSRF, flash
message, dan validasi server-side.

---

## 2. Teknologi

- PHP 8.0+ (disarankan 8.2+)
- MySQL 8 / MariaDB 10.4+
- HTML5, CSS3, JavaScript vanilla
- PDO MySQL
- WAMP / XAMPP / Laragon

Tanpa framework, Composer, atau library eksternal.

---

## 3. Struktur Folder

```text
PW-Laundry/
├── assets/
│   ├── css/style.css
│   ├── img/.gitkeep
│   └── js/kalkulator.js
├── config/
│   ├── app.php                 # APP_NAME, timezone, BASE_URL, error reporting
│   └── database.php            # Koneksi PDO, fungsi db()
├── controllers/
│   ├── AuthController.php      # Login, logout, reset password
│   ├── DashboardController.php
│   ├── OrderController.php
│   ├── PaketController.php
│   ├── PelangganController.php
│   └── StatusController.php
├── database/
│   └── laundry_db.sql          # Schema + data contoh
├── docs/
│   └── ERD.md
├── helpers/
│   ├── auth.php                # Session login, guard, helper auth
│   └── functions.php           # e(), url(), rupiah(), flash(), CSRF, status
├── models/
│   ├── Model.php               # Base model PDO
│   ├── OrderLaundry.php
│   ├── PaketLayanan.php
│   ├── Pelanggan.php
│   └── User.php                # Akun pengelola + verifikasi password
├── views/
│   ├── auth/{login,reset-password}.php
│   ├── dashboard/index.php
│   ├── layouts/{header,sidebar,footer}.php
│   ├── nota/print.php
│   ├── order/{index,create,detail}.php
│   ├── paket/{index,form}.php
│   ├── pelanggan/{index,form}.php
│   └── status/{cek,hasil}.php
├── index.php                   # Dashboard admin (login wajib)
├── login.php                   # Form login pengelola
├── logout.php                  # Handler logout (POST + CSRF)
├── reset-password.php          # Reset password akun yang sedang login
├── pelanggan.php               # CRUD pelanggan
├── paket.php                   # CRUD paket layanan
├── order.php                   # Daftar/filter order
├── order-baru.php              # Form order + kalkulator
├── order-detail.php            # Detail order + update status
├── nota.php                    # Nota siap cetak
├── cek-status.php              # Form publik cek status
├── update-status.php           # Handler POST update status
├── README.md
└── TUGAS.md
```

---

## 4. Cara Menjalankan

1. Letakkan folder di `C:\wamp64\www\PW-Laundry` (atau `htdocs` XAMPP).
2. Jalankan Apache dan MySQL.
3. Import `database/laundry_db.sql` melalui phpMyAdmin:
   - Buka `http://localhost/phpmyadmin`
   - Pilih **Import** → file `database/laundry_db.sql` → **Go**
4. Periksa kredensial di `config/database.php` (default: user `root`, password kosong).
5. Buka `http://localhost/PW-Laundry/`.

`BASE_URL` dideteksi otomatis dari `config/app.php`. Jika folder di-rename, biasanya
tidak perlu diubah. Untuk CLI, `BASE_URL` bernilai kosong.

### URL utama

| URL | Fungsi |
|-----|--------|
| `/login.php` | Login pengelola (3 akun) |
| `/logout.php` | Keluar (POST + CSRF) |
| `/reset-password.php` | Reset password akun yang sedang login |
| `/index.php` | Dashboard admin + pemasukan harian |
| `/pelanggan.php` | Daftar/tambah/ubah pelanggan |
| `/paket.php` | Daftar/tambah/ubah paket |
| `/order.php` | Daftar order + filter |
| `/order-baru.php` | Buat order + kalkulator estimasi |
| `/order-detail.php?id=1` | Detail order + update status |
| `/nota.php?nomor=...` | Nota siap cetak |
| `/cek-status.php` | Form publik cek status (tanpa login) |

### Akun demo

Tabel `users` diisi otomatis oleh `database/laundry_db.sql`:

| Username | Password awal |
|----------|---------------|
| `ruben` | `laundry123` |
| `nico` | `laundry123` |
| `shidqi` | `laundry123` |

Password disimpan sebagai hash (`password_hash()`), tidak pernah ditampilkan di
aplikasi. Untuk mengganti password, login lalu buka **Reset password**. Halaman admin
lain akan mengarahkan ke login bila belum masuk; `cek-status.php` tetap publik.

---

## 5. Arsitektur

```text
Request → entry file (root) → Controller → Model → MySQL
                                   ↓
                                 View
```

Aturan:

- **Entry file** hanya bootstrap, memanggil controller, lalu me-render view.
- **Controller** menangani validasi, perhitungan, redirect, dan flash message.
- **Model** hanya query database; tidak boleh mencetak HTML.
- **View** hanya menampilkan data; tidak boleh query database.
- **Auth** memakai session PHP; `require_login()` melindungi entry file admin dan
  `require_guest()` mencegah halaman login dibuka ulang saat sudah masuk.
- Semua output dinamis di-escape dengan `e()`.
- Semua query memakai prepared statement.
- Total biaya **selalu dihitung ulang di server**; JavaScript hanya untuk preview.

---

## 6. Aturan Data

### Pemasukan dashboard

- Dashboard menerima query `?tanggal=YYYY-MM-DD`; default hari ini.
- Tanggal divalidasi di controller dan model; format tidak valid kembali ke hari ini.
- `pendapatan_harian` = `SUM(total_biaya)` order dengan `DATE(tanggal_masuk) = tanggal`.
- `order_tanggal` = jumlah order pada tanggal tersebut.
- `pendapatan_bulan_ini` tetap ditampilkan sebagai pembanding.

### Status cucian

```text
menunggu → dicuci → dikeringkan → disetrika → selesai → diambil
```

Nilai disimpan di `order_laundry.status_cucian` (ENUM). Label dan badge tersedia di
`helpers/functions.php`: `status_flow()`, `status_label()`, `status_badge_class()`.

### Nomor nota

Format: `LDR-YYYYMMDD-XXXX`, contoh `LDR-20261130-0001`.

- Dibuat otomatis oleh server, bukan input admin.
- `XXXX` adalah urutan order pada hari tersebut.
- Wajib `UNIQUE`; gunakan transaksi dan retry jika terjadi benturan.

### Kiloan vs satuan

| Jenis | Kolom terisi | Rumus |
|-------|--------------|-------|
| `kiloan` | `berat` (kg) | `harga_satuan × berat` |
| `satuan` | `jumlah_item` (pcs) | `harga_satuan × jumlah_item` |

`harga_satuan` disimpan sebagai snapshot saat order dibuat agar nota lama tidak berubah
ketika harga paket diperbarui.

---

## 7. Kontrak Kalkulator (JS)

Markup yang dipakai `assets/js/kalkulator.js`:

```html
<form data-kalkulator method="post" action="order-baru.php">
  <select name="id_paket" id="id_paket">
    <option value="1" data-harga="10000" data-jenis="kiloan">Cuci Setrika</option>
    <option value="4" data-harga="5000" data-jenis="satuan">Kemeja</option>
  </select>

  <input type="number" name="berat" id="berat" step="0.01" min="0.01">
  <input type="number" name="jumlah_item" id="jumlah_item" step="1" min="1">

  <output id="estimasi_harga">Rp 0</output>
  <button type="submit">Simpan Order</button>
</form>
```

Perilaku:

1. Saat paket `kiloan`, tampilkan `#berat` dan sembunyikan `#jumlah_item`.
2. Saat paket `satuan`, tampilkan `#jumlah_item` dan sembunyikan `#berat`.
3. Hitung `harga × kuantitas`, format `Rp 10.000` (locale `id-ID`).
4. Input kosong/negatif → tampilkan `Rp 0`.
5. Server tetap menghitung ulang total; JS tidak boleh dipercaya sebagai sumber data.

---

## 8. Checklist Pengujian

- [ ] Import SQL berhasil tanpa error.
- [ ] Login `ruben`/`laundry123` berhasil; password salah ditolak.
- [ ] Halaman admin tidak bisa dibuka tanpa login, `cek-status.php` tetap publik.
- [ ] Reset password berhasil dan login berikutnya memakai password baru.
- [ ] Dashboard menampilkan pemasukan tanggal hari ini dan tanggal lain yang dipilih.
- [ ] Tambah/ubah/hapus pelanggan.
- [ ] Tambah/ubah/nonaktifkan paket.
- [ ] Buat order kiloan → total benar → nomor nota muncul.
- [ ] Buat order satuan → total benar → nomor nota muncul.
- [ ] Kalkulator berubah saat paket/berat/jumlah diubah.
- [ ] Nota bisa dicetak dan datanya sesuai order.
- [ ] Cek status dengan nomor nota valid.
- [ ] Cek status dengan nomor tidak valid → pesan jelas.
- [ ] Update status mengikuti alur dan tersimpan.
- [ ] Form POST menolak request tanpa CSRF.
- [ ] Tidak ada error/warning PHP di browser.

---

## 9. Nilai Tambah (Opsional)

- Riwayat perubahan status (`riwayat_status`).
- Pagination dan pencarian order.
- Export laporan ke CSV/PDF.
- Notifikasi WhatsApp (link `wa.me`) saat cucian selesai.
