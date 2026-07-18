<!-- ===== FOOTER ===== -->
<footer class="on-footer mt-auto">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <!-- Brand -->
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div
                        style="width:36px;height:36px;background:var(--on-primary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <img src="/icon.svg" alt="Omah Nini" style="width:22px;height:22px;">
                    </div>
                    <span style="font-size:1.25rem;font-weight:800;color:#fff;">Omah Nini</span>
                </div>
                <p>Toko mainan online terpercaya. Menyediakan mainan berkualitas, aman, dan edukatif untuk tumbuh
                    kembang si kecil dengan harga terjangkau.</p>
                <div class="footer-social mt-3">
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://wa.me/62895422473134" aria-label="WhatsApp"><i
                            class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>

            <!-- Menu -->
            <div class="col-6 col-lg-2">
                <h5>Navigasi</h5>
                <ul>
                    <li><a href="/"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i> Beranda</a></li>
                    <li><a href="/produk"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i> Produk</a>
                    </li>
                    <li><a href="/panduan"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i> Panduan
                            Belanja</a></li>
                    <li><a href="/testimoni"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i> Tentang
                            Kami</a></li>
                    <li><a href="/kontak"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i> Kontak</a>
                    </li>
                    <?php if (session()->get('isLoggedIn')): ?>
                        <li><a href="/orders"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i>
                                Pesanan</a></li>
                    <?php else: ?>
                        <li><a href="/auth/login"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i>
                                Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Layanan -->
            <div class="col-6 col-lg-2">
                <h5>Layanan</h5>
                <ul>
                    <li><a href="/cart"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i>
                            Keranjang</a></li>
                    <li><a href="/checkout"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i>
                            Checkout</a></li>
                    <li><a href="/orders"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i> Status
                            Pesanan</a></li>
                    <li><a href="/kontak"><i class="fa-solid fa-chevron-right" style="font-size:0.6rem;"></i>
                            Bantuan</a></li>
                </ul>
            </div>

            <!-- Kontak + Peta -->
            <div class="col-lg-4">
                <h5>Hubungi Kami</h5>
                <ul>
                    <li>
                        <a href="tel:0895422473134" class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-phone" style="color:var(--on-primary);width:14px;"></i>
                            <span>0895-4224-73134</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clock" style="color:var(--on-primary);width:14px;"></i>
                            <span>Senin – Sabtu, 08:00 – 20:00</span>
                        </a>
                    </li>

                    <!-- Google Maps -->
                    <li class="mt-3">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-map-location-dot" style="color:var(--on-primary);width:14px;"></i>
                            <span style="font-size:0.85rem;font-weight:600;color:rgba(255,255,255,0.7);">Lokasi
                                Kami</span>
                        </div>
                        <div style="border-radius:8px;overflow:hidden;border:1px solid rgba(255,255,255,0.1);">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d372.53836924789556!2d109.57004134701585!3d-6.860600589026361!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e702700100e1a9d%3A0x14e1e1e1973cd6d!2sToko%20Mainan!5e0!3m2!1sid!2sid!4v1779109499211!5m2!1sid!2sid"
                                width="100%" height="100" style="border:0;display:block;" allowfullscreen=""
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                            <span>Jl. Raya Kaliprau, Kaliprahu, Kaliprau, Kec. Ulujami, Kabupaten Pemalang, Jawa Tengah
                                52371</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="on-footer-bottom">
            <p class="mb-0">&copy; <?= date('Y') ?> <strong style="color:#fff;">Omah Nini</strong>. All rights reserved.
            </p>
        </div>
    </div>
</footer>