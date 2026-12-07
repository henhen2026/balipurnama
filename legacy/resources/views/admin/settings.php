<?php
$s = static fn (string $key, string $default = ''): string => (string) ($settings[$key] ?? $default);
?>
<div class="page-head">
    <div>
        <h1>Pengaturan Website</h1>
        <p>Kelola identitas, kontak, konten beranda, rekening pembayaran, dan status situs.</p>
    </div>
    <div class="page-head__actions">
        <a class="btn btn--outline btn--sm" href="<?= url('/') ?>" target="_blank" rel="noopener"><?= icon('globe') ?> Lihat Website</a>
    </div>
</div>

<form class="admin-form" action="<?= url('/admin/pengaturan') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="panel">
        <div class="panel__head"><div><h2>Identitas Situs</h2><p>Nama, tagline, dan deskripsi yang tampil di mesin pencari.</p></div></div>
        <div class="panel__body">
            <div class="form-section">
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="site_name">Nama situs</label>
                        <input class="input" type="text" id="site_name" name="site_name" value="<?= e($s('site_name')) ?>" required>
                    </div>
                    <div class="field">
                        <label for="site_tagline">Tagline</label>
                        <input class="input" type="text" id="site_tagline" name="site_tagline" value="<?= e($s('site_tagline')) ?>">
                    </div>
                    <div class="field">
                        <label for="email">Email resmi</label>
                        <input class="input" type="email" id="email" name="email" value="<?= e($s('email')) ?>">
                    </div>
                    <div class="field">
                        <label for="operating_hours">Jam operasional</label>
                        <input class="input" type="text" id="operating_hours" name="operating_hours" value="<?= e($s('operating_hours')) ?>">
                    </div>
                    <div class="field field--full">
                        <label for="site_description">Deskripsi situs</label>
                        <textarea class="textarea" id="site_description" name="site_description" rows="3"><?= e($s('site_description')) ?></textarea>
                        <span class="hint">Dipakai untuk meta description dan cuplikan di mesin pencari.</span>
                    </div>
                    <div class="field field--full">
                        <label for="meta_keywords">Kata kunci SEO</label>
                        <input class="input" type="text" id="meta_keywords" name="meta_keywords" value="<?= e($s('meta_keywords')) ?>">
                        <span class="hint">Pisahkan dengan koma.</span>
                    </div>
                    <div class="field field--full">
                        <label for="footer_note">Catatan footer</label>
                        <input class="input" type="text" id="footer_note" name="footer_note" value="<?= e($s('footer_note')) ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel" style="margin-top:20px;">
        <div class="panel__head"><div><h2>Kontak &amp; Alamat</h2><p>Nomor telepon, WhatsApp, dan alamat kantor.</p></div></div>
        <div class="panel__body">
            <div class="form-section">
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="phone_primary">Telepon utama</label>
                        <input class="input" type="text" id="phone_primary" name="phone_primary" value="<?= e($s('phone_primary')) ?>">
                    </div>
                    <div class="field">
                        <label for="phone_secondary">Telepon sekunder</label>
                        <input class="input" type="text" id="phone_secondary" name="phone_secondary" value="<?= e($s('phone_secondary')) ?>">
                    </div>
                    <div class="field">
                        <label for="phone_office">Telepon kantor</label>
                        <input class="input" type="text" id="phone_office" name="phone_office" value="<?= e($s('phone_office')) ?>">
                    </div>
                    <div class="field">
                        <label for="whatsapp">Nomor WhatsApp</label>
                        <input class="input" type="text" id="whatsapp" name="whatsapp" value="<?= e($s('whatsapp')) ?>" placeholder="6281234567890">
                        <span class="hint">Gunakan format internasional tanpa tanda +, contoh 6281234567890.</span>
                    </div>
                    <div class="field field--full">
                        <label for="address_denpasar">Alamat kantor Denpasar</label>
                        <textarea class="textarea" id="address_denpasar" name="address_denpasar" rows="2"><?= e($s('address_denpasar')) ?></textarea>
                    </div>
                    <div class="field field--full">
                        <label for="address_surabaya">Alamat kantor Surabaya</label>
                        <textarea class="textarea" id="address_surabaya" name="address_surabaya" rows="2"><?= e($s('address_surabaya')) ?></textarea>
                    </div>
                    <div class="field">
                        <label for="maps_denpasar">Link Google Maps Denpasar</label>
                        <input class="input" type="text" id="maps_denpasar" name="maps_denpasar" value="<?= e($s('maps_denpasar')) ?>" placeholder="https://maps.app.goo.gl/...">
                    </div>
                    <div class="field">
                        <label for="maps_surabaya">Link Google Maps Surabaya</label>
                        <input class="input" type="text" id="maps_surabaya" name="maps_surabaya" value="<?= e($s('maps_surabaya')) ?>" placeholder="https://maps.app.goo.gl/...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel" style="margin-top:20px;">
        <div class="panel__head"><div><h2>Media Sosial</h2><p>Tautan akun resmi yang tampil di footer.</p></div></div>
        <div class="panel__body">
            <div class="form-section">
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="facebook">Facebook</label>
                        <input class="input" type="url" id="facebook" name="facebook" value="<?= e($s('facebook')) ?>">
                    </div>
                    <div class="field">
                        <label for="instagram">Instagram</label>
                        <input class="input" type="url" id="instagram" name="instagram" value="<?= e($s('instagram')) ?>">
                    </div>
                    <div class="field">
                        <label for="tiktok">TikTok</label>
                        <input class="input" type="url" id="tiktok" name="tiktok" value="<?= e($s('tiktok')) ?>">
                    </div>
                    <div class="field">
                        <label for="youtube">YouTube</label>
                        <input class="input" type="url" id="youtube" name="youtube" value="<?= e($s('youtube')) ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel" style="margin-top:20px;">
        <div class="panel__head"><div><h2>Beranda &amp; Tentang Kami</h2><p>Konten utama yang dilihat pengunjung pertama kali.</p></div></div>
        <div class="panel__body">
            <div class="form-section">
                <div class="form-grid">
                    <div class="field">
                        <label for="hero_eyebrow">Teks kecil di atas judul hero</label>
                        <input class="input" type="text" id="hero_eyebrow" name="hero_eyebrow" value="<?= e($s('hero_eyebrow')) ?>">
                    </div>
                    <div class="field">
                        <label for="hero_title">Judul hero</label>
                        <textarea class="textarea" id="hero_title" name="hero_title" rows="2"><?= e($s('hero_title')) ?></textarea>
                        <span class="hint">Mendukung tag &lt;br&gt; untuk memecah baris.</span>
                    </div>
                    <div class="field">
                        <label for="hero_subtitle">Subjudul hero</label>
                        <textarea class="textarea" id="hero_subtitle" name="hero_subtitle" rows="2"><?= e($s('hero_subtitle')) ?></textarea>
                    </div>
                    <div class="field">
                        <label for="hero_image_file">Gambar hero</label>
                        <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
                            <img src="<?= e(upload_url($s('hero_image'))) ?>" alt="Gambar hero saat ini" style="width:180px; height:110px; object-fit:cover; border-radius:10px; border:1px solid var(--line);">
                            <div style="flex:1; min-width:200px;">
                                <input class="input" type="file" id="hero_image_file" name="hero_image_file" accept="image/*">
                                <span class="hint">Biarkan kosong jika tidak ingin mengganti. Rasio ideal 16:9, maksimal 4 MB.</span>
                            </div>
                        </div>
                    </div>
                    <div class="field">
                        <label for="about_title">Judul bagian tentang</label>
                        <input class="input" type="text" id="about_title" name="about_title" value="<?= e($s('about_title')) ?>">
                    </div>
                    <div class="field">
                        <label for="about_text">Paragraf pertama tentang</label>
                        <textarea class="textarea" id="about_text" name="about_text" rows="4"><?= e($s('about_text')) ?></textarea>
                    </div>
                    <div class="field">
                        <label for="about_text_2">Paragraf kedua tentang</label>
                        <textarea class="textarea" id="about_text_2" name="about_text_2" rows="4"><?= e($s('about_text_2')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel" style="margin-top:20px;">
        <div class="panel__head"><div><h2>Pembayaran</h2><p>Rekening bank dan catatan pembayaran untuk pelanggan.</p></div></div>
        <div class="panel__body">
            <div class="form-section">
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="bank_name">Nama bank utama</label>
                        <input class="input" type="text" id="bank_name" name="bank_name" value="<?= e($s('bank_name')) ?>">
                    </div>
                    <div class="field">
                        <label for="bank_number">Nomor rekening utama</label>
                        <input class="input" type="text" id="bank_number" name="bank_number" value="<?= e($s('bank_number')) ?>">
                    </div>
                    <div class="field">
                        <label for="bank_holder">Nama pemilik rekening</label>
                        <input class="input" type="text" id="bank_holder" name="bank_holder" value="<?= e($s('bank_holder')) ?>">
                    </div>
                    <div class="field">
                        <label for="invoice_prefix">Prefix kode invoice</label>
                        <input class="input" type="text" id="invoice_prefix" name="invoice_prefix" value="<?= e($s('invoice_prefix')) ?>" maxlength="8">
                    </div>
                    <div class="field">
                        <label for="bank2_name">Nama bank alternatif</label>
                        <input class="input" type="text" id="bank2_name" name="bank2_name" value="<?= e($s('bank2_name')) ?>">
                    </div>
                    <div class="field">
                        <label for="bank2_number">Nomor rekening alternatif</label>
                        <input class="input" type="text" id="bank2_number" name="bank2_number" value="<?= e($s('bank2_number')) ?>">
                    </div>
                    <div class="field">
                        <label for="bank2_holder">Pemilik rekening alternatif</label>
                        <input class="input" type="text" id="bank2_holder" name="bank2_holder" value="<?= e($s('bank2_holder')) ?>">
                    </div>
                    <div class="field">
                        <label for="tracking_prefix">Prefix resi paket</label>
                        <input class="input" type="text" id="tracking_prefix" name="tracking_prefix" value="<?= e($s('tracking_prefix')) ?>" maxlength="8">
                    </div>
                    <div class="field field--full">
                        <label for="payment_note">Catatan pembayaran</label>
                        <textarea class="textarea" id="payment_note" name="payment_note" rows="3"><?= e($s('payment_note')) ?></textarea>
                    </div>
                    <div class="field field--full">
                        <label for="booking_terms">Syarat &amp; ketentuan pemesanan</label>
                        <textarea class="textarea" id="booking_terms" name="booking_terms" rows="4"><?= e($s('booking_terms')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel" style="margin-top:20px;">
        <div class="panel__head"><div><h2>Sistem</h2><p>Kontrol teknis dan mode perawatan.</p></div></div>
        <div class="panel__body">
            <div class="form-section">
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label class="switch">
                            <input type="checkbox" name="maintenance" value="1" <?= $s('maintenance') === '1' ? 'checked' : '' ?>>
                            <span class="switch__track"></span>
                            <span>Mode perawatan</span>
                        </label>
                        <span class="hint">Saat aktif, pengunjung akan melihat halaman pemberitahuan. Dashboard admin tetap dapat diakses.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; gap:12px; margin-top:24px;">
        <button class="btn btn--primary" type="submit"><?= icon('check') ?> Simpan Pengaturan</button>
        <a class="btn btn--outline" href="<?= url('/admin') ?>">Batal</a>
    </div>
</form>
