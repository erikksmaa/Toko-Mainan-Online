<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-4 d-flex align-items-center gap-3">
    <a href="/admin/categories" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <div>
        <h5 class="fw-bold mb-0" style="color:var(--dark);"><?= $category ? 'Edit Kategori' : 'Tambah Kategori Baru' ?></h5>
        <p class="mb-0" style="font-size:0.8rem;color:var(--text-muted);">Kategori digunakan untuk mengelompokkan produk</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-admin card">
            <div class="card-header">
                <i class="fa-solid fa-tags"></i> <?= $category ? 'Edit Kategori' : 'Form Kategori Baru' ?>
            </div>
            <div class="card-body">
                <form action="<?= $category ? '/admin/categories/update/' . $category['id'] : '/admin/categories/store' ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-4">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= old('name', $category['name'] ?? '') ?>"
                               placeholder="Contoh: Mainan Edukatif" required>
                        <small style="color:var(--text-muted);font-size:0.78rem;">
                            <i class="fa-solid fa-circle-info"></i> Slug akan dibuat otomatis dari nama kategori
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-admin-primary">
                            <i class="fa-solid fa-circle-check"></i> <?= $category ? 'Perbarui Kategori' : 'Simpan Kategori' ?>
                        </button>
                        <a href="/admin/categories" class="btn btn-outline-secondary" style="border-radius:9px;font-size:0.85rem;font-weight:600;padding:8px 20px;">
                            <i class="fa-solid fa-xmark"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
