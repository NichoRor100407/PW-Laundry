# ERD — LaundryKu

Diagram relasi untuk tiga tabel inti. Tabel `users` bersifat standalone untuk autentikasi
pengelola. Schema aktual ada di [`database/laundry_db.sql`](../database/laundry_db.sql).

```mermaid
erDiagram
    PELANGGAN ||--o{ ORDER_LAUNDRY : "membuat"
    PAKET_LAYANAN ||--o{ ORDER_LAUNDRY : "dipilih"

    PELANGGAN {
        int id_pelanggan PK
        varchar nama
        varchar no_hp
        text alamat
        datetime created_at
        datetime updated_at
    }

    PAKET_LAYANAN {
        int id_paket PK
        varchar nama_paket
        enum jenis "kiloan | satuan"
        decimal harga
        tinyint estimasi_hari
        tinyint aktif
        datetime created_at
        datetime updated_at
    }

    ORDER_LAUNDRY {
        int id_order PK
        varchar nomor_nota UK
        int id_pelanggan FK
        int id_paket FK
        decimal harga_satuan "snapshot"
        decimal berat "kg, nullable"
        smallint jumlah_item "pcs, nullable"
        decimal total_biaya
        enum status_cucian
        datetime tanggal_masuk
        date estimasi_selesai
        datetime tanggal_selesai
        text catatan
        datetime created_at
        datetime updated_at
    }

    USERS {
        int id_user PK
        varchar username UK
        varchar password_hash
        datetime created_at
        datetime updated_at
    }
```

## Relasi

| Relasi | Cardinality | Aturan |
|--------|-------------|--------|
| `pelanggan` → `order_laundry` | 1 : N | Satu pelanggan boleh punya banyak order; order wajib punya pelanggan |
| `paket_layanan` → `order_laundry` | 1 : N | Satu paket dipakai banyak order; order wajib punya paket |
| `order_laundry.nomor_nota` | UNIQUE | Nomor nota tidak boleh duplikat |
| `users` | standalone | Akun pengelola; tidak berelasi dengan order |

## Catatan desain

- **Satu order = satu paket** agar sesuai requirement. Jika nanti butuh banyak paket
  dalam satu nota, tambahkan tabel `detail_order`.
- `harga_satuan` disimpan di order supaya perubahan harga paket tidak mengubah nota lama.
- `berat` dan `jumlah_item` saling eksklusif, dijaga oleh `CHECK` constraint dan
  validasi controller.
- `status_cucian` memakai ENUM agar nilai status konsisten.
- `tanggal_selesai` diisi saat status menjadi `diambil`.

## Alur status

```text
menunggu → dicuci → dikeringkan → disetrika → selesai → diambil
```
