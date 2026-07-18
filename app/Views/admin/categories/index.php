<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 style="font-weight:800;margin-bottom:2px;">Daftar Kategori</h5>
        <p style="font-size:0.82rem;color:var(--text-muted);margin:0;">Atur kategori untuk produk toko Anda</p>
    </div>
    <a href="/admin/categories/create" class="btn-admin-primary">
        <i class="fa-solid fa-plus"></i> Tambah Kategori
    </a>
</div>

<!-- Filter -->
<form action="/admin/categories" method="get" class="table-card mb-3">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="search-input-wrap" style="flex:1;min-width:200px;">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama kategori..." value="<?= esc($search) ?>" style="padding-left:34px;">
        </div>
        <button type="submit" class="btn-admin-primary btn-admin-sm"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        <?php if ($search): ?>
        <a href="/admin/categories" style="font-size:0.82rem;color:var(--text-muted);text-decoration:none;display:inline-flex;align-items:center;gap:4px;">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        <?php endif; ?>
    </div>
</form>

<div class="table-card">
    <div class="table-card-header">
        <h6><i class="fa-solid fa-tags"></i> Semua Kategori (<?= count($categories) ?>)</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <i class="fa-solid fa-tags" style="font-size:2.5rem;color:var(--border);display:block;margin-bottom:10px;"></i>
                        <span class="text-muted">
                            <?= $search ? 'Tidak ada kategori yang cocok.' : 'Belum ada kategori.' ?>
                            <?php if (!$search): ?><a href="/admin/categories/create">Tambah sekarang</a><?php endif; ?>
                        </span>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($categories as $i => $cat): ?>
                <tr>
                    <td style="color:var(--text-muted);font-size:0.8rem;"><?= $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:30px;height:30px;background:var(--primary-light);border-radius:7px;display:flex;align-items:center;justify-content:center;color:var(--primary);">
                                <i class="fa-solid fa-tag" style="font-size:0.75rem;"></i>
                            </div>
                            <span class="fw-semibold"><?= esc($cat['name']) ?></span>
                        </div>
                    </td>
                    <td><code style="background:var(--body-bg);padding:3px 8px;border-radius:5px;font-size:0.8rem;"><?= esc($cat['slug']) ?></code></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="/admin/categories/edit/<?= $cat['id'] ?>" class="btn-admin-primary btn-admin-sm" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="/admin/categories/delete/<?= $cat['id'] ?>"
                               onclick="swalConfirmDelete(event,'Hapus kategori \'<?= esc($cat['name']) ?>\'?')"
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
        <?= $pager->links('categories', 'admin_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
