<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<!-- Breadcrumb / Back -->
<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="/admin/messages" class="btn btn-sm btn-outline-secondary" style="border-radius:9px;font-size:0.82rem;">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <div>
        <h5 style="font-weight:800;margin-bottom:2px;">Detail Pesan</h5>
        <p style="font-size:0.82rem;color:var(--text-muted);margin:0;">
            Dikirim pada <?= date('d F Y, H:i', strtotime($msg['created_at'])) ?> WIB
        </p>
    </div>
</div>

<div class="row g-4">
    <!-- Left: pesan isi -->
    <div class="col-lg-8">
        <div class="card-admin">
            <div class="card-header">
                <i class="fa-solid fa-envelope-open-text"></i>
                <span><?= esc($msg['subject'] ?? 'Pesan Tanpa Topik') ?></span>
                <?php if ($msg['is_read']): ?>
                <span class="status-badge status-completed ms-auto" style="font-size:0.72rem;">
                    <i class="fa-solid fa-check"></i> Sudah Dibaca
                </span>
                <?php else: ?>
                <span class="status-badge status-pending ms-auto" style="font-size:0.72rem;">
                    <i class="fa-solid fa-circle-dot"></i> Baru
                </span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <!-- Isi Pesan -->
                <div style="background:var(--body-bg);border-radius:12px;padding:20px 22px;line-height:1.8;font-size:0.92rem;color:var(--dark);border:1px solid var(--border);">
                    <?= nl2br(esc($msg['message'])) ?>
                </div>

                <!-- Aksi Balas -->
                <div class="d-flex gap-3 mt-4 flex-wrap">
                    <?php
                        $wa = preg_replace('/[^0-9]/', '', $msg['phone'] ?? '');
                        if (!empty($wa)) {
                            if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
                            $waText = urlencode(
                                "Halo " . $msg['name'] . ",\n\n" .
                                "Kami dari Omah Nini ingin merespons pesan Anda mengenai \"" . $msg['subject'] . "\".\n\n"
                            );
                        }
                    ?>
                    <?php if (!empty($wa)): ?>
                    <a href="https://wa.me/<?= $wa ?>?text=<?= $waText ?>" target="_blank"
                       class="btn-admin-primary" style="background:linear-gradient(135deg,#16A34A,#4ADE80);">
                        <i class="fa-brands fa-whatsapp"></i> Balas via WhatsApp
                    </a>
                    <?php endif; ?>
                    <a href="mailto:<?= esc($msg['email']) ?>?subject=Re: <?= esc($msg['subject'] ?? 'Pesan Anda') ?>"
                       class="btn-admin-primary" style="background:linear-gradient(135deg,#6366F1,#A78BFA);">
                        <i class="fa-solid fa-envelope"></i> Balas via Email
                    </a>
                    <?php if ($msg['is_read']): ?>
                    <a href="/admin/messages/unread/<?= $msg['id'] ?>"
                       class="btn btn-sm btn-outline-secondary" style="border-radius:9px;font-size:0.82rem;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-envelope"></i> Tandai Belum Dibaca
                    </a>
                    <?php endif; ?>
                    <a href="/admin/messages/delete/<?= $msg['id'] ?>"
                       onclick="swalConfirmDelete(event, 'Pesan dari <?= esc(addslashes($msg['name'])) ?> akan dihapus permanen.')"
                       class="btn btn-sm btn-outline-danger" style="border-radius:9px;font-size:0.82rem;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-trash"></i> Hapus Pesan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: info pengirim -->
    <div class="col-lg-4">
        <div class="card-admin mb-3">
            <div class="card-header">
                <i class="fa-solid fa-user"></i> Info Pengirim
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <!-- Nama -->
                    <div>
                        <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:3px;">Nama Lengkap</p>
                        <p style="font-weight:700;font-size:0.92rem;color:var(--dark);margin:0;"><?= esc($msg['name']) ?></p>
                    </div>
                    <!-- Email -->
                    <div>
                        <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:3px;">Alamat Email</p>
                        <a href="mailto:<?= esc($msg['email']) ?>"
                           style="font-weight:600;font-size:0.88rem;color:var(--primary);text-decoration:none;">
                            <i class="fa-solid fa-envelope me-1"></i><?= esc($msg['email']) ?>
                        </a>
                    </div>
                    <!-- WhatsApp -->
                    <div>
                        <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:3px;">Nomor WhatsApp</p>
                        <?php if (!empty($msg['phone'])): ?>
                        <?php
                            $waNum = preg_replace('/[^0-9]/', '', $msg['phone']);
                            if (str_starts_with($waNum, '0')) $waNum = '62' . substr($waNum, 1);
                            $waTextDetail = urlencode("Halo " . $msg['name'] . ", kami dari Omah Nini.");
                        ?>
                        <a href="https://wa.me/<?= $waNum ?>?text=<?= $waTextDetail ?>" target="_blank"
                           style="display:inline-flex;align-items:center;gap:7px;padding:7px 14px;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:9px;text-decoration:none;font-size:0.85rem;font-weight:700;color:#16A34A;">
                            <i class="fa-brands fa-whatsapp" style="font-size:1.1rem;"></i>
                            <?= esc($msg['phone']) ?>
                        </a>
                        <?php else: ?>
                        <span style="color:var(--text-muted);font-size:0.85rem;font-style:italic;">Tidak diisi</span>
                        <?php endif; ?>
                    </div>
                    <!-- Topik -->
                    <div>
                        <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:3px;">Topik</p>
                        <span style="background:var(--primary-light);color:var(--primary);padding:4px 12px;border-radius:7px;font-weight:700;font-size:0.82rem;">
                            <?= esc($msg['subject'] ?? '-') ?>
                        </span>
                    </div>
                    <!-- Tanggal -->
                    <div>
                        <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);margin-bottom:3px;">Tanggal Kirim</p>
                        <p style="font-size:0.88rem;color:var(--dark);margin:0;font-weight:600;">
                            <i class="fa-solid fa-calendar-days me-1" style="color:var(--text-muted);"></i>
                            <?= date('d F Y', strtotime($msg['created_at'])) ?>
                        </p>
                        <p style="font-size:0.82rem;color:var(--text-muted);margin:2px 0 0;">
                            <i class="fa-solid fa-clock me-1"></i>
                            <?= date('H:i', strtotime($msg['created_at'])) ?> WIB
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigasi -->
        <div class="card-admin">
            <div class="card-header">
                <i class="fa-solid fa-list"></i> Navigasi
            </div>
            <div class="card-body" style="padding:14px 18px;">
                <a href="/admin/messages" class="d-flex align-items-center gap-3 text-decoration-none p-2"
                   style="border-radius:9px;transition:background 0.2s;"
                   onmouseover="this.style.background='var(--body-bg)'" onmouseout="this.style.background=''">
                    <div style="width:34px;height:34px;background:var(--primary-light);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-inbox" style="color:var(--primary);font-size:0.85rem;"></i>
                    </div>
                    <div>
                        <p style="font-weight:700;font-size:0.85rem;color:var(--dark);margin:0;">Semua Pesan</p>
                        <small style="color:var(--text-muted);"><?= $unreadCount ?> belum dibaca</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
