<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div class="on-page-header">
    <h1><i class="fa-solid fa-receipt"></i> Detail Pesanan</h1>
    <nav><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="/orders">Pesanan Saya</a></li>
        <li class="breadcrumb-item active"><?= esc($order['order_number']) ?></li>
    </ol></nav>
</div>

<section class="py-5">
<div class="container">
<?php
$statusConfig = [
    'pending'              => ['class'=>'on-status-pending',   'icon'=>'fa-clock',          'label'=>'Menunggu Pembayaran'],
    'waiting_verification' => ['class'=>'on-status-pending',   'icon'=>'fa-hourglass-half', 'label'=>'Menunggu Verifikasi'],
    'paid'                 => ['class'=>'on-status-paid',      'icon'=>'fa-circle-check',   'label'=>'Pembayaran Diterima'],
    'shipped'              => ['class'=>'on-status-shipped',   'icon'=>'fa-truck',          'label'=>'Sedang Dikirim'],
    'completed'            => ['class'=>'on-status-completed', 'icon'=>'fa-box-open',       'label'=>'Selesai'],
    'cancelled'            => ['class'=>'on-status-cancelled', 'icon'=>'fa-circle-xmark',   'label'=>'Dibatalkan'],
    'rejected'             => ['class'=>'on-status-cancelled', 'icon'=>'fa-ban',            'label'=>'Pembayaran Ditolak'],
    'cod_pending'          => ['class'=>'on-status-pending',   'icon'=>'fa-hand-holding-dollar','label'=>'COD - Menunggu Pengiriman'],
];
$sc = $statusConfig[$order['status']] ?? ['class'=>'on-status-pending','icon'=>'fa-circle-question','label'=>$order['status']];
$isCOD  = ($order['payment_method'] === 'cod');
$status = $order['status'];
?>

<div class="row g-4">
<!-- LEFT -->
<div class="col-lg-8">

    <!-- Header -->
    <div class="on-card mb-4">
        <div class="card-body-on">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <p style="font-size:0.78rem;color:var(--on-text-muted);margin-bottom:4px;text-transform:uppercase;letter-spacing:0.5px;">Nomor Pesanan</p>
                    <h5 style="font-size:1.1rem;font-weight:800;color:var(--on-dark);margin-bottom:6px;"><?= esc($order['order_number']) ?></h5>
                    <p style="color:var(--on-text-muted);font-size:0.82rem;margin:0;">
                        <i class="fa-regular fa-calendar me-1"></i>
                        <?= date('d F Y, H:i', strtotime($order['created_at'])) ?> WIB
                    </p>
                </div>
                <span class="on-status <?= $sc['class'] ?>" style="font-size:0.82rem;padding:7px 16px;">
                    <i class="fa-solid <?= $sc['icon'] ?>"></i> <?= $sc['label'] ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Timeline Status -->
    <div class="on-card mb-4">
        <div class="card-header-on"><i class="fa-solid fa-timeline"></i> Riwayat Status</div>
        <div class="card-body-on">
            <?php
            $timelineSteps = $isCOD ? [
                ['key'=>'cod_pending','icon'=>'fa-hand-holding-dollar','label'=>'Pesanan Dibuat (COD)','time'=>$order['created_at']],
                ['key'=>'shipped',    'icon'=>'fa-truck',              'label'=>'Pesanan Dikirim',    'time'=>$order['shipped_at']],
                ['key'=>'completed',  'icon'=>'fa-box-open',           'label'=>'Pesanan Selesai',    'time'=>$order['completed_at']],
            ] : [
                ['key'=>'pending',              'icon'=>'fa-clock',          'label'=>'Pesanan Dibuat',          'time'=>$order['created_at']],
                ['key'=>'waiting_verification', 'icon'=>'fa-hourglass-half', 'label'=>'Bukti Diupload',          'time'=>null],
                ['key'=>'paid',                 'icon'=>'fa-circle-check',   'label'=>'Pembayaran Diverifikasi', 'time'=>$order['paid_at']],
                ['key'=>'shipped',              'icon'=>'fa-truck',          'label'=>'Pesanan Dikirim',         'time'=>$order['shipped_at']],
                ['key'=>'completed',            'icon'=>'fa-box-open',       'label'=>'Pesanan Selesai',         'time'=>$order['completed_at']],
            ];
            $statusOrder = ['pending','waiting_verification','paid','shipped','completed','cod_pending'];
            $currentIdx  = array_search($status, $statusOrder);
            $isCancelled = in_array($status, ['cancelled','rejected']);
            ?>
            <div style="position:relative;padding-left:36px;">
                <?php foreach ($timelineSteps as $i => $step):
                    $stepIdx  = array_search($step['key'], $statusOrder);
                    $isDone   = !$isCancelled && ($status === $step['key'] || ($currentIdx !== false && $stepIdx <= $currentIdx));
                    $isActive = ($status === $step['key']);
                    $dotColor = $isDone ? 'var(--on-primary)' : '#CBD5E1';
                    $textColor= $isDone ? 'var(--on-dark)' : 'var(--on-text-muted)';
                ?>
                <div style="position:relative;margin-bottom:<?= $i < count($timelineSteps)-1 ? '24px' : '0' ?>;">
                    <!-- Dot -->
                    <div style="position:absolute;left:-36px;top:2px;width:22px;height:22px;border-radius:50%;background:<?= $dotColor ?>;display:flex;align-items:center;justify-content:center;box-shadow:<?= $isDone ? '0 0 0 3px rgba(22,163,74,0.15)' : 'none' ?>;">
                        <i class="fa-solid <?= $step['icon'] ?>" style="color:#fff;font-size:0.6rem;"></i>
                    </div>
                    <!-- Line -->
                    <?php if ($i < count($timelineSteps)-1): ?>
                    <div style="position:absolute;left:-26px;top:24px;width:2px;height:100%;background:<?= $isDone ? 'var(--on-primary)' : '#E2E8F0' ?>;opacity:0.5;"></div>
                    <?php endif; ?>
                    <!-- Content -->
                    <div>
                        <p style="margin:0;font-weight:<?= $isActive ? '800' : '600' ?>;color:<?= $textColor ?>;font-size:0.88rem;"><?= $step['label'] ?></p>
                        <?php if ($isDone && $step['time']): ?>
                        <small style="color:var(--on-text-muted);"><?= date('d M Y, H:i', strtotime($step['time'])) ?> WIB</small>
                        <?php elseif ($isActive && !$step['time']): ?>
                        <small style="color:var(--on-primary);">Sekarang</small>
                        <?php endif; ?>
                        <!-- Tracking number -->
                        <?php if ($step['key'] === 'shipped' && !empty($order['tracking_number']) && $isDone): ?>
                        <div style="background:var(--on-primary-light);border-radius:8px;padding:8px 12px;margin-top:6px;display:inline-block;">
                            <small style="color:var(--on-text-muted);font-size:0.72rem;">No. Resi:</small>
                            <div style="font-weight:800;color:var(--on-primary);font-size:0.92rem;letter-spacing:1px;"><?= esc($order['tracking_number']) ?></div>
                            <small style="color:var(--on-text-muted);"><?= strtoupper($order['shipping_courier'] ?? '') ?> <?= ucfirst($order['shipping_service'] ?? '') ?></small>
                        </div>
                        <?php endif; ?>
                        <!-- Rejected note -->
                        <?php if ($step['key'] === 'pending' && $status === 'rejected'): ?>
                        <div style="background:#FEE2E2;border-radius:8px;padding:8px 12px;margin-top:6px;">
                            <small style="color:#DC2626;font-weight:600;"><i class="fa-solid fa-ban me-1"></i>Pembayaran ditolak admin. Silakan upload ulang bukti pembayaran.</small>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Cancelled -->
                <?php if ($isCancelled): ?>
                <div style="position:relative;margin-top:24px;">
                    <div style="position:absolute;left:-36px;top:2px;width:22px;height:22px;border-radius:50%;background:#EF4444;display:flex;align-items:center;justify-content:center;">
                        <i class="fa-solid fa-circle-xmark" style="color:#fff;font-size:0.6rem;"></i>
                    </div>
                    <p style="margin:0;font-weight:700;color:#EF4444;font-size:0.88rem;"><?= $status === 'rejected' ? 'Pembayaran Ditolak' : 'Pesanan Dibatalkan' ?></p>
                    <?php if ($order['cancelled_at']): ?>
                    <small style="color:var(--on-text-muted);"><?= date('d M Y, H:i', strtotime($order['cancelled_at'])) ?> WIB</small>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Items -->
    <div class="on-card mb-4">
        <div class="card-header-on"><i class="fa-solid fa-box-open"></i> Produk yang Dipesan</div>
        <div class="card-body-on p-0">
            <table class="on-table">
                <thead><tr>
                    <th>Produk</th>
                    <th class="text-center">Qty</th>
                    <th class="text-center">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <?php if (!empty($item['product_image'])): ?>
                                <div style="width:48px;height:48px;border-radius:8px;overflow:hidden;flex-shrink:0;border:1px solid var(--on-border);">
                                    <img src="/uploads/products/<?= esc($item['product_image']) ?>" alt="<?= esc($item['product_name']) ?>" style="width:100%;height:100%;object-fit:cover;">
                                </div>
                            <?php else: ?>
                                <div style="width:48px;height:48px;border-radius:8px;background:var(--on-card);flex-shrink:0;display:flex;align-items:center;justify-content:center;color:var(--on-text-muted);border:1px solid var(--on-border);">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <span style="font-weight:600;"><?= esc($item['product_name']) ?></span>
                                <?php if (!empty($item['variant'])): ?>
                                <div style="margin-top:3px;">
                                    <?php foreach (explode(', ', $item['variant']) as $vp): ?>
                                    <span style="display:inline-block;background:#EFF6FF;color:#2563EB;font-size:0.68rem;font-weight:700;padding:1px 7px;border-radius:5px;margin-right:3px;"><?= esc($vp) ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td class="text-center"><?= $item['quantity'] ?></td>
                    <td class="text-center">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                    <td class="text-end" style="font-weight:700;color:var(--on-primary);">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-body-on" style="border-top:1px solid var(--on-border);background:var(--on-body);">
            <?php
            $subtotal   = $order['subtotal_amount'] ?? $order['total_amount'];
            $ongkir     = $order['shipping_cost'] ?? $order['ongkir'] ?? 0;
            $biayaAdmin = $order['biaya_admin'] ?? 2500;
            ?>
            <div class="d-flex justify-content-between mb-2" style="font-size:0.88rem;">
                <span style="color:var(--on-text-muted);">Subtotal Produk</span>
                <span style="font-weight:600;">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size:0.88rem;">
                <span style="color:var(--on-text-muted);"><i class="fa-solid fa-truck me-1" style="color:var(--on-primary);font-size:0.78rem;"></i>Ongkos Kirim
                    <?php if (!empty($order['shipping_courier'])): ?>
                    <small class="d-block" style="color:var(--on-primary);font-weight:600;"><?= strtoupper($order['shipping_courier']) ?> <?= ucfirst($order['shipping_service'] ?? '') ?></small>
                    <?php endif; ?>
                </span>
                <span style="font-weight:600;"><?= $ongkir == 0 ? '<span style="color:#16A34A;">Gratis</span>' : 'Rp ' . number_format($ongkir, 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between mb-3" style="font-size:0.88rem;">
                <span style="color:var(--on-text-muted);">Biaya Admin</span>
                <span style="font-weight:600;">Rp <?= number_format($biayaAdmin, 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between" style="border-top:2px dashed var(--on-border);padding-top:12px;">
                <span style="font-size:1rem;font-weight:800;">Total Pembayaran</span>
                <span style="font-size:1.25rem;font-weight:900;color:var(--on-primary);">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <!-- Bukti Pembayaran -->
    <?php if ($order['payment_receipt']): ?>
    <div class="on-card mb-4">
        <div class="card-header-on"><i class="fa-solid fa-image"></i> Bukti Pembayaran</div>
        <div class="card-body-on text-center">
            <img src="/uploads/receipts/<?= esc($order['payment_receipt']) ?>"
                 alt="Bukti Pembayaran" class="img-fluid"
                 style="max-height:300px;border-radius:10px;border:1px solid var(--on-border);">
            <?php if ($status === 'waiting_verification'): ?>
            <p class="mt-2 mb-0" style="color:#CA8A04;font-size:0.82rem;font-weight:600;">
                <i class="fa-solid fa-hourglass-half me-1"></i>Sedang menunggu verifikasi admin
            </p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Refund info -->
    <?php if ($status === 'cancelled' && $order['refund_amount'] > 0): ?>
    <div class="on-card mb-4" style="border-color:#FCA5A5;">
        <div class="card-header-on" style="background:#FEF2F2;border-color:#FCA5A5;">
            <i class="fa-solid fa-rotate-left" style="color:#DC2626;"></i>
            <span style="color:#DC2626;">Informasi Refund</span>
        </div>
        <div class="card-body-on">
            <p style="font-size:0.9rem;margin-bottom:4px;">
                Dana refund <strong>Rp <?= number_format($order['refund_amount'], 0, ',', '.') ?></strong> akan diproses dalam <strong>3-5 hari kerja</strong>.
            </p>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- RIGHT -->
<div class="col-lg-4">

    <!-- Info Pembayaran -->
    <?php if (in_array($status, ['pending','rejected']) && !$isCOD && $channelInfo): ?>
    <div class="on-card mb-4" style="border-color:var(--on-primary-border);">
        <div class="card-header-on" style="background:var(--on-primary-light);">
            <i class="fa-solid fa-building-columns"></i> Instruksi Pembayaran
        </div>
        <div class="card-body-on">
            <p style="font-size:0.8rem;font-weight:700;color:var(--on-text-muted);text-transform:uppercase;letter-spacing:0.5px;"><?= esc($channelInfo['label']) ?></p>
            <div style="background:var(--on-body);border-radius:10px;padding:14px;margin-bottom:12px;">
                <small style="color:var(--on-text-muted);font-size:0.72rem;">Nomor Rekening/E-Wallet</small>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span id="noRek" style="font-size:1.15rem;font-weight:800;color:var(--on-primary);"><?= esc($channelInfo['norek']) ?></span>
                    <button onclick="copyRek()" type="button" class="btn-on-ghost btn-sm" style="padding:3px 8px;font-size:0.72rem;">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>
                <small style="color:var(--on-text-muted);">a.n <?= esc($channelInfo['atas_nama']) ?></small>
            </div>
            <div style="background:#FEF3C7;border-radius:8px;padding:10px;border-left:3px solid #F59E0B;margin-bottom:14px;">
                <p style="font-size:0.8rem;color:#92400E;margin:0;">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                    Transfer tepat <strong>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></strong>
                </p>
            </div>
            <a href="/orders/upload/<?= $order['id'] ?>" class="btn-on-primary w-100">
                <i class="fa-solid fa-upload"></i>
                <?= $status === 'rejected' ? 'Upload Ulang Bukti' : 'Upload Bukti Pembayaran' ?>
            </a>
        </div>
    </div>

    <?php elseif ($status === 'cod_pending'): ?>
    <div class="on-card mb-4" style="border-color:#FDE68A;">
        <div class="card-header-on" style="background:#FEF9C3;border-color:#FDE68A;">
            <i class="fa-solid fa-hand-holding-dollar" style="color:#CA8A04;"></i>
            <span style="color:#92400E;">Pembayaran COD</span>
        </div>
        <div class="card-body-on">
            <p style="font-size:0.85rem;color:#78350F;margin-bottom:8px;">Siapkan uang tunai:</p>
            <div style="font-size:1.3rem;font-weight:900;color:#92400E;margin-bottom:12px;">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></div>
            <p style="font-size:0.82rem;color:var(--on-text-muted);margin:0;">Bayar langsung kepada kurir saat barang tiba.</p>
        </div>
    </div>

    <?php elseif ($status === 'waiting_verification'): ?>
    <div class="on-card mb-4" style="border-color:#BAE6FD;">
        <div class="card-body-on text-center p-4">
            <i class="fa-solid fa-hourglass-half" style="font-size:2rem;color:#0EA5E9;margin-bottom:10px;display:block;"></i>
            <h6 style="font-weight:700;color:#0C4A6E;">Menunggu Verifikasi</h6>
            <p style="color:var(--on-text-muted);font-size:0.82rem;margin:0;">Admin sedang memverifikasi bukti pembayaran Anda.</p>
        </div>
    </div>

    <?php elseif ($status === 'paid'): ?>
    <div class="on-card mb-4" style="border-color:#BBF7D0;">
        <div class="card-body-on text-center p-4">
            <i class="fa-solid fa-circle-check" style="font-size:2rem;color:#16A34A;margin-bottom:10px;display:block;"></i>
            <h6 style="font-weight:700;color:#14532D;">Pembayaran Diterima</h6>
            <p style="color:var(--on-text-muted);font-size:0.82rem;margin:0;">Pesanan sedang dipersiapkan untuk pengiriman.</p>
        </div>
    </div>

    <?php elseif ($status === 'shipped'): ?>
    <div class="on-card mb-4" style="border-color:var(--on-primary-border);">
        <div class="card-header-on" style="background:var(--on-primary-light);">
            <i class="fa-solid fa-truck"></i> Info Pengiriman
        </div>
        <div class="card-body-on">
            <div style="background:var(--on-body);border-radius:10px;padding:14px;margin-bottom:12px;">
                <small style="color:var(--on-text-muted);font-size:0.72rem;font-weight:700;">Kurir</small>
                <div style="font-weight:700;"><?= strtoupper($order['shipping_courier'] ?? '') ?> <?= ucfirst($order['shipping_service'] ?? '') ?></div>
            </div>
            <?php if (!empty($order['tracking_number'])): ?>
            <div style="background:var(--on-primary-light);border-radius:10px;padding:14px;margin-bottom:12px;">
                <small style="color:var(--on-text-muted);font-size:0.72rem;font-weight:700;">No. Resi</small>
                <div class="d-flex align-items-center gap-2">
                    <span id="noResi" style="font-size:1rem;font-weight:800;color:var(--on-primary);"><?= esc($order['tracking_number']) ?></span>
                    <button onclick="copyResi()" type="button" class="btn-on-ghost btn-sm" style="padding:3px 8px;font-size:0.72rem;">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php elseif ($status === 'completed'): ?>
    <div class="on-card mb-4">
        <div class="card-body-on text-center p-4">
            <i class="fa-solid fa-box-open" style="font-size:2rem;color:var(--on-primary);margin-bottom:10px;display:block;"></i>
            <h6 style="font-weight:700;">Pesanan Selesai</h6>
            <p style="color:var(--on-text-muted);font-size:0.82rem;margin:0;">Terima kasih telah berbelanja di Omah Nini!</p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Alamat Pengiriman -->
    <div class="on-card mb-4">
        <div class="card-header-on"><i class="fa-solid fa-location-dot"></i> Alamat Pengiriman</div>
        <div class="card-body-on">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-user" style="color:var(--on-primary);width:16px;"></i>
                <span style="font-weight:700;"><?= esc($order['shipping_name']) ?></span>
            </div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-phone" style="color:var(--on-primary);width:16px;"></i>
                <span><?= esc($order['shipping_phone']) ?></span>
            </div>
            <div class="d-flex align-items-start gap-2">
                <i class="fa-solid fa-map-pin" style="color:var(--on-primary);width:16px;margin-top:3px;"></i>
                <span style="font-size:0.88rem;"><?= esc($order['shipping_address']) ?></span>
            </div>
            <?php if ($order['notes']): ?>
            <div class="mt-3 p-2" style="background:var(--on-body);border-radius:8px;">
                <small style="color:var(--on-text-muted);">Catatan:</small>
                <p style="font-size:0.85rem;margin:2px 0 0;"><?= esc($order['notes']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Aksi -->
    <div class="d-grid gap-2">
        <?php if ($status === 'completed'): ?>
        <?php
            $userId = session()->get('user_id');
            $alreadyReviewedAll = true;
            foreach ($items as $rItem) {
                if (!$reviewModel->hasReviewed($userId, $order['id'], $rItem['product_id'])) {
                    $alreadyReviewedAll = false;
                    break;
                }
            }
        ?>
        <?php if ($alreadyReviewedAll): ?>
        <div style="background:var(--on-success-light);border-radius:var(--on-radius);padding:12px 16px;text-align:center;font-size:0.87rem;font-weight:600;color:var(--on-success);">
            <i class="fa-solid fa-circle-check me-1"></i> Semua produk sudah diulas. Terima kasih!
        </div>
        <?php else: ?>
        <a href="/reviews/create/<?= $order['id'] ?>" class="btn-on-primary">
            <i class="fa-solid fa-star"></i> Beri Ulasan Produk
        </a>
        <?php endif; ?>

        <?php if (!empty($hasTestimonial)): ?>
        <div style="background:#FEF3C7;border-radius:var(--on-radius);padding:12px 16px;text-align:center;font-size:0.87rem;font-weight:600;color:#92400E;">
            <i class="fa-solid fa-circle-check me-1"></i> Anda sudah memberikan testimoni untuk pesanan ini.
        </div>
        <?php else: ?>
        <a href="/testimoni/submit/<?= $order['id'] ?>" class="btn-on-outline" style="background:linear-gradient(135deg,#F59E0B,#FBBF24);color:#fff;border:none;font-weight:700;">
            <i class="fa-solid fa-comment-dots"></i> Beri Testimoni Toko
        </a>
        <?php endif; ?>
        <?php endif; ?>

        <?php if ($status === 'shipped'): ?>
        <a href="/orders/complete/<?= $order['id'] ?>" class="btn-on-primary"
           onclick="event.preventDefault(); swalComplete(this.href);">
            <i class="fa-solid fa-circle-check"></i> Konfirmasi Terima Barang
        </a>
        <?php endif; ?>

        <?php if (in_array($status, ['pending','waiting_verification','cod_pending','rejected'])): ?>
        <a href="/orders/cancel/<?= $order['id'] ?>" class="btn-on-ghost"
           onclick="event.preventDefault(); swalCancel(this.href);">
            <i class="fa-solid fa-circle-xmark"></i> Batalkan Pesanan
        </a>
        <?php endif; ?>

        <a href="/orders" class="btn-on-outline">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Pesanan
        </a>
    </div>

</div>
</div>
</div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function copyRek() {
    const v = document.getElementById('noRek')?.textContent?.trim();
    if (v) navigator.clipboard.writeText(v).then(() => Swal.mixin({toast:true,position:'top-end',showConfirmButton:false,timer:2000}).fire({icon:'success',title:'Disalin!'}));
}
function copyResi() {
    const v = document.getElementById('noResi')?.textContent?.trim();
    if (v) navigator.clipboard.writeText(v).then(() => Swal.mixin({toast:true,position:'top-end',showConfirmButton:false,timer:2000}).fire({icon:'success',title:'No. resi disalin!'}));
}
function swalComplete(href) {
    Swal.fire({
        title: 'Konfirmasi Terima Barang?',
        html: '<p style="font-size:0.9rem;color:#334155;">Pastikan Anda sudah menerima semua barang dalam kondisi baik sebelum konfirmasi.</p>',
        icon: 'question', showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-circle-check"></i> Ya, Sudah Diterima',
        confirmButtonColor: '#16A34A', cancelButtonText: 'Cek Dulu', reverseButtons: true,
    }).then(r => { if (r.isConfirmed) window.location.href = href; });
}
function swalCancel(href) {
    Swal.fire({
        title: 'Batalkan Pesanan?', icon: 'warning', showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-circle-xmark"></i> Ya, Batalkan',
        confirmButtonColor: '#EF4444', cancelButtonText: 'Tidak', reverseButtons: true, focusCancel: true,
    }).then(r => { if (r.isConfirmed) window.location.href = href; });
}
</script>
<?= $this->endSection() ?>
