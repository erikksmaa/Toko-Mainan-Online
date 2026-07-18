<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="/admin/orders" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <div>
        <h5 class="fw-bold mb-0" style="color:var(--dark);">Detail Pesanan #<?= esc($order['order_number']) ?></h5>
        <p class="mb-0" style="font-size:0.8rem;color:var(--text-muted);"><?= date('d F Y, H:i', strtotime($order['created_at'])) ?> WIB</p>
    </div>
</div>

<?php
$status      = $order['status'];
$badgeClass  = $statusBadges[$status] ?? 'secondary';
$statusLabel = $statusLabels[$status] ?? ucfirst($status);
$isCOD       = ($order['payment_method'] === 'cod');
?>

<div class="row g-3">
<!-- LEFT -->
<div class="col-lg-8">

    <!-- Status & Items -->
    <div class="card-admin card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fa-solid fa-receipt"></i> Item Pesanan</span>
            <span class="badge bg-<?= $badgeClass ?>" style="font-size:0.82rem;"><?= $statusLabel ?></span>
        </div>
        <div class="card-body">
            <!-- Customer + Shipping Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-2" style="font-size:0.82rem;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);">
                        <i class="fa-solid fa-user me-1" style="color:var(--primary);"></i> Info Pelanggan
                    </h6>
                    <p class="fw-bold mb-1"><?= esc($order['user_name'] ?? '-') ?></p>
                    <p class="mb-1 text-muted small"><?= esc($order['user_email'] ?? '') ?></p>
                    <p class="mb-0 text-muted small"><?= esc($order['user_phone'] ?? '') ?></p>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold mb-2" style="font-size:0.82rem;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);">
                        <i class="fa-solid fa-truck me-1" style="color:var(--primary);"></i> Alamat Pengiriman
                    </h6>
                    <p class="fw-bold mb-1"><?= esc($order['shipping_name']) ?></p>
                    <p class="mb-1 text-muted small"><?= esc($order['shipping_phone']) ?></p>
                    <p class="mb-0 text-muted small"><?= esc($order['shipping_address']) ?></p>
                </div>
            </div>

            <!-- Kurir & Payment Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-2" style="font-size:0.82rem;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);">
                        <i class="fa-solid fa-box me-1" style="color:var(--primary);"></i> Kurir Pengiriman
                    </h6>
                    <?php if (!empty($order['shipping_courier'])): ?>
                    <p class="fw-bold mb-1"><?= strtoupper($order['shipping_courier']) ?></p>
                    <p class="mb-1 text-muted small"><?= ucfirst($order['shipping_service'] ?? '') ?></p>
                    <p class="mb-0 text-muted small">Ongkir: Rp <?= number_format($order['shipping_cost'] ?? $order['ongkir'] ?? 0, 0, ',', '.') ?></p>
                    <?php else: ?>
                    <p class="text-muted small mb-0">-</p>
                    <?php endif; ?>
                    <?php if (!empty($order['tracking_number'])): ?>
                    <div style="background:var(--body-bg);border-radius:8px;padding:8px 12px;margin-top:8px;border-left:3px solid var(--primary);">
                        <small style="color:var(--text-muted);">No. Resi</small>
                        <div style="font-weight:800;color:var(--primary);letter-spacing:1px;"><?= esc($order['tracking_number']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold mb-2" style="font-size:0.82rem;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-muted);">
                        <i class="fa-solid fa-building-columns me-1" style="color:var(--primary);"></i> Metode Pembayaran
                    </h6>
                    <p class="fw-bold mb-1"><?= strtoupper($order['payment_channel'] ?? $order['payment_method'] ?? '-') ?></p>
                    <?php if ($channelInfo): ?>
                    <p class="mb-0 text-muted small"><?= esc($channelInfo['label']) ?></p>
                    <?php endif; ?>
                    <?php if ($order['paid_at']): ?>
                    <small class="text-success"><i class="fa-solid fa-circle-check me-1"></i>Dibayar: <?= date('d M Y H:i', strtotime($order['paid_at'])) ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <hr style="border-color:var(--border);">

            <!-- Order Items -->
            <div class="table-responsive">
                <table class="table">
                    <thead><tr>
                        <th style="background:var(--body-bg);">Produk</th>
                        <th style="background:var(--body-bg);text-align:center;">Harga</th>
                        <th style="background:var(--body-bg);text-align:center;">Qty</th>
                        <th style="background:var(--body-bg);text-align:center;">Subtotal</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($item['product_name']) ?></td>
                        <td class="text-center">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                        <td class="text-center"><span style="background:var(--primary-light);color:var(--primary);padding:3px 10px;border-radius:6px;font-weight:600;"><?= $item['quantity'] ?></span></td>
                        <td class="text-center fw-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot><tr>
                        <td colspan="3" class="text-end fw-bold" style="border-top:2px solid var(--border);">Total Pembayaran</td>
                        <td class="text-center fw-bold" style="border-top:2px solid var(--border);color:var(--primary);font-size:1.05rem;">
                            Rp <?= number_format($order['total_amount'], 0, ',', '.') ?>
                        </td>
                    </tr></tfoot>
                </table>
            </div>

            <?php if ($order['notes']): ?>
            <div class="mt-3 p-3" style="background:var(--body-bg);border-radius:10px;border-left:3px solid var(--primary);">
                <strong><i class="fa-solid fa-note-sticky me-2" style="color:var(--primary);"></i>Catatan:</strong>
                <?= esc($order['notes']) ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bukti Pembayaran -->
    <?php if (!$isCOD): ?>
    <div class="card-admin card mb-3">
        <div class="card-header"><i class="fa-solid fa-image"></i> Bukti Pembayaran</div>
        <div class="card-body">
            <?php if ($order['payment_receipt'] && file_exists(FCPATH . 'uploads/receipts/' . $order['payment_receipt'])): ?>
                <img src="/uploads/receipts/<?= esc($order['payment_receipt']) ?>" class="img-fluid rounded-3 mb-2" alt="Bukti Pembayaran" style="max-height:350px;border:1px solid var(--border);">
                <p class="mb-0 text-muted small"><i class="fa-solid fa-file-image me-1"></i><?= esc($order['payment_receipt']) ?></p>
            <?php else: ?>
                <div class="text-center py-4" style="color:var(--text-muted);">
                    <i class="fa-solid fa-image-slash" style="font-size:2.5rem;display:block;margin-bottom:8px;"></i>
                    <p class="mb-0 small">Belum ada bukti pembayaran.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- RIGHT: Action Panels -->
<div class="col-lg-4">

    <!-- PANEL: APPROVE / REJECT (waiting_verification) -->
    <?php if ($status === 'waiting_verification'): ?>
    <div class="card-admin card mb-3" style="border-color:#FDE68A;">
        <div class="card-header" style="background:#FEF9C3;border-color:#FDE68A;">
            <i class="fa-solid fa-shield-check" style="color:#CA8A04;"></i>
            <span style="color:#92400E;">Verifikasi Pembayaran</span>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-3">Periksa bukti pembayaran, kemudian pilih aksi:</p>

            <!-- Approve -->
            <form action="/admin/orders/approve-payment/<?= $order['id'] ?>" method="post" id="formApprove">
                <?= csrf_field() ?>
                <button type="button" class="btn-admin-primary w-100 mb-2" style="justify-content:center;background:#16A34A;" onclick="swalApprove()">
                    <i class="fa-solid fa-circle-check"></i> Approve Pembayaran
                </button>
            </form>

            <!-- Reject -->
            <form action="/admin/orders/reject-payment/<?= $order['id'] ?>" method="post" id="formReject">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <input type="text" name="reject_reason" class="form-control form-control-sm" placeholder="Alasan penolakan (opsional)" style="border-radius:8px;">
                </div>
                <button type="button" class="w-100 btn btn-sm btn-outline-danger" style="border-radius:8px;" onclick="swalReject()">
                    <i class="fa-solid fa-circle-xmark"></i> Tolak Pembayaran
                </button>
            </form>
        </div>
    </div>

    <!-- PANEL: INPUT RESI / KIRIM (paid atau cod_pending) -->
    <?php elseif (in_array($status, ['paid', 'cod_pending'])): ?>
    <div class="card-admin card mb-3" style="border-color:#BFDBFE;">
        <div class="card-header" style="background:#EFF6FF;border-color:#BFDBFE;">
            <i class="fa-solid fa-truck" style="color:var(--primary);"></i>
            <span style="color:var(--primary);">Proses Pengiriman</span>
        </div>
        <div class="card-body">
            <form action="/admin/orders/ship/<?= $order['id'] ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nomor Resi <span class="text-danger">*</span></label>
                    <input type="text" name="tracking_number" class="form-control form-control-sm" placeholder="Masukkan no. resi" required style="border-radius:8px;" value="<?= esc($order['tracking_number'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kurir</label>
                    <select name="ship_courier" class="form-select form-select-sm" style="border-radius:8px;">
                        <?php foreach ($couriers as $ck => $cv): ?>
                        <option value="<?= $ck ?>" <?= ($order['shipping_courier'] ?? '') === $ck ? 'selected' : '' ?>>
                            <?= $cv['label'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Layanan</label>
                    <select name="ship_service" class="form-select form-select-sm" style="border-radius:8px;">
                        <?php foreach ($couriers as $ck => $cv): ?>
                        <?php foreach ($cv['services'] as $sk => $sv): ?>
                        <option value="<?= $sk ?>" <?= ($order['shipping_service'] ?? '') === $sk ? 'selected' : '' ?>>
                            <?= $sv['label'] ?>
                        </option>
                        <?php endforeach; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-admin-primary w-100" style="justify-content:center;">
                    <i class="fa-solid fa-truck"></i> Kirim Pesanan
                </button>
            </form>
        </div>
    </div>

    <?php endif; ?>

    <!-- PANEL: Update Status Manual -->
    <div class="card-admin card mb-3">
        <div class="card-header"><i class="fa-solid fa-pen-to-square"></i> Update Status Manual</div>
        <div class="card-body">
            <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Status Pesanan</label>
                    <select name="status" class="form-select form-select-sm" style="border-radius:8px;">
                        <?php foreach ($statusLabels as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= $status === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-admin-primary w-100" style="justify-content:center;">
                    <i class="fa-solid fa-circle-check"></i> Simpan Status
                </button>
            </form>
        </div>
    </div>

    <!-- Timeline -->
    <div class="card-admin card">
        <div class="card-header"><i class="fa-solid fa-timeline"></i> Timeline Pesanan</div>
        <div class="card-body">
            <?php
            $timeline = [
                ['label'=>'Pesanan Dibuat',           'time'=>$order['created_at'],  'icon'=>'fa-file-circle-plus', 'color'=>'var(--primary)'],
                ['label'=>'Pembayaran Diverifikasi',  'time'=>$order['paid_at'],     'icon'=>'fa-circle-check',     'color'=>'#16A34A'],
                ['label'=>'Dikirim',                  'time'=>$order['shipped_at'],  'icon'=>'fa-truck',            'color'=>'#0EA5E9'],
                ['label'=>'Selesai',                  'time'=>$order['completed_at'],'icon'=>'fa-box-open',         'color'=>'#7C3AED'],
            ];
            if ($order['cancelled_at']):
                $timeline[] = ['label'=>'Dibatalkan', 'time'=>$order['cancelled_at'],'icon'=>'fa-circle-xmark','color'=>'#EF4444'];
            endif;
            ?>
            <div style="position:relative;padding-left:28px;">
            <?php foreach ($timeline as $i => $t):
                $hasDone = !empty($t['time']);
            ?>
            <div style="position:relative;margin-bottom:<?= $i < count($timeline)-1 ? '20px' : '0' ?>;">
                <div style="position:absolute;left:-28px;top:3px;width:16px;height:16px;border-radius:50%;background:<?= $hasDone ? $t['color'] : '#CBD5E1' ?>;display:flex;align-items:center;justify-content:center;">
                    <i class="fa-solid <?= $t['icon'] ?>" style="color:#fff;font-size:0.5rem;"></i>
                </div>
                <?php if ($i < count($timeline)-1): ?>
                <div style="position:absolute;left:-21px;top:19px;width:2px;height:100%;background:<?= $hasDone ? $t['color'] : '#E2E8F0' ?>;opacity:0.4;"></div>
                <?php endif; ?>
                <p style="margin:0;font-size:0.82rem;font-weight:<?= $hasDone ? '700' : '500' ?>;color:<?= $hasDone ? 'var(--dark)' : 'var(--text-muted)' ?>;"><?= $t['label'] ?></p>
                <?php if ($hasDone): ?>
                <small style="color:var(--text-muted);"><?= date('d M Y, H:i', strtotime($t['time'])) ?> WIB</small>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>

</div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function swalApprove() {
    Swal.fire({
        title: 'Approve Pembayaran?',
        html: '<p style="font-size:0.9rem;color:#334155;">Pesanan akan otomatis berubah ke status <strong>Dibayar</strong> dan siap untuk pengiriman.</p>',
        icon: 'question', showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-circle-check"></i> Ya, Approve',
        confirmButtonColor: '#16A34A', cancelButtonText: 'Batal', reverseButtons: true,
    }).then(r => { if (r.isConfirmed) document.getElementById('formApprove').submit(); });
}
function swalReject() {
    Swal.fire({
        title: 'Tolak Pembayaran?',
        html: '<p style="font-size:0.9rem;color:#334155;">Customer akan diminta untuk mengupload ulang bukti pembayaran.</p>',
        icon: 'warning', showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-circle-xmark"></i> Ya, Tolak',
        confirmButtonColor: '#EF4444', cancelButtonText: 'Batal', reverseButtons: true,
    }).then(r => { if (r.isConfirmed) document.getElementById('formReject').submit(); });
}
</script>
<?= $this->endSection() ?>
