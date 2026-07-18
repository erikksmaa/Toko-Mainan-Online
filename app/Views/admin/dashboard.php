<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<!-- ===== STATS ROW (Clickable Cards) ===== -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <a href="/admin/products" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Total Produk</p>
                        <h3 class="stat-value"><?= $totalProducts ?></h3>
                        <span class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> Aktif</span>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #2563EB, #3B82F6);">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="/admin/orders" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Total Pesanan</p>
                        <h3 class="stat-value"><?= $totalOrders ?></h3>
                        <span class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> Semua status</span>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #7C3AED, #A78BFA);">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="/admin/customers" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Total Pelanggan</p>
                        <h3 class="stat-value"><?= $totalCustomers ?></h3>
                        <span class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> Terdaftar</span>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #059669, #34D399);">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label mb-1">Total Pendapatan</p>
                    <h3 class="stat-value" style="font-size:1.25rem;">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></h3>
                    <span class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> Order selesai</span>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #D97706, #FBBF24);">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== ORDER STATUS QUICK STATS ===== -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="chart-card">
            <div class="chart-card-header">
                <h6><i class="fa-solid fa-chart-column"></i> Status Pesanan</h6>
            </div>
            <div class="row g-3">
                <div class="col-4">
                    <div style="background:#FEF3C7;border-radius:10px;padding:14px 16px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fa-solid fa-clock" style="color:#D97706;font-size:0.9rem;"></i>
                            <span style="font-size:0.72rem;font-weight:600;color:#D97706;">Menunggu</span>
                        </div>
                        <h4 style="font-weight:700;color:#92400E;margin:0;font-size:1.5rem;"><?= $pendingOrders ?></h4>
                    </div>
                </div>
                <div class="col-4">
                    <div style="background:#DBEAFE;border-radius:10px;padding:14px 16px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fa-solid fa-magnifying-glass" style="color:#2563EB;font-size:0.9rem;"></i>
                            <span style="font-size:0.72rem;font-weight:600;color:#2563EB;">Verifikasi</span>
                        </div>
                        <h4 style="font-weight:700;color:#1E40AF;margin:0;font-size:1.5rem;"><?= $waitingOrders ?? 0 ?></h4>
                    </div>
                </div>
                <div class="col-4">
                    <div style="background:#D1FAE5;border-radius:10px;padding:14px 16px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fa-solid fa-credit-card" style="color:#059669;font-size:0.9rem;"></i>
                            <span style="font-size:0.72rem;font-weight:600;color:#059669;">Dibayar</span>
                        </div>
                        <h4 style="font-weight:700;color:#065F46;margin:0;font-size:1.5rem;"><?= $paidOrders ?></h4>
                    </div>
                </div>
                <div class="col-4">
                    <div style="background:#E0E7FF;border-radius:10px;padding:14px 16px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fa-solid fa-truck" style="color:#4F46E5;font-size:0.9rem;"></i>
                            <span style="font-size:0.72rem;font-weight:600;color:#4F46E5;">Dikirim</span>
                        </div>
                        <h4 style="font-weight:700;color:#3730A3;margin:0;font-size:1.5rem;"><?= $shippedOrders ?? 0 ?></h4>
                    </div>
                </div>
                <div class="col-4">
                    <div style="background:#CFFAFE;border-radius:10px;padding:14px 16px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fa-solid fa-circle-check" style="color:#0891B2;font-size:0.9rem;"></i>
                            <span style="font-size:0.72rem;font-weight:600;color:#0891B2;">Selesai</span>
                        </div>
                        <h4 style="font-weight:700;color:#164E63;margin:0;font-size:1.5rem;"><?= $completedOrders ?? 0 ?></h4>
                    </div>
                </div>
                <div class="col-4">
                    <div style="background:#FEE2E2;border-radius:10px;padding:14px 16px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fa-solid fa-ban" style="color:#DC2626;font-size:0.9rem;"></i>
                            <span style="font-size:0.72rem;font-weight:600;color:#DC2626;">Dibatalkan</span>
                        </div>
                        <h4 style="font-weight:700;color:#991B1B;margin:0;font-size:1.5rem;"><?= $cancelledOrders ?? 0 ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="col-md-6">
        <div class="chart-card h-100">
            <div class="chart-card-header">
                <h6><i class="fa-solid fa-bolt"></i> Aksi Cepat</h6>
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <a href="/admin/products/create" class="d-flex align-items-center gap-2 p-3 text-decoration-none" style="background:var(--body-bg);border-radius:10px;border:1.5px solid var(--border);transition:all 0.2s;" onmouseover="this.style.borderColor='#2563EB';this.style.background='#EFF6FF'" onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--body-bg)'">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#2563EB,#3B82F6);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-plus" style="color:#fff;font-size:0.85rem;"></i>
                        </div>
                        <span style="font-size:0.82rem;font-weight:600;color:var(--dark);">Tambah Produk</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="/admin/orders" class="d-flex align-items-center gap-2 p-3 text-decoration-none" style="background:var(--body-bg);border-radius:10px;border:1.5px solid var(--border);transition:all 0.2s;" onmouseover="this.style.borderColor='#7C3AED';this.style.background='#F5F3FF'" onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--body-bg)'">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#7C3AED,#A78BFA);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-list-check" style="color:#fff;font-size:0.85rem;"></i>
                        </div>
                        <span style="font-size:0.82rem;font-weight:600;color:var(--dark);">Kelola Pesanan</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="/admin/categories" class="d-flex align-items-center gap-2 p-3 text-decoration-none" style="background:var(--body-bg);border-radius:10px;border:1.5px solid var(--border);transition:all 0.2s;" onmouseover="this.style.borderColor='#059669';this.style.background='#ECFDF5'" onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--body-bg)'">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#059669,#34D399);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-tags" style="color:#fff;font-size:0.85rem;"></i>
                        </div>
                        <span style="font-size:0.82rem;font-weight:600;color:var(--dark);">Tambah Kategori</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="/admin/reports" class="d-flex align-items-center gap-2 p-3 text-decoration-none" style="background:var(--body-bg);border-radius:10px;border:1.5px solid var(--border);transition:all 0.2s;" onmouseover="this.style.borderColor='#D97706';this.style.background='#FFFBEB'" onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--body-bg)'">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#D97706,#FBBF24);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid fa-chart-line" style="color:#fff;font-size:0.85rem;"></i>
                        </div>
                        <span style="font-size:0.82rem;font-weight:600;color:var(--dark);">Lihat Laporan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== CHART PENJUALAN (Harian / Bulanan Toggle) ===== -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="chart-card">
            <div class="chart-card-header">
                <div>
                    <h6 style="margin-bottom:2px;"><i class="fa-solid fa-chart-area"></i> Grafik Penjualan</h6>
                    <span id="salesChartSubtitle" style="font-size:0.78rem;color:var(--text-muted);">Penjualan 7 hari terakhir</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="btnDaily" class="btn btn-sm" onclick="switchChart('daily')" style="border-radius:8px;font-size:0.78rem;font-weight:600;padding:5px 14px;background:var(--primary);color:#fff;border:1.5px solid var(--primary);transition:all 0.2s;">
                        <i class="fa-solid fa-calendar-day me-1"></i>Harian
                    </button>
                    <button type="button" id="btnMonthly" class="btn btn-sm" onclick="switchChart('monthly')" style="border-radius:8px;font-size:0.78rem;font-weight:600;padding:5px 14px;background:transparent;color:var(--text-muted);border:1.5px solid var(--border);transition:all 0.2s;">
                        <i class="fa-solid fa-calendar-days me-1"></i>Bulanan
                    </button>
                </div>
            </div>
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>
</div>

<!-- ===== STOK PRODUK (Menipis & Habis) ===== -->
<div class="row g-3 mb-4">
    <!-- Stok Menipis -->
    <div class="col-md-6">
        <div class="chart-card h-100">
            <div class="chart-card-header">
                <h6>
                    <i class="fa-solid fa-triangle-exclamation" style="color:#F59E0B;"></i> Stok Menipis
                    <?php if (!empty($lowStockProducts)): ?>
                        <span style="background:#FEF3C7;color:#D97706;border-radius:99px;font-size:0.7rem;padding:2px 9px;font-weight:700;margin-left:6px;"><?= count($lowStockProducts) ?></span>
                    <?php endif; ?>
                </h6>
                <a href="/admin/products" class="btn-admin-primary btn-admin-sm" style="background:linear-gradient(135deg,#F59E0B,#FBBF24);">
                    <i class="fa-solid fa-arrow-right"></i> Kelola
                </a>
            </div>
            <?php if (empty($lowStockProducts)): ?>
                <div class="text-center py-4">
                    <i class="fa-solid fa-check-circle" style="font-size:2.2rem;color:#34D399;display:block;margin-bottom:8px;"></i>
                    <span style="font-size:0.85rem;color:var(--text-muted);font-weight:500;">Semua stok produk aman 👍</span>
                </div>
            <?php else: ?>
                <div style="max-height:280px;overflow-y:auto;scrollbar-width:thin;">
                    <?php foreach ($lowStockProducts as $idx => $product): ?>
                        <a href="/admin/products/edit/<?= $product['id'] ?>" class="d-flex align-items-center gap-3 p-2 text-decoration-none" style="border-radius:10px;transition:all 0.2s;<?= $idx > 0 ? 'border-top:1px solid var(--border);' : '' ?>" onmouseover="this.style.background='#FFFBEB'" onmouseout="this.style.background='transparent'">
                            <div style="width:40px;height:40px;border-radius:8px;overflow:hidden;flex-shrink:0;border:1px solid var(--border);">
                                <?php if (!empty($product['image'])): ?>
                                    <img src="/uploads/products/<?= esc($product['image']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;background:#F1F5F9;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-image" style="color:var(--border);font-size:0.8rem;"></i></div>
                                <?php endif; ?>
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:0.82rem;font-weight:600;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= esc($product['name']) ?></div>
                                <div style="font-size:0.72rem;color:var(--text-muted);"><?= esc($product['category_name'] ?? '-') ?></div>
                            </div>
                            <span style="background:#FEF3C7;color:#D97706;border-radius:8px;font-size:0.75rem;font-weight:700;padding:4px 10px;white-space:nowrap;">
                                <i class="fa-solid fa-cubes" style="margin-right:3px;"></i> <?= $product['stock'] ?> pcs
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Stok Habis -->
    <div class="col-md-6">
        <div class="chart-card h-100">
            <div class="chart-card-header">
                <h6>
                    <i class="fa-solid fa-circle-xmark" style="color:#EF4444;"></i> Stok Habis
                    <?php if (!empty($outOfStockProducts)): ?>
                        <span style="background:#FEE2E2;color:#DC2626;border-radius:99px;font-size:0.7rem;padding:2px 9px;font-weight:700;margin-left:6px;"><?= count($outOfStockProducts) ?></span>
                    <?php endif; ?>
                </h6>
                <a href="/admin/products" class="btn-admin-primary btn-admin-sm" style="background:linear-gradient(135deg,#EF4444,#F87171);">
                    <i class="fa-solid fa-arrow-right"></i> Kelola
                </a>
            </div>
            <?php if (empty($outOfStockProducts)): ?>
                <div class="text-center py-4">
                    <i class="fa-solid fa-check-circle" style="font-size:2.2rem;color:#34D399;display:block;margin-bottom:8px;"></i>
                    <span style="font-size:0.85rem;color:var(--text-muted);font-weight:500;">Tidak ada produk yang kehabisan stok 🎉</span>
                </div>
            <?php else: ?>
                <div style="max-height:280px;overflow-y:auto;scrollbar-width:thin;">
                    <?php foreach ($outOfStockProducts as $idx => $product): ?>
                        <a href="/admin/products/edit/<?= $product['id'] ?>" class="d-flex align-items-center gap-3 p-2 text-decoration-none" style="border-radius:10px;transition:all 0.2s;<?= $idx > 0 ? 'border-top:1px solid var(--border);' : '' ?>" onmouseover="this.style.background='#FEF2F2'" onmouseout="this.style.background='transparent'">
                            <div style="width:40px;height:40px;border-radius:8px;overflow:hidden;flex-shrink:0;border:1px solid var(--border);">
                                <?php if (!empty($product['image'])): ?>
                                    <img src="/uploads/products/<?= esc($product['image']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;background:#F1F5F9;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-image" style="color:var(--border);font-size:0.8rem;"></i></div>
                                <?php endif; ?>
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:0.82rem;font-weight:600;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= esc($product['name']) ?></div>
                                <div style="font-size:0.72rem;color:var(--text-muted);"><?= esc($product['category_name'] ?? '-') ?></div>
                            </div>
                            <span style="background:#FEE2E2;color:#DC2626;border-radius:8px;font-size:0.75rem;font-weight:700;padding:4px 10px;white-space:nowrap;">
                                <i class="fa-solid fa-xmark" style="margin-right:3px;"></i> Habis
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ===== PRODUK PALING LAKU (Top 5) ===== -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="chart-card">
            <div class="chart-card-header">
                <h6><i class="fa-solid fa-trophy" style="color:#D97706;"></i> Produk Paling Laku</h6>
                <span style="font-size:0.78rem;color:var(--text-muted);">Top 5 berdasarkan jumlah terjual</span>
            </div>
            <?php if (empty($topSellingProducts)): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-chart-simple" style="font-size:2.2rem;color:var(--border);display:block;margin-bottom:8px;"></i>
                    <span style="font-size:0.85rem;color:var(--text-muted);font-weight:500;">Belum ada data penjualan</span>
                </div>
            <?php else: ?>
                <?php
                    $maxSold = max(array_column($topSellingProducts, 'total_sold'));
                    $rankColors = [
                        ['bg' => 'linear-gradient(135deg,#F59E0B,#FBBF24)', 'text' => '#92400E', 'light' => '#FEF3C7', 'bar' => 'linear-gradient(90deg,#F59E0B,#FBBF24)'],
                        ['bg' => 'linear-gradient(135deg,#94A3B8,#CBD5E1)', 'text' => '#475569', 'light' => '#F1F5F9', 'bar' => 'linear-gradient(90deg,#94A3B8,#CBD5E1)'],
                        ['bg' => 'linear-gradient(135deg,#CD7F32,#DFA06E)', 'text' => '#78350F', 'light' => '#FEF3C7', 'bar' => 'linear-gradient(90deg,#CD7F32,#DFA06E)'],
                        ['bg' => 'linear-gradient(135deg,#2563EB,#3B82F6)', 'text' => '#1E40AF', 'light' => '#DBEAFE', 'bar' => 'linear-gradient(90deg,#2563EB,#60A5FA)'],
                        ['bg' => 'linear-gradient(135deg,#7C3AED,#A78BFA)', 'text' => '#5B21B6', 'light' => '#EDE9FE', 'bar' => 'linear-gradient(90deg,#7C3AED,#A78BFA)'],
                    ];
                ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($topSellingProducts as $rank => $product): ?>
                        <?php
                            $color = $rankColors[$rank] ?? $rankColors[4];
                            $barWidth = $maxSold > 0 ? round(($product['total_sold'] / $maxSold) * 100) : 0;
                        ?>
                        <div class="d-flex align-items-center gap-3" style="padding:4px 0;">
                            <!-- Rank Badge -->
                            <div style="width:32px;height:32px;border-radius:9px;background:<?= $color['bg'] ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                                <span style="color:#fff;font-size:0.8rem;font-weight:800;"><?= $rank + 1 ?></span>
                            </div>
                            <!-- Product Image -->
                            <div style="width:42px;height:42px;border-radius:10px;overflow:hidden;flex-shrink:0;border:1.5px solid var(--border);">
                                <?php if (!empty($product['image'])): ?>
                                    <img src="/uploads/products/<?= esc($product['image']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;background:#F1F5F9;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-image" style="color:var(--border);font-size:0.8rem;"></i></div>
                                <?php endif; ?>
                            </div>
                            <!-- Product Info + Bar -->
                            <div style="flex:1;min-width:0;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span style="font-size:0.83rem;font-weight:600;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:60%;"><?= esc($product['product_name']) ?></span>
                                    <span style="font-size:0.78rem;font-weight:700;color:<?= $color['text'] ?>;white-space:nowrap;">
                                        <?= number_format($product['total_sold']) ?> terjual
                                    </span>
                                </div>
                                <div style="width:100%;height:8px;background:var(--body-bg);border-radius:99px;overflow:hidden;">
                                    <div style="width:<?= $barWidth ?>%;height:100%;background:<?= $color['bar'] ?>;border-radius:99px;transition:width 1s cubic-bezier(0.4,0,0.2,1);"></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ===== RECENT ORDERS ===== -->
<div class="table-card">
    <div class="table-card-header">
        <h6><i class="fa-solid fa-clock-rotate-left"></i> Pesanan Terbaru</h6>
        <a href="/admin/orders" class="btn-admin-primary btn-admin-sm">
            <i class="fa-solid fa-arrow-right"></i> Lihat Semua
        </a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fa-solid fa-inbox" style="font-size:2rem;color:var(--border);display:block;margin-bottom:8px;"></i>
                            <span class="text-muted">Belum ada pesanan</span>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>
                                <a href="/admin/orders/<?= $order['id'] ?>" class="fw-semibold text-decoration-none" style="color:var(--primary);">
                                    #<?= esc($order['order_number']) ?>
                                </a>
                            </td>
                            <td class="fw-semibold"><?= esc($order['user_name'] ?? '-') ?></td>
                            <td class="fw-semibold">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                            <td><span class="status-badge status-<?= $order['status'] ?>"><?= \App\Models\OrderModel::STATUS_LABELS[$order['status']] ?? ucfirst($order['status']) ?></span></td>
                            <td style="color:var(--text-muted);"><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                            <td>
                                <a href="/admin/orders/<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary" style="border-radius:7px;font-size:0.78rem;">
                                    <i class="fa-solid fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function() {
    // ===== DATA =====
    const dailyData   = <?= json_encode($salesChartData ?? array_fill(0, 7, 0)) ?>;
    const dailyLabels = <?= json_encode($salesChartLabels ?? ['Sen','Sel','Rab','Kam','Jum','Sab','Min']) ?>;
    const monthlyData   = <?= json_encode($monthlyChartData ?? array_fill(0, 12, 0)) ?>;
    const monthlyLabels = <?= json_encode($monthlyChartLabels ?? []) ?>;

    const ctx = document.getElementById('salesChart').getContext('2d');

    // Gradient fills
    function createGradient(color1, color2) {
        const g = ctx.createLinearGradient(0, 0, 0, 300);
        g.addColorStop(0, color1);
        g.addColorStop(1, color2);
        return g;
    }

    const lineGradient = createGradient('rgba(37,99,235,0.18)', 'rgba(37,99,235,0)');
    const barGradient  = createGradient('rgba(22,163,74,0.85)', 'rgba(74,222,128,0.6)');

    // Shared tooltip config
    const tooltipConfig = {
        backgroundColor: '#0F172A',
        titleColor: '#94A3B8',
        bodyColor: '#F1F5F9',
        borderColor: '#1E293B',
        borderWidth: 1,
        padding: 12,
        cornerRadius: 10,
        callbacks: {
            label: function(context) {
                return '  Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
            }
        }
    };

    // Shared scales config
    function getScales(hideGrid) {
        return {
            x: {
                grid: { display: false },
                border: { display: false },
                ticks: {
                    color: '#94A3B8', font: { size: 11, family: 'Poppins' },
                    maxRotation: 45, minRotation: 0
                }
            },
            y: {
                grid: { color: 'rgba(0,0,0,0.05)' },
                border: { display: false, dash: [4, 4] },
                ticks: {
                    color: '#94A3B8', font: { size: 11, family: 'Poppins' },
                    callback: function(value) {
                        if (value >= 1000000) return 'Rp ' + (value/1000000).toFixed(1) + 'jt';
                        if (value >= 1000)    return 'Rp ' + (value/1000).toFixed(0) + 'rb';
                        return 'Rp ' + value;
                    }
                }
            }
        };
    }

    // Chart instance
    let salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: dailyLabels,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: dailyData,
                borderColor: '#2563EB',
                backgroundColor: lineGradient,
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2563EB',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            animation: { duration: 800, easing: 'easeInOutQuart' },
            plugins: {
                legend: { display: false },
                tooltip: tooltipConfig
            },
            scales: getScales()
        }
    });

    // ===== TOGGLE FUNCTION =====
    window.switchChart = function(mode) {
        const btnDaily   = document.getElementById('btnDaily');
        const btnMonthly = document.getElementById('btnMonthly');
        const subtitle   = document.getElementById('salesChartSubtitle');

        // Active/Inactive button styles
        const activeStyle  = 'border-radius:8px;font-size:0.78rem;font-weight:600;padding:5px 14px;background:var(--primary);color:#fff;border:1.5px solid var(--primary);transition:all 0.2s;';
        const inactiveStyle = 'border-radius:8px;font-size:0.78rem;font-weight:600;padding:5px 14px;background:transparent;color:var(--text-muted);border:1.5px solid var(--border);transition:all 0.2s;';

        salesChart.destroy();

        if (mode === 'monthly') {
            btnMonthly.style.cssText = activeStyle;
            btnDaily.style.cssText   = inactiveStyle;
            subtitle.textContent     = 'Penjualan 12 bulan terakhir';

            salesChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Penjualan (Rp)',
                        data: monthlyData,
                        backgroundColor: function(context) {
                            const chart = context.chart;
                            const {ctx: c, chartArea} = chart;
                            if (!chartArea) return 'rgba(22,163,74,0.7)';
                            const g = c.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                            g.addColorStop(0, 'rgba(74,222,128,0.5)');
                            g.addColorStop(1, 'rgba(22,163,74,0.85)');
                            return g;
                        },
                        borderColor: '#16A34A',
                        borderWidth: 1.5,
                        borderRadius: 6,
                        borderSkipped: false,
                        hoverBackgroundColor: '#16A34A',
                    }]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    animation: { duration: 800, easing: 'easeInOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: tooltipConfig
                    },
                    scales: getScales()
                }
            });
        } else {
            btnDaily.style.cssText   = activeStyle;
            btnMonthly.style.cssText = inactiveStyle;
            subtitle.textContent     = 'Penjualan 7 hari terakhir';

            salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dailyLabels,
                    datasets: [{
                        label: 'Penjualan (Rp)',
                        data: dailyData,
                        borderColor: '#2563EB',
                        backgroundColor: lineGradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#2563EB',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    }]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    animation: { duration: 800, easing: 'easeInOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: tooltipConfig
                    },
                    scales: getScales()
                }
            });
        }
    };
})();
</script>
<?= $this->endSection() ?>
