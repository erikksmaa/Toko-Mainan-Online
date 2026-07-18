<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<!-- ===== HERO TENTANG KAMI ===== -->
<div class="on-page-header" style="padding:60px 0 50px;">
    <div class="container text-center">
        <div style="width:60px;height:60px;background:var(--on-primary);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <img src="/icon.svg" alt="Omah Nini" style="width:34px;height:34px;">
        </div>
        <h1 style="font-size:2.2rem;font-weight:800;color:#fff;margin-bottom:10px;">Tentang Omah Nini</h1>
        <p style="color:rgba(255,255,255,0.78);font-size:1rem;max-width:520px;margin:0 auto;">
            Toko mainan online terpercaya yang hadir untuk menemani tumbuh kembang si kecil dengan produk berkualitas dan aman.
        </p>
    </div>
</div>

<!-- ===== STORY SECTION ===== -->
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <!-- Visual -->
            <div class="col-lg-5 fade-up">
                <div class="d-flex justify-content-center align-items-center" style="background:linear-gradient(135deg,var(--on-primary-light),#E0F2FE);border-radius:24px;padding:40px;text-align:center;position:relative;overflow:hidden;height:300px;">
                    <div style="position:absolute;top:-20px;right:-20px;width:400px;height:400px;background:rgba(22,163,74,0.08);border-radius:50%;"></div>
                    <div style="position:absolute;bottom:-30px;left:-20px;width:350px;height:350px;background:rgba(6,182,212,0.06);border-radius:50%;"></div>
                    <i class="fa-solid fa-gift" style="font-size:6rem;color:var(--on-primary);opacity:0.85;position:relative;z-index:1;"></i>
                </div>
            </div>
            <!-- Text -->
            <div class="col-lg-7 fade-up">
                <span class="badge-label" style="margin-bottom:14px;display:inline-flex;"><i class="fa-solid fa-book-open me-1"></i> Cerita Kami</span>
                <h2 style="font-size:2rem;font-weight:800;color:var(--on-dark);margin-bottom:16px;line-height:1.3;">
                    Bermula dari Cinta kepada<br>Si Kecil
                </h2>
                <p style="color:var(--on-text-muted);line-height:1.85;font-size:0.95rem;margin-bottom:14px;">
                    Omah Nini lahir dari impian sederhana: menyediakan mainan berkualitas tinggi yang aman, edukatif, dan terjangkau bagi setiap keluarga di Indonesia. Kami percaya bahwa bermain adalah cara terbaik bagi anak-anak untuk belajar, bereksplorasi, dan berkembang.
                </p>
                <p style="color:var(--on-text-muted);line-height:1.85;font-size:0.95rem;margin-bottom:24px;">
                    Dengan kurasi produk yang ketat dan standar keamanan SNI, setiap mainan yang kami jual telah melalui seleksi mendalam. Kami juga berkomitmen pada pelayanan pelanggan yang ramah, respons cepat, dan pengiriman yang terpercaya ke seluruh penjuru nusantara.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="/produk" class="btn-on-primary">
                        <i class="fa-solid fa-bag-shopping"></i> Mulai Belanja
                    </a>
                    <a href="/kontak" class="btn-on-outline">
                        <i class="fa-solid fa-envelope"></i> Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== NILAI KAMI ===== -->
<section class="py-5" style="background:var(--on-card);border-top:1px solid var(--on-border);border-bottom:1px solid var(--on-border);">
    <div class="container">
        <div class="section-heading fade-up">
            <span class="badge-label"><i class="fa-solid fa-medal"></i> Nilai Kami</span>
            <h2>Kenapa Pilih Omah Nini?</h2>
            <p>Ribuan orang tua telah mempercayakan keperluan mainan anak kepada kami</p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['fa-solid fa-shield-halved', 'Aman & Bersertifikat', 'Semua mainan telah melewati standar keamanan SNI dan aman untuk anak-anak segala usia.', 'var(--on-primary-light)', 'var(--on-primary)'],
                ['fa-solid fa-truck-fast', 'Pengiriman Cepat', 'Proses kirim dalam 1×24 jam dengan packing aman, terjamin sampai di tangan Anda.', 'var(--on-success-light)', 'var(--on-success)'],
                ['fa-solid fa-tag', 'Harga Terjangkau', 'Harga bersaing dengan kualitas premium dan program promo menarik setiap bulannya.', 'var(--on-warning-light)', '#D97706'],
                ['fa-solid fa-headset', 'Layanan Responsif', 'Tim support siap membantu kapan saja via WhatsApp dan email, 7 hari seminggu.', 'var(--on-purple-light)', 'var(--on-purple)'],
                ['fa-solid fa-rotate-left', 'Garansi Retur', 'Tidak puas? Produk bisa diretur dalam 3 hari setelah diterima tanpa pertanyaan.', 'var(--on-primary-light)', '#0891B2'],
                ['fa-solid fa-gift', 'Produk Edukatif', 'Kami mengkurasi mainan yang mendukung perkembangan kognitif dan motorik anak.', '#FEF9C3', '#D97706'],
            ];
            foreach ($features as $i => $feat): ?>
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:<?= $i * 0.08 ?>s;">
                <div class="on-feature-card">
                    <div class="feature-icon" style="background:<?= $feat[3] ?>;color:<?= $feat[4] ?>;">
                        <i class="<?= $feat[0] ?>"></i>
                    </div>
                    <h5><?= $feat[1] ?></h5>
                    <p><?= $feat[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== TESTIMONI PELANGGAN ===== -->
<section class="py-5" style="background:var(--on-card);border-top:1px solid var(--on-border);border-bottom:1px solid var(--on-border);" id="testimoni">
    <div class="container">
        <div class="section-heading fade-up">
            <span class="badge-label"><i class="fa-solid fa-comments"></i> Review</span>
            <h2>Apa Kata Mereka?</h2>
            <p>Pengalaman nyata dari pelanggan yang puas berbelanja di Omah Nini</p>
        </div>

        <?php if (empty($testimonials)): ?>
        <div class="text-center py-5 fade-up">
            <div style="width:72px;height:72px;background:var(--on-primary-light);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fa-solid fa-comments" style="font-size:1.8rem;color:var(--on-primary);"></i>
            </div>
            <h5 style="font-weight:700;color:var(--on-dark);margin-bottom:8px;">Belum Ada Testimoni</h5>
            <p style="color:var(--on-text-muted);font-size:0.9rem;">Jadilah yang pertama berbagi pengalaman berbelanja di Omah Nini!</p>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php
            $avatarColors = [
                'linear-gradient(135deg,#16A34A,#4ADE80)',
                'linear-gradient(135deg,#8B5CF6,#A78BFA)',
                'linear-gradient(135deg,#F59E0B,#FBBF24)',
                'linear-gradient(135deg,#06B6D4,#67E8F9)',
                'linear-gradient(135deg,#EF4444,#FCA5A5)',
                'linear-gradient(135deg,#EC4899,#F9A8D4)',
            ];
            foreach ($testimonials as $i => $testi): ?>
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay:<?= ($i % 3) * 0.1 ?>s;">
                <div class="on-testimonial-card">
                    <div class="testi-stars">
                        <?php for ($s = 0; $s < ($testi['rating'] ?? 5); $s++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                        <?php for ($s = ($testi['rating'] ?? 5); $s < 5; $s++): ?><i class="fa-regular fa-star" style="color:#E2E8F0;"></i><?php endfor; ?>
                    </div>
                    <p class="testi-text"><?= esc($testi['message']) ?></p>
                    <div class="testi-author">
                        <div class="testi-avatar" style="background:<?= $avatarColors[$i % 6] ?>;">
                            <?= strtoupper(substr($testi['name'], 0, 1)) ?>
                        </div>
                        <div class="testi-author-info">
                            <h6><?= esc($testi['name']) ?></h6>
                            <small><i class="fa-solid fa-circle-check" style="color:var(--on-success);"></i> Pelanggan Terverifikasi</small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="on-cta">
    <div class="container position-relative" style="z-index:2;">
        <h2 class="fade-up"><i class="fa-solid fa-circle-check"></i> Siap Membahagiakan Si Kecil?</h2>
        <p class="fade-up">Jelajahi ratusan koleksi mainan terlengkap dan temukan yang terbaik untuk buah hati Anda</p>
        <a href="/produk" class="btn-on-white fade-up">
            <i class="fa-solid fa-bag-shopping"></i> Mulai Belanja Sekarang
        </a>
    </div>
</section>

<?= $this->endSection() ?>
