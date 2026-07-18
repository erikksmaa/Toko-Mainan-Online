<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>

<div class="on-page-header">
    <h1><i class="fa-solid fa-bag-shopping"></i> Keranjang Belanja</h1>
    <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">Home</a></li><li class="breadcrumb-item active">Keranjang</li></ol></nav>
</div>

<section class="py-5">
    <div class="container">
        <!-- Checkout Steps -->
        <div class="on-checkout-steps">
            <div class="step active"><span class="step-num"><i class="fa-solid fa-check" style="font-size:0.7rem;"></i></span> <span>Keranjang</span></div>
            <div class="step-line"></div>
            <div class="step"><span class="step-num">2</span> <span>Checkout</span></div>
            <div class="step-line"></div>
            <div class="step"><span class="step-num">3</span> <span>Pembayaran</span></div>
        </div>

        <?php if (empty($cart)): ?>
        <div class="text-center py-5">
            <div style="width:100px;height:100px;background:var(--on-primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="fa-solid fa-cart-shopping" style="font-size:2.5rem;color:var(--on-primary);"></i>
            </div>
            <h3 style="font-weight:700;">Keranjang Masih Kosong</h3>
            <p style="color:var(--on-text-muted);max-width:400px;margin:0 auto 24px;">Yuk mulai belanja dan temukan mainan seru untuk si kecil!</p>
            <a href="/produk" class="btn-on-primary btn-lg"><i class="fa-solid fa-bag-shopping"></i> Belanja Sekarang</a>
        </div>
        <?php else: ?>
        <form action="/cart/update" method="post">
            <?= csrf_field() ?>
            <div class="row g-4">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="on-card">
                        <div class="card-header-on">
                            <i class="fa-solid fa-bag-shopping"></i> Item Keranjang (<?= count($cart) ?>)
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="on-table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Subtotal</th>
                                        <th class="text-center" style="width:60px;">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart as $id => $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if ($item['image'] && file_exists(FCPATH . 'uploads/products/' . $item['image'])): ?>
                                                    <img src="/uploads/products/<?= esc($item['image']) ?>" style="width:64px;height:64px;object-fit:cover;border-radius:var(--on-radius);border:1px solid var(--on-border);">
                                                <?php else: ?>
                                                    <div style="width:64px;height:64px;border-radius:var(--on-radius);background:var(--on-primary-light);display:flex;align-items:center;justify-content:center;color:var(--on-primary);"><i class="fa-solid fa-box-open" style="font-size:1.4rem;"></i></div>
                                                <?php endif; ?>
                                                <div>
                                                    <a href="/produk/<?= esc($item['slug']) ?>" style="font-weight:700;color:var(--on-dark);font-size:0.9rem;"><?= esc($item['name']) ?></a>
                                                    <?php if (!empty($item['variant'])): ?>
                                                    <div style="margin-top:3px;">
                                                        <?php foreach (explode(', ', $item['variant']) as $vPart): ?>
                                                        <span style="display:inline-block;background:#EFF6FF;color:#2563EB;font-size:0.7rem;font-weight:700;padding:2px 8px;border-radius:6px;margin-right:4px;margin-bottom:2px;">
                                                            <?= esc($vPart) ?>
                                                        </span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <?php endif; ?>
                                                    <?php if (isset($item['category_name'])): ?>
                                                    <div style="font-size:0.76rem;color:var(--on-primary);font-weight:600;text-transform:uppercase;"><?= esc($item['category_name']) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center" style="font-weight:600;white-space:nowrap;">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                        <td class="text-center">
                                            <input type="number" name="items[<?= $id ?>]" value="<?= $item['qty'] ?>" min="1" class="form-control-on text-center mx-auto" style="width:70px;padding:6px 8px;">
                                        </td>
                                        <td class="text-center" style="font-weight:800;color:var(--on-primary);white-space:nowrap;">Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></td>
                                        <td class="text-center">
                                            <a href="/cart/remove/<?= $id ?>" style="color:var(--on-danger);font-size:1.1rem;"
                                               onclick="return confirm('Hapus produk ini dari keranjang?')">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-body-on" style="padding:14px 22px;">
                            <button type="submit" class="btn-on-secondary btn-sm"><i class="fa-solid fa-rotate"></i> Update Keranjang</button>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="col-lg-4">
                    <div class="on-card" style="position:sticky;top:90px;">
                        <div class="card-header-on"><i class="fa-solid fa-calculator"></i> Ringkasan Belanja</div>
                        <div class="card-body-on">
                            <div class="d-flex justify-content-between mb-3" style="font-size:0.92rem;">
                                <span style="color:var(--on-text-muted);">Subtotal (<?= count($cart) ?> item)</span>
                                <span style="font-weight:700;">Rp <?= number_format($total, 0, ',', '.') ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3" style="font-size:0.92rem;">
                                <span style="color:var(--on-text-muted);">Ongkos Kirim</span>
                                <span style="font-weight:700;color:var(--on-success);">Dihitung saat checkout</span>
                            </div>
                            <div style="background:var(--on-primary-light);border:1px solid var(--on-primary-border);border-radius:var(--on-radius);padding:10px 14px;margin-bottom:16px;font-size:0.82rem;color:var(--on-primary);display:flex;align-items:center;gap:8px;">
                                <i class="fa-solid fa-truck-fast"></i>
                                Gratis ongkir untuk pembelian di atas Rp 150.000
                            </div>
                            <hr style="border-color:var(--on-border);">
                            <div class="d-flex justify-content-between mb-4">
                                <span style="font-size:1rem;font-weight:700;">Total Sementara</span>
                                <span style="font-size:1.3rem;font-weight:900;color:var(--on-primary);">Rp <?= number_format($total, 0, ',', '.') ?></span>
                            </div>
                            <a href="/checkout" class="btn-on-primary w-100 btn-lg d-flex justify-content-center">
                                <i class="fa-solid fa-shield-halved"></i> Lanjut Checkout
                            </a>
                            <a href="/produk" class="btn-on-ghost w-100 mt-2 d-flex justify-content-center" style="font-size:0.88rem;padding:10px;">
                                <i class="fa-solid fa-arrow-left"></i> Lanjut Belanja
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
