<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div class="on-page-header">
    <h1><i class="fa-solid fa-star"></i> Beri Testimoni</h1>
    <nav><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item"><a href="/orders">Pesanan</a></li>
        <li class="breadcrumb-item active">Beri Testimoni</li>
    </ol></nav>
</div>

<section class="py-5">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-7">

    <!-- Order Summary -->
    <div class="on-card mb-4">
        <div class="card-header-on"><i class="fa-solid fa-receipt"></i> Pesanan #<?= esc($order['order_number']) ?></div>
        <div class="card-body-on">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <p class="mb-1" style="font-size:0.85rem;color:var(--on-text-muted);">Total Pembelian</p>
                    <p class="mb-0" style="font-weight:800;font-size:1.2rem;color:var(--on-primary);">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                </div>
                <span class="on-status on-status-completed"><i class="fa-solid fa-circle-check"></i> Pesanan Selesai</span>
            </div>
        </div>
    </div>

    <!-- Testimonial Form -->
    <div class="on-card">
        <div class="card-header-on"><i class="fa-solid fa-comment-dots"></i> Tulis Ulasan Anda</div>
        <div class="card-body-on">
            <form action="/testimoni/store" method="post" id="testiForm">
                <?= csrf_field() ?>
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">

                <!-- Rating -->
                <div class="mb-4">
                    <label class="form-label-on mb-2">Rating Keseluruhan</label>
                    <div class="d-flex align-items-center gap-2">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" class="d-none"
                               <?= $i === 5 ? 'checked' : '' ?>>
                        <label for="star<?= $i ?>" id="lbl<?= $i ?>" class="star-label"
                               style="font-size:2rem;cursor:pointer;color:#CBD5E1;transition:color 0.15s;">
                            <i class="fa-solid fa-star"></i>
                        </label>
                        <?php endfor; ?>
                        <span id="ratingText" style="font-size:0.88rem;font-weight:600;color:var(--on-primary);margin-left:8px;">Sangat Puas</span>
                    </div>
                </div>

                <!-- Message -->
                <div class="mb-4">
                    <label class="form-label-on">Ceritakan Pengalaman Anda</label>
                    <textarea name="message" class="form-control-on" rows="5"
                              placeholder="Bagaimana kualitas produk, pengiriman, dan pelayanan dari Omah Nini?"
                              required minlength="10" maxlength="1000"><?= old('message') ?></textarea>
                    <small style="color:var(--on-text-muted);font-size:0.78rem;">Min. 10 karakter</small>
                </div>

                <!-- Info -->
                <div style="background:var(--on-primary-light);border:1px solid var(--on-primary-border);border-radius:var(--on-radius);padding:12px 16px;margin-bottom:20px;font-size:0.85rem;color:var(--on-primary);display:flex;align-items:flex-start;gap:10px;">
                    <i class="fa-solid fa-circle-info" style="margin-top:2px;flex-shrink:0;"></i>
                    <span>Testimoni Anda akan ditampilkan setelah diverifikasi oleh admin. Nama yang ditampilkan adalah nama akun Anda.</span>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn-on-primary btn-lg"><i class="fa-solid fa-paper-plane"></i> Kirim Testimoni</button>
                    <a href="/orders/<?= $order['id'] ?>" class="btn-on-ghost"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>

</div>
</div>
</div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const ratingLabels = {5:'Sangat Puas',4:'Puas',3:'Cukup',2:'Kurang Puas',1:'Tidak Puas'};
const stars = [1,2,3,4,5];
function updateStars(val) {
    stars.forEach(i => {
        const lbl = document.getElementById('lbl'+i);
        lbl.style.color = i <= val ? '#F59E0B' : '#CBD5E1';
    });
    document.getElementById('ratingText').textContent = ratingLabels[val] || '';
}
stars.forEach(i => {
    document.getElementById('star'+i)?.addEventListener('change', () => updateStars(i));
    document.getElementById('lbl'+i)?.addEventListener('mouseover', () => updateStars(i));
    document.getElementById('lbl'+i)?.addEventListener('mouseout', () => {
        const checked = document.querySelector('input[name="rating"]:checked');
        if (checked) updateStars(parseInt(checked.value));
    });
});
updateStars(5); // default
</script>
<?= $this->endSection() ?>
