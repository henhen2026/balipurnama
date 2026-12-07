<?php
$replySubject = 'Re: ' . ($message['subject'] ?: 'Pesan Anda');
$mailto = 'mailto:' . $message['email'] . '?subject=' . rawurlencode($replySubject);
?>
<div class="page-head">
    <div>
        <a class="link-arrow" href="<?= url('/admin/pesan') ?>" style="margin-bottom:8px;"><?= icon('chevron-left') ?> Semua pesan</a>
        <h1 style="font-size:1.35rem;"><?= e($message['subject'] ?: 'Pesan tanpa subjek') ?></h1>
        <p>Dari <?= e($message['name']) ?> · <?= tanggal_waktu($message['created_at']) ?></p>
    </div>
    <div class="page-head__actions">
        <?= status_badge($message['status']) ?>
        <?php if ($message['email']): ?>
            <a class="btn btn--primary btn--sm" href="<?= e($mailto) ?>"><?= icon('mail') ?> Balas Email</a>
        <?php endif; ?>
        <?php if ($message['phone']): ?>
            <a class="btn btn--outline btn--sm" href="<?= e(wa_link('Halo ' . $message['name'] . ', terima kasih telah menghubungi Bali Purnama 99.', $message['phone'])) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        <?php endif; ?>
    </div>
</div>

<div class="detail-grid">
    <div class="panel">
        <div class="panel__head"><h2>Isi pesan</h2></div>
        <div class="panel__body">
            <div class="detail-list" style="margin-bottom:18px;">
                <div class="detail-row"><span>Nama</span><strong><?= e($message['name']) ?></strong></div>
                <div class="detail-row"><span>Email</span><strong><?= e($message['email'] ?: '-') ?></strong></div>
                <div class="detail-row"><span>Telepon</span><strong><?= e($message['phone'] ?: '-') ?></strong></div>
                <div class="detail-row"><span>Diterima</span><strong><?= tanggal_waktu($message['created_at']) ?></strong></div>
            </div>
            <div class="notice-box" style="white-space:pre-line; font-size:.9rem; line-height:1.8;"><?= e($message['message']) ?></div>
        </div>
    </div>

    <div>
        <div class="panel">
            <div class="panel__head"><h2>Tindakan</h2></div>
            <div class="panel__body">
                <div class="action-stack">
                    <?php if ($message['status'] !== 'replied'): ?>
                        <form action="<?= url('/admin/pesan/' . (int) $message['id'] . '/balas') ?>" method="post">
                            <?= csrf_field() ?>
                            <button class="btn btn--teal btn--block" type="submit"><?= icon('check') ?> Tandai Sudah Dibalas</button>
                        </form>
                    <?php endif; ?>
                    <form action="<?= url('/admin/pesan/' . (int) $message['id'] . '/hapus') ?>" method="post" data-confirm="Hapus pesan ini secara permanen?">
                        <?= csrf_field() ?>
                        <button class="btn btn--danger btn--block" type="submit"><?= icon('trash') ?> Hapus Pesan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel__head"><h2>Ringkasan</h2></div>
            <div class="panel__body">
                <div class="detail-list">
                    <div class="detail-row"><span>Status</span><strong><?= status_badge($message['status']) ?></strong></div>
                    <div class="detail-row"><span>ID pesan</span><strong>#<?= (int) $message['id'] ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
