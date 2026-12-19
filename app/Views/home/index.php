<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin App | Smart Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at 80% 10%, rgba(99, 102, 241, 0.18), transparent 38%),
                radial-gradient(circle at 15% 88%, rgba(16, 185, 129, 0.10), transparent 40%),
                #06070c;
            color: #e4e4e7;
        }
        .glass-nav {
            background: rgba(9, 11, 20, 0.78);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .hero-box {
            background:
                radial-gradient(circle at 88% 20%, rgba(124, 58, 237, 0.30), transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(56, 189, 248, 0.16), transparent 45%),
                linear-gradient(135deg, #0b0d18 0%, #141830 55%, #1d1538 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.75);
        }
        .feature-card {
            background: linear-gradient(180deg, rgba(18, 21, 36, 0.92) 0%, rgba(10, 12, 21, 0.98) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            border-color: rgba(129, 140, 248, 0.36);
            box-shadow: 0 18px 38px rgba(0, 0, 0, 0.8);
        }
        .brand-badge {
            box-shadow: 0 8px 24px rgba(124, 92, 255, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.35);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col selection:bg-indigo-500/30 selection:text-indigo-200">

    <!-- Navbar -->
    <header class="glass-nav sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-18 py-3.5 flex items-center justify-between gap-4">
            <a href="<?= base_url('/') ?>" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-400 via-indigo-500 to-purple-600 flex items-center justify-center text-lg brand-badge">
                    🏪
                </div>
                <div>
                    <span class="font-extrabold text-white tracking-wide text-sm block leading-none">KANTIN APP</span>
                    <span class="text-[10px] font-semibold text-indigo-300/80 tracking-wider uppercase">Smart Management System</span>
                </div>
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <a href="<?= base_url('dashboard') ?>"
                   class="hidden sm:inline-flex px-4 py-2 rounded-xl text-xs sm:text-sm font-medium text-zinc-300 hover:text-white bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 transition">
                    Dashboard
                </a>
                <a href="<?= base_url('login') ?>"
                   class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 via-purple-600 to-indigo-600 hover:brightness-110 shadow-lg shadow-indigo-950/70 transition">
                    Masuk / Login
                </a>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-5 sm:px-8 py-10 sm:py-14">
        <!-- Hero -->
        <section class="hero-box rounded-3xl p-7 sm:p-11 mb-10 relative overflow-hidden">
            <div class="max-w-3xl relative z-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/[0.07] border border-white/15 text-xs font-medium text-indigo-200 mb-5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sistem Kasir, Stok &amp; Laporan Kantin Terpadu
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    Kelola Operasional Kantin Lebih Cepat &amp; Terstruktur
                </h1>

                <p class="text-sm sm:text-base text-zinc-300/90 mt-4 leading-relaxed max-w-2xl">
                    Pantau kategori menu, data produk, transaksi penjualan harian, hingga rekap laporan siap cetak dalam satu panel hitam modern yang ringan dan mudah digunakan.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 mt-7">
                    <a href="<?= base_url('login') ?>"
                       class="px-6 py-3 rounded-xl bg-white text-zinc-950 font-bold text-sm hover:bg-zinc-200 transition shadow-lg">
                        Login ke Sistem →
                    </a>
                    <a href="<?= base_url('transaksi') ?>"
                       class="px-5 py-3 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 text-white font-semibold text-sm transition">
                        Mulai Transaksi
                    </a>
                </div>
            </div>
        </section>

        <!-- Fitur Utama -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="feature-card rounded-2xl p-6">
                <div class="w-11 h-11 rounded-xl bg-indigo-500/15 border border-indigo-400/25 flex items-center justify-center text-xl mb-4">
                    📦
                </div>
                <h2 class="text-base font-bold text-white">Manajemen Kategori &amp; Produk</h2>
                <p class="text-xs sm:text-sm text-zinc-400 mt-1.5 leading-relaxed">
                    Atur daftar makanan, minuman, dan snack lengkap dengan harga serta ketersediaan katalog.
                </p>
            </div>

            <div class="feature-card rounded-2xl p-6">
                <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-400/25 flex items-center justify-center text-xl mb-4">
                    🛒
                </div>
                <h2 class="text-base font-bold text-white">Transaksi &amp; Tren Real-Time</h2>
                <p class="text-xs sm:text-sm text-zinc-400 mt-1.5 leading-relaxed">
                    Catat pesanan pelanggan dan pantau pergerakan omzet serta grafik aktivitas penjualan mingguan.
                </p>
            </div>

            <div class="feature-card rounded-2xl p-6">
                <div class="w-11 h-11 rounded-xl bg-purple-500/15 border border-purple-400/25 flex items-center justify-center text-xl mb-4">
                    📊
                </div>
                <h2 class="text-base font-bold text-white">Rekap Laporan Siap Cetak</h2>
                <p class="text-xs sm:text-sm text-zinc-400 mt-1.5 leading-relaxed">
                    Lihat detail transaksi per item dan cetak laporan penjualan kapan saja langsung dari browser.
                </p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-white/[0.07] py-5 px-5 text-center text-xs text-zinc-500">
        © Kantin App • 2026 — Smart Management System
    </footer>
</body>
</html>