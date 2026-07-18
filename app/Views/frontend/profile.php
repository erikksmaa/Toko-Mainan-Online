<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<div class="on-page-header" style="padding:40px 0 30px;">
    <div class="container">
        <a href="/" style="color:rgba(255,255,255,0.7);text-decoration:none;font-size:0.85rem;display:inline-flex;align-items:center;gap:6px;margin-bottom:12px;">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Toko
        </a>
        <h1 style="font-size:1.8rem;font-weight:800;color:#fff;margin-bottom:4px;">Profil & Pengaturan</h1>
        <p style="color:rgba(255,255,255,0.65);font-size:0.88rem;margin:0;">Kelola data diri dan alamat pengiriman default</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- SIDEBAR -->
            <div class="col-lg-3">
                <div class="on-card text-center p-4 mb-3">
                    <div style="width:76px;height:76px;background:linear-gradient(135deg,var(--on-primary),#60A5FA);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.9rem;font-weight:800;color:#fff;">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <h5 style="font-weight:800;margin-bottom:3px;"><?= esc($user['name']) ?></h5>
                    <p style="color:var(--on-text-muted);font-size:0.82rem;margin-bottom:12px;"><?= esc($user['email']) ?></p>
                    <?php if (!empty($user['lat']) && !empty($user['lng'])): ?>
                    <span style="display:inline-flex;align-items:center;gap:5px;background:#DCFCE7;color:#16A34A;padding:4px 12px;border-radius:8px;font-size:0.75rem;font-weight:700;">
                        <i class="fa-solid fa-location-dot"></i> Lokasi Tersimpan
                    </span>
                    <?php else: ?>
                    <span style="display:inline-flex;align-items:center;gap:5px;background:#FEF3C7;color:#D97706;padding:4px 12px;border-radius:8px;font-size:0.75rem;font-weight:700;">
                        <i class="fa-solid fa-triangle-exclamation"></i> Lokasi Belum Diisi
                    </span>
                    <?php endif; ?>
                    <hr style="margin:16px 0;">
                    <a href="/orders" class="btn-on-outline btn-sm w-100 mb-2"><i class="fa-solid fa-box"></i> Pesanan Saya</a>
                    <a href="/auth/logout" class="btn-on-ghost btn-sm w-100" onclick="event.preventDefault();swalLogout(this.href);">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </div>
            </div>

            <!-- MAIN -->
            <div class="col-lg-9">

                <!-- WARNING BANNER -->
                <div style="background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:16px;padding:20px 24px;margin-bottom:24px;">
                    <div style="display:flex;align-items:flex-start;gap:14px;">
                        <i class="fa-solid fa-triangle-exclamation" style="color:#D97706;font-size:1.5rem;flex-shrink:0;margin-top:2px;"></i>
                        <div style="flex:1;">
                            <p style="font-weight:800;color:#92400E;margin-bottom:6px;font-size:0.95rem;">Pastikan Alamat Pengiriman Benar & Akurat</p>
                            <p style="font-size:0.84rem;color:#92400E;margin-bottom:14px;">Alamat yang kamu simpan di sini akan <strong>digunakan otomatis saat checkout</strong>. Ongkos kirim dihitung berdasarkan jarak dari toko ke titik yang kamu pilih di peta.</p>
                            <div class="row g-2">
                                <?php foreach([
                                    'Klik titik di peta seakurat mungkin',
                                    'Seret marker tepat ke depan rumah/gedung',
                                    'Isi Alamat Lengkap dengan detail (No. rumah, RT/RW)',
                                    'Pastikan Kota & Kode Pos sudah benar',
                                ] as $tip): ?>
                                <div class="col-sm-6">
                                    <div style="display:flex;align-items:center;gap:8px;font-size:0.82rem;color:#92400E;">
                                        <i class="fa-solid fa-square-check" style="color:#16A34A;font-size:1rem;"></i> <?= $tip ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-top:16px;padding-top:14px;border-top:1px solid #FDE68A;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                                <?php if (!empty($user['lat']) && !empty($user['lng'])): ?>
                                <span style="display:inline-flex;align-items:center;gap:6px;font-size:0.82rem;font-weight:700;color:#16A34A;">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Titik pengiriman sudah diset (<?= round($user['lat'],4) ?>, <?= round($user['lng'],4) ?>)
                                </span>
                                <?php else: ?>
                                <span style="display:inline-flex;align-items:center;gap:6px;background:#FEE2E2;color:#DC2626;padding:5px 12px;border-radius:8px;font-size:0.82rem;font-weight:700;">
                                    <i class="fa-solid fa-circle-exclamation"></i> Belum ada titik pengiriman
                                </span>
                                <span style="font-size:0.82rem;color:#92400E;font-weight:600;">Wajib diisi sebelum checkout</span>
                                <?php endif; ?>
                                <button type="button" onclick="openMapModal()" class="btn-on-primary" style="padding:9px 20px;font-size:0.85rem;">
                                    <i class="fa-solid fa-map-location-dot"></i> Tandai Lokasi di Peta
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FORM PROFIL -->
                <div class="on-card mb-4">
                    <div class="card-header-on"><i class="fa-solid fa-user-pen"></i> Informasi Profil</div>
                    <div class="card-body-on">
                        <form action="/profile/update" method="post" id="profileForm">
                            <?= csrf_field() ?>
                            <!-- Hidden lat/lng -->
                            <input type="hidden" name="lat" id="formLat" value="<?= esc($user['lat'] ?? '') ?>">
                            <input type="hidden" name="lng" id="formLng" value="<?= esc($user['lng'] ?? '') ?>">

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label-on">NAMA LENGKAP</label>
                                    <input type="text" name="name" class="form-control-on" value="<?= esc($user['name']) ?>" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label-on">EMAIL</label>
                                    <input type="email" class="form-control-on" value="<?= esc($user['email']) ?>" disabled style="background:var(--on-body);color:var(--on-text-muted);">
                                    <small style="color:var(--on-text-muted);font-size:0.75rem;">Email tidak dapat diubah</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label-on">NO. HP / WHATSAPP</label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-brands fa-whatsapp input-icon" style="color:#22C55E;"></i>
                                        <input type="text" name="phone" class="form-control-on" value="<?= esc($user['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                                        <div style="width:36px;height:36px;background:var(--on-primary-light);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="fa-solid fa-location-dot" style="color:var(--on-primary);"></i>
                                        </div>
                                        <div>
                                            <p style="font-weight:700;font-size:0.85rem;color:var(--on-dark);margin:0;">Alamat Pengantaran Default</p>
                                            <small style="color:var(--on-text-muted);">Otomatis terisi saat checkout — tetap bisa diganti</small>
                                        </div>
                                    </div>
                                    <?php if (empty($user['lat'])): ?>
                                    <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;padding:11px 14px;font-size:0.83rem;color:#1D4ED8;margin-bottom:10px;">
                                        <i class="fa-solid fa-location-crosshairs me-1"></i>
                                        Klik peta atau gunakan <strong>"Lokasi Saya"</strong> untuk menentukan titik pengantaran. Alamat akan terisi otomatis.
                                    </div>
                                    <?php endif; ?>
                                    <textarea name="address" id="addressField" class="form-control-on" rows="2"
                                        placeholder="Alamat lengkap Anda..."><?= esc($user['address'] ?? '') ?></textarea>
                                    <button type="button" onclick="openMapModal()" style="margin-top:8px;display:inline-flex;align-items:center;gap:7px;padding:9px 18px;background:#0F172A;color:#fff;border:none;border-radius:10px;font-size:0.84rem;font-weight:700;cursor:pointer;transition:opacity 0.2s;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                                        <i class="fa-solid fa-map-pin"></i> Lokasi Saya
                                    </button>
                                </div>
                            </div>
                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn-on-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- UBAH PASSWORD -->
                <div class="on-card">
                    <div class="card-header-on"><i class="fa-solid fa-lock"></i> Ubah Password</div>
                    <div class="card-body-on">
                        <form action="/profile/update-password" method="post">
                            <?= csrf_field() ?>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label-on">Password Lama <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-lock input-icon"></i>
                                        <input type="password" name="old_password" class="form-control-on" placeholder="Masukkan password lama" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label-on">Password Baru <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-key input-icon"></i>
                                        <input type="password" name="new_password" id="new_password" class="form-control-on" placeholder="Min. 6 karakter" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label-on">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                    <div class="input-icon-wrap">
                                        <i class="fa-solid fa-key input-icon"></i>
                                        <input type="password" name="confirm_password" id="conf_password" class="form-control-on" placeholder="Ulangi password baru" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn-on-secondary"><i class="fa-solid fa-shield-halved"></i> Perbarui Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== MAP MODAL ===== -->
<div id="mapModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:20px;width:90%;max-width:680px;max-height:90vh;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 24px 64px rgba(0,0,0,0.25);">
        <!-- Header -->
        <div style="padding:18px 22px;border-bottom:1px solid #E2E8F0;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <p style="font-weight:800;font-size:1rem;color:#0F172A;margin:0;">Tandai Titik Pengiriman</p>
                <p style="font-size:0.78rem;color:#94A3B8;margin:0;">Seret/klik marker untuk menentukan lokasi rumah Anda</p>
            </div>
            <button onclick="closeMapModal()" style="background:#F1F5F9;border:none;border-radius:9px;width:34px;height:34px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:1rem;">✕</button>
        </div>
        <!-- Map -->
        <div id="leafletMap" style="flex:1;min-height:340px;"></div>
        <!-- Address preview -->
        <div style="padding:12px 22px;border-top:1px solid #E2E8F0;background:#F8FAFC;">
            <p style="font-size:0.75rem;font-weight:700;color:#64748B;text-transform:uppercase;margin-bottom:4px;">Alamat terdeteksi:</p>
            <p id="mapAddressPreview" style="font-size:0.85rem;color:#0F172A;margin:0;min-height:18px;">—</p>
        </div>
        <!-- Footer buttons -->
        <div style="padding:14px 22px;border-top:1px solid #E2E8F0;display:flex;gap:10px;justify-content:flex-end;">
            <button onclick="useMyLocation()" style="padding:9px 18px;background:#F1F5F9;border:none;border-radius:10px;font-size:0.84rem;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;">
                <i class="fa-solid fa-crosshairs"></i> Lokasi Saya
            </button>
            <button onclick="saveMapLocation()" style="padding:9px 20px;background:#0F172A;color:#fff;border:none;border-radius:10px;font-size:0.84rem;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Lokasi
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<!-- Leaflet CSS + JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ── State ────────────────────────────────────────────
let map = null, marker = null;
let pickedLat = <?= !empty($user['lat']) ? (float)$user['lat'] : 'null' ?>;
let pickedLng = <?= !empty($user['lng']) ? (float)$user['lng'] : 'null' ?>;

// Koordinat toko Omah Nini
const STORE_LAT = -6.8606, STORE_LNG = 109.5700;

// ── Map Modal ────────────────────────────────────────
function openMapModal() {
    const modal = document.getElementById('mapModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    setTimeout(() => {
        if (!map) {
            const initLat = pickedLat || STORE_LAT;
            const initLng = pickedLng || STORE_LNG;

            map = L.map('leafletMap').setView([initLat, initLng], pickedLat ? 16 : 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);

            if (pickedLat) {
                marker = L.marker([pickedLat, pickedLng], { draggable: true }).addTo(map);
                marker.on('dragend', onMarkerMove);
                reverseGeocode(pickedLat, pickedLng);
            }

            map.on('click', function(e) {
                const { lat, lng } = e.latlng;
                if (marker) marker.setLatLng([lat, lng]);
                else {
                    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                    marker.on('dragend', onMarkerMove);
                }
                pickedLat = lat; pickedLng = lng;
                reverseGeocode(lat, lng);
            });
        } else {
            map.invalidateSize();
        }
    }, 200);
}

function closeMapModal() {
    document.getElementById('mapModal').style.display = 'none';
    document.body.style.overflow = '';
}

function onMarkerMove(e) {
    const { lat, lng } = e.target.getLatLng();
    pickedLat = lat; pickedLng = lng;
    reverseGeocode(lat, lng);
}

function reverseGeocode(lat, lng) {
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
        .then(r => r.json())
        .then(d => {
            const addr = d.display_name || `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            document.getElementById('mapAddressPreview').textContent = addr;
        })
        .catch(() => {
            document.getElementById('mapAddressPreview').textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        });
}

function useMyLocation() {
    if (!navigator.geolocation) return alert('Browser tidak mendukung geolokasi.');
    navigator.geolocation.getCurrentPosition(pos => {
        const { latitude: lat, longitude: lng } = pos.coords;
        map.setView([lat, lng], 17);
        if (marker) marker.setLatLng([lat, lng]);
        else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', onMarkerMove);
        }
        pickedLat = lat; pickedLng = lng;
        reverseGeocode(lat, lng);
    }, () => alert('Gagal mendapatkan lokasi. Izinkan akses lokasi di browser.'));
}

function saveMapLocation() {
    if (!pickedLat || !pickedLng) {
        Swal.fire({ icon: 'warning', title: 'Pilih lokasi dulu', text: 'Klik titik di peta untuk memilih lokasi pengiriman.', confirmButtonColor: '#16A34A' });
        return;
    }
    const address = document.getElementById('mapAddressPreview').textContent;

    // Update hidden fields & textarea
    document.getElementById('formLat').value = pickedLat;
    document.getElementById('formLng').value = pickedLng;
    document.getElementById('addressField').value = address !== '—' ? address : '';

    // AJAX save
    const fd = new FormData();
    fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    fd.append('lat', pickedLat);
    fd.append('lng', pickedLng);
    fd.append('address', address);

    fetch('/profile/save-location', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(d => {
            closeMapModal();
            SwalToast.fire({ icon: d.ok ? 'success' : 'error', title: d.msg });
            if (d.ok) setTimeout(() => location.reload(), 1500);
        });
}

// ── Password confirm check ───────────────────────────
document.getElementById('conf_password')?.addEventListener('input', function () {
    const match = this.value === document.getElementById('new_password').value;
    this.style.borderColor = this.value ? (match ? '#10B981' : '#EF4444') : '';
});

function swalLogout(href) {
    Swal.fire({
        title: 'Keluar dari akun?', text: 'Sesi Anda akan diakhiri.', icon: 'question',
        showCancelButton: true, confirmButtonText: 'Ya, Logout', confirmButtonColor: '#EF4444',
        cancelButtonText: 'Batal', reverseButtons: true,
    }).then(r => { if (r.isConfirmed) window.location.href = href; });
}
</script>
<?= $this->endSection() ?>
