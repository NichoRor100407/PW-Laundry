<?php

$pelanggan = $pelanggan ?? null;
$errors = $errors ?? [];
$old = $old ?? [];
$isEdit = !empty($pelanggan);
$nilai = static function (string $key, mixed $default = '') use ($pelanggan, $old): mixed {
    if (is_array($old) && array_key_exists($key, $old)) return $old[$key];
    if (is_array($pelanggan) && array_key_exists($key, $pelanggan)) return $pelanggan[$key];
    return $default;
};
?>
<div class="page-heading">
    <div><h2><?= $isEdit ? 'Ubah pelanggan' : 'Pelanggan baru' ?></h2><p>Lengkapi data kontak untuk memudahkan pencatatan order.</p></div>
    <a class="btn" href="<?= e(url('pelanggan.php')) ?>">← Kembali</a>
</div>

<section class="panel">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Periksa kembali data berikut:</strong>
            <div class="form-error-list"><?php foreach ($errors as $error): ?><span>• <?= e($error) ?></span><?php endforeach; ?></div>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('pelanggan.php?aksi=' . ($isEdit ? 'ubah' : 'simpan'))) ?>" class="form-grid">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= e($pelanggan['id_pelanggan'] ?? '') ?>"><?php endif; ?>

        <div class="form-group">
            <label for="nama">Nama lengkap <span class="required-mark">*</span></label>
            <input type="text" id="nama" name="nama" maxlength="100" required autocomplete="name"
                   placeholder="Contoh: Andi Saputra" value="<?= e($nilai('nama')) ?>">
        </div>
        <div class="form-group">
            <label for="no_hp">Nomor telepon <span class="required-mark">*</span></label>
            <input type="tel" id="no_hp" name="no_hp" maxlength="20" required inputmode="tel"
                   autocomplete="tel" placeholder="Contoh: 081234567890" value="<?= e($nilai('no_hp')) ?>">
            <span class="form-help">Gunakan nomor yang aktif dan dapat dihubungi.</span>
        </div>
        <div class="form-group full">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat pelanggan (opsional)"><?= e($nilai('alamat')) ?></textarea>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Simpan pelanggan' ?></button>
            <a class="btn" href="<?= e(url('pelanggan.php')) ?>">Batal</a>
        </div>
    </form>
</section>