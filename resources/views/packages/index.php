<?php
$wa = wa_link('Halo Bali Purnama Express, saya ingin mengirim paket.');
$selectedRoute = (int) old('route_id', 0);
$serviceOld = old('service', 'reguler');
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?= url('/') ?>">Beranda</a><?= icon('chevron-right') ?><span>Kirim Paket</span></nav>
        <h1 class="page-hero__title">Bali Purnama Express</h1>
        <p class="page-hero__sub">Kirim paket antar pulau dengan harga transparan, estimasi cepat, dan tracking resi online. Titipkan paket Anda, kami antar sampai tujuan.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="package-hero">
            <div data-reveal>
                <span class="eyebrow">Layanan Pengiriman</span>
                <h2 style="font-family:var(--font-display); font-weight:500; font-size:clamp(1.9rem,3vw,2.6rem);">Paket sampai, Anda tenang.</h2>
                <p class="text-muted" style="font-size:.95rem; line-height:1.75;">Bali Purnama Express melayani pengiriman paket Surabaya–Bali dan sebaliknya memanfaatkan jadwal keberangkatan armada kami. Setiap paket dicatat, ditimbang, dan dilacak hingga diterima.</p>
                <div class="feature-list" style="margin-top:22px;">
                    <div class="feature-item">
                        <span class="feature-item__num">01</span>
                        <div><strong>Harga transparan</strong><p>Tarif dasar + harga per kg yang jelas. Estimasi langsung muncul saat Anda mengisi form.</p></div>
                    </div>
                    <div class="feature-item">
                        <span class="feature-item__num">02</span>
                        <div><strong>Tracking online</strong><p>Dapatkan nomor resi unik dan pantau status paket kapan pun melalui halaman Cek Resi.</p></div>
                    </div>
                    <div class="feature-item">
                        <span class="feature-item__num">03</span>
                        <div><strong>Ditangani tim berpengalaman</strong><p>Paket dicatat saat diterima dan diserahkan dengan konfirmasi penerima.</p></div>
                    </div>
                </div>
                <img src="<?= asset('assets/images/fleet/express.jpg') ?>" alt="Bali Purnama Express" style="border-radius:var(--radius-lg); margin-top:26px; width:100%; aspect-ratio:16/9; object-fit:cover;" loading="lazy">
            </div>

            <div class="package-calculator" data-reveal="2">
                <div style="margin-bottom:18px;">
                    <h2 style="font-size:1.25rem; margin-bottom:4px;">Buat pengiriman</h2>
                    <p class="text-muted" style="font-size:.82rem; margin:0;">Isi data pengirim, penerima, dan paket Anda.</p>
                </div>
                <form action="<?= url('/kirim-paket') ?>" method="post" class="form-grid" data-quote-form>
                    <?= csrf_field() ?>

                    <div class="form-section">
                        <h3 style="font-size:.9rem;">Rute & layanan</h3>
                        <div class="form-grid">
                            <div class="field <?= error_for('route_id') ? 'has-error' : '' ?>">
                                <label for="pkg-route">Rute pengiriman *</label>
                                <select class="select" id="pkg-route" name="route_id" required>
                                    <option value="">Pilih rute</option>
                                    <?php foreach ($routes as $route):
                                        $base = (float) $route['base_price'];
                                        $perKg = (float) $route['price_per_kg'];
                                        $minWeight = (float) ($route['min_weight'] ?: 1);
                                        ?>
                                        <option value="<?= (int) $route['id'] ?>"
                                                data-base="<?= e($base) ?>"
                                                data-per-kg="<?= e($perKg) ?>"
                                                data-min-weight="<?= e($minWeight) ?>"
                                                data-days="<?= e($route['estimated_days']) ?>"
                                                <?= $selectedRoute === (int) $route['id'] ? 'selected' : '' ?>>
                                            <?= e($route['origin']) ?> → <?= e($route['destination']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (error_for('route_id')): ?><span class="field-error"><?= e(error_for('route_id')) ?></span><?php endif; ?>
                            </div>
                            <div class="form-grid form-grid--2">
                                <div class="field <?= error_for('weight_kg') ? 'has-error' : '' ?>">
                                    <label for="pkg-weight">Berat paket (kg) *</label>
                                    <input class="input" type="number" id="pkg-weight" name="weight_kg" value="<?= e(old('weight_kg', '1')) ?>" min="0.1" max="100" step="0.1" required>
                                    <?php if (error_for('weight_kg')): ?><span class="field-error"><?= e(error_for('weight_kg')) ?></span><?php endif; ?>
                                </div>
                                <div class="field <?= error_for('service') ? 'has-error' : '' ?>">
                                    <label for="pkg-service">Layanan *</label>
                                    <select class="select" id="pkg-service" name="service" required>
                                        <option value="reguler" <?= $serviceOld === 'reguler' ? 'selected' : '' ?>>Reguler</option>
                                        <option value="express" <?= $serviceOld === 'express' ? 'selected' : '' ?>>Express (+50%)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="quote-box">
                            <div style="display:flex; align-items:flex-end; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                                <div>
                                    <small>Estimasi biaya</small>
                                    <strong id="quotePrice">Rp 0</strong>
                                </div>
                                <div style="text-align:right;">
                                    <small>Estimasi tiba</small>
                                    <span id="quoteEta" style="font-size:.9rem; color:#fff; display:block;">—</span>
                                </div>
                            </div>
                            <span id="quoteDetail" style="display:block; margin-top:8px;">Pilih rute untuk melihat estimasi biaya.</span>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 style="font-size:.9rem;">Data pengirim</h3>
                        <div class="form-grid">
                            <div class="form-grid form-grid--2">
                                <div class="field <?= error_for('sender_name') ? 'has-error' : '' ?>">
                                    <label for="sender-name">Nama pengirim *</label>
                                    <input class="input" type="text" id="sender-name" name="sender_name" value="<?= e(old('sender_name')) ?>" required maxlength="120">
                                    <?php if (error_for('sender_name')): ?><span class="field-error"><?= e(error_for('sender_name')) ?></span><?php endif; ?>
                                </div>
                                <div class="field <?= error_for('sender_phone') ? 'has-error' : '' ?>">
                                    <label for="sender-phone">Telepon pengirim *</label>
                                    <input class="input" type="tel" id="sender-phone" name="sender_phone" value="<?= e(old('sender_phone')) ?>" required maxlength="30">
                                    <?php if (error_for('sender_phone')): ?><span class="field-error"><?= e(error_for('sender_phone')) ?></span><?php endif; ?>
                                </div>
                            </div>
                            <div class="field <?= error_for('sender_address') ? 'has-error' : '' ?>">
                                <label for="sender-address">Alamat pengirim *</label>
                                <textarea class="textarea" id="sender-address" name="sender_address" rows="2" required maxlength="400"><?= e(old('sender_address')) ?></textarea>
                                <?php if (error_for('sender_address')): ?><span class="field-error"><?= e(error_for('sender_address')) ?></span><?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 style="font-size:.9rem;">Data penerima</h3>
                        <div class="form-grid">
                            <div class="form-grid form-grid--2">
                                <div class="field <?= error_for('receiver_name') ? 'has-error' : '' ?>">
                                    <label for="receiver-name">Nama penerima *</label>
                                    <input class="input" type="text" id="receiver-name" name="receiver_name" value="<?= e(old('receiver_name')) ?>" required maxlength="120">
                                    <?php if (error_for('receiver_name')): ?><span class="field-error"><?= e(error_for('receiver_name')) ?></span><?php endif; ?>
                                </div>
                                <div class="field <?= error_for('receiver_phone') ? 'has-error' : '' ?>">
                                    <label for="receiver-phone">Telepon penerima *</label>
                                    <input class="input" type="tel" id="receiver-phone" name="receiver_phone" value="<?= e(old('receiver_phone')) ?>" required maxlength="30">
                                    <?php if (error_for('receiver_phone')): ?><span class="field-error"><?= e(error_for('receiver_phone')) ?></span><?php endif; ?>
                                </div>
                            </div>
                            <div class="field <?= error_for('receiver_address') ? 'has-error' : '' ?>">
                                <label for="receiver-address">Alamat penerima *</label>
                                <textarea class="textarea" id="receiver-address" name="receiver_address" rows="2" required maxlength="400"><?= e(old('receiver_address')) ?></textarea>
                                <?php if (error_for('receiver_address')): ?><span class="field-error"><?= e(error_for('receiver_address')) ?></span><?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 style="font-size:.9rem;">Detail barang</h3>
                        <div class="form-grid">
                            <div class="field <?= error_for('item_description') ? 'has-error' : '' ?>">
                                <label for="item-desc">Deskripsi barang *</label>
                                <textarea class="textarea" id="item-desc" name="item_description" rows="2" required maxlength="400" placeholder="Contoh: oleh-oleh kering, pakaian, dokumen."><?= e(old('item_description')) ?></textarea>
                                <?php if (error_for('item_description')): ?><span class="field-error"><?= e(error_for('item_description')) ?></span><?php endif; ?>
                            </div>
                            <div class="form-grid form-grid--2">
                                <div class="field <?= error_for('declared_value') ? 'has-error' : '' ?>">
                                    <label for="declared-value">Nilai barang (opsional)</label>
                                    <input class="input" type="number" id="declared-value" name="declared_value" value="<?= e(old('declared_value')) ?>" min="0" max="100000000">
                                    <?php if (error_for('declared_value')): ?><span class="field-error"><?= e(error_for('declared_value')) ?></span><?php endif; ?>
                                </div>
                                <div class="field">
                                    <label for="pkg-notes">Catatan</label>
                                    <input class="input" type="text" id="pkg-notes" name="notes" value="<?= e(old('notes')) ?>" maxlength="500" placeholder="Fragile, jangan dibalik, dll.">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn--primary btn--block btn--lg" type="submit"><?= icon('package') ?> Buat Pengiriman</button>
                    <p class="text-muted" style="font-size:.72rem; margin:0; text-align:center;">Biaya final dikonfirmasi setelah penimbangan di kantor. Barang terlarang tidak dilayani.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="eyebrow">Tarif Pengiriman</span>
            <h2>Harga jelas, tanpa biaya kejutan.</h2>
            <p>Tarif di bawah merupakan estimasi. Biaya akhir menyesuaikan berat dan layanan yang dipilih.</p>
        </div>
        <div class="surface" style="overflow:hidden;" data-reveal>
            <div class="table-wrap">
                <table class="rate-table">
                    <thead>
                        <tr><th>Rute</th><th>Tarif dasar</th><th>Per kg</th><th>Berat min.</th><th>Estimasi</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($routes as $route): ?>
                            <tr>
                                <td><strong><?= e($route['origin']) ?> → <?= e($route['destination']) ?></strong></td>
                                <td><?= rupiah($route['base_price']) ?></td>
                                <td><?= rupiah($route['price_per_kg']) ?></td>
                                <td><?= rtrim(rtrim(number_format((float) $route['min_weight'], 2, ',', '.'), '0'), ',') ?> kg</td>
                                <td><?= e($route['estimated_days']) ?></td>
                                <td style="text-align:right;"><a class="btn btn--outline btn--sm" href="<?= e($wa . '?text=' . rawurlencode('Halo Bali Purnama Express, saya ingin mengirim paket rute ' . $route['origin'] . ' - ' . $route['destination'] . '.')) ?>" target="_blank" rel="noopener">Tanya</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid--3" style="margin-top:26px;">
            <div class="surface" style="padding:24px;" data-reveal>
                <span style="width:42px;height:42px;border-radius:11px;background:var(--teal-soft);color:var(--teal);display:grid;place-items:center;margin-bottom:14px;"><?= icon('box') ?></span>
                <h3 style="font-size:1rem;">Kemasan aman</h3>
                <p class="text-muted" style="font-size:.85rem; margin:0;">Bungkus barang dengan baik. Kami dapat membantu pengemasan ulang di kantor.</p>
            </div>
            <div class="surface" style="padding:24px;" data-reveal="2">
                <span style="width:42px;height:42px;border-radius:11px;background:var(--gold-soft);color:var(--gold-dark);display:grid;place-items:center;margin-bottom:14px;"><?= icon('truck') ?></span>
                <h3 style="font-size:1rem;">Ikut jadwal armada</h3>
                <p class="text-muted" style="font-size:.85rem; margin:0;">Paket diberangkatkan bersama armada travel untuk estimasi yang lebih cepat.</p>
            </div>
            <div class="surface" style="padding:24px;" data-reveal="3">
                <span style="width:42px;height:42px;border-radius:11px;background:var(--info-soft);color:var(--info);display:grid;place-items:center;margin-bottom:14px;"><?= icon('shield') ?></span>
                <h3 style="font-size:1rem;">Serah-terima tercatat</h3>
                <p class="text-muted" style="font-size:.85rem; margin:0;">Setiap perpindahan status dicatat dan dapat Anda pantau lewat resi.</p>
            </div>
        </div>
    </div>
</section>
