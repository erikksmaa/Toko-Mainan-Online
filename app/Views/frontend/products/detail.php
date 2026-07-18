<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>

<div class="on-page-header">
    <h1><i class="fa-solid fa-box-open"></i> <?= esc($product['name']) ?></h1>
    <nav><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="/produk">Produk</a></li>
        <li class="breadcrumb-item active"><?= esc($product['name']) ?></li>
    </ol></nav>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- LEFT: Images -->
            <div class="col-lg-6 fade-up">
                <div class="on-card" style="padding:0;overflow:hidden;">
                    <?php if ($product['image'] && file_exists(FCPATH . 'uploads/products/' . $product['image'])): ?>
                        <img src="/uploads/products/<?= esc($product['image']) ?>" id="mainImage" alt="<?= esc($product['name']) ?>"
                             style="width:100%;height:420px;object-fit:cover;display:block;cursor:zoom-in;transition:transform 0.3s;"
                             onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                    <?php else: ?>
                        <div class="img-placeholder-icon" style="height:420px;background:var(--on-primary-light);"><i class="fa-solid fa-box-open" style="font-size:5rem;"></i></div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($images) || $product['image']): ?>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <?php if ($product['image'] && file_exists(FCPATH . 'uploads/products/' . $product['image'])): ?>
                        <div class="on-card thumb-img active-thumb" style="padding:0;cursor:pointer;border:2px solid var(--on-primary);"
                             onclick="setMainImg(this, '/uploads/products/<?= esc($product['image']) ?>')">
                            <img src="/uploads/products/<?= esc($product['image']) ?>" style="width:70px;height:70px;object-fit:cover;display:block;border-radius:12px;">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($images)): foreach ($images as $img): ?>
                        <?php if (file_exists(FCPATH . 'uploads/products/' . $img['image'])): ?>
                        <div class="on-card thumb-img" style="padding:0;cursor:pointer;border:2px solid var(--on-border);"
                             onclick="setMainImg(this, '/uploads/products/<?= esc($img['image']) ?>')">
                            <img src="/uploads/products/<?= esc($img['image']) ?>" style="width:70px;height:70px;object-fit:cover;display:block;border-radius:12px;">
                        </div>
                        <?php endif; ?>
                    <?php endforeach; endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- RIGHT: Info -->
            <div class="col-lg-6 fade-up" style="transition-delay:0.15s;">
                <span style="display:inline-flex;align-items:center;gap:6px;background:var(--on-primary-light);color:var(--on-primary);font-size:0.8rem;font-weight:700;padding:5px 14px;border-radius:var(--on-radius-full);text-transform:uppercase;letter-spacing:0.5px;">
                    <i class="fa-solid fa-tag"></i> <?= esc($product['category_name'] ?? 'Uncategorized') ?>
                </span>

                <h1 style="font-size:1.8rem;font-weight:800;margin:14px 0 8px;line-height:1.3;"><?= esc($product['name']) ?></h1>

                <!-- Rating summary -->
                <?php if ($reviewCount > 0): ?>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                    <div style="color:#F59E0B;font-size:0.9rem;">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                        <i class="fa-<?= $s <= round($avgRating) ? 'solid' : 'regular' ?> fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <span style="font-size:0.82rem;font-weight:700;color:var(--on-dark);"><?= $avgRating ?></span>
                    <span style="font-size:0.78rem;color:var(--on-text-muted);">(<?= $reviewCount ?> ulasan)</span>
                </div>
                <?php endif; ?>

                <div style="font-size:2.4rem;font-weight:900;color:var(--on-primary);margin-bottom:16px;letter-spacing:-1px;">
                    Rp <?= number_format($product['price'], 0, ',', '.') ?>
                </div>

                <!-- Stock -->
                <div class="d-flex align-items-center gap-3 mb-4">
                    <?php if ($product['stock'] > 0): ?>
                        <span style="display:inline-flex;align-items:center;gap:6px;background:var(--on-success-light);color:var(--on-success);padding:7px 16px;border-radius:var(--on-radius);font-weight:700;font-size:0.88rem;">
                            <i class="fa-solid fa-circle-check"></i> Stok tersedia: <?= $product['stock'] ?> unit
                        </span>
                    <?php else: ?>
                        <span style="display:inline-flex;align-items:center;gap:6px;background:#FEE2E2;color:var(--on-danger);padding:7px 16px;border-radius:var(--on-radius);font-weight:700;font-size:0.88rem;">
                            <i class="fa-solid fa-circle-xmark"></i> Stok habis
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Divider -->
                <hr style="border-color:var(--on-border);margin:20px 0;">

                <!-- Description -->
                <div class="mb-4">
                    <h6 style="font-weight:700;font-size:0.93rem;margin-bottom:10px;color:var(--on-dark);">
                        <i class="fa-solid fa-circle-info me-1" style="color:var(--on-primary);"></i> Deskripsi Produk
                    </h6>
                    <p style="color:var(--on-text-muted);line-height:1.8;font-size:0.93rem;"><?= nl2br(esc($product['description'] ?? 'Tidak ada deskripsi.')) ?></p>
                </div>

                <!-- ===== VARIANT SELECTOR (inline) ===== -->
                <?php
                $variantsRaw    = $product['variants'] ?? null;
                $variantGroups  = is_string($variantsRaw) ? json_decode($variantsRaw, true) : $variantsRaw;
                $hasVariants    = !empty($variantGroups) && is_array($variantGroups);
                ?>
                <?php if ($hasVariants): ?>
                <div class="mb-4" id="variantSection">
                    <?php foreach ($variantGroups as $gi => $group): ?>
                    <div class="mb-4">
                        <p style="font-size:0.75rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;">
                            <?= esc($group['name']) ?>:
                            <span id="detailVLabel_<?= $gi ?>" style="color:#EF4444;font-weight:700;">BELUM DIPILIH</span>
                        </p>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;">
                            <?php foreach ($group['options'] as $oi => $opt): ?>
                            <button type="button"
                                id="detailVOpt_<?= $gi ?>_<?= $oi ?>"
                                onclick="detailSelectVariant(<?= $gi ?>, '<?= esc($opt) ?>', this)"
                                style="padding:9px 20px;border:2px solid var(--on-border);border-radius:10px;background:#fff;font-size:0.88rem;font-weight:700;color:#334155;cursor:pointer;transition:all 0.15s;">
                                <?= esc($opt) ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <input type="hidden" id="detailVariantJson" value="">
                </div>
                <?php endif; ?>

                <!-- Add to Cart -->
                <?php if ($product['stock'] > 0): ?>
                    <form action="/cart/add" method="post" id="detailCartForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="variant" id="detailVariantInput" value="">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <label style="font-weight:600;font-size:0.92rem;white-space:nowrap;">Jumlah:</label>
                            <div class="on-qty-selector">
                                <button type="button" onclick="changeQty(-1)">−</button>
                                <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" id="qtyInput"
                                       oninput="validateQty(this)">
                                <button type="button" onclick="changeQty(1)">+</button>
                            </div>
                        </div>
                        <div class="d-flex gap-3 flex-wrap">
                            <button type="submit" id="detailAddBtn"
                                class="btn-on-primary btn-lg btn-add-to-cart"
                                style="flex:1;<?= $hasVariants ? 'opacity:0.45;' : '' ?>"
                                <?= $hasVariants ? 'disabled' : '' ?>>
                                <i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang
                            </button>
                            <!-- Wishlist button -->
                            <?php if (session()->get('isLoggedIn')): ?>
                            <button type="button" id="wishBtn"
                                onclick="toggleWishlistDetail(<?= $product['id'] ?>)"
                                style="padding:12px 18px;border:2px solid <?= $isWishlisted ? '#EF4444' : 'var(--on-border)' ?>;border-radius:var(--on-radius);background:<?= $isWishlisted ? '#FEF2F2' : '#fff' ?>;color:<?= $isWishlisted ? '#EF4444' : '#94A3B8' ?>;cursor:pointer;font-size:1rem;transition:all 0.2s;display:flex;align-items:center;gap:6px;font-weight:700;white-space:nowrap;">
                                <i class="fa-<?= $isWishlisted ? 'solid' : 'regular' ?> fa-heart" id="wishIcon"></i>
                                <span id="wishText" class="d-none d-md-inline"><?= $isWishlisted ? 'Tersimpan' : 'Simpan' ?></span>
                            </button>
                            <?php endif; ?>
                            <a href="/produk" class="btn-on-ghost">
                                <i class="fa-solid fa-arrow-left"></i> Lanjut Belanja
                            </a>
                        </div>
                    </form>
                <?php else: ?>
                    <button class="btn-on-primary btn-lg w-100" disabled style="opacity:0.5;cursor:not-allowed;">
                        <i class="fa-solid fa-ban"></i> Stok Habis
                    </button>
                <?php endif; ?>

                <!-- Trust badges -->
                <div class="d-flex gap-3 mt-4 flex-wrap">
                    <span style="font-size:0.78rem;color:var(--on-text-muted);display:flex;align-items:center;gap:5px;">
                        <i class="fa-solid fa-shield-halved" style="color:var(--on-primary);"></i> Produk Aman
                    </span>
                    <span style="font-size:0.78rem;color:var(--on-text-muted);display:flex;align-items:center;gap:5px;">
                        <i class="fa-solid fa-truck-fast" style="color:var(--on-primary);"></i> Kirim Cepat
                    </span>
                    <span style="font-size:0.78rem;color:var(--on-text-muted);display:flex;align-items:center;gap:5px;">
                        <i class="fa-solid fa-rotate-left" style="color:var(--on-primary);"></i> Garansi Kualitas
                    </span>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related)): ?>
        <div class="mt-5 pt-5 fade-up">
            <h3 style="font-weight:800;font-size:1.4rem;margin-bottom:24px;">
                <i class="fa-solid fa-layer-group me-2" style="color:var(--on-primary);"></i>Produk Serupa
            </h3>
            <div class="row g-4">
                <?php foreach ($related as $rel):
                    $rVRaw = $rel['variants'] ?? null;
                    $rVParsed = is_string($rVRaw) ? json_decode($rVRaw, true) : $rVRaw;
                    $rJson = json_encode([
                        'id'       => $rel['id'],
                        'name'     => $rel['name'],
                        'unit'     => $rel['category_name'] ?? '',
                        'stock'    => (int)$rel['stock'],
                        'variants' => $rVParsed ?: [],
                    ]);
                ?>
                <div class="col-lg-3 col-md-6">
                    <div class="on-product-card">
                        <div class="card-img-wrap">
                            <?php if ($rel['image'] && file_exists(FCPATH . 'uploads/products/' . $rel['image'])): ?>
                                <img src="/uploads/products/<?= esc($rel['image']) ?>" alt="<?= esc($rel['name']) ?>">
                            <?php else: ?>
                                <div class="img-placeholder-icon"><i class="fa-solid fa-box-open"></i></div>
                            <?php endif; ?>
                            <div class="card-overlay-actions">
                                <button type="button" class="card-quick-add btn-add-to-cart w-100"
                                    onclick='openVariantModal(<?= htmlspecialchars($rJson, ENT_QUOTES) ?>)'>
                                    <i class="fa-solid fa-cart-plus"></i> Tambah
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><a href="/produk/<?= esc($rel['slug']) ?>"><?= esc($rel['name']) ?></a></h5>
                            <div class="card-price-row">
                                <span class="card-price">Rp <?= number_format($rel['price'], 0, ',', '.') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// ── Qty ──────────────────────────────────────────────
function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    let val = parseInt(input.value) + delta;
    if (isNaN(val) || val < 1) val = 1;
    if (val > parseInt(input.max)) val = parseInt(input.max);
    input.value = val;
}

// // Validate manual qty input (allow typing but enforce min/max on blur/submit)
// function validateQty(input) {
//     let val = parseInt(input.value);
//     const max = parseInt(input.max);
//     if (isNaN(val) || val < 1) {
//         // Don't force yet while typing, but if empty or invalid, let it be
//         return;
//     }
//     if (val > max) {
//         input.value = max;
//     }
// }

// Ensure qty is valid before form submit
document.getElementById('detailCartForm')?.addEventListener('submit', function(e) {
    const input = document.getElementById('qtyInput');
    let val = parseInt(input.value);
    const max = parseInt(input.max);
    if (isNaN(val) || val < 1) {
        input.value = 1;
    } else if (val > max) {
        input.value = max;
    }
});

// ── Thumbnail ─────────────────────────────────────────
function setMainImg(el, src) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.thumb-img').forEach(t => t.style.borderColor = 'var(--on-border)');
    el.style.borderColor = 'var(--on-primary)';
}

// ── Inline Variant Selection ──────────────────────────
<?php if ($hasVariants): ?>
const DETAIL_GROUPS  = <?= json_encode($variantGroups) ?>;
const detailSelected = {};

function detailSelectVariant(groupIdx, value, btnEl) {
    detailSelected[groupIdx] = value;

    // Update label
    const label = document.getElementById('detailVLabel_' + groupIdx);
    if (label) { label.textContent = value; label.style.color = 'var(--on-dark)'; }

    // Update button styles in this group
    const allBtns = document.querySelectorAll('[id^="detailVOpt_' + groupIdx + '_"]');
    allBtns.forEach(b => {
        const isSel = b.textContent.trim() === value;
        b.style.background  = isSel ? 'var(--on-dark)'   : '#fff';
        b.style.color       = isSel ? '#fff'              : '#334155';
        b.style.borderColor = isSel ? 'var(--on-dark)'   : 'var(--on-border)';
    });

    // Check all groups selected
    const allDone = DETAIL_GROUPS.every((_, i) => detailSelected[i] !== undefined);
    const addBtn  = document.getElementById('detailAddBtn');
    if (addBtn) {
        addBtn.disabled     = !allDone;
        addBtn.style.opacity = allDone ? '1' : '0.45';
    }

    if (allDone) {
        const variantObj = {};
        DETAIL_GROUPS.forEach((g, i) => { variantObj[g.name] = detailSelected[i]; });
        document.getElementById('detailVariantInput').value = JSON.stringify(variantObj);
    }
}
<?php endif; ?>

// Wishlist toggle for detail page
function toggleWishlistDetail(productId) {
    fetch('/wishlist/toggle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: '<?= csrf_token() ?>=' + '<?= csrf_hash() ?>' + '&product_id=' + productId
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) { SwalToast.fire({ icon: 'warning', title: data.message }); return; }
        const btn  = document.getElementById('wishBtn');
        const icon = document.getElementById('wishIcon');
        const text = document.getElementById('wishText');
        if (data.added) {
            btn.style.borderColor  = '#EF4444';
            btn.style.background   = '#FEF2F2';
            btn.style.color        = '#EF4444';
            icon.className         = 'fa-solid fa-heart';
            if (text) text.textContent = 'Tersimpan';
        } else {
            btn.style.borderColor  = 'var(--on-border)';
            btn.style.background   = '#fff';
            btn.style.color        = '#94A3B8';
            icon.className         = 'fa-regular fa-heart';
            if (text) text.textContent = 'Simpan';
        }
        SwalToast.fire({ icon: data.added ? 'success' : 'info', title: data.message });
    });
}
</script>
<?= $this->endSection() ?>

<?= $this->section('content_extra') ?>
<!-- ═══ REVIEWS SECTION ═══════════════════════════════════════════════════ -->
<section class="py-5" style="background:var(--on-body);">
<div class="container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 style="font-size:1.3rem;font-weight:800;margin:0;">
                <i class="fa-solid fa-star" style="color:#F59E0B;"></i> Ulasan Pembeli
                <?php if ($reviewCount > 0): ?>
                <span style="font-size:0.85rem;font-weight:600;color:var(--on-text-muted);margin-left:8px;"><?= $reviewCount ?> ulasan · <?= $avgRating ?>/5</span>
                <?php endif; ?>
            </h2>
        </div>
    </div>

    <?php if (empty($reviews)): ?>
    <div class="text-center py-4" style="color:var(--on-text-muted);">
        <i class="fa-solid fa-comment-slash" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
        Belum ada ulasan untuk produk ini. Jadilah yang pertama!
    </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($reviews as $rv): ?>
        <div class="col-md-6 col-lg-4">
            <div class="on-card h-100">
                <div class="card-body-on">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:40px;height:40px;border-radius:50%;background:var(--on-primary-light);display:flex;align-items:center;justify-content:center;font-weight:800;color:var(--on-primary);font-size:1rem;flex-shrink:0;">
                            <?= strtoupper(substr($rv['reviewer_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <p style="font-weight:700;margin:0;font-size:0.88rem;"><?= esc($rv['reviewer_name']) ?></p>
                            <small style="color:var(--on-text-muted);"><?= date('d M Y', strtotime($rv['created_at'])) ?></small>
                        </div>
                        <div style="margin-left:auto;color:#F59E0B;font-size:0.78rem;">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                            <i class="fa-<?= $s <= $rv['rating'] ? 'solid' : 'regular' ?> fa-star"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php if (!empty($rv['comment'])): ?>
                    <p style="font-size:0.85rem;color:var(--on-text-muted);margin:0;line-height:1.6;"><?= esc($rv['comment']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
</section>
<?= $this->endSection() ?>
