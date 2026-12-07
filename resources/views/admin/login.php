<?php $next = (string) ($_GET['next'] ?? ''); ?>
<div class="auth-split">
    <div class="auth-visual">
        <img src="<?= asset('assets/images/sliders/hero-comfort.jpg') ?>" alt="Bali Purnama 99">
        <a class="brand" href="<?= url('/') ?>">
            <?php $tagline = 'Admin Panel'; require BASE_PATH . '/resources/views/partials/brand.php'; ?>
        </a>
        <div class="auth-visual__quote">
            <h2>Kelola perjalanan, satu dashboard.</h2>
            <p>Reservasi, pembayaran, pengiriman paket, pelanggan, dan konten website — semuanya dalam satu tempat.</p>
        </div>
        <div style="font-size:.8rem; color:#8fa6b6;">© <?= date('Y') ?> <?= e(setting('site_name')) ?></div>
    </div>
    <div class="auth-panel">
        <div class="auth-card">
            <span class="badge badge--info" style="margin-bottom:16px;">Area Admin</span>
            <h1>Selamat datang</h1>
            <p>Masuk untuk mengelola website dan operasional.</p>
            <form action="<?= url('/admin/login') ?>" method="post">
                <?= csrf_field() ?>
                <?php if ($next !== ''): ?><input type="hidden" name="next" value="<?= e($next) ?>"><?php endif; ?>
                <div class="field">
                    <label for="admin-email">Email</label>
                    <input class="input" type="email" id="admin-email" name="email" value="<?= e(old('email')) ?>" required autofocus autocomplete="username">
                </div>
                <div class="field" style="margin-top:16px;">
                    <label for="admin-password">Kata sandi</label>
                    <div class="input-group">
                        <?= icon('shield') ?>
                        <input class="input" type="password" id="admin-password" name="password" required autocomplete="current-password">
                    </div>
                </div>
                <button class="btn btn--primary btn--block" type="submit">Masuk Dashboard <?= icon('arrow-right') ?></button>
            </form>
            <a class="auth-back" href="<?= url('/') ?>"><?= icon('chevron-left') ?> Kembali ke website</a>
        </div>
    </div>
</div>
