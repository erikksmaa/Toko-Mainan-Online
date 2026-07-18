<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <!-- Checkout Steps -->
        <div class="on-checkout-steps">
            <div class="step done"><span class="step-num"><i class="fa-solid fa-check"></i></span> <span>Keranjang</span></div>
            <div class="step-line done"></div>
            <div class="step done"><span class="step-num"><i class="fa-solid fa-check"></i></span> <span>Checkout</span></div>
            <div class="step-line done"></div>
            <div class="step active"><span class="step-num">3</span> <span>Pembayaran</span></div>
        </div>

        <?php
        $isCOD      = ($order['payment_channel'] === 'cod');
        $isPickup   = ($order['shipping_courier'] === 'pickup');
        $needUpload = !$isCOD;
        ?>

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- Header Sukses -->
                <div class="text-center mb-5 fade-up">
                    <div style="margin-bottom:12px;">
                        <div style="width:90px;height:90px;background:linear-gradient(135deg,#10B981,#34D399);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 8px 32px rgba(16,185,129,0.35);">
                            <i class="fa-solid fa-circle-check" style="color:#fff;font-size:2.2rem;"></i>
                        </div>
                    </div>
                    <h2 style="font-weight:800;color:var(--on-dark);margin-bottom:8px;">Pesanan Berhasil Dibuat!</h2>
                    <p style="color:var(--on-text-muted);max-width:440px;margin:0 auto;">
                        <?php if ($isCOD): ?>
                        Pesanan Anda telah diterima. Tim kami akan segera memproses dan mengirimkan barang.
                        <?php else: ?>
                        Terima kasih! Silakan selesaikan pembayaran sesuai instruksi di bawah.
                        <?php endif; ?>
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-<?= $needUpload ? '7' : '12' ?>">

                        <!-- Info Pesanan -->
                        <div class="on-card mb-4 fade-up" style="transition-delay:0.05s;">
                            <div class="card-header-on"><i class="fa-solid fa-receipt"></i> Ringkasan Pesanan</div>
                            <div class="card-body-on">
                                <div class="row g-3 mb-4">
                                    <div class="col-6">
                                        <small style="color:var(--on-text-muted);font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">No. Pesanan</small>
                                        <p style="font-weight:800;font-size:0.95rem;margin-bottom:0;color:var(--on-primary);"><?= esc($order['order_number']) ?></p>
                                    </div>
                                    <div class="col-6 text-end">
                                        <small style="color:var(--on-text-muted);font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">Total Tagihan</small>
                                        <p style="font-weight:900;color:var(--on-primary);font-size:1.3rem;margin-bottom:0;">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                                    </div>
                                </div>

                                <!-- Items ringkas -->
                                <?php foreach ($items as $item): ?>
                                <div class="d-flex justify-content-between align-items-start mb-3" style="font-size:0.85rem;">
                                    <div class="d-flex align-items-start gap-3">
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
                                            <span><?= esc($item['product_name']) ?> <span style="color:var(--on-text-muted);">x<?= $item['quantity'] ?></span></span>
                                            <?php if (!empty($item['variant'])): ?>
                                            <div style="margin-top:3px;">
                                                <?php foreach (explode(', ', $item['variant']) as $vp): ?>
                                                <span style="display:inline-block;background:#EFF6FF;color:#2563EB;font-size:0.68rem;font-weight:700;padding:1px 7px;border-radius:5px;margin-right:3px;"><?= esc($vp) ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <span style="font-weight:600;white-space:nowrap;margin-left:12px;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                                </div>
                                <?php endforeach; ?>

                                <hr style="border-color:var(--on-border);margin:12px 0;">

                                <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem;">
                                    <span style="color:var(--on-text-muted);">Ongkos Kirim</span>
                                    <span>Rp <?= number_format($order['shipping_cost'] ?? $order['ongkir'] ?? 0, 0, ',', '.') ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem;">
                                    <span style="color:var(--on-text-muted);">Biaya Admin</span>
                                    <span>Rp <?= number_format($order['biaya_admin'] ?? 2500, 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Info Pengiriman -->
                        <div class="on-card mb-4 fade-up" style="transition-delay:0.1s;">
                            <div class="card-header-on"><i class="fa-solid fa-truck"></i> Info Pengiriman</div>
                            <div class="card-body-on">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fa-solid fa-user" style="color:var(--on-primary);width:16px;"></i>
                                    <span style="font-weight:700;"><?= esc($order['shipping_name']) ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fa-solid fa-phone" style="color:var(--on-primary);width:16px;"></i>
                                    <span><?= esc($order['shipping_phone']) ?></span>
                                </div>
                                <div class="d-flex align-items-start gap-2 mb-3">
                                    <i class="fa-solid fa-map-pin" style="color:var(--on-primary);width:16px;margin-top:3px;"></i>
                                    <span style="font-size:0.9rem;"><?= esc($order['shipping_address']) ?></span>
                                </div>
                                <?php if (!empty($order['shipping_courier']) && $order['shipping_courier'] !== 'pickup'): ?>
                                <div style="background:var(--on-body);border-radius:8px;padding:10px 14px;">
                                    <small style="color:var(--on-text-muted);font-size:0.75rem;font-weight:700;">Kurir</small>
                                    <p style="margin:0;font-weight:600;font-size:0.9rem;">
                                        <?= strtoupper($order['shipping_courier']) ?> - <?= ucfirst($order['shipping_service']) ?>
                                    </p>
                                </div>
                                <?php elseif ($isPickup): ?>
                                <div style="background:#F0FDF4;border-radius:8px;padding:10px 14px;">
                                    <p style="margin:0;font-weight:600;font-size:0.9rem;color:#16A34A;">
                                        <i class="fa-solid fa-store me-1"></i> Ambil di Toko
                                    </p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- COD Info -->
                        <?php if ($isCOD): ?>
                        <div style="background:#FEF9C3;border-radius:14px;padding:20px;border-left:4px solid #F59E0B;" class="mb-4 fade-up" style="transition-delay:0.15s;">
                            <h6 style="font-weight:700;color:#92400E;margin-bottom:10px;">
                                <i class="fa-solid fa-hand-holding-dollar me-2"></i>Pembayaran COD
                            </h6>
                            <ul style="margin:0;padding-left:20px;color:#78350F;font-size:0.88rem;line-height:1.8;">
                                <li>Siapkan uang tunai sebesar <strong>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></strong></li>
                                <li>Bayar langsung kepada kurir saat barang tiba</li>
                                <li>Pastikan Anda ada di rumah saat pengiriman</li>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <!-- Tombol Aksi -->
                        <div class="d-flex gap-3 flex-wrap fade-up" style="transition-delay:0.2s;">
                            <?php if ($needUpload): ?>
                            <a href="/orders/upload/<?= $order['id'] ?>" class="btn-on-primary flex-fill">
                                <i class="fa-solid fa-upload"></i> Upload Bukti Pembayaran
                            </a>
                            <?php endif; ?>
                            <a href="/orders/<?= $order['id'] ?>" class="btn-on-outline flex-fill">
                                <i class="fa-solid fa-eye"></i> Lihat Detail Pesanan
                            </a>
                        </div>

                    </div>

                    <!-- Instruksi Pembayaran (tampil jika bukan COD) -->
                    <?php if ($needUpload && $channelInfo): ?>
                    <div class="col-lg-5">
                        <div class="on-card fade-up" style="transition-delay:0.1s;border-color:var(--on-primary-border);">
                            <div class="card-header-on" style="background:var(--on-primary-light);">
                                <i class="fa-solid fa-building-columns"></i> Instruksi Pembayaran
                            </div>
                            <div class="card-body-on">
                                <div class="text-center mb-4">
                                    <div style="width:56px;height:56px;background:var(--on-primary-light);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                                        <?php if ($order['payment_method'] === 'ewallet'): ?>
                                        <i class="fa-solid fa-wallet" style="font-size:1.5rem;color:var(--on-primary);"></i>
                                        <?php else: ?>
                                        <i class="fa-solid fa-building-columns" style="font-size:1.5rem;color:var(--on-primary);"></i>
                                        <?php endif; ?>
                                    </div>
                                    <h6 style="font-weight:800;color:var(--on-dark);margin-bottom:2px;"><?= esc($channelInfo['label']) ?></h6>
                                    <small style="color:var(--on-text-muted);"><?= $order['payment_method'] === 'ewallet' ? 'Transfer E-Wallet' : 'Transfer Bank Manual' ?></small>
                                </div>

                                <div style="background:var(--on-body);border-radius:12px;padding:16px;margin-bottom:16px;">
                                    <div class="mb-3">
                                        <label style="font-size:0.72rem;font-weight:700;color:var(--on-text-muted);text-transform:uppercase;letter-spacing:0.5px;">
                                            <?= $order['payment_method'] === 'ewallet' ? 'Nomor E-Wallet' : 'Nomor Rekening' ?>
                                        </label>
                                        <div class="d-flex align-items-center gap-2">
                                            <span id="noRek" style="font-size:1.3rem;font-weight:800;color:var(--on-primary);letter-spacing:1px;">
                                                <?= esc($channelInfo['norek']) ?>
                                            </span>
                                            <button onclick="copyRek()" type="button" class="btn-on-ghost btn-sm" style="padding:4px 10px;font-size:0.75rem;" title="Salin">
                                                <i class="fa-regular fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label style="font-size:0.72rem;font-weight:700;color:var(--on-text-muted);text-transform:uppercase;letter-spacing:0.5px;">Atas Nama</label>
                                        <div style="font-weight:700;color:var(--on-dark);"><?= esc($channelInfo['atas_nama']) ?></div>
                                    </div>
                                    <div>
                                        <label style="font-size:0.72rem;font-weight:700;color:var(--on-text-muted);text-transform:uppercase;letter-spacing:0.5px;">Jumlah Transfer</label>
                                        <div style="font-size:1.15rem;font-weight:900;color:var(--on-primary);">
                                            Rp <?= number_format($order['total_amount'], 0, ',', '.') ?>
                                        </div>
                                    </div>
                                </div>

                                <div style="background:#FEF3C7;border-radius:10px;padding:12px;border-left:3px solid #F59E0B;margin-bottom:16px;">
                                    <p style="font-size:0.8rem;color:#92400E;margin:0;font-weight:500;">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                        Transfer tepat <strong>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></strong> sesuai total tagihan. Jangan bulatkan.
                                    </p>
                                </div>

                                <a href="/orders/upload/<?= $order['id'] ?>" class="btn-on-primary w-100">
                                    <i class="fa-solid fa-upload"></i> Upload Bukti Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function copyRek() {
    const noRek = document.getElementById('noRek')?.textContent?.trim();
    if (noRek) {
        navigator.clipboard.writeText(noRek).then(() => {
            Swal.mixin({toast:true,position:'top-end',showConfirmButton:false,timer:2000})
                .fire({ icon:'success', title:'Nomor disalin!' });
        });
    }
}
</script>
<?= $this->endSection() ?>
