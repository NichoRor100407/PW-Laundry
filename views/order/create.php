<?php

$pelangganList = $pelangganList ?? [];
$paketList = $paketList ?? [];
$errors = $errors ?? [];
$old = $old ?? [];
?>
<div class="page-heading">
    <div><h2>Buat pesanan baru</h2><p>Pilih pelanggan dan layanan, lalu masukkan jumlah cucian.</p></div>
    <a class="btn" href="<?= e(url('order.php')) ?>">← Daftar order</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert"><strong>Pesanan belum dapat disimpan:</strong>
        <div class="form-error-list"><?php foreach ($errors as $error): ?><span>• <?= e($error) ?></span><?php endforeach; ?></div>
    </div>
<?php endif; ?>

<?php if (empty($pelangganList) || empty($paketList)): ?>
    <div class="alert alert-warning">
        Sebelum membuat pesanan, pastikan tersedia minimal satu pelanggan dan satu paket layanan yang aktif.
        <?php if (empty($pelangganList)): ?> <a href="<?= e(url('pelanggan.php?aksi=tambah')) ?>">Tambah pelanggan</a>.<?php endif; ?>
        <?php if (empty($paketList)): ?> <a href="<?= e(url('paket.php?aksi=tambah')) ?>">Tambah paket</a>.<?php endif; ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('order-baru.php')) ?>" data-kalkulator>
    <?= csrf_field() ?>
    <div class="order-form-layout">
        <div class="order-form-main">
            <section class="panel">
                <div class="panel-header"><div><h2>Informasi pesanan</h2><p class="panel-description">Kolom bertanda * wajib diisi.</p></div></div>
                <div class="form-grid">
                    <div class="form-group full">
                        <label for="id_pelanggan">Pelanggan <span class="required-mark">*</span></label>
                        <select id="id_pelanggan" name="id_pelanggan" required>
                            <option value="">Pilih pelanggan</option>
                            <?php foreach ($pelangganList as $pelanggan): ?>
                                <option value="<?= e($pelanggan['id_pelanggan']) ?>"
                                    <?= (string) ($old['id_pelanggan'] ?? '') === (string) $pelanggan['id_pelanggan'] ? 'selected' : '' ?>>
                                    <?= e($pelanggan['nama']) ?> · <?= e($pelanggan['no_hp']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-help">Belum terdaftar? <a href="<?= e(url('pelanggan.php?aksi=tambah')) ?>" target="_blank" rel="noopener">Tambah pelanggan</a>.</span>
                    </div>
                    <div class="form-group full">
                        <label for="id_paket">Paket layanan <span class="required-mark">*</span></label>
                        <select id="id_paket" name="id_paket" required>
                            <option value="" data-harga="0" data-jenis="">Pilih paket layanan</option>
                            <?php foreach ($paketList as $paket): ?>
                                <option value="<?= e($paket['id_paket']) ?>"
                                    data-harga="<?= e($paket['harga']) ?>"
                                    data-jenis="<?= e($paket['jenis']) ?>"
                                    <?= (string) ($old['id_paket'] ?? '') === (string) $paket['id_paket'] ? 'selected' : '' ?>>
                                    <?= e($paket['nama_paket']) ?> — <?= e(rupiah($paket['harga'])) ?>/<?= ($paket['jenis'] ?? '') === 'kiloan' ? 'kg' : 'pcs' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" id="grup-berat">
                        <label for="berat">Berat cucian (kg) <span class="required-mark">*</span></label>
                        <input type="text" id="berat" name="berat" inputmode="decimal" autocomplete="off"
                               placeholder="Contoh: 3,5" value="<?= e($old['berat'] ?? '') ?>">
                        <span class="form-help">Gunakan titik atau koma untuk angka desimal.</span>
                    </div>
                    <div class="form-group" id="grup-jumlah-item" hidden>
                        <label for="jumlah_item">Jumlah item (pcs) <span class="required-mark">*</span></label>
                        <input type="number" id="jumlah_item" name="jumlah_item" min="1" step="1"
                               inputmode="numeric" placeholder="Contoh: 4" value="<?= e($old['jumlah_item'] ?? '') ?>">
                    </div>
                    <div class="form-group full">
                        <label for="catatan">Catatan untuk pesanan</label>
                        <textarea id="catatan" name="catatan" maxlength="500" rows="3"
                                  placeholder="Contoh: Pisahkan pakaian putih (opsional)"><?= e($old['catatan'] ?? '') ?></textarea>
                    </div>
                </div>
            </section>
        </div>

        <aside class="order-form-side">
            <section class="panel order-summary">
                <div class="panel-header"><div><h2>Ringkasan biaya</h2><p class="panel-description">Estimasi dihitung otomatis.</p></div></div>
                <div class="summary-row"><span>Tarif paket</span><strong data-preview-price>Rp 0</strong></div>
                <div class="summary-row"><span>Satuan</span><strong data-preview-unit>—</strong></div>
                <div class="summary-total">
                    <span class="muted">Estimasi total</span>
                    <output id="estimasi_harga" style="display:block">Rp 0</output>
                </div>
                <p class="form-help" style="margin-top:12px">Total akhir tetap divalidasi dan dihitung ulang oleh server saat pesanan disimpan.</p>
                <div class="form-actions" style="margin-top:18px">
                    <button class="btn btn-primary btn-block" type="submit" <?= (empty($pelangganList) || empty($paketList)) ? 'disabled' : '' ?>>Simpan pesanan</button>
                    <a class="btn btn-block" href="<?= e(url('order.php')) ?>">Batalkan</a>
                </div>
            </section>
        </aside>
    </div>
</form>