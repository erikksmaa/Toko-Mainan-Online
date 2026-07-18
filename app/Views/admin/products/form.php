<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="/admin/products" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <div>
        <h5 class="fw-bold mb-0" style="color:var(--dark);"><?= $product ? 'Edit Produk' : 'Tambah Produk Baru' ?></h5>
        <p class="mb-0" style="font-size:0.8rem;color:var(--text-muted);"><?= $product ? 'Perbarui informasi produk' : 'Isi form di bawah untuk menambahkan produk' ?></p>
    </div>
</div>

<div class="card-admin card">
    <div class="card-header">
        <i class="fa-solid fa-<?= $product ? 'pen-to-square' : 'plus-circle' ?>"></i>
        <?= $product ? 'Edit Produk: ' . esc($product['name']) : 'Form Produk Baru' ?>
    </div>
    <div class="card-body">
        <form action="<?= $product ? '/admin/products/update/' . $product['id'] : '/admin/products/store' ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= old('name', $product['name'] ?? '') ?>" placeholder="Contoh: Mainan Puzzle Anak" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id', $product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Produk</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Deskripsi lengkap tentang produk..."><?= old('description', $product['description'] ?? '') ?></textarea>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="price" class="form-control" value="<?= old('price', $product['price'] ?? '') ?>" placeholder="0" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stock" class="form-control" value="<?= old('stock', $product['stock'] ?? '') ?>" placeholder="0" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Produk Unggulan</label>
                    <div class="mt-2 p-3" style="background:var(--body-bg);border-radius:9px;border:1.5px solid var(--border);">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured"
                                <?= old('is_featured', $product['is_featured'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="isFeatured" style="font-size:0.85rem;font-weight:500;">
                                <i class="fa-solid fa-star" style="color:#D97706;"></i> Tampilkan sebagai unggulan
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label">Gambar Utama <?= $product ? '' : '<span class="text-danger">*</span>' ?></label>
                    <input type="file" name="image" class="form-control" accept="image/*" <?= $product ? '' : 'required' ?>>
                    <?php if ($product && $product['image']): ?>
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <img src="/uploads/products/<?= esc($product['image']) ?>" class="rounded-2" style="height:70px;width:70px;object-fit:cover;border:2px solid var(--border);">
                            <small style="color:var(--text-muted);">Gambar saat ini<br><span style="color:var(--primary);">Upload baru untuk mengganti</span></small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Gambar Tambahan</label>
                    <!-- Hidden real file input for form submission -->
                    <input type="file" name="additional_images[]" id="additionalImagesInput" class="d-none" accept="image/*" multiple>
                    <!-- Visible UI -->
                    <div id="addImgDropZone" style="border:2px dashed #CBD5E1;border-radius:12px;padding:20px;text-align:center;cursor:pointer;background:#F8FAFC;transition:all .2s;"
                         onclick="document.getElementById('addImgPicker').click()"
                         ondragover="event.preventDefault();this.style.borderColor='var(--primary)';this.style.background='#EFF6FF'"
                         ondragleave="this.style.borderColor='#CBD5E1';this.style.background='#F8FAFC'"
                         ondrop="handleDrop(event)">
                        <i class="fa-solid fa-cloud-arrow-up" style="font-size:1.6rem;color:#94A3B8;margin-bottom:6px;display:block;"></i>
                        <span style="font-size:0.82rem;color:#64748B;font-weight:600;">Klik atau seret gambar ke sini</span><br>
                        <small style="color:#94A3B8;font-size:0.75rem;">Bisa pilih berkali-kali, gambar akan ditambahkan ke daftar</small>
                    </div>
                    <input type="file" id="addImgPicker" class="d-none" accept="image/*" multiple onchange="addFiles(this.files)">
                    <!-- Preview area -->
                    <div id="addImgPreview" class="d-flex gap-2 flex-wrap mt-2"></div>
                    <small id="addImgCount" style="color:var(--text-muted);font-size:0.78rem;display:none;"><i class="fa-solid fa-images"></i> <span></span> gambar dipilih</small>
                </div>
            </div>

            <?php if (!empty($images)): ?>
                <div class="mt-3">
                    <label class="form-label">Gambar Tambahan Saat Ini</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php foreach ($images as $img): ?>
                            <div class="position-relative">
                                <img src="/uploads/products/<?= esc($img['image']) ?>" class="rounded-2" style="height:80px;width:80px;object-fit:cover;border:2px solid var(--border);">
                                <a href="/admin/products/delete-image/<?= $img['id'] ?>"
                                   class="position-absolute top-0 end-0 d-flex align-items-center justify-content-center"
                                   style="width:20px;height:20px;background:#EF4444;color:#fff;border-radius:50%;font-size:0.65rem;text-decoration:none;transform:translate(30%,-30%);"
                                   onclick="return confirm('Hapus gambar ini?')">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ===== VARIAN PRODUK ===== -->
            <?php
            $existingVariants = [];
            if (!empty($product['variants'])) {
                $decoded = is_string($product['variants']) ? json_decode($product['variants'], true) : $product['variants'];
                if (is_array($decoded)) $existingVariants = $decoded;
            }
            ?>
            <div class="mt-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label mb-0">
                        <i class="fa-solid fa-layer-group" style="color:var(--primary);margin-right:5px;"></i>
                        Varian Produk
                        <small style="font-weight:400;color:var(--text-muted);font-size:0.78rem;"> (opsional — untuk produk yang punya pilihan ukuran, warna, dll)</small>
                    </label>
                    <button type="button" onclick="addVariantGroup()" class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:0.8rem;font-weight:700;">
                        <i class="fa-solid fa-plus"></i> Tambah Grup Varian
                    </button>
                </div>

                <div id="variantGroups" style="display:flex;flex-direction:column;gap:12px;"></div>
                <input type="hidden" name="variants" id="variantsJson" value="<?= esc(json_encode($existingVariants)) ?>">

                <div id="variantEmptyNote" style="background:#F8FAFC;border:1.5px dashed #CBD5E1;border-radius:10px;padding:16px;text-align:center;color:#94A3B8;font-size:0.82rem;<?= !empty($existingVariants) ? 'display:none;' : '' ?>">
                    <i class="fa-solid fa-layer-group" style="font-size:1.4rem;margin-bottom:8px;display:block;"></i>
                    Produk ini belum memiliki varian.<br>Klik <strong>Tambah Grup Varian</strong> untuk menambahkan.
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn-admin-primary" onclick="syncVariantsJson()">
                    <i class="fa-solid fa-circle-check"></i> <?= $product ? 'Perbarui Produk' : 'Simpan Produk' ?>
                </button>
                <a href="/admin/products" class="btn btn-outline-secondary" style="border-radius:9px;font-size:0.85rem;font-weight:600;padding:8px 20px;">
                    <i class="fa-solid fa-xmark"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const INIT_VARIANTS = <?= json_encode($existingVariants) ?>;
let variantGroups = JSON.parse(JSON.stringify(INIT_VARIANTS)); // deep clone

// ── Init ─────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    variantGroups.forEach((g, i) => renderGroup(i));
    toggleEmpty();
});

// ── Render a group row ───────────────────────────────
function renderGroup(idx) {
    const g = variantGroups[idx];
    const container = document.getElementById('variantGroups');

    const div = document.createElement('div');
    div.id = 'vg_' + idx;
    div.style.cssText = 'background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;padding:16px;';
    div.innerHTML = `
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
            <div style="flex:1;">
                <label style="font-size:0.72rem;font-weight:700;color:#64748B;text-transform:uppercase;display:block;margin-bottom:4px;">Nama Grup (cth: Ukuran, Warna, Motif)</label>
                <input type="text" class="form-control form-control-sm" id="vgName_${idx}"
                    value="${esc(g.name)}" placeholder="Panjang"
                    oninput="variantGroups[${idx}].name=this.value;syncVariantsJson()">
            </div>
            <button type="button" onclick="removeGroup(${idx})" style="width:32px;height:32px;background:#FEE2E2;border:none;border-radius:8px;color:#DC2626;cursor:pointer;flex-shrink:0;margin-top:18px;">
                <i class="fa-solid fa-trash-can" style="font-size:0.8rem;"></i>
            </button>
        </div>
        <div>
            <label style="font-size:0.72rem;font-weight:700;color:#64748B;text-transform:uppercase;display:block;margin-bottom:6px;">Opsi — pisahkan dengan koma</label>
            <div style="display:flex;gap:8px;align-items:center;">
                <input type="text" class="form-control form-control-sm" id="vgOpts_${idx}"
                    value="${esc(g.options.join(', '))}"
                    placeholder="3Meter, 4Meter, 6Meter"
                    oninput="updateOptions(${idx}, this.value)">
            </div>
            <div id="vgPills_${idx}" style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;"></div>
        </div>`;
    container.appendChild(div);
    renderPills(idx);
}

function esc(str) {
    return String(str).replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

function renderPills(idx) {
    const pEl = document.getElementById('vgPills_' + idx);
    if (!pEl) return;
    const opts = variantGroups[idx]?.options || [];
    pEl.innerHTML = opts.map(o =>
        `<span style="background:#E0F2FE;color:#0284C7;padding:3px 10px;border-radius:6px;font-size:0.78rem;font-weight:600;">${o}</span>`
    ).join('');
}

function updateOptions(idx, val) {
    const opts = val.split(',').map(s => s.trim()).filter(Boolean);
    variantGroups[idx].options = opts;
    renderPills(idx);
    syncVariantsJson();
}

function addVariantGroup() {
    const idx = variantGroups.length;
    variantGroups.push({ name: '', options: [] });
    renderGroup(idx);
    toggleEmpty();
}

function removeGroup(idx) {
    variantGroups.splice(idx, 1);
    document.getElementById('vg_' + idx)?.remove();
    // Re-index
    document.getElementById('variantGroups').innerHTML = '';
    variantGroups.forEach((_, i) => renderGroup(i));
    toggleEmpty();
    syncVariantsJson();
}

function toggleEmpty() {
    const el = document.getElementById('variantEmptyNote');
    if (el) el.style.display = variantGroups.length ? 'none' : '';
}

function syncVariantsJson() {
    const valid = variantGroups.filter(g => g.name.trim() && g.options.length > 0);
    document.getElementById('variantsJson').value = JSON.stringify(valid);
}
// ══════════════════════════════════════════════════════
// ──── Additional Images Upload (multi-batch) ─────────
// ══════════════════════════════════════════════════════
let collectedFiles = []; // array of File objects

function addFiles(fileList) {
    for (let i = 0; i < fileList.length; i++) {
        const f = fileList[i];
        // skip duplicates by name+size+lastModified
        const isDuplicate = collectedFiles.some(
            ex => ex.name === f.name && ex.size === f.size && ex.lastModified === f.lastModified
        );
        if (!isDuplicate && f.type.startsWith('image/')) {
            collectedFiles.push(f);
        }
    }
    syncAdditionalImages();
}

function handleDrop(e) {
    e.preventDefault();
    e.currentTarget.style.borderColor = '#CBD5E1';
    e.currentTarget.style.background = '#F8FAFC';
    if (e.dataTransfer.files.length) {
        addFiles(e.dataTransfer.files);
    }
}

function removeCollectedFile(idx) {
    collectedFiles.splice(idx, 1);
    syncAdditionalImages();
}

function syncAdditionalImages() {
    // 1. Rebuild the DataTransfer → assign to the real hidden input
    const dt = new DataTransfer();
    collectedFiles.forEach(f => dt.items.add(f));
    document.getElementById('additionalImagesInput').files = dt.files;

    // 2. Render previews
    const previewEl = document.getElementById('addImgPreview');
    previewEl.innerHTML = '';
    collectedFiles.forEach((f, i) => {
        const url = URL.createObjectURL(f);
        const wrapper = document.createElement('div');
        wrapper.className = 'position-relative';
        wrapper.style.cssText = 'animation:fadeIn .25s ease;';
        wrapper.innerHTML = `
            <img src="${url}" class="rounded-2" style="height:80px;width:80px;object-fit:cover;border:2px solid var(--border);">
            <button type="button" onclick="removeCollectedFile(${i})"
                class="position-absolute top-0 end-0 d-flex align-items-center justify-content-center"
                style="width:22px;height:22px;background:#EF4444;color:#fff;border:none;border-radius:50%;font-size:0.65rem;cursor:pointer;transform:translate(30%,-30%);box-shadow:0 2px 6px rgba(0,0,0,.15);">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div style="position:absolute;bottom:2px;left:2px;right:2px;background:rgba(0,0,0,.55);color:#fff;font-size:0.6rem;text-align:center;border-radius:0 0 6px 6px;padding:1px 3px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;">
                ${f.name.length > 12 ? f.name.substring(0, 10) + '…' : f.name}
            </div>`;
        previewEl.appendChild(wrapper);
    });

    // 3. Update counter
    const countEl = document.getElementById('addImgCount');
    if (collectedFiles.length) {
        countEl.style.display = '';
        countEl.querySelector('span').textContent = collectedFiles.length;
    } else {
        countEl.style.display = 'none';
    }

    // 4. Reset picker so same files can be re-selected
    document.getElementById('addImgPicker').value = '';
}
</script>
<style>
@keyframes fadeIn { from { opacity: 0; transform: scale(.9); } to { opacity: 1; transform: scale(1); } }
#addImgDropZone:hover { border-color: var(--primary) !important; background: #EFF6FF !important; }
</style>
<?= $this->endSection() ?>
