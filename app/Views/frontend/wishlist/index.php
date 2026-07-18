<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div class="on-page-header">
    <h1><i class="fa-solid fa-heart"></i> Wishlist Saya</h1>
    <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">Home</a></li><li class="breadcrumb-item active">Wishlist</li></ol></nav>
</div>

<section class="py-5">
<div class="container">

<?php if (empty($items)): ?>
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:var(--on-primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
        <i class="fa-solid fa-heart" style="font-size:2.5rem;color:var(--on-primary);"></i>
    </div>
    <h3 style="font-weight:700;">Wishlist Masih Kosong</h3>
    <p style="color:var(--on-text-muted);max-width:400px;margin:0 auto 24px;">Tambahkan produk favoritmu ke wishlist agar mudah ditemukan nanti!</p>
    <a href="/produk" class="btn-on-primary btn-lg"><i class="fa-solid fa-bag-shopping"></i> Jelajahi Produk</a>
</div>

<?php else: ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <p style="margin:0;color:var(--on-text-muted);font-size:0.88rem;">
        <strong style="color:var(--on-dark);"><?= count($items) ?></strong> produk tersimpan
    </p>
    <a href="/produk" class="btn-on-ghost btn-sm"><i class="fa-solid fa-plus"></i> Tambah Produk</a>
</div>

<div class="row g-3">
    <?php foreach ($items as $i => $item):
        $variantsParsed = is_string($item['variants'] ?? null) ? json_decode($item['variants'], true) : ($item['variants'] ?? []);
        $pJson = json_encode([
            'id'       => $item['product_id'],
            'name'     => $item['name'],
            'unit'     => $item['category_name'] ?? '',
            'stock'    => (int)$item['stock'],
            'variants' => $variantsParsed ?: [],
        ]);
    ?>
    <div class="col-6 col-lg-3 col-xl-2 fade-up" style="transition-delay:<?= ($i % 6) * 0.05 ?>s;">
        <div class="on-product-card">
            <div class="card-img-wrap">
                <?php if ($item['image'] && file_exists(FCPATH . 'uploads/products/' . $item['image'])): ?>
                    <img src="/uploads/products/<?= esc($item['image']) ?>" alt="<?= esc($item['name']) ?>">
                <?php else: ?>
                    <div class="img-placeholder-icon"><i class="fa-solid fa-box-open"></i></div>
                <?php endif; ?>
                <div class="card-overlay-actions" style="gap:6px;">
                    <button type="button" class="card-quick-add btn-add-to-cart" style="flex:1;"
                        onclick='openVariantModal(<?= htmlspecialchars($pJson, ENT_QUOTES) ?>)'>
                        <i class="fa-solid fa-cart-plus"></i> Tambah
                    </button>
                    <button type="button" class="wishlist-btn active"
                        onclick="toggleWishlist(<?= $item['product_id'] ?>, this)"
                        style="width:36px;height:36px;background:rgba(255,255,255,0.9);border:none;border-radius:8px;color:#EF4444;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-heart"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <span class="card-category"><?= esc($item['category_name'] ?? '') ?></span>
                <h5 class="card-title">
                    <a href="/produk/<?= esc($item['slug']) ?>"><?= esc($item['name']) ?></a>
                </h5>
                <div class="card-price-row">
                    <span class="card-price">Rp <?= number_format($item['price'], 0, ',', '.') ?></span>
                    <span class="card-stock <?= $item['stock'] <= 0 ? 'out-of-stock' : '' ?>">
                        <?= $item['stock'] > 0 ? 'Stok: ' . $item['stock'] : 'Habis' ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

</div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function toggleWishlist(productId, btn) {
    fetch('/wishlist/toggle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: '<?= csrf_token() ?>=' + '<?= csrf_hash() ?>' + '&product_id=' + productId
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) { SwalToast.fire({ icon: 'warning', title: data.message }); return; }
        if (!data.added) {
            // Hapus dari wishlist page
            btn.closest('.col-6, .col-lg-3, .col-xl-2')?.remove();
        }
        SwalToast.fire({ icon: data.added ? 'success' : 'info', title: data.message });
    });
}
</script>
<?= $this->endSection() ?>
