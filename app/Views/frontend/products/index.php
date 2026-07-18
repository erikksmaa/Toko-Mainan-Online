<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div class="on-page-header">
    <h1><i class="fa-solid fa-box-open"></i> Katalog Produk</h1>
    <nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">Home</a></li><li class="breadcrumb-item active">Produk</li></ol></nav>
</div>

<section class="py-5">
<div class="container">

<!-- ===== DESKTOP FILTER BAR (lg+) ===== -->
<div class="d-none d-lg-block mb-4">
    <form action="/produk" method="get" class="desktop-filter-bar">
        <div class="dfb-search">
            <i class="fa-solid fa-magnifying-glass dfb-icon"></i>
            <input type="text" name="search" placeholder="Cari produk..." value="<?= esc($filters['search'] ?? '') ?>">
        </div>
        <select name="category" class="dfb-select">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= ($filters['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                <?= esc($cat['name']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <div class="dfb-price">
            <input type="number" name="min_price" placeholder="Harga min" value="<?= esc($filters['min_price'] ?? '') ?>">
            <span class="dfb-dash">–</span>
            <input type="number" name="max_price" placeholder="Harga max" value="<?= esc($filters['max_price'] ?? '') ?>">
        </div>
        <button type="submit" class="dfb-btn-apply">
            <i class="fa-solid fa-check"></i> Terapkan
        </button>
        <?php if (!empty($filters['search']) || !empty($filters['category']) || !empty($filters['min_price']) || !empty($filters['max_price'])): ?>
        <a href="/produk" class="dfb-btn-reset"><i class="fa-solid fa-rotate-left"></i> Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- ===== MOBILE TOOLBAR (< lg) ===== -->
<div class="d-lg-none on-product-toolbar mb-4">
    <div class="toolbar-left">
        <button class="btn-filter-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterDrawer">
            <i class="fa-solid fa-sliders"></i> Filter
            <?php
            $activeCount = 0;
            if (!empty($filters['search']))    $activeCount++;
            if (!empty($filters['category']))  $activeCount++;
            if (!empty($filters['min_price'])) $activeCount++;
            if (!empty($filters['max_price'])) $activeCount++;
            ?>
            <?php if ($activeCount > 0): ?>
                <span class="filter-badge"><?= $activeCount ?></span>
            <?php endif; ?>
        </button>
        <?php if ($activeCount > 0): ?>
        <a href="/produk" class="chip-reset"><i class="fa-solid fa-rotate-left"></i> Reset</a>
        <?php endif; ?>
    </div>
    <div class="toolbar-right">
        <span class="product-count"><strong><?= count($products) ?></strong> produk</span>
    </div>
</div>

<!-- ===== PRODUCT COUNT (desktop) ===== -->
<div class="d-none d-lg-flex justify-content-between align-items-center mb-3">
    <p style="margin:0;font-size:0.85rem;color:var(--on-text-muted);">
        Menampilkan <strong style="color:var(--on-dark);"><?= count($products) ?></strong> produk
    </p>
</div>

<!-- ===== PRODUCT GRID ===== -->
<?php if (empty($products)): ?>
<div class="text-center py-5">
    <div style="width:80px;height:80px;background:var(--on-primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="fa-solid fa-magnifying-glass" style="font-size:2rem;color:var(--on-primary);"></i>
    </div>
    <h4 style="font-weight:700;">Produk Tidak Ditemukan</h4>
    <p style="color:var(--on-text-muted);">Coba ubah filter atau kata kunci pencarian Anda.</p>
    <a href="/produk" class="btn-on-primary"><i class="fa-solid fa-rotate-left"></i> Tampilkan Semua</a>
</div>
<?php else: ?>
<div class="row g-3" id="productGrid">
    <?php foreach ($products as $i => $product): ?>
    <!-- desktop: 6/row (col-xl-2), tablet: 4/row (col-lg-3), mobile: 2/row (col-6) -->
    <div class="col-6 col-lg-3 col-xl-2 fade-up" style="transition-delay:<?= ($i % 6) * 0.05 ?>s;">
        <div class="on-product-card">
            <div class="card-img-wrap">
                <div class="card-badges">
                    <?php if ($product['is_featured']): ?>
                        <span class="card-badge badge-featured">
                            <i class="fa-solid fa-star"></i> Unggulan
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($product['image'] && file_exists(FCPATH . 'uploads/products/' . $product['image'])): ?>
                    <img src="/uploads/products/<?= esc($product['image']) ?>" alt="<?= esc($product['name']) ?>">
                <?php else: ?>
                    <div class="img-placeholder-icon"><i class="fa-solid fa-box-open"></i></div>
                <?php endif; ?>
                <div class="card-overlay-actions">
                    <?php
                    $variantsRaw = $product['variants'] ?? null;
                    $variantsParsed = is_string($variantsRaw) ? json_decode($variantsRaw, true) : $variantsRaw;
                    $productJson = json_encode([
                        'id'       => $product['id'],
                        'name'     => $product['name'],
                        'unit'     => $product['category_name'] ?? '',
                        'stock'    => (int)$product['stock'],
                        'variants' => $variantsParsed ?: [],
                    ]);
                    ?>
                    <button type="button"
                        class="card-quick-add btn-add-to-cart w-100"
                        onclick='openVariantModal(<?= htmlspecialchars($productJson, ENT_QUOTES) ?>)'>
                        <i class="fa-solid fa-cart-plus"></i> Tambah
                    </button>
                </div>
            </div>
            <div class="card-body">
                <span class="card-category"><?= esc($product['category_name'] ?? '') ?></span>
                <h5 class="card-title">
                    <a href="/produk/<?= esc($product['slug']) ?>"><?= esc($product['name']) ?></a>
                </h5>
                <div class="card-price-row">
                    <span class="card-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                    <span class="card-stock <?= $product['stock'] <= 0 ? 'out-of-stock' : '' ?>">
                        <?= $product['stock'] > 0 ? 'Stok: ' . $product['stock'] : 'Habis' ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="d-flex justify-content-center mt-5">
    <?= $pager->links() ?>
</div>
<?php endif; ?>

</div>
</section>

<!-- ===== MOBILE OFFCANVAS FILTER ===== -->
<div class="offcanvas offcanvas-start filter-offcanvas" tabindex="-1" id="filterDrawer" style="width:300px;z-index:1060;">
    <div class="offcanvas-header" style="border-bottom:1px solid var(--on-border);padding:16px 20px;">
        <div class="d-flex align-items-center gap-2">
            <div style="width:32px;height:32px;background:var(--on-primary-light);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-sliders" style="color:var(--on-primary);font-size:0.85rem;"></i>
            </div>
            <h5 style="font-weight:800;font-size:0.95rem;margin:0;">Filter Produk</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body" style="padding:20px;overflow-y:auto;">
        <form action="/produk" method="get">
            <div class="filter-section">
                <label class="filter-label">Cari Produk</label>
                <div class="input-icon-wrap">
                    <i class="fa-solid fa-magnifying-glass input-icon"></i>
                    <input type="text" name="search" class="form-control-on" placeholder="Ketik nama produk..." value="<?= esc($filters['search'] ?? '') ?>">
                </div>
            </div>
            <div class="filter-section">
                <label class="filter-label">Kategori</label>
                <select name="category" class="form-select-on w-100">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($filters['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-section">
                <label class="filter-label">Rentang Harga</label>
                <div class="row g-2">
                    <div class="col-6"><input type="number" name="min_price" class="form-control-on" placeholder="Min" value="<?= esc($filters['min_price'] ?? '') ?>"></div>
                    <div class="col-6"><input type="number" name="max_price" class="form-control-on" placeholder="Max" value="<?= esc($filters['max_price'] ?? '') ?>"></div>
                </div>
            </div>
            <div class="d-grid gap-2 mt-3">
                <button type="submit" class="btn-on-primary" data-bs-dismiss="offcanvas"><i class="fa-solid fa-check"></i> Terapkan</button>
                <a href="/produk" class="btn-on-ghost text-center" data-bs-dismiss="offcanvas"><i class="fa-solid fa-rotate-left"></i> Reset Filter</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<style>
/* ===== DESKTOP FILTER BAR ===== */
.desktop-filter-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--on-card);
    border: 1px solid var(--on-border);
    border-radius: var(--on-radius-lg);
    padding: 12px 16px;
    box-shadow: var(--on-shadow-sm);
    flex-wrap: wrap;
}
.dfb-search {
    position: relative;
    flex: 1;
    min-width: 160px;
}
.dfb-search .dfb-icon {
    position: absolute;
    left: 11px; top: 50%;
    transform: translateY(-50%);
    color: var(--on-text-muted);
    font-size: 0.82rem;
    pointer-events: none;
}
.dfb-search input {
    width: 100%;
    border: 1.5px solid var(--on-border);
    border-radius: var(--on-radius);
    padding: 8px 12px 8px 32px;
    font-size: 0.86rem;
    font-family: var(--on-font);
    color: var(--on-text);
    background: var(--on-body);
    transition: var(--on-transition);
}
.dfb-search input:focus { outline: none; border-color: var(--on-primary); background: #fff; box-shadow: 0 0 0 3px rgba(22,163,74,0.1); }
.dfb-select {
    border: 1.5px solid var(--on-border);
    border-radius: var(--on-radius);
    padding: 8px 12px;
    font-size: 0.86rem;
    font-family: var(--on-font);
    color: var(--on-text);
    background: var(--on-body);
    transition: var(--on-transition);
    min-width: 150px;
    cursor: pointer;
}
.dfb-select:focus { outline: none; border-color: var(--on-primary); box-shadow: 0 0 0 3px rgba(22,163,74,0.1); }
.dfb-price {
    display: flex;
    align-items: center;
    gap: 6px;
}
.dfb-price input {
    border: 1.5px solid var(--on-border);
    border-radius: var(--on-radius);
    padding: 8px 10px;
    font-size: 0.86rem;
    font-family: var(--on-font);
    color: var(--on-text);
    background: var(--on-body);
    width: 110px;
    transition: var(--on-transition);
}
.dfb-price input:focus { outline: none; border-color: var(--on-primary); box-shadow: 0 0 0 3px rgba(22,163,74,0.1); }
.dfb-dash { color: var(--on-text-muted); font-size: 0.9rem; }
.dfb-btn-apply {
    background: var(--on-primary);
    color: #fff;
    border: none;
    border-radius: var(--on-radius);
    padding: 8px 18px;
    font-size: 0.86rem;
    font-weight: 700;
    font-family: var(--on-font);
    cursor: pointer;
    transition: var(--on-transition);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}
.dfb-btn-apply:hover { background: var(--on-primary-hover); transform: translateY(-1px); }
.dfb-btn-reset {
    color: var(--on-text-muted);
    font-size: 0.84rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 8px 12px;
    border-radius: var(--on-radius);
    border: 1.5px solid var(--on-border);
    background: var(--on-body);
    white-space: nowrap;
    transition: var(--on-transition);
}
.dfb-btn-reset:hover { color: var(--on-danger); border-color: var(--on-danger); background: #FEE2E2; }

/* ===== BADGE UNGGULAN — GREEN ===== */
.card-badge.badge-featured {
    background: var(--on-primary) !important;
    color: #fff !important;
    border: none !important;
}

/* ===== MOBILE TOOLBAR ===== */
.on-product-toolbar { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:12px 16px; background:var(--on-card); border:1px solid var(--on-border); border-radius:var(--on-radius-lg); box-shadow:var(--on-shadow-sm); flex-wrap:wrap; }
.toolbar-left { display:flex; align-items:center; gap:10px; }
.btn-filter-toggle { display:inline-flex; align-items:center; gap:7px; padding:8px 16px; background:var(--on-primary); color:#fff; border:none; border-radius:var(--on-radius); font-size:0.86rem; font-weight:700; cursor:pointer; font-family:inherit; transition:var(--on-transition); }
.btn-filter-toggle:hover { background:var(--on-primary-hover); }
.filter-badge { background:#fff; color:var(--on-primary); font-size:0.66rem; font-weight:800; border-radius:99px; padding:1px 6px; }
.chip-reset { font-size:0.78rem; font-weight:600; color:var(--on-text-muted); text-decoration:none; display:inline-flex; align-items:center; gap:4px; padding:4px 8px; border-radius:99px; transition:all 0.15s; }
.chip-reset:hover { color:var(--on-danger); background:#FEE2E2; }
.product-count { font-size:0.84rem; color:var(--on-text-muted); }
.product-count strong { color:var(--on-dark); }

/* ===== OFFCANVAS ===== */
.filter-offcanvas { font-family:var(--on-font) !important; border-right:1px solid var(--on-border) !important; }
.offcanvas-backdrop { z-index:1055 !important; }
.filter-section { margin-bottom:20px; padding-bottom:20px; border-bottom:1px solid var(--on-border); }
.filter-section:last-child { border-bottom:none; margin-bottom:0; padding-bottom:0; }
.filter-label { display:block; font-size:0.71rem; font-weight:700; color:var(--on-text-muted); text-transform:uppercase; letter-spacing:0.7px; margin-bottom:9px; }

/* ===== MOBILE CARD ADJUSTMENTS ===== */
@media (max-width: 575.98px) {
    .on-product-card .card-title  { font-size: 0.81rem; }
    .on-product-card .card-price  { font-size: 0.88rem; }
    .on-product-card .card-stock  { font-size: 0.71rem; }
    .on-product-card .card-category { font-size: 0.67rem; }
    .on-product-card .card-body   { padding: 9px 10px 11px; }
}
</style>
<?= $this->endSection() ?>
