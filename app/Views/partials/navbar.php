<?php $cartCount = count(session()->get('cart') ?? []); ?>

<!-- ===== TOPBAR ===== -->
<div class="on-topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="topbar-promo">
            <i class="fa-solid fa-truck-fast"></i>
            Gratis ongkir untuk pembelian di atas Rp 150.000!
        </div>
        <div class="topbar-right">
            <a href="https://wa.me/62895422473134" target="_blank">
                <i class="fa-solid fa-phone"></i> 0895-4224-73134
            </a>
        </div>
    </div>
</div>

<!-- ===== MAIN NAVBAR ===== -->
<nav class="on-navbar sticky-top" id="mainNavbar">
    <div class="container">
        <div class="navbar-main">
            <!-- Brand -->
            <a class="on-navbar-brand" href="/">
                <span class="brand-icon"><img src="/icon.svg" alt="Omah Nini" style="width:24px;height:24px;"></span>
                Omah Nini
            </a>

            <!-- Search Bar -->
            <div class="on-search-bar d-none d-lg-block">
                <form action="/produk" method="get">
                    <input type="text" name="search" placeholder="Cari mainan untuk si kecil..." value="<?= esc(request()->getGet('search') ?? '') ?>">
                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                </form>
            </div>

            <!-- Actions -->
            <div class="on-nav-actions">
                <a href="/cart" class="btn-on-cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="d-none d-lg-inline">Keranjang</span>
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-count"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>

                <?php if (session()->get('isLoggedIn')): ?>
                    <a href="/wishlist" class="btn-on-user d-none d-md-flex" title="Wishlist">
                        <i class="fa-solid fa-heart"></i>
                        <span class="d-none d-lg-inline">Wishlist</span>
                    </a>
                    <a href="/orders" class="btn-on-user d-none d-md-flex" title="Pesanan Saya">
                        <i class="fa-solid fa-box"></i>
                        <span class="d-none d-lg-inline">Pesanan</span>
                    </a>
                    <!-- Notification Bell -->
                    <div class="dropdown" id="notifDropdown">
                        <button class="btn-on-user" type="button" id="notifBell"
                            data-bs-toggle="dropdown" aria-expanded="false"
                            onclick="fetchNotifications()"
                            style="position:relative;">
                            <i class="fa-solid fa-bell"></i>
                            <span id="notifBadge" style="display:none;position:absolute;top:-4px;right:-4px;background:#EF4444;color:#fff;font-size:0.6rem;font-weight:800;border-radius:99px;padding:1px 5px;min-width:16px;text-align:center;">0</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" style="border-radius:14px;border:1px solid var(--on-border);box-shadow:var(--on-shadow-lg);padding:0;min-width:320px;max-height:420px;overflow:hidden;">
                            <div style="padding:12px 16px;border-bottom:1px solid var(--on-border);display:flex;align-items:center;justify-content:space-between;">
                                <span style="font-weight:800;font-size:0.9rem;color:var(--on-dark);"><i class="fa-solid fa-bell me-2" style="color:var(--on-primary);"></i>Notifikasi</span>
                                <button onclick="markAllRead()" style="background:none;border:none;font-size:0.74rem;color:var(--on-primary);font-weight:700;cursor:pointer;padding:0;">Tandai dibaca</button>
                            </div>
                            <div id="notifList" style="max-height:320px;overflow-y:auto;">
                                <div class="text-center py-4" style="color:var(--on-text-muted);font-size:0.84rem;">
                                    <i class="fa-solid fa-bell-slash" style="font-size:1.5rem;margin-bottom:8px;display:block;"></i>
                                    Belum ada notifikasi
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn-on-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar"><?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?></span>
                            <span class="d-none d-md-inline"><?= esc(session()->get('user_name')) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="border-radius:12px;border:1px solid var(--on-border);box-shadow:var(--on-shadow-lg);padding:8px;min-width:220px;">
                            <li class="px-2 py-2 mb-1" style="border-bottom:1px solid var(--on-border);">
                                <div style="font-size:0.78rem;color:var(--on-text-muted);">Masuk sebagai</div>
                                <div style="font-weight:700;font-size:0.9rem;color:var(--on-dark);"><?= esc(session()->get('user_name')) ?></div>
                                <div style="font-size:0.76rem;color:var(--on-text-muted);"><?= esc(session()->get('user_email')) ?></div>
                            </li>
                            <?php if (session()->get('role') === 'admin'): ?>
                                <li>
                                    <a class="dropdown-item" href="/admin/dashboard" style="border-radius:8px;padding:9px 14px;font-weight:600;font-size:0.87rem;">
                                        <i class="fa-solid fa-gauge-high me-2" style="color:var(--on-primary);"></i>Admin Panel
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item" href="/orders" style="border-radius:8px;padding:9px 14px;font-weight:600;font-size:0.87rem;">
                                    <i class="fa-solid fa-box me-2" style="color:var(--on-primary);"></i>Pesanan Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/wishlist" style="border-radius:8px;padding:9px 14px;font-weight:600;font-size:0.87rem;">
                                    <i class="fa-solid fa-heart me-2" style="color:#EF4444;"></i>Wishlist
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/profile" style="border-radius:8px;padding:9px 14px;font-weight:600;font-size:0.87rem;">
                                    <i class="fa-solid fa-user-pen me-2" style="color:var(--on-primary);"></i>Profil Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="/auth/logout"
                                   onclick="event.preventDefault(); swalLogout(this.href);"
                                   style="border-radius:8px;padding:9px 14px;font-weight:600;font-size:0.87rem;">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="/auth/login" class="btn-on-user">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span class="d-none d-md-inline">Masuk</span>
                    </a>
                    <a href="/auth/register" class="btn-on-primary btn-sm d-none d-md-flex" style="gap:6px;padding:8px 16px;">
                        <i class="fa-solid fa-user-plus"></i> Daftar
                    </a>
                <?php endif; ?>

                <!-- Mobile toggler -->
                <button class="on-navbar-toggler" id="navToggler" aria-label="Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile search -->
        <div class="on-search-bar d-lg-none" style="padding:0 0 12px;">
            <form action="/produk" method="get">
                <input type="text" name="search" placeholder="Cari mainan..." value="<?= esc(request()->getGet('search') ?? '') ?>">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
    </div>

    <!-- Nav Links Row -->
    <div class="on-nav-bottom" id="navBottom">
        <div class="container">
            <ul class="on-nav-menu">
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === '' ? 'active' : '' ?>" href="/">
                        <i class="fa-solid fa-house"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with(uri_string(), 'produk') ? 'active' : '' ?>" href="/produk">
                        <i class="fa-solid fa-box-open"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with(uri_string(), 'panduan') ? 'active' : '' ?>" href="/panduan">
                        <i class="fa-solid fa-map"></i> Panduan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with(uri_string(), 'testimoni') ? 'active' : '' ?>" href="/testimoni">
                        <i class="fa-solid fa-circle-info"></i> Tentang Kami
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with(uri_string(), 'kontak') ? 'active' : '' ?>" href="/kontak">
                        <i class="fa-solid fa-envelope"></i> Kontak
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
// Navbar toggle mobile
document.getElementById('navToggler')?.addEventListener('click', function() {
    const nb = document.getElementById('navBottom');
    nb.classList.toggle('show');
});
function swalLogout(href) {
    Swal.fire({
        title: 'Keluar dari akun?', text: 'Sesi Anda akan diakhiri.', icon: 'question',
        showCancelButton: true, confirmButtonText: 'Ya, Logout',
        confirmButtonColor: '#EF4444', cancelButtonText: 'Batal', reverseButtons: true,
    }).then(function(r) { if (r.isConfirmed) window.location.href = href; });
}

// ── Notifications ────────────────────────────────────
function fetchNotifications() {
    fetch('/notifications/fetch', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(r => r.json())
    .then(data => {
        const badge = document.getElementById('notifBadge');
        const list  = document.getElementById('notifList');
        if (!badge || !list) return;

        if (data.unread > 0) {
            badge.textContent = data.unread > 9 ? '9+' : data.unread;
            badge.style.display = 'block';
        } else {
            badge.style.display = 'none';
        }

        if (!data.items || data.items.length === 0) return;
        list.innerHTML = data.items.map(n => `
            <a href="${n.link || '#'}" style="display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-bottom:1px solid var(--on-border);text-decoration:none;background:${n.is_read == 0 ? '#F0FDF4' : '#fff'};transition:background 0.15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='${n.is_read == 0 ? '#F0FDF4' : '#fff'}';">
                <div style="width:36px;height:36px;border-radius:50%;background:var(--on-primary-light);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid ${n.type === 'success' ? 'fa-circle-check' : n.type === 'warning' ? 'fa-triangle-exclamation' : 'fa-bell'}" style="color:var(--on-primary);font-size:0.8rem;"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <p style="margin:0;font-size:0.82rem;font-weight:700;color:var(--on-dark);">${n.title}</p>
                    <p style="margin:2px 0 0;font-size:0.74rem;color:var(--on-text-muted);">${n.message || ''}</p>
                    <small style="color:var(--on-text-muted);font-size:0.7rem;">${n.created_at}</small>
                </div>
                ${n.is_read == 0 ? '<span style="width:8px;height:8px;background:#16A34A;border-radius:50%;flex-shrink:0;margin-top:4px;"></span>' : ''}
            </a>
        `).join('');
    }).catch(() => {});
}

function markAllRead() {
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: '<?= csrf_token() ?>=<?= csrf_hash() ?>'
    })
    .then(r => r.json())
    .then(() => {
        document.getElementById('notifBadge').style.display = 'none';
        document.querySelectorAll('#notifList a').forEach(a => { a.style.background = '#fff'; a.querySelector('span[style*="border-radius:50%"]')?.remove(); });
    }).catch(() => {});
}

// Auto-fetch notif on load
<?php if (session()->get('isLoggedIn')): ?>
window.addEventListener('DOMContentLoaded', () => fetchNotifications());
<?php endif; ?>
</script>
