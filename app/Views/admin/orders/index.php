<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 style="font-weight:800;margin-bottom:2px;">Daftar Pesanan</h5>
        <p style="font-size:0.82rem;color:var(--text-muted);margin:0;">Kelola dan pantau semua pesanan pelanggan</p>
    </div>
    <?php if ($waitingCount > 0): ?>
    <div style="background:#FEF9C3;border:1px solid #FDE68A;border-radius:10px;padding:10px 16px;">
        <span style="font-size:0.85rem;color:#92400E;font-weight:600;">
            <i class="fa-solid fa-hourglass-half me-1 text-warning"></i>
            <?= $waitingCount ?> pesanan menunggu verifikasi pembayaran
        </span>
    </div>
    <?php endif; ?>
</div>

<!-- Filter Bar -->
<form action="/admin/orders" method="get" class="table-card mb-3">
    <div style="padding:12px 16px;display:flex;align-items:center;gap:8px;flex-wrap:nowrap;overflow-x:auto;">
        <!-- Search -->
        <div class="search-input-wrap" style="flex:1;min-width:160px;">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari no. pesanan / nama / email..." value="<?= esc($search) ?>" style="padding-left:32px;">
        </div>
        <!-- Status -->
        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm" style="width:180px;flex-shrink:0;border-radius:9px;">
            <option value="">Semua Status</option>
            <?php foreach ($allStatuses as $s): ?>
            <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>>
                <?= $statusLabels[$s] ?? ucfirst($s) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <!-- Tombol -->
        <button type="submit" class="btn-admin-primary btn-admin-sm" style="flex-shrink:0;white-space:nowrap;">
            <i class="fa-solid fa-magnifying-glass"></i> Filter
        </button>
        <?php if ($search || $statusFilter): ?>
        <a href="/admin/orders" style="flex-shrink:0;font-size:0.82rem;color:var(--text-muted);text-decoration:none;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        <?php endif; ?>
    </div>
</form>

<!-- Tab Status Cepat -->
<div class="d-flex gap-2 flex-wrap mb-3">
    <?php
    $tabs = ['' => 'Semua'] + $statusLabels;
    foreach ($tabs as $val => $label):
        $isActive = $statusFilter === $val;
        $url = $val ? '/admin/orders?status='.$val.($search ? '&search='.urlencode($search) : '') : '/admin/orders'.($search ? '?search='.urlencode($search) : '');
    ?>
    <a href="<?= $url ?>"
       style="display:inline-flex;align-items:center;padding:5px 14px;border-radius:99px;font-size:0.78rem;font-weight:600;text-decoration:none;transition:all 0.15s;
              background:<?= $isActive ? 'var(--primary)' : 'var(--body-bg)' ?>;
              color:<?= $isActive ? '#fff' : 'var(--text-muted)' ?>;
              border:1.5px solid <?= $isActive ? 'var(--primary)' : 'var(--border)' ?>;">
        <?= $label ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h6><i class="fa-solid fa-receipt"></i> Pesanan (<?= count($orders) ?> di halaman ini)</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr>
                <th>#</th>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Pembayaran</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr></thead>
            <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="text-center py-5">
                    <i class="fa-solid fa-inbox" style="font-size:2.5rem;color:var(--border);display:block;margin-bottom:10px;"></i>
                    <span class="text-muted">Tidak ada pesanan ditemukan</span>
                </td></tr>
            <?php else: ?>
            <?php foreach ($orders as $i => $order):
                $statusClass = [
                    'pending'              => 'status-pending',
                    'waiting_verification' => 'status-paid',
                    'paid'                 => 'status-shipped',
                    'shipped'              => 'status-shipped',
                    'completed'            => 'status-completed',
                    'cancelled'            => 'status-cancelled',
                    'rejected'             => 'status-cancelled',
                    'cod_pending'          => 'status-pending',
                ][$order['status']] ?? 'status-pending';
                $statusLabel = $statusLabels[$order['status']] ?? ucfirst($order['status']);
                $channelLabel = strtoupper($order['payment_channel'] ?? $order['payment_method'] ?? '-');
            ?>
            <tr>
                <td style="color:var(--text-muted);font-size:0.8rem;"><?= $i + 1 ?></td>
                <td>
                    <a href="/admin/orders/<?= $order['id'] ?>" class="fw-semibold text-decoration-none" style="color:var(--primary);">
                        #<?= esc($order['order_number']) ?>
                    </a>
                    <?php if ($order['status'] === 'waiting_verification'): ?>
                    <span style="background:#FEF3C7;color:#D97706;font-size:0.65rem;font-weight:700;padding:2px 7px;border-radius:5px;margin-left:4px;">Aksi</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="fw-semibold"><?= esc($order['user_name'] ?? '-') ?></div>
                    <small style="color:var(--text-muted);"><?= esc($order['user_email'] ?? '') ?></small>
                </td>
                <td>
                    <small style="background:var(--body-bg);padding:3px 8px;border-radius:6px;font-weight:600;font-size:0.75rem;"><?= $channelLabel ?></small>
                </td>
                <td class="fw-semibold">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                <td><span class="status-badge <?= $statusClass ?>"><?= $statusLabel ?></span></td>
                <td style="color:var(--text-muted);font-size:0.82rem;"><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                <td>
                    <a href="/admin/orders/<?= $order['id'] ?>" class="btn-admin-primary btn-admin-sm">
                        <i class="fa-solid fa-eye"></i> Detail
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pager): ?>
    <div style="padding:14px 18px;border-top:1px solid var(--border);">
        <?= $pager->links('orders', 'admin_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
