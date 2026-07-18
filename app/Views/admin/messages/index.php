<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 style="font-weight:800;margin-bottom:2px;">Pesan Masuk</h5>
        <p style="font-size:0.82rem;color:var(--text-muted);margin:0;">Pesan yang dikirim pelanggan melalui halaman Kontak</p>
    </div>
    <?php if ($unreadCount > 0): ?>
    <div style="background:#FEF9C3;border:1px solid #FDE68A;border-radius:10px;padding:10px 16px;">
        <span style="font-size:0.85rem;color:#92400E;font-weight:600;">
            <i class="fa-solid fa-envelope me-1 text-warning"></i>
            <?= $unreadCount ?> pesan belum dibaca
        </span>
    </div>
    <?php endif; ?>
</div>

<!-- Filter Bar -->
<form action="/admin/messages" method="get" class="table-card mb-3">
    <div style="padding:12px 16px;display:flex;align-items:center;gap:8px;flex-wrap:nowrap;overflow-x:auto;">
        <!-- Search -->
        <div class="search-input-wrap" style="flex:1;min-width:160px;">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" name="search" class="form-control form-control-sm"
                placeholder="Cari nama / email / topik / pesan..."
                value="<?= esc($search) ?>" style="padding-left:32px;">
        </div>
        <!-- Status Baca -->
        <select name="read" onchange="this.form.submit()" class="form-select form-select-sm" style="width:160px;flex-shrink:0;border-radius:9px;">
            <option value="">Semua Status</option>
            <option value="0" <?= $filterRead === '0' ? 'selected' : '' ?>>Belum Dibaca</option>
            <option value="1" <?= $filterRead === '1' ? 'selected' : '' ?>>Sudah Dibaca</option>
        </select>
        <!-- Tombol -->
        <button type="submit" class="btn-admin-primary btn-admin-sm" style="flex-shrink:0;white-space:nowrap;">
            <i class="fa-solid fa-magnifying-glass"></i> Filter
        </button>
        <?php if ($search || $filterRead !== ''): ?>
        <a href="/admin/messages" style="flex-shrink:0;font-size:0.82rem;color:var(--text-muted);text-decoration:none;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        <?php endif; ?>
    </div>
</form>

<!-- Tab Status Cepat -->
<div class="d-flex gap-2 flex-wrap mb-3">
    <?php
    $tabs = ['' => 'Semua', '0' => 'Belum Dibaca', '1' => 'Sudah Dibaca'];
    foreach ($tabs as $val => $label):
        $isActive = $filterRead === $val;
        $url = '/admin/messages?read=' . $val . ($search ? '&search=' . urlencode($search) : '');
        if ($val === '') $url = '/admin/messages' . ($search ? '?search=' . urlencode($search) : '');
    ?>
    <a href="<?= $url ?>"
       style="display:inline-flex;align-items:center;padding:5px 14px;border-radius:99px;font-size:0.78rem;font-weight:600;text-decoration:none;transition:all 0.15s;
              background:<?= $isActive ? 'var(--primary)' : 'var(--body-bg)' ?>;
              color:<?= $isActive ? '#fff' : 'var(--text-muted)' ?>;
              border:1.5px solid <?= $isActive ? 'var(--primary)' : 'var(--border)' ?>;">
        <?= $label ?>
        <?php if ($val === '0' && $unreadCount > 0): ?>
        <span style="background:<?= $isActive ? 'rgba(255,255,255,0.3)' : '#EF4444' ?>;color:#fff;border-radius:99px;font-size:0.68rem;padding:1px 7px;margin-left:6px;font-weight:700;">
            <?= $unreadCount ?>
        </span>
        <?php endif; ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h6><i class="fa-solid fa-envelope-open-text"></i> Pesan (<?= count($messages) ?> di halaman ini)</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr>
                <th>#</th>
                <th>Pengirim</th>
                <th>Topik</th>
                <th>Pesan</th>
                <th>WhatsApp</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr></thead>
            <tbody>
            <?php if (empty($messages)): ?>
                <tr><td colspan="8" class="text-center py-5">
                    <i class="fa-solid fa-inbox" style="font-size:2.5rem;color:var(--border);display:block;margin-bottom:10px;"></i>
                    <span class="text-muted">Tidak ada pesan ditemukan</span>
                </td></tr>
            <?php else: ?>
            <?php foreach ($messages as $i => $msg): ?>
            <tr style="<?= !$msg['is_read'] ? 'background:rgba(22,163,74,0.03);' : '' ?>">
                <td style="color:var(--text-muted);font-size:0.8rem;"><?= $i + 1 ?></td>
                <td>
                    <div class="fw-semibold" style="<?= !$msg['is_read'] ? 'color:var(--dark);' : '' ?>">
                        <?= !$msg['is_read'] ? '<i class="fa-solid fa-circle" style="color:#EF4444;font-size:0.45rem;vertical-align:middle;margin-right:5px;"></i>' : '' ?>
                        <?= esc($msg['name']) ?>
                    </div>
                    <small style="color:var(--text-muted);"><?= esc($msg['email']) ?></small>
                </td>
                <td>
                    <span style="background:var(--body-bg);padding:3px 10px;border-radius:6px;font-weight:600;font-size:0.75rem;white-space:nowrap;">
                        <?= esc($msg['subject'] ?? '-') ?>
                    </span>
                </td>
                <td style="max-width:220px;">
                    <span style="font-size:0.82rem;color:var(--text-muted);display:block;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;max-width:200px;">
                        <?= esc($msg['message']) ?>
                    </span>
                </td>
                <td>
                    <?php if (!empty($msg['phone'])): ?>
                    <?php
                        $wa = preg_replace('/[^0-9]/', '', $msg['phone']);
                        if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
                        $waText = urlencode("Halo " . $msg['name'] . ", kami dari Omah Nini ingin merespons pesan Anda mengenai \"" . $msg['subject'] . "\".");
                    ?>
                    <a href="https://wa.me/<?= $wa ?>?text=<?= $waText ?>" target="_blank"
                       style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;background:#F0FDF4;border:1px solid #BBF7D0;border-radius:7px;text-decoration:none;font-size:0.75rem;font-weight:600;color:#16A34A;white-space:nowrap;">
                        <i class="fa-brands fa-whatsapp"></i> <?= esc($msg['phone']) ?>
                    </a>
                    <?php else: ?>
                    <span style="color:var(--text-muted);font-size:0.78rem;">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($msg['is_read']): ?>
                    <span class="status-badge status-completed"><i class="fa-solid fa-check"></i> Dibaca</span>
                    <?php else: ?>
                    <span class="status-badge status-pending"><i class="fa-solid fa-circle-dot"></i> Baru</span>
                    <?php endif; ?>
                </td>
                <td style="color:var(--text-muted);font-size:0.82rem;white-space:nowrap;">
                    <?= date('d M Y', strtotime($msg['created_at'])) ?><br>
                    <small><?= date('H:i', strtotime($msg['created_at'])) ?></small>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/admin/messages/<?= $msg['id'] ?>" class="btn-admin-primary btn-admin-sm">
                            <i class="fa-solid fa-eye"></i> Baca
                        </a>
                        <a href="/admin/messages/delete/<?= $msg['id'] ?>"
                           class="btn btn-sm btn-outline-danger" style="border-radius:7px;font-size:0.78rem;"
                           onclick="swalConfirmDelete(event, 'Pesan dari <?= esc(addslashes($msg['name'])) ?> akan dihapus permanen.')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pager): ?>
    <div style="padding:14px 18px;border-top:1px solid var(--border);">
        <?= $pager->links('messages', 'admin_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
