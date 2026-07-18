<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="on-card fade-up">
                    <div class="card-header-on"><i class="fa-solid fa-upload"></i> Upload Bukti Pembayaran</div>
                    <div class="card-body-on">
                        <div style="background:var(--on-body);border-radius:var(--on-radius);padding:16px;margin-bottom:20px;">
                            <div class="d-flex justify-content-between">
                                <div><small style="color:var(--on-text-muted);">No. Pesanan</small><p class="fw-bold mb-0">#<?= esc($order['order_number']) ?></p></div>
                                <div class="text-end"><small style="color:var(--on-text-muted);">Total</small><p style="font-weight:900;color:var(--on-primary);font-size:1.2rem;margin-bottom:0;">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p></div>
                            </div>
                        </div>

                        <div class="alert alert-info alert-on"><i class="fa-solid fa-circle-info"></i><div>Format: <strong>JPG/PNG</strong>, maksimal <strong>2MB</strong>.</div></div>

                        <form action="/orders/upload/<?= $order['id'] ?>" method="post" enctype="multipart/form-data" id="uploadForm">
                            <?= csrf_field() ?>
                            <div class="mb-4">
                                <div class="on-upload-area" id="uploadArea" onclick="document.getElementById('fileInput').click()">
                                    <div class="upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                    <p><strong style="color:var(--on-primary);">Klik untuk pilih file</strong> atau seret ke sini</p>
                                    <small style="color:var(--on-text-light);">JPG, PNG — Maks. 2MB</small>
                                    <img class="upload-preview" id="previewImg" alt="Preview">
                                </div>
                                <input type="file" name="payment_receipt" id="fileInput" class="d-none" accept="image/jpeg,image/png,image/jpg" required>
                            </div>
                            <button type="submit" class="btn-on-primary w-100 btn-lg"><i class="fa-solid fa-cloud-arrow-up"></i> Upload Bukti Transfer</button>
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
const fileInput = document.getElementById('fileInput');
const previewImg = document.getElementById('previewImg');
const uploadArea = document.getElementById('uploadArea');

fileInput.addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';
            uploadArea.querySelector('.upload-icon').style.display = 'none';
            uploadArea.querySelector('p').style.display = 'none';
            uploadArea.querySelector('small').style.display = 'none';
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Drag & drop
uploadArea.addEventListener('dragover', function(e) { e.preventDefault(); this.style.borderColor = 'var(--on-primary)'; this.style.background = 'var(--on-primary-light)'; });
uploadArea.addEventListener('dragleave', function(e) { this.style.borderColor = ''; this.style.background = ''; });
uploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    this.style.borderColor = ''; this.style.background = '';
    if (e.dataTransfer.files.length) { fileInput.files = e.dataTransfer.files; fileInput.dispatchEvent(new Event('change')); }
});
</script>
<?= $this->endSection() ?>
