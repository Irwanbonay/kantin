<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin App | <?= esc($title ?? 'Dashboard') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at 85% 6%, rgba(99, 102, 241, 0.14), transparent 36%),
                radial-gradient(circle at 12% 92%, rgba(16, 185, 129, 0.08), transparent 38%),
                #06070c;
            color: #e4e4e7;
        }
        .sidebar-bg {
            background:
                radial-gradient(circle at 18% 0%, rgba(124, 92, 255, 0.18), transparent 45%),
                radial-gradient(circle at 80% 95%, rgba(56, 189, 248, 0.08), transparent 45%),
                linear-gradient(180deg, #0b0d17 0%, #06070c 100%);
        }
        .brand-glow {
            box-shadow: 0 8px 24px rgba(124, 92, 255, 0.42), 0 0 0 1px rgba(255, 255, 255, 0.18), inset 0 1px 1px rgba(255, 255, 255, 0.4);
        }
        .nav-item {
            position: relative;
            transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .nav-item:hover {
            transform: translateX(4px);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.06);
        }
        .nav-icon-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06);
            transition: all 0.2s ease;
        }
        .nav-item:hover .nav-icon-box {
            border-color: rgba(129, 140, 248, 0.45);
            background: rgba(99, 102, 241, 0.18);
            transform: scale(1.04);
        }
        .card-surface {
            background: linear-gradient(180deg, rgba(18, 21, 36, 0.94) 0%, rgba(11, 13, 23, 0.98) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.04);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }
        .card-surface:hover {
            border-color: rgba(129, 140, 248, 0.34);
            box-shadow: 0 20px 42px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(129, 140, 248, 0.12);
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .active-nav {
            background: linear-gradient(90deg, rgba(79, 108, 247, 0.32) 0%, rgba(124, 58, 237, 0.16) 100%);
            box-shadow: 0 10px 26px rgba(79, 108, 247, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(129, 140, 248, 0.42);
        }
        .active-nav::before {
            content: "";
            position: absolute;
            left: 2px;
            top: 8px;
            bottom: 8px;
            width: 3px;
            border-radius: 999px;
            background: linear-gradient(180deg, #818cf8 0%, #38bdf8 100%);
            box-shadow: 0 0 10px rgba(129, 140, 248, 0.8);
        }
        .active-nav .nav-icon-box {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-color: rgba(255, 255, 255, 0.28);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.45);
        }
        .hero-card {
            background:
                radial-gradient(circle at 90% 18%, rgba(168, 85, 247, 0.34), transparent 44%),
                radial-gradient(circle at 18% 85%, rgba(56, 189, 248, 0.18), transparent 46%),
                linear-gradient(120deg, #0d1021 0%, #1c224d 52%, #2e1d59 100%);
            border: 1px solid rgba(165, 180, 252, 0.24);
            box-shadow: 0 20px 44px rgba(0, 0, 0, 0.75);
        }
    </style>
</head>
<body class="flex min-h-screen selection:bg-indigo-500/30 selection:text-indigo-200">

    <!-- Sidebar -->
    <aside class="w-64 sidebar-bg border-r border-white/[0.08] flex flex-col justify-between p-5 shrink-0">
        <div>
            <!-- Brand Header -->
            <div class="flex items-center gap-3 mb-7 p-2.5 rounded-2xl bg-white/[0.035] border border-white/[0.09] shadow-lg shadow-black/40 backdrop-blur-sm">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-400 via-indigo-500 to-purple-600 flex items-center justify-center text-xl brand-glow shrink-0">
                    🏪
                </div>
                <div class="min-w-0">
                    <h1 class="font-extrabold text-white tracking-wide text-sm truncate">KANTIN APP</h1>
                    <p class="text-[9.5px] font-semibold text-indigo-300/80 tracking-wider uppercase leading-snug mt-0.5">
                        Smart Management System
                    </p>
                </div>
            </div>

            <!-- Menu Label -->
            <div class="flex items-center justify-between px-2 mb-3">
                <span class="text-[11px] font-bold text-zinc-400 uppercase tracking-widest">Main Menu</span>
                <span class="h-[1px] flex-1 bg-gradient-to-r from-white/15 to-transparent ml-3"></span>
            </div>

            <?php $menu = $active_menu ?? ''; ?>
            <nav class="space-y-2">
                <a href="<?= base_url('dashboard') ?>"
                   class="nav-item flex items-center justify-between px-3 py-2.5 rounded-2xl text-sm font-medium <?= $menu === 'dashboard' ? 'text-white active-nav' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                    <div class="flex items-center gap-3">
                        <span class="nav-icon-box w-9 h-9 rounded-xl flex items-center justify-center text-base">⊞</span>
                        <span>Dashboard</span>
                    </div>
                    <?php if ($menu === 'dashboard'): ?>
                        <span class="w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.9)]"></span>
                    <?php endif; ?>
                </a>

                <a href="<?= base_url('kategori') ?>"
                   class="nav-item flex items-center justify-between px-3 py-2.5 rounded-2xl text-sm font-medium <?= $menu === 'kategori' ? 'text-white active-nav' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                    <div class="flex items-center gap-3">
                        <span class="nav-icon-box w-9 h-9 rounded-xl flex items-center justify-center text-base">🏷️</span>
                        <span>Kategori</span>
                    </div>
                    <?php if ($menu === 'kategori'): ?>
                        <span class="w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.9)]"></span>
                    <?php endif; ?>
                </a>

                <a href="<?= base_url('produk') ?>"
                   class="nav-item flex items-center justify-between px-3 py-2.5 rounded-2xl text-sm font-medium <?= $menu === 'produk' ? 'text-white active-nav' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                    <div class="flex items-center gap-3">
                        <span class="nav-icon-box w-9 h-9 rounded-xl flex items-center justify-center text-base">📦</span>
                        <span>Data Produk</span>
                    </div>
                    <?php if ($menu === 'produk'): ?>
                        <span class="w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.9)]"></span>
                    <?php endif; ?>
                </a>

                <a href="<?= base_url('transaksi') ?>"
                   class="nav-item flex items-center justify-between px-3 py-2.5 rounded-2xl text-sm font-medium <?= $menu === 'transaksi' ? 'text-white active-nav' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                    <div class="flex items-center gap-3">
                        <span class="nav-icon-box w-9 h-9 rounded-xl flex items-center justify-center text-base">🛒</span>
                        <span>Transaksi</span>
                    </div>
                    <?php if ($menu === 'transaksi'): ?>
                        <span class="w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.9)]"></span>
                    <?php endif; ?>
                </a>

                <a href="<?= base_url('laporan') ?>"
                   class="nav-item flex items-center justify-between px-3 py-2.5 rounded-2xl text-sm font-medium <?= $menu === 'laporan' ? 'text-white active-nav' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                    <div class="flex items-center gap-3">
                        <span class="nav-icon-box w-9 h-9 rounded-xl flex items-center justify-center text-base">📊</span>
                        <span>Laporan</span>
                    </div>
                    <?php if ($menu === 'laporan'): ?>
                        <span class="w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.9)]"></span>
                    <?php endif; ?>
                </a>

                <!-- Menu Logout di Sidebar -->
                <div class="pt-3 mt-3 border-t border-white/[0.08]">
                    <a href="<?= base_url('logout') ?>"
                       onclick="return confirm('Yakin ingin keluar dari Kantin App?')"
                       class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-2xl text-sm font-medium text-rose-300/90 hover:text-rose-200 bg-rose-500/[0.06] hover:bg-rose-500/[0.14] border border-rose-500/20 hover:border-rose-400/35">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center text-base bg-rose-500/15 border border-rose-400/25 text-rose-300 shrink-0">🚪</span>
                        <span>Logout</span>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Footer Sidebar -->
        <div class="p-3.5 rounded-2xl bg-white/[0.03] border border-white/[0.08] text-[11px] text-zinc-400 mt-6">
            <div class="flex items-center justify-between mb-1">
                <span class="font-semibold text-zinc-200">© Kantin App • 2026</span>
                <span class="px-2 py-0.5 rounded-full text-[9px] font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-400/25">
                    v1.0
                </span>
            </div>
            <p class="text-[10.5px] text-zinc-500">Designed for smarter business</p>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-7 md:p-8 overflow-y-auto">
        <header class="flex flex-wrap justify-between items-center gap-4 mb-7 pb-4 border-b border-white/[0.06]">
            <div>
                <h2 class="text-2xl font-bold text-white tracking-tight"><?= esc($page_heading ?? $title ?? 'Dashboard') ?></h2>
                <p class="text-sm text-zinc-400 mt-0.5"><?= esc($page_subtitle ?? 'Overview & Management') ?></p>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-emerald-500/[0.08] border border-emerald-400/20 text-xs font-medium text-emerald-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sistem Aktif
                </div>

                <a href="<?= base_url('logout') ?>"
                   onclick="return confirm('Yakin ingin keluar dari Kantin App?')"
                   class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-2xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/25 hover:border-rose-400/40 text-xs sm:text-sm font-semibold text-rose-300 hover:text-rose-200 transition">
                    <span>🚪</span>
                    <span class="hidden md:inline">Logout</span>
                </a>

                <div class="flex items-center gap-3 card-surface px-4 py-2 rounded-2xl">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 via-purple-600 to-fuchsia-500 flex items-center justify-center text-white font-semibold text-sm shadow-md shadow-indigo-950">
                        👤
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white leading-tight"><?= esc(session()->get('role') ?? 'Administrator') ?></p>
                        <p class="text-xs text-zinc-400">Management Panel</p>
                    </div>
                </div>
            </div>
        </header>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-sm flex justify-between items-center">
                <span>✅ <?= esc(session()->getFlashdata('success')) ?></span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-200 hover:text-white text-lg leading-none">&times;</button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->renderSection('scripts') ?>
</body>
</html>