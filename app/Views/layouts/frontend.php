<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Omah Nini - Toko Mainan Online Terpercaya untuk Si Kecil">
    <title><?= esc($title ?? 'Omah Nini - Toko Mainan Online') ?></title>
    <link rel="icon" type="image/svg+xml" href="/icon.svg">
    <link rel="alternate icon" href="/icon.svg" type="image/svg+xml">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <?= $this->include('partials/navbar') ?>

    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Extra content section (used by product detail for reviews, etc.) -->
    <?= $this->renderSection('content_extra') ?>

    <!-- Footer -->
    <?= $this->include('partials/footer') ?>

    <!-- Variant Selector Modal (global) -->
    <?= $this->include('partials/variant_modal') ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ── SweetAlert2 Toast Mixin ──────────────────────────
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

        // ── Flash → SweetAlert2 ──────────────────────────────
        <?php if (session()->getFlashdata('swal_success')): ?>
        SwalToast.fire({ icon: 'success', title: <?= json_encode(session()->getFlashdata('swal_success')) ?> });
        <?php endif; ?>

        <?php if (session()->getFlashdata('swal_error')): ?>
        SwalToast.fire({ icon: 'error', title: <?= json_encode(session()->getFlashdata('swal_error')) ?>, timer: 5000 });
        <?php endif; ?>

        <?php if (session()->getFlashdata('swal_warning')): ?>
        SwalToast.fire({ icon: 'warning', title: <?= json_encode(session()->getFlashdata('swal_warning')) ?>, timer: 5000 });
        <?php endif; ?>

        <?php if (session()->getFlashdata('swal_errors')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            html: '<ul style="text-align:left;padding-left:18px;margin:0;font-size:0.9rem;color:#334155;">' +
                <?php
                    $errs = session()->getFlashdata('swal_errors');
                    $html = '';
                    foreach ($errs as $e) { $html .= '<li>' . htmlspecialchars($e, ENT_QUOTES) . '</li>'; }
                    echo json_encode($html);
                ?> +
                '</ul>',
            confirmButtonText: 'Oke, Mengerti',
            confirmButtonColor: '#16A34A',
        });
        <?php endif; ?>

        // Lama (fallback) flash
        <?php if (session()->getFlashdata('success')): ?>
        SwalToast.fire({ icon: 'success', title: <?= json_encode(session()->getFlashdata('success')) ?> });
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
        SwalToast.fire({ icon: 'error', title: <?= json_encode(session()->getFlashdata('error')) ?>, timer: 5000 });
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
        Swal.fire({
            icon: 'error', title: 'Validasi Gagal',
            html: '<ul style="text-align:left;padding-left:18px;margin:0;"><?php foreach(session()->getFlashdata('errors') as $e): ?><li><?= htmlspecialchars($e,ENT_QUOTES)?></li><?php endforeach;?></ul>',
            confirmButtonColor: '#2563EB', confirmButtonText: 'Oke',
        });
        <?php endif; ?>

        // ── Navbar scroll shadow ──────────────────────────────
        window.addEventListener('scroll', function () {
            document.getElementById('mainNavbar')?.classList.toggle('scrolled', window.scrollY > 30);
        });

        // ── Intersection Observer fade-up ─────────────────────
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.fade-up').forEach(function (el) { observer.observe(el); });

        // ── Auth State ───────────────────────────────────
        const isLoggedIn = <?= session()->get('isLoggedIn') ? 'true' : 'false' ?>;
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
