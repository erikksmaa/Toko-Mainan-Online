<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - Omah Nini') ?></title>
    <link rel="alternate icon" href="/icon.svg" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        /* ===== SweetAlert2 Admin Theme ===== */
        .swal2-popup {
            font-family: 'Poppins', sans-serif !important;
            border-radius: 16px !important;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.14) !important;
            padding: 26px 22px !important;
        }

        .swal2-title {
            font-size: 1.05rem !important;
            font-weight: 700 !important;
            color: #0F172A !important;
        }

        .swal2-html-container {
            font-size: 0.87rem !important;
            color: #64748B !important;
            line-height: 1.65 !important;
        }

        .swal2-confirm {
            background: linear-gradient(135deg, #16A34A, #4ADE80) !important;
            border-radius: 9px !important;
            font-weight: 600 !important;
            font-size: 0.87rem !important;
            padding: 9px 22px !important;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.3) !important;
            border: none !important;
        }

        .swal2-confirm:hover {
            background: linear-gradient(135deg, #15803D, #16A34A) !important;
        }

        .swal2-cancel {
            background: #F1F5F9 !important;
            color: #334155 !important;
            border-radius: 9px !important;
            font-weight: 600 !important;
            font-size: 0.87rem !important;
            padding: 9px 22px !important;
            border: none !important;
        }

        .swal2-cancel:hover {
            background: #E2E8F0 !important;
        }

        .swal2-icon {
            margin: 8px auto 12px !important;
        }

        .swal2-toast {
            border-radius: 11px !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
        }

        .swal2-toast .swal2-title {
            font-size: 0.855rem !important;
            font-weight: 600 !important;
        }
    </style>
    <style>
        :root {
            --sidebar-w: 260px;
            --primary: #16A34A;
            --primary-dark: #15803D;
            --primary-light: #F0FDF4;
            --primary-border: #BBF7D0;
            --dark: #0F172A;
            --dark-2: #1E293B;
            --body-bg: #F1F5F9;
            --card-bg: #FFFFFF;
            --border: #E2E8F0;
            --text: #334155;
            --text-muted: #94A3B8;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #06B6D4;
            --sidebar-bg: #0F172A;
            --sidebar-hover: rgba(22, 163, 74, 0.1);
            --topbar-h: 64px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--body-bg);
            overflow-x: hidden;
            color: var(--text);
        }

        /* ===== SIDEBAR ===== */
        .admin-sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.1) transparent;
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .sidebar-brand {
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .brand-logo {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary), #4ADE80);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: #fff;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.35);
            flex-shrink: 0;
        }

        .sidebar-brand .brand-text a {
            color: #fff;
            font-size: 1.05rem;
            font-weight: 700;
            text-decoration: none;
            display: block;
            line-height: 1.2;
        }

        .sidebar-brand .brand-text small {
            color: rgba(255, 255, 255, 0.35);
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            padding: 12px 0 20px;
        }

        .menu-label {
            color: rgba(255, 255, 255, 0.28);
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 14px 20px 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 20px;
            color: rgba(255, 255, 255, 0.55);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            position: relative;
        }

        .sidebar-link .link-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            background: rgba(255, 255, 255, 0.05);
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            color: rgba(255, 255, 255, 0.9);
            background: var(--sidebar-hover);
            border-left-color: rgba(22, 163, 74, 0.6);
        }

        .sidebar-link:hover .link-icon {
            background: rgba(22, 163, 74, 0.2);
            color: #4ADE80;
        }

        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(22, 163, 74, 0.18), rgba(22, 163, 74, 0.05));
            border-left-color: var(--primary);
        }

        .sidebar-link.active .link-icon {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 3px 8px rgba(22, 163, 74, 0.35);
        }

        .sidebar-link.text-danger {
            color: rgba(239, 68, 68, 0.7) !important;
        }

        .sidebar-link.text-danger:hover {
            color: #EF4444 !important;
            background: rgba(239, 68, 68, 0.08);
            border-left-color: #EF4444;
        }

        .sidebar-link.text-danger .link-icon {
            color: rgba(239, 68, 68, 0.7);
        }

        .sidebar-link.text-danger:hover .link-icon {
            background: rgba(239, 68, 68, 0.15);
            color: #EF4444;
        }

        /* ===== MAIN CONTENT ===== */
        .admin-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOPBAR ===== */
        .admin-topbar {
            background: var(--card-bg);
            height: var(--topbar-h);
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 0 var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-left .page-title {
            font-weight: 700;
            color: var(--dark);
            font-size: 1.05rem;
            margin-bottom: 0;
        }

        .topbar-left .page-subtitle {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin-bottom: 0;
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            color: var(--text);
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .sidebar-toggle:hover {
            background: var(--body-bg);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-btn {
            width: 38px;
            height: 38px;
            background: var(--body-bg);
            border: none;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .topbar-btn:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .admin-user-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            background: var(--body-bg);
            border-radius: 10px;
            padding: 6px 12px 6px 6px;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
        }

        .admin-user-pill:hover {
            background: var(--primary-light);
        }

        .admin-avatar {
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, var(--primary), #4ADE80);
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .admin-user-pill span {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text);
        }

        /* ===== CONTENT WRAPPER ===== */
        .admin-content {
            padding: 24px;
            flex: 1;
        }

        /* ===== FLASH MESSAGES ===== */
        .flash-wrapper {
            padding: 0 24px;
        }

        .admin-alert {
            border: none;
            border-radius: 12px;
            padding: 12px 18px;
            font-weight: 500;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        /* ===== STAT CARD ===== */
        .stat-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04), 0 4px 16px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            border: 1px solid var(--border);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            border-color: var(--primary-border);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #fff;
        }

        .stat-card .stat-value {
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.2;
        }

        .stat-card .stat-label {
            color: var(--text-muted);
            font-size: 0.82rem;
            font-weight: 500;
        }

        .stat-card .stat-change {
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .stat-change.up {
            color: var(--success);
        }

        .stat-change.down {
            color: var(--danger);
        }

        /* ===== TABLE ===== */
        .table-card {
            background: var(--card-bg);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04), 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border);
        }

        .table-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: var(--card-bg);
        }

        .table-card-header h6 {
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--dark);
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-card-header h6 i {
            color: var(--primary);
        }

        .table-card .table {
            margin-bottom: 0;
        }

        .table-card .table th {
            background: var(--body-bg);
            font-weight: 700;
            font-size: 0.73rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 12px 16px;
            border: none;
            white-space: nowrap;
        }

        .table-card .table td {
            padding: 13px 16px;
            vertical-align: middle;
            border-color: var(--border);
            font-size: 0.875rem;
        }

        .table-card .table tbody tr {
            transition: background 0.15s;
        }

        .table-card .table tbody tr:hover {
            background: rgba(22, 163, 74, 0.03);
        }

        .table-card .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ===== CARD FORM ===== */
        .card-admin {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04), 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border);
        }

        .card-admin .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            padding: 16px 22px;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-admin .card-header i {
            color: var(--primary);
        }

        .card-admin .card-body {
            padding: 22px;
        }

        /* ===== CHART CARD ===== */
        .chart-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04), 0 4px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border);
        }

        .chart-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .chart-card-header h6 {
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--dark);
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chart-card-header h6 i {
            color: var(--primary);
        }

        /* ===== BUTTONS ===== */
        .btn-admin-primary {
            background: linear-gradient(135deg, var(--primary), #4ADE80);
            border: none;
            color: #fff;
            border-radius: 9px;
            padding: 8px 20px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
        }

        .btn-admin-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.35);
            color: #fff;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        }

        .btn-admin-sm {
            padding: 5px 14px;
            font-size: 0.8rem;
        }

        /* ===== STATUS BADGE ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-pending {
            background: #FEF3C7;
            color: #D97706;
        }

        .status-paid {
            background: #DCFCE7;
            color: #16A34A;
        }

        .status-shipped {
            background: #D1FAE5;
            color: #059669;
        }

        .status-completed {
            background: #CFFAFE;
            color: #0891B2;
        }

        .status-cancelled {
            background: #FEE2E2;
            color: #DC2626;
        }

        /* ===== FORM CONTROLS ===== */
        .form-control,
        .form-select {
            border-radius: 9px;
            padding: 9px 14px;
            border: 1.5px solid var(--border);
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
        }

        .form-label {
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
        }

        /* ===== SEARCH BAR ===== */
        .search-input-wrap {
            position: relative;
        }

        .search-input-wrap .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .search-input-wrap .form-control {
            padding-left: 36px;
        }

        /* ===== OVERLAY SIDEBAR (MOBILE) ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1039;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .sidebar-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(calc(-1 * var(--sidebar-w)));
                visibility: hidden;
                pointer-events: none;
            }

            .admin-sidebar.show {
                transform: translateX(0);
                visibility: visible;
                pointer-events: auto;
            }

            .admin-main {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: flex;
            }

            .sidebar-overlay {
                display: block;
            }
        }

        @media (max-width: 575.98px) {
            .admin-content {
                padding: 16px;
            }

            .admin-topbar {
                padding: 0 16px;
            }

            .flash-wrapper {
                padding: 0 16px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div class="brand-logo"><img src="/icon.svg" alt="Omah Nini" style="width:22px;height:22px;"></div>
            <div class="brand-text">
                <a href="/admin/dashboard">Omah Nini</a>
                <small>Admin Panel</small>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>

            <a href="/admin/dashboard"
                class="sidebar-link <?= (str_contains(current_url(), 'dashboard')) ? 'active' : '' ?>">
                <span class="link-icon"><i class="fa-solid fa-gauge-high"></i></span>
                Dashboard
            </a>
            <a href="/admin/products"
                class="sidebar-link <?= (str_contains(current_url(), '/admin/products')) ? 'active' : '' ?>">
                <span class="link-icon"><i class="fa-solid fa-box-open"></i></span>
                Produk
            </a>
            <a href="/admin/categories"
                class="sidebar-link <?= (str_contains(current_url(), 'categories')) ? 'active' : '' ?>">
                <span class="link-icon"><i class="fa-solid fa-tags"></i></span>
                Kategori
            </a>
            <?php
            $__waitingOrders = db_connect()->table('orders')->where('status', 'waiting_verification')->countAllResults();
            ?>
            <a href="/admin/orders"
                class="sidebar-link <?= (str_contains(current_url(), '/admin/orders')) ? 'active' : '' ?>"
                style="position:relative;">
                <span class="link-icon"><i class="fa-solid fa-receipt"></i></span>
                Pesanan
                <?php if ($__waitingOrders > 0): ?>
                    <span
                        style="margin-left:auto;background:#F59E0B;color:#fff;border-radius:99px;font-size:0.65rem;padding:1px 7px;font-weight:700;line-height:1.6;">
                        <?= $__waitingOrders ?>
                    </span>
                <?php endif; ?>
            </a>

            <div class="menu-label">Manajemen</div>

            <a href="/admin/customers"
                class="sidebar-link <?= (str_contains(current_url(), 'customers')) ? 'active' : '' ?>">
                <span class="link-icon"><i class="fa-solid fa-users"></i></span>
                Pelanggan
            </a>
            <?php
            $__pendingTestimonials = (new \App\Models\TestimonialModel())->where('is_published', 0)->countAllResults();
            ?>
            <a href="/admin/testimonials"
                class="sidebar-link <?= (str_contains(current_url(), 'testimonials')) ? 'active' : '' ?>"
                style="position:relative;">
                <span class="link-icon"><i class="fa-solid fa-comments"></i></span>
                Testimoni
                <?php if ($__pendingTestimonials > 0): ?>
                    <span
                        style="margin-left:auto;background:#EF4444;color:#fff;border-radius:99px;font-size:0.65rem;padding:1px 7px;font-weight:700;line-height:1.6;">
                        <?= $__pendingTestimonials ?>
                    </span>
                <?php endif; ?>
            </a>
            <?php
            $__unread = (new \App\Models\ContactModel())->where('is_read', 0)->countAllResults();
            ?>
            <a href="/admin/messages"
                class="sidebar-link <?= (str_contains(current_url(), '/admin/messages')) ? 'active' : '' ?>"
                style="position:relative;">
                <span class="link-icon"><i class="fa-solid fa-envelope"></i></span>
                Pesan Masuk
                <?php if ($__unread > 0): ?>
                    <span
                        style="margin-left:auto;background:#EF4444;color:#fff;border-radius:99px;font-size:0.65rem;padding:1px 7px;font-weight:700;line-height:1.6;">
                        <?= $__unread ?>
                    </span>
                <?php endif; ?>
            </a>
            <a href="/admin/reports"
                class="sidebar-link <?= (str_contains(current_url(), 'reports')) ? 'active' : '' ?>">
                <span class="link-icon"><i class="fa-solid fa-chart-line"></i></span>
                Laporan
            </a>

            <div class="menu-label">Navigasi</div>

            <a href="/" target="_blank" class="sidebar-link">
                <span class="link-icon"><i class="fa-solid fa-globe"></i></span>
                Lihat Website
            </a>
            <a href="/auth/logout" class="sidebar-link text-danger" onclick="swalAdminLogout(event)">
                <span class="link-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                Logout
            </a>
        </nav>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="admin-main">

        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <p class="page-title"><?= esc($title ?? 'Dashboard') ?></p>
                    <p class="page-subtitle">Omah Nini Admin Panel</p>
                </div>
            </div>
            <div class="topbar-right">
                <a href="/" target="_blank" class="topbar-btn" title="Lihat Website">
                    <i class="fa-solid fa-globe"></i>
                </a>
                <?php
                $__topbarUnread = (new \App\Models\ContactModel())->where('is_read', 0)->countAllResults();
                $__topbarWaitingOrders = db_connect()->table('orders')->where('status', 'waiting_verification')->countAllResults();
                $__topbarPendingTesti = (new \App\Models\TestimonialModel())->where('is_published', 0)->countAllResults();
                ?>
                <a href="/admin/orders" class="topbar-btn" title="Pesanan Menunggu Verifikasi"
                    style="position:relative;">
                    <i class="fa-solid fa-receipt"></i>
                    <?php if ($__topbarWaitingOrders > 0): ?>
                        <span
                            style="position:absolute;top:4px;right:4px;background:#F59E0B;color:#fff;border-radius:99px;font-size:0.55rem;padding:1px 5px;font-weight:700;line-height:1.4;">
                            <?= $__topbarWaitingOrders ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="/admin/testimonials" class="topbar-btn" title="Testimoni Pending" style="position:relative;">
                    <i class="fa-solid fa-comments"></i>
                    <?php if ($__topbarPendingTesti > 0): ?>
                        <span
                            style="position:absolute;top:4px;right:4px;background:#EF4444;color:#fff;border-radius:99px;font-size:0.55rem;padding:1px 5px;font-weight:700;line-height:1.4;">
                            <?= $__topbarPendingTesti ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="/admin/messages" class="topbar-btn" title="Pesan Masuk" style="position:relative;">
                    <i class="fa-solid fa-envelope"></i>
                    <?php if ($__topbarUnread > 0): ?>
                        <span
                            style="position:absolute;top:4px;right:4px;background:#EF4444;color:#fff;border-radius:99px;font-size:0.55rem;padding:1px 5px;font-weight:700;line-height:1.4;">
                            <?= $__topbarUnread ?>
                        </span>
                    <?php endif; ?>
                </a>
                <div class="dropdown">
                    <button class="admin-user-pill dropdown-toggle" data-bs-toggle="dropdown" style="border:none;">
                        <div class="admin-avatar">
                            <?= strtoupper(substr(session()->get('user_name') ?? 'A', 0, 1)) ?>
                        </div>
                        <span class="d-none d-sm-inline"><?= esc(session()->get('user_name') ?? 'Admin') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end"
                        style="border-radius:12px;border:1px solid var(--border);box-shadow:0 8px 24px rgba(0,0,0,0.1);padding:8px;min-width:180px;">
                        <li>
                            <a class="dropdown-item text-danger" href="/auth/logout"
                                style="border-radius:8px;font-size:0.85rem;font-weight:600;"
                                onclick="swalAdminLogout(event)">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Flash Messages – handled via SweetAlert2 below -->

        <!-- Content -->
        <div class="admin-content">
            <?= $this->renderSection('content') ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        /* ===================================================
           GLOBAL SWEETALERT2 HELPERS – ADMIN PANEL
        =================================================== */

        // Toast mixin
        const SwalToast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (t) => {
                t.addEventListener('mouseenter', Swal.stopTimer);
                t.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        /* ----- PHP Flash → SweetAlert2 ----- */
        <?php if (session()->getFlashdata('success')): ?>
            SwalToast.fire({ icon: 'success', title: <?= json_encode(session()->getFlashdata('success')) ?> });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            SwalToast.fire({ icon: 'error', title: <?= json_encode(session()->getFlashdata('error')) ?>, timer: 5000 });
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning')): ?>
            SwalToast.fire({ icon: 'warning', title: <?= json_encode(session()->getFlashdata('warning')) ?>, timer: 5000 });
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                html: '<ul style="text-align:left;padding-left:18px;margin:0;color:#334155;">' +
                    <?php
                    $errs = session()->getFlashdata('errors');
                    $htmlErr = '';
                    foreach ($errs as $e) {
                        $htmlErr .= '<li>' . htmlspecialchars($e, ENT_QUOTES) . '</li>';
                    }
                    echo json_encode($htmlErr);
                    ?> +
                    '</ul>',
                confirmButtonText: 'Oke, Mengerti'
            });
        <?php endif; ?>

        /* ----- Delete Confirm ----- */
        function swalConfirmDelete(event, message) {
            event.preventDefault();
            const href = event.currentTarget.href;
            Swal.fire({
                title: 'Hapus Data?',
                text: message || 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                confirmButtonColor: '#EF4444',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
            }).then((r) => { if (r.isConfirmed) window.location.href = href; });
        }

        /* ----- Status Update Confirm (form) ----- */
        function swalConfirmStatus(event, statusLabel) {
            event.preventDefault();
            const form = event.currentTarget.closest('form');
            Swal.fire({
                title: 'Ubah Status Pesanan?',
                text: 'Status akan diubah menjadi: ' + (statusLabel || 'status baru') + '.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Ubah Status',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
            }).then((r) => { if (r.isConfirmed && form) form.submit(); });
        }

        /* ----- Generic Form Confirm ----- */
        function swalConfirmForm(event, opts) {
            event.preventDefault();
            const form = event.currentTarget.closest('form');
            Swal.fire({
                title: opts.title || 'Konfirmasi',
                text: opts.text || 'Apakah Anda yakin?',
                icon: opts.icon || 'question',
                showCancelButton: true,
                confirmButtonText: opts.confirmText || 'Ya, Lanjutkan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
            }).then((r) => { if (r.isConfirmed && form) form.submit(); });
        }

        /* ----- Generic Link Confirm (for <a> tags, not forms) ----- */
        function swalConfirmLink(event, opts) {
            event.preventDefault();
            const href = event.currentTarget.href;
            Swal.fire({
                title: opts.title || 'Konfirmasi',
                text: opts.text || 'Apakah Anda yakin?',
                icon: opts.icon || 'question',
                showCancelButton: true,
                confirmButtonText: opts.confirmText || 'Ya, Lanjutkan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
            }).then((r) => { if (r.isConfirmed) window.location.href = href; });
        }

        /* ----- Logout Confirm ----- */
        function swalAdminLogout(event) {
            event.preventDefault();
            const href = event.currentTarget.href;
            Swal.fire({
                title: 'Keluar dari Admin?',
                text: 'Sesi admin Anda akan diakhiri.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Keluar',
                confirmButtonColor: '#EF4444',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
            }).then((r) => { if (r.isConfirmed) window.location.href = href; });
        }

        // Sidebar toggle (mobile)
        const sidebarToggle = document.getElementById('sidebarToggle');
        const adminSidebar = document.getElementById('adminSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            adminSidebar.classList.add('show');
            sidebarOverlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            adminSidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
            document.body.style.overflow = '';
        }

        sidebarToggle?.addEventListener('click', function () {
            adminSidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        });
        sidebarOverlay?.addEventListener('click', closeSidebar);
    </script>

    <?= $this->renderSection('scripts') ?>
</body>

</html>