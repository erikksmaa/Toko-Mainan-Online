<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 style="font-weight:800;margin-bottom:2px;">Daftar Pelanggan</h5>
        <p style="font-size:0.82rem;color:var(--text-muted);margin:0;">Data semua pelanggan yang terdaftar</p>
    </div>
</div>

<!-- Filter -->
<form action="/admin/customers" method="get" class="table-card mb-3">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="search-input-wrap" style="flex:1;min-width:200px;">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, email, atau telepon..." value="<?= esc($search) ?>" style="padding-left:34px;">
        </div>
        <button type="submit" class="btn-admin-primary btn-admin-sm"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        <?php if ($search): ?>
        <a href="/admin/customers" style="font-size:0.82rem;color:var(--text-muted);text-decoration:none;display:inline-flex;align-items:center;gap:4px;">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        <?php endif; ?>
    </div>
</form>

<div class="table-card">
    <div class="table-card-header">
        <h6><i class="fa-solid fa-users"></i> Pelanggan (<?= count($customers) ?>)</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email & Telepon</th>
                    <th>Alamat</th>
                    <th class="text-center">Pesanan</th>
                    <th class="text-end">Total Belanja</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="fa-solid fa-users" style="font-size:2.5rem;color:var(--border);display:block;margin-bottom:10px;"></i>
                        <span class="text-muted"><?= $search ? 'Tidak ada pelanggan yang cocok.' : 'Belum ada pelanggan terdaftar.' ?></span>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($customers as $i => $cust): ?>
                <tr>
                    <td style="color:var(--text-muted);font-size:0.8rem;"><?= $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;background:linear-gradient(135deg,var(--primary),#4ADE80);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.75rem;font-weight:700;flex-shrink:0;">
                                <?= strtoupper(substr($cust['name'], 0, 1)) ?>
                            </div>
                            <span class="fw-semibold"><?= esc($cust['name']) ?></span>
                        </div>
                    </td>
                    <td>
                        <div style="color:var(--text-muted);font-size:0.85rem;"><i class="fa-regular fa-envelope me-1"></i> <?= esc($cust['email']) ?></div>
                        <div style="color:var(--text-muted);font-size:0.85rem;"><i class="fa-solid fa-phone me-1"></i> <?= esc($cust['phone'] ?? '-') ?></div>
                    </td>
                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:0.85rem;" title="<?= esc($cust['address'] ?? '') ?>">
                        <?= esc($cust['address'] ?? '-') ?>
                    </td>
                    <td class="text-center">
                        <span class="badge" style="background:var(--primary-light);color:var(--primary);padding:5px 10px;border-radius:6px;"><?= $cust['total_orders'] ?></span>
                    </td>
                    <td class="text-end" style="font-weight:700;color:var(--primary);">
                        Rp <?= number_format($cust['total_spent'] ?? 0, 0, ',', '.') ?>
                    </td>
                    <td style="color:var(--text-muted);font-size:0.85rem;"><?= date('d M Y', strtotime($cust['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pager): ?>
    <div style="padding:14px 18px;border-top:1px solid var(--border);">
        <?= $pager->links('customers', 'admin_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
