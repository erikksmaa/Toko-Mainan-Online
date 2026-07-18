<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<?php
// ── Status config ────────────────────────────────────
$statusConfig = [
    'pending'              => ['badge'=>'#D97706','bg'=>'#FEF3C7','icon'=>'fa-clock',               'label'=>'Menunggu Pembayaran', 'tab'=>'menunggu'],
    'waiting_verification' => ['badge'=>'#0284C7','bg'=>'#E0F2FE','icon'=>'fa-hourglass-half',     'label'=>'Menunggu Verifikasi', 'tab'=>'menunggu'],
    'paid'                 => ['badge'=>'#16A34A','bg'=>'#DCFCE7','icon'=>'fa-circle-check',        'label'=>'Sudah Dibayar',       'tab'=>'diproses'],
    'cod_pending'          => ['badge'=>'#7C3AED','bg'=>'#EDE9FE','icon'=>'fa-hand-holding-dollar', 'label'=>'COD - Menunggu Kirim','tab'=>'diproses'],
    'shipped'              => ['badge'=>'#0EA5E9','bg'=>'#E0F2FE','icon'=>'fa-truck',               'label'=>'Dikirim',             'tab'=>'dikirim'],
    'completed'            => ['badge'=>'#16A34A','bg'=>'#DCFCE7','icon'=>'fa-circle-check',        'label'=>'Selesai',             'tab'=>'selesai'],
    'cancelled'            => ['badge'=>'#DC2626','bg'=>'#FEE2E2','icon'=>'fa-circle-xmark',        'label'=>'Dibatalkan',          'tab'=>'dibatalkan'],
    'rejected'             => ['badge'=>'#DC2626','bg'=>'#FEE2E2','icon'=>'fa-ban',                 'label'=>'Pembayaran Ditolak',  'tab'=>'dibatalkan'],
];

// ── Tab aktif ────────────────────────────────────────
$activeTab = request()->getGet('tab') ?? 'semua';
$search    = trim(request()->getGet('q') ?? '');

// ── Filter orders ────────────────────────────────────
$tabMap = ['menunggu'=>['pending','waiting_verification'],'diproses'=>['paid','cod_pending'],'dikirim'=>['shipped'],'selesai'=>['completed'],'dibatalkan'=>['cancelled','rejected']];
$filtered = array_filter($orders, function($o) use ($activeTab, $tabMap, $search) {
    $matchTab = ($activeTab === 'semua') || (isset($tabMap[$activeTab]) && in_array($o['status'], $tabMap[$activeTab]));
    $matchSearch = $search === '' || str_contains(strtolower($o['order_number']), strtolower($search));
    return $matchTab && $matchSearch;
});

// ── Count per tab ────────────────────────────────────
$counts = ['semua'=>count($orders),'menunggu'=>0,'diproses'=>0,'dikirim'=>0,'selesai'=>0,'dibatalkan'=>0];
foreach ($orders as $o) {
    $sc = $statusConfig[$o['status']] ?? null;
    if ($sc) $counts[$sc['tab']] = ($counts[$sc['tab']] ?? 0) + 1;
}
?>

<!-- ===== HEADER ===== -->
<div style="background:var(--on-body);border-bottom:1px solid var(--on-border);padding:24px 0 0;">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <h1 style="font-size:1.5rem;font-weight:800;color:var(--on-dark);margin:0;">
                <i class="fa-regular fa-clock" style="color:var(--on-primary);margin-right:8px;"></i> Pesanan Saya
            </h1>
            <a href="/produk" class="btn-on-outline btn-sm">
                <i class="fa-solid fa-store"></i> Kembali ke Toko
            </a>
        </div>

        <!-- Search -->
        <div style="position:relative;margin-bottom:20px;">
            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--on-text-muted);font-size:0.9rem;"></i>
            <input type="text" id="searchInput" value="<?= esc($search) ?>"
                placeholder="Cari nama produk atau kode pesanan..."
                style="width:100%;padding:12px 16px 12px 40px;border:1.5px solid var(--on-border);border-radius:12px;font-size:0.88rem;background:var(--on-card);color:var(--on-dark);outline:none;transition:border-color 0.2s;"
                onfocus="this.style.borderColor='var(--on-primary)'" onblur="this.style.borderColor='var(--on-border)'">
            <button onclick="doSearch()" style="position:absolute;right:6px;top:50%;transform:translateY(-50%);padding:8px 20px;background:var(--on-dark);color:#fff;border:none;border-radius:9px;font-size:0.84rem;font-weight:700;cursor:pointer;">Cari</button>
        </div>

        <!-- Tabs -->
        <div style="display:flex;gap:4px;overflow-x:auto;padding-bottom:0;" class="orders-tabs">
            <?php
            $tabs = ['semua'=>'Semua','menunggu'=>'Menunggu','diproses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'];
            foreach ($tabs as $key => $label):
                $isActive = $activeTab === $key;
                $cnt = $counts[$key] ?? 0;
            ?>
            <a href="/orders?tab=<?= $key ?><?= $search ? '&q='.urlencode($search) : '' ?>"
               style="padding:10px 18px;white-space:nowrap;border-bottom:2.5px solid <?= $isActive ? 'var(--on-primary)' : 'transparent' ?>;font-size:0.85rem;font-weight:<?= $isActive ? '800' : '600' ?>;color:<?= $isActive ? 'var(--on-primary)' : 'var(--on-text-muted)' ?>;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:color 0.2s;">
                <?= $label ?>
                <?php if ($cnt > 0): ?>
                <span style="background:<?= $isActive ? 'var(--on-primary)' : '#E2E8F0' ?>;color:<?= $isActive ? '#fff' : 'var(--on-text-muted)' ?>;border-radius:20px;padding:1px 8px;font-size:0.72rem;font-weight:700;"><?= $cnt ?></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ===== ORDERS LIST ===== -->
<section style="padding:28px 0 48px;">
    <div class="container">

        <?php if (empty($filtered)): ?>
        <div class="text-center py-5">
            <div style="width:80px;height:80px;background:var(--on-primary-light);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fa-solid fa-box-open" style="font-size:2rem;color:var(--on-primary);"></i>
            </div>
            <h5 style="font-weight:700;color:var(--on-dark);margin-bottom:8px;">Tidak Ada Pesanan</h5>
            <p style="color:var(--on-text-muted);font-size:0.9rem;margin-bottom:20px;">
                <?= $activeTab !== 'semua' ? 'Tidak ada pesanan dengan status ini.' : 'Yuk mulai belanja!' ?>
            </p>
            <a href="/produk" class="btn-on-primary"><i class="fa-solid fa-bag-shopping"></i> Belanja Sekarang</a>
        </div>

        <?php else: ?>
        <div class="d-flex flex-column gap-4">
        <?php foreach ($filtered as $order):
            $status = $order['status'];
            $sc = $statusConfig[$status] ?? ['badge'=>'#64748B','bg'=>'#F1F5F9','icon'=>'fa-circle-question','label'=>ucfirst($status),'tab'=>'semua'];
            $payMethod = $order['payment_method'] === 'cod' ? 'COD' : 'Transfer Bank';
            $payChannel = strtoupper($order['payment_channel'] ?? '');

            // ── Tracking steps ──────────────────────────────
            $steps = [
                ['label'=>'Pesanan Dibuat',       'done'=>true,                                                                    'date'=>$order['created_at']],
                ['label'=>'Pembayaran Diterima',  'done'=>in_array($status,['paid','cod_pending','shipped','completed']),          'date'=>$order['paid_at'] ?? null],
                ['label'=>'Menunggu Diproses',    'done'=>in_array($status,['shipped','completed']),                               'date'=>null],
                ['label'=>'Dikirim',              'done'=>in_array($status,['shipped','completed']),                               'date'=>$order['shipped_at'] ?? null],
                ['label'=>'Selesai',              'done'=>($status === 'completed'),                                               'date'=>$order['completed_at'] ?? null],
            ];
            if ($status === 'cancelled' || $status === 'rejected') {
                $steps = [
                    ['label'=>'Pesanan Dibuat', 'done'=>true, 'date'=>$order['created_at']],
                    ['label'=>$sc['label'],     'done'=>true, 'date'=>$order['cancelled_at'] ?? null],
                ];
            }
            $currentStep = array_reduce($steps, fn($c, $s) => $s['done'] ? $c+1 : $c, 0);
        ?>

        <div class="on-card" style="overflow:hidden;">
            <!-- Card Header -->
            <div style="padding:14px 20px;background:var(--on-body);border-bottom:1px solid var(--on-border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:var(--on-primary);border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <img src="/icon.svg" alt="Omah Nini" style="width:20px;height:20px;">
                    </div>
                    <span style="font-weight:800;font-size:0.92rem;color:var(--on-dark);">Omah Nini</span>
                </div>
                <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:8px;font-size:0.78rem;font-weight:700;background:<?= $sc['bg'] ?>;color:<?= $sc['badge'] ?>;">
                    <i class="fa-solid <?= $sc['icon'] ?>"></i> <?= $sc['label'] ?>
                </span>
            </div>

            <!-- Order Info -->
            <div style="padding:16px 20px;border-bottom:1px solid var(--on-border);">
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                    <p style="font-weight:800;font-size:0.88rem;color:var(--on-dark);margin:0;">Kode: <?= esc($order['order_number']) ?></p>
                </div>
                <p style="font-size:0.78rem;color:var(--on-text-muted);margin:0;display:flex;align-items:center;gap:5px;">
                    <i class="fa-regular fa-calendar"></i>
                    <?= date('d M Y, H:i', strtotime($order['created_at'])) ?> WIB
                </p>
            </div>

            <!-- Items placeholder row (summary) -->
            <div style="padding:14px 20px;border-bottom:1px solid var(--on-border);">
                <div style="display:flex;align-items:flex-start;gap:14px;">
                    <div style="width:54px;height:54px;background:var(--on-primary-light);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-box-open" style="color:var(--on-primary);font-size:1.3rem;"></i>
                    </div>
                    <div style="flex:1;">
                        <p style="font-weight:700;font-size:0.9rem;color:var(--on-dark);margin:0 0 4px;">
                            <?= $order['items_count'] ?? '—' ?> item pesanan
                        </p>
                        <p style="font-size:0.8rem;color:var(--on-text-muted);margin:0;">
                            <i class="fa-regular fa-credit-card me-1"></i> <?= $payMethod ?> <?= $payChannel ? "($payChannel)" : '' ?>
                        </p>
                        <?php if (!empty($order['tracking_number'])): ?>
                        <p style="font-size:0.78rem;color:var(--on-primary);font-weight:700;margin:4px 0 0;">
                            <i class="fa-solid fa-barcode me-1"></i> Resi: <?= esc($order['tracking_number']) ?>
                        </p>
                        <?php endif; ?>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <p style="font-size:0.72rem;font-weight:700;color:var(--on-text-muted);text-transform:uppercase;margin-bottom:2px;">Total (<?= $order['items_count'] ?? '?' ?> Produk)</p>
                        <p style="font-weight:900;color:var(--on-primary);font-size:1.05rem;margin:0;">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>

            <!-- Tracking Timeline (inline) -->
            <div style="padding:14px 20px;border-bottom:1px solid var(--on-border);background:var(--on-body);">
                <p style="font-size:0.72rem;font-weight:800;color:var(--on-text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <i class="fa-solid fa-route"></i> LACAK PESANAN
                </p>
                <div style="display:flex;flex-direction:column;gap:0;">
                <?php foreach ($steps as $si => $step):
                    $isDone    = $step['done'];
                    $isCurrent = ($si === $currentStep - 1) && !($si === count($steps) - 1 && $isDone);
                    $isLast    = $si === count($steps) - 1;
                ?>
                    <div style="display:flex;align-items:flex-start;gap:12px;<?= !$isLast ? 'padding-bottom:8px;' : '' ?>">
                        <!-- Dot + line -->
                        <div style="display:flex;flex-direction:column;align-items:center;flex-shrink:0;">
                            <div style="width:14px;height:14px;border-radius:50%;background:<?= $isDone ? ($isCurrent ? 'var(--on-dark)' : 'var(--on-primary)') : 'var(--on-border)' ?>;border:2px solid <?= $isDone ? ($isCurrent ? 'var(--on-dark)' : 'var(--on-primary)') : 'var(--on-border)' ?>;flex-shrink:0;"></div>
                            <?php if (!$isLast): ?>
                            <div style="width:2px;height:20px;background:<?= $isDone ? 'var(--on-primary)' : 'var(--on-border)' ?>;margin-top:2px;opacity:<?= $isDone ? '0.5' : '0.3' ?>;"></div>
                            <?php endif; ?>
                        </div>
                        <!-- Label -->
                        <div style="padding-bottom:<?= !$isLast ? '0' : '0' ?>;">
                            <p style="font-size:0.83rem;font-weight:<?= $isCurrent ? '800' : '600' ?>;color:<?= $isCurrent ? 'var(--on-primary)' : ($isDone ? 'var(--on-dark)' : 'var(--on-text-muted)') ?>;margin:0 0 1px;"><?= $step['label'] ?></p>
                            <p style="font-size:0.75rem;color:var(--on-text-muted);margin:0;">
                                <?= $step['date'] ? date('d M Y, H:i', strtotime($step['date'])) : '—' ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="padding:14px 20px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:flex-end;">
                <!-- Chat WA -->
                <a href="https://wa.me/62895422473134?text=Halo+Omah+Nini,+saya+ingin+menanyakan+pesanan+<?= urlencode($order['order_number']) ?>"
                   target="_blank"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border:1.5px solid var(--on-border);border-radius:10px;font-size:0.83rem;font-weight:700;color:var(--on-dark);text-decoration:none;background:var(--on-card);transition:border-color 0.2s;"
                   onmouseover="this.style.borderColor='#22C55E'" onmouseout="this.style.borderColor='var(--on-border)'">
                    <i class="fa-brands fa-whatsapp" style="color:#22C55E;"></i> Chat
                </a>

                <?php if (in_array($status, ['pending','waiting_verification','rejected']) && $order['payment_method'] !== 'cod'): ?>
                <a href="/orders/upload/<?= $order['id'] ?>"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border:none;border-radius:10px;font-size:0.83rem;font-weight:700;color:#fff;background:var(--on-dark);text-decoration:none;transition:opacity 0.2s;"
                   onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                    <i class="fa-solid fa-image"></i> <?= $status === 'rejected' ? 'Upload Ulang' : 'Lihat Bukti Bayar' ?>
                </a>
                <?php endif; ?>

                <?php if (in_array($status, ['pending','waiting_verification','cod_pending','rejected'])): ?>
                <a href="/orders/cancel/<?= $order['id'] ?>"
                   onclick="event.preventDefault(); swalCancel(this.href);"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border:1.5px solid #EF4444;border-radius:10px;font-size:0.83rem;font-weight:700;color:#DC2626;background:#FFF;text-decoration:none;transition:background 0.2s;"
                   onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FFF'">
                    <i class="fa-solid fa-circle-xmark"></i> Batalkan
                </a>
                <?php endif; ?>

                <?php if ($status === 'shipped'): ?>
                <a href="/orders/complete/<?= $order['id'] ?>"
                   onclick="event.preventDefault(); swalComplete(this.href);"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border:none;border-radius:10px;font-size:0.83rem;font-weight:700;color:#fff;background:var(--on-primary);text-decoration:none;">
                    <i class="fa-solid fa-circle-check"></i> Konfirmasi Terima
                </a>
                <?php endif; ?>

                <a href="/orders/<?= $order['id'] ?>"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border:1.5px solid var(--on-border);border-radius:10px;font-size:0.83rem;font-weight:700;color:var(--on-dark);text-decoration:none;background:var(--on-card);">
                    <i class="fa-solid fa-file-lines"></i> Detail
                </a>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function doSearch() {
    const q = document.getElementById('searchInput').value.trim();
    const tab = new URLSearchParams(window.location.search).get('tab') || 'semua';
    window.location.href = '/orders?tab=' + tab + (q ? '&q=' + encodeURIComponent(q) : '');
}
document.getElementById('searchInput')?.addEventListener('keydown', e => { if (e.key === 'Enter') doSearch(); });

function swalCancel(href) {
    Swal.fire({
        icon: 'warning', title: 'Batalkan Pesanan?',
        text: 'Pesanan yang dibatalkan tidak dapat dikembalikan.',
        showCancelButton: true, confirmButtonText: 'Ya, Batalkan',
        confirmButtonColor: '#EF4444', cancelButtonText: 'Tidak',
    }).then(r => { if (r.isConfirmed) window.location.href = href; });
}
function swalComplete(href) {
    Swal.fire({
        icon: 'question', title: 'Konfirmasi Terima Barang?',
        text: 'Pastikan barang sudah kamu terima dengan kondisi baik.',
        showCancelButton: true, confirmButtonText: 'Ya, Sudah Terima',
        confirmButtonColor: '#16A34A', cancelButtonText: 'Belum',
    }).then(r => { if (r.isConfirmed) window.location.href = href; });
}
</script>
<style>
.orders-tabs { scrollbar-width: none; }
.orders-tabs::-webkit-scrollbar { display: none; }
</style>
<?= $this->endSection() ?>
