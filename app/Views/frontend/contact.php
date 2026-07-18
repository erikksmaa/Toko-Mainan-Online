<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<!-- ===== HERO ===== -->
<div class="on-page-header" style="padding:52px 0 40px;">
    <div class="container text-center">
        <div
            style="width:56px;height:56px;background:var(--on-primary);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <i class="fa-solid fa-headset" style="color:#fff;font-size:1.4rem;"></i>
        </div>
        <h1 style="font-size:2rem;font-weight:800;color:#fff;margin-bottom:8px;">Pusat Bantuan</h1>
        <p style="color:rgba(255,255,255,0.75);font-size:1rem;margin-bottom:0;">Tim kami siap membantu Anda setiap saat
        </p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4 g-lg-5">

            <!-- LEFT COLUMN -->
            <div class="col-lg-5">

                <!-- Contact Info Cards -->
                <div class="row g-3 mb-4">
                    <?php
                    $contacts = [
                        [
                            'icon' => 'fa-brands fa-whatsapp',
                            'color' => '#22C55E',
                            'bg' => '#F0FDF4',
                            'title' => 'WhatsApp',
                            'val' => '0895-4224-73134',
                            'sub' => 'Respon dalam 5 menit',
                            'href' => 'https://wa.me/62895422473134',
                        ],
                        [
                            'icon' => 'fa-solid fa-envelope',
                            'color' => '#6366F1',
                            'bg' => '#EEF2FF',
                            'title' => 'Email',
                            'val' => 'info@omahnini.com',
                            'sub' => 'Respon dalam 1x24 jam',
                            'href' => 'mailto:info@omahnini.com',
                        ],
                        [
                            'icon' => 'fa-solid fa-clock',
                            'color' => '#F59E0B',
                            'bg' => '#FFFBEB',
                            'title' => 'Jam Operasional',
                            'val' => 'Sen – Sab: 08.00–20.00',
                            'sub' => 'Minggu: 09.00–17.00',
                            'href' => null,
                        ],
                        [
                            'icon' => 'fa-solid fa-location-dot',
                            'color' => 'var(--on-primary)',
                            'bg' => 'var(--on-primary-light)',
                            'title' => 'Alamat',
                            'val' => 'Jl. Raya Kaliprau, Kaliprahu, Kaliprau, Kec. Ulujami, Kabupaten Pemalang',
                            'sub' => 'Jawa Tengah 52371',
                            'href' => 'https://maps.app.goo.gl/QF2dzKGCps2UveZN6',
                        ],
                    ];
                    foreach ($contacts as $c):
                        ?>
                        <div class="col-6">
                            <?php if ($c['href']): ?><a href="<?= $c['href'] ?>" target="_blank"
                                    style="text-decoration:none;"><?php endif; ?>
                                <div class="on-card"
                                    style="padding:18px;border-radius:14px;transition:transform 0.2s,box-shadow 0.2s;cursor:<?= $c['href'] ? 'pointer' : 'default' ?>;"
                                    onmouseover="<?= $c['href'] ? "this.style.transform='translateY(-3px)';this.style.boxShadow='var(--on-shadow-lg)'" : '' ?>"
                                    onmouseout="this.style.transform='';this.style.boxShadow=''">
                                    <div
                                        style="width:40px;height:40px;background:<?= $c['bg'] ?>;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:10px;">
                                        <i class="<?= $c['icon'] ?>" style="color:<?= $c['color'] ?>;font-size:1.1rem;"></i>
                                    </div>
                                    <p
                                        style="font-weight:700;font-size:0.78rem;color:var(--on-text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">
                                        <?= $c['title'] ?></p>
                                    <p style="font-weight:700;font-size:0.85rem;color:var(--on-dark);margin-bottom:2px;">
                                        <?= $c['val'] ?></p>
                                    <p style="font-size:0.76rem;color:var(--on-text-muted);margin:0;"><?= $c['sub'] ?></p>
                                </div>
                                <?php if ($c['href']): ?>
                                </a><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- FAQ Accordion -->
                <div class="on-card mb-4">
                    <div class="card-header-on"><i class="fa-solid fa-circle-question"></i> Pertanyaan Umum</div>
                    <div class="card-body-on" style="padding:0;">
                        <?php
                        $faqs = [
                            ['q' => 'Bagaimana cara melakukan pemesanan?', 'a' => 'Pilih produk yang Anda inginkan, tambahkan ke keranjang, lalu lanjutkan ke proses checkout. Isi data pengiriman dan pilih metode pembayaran.'],
                            ['q' => 'Metode pembayaran apa saja yang tersedia?', 'a' => 'Kami menerima transfer bank (BCA, Mandiri, BRI) dan pembayaran COD (Cash on Delivery) untuk wilayah tertentu.'],
                            ['q' => 'Berapa lama proses pengiriman?', 'a' => 'Pesanan diproses dalam 1x24 jam setelah pembayaran dikonfirmasi. Estimasi pengiriman 1–5 hari kerja tergantung lokasi tujuan.'],
                            ['q' => 'Apakah produk bisa diretur atau ditukar?', 'a' => 'Ya, produk bisa diretur dalam 3 hari setelah diterima jika terdapat kerusakan atau ketidaksesuaian. Hubungi tim kami via WhatsApp.'],
                            ['q' => 'Bagaimana cara melacak pesanan saya?', 'a' => 'Setelah pesanan dikirim, nomor resi akan tampil di halaman Detail Pesanan. Gunakan nomor tersebut untuk tracking di situs kurir.'],
                        ];
                        foreach ($faqs as $i => $faq):
                            ?>
                            <div class="accordion-item"
                                style="border:none;border-bottom:<?= $i < count($faqs) - 1 ? '1px solid var(--on-border)' : 'none' ?>;">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq<?= $i ?>"
                                    style="font-size:0.88rem;font-weight:700;color:var(--on-dark);background:transparent;box-shadow:none;padding:14px 18px;">
                                    <?= $faq['q'] ?>
                                </button>
                                <div id="faq<?= $i ?>" class="accordion-collapse collapse">
                                    <div
                                        style="padding:0 18px 14px;font-size:0.86rem;color:var(--on-text-muted);line-height:1.7;">
                                        <?= $faq['a'] ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Google Maps -->
                <div class="on-card" style="padding:0;overflow:hidden;">
                    <div
                        style="background:var(--on-primary-light);padding:14px 18px;border-bottom:1px solid var(--on-border);display:flex;align-items:center;gap:8px;font-weight:700;font-size:0.9rem;color:var(--on-dark);">
                        <i class="fa-solid fa-map-location-dot" style="color:var(--on-primary);"></i> Lokasi Kami
                    </div>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d372.53836924789556!2d109.57004134701585!3d-6.860600589026361!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e702700100e1a9d%3A0x14e1e1e1973cd6d!2sToko%20Mainan!5e0!3m2!1sid!2sid!4v1779109499211!5m2!1sid!2sid"
                        width="100%" height="220" style="border:0;display:block;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- RIGHT COLUMN: Contact Form -->
            <div class="col-lg-7 fade-up">
                <div class="on-card h-100">
                    <div class="card-header-on"><i class="fa-solid fa-paper-plane"></i> Kirim Pesan kepada Kami</div>
                    <div class="card-body-on">
                        <p style="color:var(--on-text-muted);font-size:0.9rem;margin-bottom:24px;">
                            Punya pertanyaan, saran, atau keluhan? Isi formulir di bawah dan kami akan merespons
                            secepatnya.
                        </p>
                        <form action="/kontak/send" method="post" id="contactForm">
                            <?= csrf_field() ?>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label-on">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-user input-icon"></i>
                                        <input type="text" name="name" id="contact_name" class="form-control-on"
                                            value="<?= old('name', session()->get('user_name') ?? '') ?>"
                                            placeholder="Nama Anda" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label-on">Email <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-envelope input-icon"></i>
                                        <input type="email" name="email" class="form-control-on"
                                            value="<?= old('email', session()->get('user_email') ?? '') ?>"
                                            placeholder="email@anda.com" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label-on">Nomor WhatsApp <small
                                            style="font-weight:400;color:var(--on-text-muted);">(opsional)</small></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-brands fa-whatsapp input-icon" style="color:#22C55E;"></i>
                                        <input type="text" name="phone" id="contact_phone" class="form-control-on"
                                            value="<?= old('phone') ?>" placeholder="08xxxxxxxxxx">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label-on">Topik Pesan <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-tag input-icon"></i>
                                        <select name="subject" id="contact_subject" class="form-control-on" style="cursor:pointer;" required>
                                            <option value="" disabled selected>Pilih topik...</option>
                                            <option value="Pertanyaan Produk" <?= old('subject') === 'Pertanyaan Produk' ? 'selected' : '' ?>>Pertanyaan Produk</option>
                                            <option value="Status Pesanan" <?= old('subject') === 'Status Pesanan' ? 'selected' : '' ?>>Status Pesanan</option>
                                            <option value="Retur & Pengembalian" <?= old('subject') === 'Retur & Pengembalian' ? 'selected' : '' ?>>Retur &amp; Pengembalian</option>
                                            <option value="Pembayaran" <?= old('subject') === 'Pembayaran' ? 'selected' : '' ?>>Pembayaran</option>
                                            <option value="Kerjasama" <?= old('subject') === 'Kerjasama' ? 'selected' : '' ?>>Kerjasama</option>
                                            <option value="Lainnya" <?= old('subject') === 'Lainnya' ? 'selected' : '' ?>>
                                                Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label-on">Pesan <span class="text-danger">*</span></label>
                                    <textarea name="message" id="contact_message" class="form-control-on" rows="6"
                                        placeholder="Tuliskan detail pesan Anda di sini..."
                                        required><?= old('message') ?></textarea>
                                </div>
                            </div>

                            <div
                                style="background:var(--on-primary-light);border:1px solid var(--on-primary-border);border-radius:var(--on-radius);padding:12px 16px;margin-top:16px;font-size:0.83rem;color:var(--on-primary);display:flex;align-items:center;gap:10px;">
                                <i class="fa-solid fa-shield-halved" style="flex-shrink:0;"></i>
                                Data Anda aman dan tidak akan dibagikan kepada pihak ketiga.
                            </div>

                            <div class="d-flex gap-3 mt-4 flex-wrap">
                                <button type="submit" class="btn-on-primary btn-lg" id="sendBtn">
                                    <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
                                </button>
                                <a href="#" id="btnWhatsApp" target="_blank" class="btn-on-outline btn-lg"
                                    style="border-color:#22C55E;color:#16A34A;background:#F0FDF4;gap:8px;">
                                    <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===== WA CTA ===== -->
<section style="background:linear-gradient(135deg,#166534 0%,#16A34A 100%);padding:48px 0;margin-top:20px;">
    <div class="container text-center" style="position:relative;z-index:2;">
        <i class="fa-brands fa-whatsapp"
            style="font-size:2.5rem;color:rgba(255,255,255,0.3);margin-bottom:12px;display:block;"></i>
        <h3 style="color:#fff;font-weight:800;font-size:1.6rem;margin-bottom:8px;">Butuh Bantuan Segera?</h3>
        <p style="color:rgba(255,255,255,0.8);font-size:0.95rem;margin-bottom:24px;">Chat langsung dengan tim kami di
            WhatsApp untuk respons tercepat</p>
        <a href="https://wa.me/62895422473134text=Halo%20Omah%20Nini%2C%20saya%20ingin%20bertanya..." target="_blank"
            class="btn-on-white" style="padding:12px 32px;font-size:1rem;">
            <i class="fa-brands fa-whatsapp"></i> Mulai Chat WhatsApp
        </a>
    </div>
</section>
  
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    const WA_NUMBER = '62895422473134';

    /* ── Bangun URL WhatsApp dari isian form ── */
    function buildWaUrl() {
        const name    = (document.getElementById('contact_name')?.value    || '').trim();
        const subject = (document.getElementById('contact_subject')?.value || '').trim();
        const message = (document.getElementById('contact_message')?.value || '').trim();

        let text = 'Halo Omah Nini';
        if (name)    text += ', saya ' + name;
        text += '.';
        if (subject) text += ' Saya ingin bertanya mengenai *' + subject + '*.';
        if (message) text += '\n\n' + message;

        return 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(text);
    }

    /* Update href setiap kali ada perubahan di form */
    function updateWaBtn() {
        const btn = document.getElementById('btnWhatsApp');
        if (btn) btn.href = buildWaUrl();
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateWaBtn(); // set awal

        ['contact_name', 'contact_subject', 'contact_message'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', updateWaBtn);
            if (el && el.tagName === 'SELECT') el.addEventListener('change', updateWaBtn);
        });

        /* Submit loader */
        document.getElementById('contactForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('sendBtn');
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
            btn.disabled = true;
        });
    });
</script>
<?= $this->endSection() ?>