<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 style="font-weight:800;margin-bottom:2px;">Daftar Produk</h5>
        <p style="font-size:0.82rem;color:var(--text-muted);margin:0;">Kelola semua produk toko Anda</p>
    </div>
    <a href="/admin/products/create" class="btn-admin-primary">
        <i class="fa-solid fa-plus"></i> Tambah Produk
    </a>
</div>

<!-- Filter Bar -->
<form action="/admin/products" method="get" class="table-card mb-3" style="overflow:visible;">
    <div style="padding:12px 16px;display:flex;flex-direction:row;align-items:center;gap:8px;flex-wrap:nowrap;overflow-x:auto;">
        <!-- Search -->
        <div style="position:relative;flex:1;min-width:150px;">
            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.8rem;pointer-events:none;"></i>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari produk..." value="<?= esc($filters['search']) ?>" style="padding-left:30px;">
        </div>
        <!-- Kategori -->
        <select name="category" onchange="this.form.submit()" class="form-select form-select-sm" style="width:150px;flex-shrink:0;border-radius:9px;">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $filters['category'] == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <!-- Tipe -->
        <select name="featured" onchange="this.form.submit()" class="form-select form-select-sm" style="width:130px;flex-shrink:0;border-radius:9px;">
            <option value="">Semua Tipe</option>
            <option value="1" <?= $filters['featured'] === '1' ? 'selected' : '' ?>>Unggulan</option>
        </select>
        <!-- Tombol -->
        <button type="submit" class="btn-admin-primary btn-admin-sm" style="flex-shrink:0;white-space:nowrap;">
            <i class="fa-solid fa-magnifying-glass"></i> Filter
        </button>
        <?php if ($filters['search'] || $filters['category'] || $filters['featured']): ?>
        <a href="/admin/products" style="flex-shrink:0;font-size:0.82rem;color:var(--text-muted);text-decoration:none;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        <?php endif; ?>
    </div>
</form>

<div class="table-card">
    <div class="table-card-header">
        <h6><i class="fa-solid fa-box-open"></i> Produk (<?= count($products) ?> dari halaman ini)</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Unggulan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <i class="fa-solid fa-box-open" style="font-size:2.5rem;color:var(--border);display:block;margin-bottom:10px;"></i>
                        <span class="text-muted">Tidak ada produk ditemukan. <a href="/admin/products/create">Tambah sekarang</a></span>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($products as $i => $prod): ?>
                <tr>
                    <td style="color:var(--text-muted);font-size:0.8rem;"><?= $i + 1 ?></td>
                    <td>
                        <?php if ($prod['image'] && file_exists(FCPATH . 'uploads/products/' . $prod['image'])): ?>
                            <img src="/uploads/products/<?= esc($prod['image']) ?>" class="rounded-2" style="width:46px;height:46px;object-fit:cover;border:2px solid var(--border);">
                        <?php else: ?>
                            <div class="rounded-2 d-flex align-items-center justify-content-center" style="width:46px;height:46px;background:var(--body-bg);border:2px solid var(--border);color:var(--text-muted);">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="fw-semibold"><?= esc($prod['name']) ?></td>
                    <td>
                        <?php if ($prod['category_name']): ?>
                            <span style="background:var(--primary-light);color:var(--primary);padding:3px 10px;border-radius:6px;font-size:0.75rem;font-weight:600;">
                                <?= esc($prod['category_name']) ?>
                            </span>
                        <?php else: ?>
                            <span style="color:var(--text-muted);">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="fw-semibold">Rp <?= number_format($prod['price'], 0, ',', '.') ?></td>
                    <td>
                        <span class="status-badge <?= $prod['stock'] > 0 ? 'status-shipped' : 'status-cancelled' ?>">
                            <?= $prod['stock'] ?> unit
                        </span>
                    </td>
                    <td>
                        <?= $prod['is_featured']
                            ? '<span style="color:var(--primary);"><i class="fa-solid fa-star"></i></span>'
                            : '<span style="color:var(--border);"><i class="fa-regular fa-star"></i></span>' ?>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="/admin/products/edit/<?= $prod['id'] ?>" class="btn-admin-primary btn-admin-sm" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="/admin/products/delete/<?= $prod['id'] ?>"
                               onclick="swalConfirmDelete(event,'Produk ini akan dihapus permanen beserta semua gambarnya.')"
                               style="background:linear-gradient(135deg,#EF4444,#F87171);border:none;color:#fff;border-radius:7px;padding:5px 10px;font-size:0.8rem;display:inline-flex;align-items:center;gap:4px;font-weight:600;transition:all 0.2s;text-decoration:none;" title="Hapus">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pager): ?>
    <div style="padding:14px 18px;border-top:1px solid var(--border);">
        <?= $pager->links('products', 'admin_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
