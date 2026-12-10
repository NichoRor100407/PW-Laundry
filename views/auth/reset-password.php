<?php
/**
 * Form reset password.
 * Variabel: $errors, $old.
 */
$errors = $errors ?? [];
$old = $old ?? [];
?>
<section class="panel auth-panel">
    <div class="panel-header">
        <div>
            <h2>Reset Password</h2>
            <p class="panel-description">Password tidak pernah ditampilkan. Masukkan password saat ini untuk membuat password baru.</p>
        </div>
        <a class="btn btn-sm" href="<?= e(url('index.php')) ?>">← Dashboard</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('reset-password.php')) ?>" class="form-grid">
        <?= csrf_field() ?>

        <div class="form-group full">
            <label for="current_password">Password saat ini</label>
            <input type="password" id="current_password" name="current_password"
                   autocomplete="current-password" required>
        </div>

        <div class="form-group full">
            <label for="new_password">Password baru</label>
            <input type="password" id="new_password" name="new_password"
                   autocomplete="new-password" minlength="8" maxlength="72" required>
            <span class="form-help">Minimal 8 karakter, maksimal 72 karakter.</span>
        </div>

        <div class="form-group full">
            <label for="confirm_password">Ulangi password baru</label>
            <input type="password" id="confirm_password" name="confirm_password"
                   autocomplete="new-password" minlength="8" maxlength="72" required>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan password baru</button>
            <a class="btn" href="<?= e(url('index.php')) ?>">Batal</a>
        </div>
    </form>
</section>
