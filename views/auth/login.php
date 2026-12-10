<?php
/**
 * Form login.
 * Variabel: $errors, $old.
 */
$errors = $errors ?? [];
$old = $old ?? [];
?>
<section class="public-card auth-card">
    <div class="auth-head">
        <span class="brand-mark" aria-hidden="true">L</span>
        <div>
            <h2>Masuk ke panel</h2>
            <p class="muted">Gunakan akun pengelola laundry.</p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('login.php')) ?>" class="form-grid">
        <?= csrf_field() ?>

        <div class="form-group full">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= e($old['username'] ?? '') ?>"
                   autocomplete="username" autocapitalize="none" required autofocus>
        </div>

        <div class="form-group full">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   autocomplete="current-password" required>
            <span class="form-help">Password tidak pernah ditampilkan oleh aplikasi.</span>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary btn-block" type="submit">Masuk</button>
        </div>
    </form>

    <p class="auth-footer">
        <a href="<?= e(url('cek-status.php')) ?>">Cek status pesanan tanpa login</a>
    </p>
</section>
