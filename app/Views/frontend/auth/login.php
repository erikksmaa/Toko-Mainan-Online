<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div style="min-height:100vh;background:linear-gradient(135deg, var(--on-navy) 0%, #166534 55%, #16A34A 100%);display:flex;align-items:center;padding:60px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row g-0 shadow-lg" style="border-radius:20px;overflow:hidden;">

                    <!-- Left Panel -->
                    <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-center p-5"
                         style="background:linear-gradient(135deg,rgba(0,0,0,0.15),rgba(0,0,0,0.05));border-right:1px solid rgba(255,255,255,0.1);">
                        <div style="font-size:3rem;margin-bottom:16px;color:rgba(255,255,255,0.3);">
                            <img src="/icon.svg" alt="Omah Nini" style="width:64px;height:64px;opacity:0.4;">
                        </div>
                        <h2 style="color:#fff;font-weight:800;font-size:1.8rem;margin-bottom:12px;line-height:1.3;">
                            Selamat datang di<br><span style="color:#86EFAC;">Omah Nini</span>
                        </h2>
                        <p style="color:rgba(255,255,255,0.8);font-size:0.95rem;line-height:1.7;margin-bottom:28px;">
                            Toko mainan online terpercaya. Belanja mudah, cepat, dan aman untuk kebahagiaan si kecil.
                        </p>
                        <div style="display:flex;flex-direction:column;gap:12px;">
                            <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,0.85);font-size:0.88rem;">
                                <div style="width:32px;height:32px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fa-solid fa-shield-halved" style="font-size:0.85rem;"></i>
                                </div>
                                Transaksi aman &amp; terlindungi
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,0.85);font-size:0.88rem;">
                                <div style="width:32px;height:32px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fa-solid fa-truck-fast" style="font-size:0.85rem;"></i>
                                </div>
                                Pengiriman cepat ke seluruh Indonesia
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,0.85);font-size:0.88rem;">
                                <div style="width:32px;height:32px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fa-solid fa-headset" style="font-size:0.85rem;"></i>
                                </div>
                                Layanan pelanggan responsif
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel: Form -->
                    <div class="col-lg-7" style="background:#fff;">
                        <div class="p-4 p-lg-5">
                            <div class="mb-4 text-center d-lg-none">
                                <div style="font-size:1.6rem;color:var(--on-primary);font-weight:800;display:flex;align-items:center;justify-content:center;gap:8px;">
                                    <div style="width:34px;height:34px;background:var(--on-primary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <img src="/icon.svg" alt="Omah Nini" style="width:20px;height:20px;">
                                    </div>
                                    Omah Nini
                                </div>
                            </div>

                            <h3 style="font-weight:800;color:var(--on-dark);margin-bottom:4px;">Masuk ke Akun</h3>
                            <p style="color:var(--on-primary);font-size:0.88rem;margin-bottom:28px;font-weight:500;">Masukkan email dan password Anda</p>

                            <form action="/auth/login" method="post" id="loginForm">
                                <?= csrf_field() ?>

                                <div class="mb-3">
                                    <label class="form-label-on">Email</label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-envelope input-icon"></i>
                                        <input type="email" name="email" class="form-control-on"
                                               value="<?= old('email') ?>" placeholder="email@contoh.com" required autofocus>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label-on">Password</label>
                                    <div class="input-icon-wrap" style="position:relative;">
                                        <i class="fa-solid fa-lock input-icon"></i>
                                        <input type="password" name="password" id="loginPassword"
                                               class="form-control-on" placeholder="Password Anda" required>
                                        <button type="button" onclick="togglePwd()"
                                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--on-text-muted);cursor:pointer;font-size:0.9rem;">
                                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn-on-primary w-100 btn-lg d-flex justify-content-center" id="loginBtn">
                                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                                </button>
                            </form>

                            <div class="text-center mt-4" style="border-top:1px solid var(--on-border);padding-top:20px;">
                                <p style="color:var(--on-text-muted);font-size:0.9rem;margin-bottom:12px;">Belum punya akun?</p>
                                <a href="/auth/register" class="btn-on-outline" style="padding:9px 28px;">
                                    <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
                                </a>
                            </div>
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
function togglePwd() {
    const input   = document.getElementById('loginPassword');
    const icon    = document.getElementById('eyeIcon');
    const isPwd   = input.type === 'password';
    input.type    = isPwd ? 'text' : 'password';
    icon.className = isPwd ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
}

document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
    btn.disabled  = true;
});
</script>
<?= $this->endSection() ?>
