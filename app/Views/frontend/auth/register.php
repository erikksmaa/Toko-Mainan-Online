<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div style="min-height:100vh;background:linear-gradient(135deg, var(--on-navy) 0%, #166534 55%, #16A34A 100%);display:flex;align-items:center;padding:60px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row g-0 shadow-lg" style="border-radius:20px;overflow:hidden;">

                    <!-- Left Panel -->
                    <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-center p-5"
                         style="background:linear-gradient(135deg,rgba(255,255,255,0.08),rgba(255,255,255,0.03));border-right:1px solid rgba(255,255,255,0.1);">
                        <div style="font-size:3rem;margin-bottom:16px;color:rgba(255,255,255,0.3);">
                            <img src="/icon.svg" alt="Omah Nini" style="width:64px;height:64px;opacity:0.4;">
                        </div>
                        <h2 style="color:#fff;font-weight:800;font-size:1.8rem;margin-bottom:12px;line-height:1.3;">
                            Bergabung dengan<br><span style="color:#86EFAC;">Omah Nini</span>
                        </h2>
                        <p style="color:rgba(255,255,255,0.75);font-size:0.95rem;line-height:1.7;margin-bottom:28px;">
                            Daftarkan akun Anda dan nikmati kemudahan belanja mainan edukatif untuk si kecil.
                        </p>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach([
                                ['fa-solid fa-shield-halved','Transaksi aman & terlindungi'],
                                ['fa-solid fa-truck-fast','Pengiriman cepat ke seluruh Indonesia'],
                                ['fa-solid fa-headset','Layanan pelanggan responsif'],
                            ] as $f): ?>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width:36px;height:36px;background:rgba(255,255,255,0.12);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="<?= $f[0] ?>" style="color:#86EFAC;font-size:0.9rem;"></i>
                                </div>
                                <span style="color:rgba(255,255,255,0.8);font-size:0.88rem;"><?= $f[1] ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Right Panel: Form -->
                    <div class="col-lg-7" style="background:#fff;">
                        <div class="p-4 p-lg-5">
                            <div class="mb-4">
                                <h3 style="font-weight:800;color:var(--on-dark);margin-bottom:4px;">Buat Akun Baru</h3>
                                <p style="color:var(--on-primary);font-size:0.88rem;margin:0;font-weight:500;">Isi data diri Anda untuk mendaftar</p>
                            </div>

                            <form action="/auth/register" method="post" id="registerForm">
                                <?= csrf_field() ?>

                                <div class="mb-3">
                                    <label class="form-label-on">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-user input-icon"></i>
                                        <input type="text" name="name" class="form-control-on"
                                               value="<?= old('name') ?>" placeholder="Nama lengkap Anda" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label-on">Email <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-envelope input-icon"></i>
                                        <input type="email" name="email" class="form-control-on"
                                               value="<?= old('email') ?>" placeholder="email@contoh.com" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label-on">No. Telepon <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-phone input-icon"></i>
                                        <input type="text" name="phone" class="form-control-on"
                                               value="<?= old('phone') ?>" placeholder="08xxxxxxxxxx" required>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-sm-6">
                                        <label class="form-label-on">Password <span class="text-danger">*</span></label>
                                        <div class="input-icon-wrap">
                                            <i class="fa-solid fa-lock input-icon"></i>
                                            <input type="password" name="password" id="password" class="form-control-on"
                                                   placeholder="Min. 6 karakter" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label-on">Konfirmasi Password <span class="text-danger">*</span></label>
                                        <div class="input-icon-wrap">
                                            <i class="fa-solid fa-lock input-icon"></i>
                                            <input type="password" name="password_confirm" id="password_confirm"
                                                   class="form-control-on" placeholder="Ulangi password" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Password strength indicator -->
                                <div id="pwd-strength" class="mb-3" style="display:none;">
                                    <div style="height:4px;border-radius:4px;background:var(--on-border);overflow:hidden;">
                                        <div id="pwd-bar" style="height:100%;border-radius:4px;transition:all 0.3s;width:0%;"></div>
                                    </div>
                                    <small id="pwd-label" style="font-size:0.75rem;font-weight:600;"></small>
                                </div>

                                <button type="submit" class="btn-on-primary w-100 btn-lg d-flex justify-content-center" id="registerBtn">
                                    <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
                                </button>
                            </form>

                            <p class="text-center mt-4" style="color:var(--on-text-muted);font-size:0.9rem;">
                                Sudah punya akun?
                                <a href="/auth/login" style="color:var(--on-primary);font-weight:700;">Login di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Password strength checker
const pwdInput  = document.getElementById('password');
const pwdConf   = document.getElementById('password_confirm');
const pwdStrDiv = document.getElementById('pwd-strength');
const pwdBar    = document.getElementById('pwd-bar');
const pwdLabel  = document.getElementById('pwd-label');

pwdInput.addEventListener('input', function() {
    const val = this.value;
    pwdStrDiv.style.display = val ? 'block' : 'none';

    let strength = 0;
    if (val.length >= 6) strength++;
    if (val.length >= 10) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[^a-zA-Z0-9]/.test(val)) strength++;

    const levels = [
        { w: '20%',  bg: '#EF4444', label: 'Sangat Lemah',  color: '#EF4444' },
        { w: '40%',  bg: '#F97316', label: 'Lemah',         color: '#F97316' },
        { w: '60%',  bg: '#EAB308', label: 'Sedang',        color: '#EAB308' },
        { w: '80%',  bg: '#22C55E', label: 'Kuat',          color: '#22C55E' },
        { w: '100%', bg: '#10B981', label: 'Sangat Kuat',   color: '#10B981' },
    ];
    const lv = levels[Math.min(strength - 1, 4)] || levels[0];
    pwdBar.style.width     = lv.w;
    pwdBar.style.background = lv.bg;
    pwdLabel.textContent   = lv.label;
    pwdLabel.style.color   = lv.color;
});

// Validasi konfirmasi password
pwdConf.addEventListener('input', function() {
    if (this.value && this.value !== pwdInput.value) {
        this.style.borderColor = '#EF4444';
    } else {
        this.style.borderColor = '';
    }
});

// Submit loading state
document.getElementById('registerForm').addEventListener('submit', function() {
    const btn = document.getElementById('registerBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
    btn.disabled = true;
});
</script>
<?= $this->endSection() ?>
