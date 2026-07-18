<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 style="font-weight:800;margin-bottom:2px;">Manajemen Testimoni</h5>
        <p style="color:var(--text-muted);font-size:0.82rem;margin:0;">Review dan moderasi testimoni dari pelanggan</p>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label mb-1">Total Testimoni</p>
                    <p class="stat-value"><?= $totalAll ?></p>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,var(--primary),#4ADE80);">
                    <i class="fa-solid fa-comments"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label mb-1">Menunggu Approve</p>
                    <p class="stat-value" style="color:var(--warning);"><?= $totalPending ?></p>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#F59E0B,#FCD34D);">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label mb-1">Dipublish</p>
                    <p class="stat-value" style="color:var(--success);"><?= $totalPublished ?></p>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,var(--success),#34D399);">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="table-card">
    <div class="table-card-header">
        <h6><i class="fa-solid fa-comments"></i> Daftar Testimoni</h6>
        <div class="d-flex gap-2">
            <a href="?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-admin-primary' : '' ?>"
               style="<?= $filter !== 'all' ? 'background:var(--body-bg);color:var(--text);border:1.5px solid var(--border);border-radius:8px;font-size:0.82rem;font-weight:600;' : '' ?>">
                Semua
            </a>
            <a href="?filter=pending" class="btn btn-sm <?= $filter === 'pending' ? 'btn-admin-primary' : '' ?>"
               style="<?= $filter !== 'pending' ? 'background:var(--body-bg);color:var(--text);border:1.5px solid var(--border);border-radius:8px;font-size:0.82rem;font-weight:600;' : '' ?>">
                Pending <?= $totalPending > 0 ? '<span style="background:#EF4444;color:#fff;border-radius:99px;font-size:0.65rem;padding:1px 6px;margin-left:4px;">'.$totalPending.'</span>' : '' ?>
            </a>
            <a href="?filter=published" class="btn btn-sm <?= $filter === 'published' ? 'btn-admin-primary' : '' ?>"
               style="<?= $filter !== 'published' ? 'background:var(--body-bg);color:var(--text);border:1.5px solid var(--border);border-radius:8px;font-size:0.82rem;font-weight:600;' : '' ?>">
                Published
            </a>
        </div>
    </div>

    <?php if (empty($testimonials)): ?>
    <div style="padding:48px;text-align:center;">
        <i class="fa-solid fa-comments" style="font-size:2.5rem;color:var(--border);margin-bottom:12px;display:block;"></i>
        <p style="color:var(--text-muted);margin:0;font-weight:500;">Belum ada testimoni<?= $filter !== 'all' ? ' dengan filter ini' : '' ?></p>
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Ulasan</th>
                    <th class="text-center">Rating</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testimonials as $t): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;background:linear-gradient(135deg,var(--primary),#4ADE80);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:0.78rem;flex-shrink:0;">
                                <?= strtoupper(substr($t['name'], 0, 1)) ?>
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:0.88rem;"><?= esc($t['name']) ?></div>
                                <?php if ($t['order_id']): ?>
                                <div style="font-size:0.73rem;color:var(--text-muted);">Order #<?= $t['order_id'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td style="max-width:320px;">
                        <p style="margin:0;font-size:0.85rem;color:var(--text);line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                            <?= esc($t['message']) ?>
                        </p>
                    </td>
                    <td class="text-center">
                        <div style="color:#F59E0B;font-size:0.8rem;">
                            <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                                <i class="fa-solid fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <small style="color:var(--text-muted);font-size:0.72rem;"><?= $t['rating'] ?>/5</small>
                    </td>
                    <td class="text-center">
                        <?php if ($t['is_published']): ?>
                            <span class="status-badge status-shipped"><i class="fa-solid fa-eye"></i> Published</span>
                        <?php else: ?>
                            <span class="status-badge status-pending"><i class="fa-solid fa-hourglass-half"></i> Pending</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center" style="font-size:0.82rem;color:var(--text-muted);white-space:nowrap;">
                        <?= date('d M Y', strtotime($t['created_at'])) ?>
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <?php if (! $t['is_published']): ?>
                            <a href="/admin/testimonials/approve/<?= $t['id'] ?>" class="btn-admin-primary btn-admin-sm"
                               onclick="swalConfirmLink(event,{title:'Publish Testimoni?',text:'Testimoni akan ditampilkan ke publik.',icon:'question',confirmText:'Ya, Publish'})">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <?php else: ?>
                            <a href="/admin/testimonials/reject/<?= $t['id'] ?>" class="btn-admin-primary btn-admin-sm"
                               style="background:linear-gradient(135deg,#64748B,#94A3B8);"
                               onclick="swalConfirmLink(event,{title:'Sembunyikan Testimoni?',text:'Testimoni tidak akan tampil ke publik.',icon:'question',confirmText:'Ya, Sembunyikan'})">
                                <i class="fa-solid fa-eye-slash"></i>
                            </a>
                            <?php endif; ?>
                            <a href="/admin/testimonials/delete/<?= $t['id'] ?>"
                               onclick="swalConfirmDelete(event,'Testimoni ini akan dihapus permanen.')"
                               style="background:linear-gradient(135deg,#EF4444,#F87171);border:none;color:#fff;border-radius:7px;padding:5px 10px;font-size:0.8rem;display:inline-flex;align-items:center;gap:4px;font-weight:600;transition:all 0.2s;text-decoration:none;">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
    <?php if (isset($pager) && $pager): ?>
    <div style="padding:14px 18px;border-top:1px solid var(--border);">
        <?= $pager->links('testimonials', 'admin_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
