<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div class="on-page-header">
    <h1><i class="fa-solid fa-star"></i> Beri Ulasan</h1>
    <nav><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="/orders">Pesanan</a></li>
        <li class="breadcrumb-item active">Beri Ulasan</li>
    </ol></nav>
</div>

<section class="py-5">
<div class="container" style="max-width:640px;">

    <div class="on-card">
        <div class="card-header-on">
            <i class="fa-solid fa-star"></i> Ulasan untuk Pesanan #<?= esc($order['order_number']) ?>
        </div>
        <div class="card-body-on">

        <?php foreach ($items as $item): ?>
        <form action="/reviews/store" method="post" class="mb-5 pb-4" style="border-bottom:1px dashed var(--on-border);">
            <?= csrf_field() ?>
            <input type="hidden" name="order_id"   value="<?= $order['id'] ?>">
            <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">

            <!-- Produk info -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <?php if (!empty($item['product_image']) && file_exists(FCPATH . 'uploads/products/' . $item['product_image'])): ?>
                <img src="/uploads/products/<?= esc($item['product_image']) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:10px;border:1px solid var(--on-border);">
                <?php else: ?>
                <div style="width:60px;height:60px;border-radius:10px;background:var(--on-primary-light);display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-box-open" style="color:var(--on-primary);font-size:1.4rem;"></i></div>
                <?php endif; ?>
                <div>
                    <h6 style="font-weight:700;margin:0;"><?= esc($item['product_name']) ?></h6>
                    <?php if (!empty($item['variant'])): ?>
                    <small style="color:var(--on-primary);"><?= esc($item['variant']) ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Star rating -->
            <div class="mb-3">
                <label style="font-size:0.8rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:10px;">Penilaian</label>
                <div class="star-rating" id="stars_<?= $item['product_id'] ?>">
                    <?php for ($s = 5; $s >= 1; $s--): ?>
                    <input type="radio" name="rating" id="star<?= $s ?>_<?= $item['product_id'] ?>" value="<?= $s ?>" <?= $s === 5 ? 'checked' : '' ?>>
                    <label for="star<?= $s ?>_<?= $item['product_id'] ?>"><i class="fa-solid fa-star"></i></label>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Komentar -->
            <div class="mb-3">
                <label style="font-size:0.8rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:8px;">Komentar</label>
                <textarea name="comment" class="form-control-on" rows="3" placeholder="Ceritakan pengalaman Anda menggunakan produk ini..." required></textarea>
            </div>

            <button type="submit" class="btn-on-primary">
                <i class="fa-solid fa-paper-plane"></i> Kirim Ulasan
            </button>
        </form>
        <?php endforeach; ?>

        </div>
    </div>

</div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<style>
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    gap: 4px;
    width: fit-content;
}
.star-rating input { display: none; }
.star-rating label {
    font-size: 2rem;
    color: #CBD5E1;
    cursor: pointer;
    transition: color 0.15s;
}
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #F59E0B;
}
</style>
<?= $this->endSection() ?>
