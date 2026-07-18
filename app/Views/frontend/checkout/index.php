<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div class="on-page-header">
    <h1><i class="fa-solid fa-shield-halved"></i> Checkout</h1>
    <nav><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="/cart">Keranjang</a></li>
        <li class="breadcrumb-item active">Checkout</li>
    </ol></nav>
</div>

<section class="py-5">
    <div class="container">
        <!-- Steps -->
        <div class="on-checkout-steps">
            <div class="step done"><span class="step-num"><i class="fa-solid fa-check"></i></span> <span>Keranjang</span></div>
            <div class="step-line done"></div>
            <div class="step active"><span class="step-num">2</span> <span>Checkout</span></div>
            <div class="step-line"></div>
            <div class="step"><span class="step-num">3</span> <span>Pembayaran</span></div>
        </div>

        <form action="/checkout/process" method="post" id="checkoutForm">
            <?= csrf_field() ?>

            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-7">

                    <!-- Informasi Pengiriman -->
                    <div class="on-card mb-4">
                        <div class="card-header-on">
                            <i class="fa-solid fa-location-dot"></i> Informasi Pengiriman
                            <?php if (!empty($user['phone']) || !empty($user['address'])): ?>
                            <span style="margin-left:auto;font-size:0.7rem;font-weight:700;background:#DCFCE7;color:#16A34A;padding:3px 10px;border-radius:99px;">
                                <i class="fa-solid fa-circle-check"></i> Data Profil
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body-on">
                            <?php if (empty($user['phone']) || empty($user['address'])): ?>
                            <div style="background:#FEF3C7;border-left:3px solid #F59E0B;border-radius:10px;padding:10px 14px;margin-bottom:16px;font-size:0.8rem;color:#92400E;display:flex;align-items:center;gap:8px;">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>Profil belum lengkap. <a href="/profile" style="color:#92400E;font-weight:700;text-decoration:underline;">Lengkapi profil</a> agar checkout lebih cepat.</span>
                            </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label-on">Nama Penerima <span class="text-danger">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="fa-solid fa-user input-icon"></i>
                                    <input type="text" name="shipping_name" class="form-control-on"
                                           value="<?= old('shipping_name', $user['name'] ?? session()->get('user_name')) ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-on">
                                    No. Telepon <span class="text-danger">*</span>
                                    <?php if (!empty($user['phone'])): ?>
                                    <span style="font-size:0.68rem;font-weight:700;background:#EFF6FF;color:#2563EB;padding:1px 7px;border-radius:5px;margin-left:4px;">
                                        <i class="fa-solid fa-rotate-left" style="font-size:0.6rem;"></i> Dari Profil
                                    </span>
                                    <?php endif; ?>
                                </label>
                                <div class="input-icon-wrap">
                                    <i class="fa-solid fa-phone input-icon"></i>
                                    <input type="text" name="shipping_phone" class="form-control-on"
                                           value="<?= old('shipping_phone', $user['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-on">
                                    Alamat Lengkap <span class="text-danger">*</span>
                                    <?php if (!empty($user['address'])): ?>
                                    <span style="font-size:0.68rem;font-weight:700;background:#EFF6FF;color:#2563EB;padding:1px 7px;border-radius:5px;margin-left:4px;">
                                        <i class="fa-solid fa-rotate-left" style="font-size:0.6rem;"></i> Dari Profil
                                    </span>
                                    <?php endif; ?>
                                </label>
                                <textarea name="shipping_address" class="form-control-on" rows="3"
                                          placeholder="Jl., RT/RW, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos" required><?= old('shipping_address', $user['address'] ?? '') ?></textarea>
                            </div>
                            <div>
                                <label class="form-label-on">Catatan (Opsional)</label>
                                <textarea name="notes" class="form-control-on" rows="2"
                                          placeholder="Catatan tambahan untuk penjual..."><?= old('notes') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Info Jarak & Ongkir Dinamis -->
                    <?php if (!empty($distanceShipping['distance'])): ?>
                    <div style="background:<?= $distanceShipping['cost'] === 0 ? '#DCFCE7' : '#EFF6FF' ?>;border-left:3px solid <?= $distanceShipping['cost'] === 0 ? '#16A34A' : 'var(--on-primary)' ?>;border-radius:10px;padding:12px 16px;margin-bottom:16px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <i class="fa-solid fa-location-dot" style="color:<?= $distanceShipping['cost'] === 0 ? '#16A34A' : 'var(--on-primary)' ?>;"></i>
                                <div>
                                    <p style="font-size:0.82rem;font-weight:800;color:#0F172A;margin:0;">
                                        Jarak ke toko: <?= number_format($distanceShipping['distance'], 1) ?> km
                                    </p>
                                    <p style="font-size:0.74rem;color:#64748B;margin:0;"><?= $distanceShipping['note'] ?></p>
                                </div>
                            </div>
                            <span style="font-weight:800;font-size:0.88rem;color:<?= $distanceShipping['cost'] === 0 ? '#16A34A' : 'var(--on-primary)' ?>">
                                <?= $distanceShipping['cost'] === 0 ? '🎉 GRATIS ONGKIR' : 'Est. Rp ' . number_format($distanceShipping['cost'], 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Pilih Kurir & Layanan -->
                    <div class="on-card mb-4">
                        <div class="card-header-on"><i class="fa-solid fa-truck"></i> Kurir Pengiriman</div>
                        <div class="card-body-on">
                            <div class="d-flex flex-column gap-3" id="courierList">
                                <?php
                                $firstCourier = true;
                                foreach ($couriers as $courierKey => $courier):
                                    $firstService = true;
                                    foreach ($courier['services'] as $serviceKey => $service):
                                        $isFirst = $firstCourier && $firstService;
                                ?>
                                <label class="courier-option d-flex align-items-center gap-3 p-3"
                                       style="border:2px solid <?= $isFirst ? 'var(--on-primary)' : 'var(--on-border)' ?>;border-radius:var(--on-radius);cursor:pointer;transition:var(--on-transition);background:<?= $isFirst ? 'var(--on-primary-light)' : '#fff' ?>;"
                                       data-courier="<?= $courierKey ?>"
                                       data-service="<?= $serviceKey ?>"
                                       data-cost="<?= $service['cost'] ?>">
                                    <input class="form-check-input mt-0 courier-radio" type="radio"
                                           name="shipping_courier" value="<?= $courierKey ?>"
                                           <?= $isFirst ? 'checked' : '' ?> style="display:none;">
                                    <input type="hidden" name="shipping_service_<?= $courierKey ?>_<?= $serviceKey ?>" value="<?= $serviceKey ?>">
                                    <div style="width:44px;height:44px;background:var(--on-primary-light);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <i class="<?= $courier['icon'] ?>" style="color:var(--on-primary);"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <strong style="font-size:0.92rem;"><?= $service['label'] ?></strong>
                                        <?php if ($service['cost'] > 0): ?>
                                        <small class="d-block" style="color:var(--on-text-muted);">
                                            Ongkos Kirim: <span class="fw-bold" style="color:var(--on-primary);">Rp <?= number_format($service['cost'], 0, ',', '.') ?></span>
                                        </small>
                                        <?php else: ?>
                                        <small class="d-block" style="color:#16A34A;font-weight:600;">Gratis</small>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($service['cost'] == 0): ?>
                                    <span style="background:#DCFCE7;color:#16A34A;padding:4px 10px;border-radius:6px;font-size:0.78rem;font-weight:700;">GRATIS</span>
                                    <?php endif; ?>
                                </label>
                                <?php
                                    $firstService = false;
                                    endforeach;
                                $firstCourier = false;
                                endforeach;
                                ?>
                            </div>
                            <!-- Hidden field untuk service yang terpilih -->
                            <input type="hidden" name="shipping_service" id="selectedService" value="<?= array_key_first(array_values($couriers)[0]['services']) ?>">
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="on-card">
                        <div class="card-header-on"><i class="fa-solid fa-building-columns"></i> Metode Pembayaran</div>
                        <div class="card-body-on">

                            <?php
                            // Payment method icons per channel
                            $channelIcons = [
                                'bca'     => 'fa-solid fa-building-columns',
                                'dana'    => 'fa-solid fa-wallet',
                                'cod'     => 'fa-solid fa-hand-holding-dollar',
                            ];
                            $firstMethod = true;
                            foreach ($paymentMethods as $methodKey => $method):
                            ?>
                            <div class="mb-4">
                                <h6 class="fw-bold mb-3" style="font-size:0.82rem;text-transform:uppercase;letter-spacing:0.5px;color:var(--on-text-muted);">
                                    <i class="<?= $method['icon'] ?> me-1"></i> <?= $method['label'] ?>
                                </h6>

                                <?php if ($methodKey === 'cod'): ?>
                                <!-- COD -->
                                <label class="payment-option d-flex align-items-center gap-3 p-3"
                                       style="border:2px solid <?= $firstMethod ? 'var(--on-primary)' : 'var(--on-border)' ?>;border-radius:var(--on-radius);cursor:pointer;transition:var(--on-transition);background:<?= $firstMethod ? 'var(--on-primary-light)' : '#fff' ?>;"
                                       data-channel="cod">
                                    <input class="form-check-input mt-0 payment-radio" type="radio"
                                           name="payment_channel" value="cod"
                                           <?= $firstMethod ? 'checked' : '' ?> style="width:20px;height:20px;accent-color:var(--on-primary);">
                                    <div style="width:44px;height:44px;background:#FEF9C3;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <i class="fa-solid fa-hand-holding-dollar" style="color:#CA8A04;font-size:1.1rem;"></i>
                                    </div>
                                    <div>
                                        <strong style="font-size:0.92rem;">Bayar di Tempat (COD)</strong>
                                        <small class="d-block" style="color:var(--on-text-muted);">Bayar langsung saat barang tiba</small>
                                    </div>
                                </label>

                                <?php else: ?>
                                <!-- Bank Transfer / E-Wallet -->
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($method['channels'] as $channelKey => $channel):
                                        $icon = $channelIcons[$channelKey] ?? 'fa-solid fa-circle-dollar-to-slot';
                                    ?>
                                    <label class="payment-option d-flex align-items-center gap-3 p-3"
                                           style="border:2px solid var(--on-border);border-radius:var(--on-radius);cursor:pointer;transition:var(--on-transition);background:#fff;"
                                           data-channel="<?= $channelKey ?>">
                                        <input class="form-check-input mt-0 payment-radio" type="radio"
                                               name="payment_channel" value="<?= $channelKey ?>"
                                               style="width:20px;height:20px;accent-color:var(--on-primary);">
                                        <div style="width:44px;height:44px;background:var(--on-primary-light);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="<?= $icon ?>" style="color:var(--on-primary);"></i>
                                        </div>
                                        <div>
                                            <strong style="font-size:0.92rem;"><?= $channel['label'] ?></strong>
                                            <small class="d-block" style="color:var(--on-text-muted);">
                                                <?= $methodKey === 'bank_transfer' ? 'Rek: ' : 'No: ' ?>
                                                <?= $channel['norek'] ?> (a.n <?= $channel['atas_nama'] ?>)
                                            </small>
                                        </div>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>

                            </div>
                            <?php $firstMethod = false; endforeach; ?>

                            <!-- COD Warning (muncul jika pilih COD) -->
                            <div id="codWarning" style="display:none;background:#FEF3C7;border-radius:10px;padding:12px 16px;border-left:3px solid #F59E0B;margin-top:8px;">
                                <p style="margin:0;font-size:0.85rem;color:#92400E;">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                    <strong>COD:</strong> Pastikan Anda siap membayar saat kurir tiba. COD tidak tersedia untuk pengambilan di toko.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Column: Order Summary -->
                <div class="col-lg-5">
                    <div class="on-card" style="position:sticky;top:90px;">
                        <div class="card-header-on"><i class="fa-solid fa-receipt"></i> Ringkasan Pesanan</div>
                        <div class="card-body-on">
                            <!-- Items -->
                            <?php foreach ($cart as $item): ?>
                            <div class="d-flex justify-content-between align-items-start mb-3 pb-3" style="border-bottom:1px solid var(--on-border);">
                                <div class="d-flex align-items-start gap-3">
                                    <?php if (!empty($item['image'])): ?>
                                        <div style="width:48px;height:48px;border-radius:8px;overflow:hidden;flex-shrink:0;border:1px solid var(--on-border);">
                                            <img src="/uploads/products/<?= esc($item['image']) ?>" alt="<?= esc($item['name']) ?>" style="width:100%;height:100%;object-fit:cover;">
                                        </div>
                                    <?php else: ?>
                                        <div style="width:48px;height:48px;border-radius:8px;background:var(--on-card);flex-shrink:0;display:flex;align-items:center;justify-content:center;color:var(--on-text-muted);border:1px solid var(--on-border);">
                                            <i class="fa-solid fa-box-open"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <span style="background:var(--on-primary-light);color:var(--on-primary);padding:2px 6px;border-radius:4px;font-size:0.7rem;font-weight:700;margin-right:4px;">
                                            <?= $item['qty'] ?>x
                                        </span>
                                        <span style="font-weight:600;font-size:0.88rem;"><?= esc($item['name']) ?></span>
                                        <?php if (!empty($item['variant'])): ?>
                                        <div style="margin-top:3px;">
                                            <?php foreach (explode(', ', $item['variant']) as $vp): ?>
                                            <span style="display:inline-block;background:#EFF6FF;color:#2563EB;font-size:0.68rem;font-weight:700;padding:1px 7px;border-radius:5px;margin-right:3px;"><?= esc($vp) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <span style="font-weight:700;font-size:0.88rem;white-space:nowrap;">
                                    Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?>
                                </span>
                            </div>
                            <?php endforeach; ?>

                            <!-- Subtotal -->
                            <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem;">
                                <span style="color:var(--on-text-muted);">Subtotal Produk</span>
                                <span style="font-weight:600;">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                            </div>

                            <!-- Ongkir (dinamis) -->
                            <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem;">
                                <span style="color:var(--on-text-muted);">
                                    <i class="fa-solid fa-truck me-1" style="color:var(--on-primary);font-size:0.8rem;"></i>
                                    Ongkos Kirim
                                    <small id="courierLabel" style="display:block;color:var(--on-primary);font-weight:600;font-size:0.78rem;"></small>
                                </span>
                                <span style="font-weight:600;" id="shippingCostDisplay">
                                    <?php
                                    $firstCourier = array_key_first($couriers);
                                    $firstService = array_key_first($couriers[$firstCourier]['services']);
                                    $firstCost    = $couriers[$firstCourier]['services'][$firstService]['cost'];
                                    ?>
                                    Rp <?= number_format($firstCost, 0, ',', '.') ?>
                                </span>
                            </div>

                            <!-- Biaya Admin -->
                            <div class="d-flex justify-content-between mb-3" style="font-size:0.9rem;">
                                <span style="color:var(--on-text-muted);">
                                    <i class="fa-solid fa-circle-info me-1" style="color:var(--on-primary);font-size:0.8rem;"></i>
                                    Biaya Admin
                                </span>
                                <span style="font-weight:600;">Rp <?= number_format($adminFee, 0, ',', '.') ?></span>
                            </div>

                            <!-- Total -->
                            <div class="d-flex justify-content-between" style="border-top:2px dashed var(--on-border);padding-top:14px;margin-bottom:20px;">
                                <span style="font-size:1rem;font-weight:800;">Total Pembayaran</span>
                                <span style="font-size:1.35rem;font-weight:900;color:var(--on-primary);" id="grandTotalDisplay">
                                    Rp <?= number_format($subtotal + $firstCost + $adminFee, 0, ',', '.') ?>
                                </span>
                            </div>

                            <button type="button" class="btn-on-primary w-100 btn-lg" id="btnCheckout"
                                    onclick="swalConfirmOrder()">
                                <i class="fa-solid fa-circle-check"></i> Buat Pesanan
                            </button>
                            <p class="text-center mt-3" style="color:var(--on-text-muted);font-size:0.8rem;">
                                <i class="fa-solid fa-shield-halved" style="color:var(--on-primary);"></i>
                                Transaksi aman &amp; data terlindungi
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</section>

<!-- ===== MODAL: ALAMAT BELUM DIISI ===== -->
<div id="noAddressModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:24px;width:100%;max-width:440px;padding:36px 32px;text-align:center;box-shadow:0 32px 64px rgba(0,0,0,0.2);">
        <div style="font-size:3rem;margin-bottom:16px;">📍</div>
        <h4 style="font-weight:800;font-size:1.3rem;color:#0F172A;margin-bottom:10px;font-style:italic;">Alamat Belum Diisi</h4>
        <p style="color:#64748B;font-size:0.9rem;line-height:1.65;margin-bottom:24px;">
            Sebelum checkout, isi dulu <strong style="color:#0F172A;">titik pengiriman</strong> di halaman Profil.<br>
            Ongkir dihitung otomatis dari jarak toko ke rumahmu.
        </p>
        <!-- Steps -->
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:28px;">
            <?php foreach ([
                ['1','Buka Profil','Klik tombol bawah'],
                ['2','Tandai Peta','Klik lokasi rumah'],
                ['3','Kembali & Pesan','Ongkir otomatis'],
            ] as $step): ?>
            <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:14px;padding:14px 10px;">
                <div style="width:26px;height:26px;background:#0F172A;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:800;margin:0 auto 8px;"><?= $step[0] ?></div>
                <p style="font-weight:800;font-size:0.82rem;color:#0F172A;margin:0 0 4px;"><?= $step[1] ?></p>
                <p style="font-size:0.75rem;color:#94A3B8;margin:0;"><?= $step[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Buttons -->
        <div style="display:flex;gap:10px;">
            <button onclick="document.getElementById('noAddressModal').style.display='none';"
                style="flex:1;padding:12px;background:#F1F5F9;border:none;border-radius:12px;font-weight:700;font-size:0.88rem;cursor:pointer;color:#64748B;">
                Lihat dulu
            </button>
            <a href="/profile" style="flex:2;padding:12px;background:#0F172A;color:#fff;border:none;border-radius:12px;font-weight:700;font-size:0.88rem;cursor:pointer;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:7px;">
                <i class="fa-solid fa-user-location"></i> Lengkapi Alamat di Profil
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const SUBTOTAL  = <?= $subtotal ?>;
const ADMIN_FEE = <?= $adminFee ?>;

// Format angka rupiah
function formatRupiah(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
}

let selectedCost    = <?= $firstCost ?>;
let selectedCourier = '<?= $firstCourier ?>';
let selectedService = '<?= $firstService ?>';

// ─── PILIH KURIR ─────────────────────────────────────────────────
document.querySelectorAll('.courier-option').forEach(function(opt) {
    opt.addEventListener('click', function() {
        // Reset semua
        document.querySelectorAll('.courier-option').forEach(function(o) {
            o.style.borderColor = 'var(--on-border)';
            o.style.background  = '#fff';
        });
        // Aktifkan yang dipilih
        this.style.borderColor = 'var(--on-primary)';
        this.style.background  = 'var(--on-primary-light)';

        selectedCost    = parseInt(this.dataset.cost);
        selectedCourier = this.dataset.courier;
        selectedService = this.dataset.service;

        // Update hidden field
        document.getElementById('selectedService').value = selectedService;
        // Update field courier radio
        const radio = this.querySelector('.courier-radio');
        if (radio) radio.checked = true;

        updateTotal();
    });
});

// ─── PILIH PAYMENT ───────────────────────────────────────────────
document.querySelectorAll('.payment-option').forEach(function(opt) {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.payment-option').forEach(function(o) {
            o.style.borderColor = 'var(--on-border)';
            o.style.background  = '#fff';
        });
        this.style.borderColor = 'var(--on-primary)';
        this.style.background  = 'var(--on-primary-light)';

        const radio = this.querySelector('.payment-radio');
        if (radio) radio.checked = true;

        const isCOD = this.dataset.channel === 'cod';
        document.getElementById('codWarning').style.display = isCOD ? 'block' : 'none';
    });
});

// ─── UPDATE TOTAL ────────────────────────────────────────────────
function updateTotal() {
    const total = SUBTOTAL + selectedCost + ADMIN_FEE;
    document.getElementById('shippingCostDisplay').textContent = formatRupiah(selectedCost);
    document.getElementById('grandTotalDisplay').textContent   = formatRupiah(total);
}

// ─── CEK LOKASI SEBELUM KONFIRMASI ─────────────────────────────
const USER_HAS_LOCATION = <?= (!empty($user['lat']) && !empty($user['lng'])) ? 'true' : 'false' ?>;

// ─── KONFIRMASI ORDER ─────────────────────────────────────────────
function swalConfirmOrder() {
    // Guard: cek lokasi dulu
    if (!USER_HAS_LOCATION) {
        document.getElementById('noAddressModal').style.display = 'flex';
        return;
    }
    const total          = SUBTOTAL + selectedCost + ADMIN_FEE;
    const paymentRadio   = document.querySelector('.payment-radio:checked');
    const paymentLabel   = paymentRadio?.closest('.payment-option')?.querySelector('strong')?.textContent || '-';
    const courierOpt     = document.querySelector('.courier-option[data-courier="' + selectedCourier + '"][data-service="' + selectedService + '"] strong');
    const courierLabel   = courierOpt?.textContent || '-';

    Swal.fire({
        title: 'Konfirmasi Pesanan',
        html: `<div style="font-size:0.88rem;color:#334155;text-align:left;">
            <div style="background:#EFF6FF;border-radius:10px;padding:14px;border-left:3px solid #2563EB;margin-bottom:12px;">
                <div class="mb-2"><i class="fa-solid fa-truck" style="color:#2563EB;margin-right:6px;"></i>
                    <strong>Kurir:</strong> ${courierLabel}
                </div>
                <div class="mb-2"><i class="fa-solid fa-building-columns" style="color:#2563EB;margin-right:6px;"></i>
                    <strong>Pembayaran:</strong> ${paymentLabel}
                </div>
                <div><i class="fa-solid fa-receipt" style="color:#2563EB;margin-right:6px;"></i>
                    <strong>Total:</strong> <span style="color:#2563EB;font-weight:800;font-size:1.05rem;">${formatRupiah(total)}</span>
                </div>
            </div>
            <p style="margin:0;font-size:0.82rem;color:#64748B;">Pastikan data pengiriman dan metode pembayaran sudah benar.</p>
        </div>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-circle-check"></i> Ya, Buat Pesanan',
        confirmButtonColor: '#2563EB',
        cancelButtonText: 'Cek Lagi',
        reverseButtons: true,
    }).then(function(result) {
        if (result.isConfirmed) {
            document.getElementById('checkoutForm').submit();
        }
    });
}

// Set label kurir awal
document.addEventListener('DOMContentLoaded', function() {
    const firstCourierOpt = document.querySelector('.courier-option');
    if (firstCourierOpt) {
        const label = firstCourierOpt.querySelector('strong')?.textContent;
    }
});
</script>
<?= $this->endSection() ?>
