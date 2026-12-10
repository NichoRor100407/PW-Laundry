# RUNISI LAUNDRY — Panduan Pengguna

Aplikasi web untuk mengelola pesanan laundry kiloan dan satuan. Pengelola dapat
mencatat pelanggan, mengatur paket layanan, membuat order, mencetak nota, dan
memperbarui status cucian. Pelanggan dapat mengecek status cucian secara mandiri
menggunakan nomor nota tanpa perlu login.

> Panduan ini ditujukan untuk pengguna aplikasi. Untuk menjalankan aplikasi di
> komputer lokal, lihat bagian [Menjalankan aplikasi](#8-menjalankan-aplikasi).

---

## 1. Siapa saja penggunanya?

| Pengguna | Cara masuk | Yang bisa dilakukan |
|----------|------------|---------------------|
| **Pengelola laundry** | Login dengan akun pengelola | Mengelola pelanggan, paket, order, nota, dan status cucian |
| **Pelanggan** | Tanpa login | Melihat status pesanan melalui nomor nota |

Semua halaman pengelolaan memerlukan login. Halaman cek status tetap dapat dibuka
oleh siapa saja.

---

## 2. Membuka aplikasi

1. Pastikan Apache dan MySQL sudah berjalan.
2. Buka browser, lalu akses:

   ```text
   http://localhost/PW-Laundry/
   ```

3. Anda akan diarahkan ke halaman **Masuk** jika belum login.
4. Untuk mengecek status tanpa login, buka:

   ```text
   http://localhost/PW-Laundry/cek-status.php
   ```

### Akun pengelola

Gunakan salah satu akun berikut pada halaman login:

| Username | Password awal |
|----------|---------------|
| `ruben` | `laundry123` |
| `nico` | `laundry123` |
| `shidqi` | `laundry123` |

Password disimpan dalam bentuk hash dan tidak pernah ditampilkan oleh aplikasi.
Setelah login, password dapat diganti melalui menu **Reset password**.

---

## 3. Alur kerja singkat

```text
Pelanggan → Paket layanan → Order baru → Nota → Update status → Cek status publik
```

Urutan penggunaan yang disarankan:

1. Daftarkan pelanggan.
2. Siapkan paket layanan dan tarifnya.
3. Buat order untuk pelanggan.
4. Cetak atau simpan nota, lalu berikan nomor nota kepada pelanggan.
5. Perbarui status setiap kali cucian berpindah tahap.
6. Pelanggan mengecek status menggunakan nomor nota.

---

## 4. Panduan pengelola

### 4.1 Masuk ke panel

1. Buka halaman utama aplikasi.
2. Isi **Username** dan **Password**.
3. Klik **Masuk**.
4. Setelah berhasil, Anda akan masuk ke halaman **Ringkasan**.

Jika password salah, aplikasi menampilkan pesan kesalahan dan Anda tetap berada di
halaman login.

### 4.2 Melihat ringkasan dan pendapatan

Halaman **Ringkasan** menampilkan:

- jumlah order yang masuk hari ini,
- jumlah pesanan yang masih berjalan,
- pendapatan pada tanggal yang dipilih,
- jumlah order dan pendapatan bulan ini,
- lima pesanan terbaru.

Untuk melihat pendapatan pada tanggal tertentu:

1. Pada bagian **Pendapatan tanggal**, pilih tanggal.
2. Klik **Tampilkan**.
3. Klik **Hari ini** untuk kembali ke tanggal hari ini.

Tanggal setelah hari ini tidak dapat dipilih.

### 4.3 Mengelola pelanggan

Buka menu **Pelanggan**.

**Mencari pelanggan**

1. Ketik nama atau nomor telepon pada kolom pencarian.
2. Klik **Cari pelanggan**.
3. Klik **Reset** untuk menampilkan semua pelanggan.

**Menambah pelanggan**

1. Klik **＋ Tambah pelanggan**.
2. Isi nama, nomor telepon, dan alamat.
3. Klik **Simpan pelanggan**.

**Mengubah pelanggan**

1. Klik **Ubah** pada baris pelanggan.
2. Perbarui data yang diperlukan.
3. Klik **Simpan perubahan**.

**Menghapus pelanggan**

1. Klik **Hapus** pada baris pelanggan.
2. Konfirmasi penghapusan.

Pelanggan yang sudah memiliki order tidak dapat dihapus agar riwayat transaksi
tetap utuh.

### 4.4 Mengelola paket layanan

Buka menu **Paket layanan**.

**Menambah paket**

1. Klik **＋ Tambah paket**.
2. Isi nama paket, jenis layanan, tarif, dan estimasi pengerjaan.
3. Pilih jenis:
   - **Kiloan** — tarif dihitung per kilogram.
   - **Satuan** — tarif dihitung per item.
4. Klik **Simpan paket**.

**Mengubah paket**

1. Klik **Ubah** pada paket yang ingin diubah.
2. Perbarui data.
3. Klik **Simpan perubahan**.

**Menonaktifkan paket**

1. Klik **Nonaktifkan** pada paket yang tidak ingin ditampilkan lagi saat membuat
   order.
2. Paket tetap tersimpan dan dapat diaktifkan kembali melalui tombol **Aktifkan**.

Paket tidak dihapus agar order lama tetap memiliki referensi. Perubahan tarif hanya
berlaku untuk order baru; total order lama tidak berubah.

### 4.5 Membuat order baru

1. Buka menu **Order baru** atau klik **＋ Buat order** pada halaman daftar order.
2. Pilih **Pelanggan**.
   - Jika pelanggan belum terdaftar, klik tautan **Tambah pelanggan**.
3. Pilih **Paket layanan**.
4. Isi kuantitas sesuai jenis paket:
   - **Kiloan** — isi berat dalam kilogram, misalnya `3,5` atau `3.5`.
   - **Satuan** — isi jumlah item dalam satuan pcs.
5. Isi **Catatan** bila diperlukan, misalnya instruksi khusus.
6. Periksa **Ringkasan biaya** di sisi kanan. Estimasi total dihitung otomatis.
7. Klik **Simpan pesanan**.

Setelah berhasil disimpan:

- aplikasi membuat nomor nota otomatis dengan format `LDR-YYYYMMDD-XXXX`,
- halaman nota langsung terbuka,
- status awal pesanan adalah **Menunggu**.

Total biaya tetap dihitung ulang oleh server saat pesanan disimpan. Angka pada
ringkasan biaya hanya estimasi tampilan.

### 4.6 Mencari dan memfilter order

Buka menu **Daftar order**.

1. Untuk mencari order, ketik nomor nota atau nama pelanggan pada kolom pencarian.
2. Untuk memfilter berdasarkan status, pilih status pada dropdown.
3. Klik **Terapkan**.
4. Klik **Reset** untuk menghapus pencarian dan filter.

Setiap baris menyediakan tombol:

- **Detail** — membuka rincian order dan pengaturan status.
- **Nota** — membuka nota siap cetak di tab baru.

### 4.7 Memperbarui status cucian

1. Buka **Daftar order**, lalu klik **Detail** pada order yang dimaksud.
2. Pada bagian **Progres pengerjaan**, lihat posisi status saat ini.
3. Pilih status baru pada dropdown **Status pesanan**.
4. Klik **Simpan status**.

Status yang tersedia berurutan:

```text
Menunggu → Dicuci → Dikeringkan → Disetrika → Selesai → Diambil
```

Status dapat diperbarui sesuai kondisi sebenarnya, termasuk dikembalikan ke tahap
sebelumnya bila terjadi koreksi. Saat status diubah menjadi **Diambil**, aplikasi
mencatat tanggal selesai. Jika status dikembalikan sebelum **Diambil**, tanggal
selesai tersebut dikosongkan kembali.

### 4.8 Mencetak nota

1. Buka nota melalui tombol **Nota** pada daftar order, **Cetak nota** pada detail
   order, atau otomatis setelah order baru disimpan.
2. Periksa kembali data pelanggan, layanan, kuantitas, dan total.
3. Klik **Cetak nota**.
4. Pilih printer tujuan, lalu cetak.

Nota dirancang untuk kertas **A5 portrait**. Nomor nota pada nota adalah nomor yang
digunakan pelanggan untuk mengecek status.

### 4.9 Mengganti password

1. Login terlebih dahulu.
2. Buka **Reset password** pada bagian bawah sidebar.
3. Masukkan password saat ini.
4. Masukkan password baru minimal 8 karakter, lalu ulangi.
5. Klik **Simpan password baru**.

Password tidak pernah ditampilkan oleh aplikasi. Aplikasi tidak menyediakan fitur
"lupa password" tanpa login. Jika password benar-benar lupa, minta administrator
sistem mereset password akun tersebut. Ketiga akun pengelola memiliki hak akses yang
sama.

### 4.10 Keluar dari aplikasi

Klik tombol **Keluar** di bagian kanan atas halaman. Selalu keluar setelah selesai
menggunakan komputer bersama agar akun tidak tetap aktif.

---

## 5. Panduan pelanggan: cek status pesanan

Pelanggan tidak perlu login.

1. Buka halaman **Cek status pesanan**:

   ```text
   http://localhost/PW-Laundry/cek-status.php
   ```

2. Masukkan nomor nota lengkap, contoh `LDR-20261210-0001`.
3. Klik **Lihat status pesanan**.
4. Halaman hasil menampilkan:
   - nomor nota,
   - nama pelanggan,
   - paket layanan,
   - jumlah cucian,
   - tanggal masuk dan estimasi selesai,
   - total transaksi,
   - tahapan pengerjaan saat ini.

Nomor nota harus sesuai format. Jika nomor tidak ditemukan, periksa kembali nomor
pada nota dan pastikan tidak ada spasi tambahan.

---

## 6. Arti status cucian

| Status | Arti |
|--------|------|
| **Menunggu** | Order sudah dicatat dan menunggu diproses |
| **Dicuci** | Cucian sedang dalam proses pencucian |
| **Dikeringkan** | Cucian sedang dikeringkan |
| **Disetrika** | Cucian sedang disetrika atau dirapikan |
| **Selesai** | Cucian selesai dikerjakan dan siap diambil |
| **Diambil** | Cucian sudah diambil pelanggan; transaksi selesai |

---

## 7. Hal penting yang perlu diketahui

- Nomor nota dibuat otomatis oleh sistem dan tidak dapat diisi manual.
- Satu nomor nota hanya berlaku untuk satu order.
- Paket yang dinonaktifkan tidak muncul saat membuat order baru, tetapi order lama
  tetap aman.
- Pelanggan yang memiliki riwayat order tidak dapat dihapus.
- Total biaya order lama tidak berubah saat tarif paket diperbarui.
- Data pelanggan dan status cucian hanya dapat diubah setelah login.
- Halaman cek status bersifat publik dan hanya membutuhkan nomor nota.

---

## 8. Menjalankan aplikasi

Bagian ini diperlukan saat aplikasi baru dipasang di komputer.

1. Letakkan folder proyek di `C:\wamp64\www\PW-Laundry` (WAMP) atau folder `htdocs`
   (XAMPP).
2. Jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih file `database/laundry_db.sql`, lalu klik **Go**.
5. Periksa pengaturan koneksi di `config/database.php`. Nilai default:
   - host: `127.0.0.1`
   - port: `3306`
   - user: `root`
   - password: kosong
   - database: `laundry_db`
6. Buka `http://localhost/PW-Laundry/` dan login menggunakan akun pengelola.

Database contoh berisi 3 pelanggan, 6 paket layanan, dan 3 order. Import ulang file
SQL akan mengosongkan data yang ada dan mengembalikan data contoh.

### Jika halaman tidak tampil

- Pastikan Apache dan MySQL berjalan.
- Pastikan database `laundry_db` sudah diimpor.
- Periksa kembali host, user, dan password pada `config/database.php`.
- Pastikan aplikasi diakses melalui `http://localhost/...`, bukan dibuka langsung
  sebagai file (`file://`).

---

## 9. Ringkasan menu

| Menu | Fungsi |
|------|--------|
| **Ringkasan** | Statistik order dan pendapatan harian |
| **Pelanggan** | Cari, tambah, ubah, dan hapus pelanggan |
| **Paket layanan** | Atur tarif dan ketersediaan paket |
| **Daftar order** | Cari order, filter status, buka detail, dan cetak nota |
| **Order baru** | Membuat pesanan laundry |
| **Reset password** | Mengganti password akun yang sedang login |
| **Cek status pesanan** | Halaman publik untuk pelanggan |
