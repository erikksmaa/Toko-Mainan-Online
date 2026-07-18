<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<!-- ===== HERO ===== -->
<div class="on-page-header" style="padding:56px 0 46px;">
    <div class="container text-center">
        <div style="width:58px;height:58px;background:var(--on-primary);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <i class="fa-solid fa-map" style="color:#fff;font-size:1.4rem;"></i>
        </div>
        <h1 style="font-size:2rem;font-weight:800;color:#fff;margin-bottom:8px;">Panduan Berbelanja</h1>
        <p style="color:rgba(255,255,255,0.78);font-size:1rem;max-width:480px;margin:0 auto;">
            6 langkah mudah untuk berbelanja di Omah Nini — dari daftar akun hingga pesanan tiba di pintu rumah Anda.
        </p>
    </div>
</div>

<!-- ===== STEPS GRID ===== -->
<section class="py-5">
    <div class="container">

        <div class="section-heading fade-up" style="margin-bottom:40px;">
            <span class="badge-label"><i class="fa-solid fa-list-ol"></i> Cara Pemesanan</span>
            <h2>Ikuti 6 Langkah Ini</h2>
            <p>Belanja di Omah Nini semudah menghitung 1–2–3</p>
        </div>

        <div class="row g-4">

            <!-- Step 1 -->
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:0s;">
                <div class="on-card guide-step-card" style="position:relative;height:100%;">
                    <div class="guide-step-num">1</div>
                    <div class="guide-step-icon" style="background:linear-gradient(135deg,#FF6B35,#FFD166);">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <h5 class="guide-step-title">Buat Akun</h5>
                    <p class="guide-step-desc">Daftar dengan email aktif. Sudah punya akun? Langsung login dari tombol di pojok kanan atas navbar.</p>
                    <a href="/auth/register" class="guide-step-link">Login / Daftar <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Step 2 – Highlighted -->
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:0.08s;">
                <div class="on-card guide-step-card guide-step-highlight" style="position:relative;height:100%;border:2px solid var(--on-primary) !important;">
                    <div class="guide-step-num" style="color:var(--on-primary);">2</div>
                    <div class="guide-step-icon" style="background:linear-gradient(135deg,var(--on-primary),#4ADE80);">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h5 class="guide-step-title">Isi Profil & Alamat</h5>
                    <p class="guide-step-desc">
                        <span style="color:var(--on-primary);font-weight:700;">Penting!</span>
                        Isi alamat pengiriman di menu Profil agar ongkir dihitung otomatis berdasarkan jarak dari toko.
                    </p>
                    <a href="/profile" class="guide-step-link" style="color:var(--on-primary);">Isi Profil Sekarang <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:0.16s;">
                <div class="on-card guide-step-card" style="position:relative;height:100%;">
                    <div class="guide-step-num">3</div>
                    <div class="guide-step-icon" style="background:linear-gradient(135deg,#06B6D4,#67E8F9);">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h5 class="guide-step-title">Pilih Produk</h5>
                    <p class="guide-step-desc">Telusuri koleksi atau gunakan pencarian di navbar. Klik produk untuk melihat detail, foto lengkap, dan spesifikasi.</p>
                    <a href="/produk" class="guide-step-link">Lihat Koleksi <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:0.24s;">
                <div class="on-card guide-step-card" style="position:relative;height:100%;">
                    <div class="guide-step-num">4</div>
                    <div class="guide-step-icon" style="background:linear-gradient(135deg,#8B5CF6,#A78BFA);">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <h5 class="guide-step-title">Tambah Keranjang</h5>
                    <p class="guide-step-desc">Pilih jumlah yang diinginkan, lalu klik <strong>"Tambah ke Keranjang"</strong> untuk melanjutkan ke proses checkout.</p>
                    <a href="/cart" class="guide-step-link">Buka Keranjang <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Step 5 – Highlighted -->
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:0.32s;">
                <div class="on-card guide-step-card guide-step-highlight" style="position:relative;height:100%;border:2px solid var(--on-primary) !important;">
                    <div class="guide-step-num" style="color:var(--on-primary);">5</div>
                    <div class="guide-step-icon" style="background:linear-gradient(135deg,#F59E0B,#FBBF24);">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <h5 class="guide-step-title">Checkout & Bayar</h5>
                    <p class="guide-step-desc">Konfirmasi alamat pengiriman, cek ongkir yang dihitung otomatis, lalu pilih metode bayar dan selesaikan pesanan.</p>
                    <a href="/checkout" class="guide-step-link" style="color:var(--on-primary);">Mulai Checkout <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Step 6 -->
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:0.40s;">
                <div class="on-card guide-step-card" style="position:relative;height:100%;">
                    <div class="guide-step-num">6</div>
                    <div class="guide-step-icon" style="background:linear-gradient(135deg,#10B981,#34D399);">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h5 class="guide-step-title">Pantau Pesanan</h5>
                    <p class="guide-step-desc">Pesanan masuk ke tim kami. Pantau status pengiriman di menu Pesanan. Konfirmasi terima setelah barang tiba di tangan Anda.</p>
                    <a href="/orders" class="guide-step-link">Cek Pesanan <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===== INFO PENGIRIMAN BANNER ===== -->
<section style="background:#1C1C1E;padding:32px 0;margin-top:8px;">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-4">
            <div>
                <p style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,0.45);margin-bottom:6px;">
                    <i class="fa-solid fa-truck me-1"></i> Info Pengiriman
                </p>
                <h4 style="color:#fff;font-weight:800;font-size:1.15rem;margin-bottom:5px;">
                    Ekspedisi sendiri • Tarif <span style="color:#4ADE80;">Rp 7.000/km</span> dari toko ke rumahmu
                </h4>
                <p style="color:rgba(255,255,255,0.45);font-size:0.82rem;margin:0;">
                    Area jangkauan: Pemalang • Batang • Tegal • Pekalongan • Brebes
                </p>
            </div>
            <a href="/profile" class="btn-on-primary" style="white-space:nowrap;padding:12px 28px;font-size:0.9rem;">
                <i class="fa-solid fa-location-dot"></i> Isi Alamat Sekarang
            </a>
        </div>
    </div>
</section>

<!-- ===== FAQ SINGKAT ===== -->
<section class="py-5" style="background:var(--on-card);border-top:1px solid var(--on-border);">
    <div class="container">
        <div class="section-heading fade-up">
            <span class="badge-label"><i class="fa-solid fa-circle-question"></i> FAQ</span>
            <h2>Pertanyaan yang Sering Ditanyakan</h2>
            <p>Temukan jawaban cepat sebelum menghubungi tim kami</p>
        </div>
        <div class="row g-3 justify-content-center">
            <?php
            $faqs = [
                ['Apakah wajib membuat akun?', 'Ya, akun diperlukan untuk proses checkout dan melacak pesanan Anda. Pendaftaran gratis dan hanya butuh 1 menit.'],
                ['Bagaimana cara menghitung ongkir?', 'Ongkir dihitung otomatis berdasarkan jarak dari toko kami ke alamat pengiriman Anda. Pastikan alamat profil sudah diisi agar ongkir akurat.'],
                ['Metode pembayaran apa yang tersedia?', 'Kami menerima Transfer Bank (BCA, Mandiri, BRI) dan COD (Cash on Delivery) untuk area pengiriman tertentu.'],
                ['Berapa lama pesanan diproses?', 'Pesanan diproses dalam 1×24 jam setelah pembayaran dikonfirmasi. Estimasi pengiriman 1–3 hari kerja sesuai jarak.'],
                ['Bisakah saya membatalkan pesanan?', 'Pembatalan bisa dilakukan selama pesanan masih berstatus "Menunggu Pembayaran". Hubungi kami jika mengalami kendala.'],
                ['Bagaimana jika produk rusak saat diterima?', 'Produk bisa diretur dalam 3 hari setelah diterima jika ada kerusakan. Hubungi kami via WhatsApp dengan foto produk.'],
            ];
            foreach ($faqs as $i => $faq): ?>
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:<?= ($i % 3) * 0.08 ?>s;">
                <div class="on-card" style="padding:22px;height:100%;">
                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <div style="width:32px;height:32px;background:var(--on-primary-light);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
                            <i class="fa-solid fa-circle-question" style="color:var(--on-primary);font-size:0.9rem;"></i>
                        </div>
                        <div>
                            <h6 style="font-weight:700;font-size:0.9rem;color:var(--on-dark);margin-bottom:7px;"><?= $faq[0] ?></h6>
                            <p style="font-size:0.83rem;color:var(--on-text-muted);margin:0;line-height:1.65;"><?= $faq[1] ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5 fade-up">
            <p style="color:var(--on-text-muted);font-size:0.9rem;margin-bottom:16px;">Masih punya pertanyaan lain?</p>
            <a href="/kontak" class="btn-on-primary">
                <i class="fa-solid fa-headset"></i> Hubungi Tim Kami
            </a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
    /* ── Guide Step Cards ── */
    .guide-step-card {
        padding: 28px 24px 22px;
        transition: transform 0.25s, box-shadow 0.25s;
    }
    .guide-step-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.10);
    }
    .guide-step-num {
        position: absolute;
        top: 18px;
        right: 22px;
        font-size: 2.8rem;
        font-weight: 900;
        color: var(--on-border);
        line-height: 1;
        user-select: none;
    }
    .guide-step-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        font-size: 1.4rem;
        color: #fff;
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
    .guide-step-title {
        font-weight: 800;
        font-size: 1rem;
        color: var(--on-dark);
        margin-bottom: 10px;
    }
    .guide-step-desc {
        font-size: 0.86rem;
        color: var(--on-text-muted);
        line-height: 1.7;
        margin-bottom: 18px;
        flex: 1;
    }
    .guide-step-link {
        font-size: 0.83rem;
        font-weight: 700;
        color: var(--on-text-muted);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s, gap 0.2s;
    }
    .guide-step-link:hover {
        color: var(--on-primary);
        gap: 10px;
    }
    .guide-step-highlight .guide-step-link {
        color: var(--on-primary);
    }
</style>
<?= $this->endSection() ?>
