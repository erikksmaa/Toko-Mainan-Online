<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>

<!-- ===== HERO ===== -->
<section class="on-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 on-hero-content">
                <div class="hero-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    Toko Mainan Online Terpercaya
                </div>
                <h1>
                    Mainan Seru untuk<br>
                    <span class="highlight">Buah Hati</span> Tercinta
                </h1>
                <p>Temukan koleksi mainan berkualitas, aman, dan edukatif untuk menemani tumbuh kembang si kecil.
                    Belanja mudah, pengiriman cepat!</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="/produk" class="btn-on-white">
                        <i class="fa-solid fa-bag-shopping"></i> Belanja Sekarang
                    </a>
                    <a href="#featured" class="btn-on-outline"
                        style="border-color:rgba(255,255,255,0.4);color:#fff;background:rgba(255,255,255,0.1);">
                        <i class="fa-solid fa-arrow-down"></i> Lihat Produk
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center">
                <div class="on-hero-visual" style="width:100%;max-width:340px;height:280px;position:relative;">
                    <i class="fa-solid fa-puzzle-piece hero-icon-float" style="top:8%;left:12%;"></i>
                    <i class="fa-solid fa-rocket hero-icon-float" style="top:6%;right:14%;animation-delay:0.8s;"></i>
                    <i class="fa-solid fa-gamepad hero-icon-float" style="bottom:10%;left:8%;animation-delay:1.4s;"></i>
                    <i class="fa-solid fa-star hero-icon-float" style="bottom:8%;right:6%;animation-delay:2s;"></i>
                    <i class="fa-solid fa-gift hero-icon-main"
                        style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:8rem;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TRUST STRIP ===== -->
<div class="on-trust-strip">
    <div class="container">
        <div class="d-flex align-items-center justify-content-center flex-wrap gap-3 gap-md-0">
            <div class="trust-item px-4">
                <i class="fa-solid fa-shield-halved"></i> Produk Aman &amp; Bersertifikat SNI
            </div>
            <div class="trust-divider d-none d-md-block"></div>
            <div class="trust-item px-4">
                <i class="fa-solid fa-truck-fast"></i> Pengiriman 1x24 Jam
            </div>
            <div class="trust-divider d-none d-md-block"></div>
            <div class="trust-item px-4">
                <i class="fa-solid fa-tag"></i> Harga Terjangkau
            </div>
            <div class="trust-divider d-none d-md-block"></div>
            <div class="trust-item px-4">
                <i class="fa-solid fa-headset"></i> Layanan 7 Hari Seminggu
            </div>
        </div>
    </div>
</div>

<!-- ===== CATEGORIES ===== -->
<section class="py-5">
    <div class="container">
        <div class="section-heading fade-up">
            <span class="badge-label"><i class="fa-solid fa-tags"></i> Kategori</span>
            <h2>Jelajahi Berdasarkan Kategori</h2>
            <p>Temukan mainan favorit si kecil sesuai kategorinya</p>
        </div>
        <div class="row g-3 justify-content-center fade-up">
            <?php
            $catIcons = ['fa-th-large', 'fa-baby', 'fa-puzzle-piece', 'fa-car', 'fa-rocket', 'fa-futbol', 'fa-chess', 'fa-paint-brush'];
            $catColors = ['var(--on-primary)', '#EC4899', '#8B5CF6', '#F59E0B', '#06B6D4', '#10B981', '#EF4444', '#F97316'];
            ?>
            <div class="col-6 col-md-3 col-lg-2">
                <a href="/produk" class="on-category-card">
                    <div class="cat-icon"><i class="fa-solid fa-th-large"></i></div>
                    <span>Semua Produk</span>
                </a>
            </div>
            <?php if (isset($categories)):
                foreach ($categories as $i => $cat): ?>
                    <div class="col-6 col-md-3 col-lg-2">
                        <a href="/produk?category=<?= $cat['id'] ?>" class="on-category-card">
                            <div class="cat-icon"
                                style="background:rgba(<?= $i % 2 == 0 ? '22,163,74' : '139,92,246' ?>,0.1);color:<?= $catColors[($i + 1) % 8] ?>;">
                                <i class="fa-solid <?= $catIcons[($i + 1) % 8] ?>"></i>
                            </div>
                            <span><?= esc($cat['name']) ?></span>
                        </a>
                    </div>
                <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<!-- ===== FEATURED PRODUCTS ===== -->
<section class="py-5"
    style="background:var(--on-card);border-top:1px solid var(--on-border);border-bottom:1px solid var(--on-border);"
    id="featured">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
            <div class="fade-up">
                <span class="badge-label" style="font-size:0.7rem;margin-bottom:8px;"><i class="fa-solid fa-fire"></i>
                    Pilihan Terbaik</span>
                <h2 style="font-size:1.6rem;font-weight:800;margin-bottom:4px;">Produk Unggulan</h2>
                <p style="color:var(--on-text-muted);margin:0;font-size:0.9rem;">Rekomendasi terbaik untuk si kecil</p>
            </div>
            <a href="/produk" class="btn-on-outline btn-sm fade-up">
                Lihat Semua <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        <div class="row g-4">
            <?php if (isset($featured)):
                foreach ($featured as $i => $product): ?>
                    <div class="col-6 col-lg-3 col-xl-2 fade-up" style="transition-delay:<?= $i * 0.07 ?>s;">
                        <div class="on-product-card">
                            <div class="card-img-wrap">
                                <div class="card-badges">
                                    <?php if ($product['is_featured']): ?>
                                        <span class="card-badge badge-featured"><i class="fa-solid fa-star"></i> Unggulan</span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($product['image'] && file_exists(FCPATH . 'uploads/products/' . $product['image'])): ?>
                                    <img src="/uploads/products/<?= esc($product['image']) ?>" alt="<?= esc($product['name']) ?>">
                                <?php else: ?>
                                    <div class="img-placeholder-icon"><i class="fa-solid fa-box-open"></i></div>
                                <?php endif; ?>
                                <div class="card-overlay-actions">
                                    <?php
                                    $vRaw = $product['variants'] ?? null;
                                    $vParsed = is_string($vRaw) ? json_decode($vRaw, true) : $vRaw;
                                    $pJson = json_encode([
                                        'id'       => $product['id'],
                                        'name'     => $product['name'],
                                        'unit'     => $product['category_name'] ?? '',
                                        'stock'    => (int)$product['stock'],
                                        'variants' => $vParsed ?: [],
                                    ]);
                                    ?>
                                    <button type="button"
                                        class="card-quick-add btn-add-to-cart w-100"
                                        onclick='openVariantModal(<?= htmlspecialchars($pJson, ENT_QUOTES) ?>)'>
                                        <i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang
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
                                        <i
                                            class="fa-solid <?= $product['stock'] > 0 ? 'fa-circle-check' : 'fa-circle-xmark' ?>"></i>
                                        <?= $product['stock'] > 0 ? 'Stok: ' . $product['stock'] : 'Habis' ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="on-cta">
    <div class="container position-relative" style="z-index:2;">
        <h2 class="fade-up"><i class="fa-solid fa-circle-check"></i> Siap Membahagiakan Si Kecil?</h2>
        <p class="fade-up">Jelajahi ratusan koleksi mainan terlengkap dan temukan yang terbaik untuk buah hati Anda</p>
        <a href="/produk" class="btn-on-white fade-up">
            <i class="fa-solid fa-bag-shopping"></i> Mulai Belanja Sekarang
        </a>
    </div>
</section>

<?= $this->endSection() ?>