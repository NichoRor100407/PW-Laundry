<?php

$paket = $paket ?? null;
$errors = $errors ?? [];
$old = $old ?? [];
$isEdit = !empty($paket);
$nilai = static function (string $key, mixed $default = '') use ($paket, $old): mixed {
    if (is_array($old) && array_key_exists($key, $old)) return $old[$key];
    if (is_array($paket) && array_key_exists($key, $paket)) return $paket[$key];
    return $default;
};
?>
<div class="page-heading">
    <div><h2><?= $isEdit ? 'Ubah paket' : 'Paket layanan baru' ?></h2><p>Tentukan tarif berdasarkan jenis layanan yang dipilih.</p></div>
    <a class="btn" href="<?= e(url('paket.php')) ?>">← Kembali</a>
</div>
<section class="panel">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert"><strong>Data belum dapat disimpan:</strong>
            <div class="form-error-list"><?php foreach ($errors as $error): ?><span>• <?= e($error) ?></span><?php endforeach; ?></div>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('paket.php?aksi=' . ($isEdit ? 'ubah' : 'simpan'))) ?>" class="form-grid">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= e($paket['id_paket'] ?? '') ?>"><?php endif; ?>

        <div class="form-group full">
            <label for="nama_paket">Nama paket <span class="required-mark">*</span></label>
            <input type="text" id="nama_paket" name="nama_paket" maxlength="100" required
                   placeholder="Contoh: Cuci Kering Reguler" value="<?= e($nilai('nama_paket')) ?>">
        </div>
        <div class="form-group">
            <label for="jenis">Jenis layanan <span class="required-mark">*</span></label>
            <select id="jenis" name="jenis" required>
                <option value="kiloan" <?= $nilai('jenis', 'kiloan') === 'kiloan' ? 'selected' : '' ?>>Kiloan · per kg</option>
                <option value="satuan" <?= $nilai('jenis') === 'satuan' ? 'selected' : '' ?>>Satuan · per item</option>
            </select>
        </div>
        <div class="form-group">
            <label for="harga">Tarif (Rp) <span class="required-mark">*</span></label>
            <input type="number" id="harga" name="harga" min="1" step="0.01" required inputmode="decimal"
                   placeholder="Contoh: 7000" value="<?= e($nilai('harga')) ?>">
            <span class="form-help">Masukkan harga untuk satu kg atau satu item sesuai jenis layanan.</span>
        </div>
        <div class="form-group">
            <label for="estimasi_hari">Estimasi pengerjaan (hari) <span class="required-mark">*</span></label>
            <input type="number" id="estimasi_hari" name="estimasi_hari" min="1" max="30" step="1" required
                   value="<?= e($nilai('estimasi_hari', 3)) ?>">
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Simpan paket' ?></button>
            <a class="btn" href="<?= e(url('paket.php')) ?>">Batal</a>
        </div>
    </form>
</section>