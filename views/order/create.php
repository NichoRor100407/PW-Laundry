<?php
/**
 * Form order baru + kalkulator estimasi.
 * Variabel: $pelangganList, $paketList, $errors, $old.
 * Pemilik tampilan: Anggota 3.
 */
$pelangganList = $pelangganList ?? [];
$paketList = $paketList ?? [];
$errors = $errors ?? [];
$old = $old ?? [];
?>
<noscript>
    <style>
        /* Tanpa JavaScript, tampilkan kedua input agar form tetap bisa disubmit. */
        #grup-berat[hidden],
        #grup-jumlah-item[hidden] {
            display: grid !important;
        }
    </style>
</noscript>
<section class="panel">
    <div class="panel-header">
        <h2>Order Baru</h2>
        <a class="btn btn-sm" href="<?= e(url('order.php')) ?>">← Daftar Order</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('order-baru.php')) ?>" class="form-grid" data-kalkulator>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="id_pelanggan">Pelanggan</label>
            <select id="id_pelanggan" name="id_pelanggan" required>
                <option value="">-- Pilih pelanggan --</option>
                <?php foreach ($pelangganList as $pelanggan): ?>
                    <option value="<?= e($pelanggan['id_pelanggan']) ?>"
                        <?= (string) ($old['id_pelanggan'] ?? '') === (string) $pelanggan['id_pelanggan'] ? 'selected' : '' ?>>
                        <?= e($pelanggan['nama']) ?> — <?= e($pelanggan['no_hp']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="form-help">
                Belum ada pelanggan?
                <a href="<?= e(url('pelanggan.php?aksi=tambah')) ?>">Tambah pelanggan</a>.
            </span>
        </div>

        <div class="form-group">
            <label for="id_paket">Paket Layanan</label>
            <select id="id_paket" name="id_paket" required>
                <option value="" data-harga="0" data-jenis="">-- Pilih paket --</option>
                <?php foreach ($paketList as $paket): ?>
                    <option value="<?= e($paket['id_paket']) ?>"
                            data-harga="<?= e($paket['harga']) ?>"
                            data-jenis="<?= e($paket['jenis']) ?>"
                        <?= (string) ($old['id_paket'] ?? '') === (string) $paket['id_paket'] ? 'selected' : '' ?>>
                        <?= e($paket['nama_paket']) ?>
                        (<?= e(rupiah($paket['harga'])) ?>/<?= $paket['jenis'] === 'kiloan' ? 'kg' : 'pcs' ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="form-help">Pilih paket untuk menghitung estimasi otomatis.</span>
        </div>

        <div class="form-group" id="grup-berat">
            <label for="berat">Berat Cucian (kg)</label>
            <input type="number" id="berat" name="berat" min="0.01" step="0.01"
                   value="<?= e($old['berat'] ?? '') ?>" inputmode="decimal">
            <span class="form-help">Untuk paket kiloan. Contoh: 3.5</span>
        </div>

        <div class="form-group" id="grup-jumlah-item" hidden>
            <label for="jumlah_item">Jumlah Item (pcs)</label>
            <input type="number" id="jumlah_item" name="jumlah_item" min="1" step="1"
                   value="<?= e($old['jumlah_item'] ?? '') ?>" inputmode="numeric">
            <span class="form-help">Untuk paket satuan. Contoh: 4</span>
        </div>

        <div class="total-preview">
            <span>Estimasi Harga</span>
            <output id="estimasi_harga" for="id_paket berat jumlah_item">Rp 0</output>
            <div class="form-help">Angka ini hanya estimasi. Total final dihitung ulang oleh server.</div>
        </div>

        <div class="form-group">
            <label for="catatan">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" rows="3" maxlength="500"><?= e($old['catatan'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan & Buat Nota</button>
            <a class="btn" href="<?= e(url('order.php')) ?>">Batal</a>
        </div>
    </form>
</section>
