<?php $storedRole = ucfirst((string) ($user['role'] ?? 'admin')); ?>
<div class="page-head">
    <div>
        <h1>Profil Saya</h1>
        <p>Perbarui informasi akun dan kata sandi Anda.</p>
    </div>
</div>

<div class="detail-grid">
    <div>
        <form class="admin-form" action="<?= url('/admin/profil') ?>" method="post">
            <?= csrf_field() ?>
            <div class="panel">
                <div class="panel__head"><div><h2>Informasi Akun</h2><p>Nama dan email yang digunakan untuk masuk.</p></div></div>
                <div class="panel__body">
                    <div class="form-grid form-grid--2">
                        <div class="field <?= error_for('name') ? 'has-error' : '' ?>">
                            <label for="name">Nama lengkap</label>
                            <input class="input" type="text" id="name" name="name" value="<?= e(old('name', $user['name'] ?? '')) ?>" required>
                            <?php if (error_for('name')): ?><span class="field-error"><?= e(error_for('name')) ?></span><?php endif; ?>
                        </div>
                        <div class="field <?= error_for('email') ? 'has-error' : '' ?>">
                            <label for="email">Email</label>
                            <input class="input" type="email" id="email" name="email" value="<?= e(old('email', $user['email'] ?? '')) ?>" required>
                            <?php if (error_for('email')): ?><span class="field-error"><?= e(error_for('email')) ?></span><?php endif; ?>
                        </div>
                    </div>
                    <div style="display:flex; gap:12px; margin-top:20px;">
                        <button class="btn btn--primary" type="submit"><?= icon('check') ?> Simpan Profil</button>
                    </div>
                </div>
            </div>
        </form>

        <form class="admin-form" action="<?= url('/admin/profil/password') ?>" method="post" style="margin-top:20px;">
            <?= csrf_field() ?>
            <div class="panel">
                <div class="panel__head"><div><h2>Ganti Kata Sandi</h2><p>Gunakan minimal 8 karakter yang sulit ditebak.</p></div></div>
                <div class="panel__body">
                    <div class="form-grid">
                        <div class="field">
                            <label for="current_password">Kata sandi saat ini</label>
                            <input class="input" type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="password">Kata sandi baru</label>
                                <input class="input" type="password" id="password" name="password" autocomplete="new-password" minlength="8" required>
                            </div>
                            <div class="field">
                                <label for="password_confirmation">Ulangi kata sandi baru</label>
                                <input class="input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                            </div>
                        </div>
                    </div>
                    <div style="display:flex; gap:12px; margin-top:20px;">
                        <button class="btn btn--primary" type="submit"><?= icon('shield') ?> Perbarui Kata Sandi</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div>
        <div class="panel">
            <div class="panel__head"><h2>Ringkasan Akun</h2></div>
            <div class="panel__body">
                <div class="detail-list">
                    <div class="detail-row"><span>Nama</span><strong><?= e($user['name'] ?? '') ?></strong></div>
                    <div class="detail-row"><span>Email</span><strong><?= e($user['email'] ?? '') ?></strong></div>
                    <div class="detail-row"><span>Peran</span><strong><?= e($storedRole) ?></strong></div>
                    <div class="detail-row"><span>Status</span><strong><?= !empty($user['is_active']) ? status_badge('active') : status_badge('inactive') ?></strong></div>
                    <div class="detail-row"><span>Login terakhir</span><strong><?= tanggal_waktu($user['last_login_at'] ?? null) ?></strong></div>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Keamanan</h2></div>
            <div class="panel__body">
                <div class="notice-box">
                    Jangan bagikan kata sandi kepada siapa pun. Jika mencurigai akses tidak sah, segera ganti kata sandi dan periksa log aktivitas.
                </div>
            </div>
        </div>
    </div>
</div>
