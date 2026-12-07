<?php
$wa = wa_link('Halo Bali Purnama 99, saya ingin bertanya.');
$waCharter = wa_link('Halo Bali Purnama 99, saya ingin menyewa charter.');
$waPaket = wa_link('Halo Bali Purnama Express, saya ingin mengirim paket.');
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Kontak</span></nav>
        <h1 class="page-hero__title">Kami siap membantu</h1>
        <p class="page-hero__sub">Hubungi tim kami untuk pemesanan tiket, sewa charter, pengiriman paket, atau pertanyaan lainnya.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div data-reveal>
                <span class="eyebrow">Hubungi Kami</span>
                <h2 style="font-family:var(--font-display); font-weight:500; font-size:2rem; margin-bottom:14px;">Bicara langsung dengan tim kami.</h2>
                <p class="text-muted" style="font-size:.92rem; margin-bottom:24px;">Layanan pemesanan tersedia 24 jam setiap hari. Untuk respons tercepat, hubungi kami melalui WhatsApp.</p>

                <div class="team-list" style="margin-bottom:24px;">
                    <a class="team-item" href="<?= e($wa) ?>" target="_blank" rel="noopener">
                        <span class="team-avatar" style="background:#e7f8ee;color:#1d9e5c;"><?= icon('whatsapp') ?></span>
                        <div><strong>WhatsApp Admin</strong><span>Respon cepat · 24 jam</span></div>
                        <span style="margin-left:auto;color:var(--teal);"><?= icon('arrow-up-right') ?></span>
                    </a>
                    <a class="team-item" href="tel:<?= e(setting('phone_primary')) ?>">
                        <span class="team-avatar"><?= icon('phone') ?></span>
                        <div><strong><?= e(setting('phone_primary')) ?></strong><span>Kantor Pusat Denpasar</span></div>
                    </a>
                    <a class="team-item" href="mailto:<?= e(setting('email')) ?>">
                        <span class="team-avatar" style="background:var(--gold-soft);color:var(--gold-dark);"><?= icon('mail') ?></span>
                        <div><strong><?= e(setting('email')) ?></strong><span>Email resmi</span></div>
                    </a>
                </div>

                <div class="surface" style="padding:22px; margin-bottom:16px;">
                    <h3 style="font-size:.95rem; display:flex; align-items:center; gap:8px;"><?= icon('map-pin') ?> Kantor Pusat Denpasar</h3>
                    <p class="text-muted" style="font-size:.86rem; margin-bottom:8px;"><?= e(setting('address_denpasar')) ?></p>
                    <p style="font-size:.84rem; margin:0;"><?= icon('phone') ?> <a href="tel:<?= e(setting('phone_primary')) ?>"><?= e(setting('phone_primary')) ?></a> · <a href="tel:<?= e(setting('phone_secondary')) ?>"><?= e(setting('phone_secondary')) ?></a></p>
                </div>
                <div class="surface" style="padding:22px;">
                    <h3 style="font-size:.95rem; display:flex; align-items:center; gap:8px;"><?= icon('map-pin') ?> Kantor Perwakilan Surabaya</h3>
                    <p class="text-muted" style="font-size:.86rem; margin-bottom:8px;"><?= e(setting('address_surabaya')) ?></p>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <a class="btn btn--outline btn--sm" href="<?= e($waCharter) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Sewa Charter</a>
                        <a class="btn btn--outline btn--sm" href="<?= e($waPaket) ?>" target="_blank" rel="noopener"><?= icon('package') ?> Kirim Paket</a>
                    </div>
                </div>
            </div>

            <div class="surface" data-reveal="2">
                <div class="surface__head">
                    <div>
                        <h3>Kirim pesan</h3>
                        <p class="text-muted" style="font-size:.78rem; margin:4px 0 0;">Kami akan membalas melalui email atau telepon.</p>
                    </div>
                </div>
                <div class="surface__body">
                    <form action="<?= url('/kontak') ?>" method="post" class="form-grid">
                        <?= csrf_field() ?>
                        <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="contact-name">Nama lengkap *</label>
                                <input class="input" type="text" id="contact-name" name="name" value="<?= e(old('name')) ?>" required maxlength="120">
                            </div>
                            <div class="field">
                                <label for="contact-phone">Nomor WhatsApp *</label>
                                <input class="input" type="tel" id="contact-phone" name="phone" value="<?= e(old('phone')) ?>" required maxlength="30">
                            </div>
                        </div>
                        <div class="field">
                            <label for="contact-email">Email *</label>
                            <input class="input" type="email" id="contact-email" name="email" value="<?= e(old('email')) ?>" required maxlength="160">
                        </div>
                        <div class="field">
                            <label for="contact-subject">Subjek *</label>
                            <select class="select" id="contact-subject" name="subject" required>
                                <option value="Pemesanan tiket" <?= old('subject') === 'Pemesanan tiket' ? 'selected' : '' ?>>Pemesanan tiket</option>
                                <option value="Sewa charter" <?= old('subject') === 'Sewa charter' ? 'selected' : '' ?>>Sewa charter</option>
                                <option value="Pengiriman paket" <?= old('subject') === 'Pengiriman paket' ? 'selected' : '' ?>>Pengiriman paket</option>
                                <option value="Kerja sama" <?= old('subject') === 'Kerja sama' ? 'selected' : '' ?>>Kerja sama</option>
                                <option value="Lainnya" <?= old('subject') === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="contact-message">Pesan *</label>
                            <textarea class="textarea" id="contact-message" name="message" rows="5" required maxlength="3000"><?= e(old('message')) ?></textarea>
                        </div>
                        <button class="btn btn--primary btn--block" type="submit">Kirim Pesan <?= icon('arrow-right') ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
