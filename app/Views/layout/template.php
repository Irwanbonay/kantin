<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | KantinKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #081426;
            color: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0d1c33;
            padding: 25px 17px;
            border-right: 1px solid #263c5c;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 38px;
        }

        .brand span { color: #3b82f6; }

        .nav-link {
            color: #aebbd0;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 9px;
        }

        .nav-link i { margin-right: 10px; }

        .nav-link:hover, .nav-link.active {
            color: white;
            background: #244b80;
        }

        .main {
            margin-left: 245px;
            padding: 30px;
            min-height: 100vh;
        }

        .panel, .stat {
            background: #122642;
            border: 1px solid #263c5c;
            border-radius: 14px;
            padding: 22px;
        }

        .stat { height: 100%; }

        .muted { color: #94a3b8; }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: white;
            --bs-table-border-color: #263c5c;
        }

        .form-control, .form-select {
            background: #081426;
            color: white;
            border: 1px solid #304666;
        }

        .form-control:focus, .form-select:focus {
            background: #081426;
            color: white;
            border-color: #3b82f6;
            box-shadow: none;
        }

        .form-select option { background: #122642; color: white; }

        .modal-content {
            background: #122642;
            color: white;
            border: 1px solid #304666;
        }

        .btn-close { filter: invert(1); }

        @media(max-width:768px) {
            .sidebar { width: 65px; padding: 15px 5px; }
            .brand { font-size: 11px; }
            .nav-link { font-size: 0; text-align: center; }
            .nav-link i { font-size: 20px; margin: 0; }
            .main { margin-left: 65px; padding: 15px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-shop text-primary"></i>
        Kantin<span>Ku.</span>
    </div>

    <small class="muted d-block mb-3">MENU UTAMA</small>

    <a href="<?= base_url('/') ?>"
       class="nav-link <?= uri_string() == '' || uri_string() == 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="<?= base_url('kategori') ?>"
       class="nav-link <?= str_starts_with(uri_string(), 'kategori') ? 'active' : '' ?>">
        <i class="bi bi-tags"></i> Kategori
    </a>

    <a href="<?= base_url('produk') ?>"
       class="nav-link <?= str_starts_with(uri_string(), 'produk') ? 'active' : '' ?>">
        <i class="bi bi-box-seam"></i> Produk
    </a>

    <a href="<?= base_url('transaksi') ?>"
       class="nav-link <?= str_starts_with(uri_string(), 'transaksi') ? 'active' : '' ?>">
        <i class="bi bi-cart3"></i> Transaksi
    </a>

    <a href="<?= base_url('laporan') ?>"
       class="nav-link <?= str_starts_with(uri_string(), 'laporan') ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
    </a>
</aside>

<main class="main">

    <div class="mb-4">
        <h4 class="fw-bold"><?= esc($title) ?></h4>
        <small class="muted">Sistem Informasi Kantin Kampus</small>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
