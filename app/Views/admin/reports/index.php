<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<!-- Filter -->
<div class="card-admin card mb-4">
    <div class="card-header">
        <i class="fa-solid fa-filter"></i> Filter Periode Laporan
    </div>
    <div class="card-body">
        <form action="/admin/reports" method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="<?= esc($startDate) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control" value="<?= esc($endDate) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn-admin-primary w-100" style="justify-content:center;padding:10px 20px;">
                    <i class="fa-solid fa-magnifying-glass"></i> Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label mb-1">Total Transaksi</p>
                    <h3 class="stat-value"><?= $totalCount ?></h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#2563EB,#3B82F6);">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label mb-1">Total Pendapatan</p>
                    <h3 class="stat-value" style="font-size:1.25rem;">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></h3>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#D97706,#FBBF24);">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="stat-label mb-1">Periode</p>
                    <h3 class="stat-value" style="font-size:1rem;"><?= date('d M Y', strtotime($startDate)) ?></h3>
                    <span style="font-size:0.78rem;color:var(--text-muted);">s.d. <?= date('d M Y', strtotime($endDate)) ?></span>
                </div>
                <div class="stat-icon" style="background:linear-gradient(135deg,#059669,#34D399);">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart -->
<?php if (!empty($orders)): ?>
<div class="chart-card mb-4">
    <div class="chart-card-header">
        <h6><i class="fa-solid fa-chart-bar"></i> Grafik Penjualan per Hari</h6>
    </div>
    <canvas id="reportChart" height="90"></canvas>
</div>
<?php endif; ?>

<!-- Orders Table -->
<div class="table-card">
    <div class="table-card-header">
        <h6><i class="fa-solid fa-table-list"></i> Detail Penjualan</h6>
        <div class="search-input-wrap" style="min-width:200px;">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" class="form-control form-control-sm" id="reportSearch" placeholder="Cari..." style="padding-left:36px;">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table" id="reportTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fa-solid fa-chart-simple" style="font-size:2.5rem;color:var(--border);display:block;margin-bottom:10px;"></i>
                            <span class="text-muted">Tidak ada data penjualan pada periode ini.</span>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $i => $order): ?>
                        <tr>
                            <td style="color:var(--text-muted);font-size:0.8rem;"><?= $i + 1 ?></td>
                            <td><span class="fw-semibold" style="color:var(--primary);">#<?= esc($order['order_number']) ?></span></td>
                            <td class="fw-semibold"><?= esc($order['user_name'] ?? '-') ?></td>
                            <td class="fw-semibold">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                            <td><span class="status-badge status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                            <td style="color:var(--text-muted);"><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (isset($pager) && $pager): ?>
    <div style="padding:14px 18px;border-top:1px solid var(--border);">
        <?= $pager->links('reports', 'admin_pagination') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (!empty($orders)): ?>
<script>
(function() {
    // Build chart data from orders
    const dailyMap = {};
    <?php foreach ($orders as $o): ?>
    (function() {
        const d = '<?= date('d/m', strtotime($o['created_at'])) ?>';
        dailyMap[d] = (dailyMap[d] || 0) + <?= (int)$o['total_amount'] ?>;
    })();
    <?php endforeach; ?>

    const labels = Object.keys(dailyMap);
    const data   = Object.values(dailyMap);

    const ctx = document.getElementById('reportChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 250);
    gradient.addColorStop(0, 'rgba(37,99,235,0.25)');
    gradient.addColorStop(1, 'rgba(37,99,235,0)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: data,
                backgroundColor: gradient,
                borderColor: '#2563EB',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A',
                    titleColor: '#94A3B8',
                    bodyColor: '#F1F5F9',
                    padding: 12, cornerRadius: 10,
                    callbacks: {
                        label: function(ctx) {
                            return '  Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y);
                        }
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { color: '#94A3B8', font: { size: 11 } } },
                y: { grid: { color: 'rgba(0,0,0,0.04)' }, border: { display: false }, ticks: {
                    color: '#94A3B8', font: { size: 11 },
                    callback: function(v) {
                        if (v >= 1000000) return 'Rp ' + (v/1000000).toFixed(1) + 'jt';
                        if (v >= 1000)    return 'Rp ' + (v/1000).toFixed(0) + 'rb';
                        return 'Rp ' + v;
                    }
                }}
            }
        }
    });
})();
</script>
<?php endif; ?>
<script>
document.getElementById('reportSearch').addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();
    document.querySelectorAll('#reportTable tbody tr').forEach(function(row) {
        row.style.display = (!query || row.textContent.toLowerCase().includes(query)) ? '' : 'none';
    });
});
</script>
<?= $this->endSection() ?>
