<?= $this->extend('layouts/main') ?>

<?php
$page_heading  = $page_heading ?? 'Dashboard';
$page_subtitle = $page_subtitle ?? 'Overview & Management';
$kategoriList  = $kategori_list ?? [];
$chartLabels   = $chart_labels ?? ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
$chartValues   = $chart_values ?? [0, 0, 0, 0, 0, 0, 0];
?>

<?= $this->section('content') ?>
<style>
    .black-hero {
        background:
            radial-gradient(circle at 85% 20%, rgba(16, 185, 129, 0.16), transparent 45%),
            radial-gradient(circle at 15% 85%, rgba(99, 102, 241, 0.18), transparent 50%),
            linear-gradient(135deg, #090a0f 0%, #11131f 55%, #161929 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 22px 45px -18px rgba(0, 0, 0, 0.9);
    }

    .black-card {
        background: #0d0f18;
        border: 1px solid rgba(255, 255, 255, 0.07);
        box-shadow: 0 12px 28px -14px rgba(0, 0, 0, 0.85);
        transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .black-card-hover:hover {
        transform: translateY(-4px);
        border-color: rgba(255, 255, 255, 0.2);
        box-shadow: 0 18px 36px -14px rgba(0, 0, 0, 0.95);
    }

    .black-subcard {
        background: #07080d;
        border: 1px solid rgba(255, 255, 255, 0.06);
        transition: background 0.2s ease, border-color 0.2s ease;
    }

    .black-subcard:hover {
        background: #101320;
        border-color: rgba(255, 255, 255, 0.14);
    }
</style>

<!-- Hero Banner Hitam -->
<div class="black-hero rounded-3xl p-6 md:p-7 mb-7 relative overflow-hidden">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 relative z-10">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.06] border border-white/10 text-[11px] font-semibold tracking-wider text-zinc-300 mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> DARK MODE • KANTIN APP
            </div>
            <h3 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight flex items-center gap-2">
                Welcome to Kantin App <span>🖤</span>
            </h3>
            <p class="text-xs md:text-sm text-zinc-400 mt-1.5 max-w-2xl leading-relaxed">
                Kelola kategori, produk, transaksi, dan omzet kantin dengan tampilan hitam pekat yang tajam dan fokus.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="<?= base_url('transaksi') ?>"
                class="px-4 py-2.5 rounded-xl bg-white text-black font-semibold text-xs md:text-sm hover:bg-zinc-200 transition shadow-md">
                + Transaksi Baru
            </a>
            <a href="<?= base_url('laporan') ?>"
                class="px-4 py-2.5 rounded-xl bg-white/[0.06] hover:bg-white/[0.12] border border-white/10 text-zinc-200 font-medium text-xs md:text-sm transition">
                Lihat Laporan
            </a>
        </div>
    </div>
</div>

<!-- Overview Statistics Header -->
<div class="flex items-center justify-between mb-4">
    <div class="flex items-center gap-2.5">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <h4 class="text-base font-bold text-white tracking-tight">Overview Statistics</h4>
    </div>
    <span class="text-xs text-zinc-400">Update real-time dari database</span>
</div>

<!-- 4 Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
    <!-- Total Kategori -->
    <a href="<?= base_url('kategori') ?>" class="black-card black-card-hover rounded-2xl p-5 block">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-lg">
                🏷️
            </div>
            <span class="text-[11px] font-semibold px-3 py-1 rounded-full bg-indigo-500/15 text-indigo-300 border border-indigo-400/20">
                Kategori
            </span>
        </div>
        <p class="text-xs text-zinc-400 font-medium">Total Kategori</p>
        <p class="text-2xl md:text-3xl font-extrabold text-white mt-1 tabular-nums">
            <?= number_format((int) ($total_kategori ?? 0), 0, ',', '.') ?>
        </p>
    </a>

    <!-- Total Produk -->
    <a href="<?= base_url('produk') ?>" class="black-card black-card-hover rounded-2xl p-5 block">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-lg">
                📦
            </div>
            <span class="text-[11px] font-semibold px-3 py-1 rounded-full bg-amber-500/15 text-amber-300 border border-amber-400/20">
                Katalog
            </span>
        </div>
        <p class="text-xs text-zinc-400 font-medium">Total Produk</p>
        <p class="text-2xl md:text-3xl font-extrabold text-white mt-1 tabular-nums">
            <?= number_format((int) ($total_produk ?? 0), 0, ',', '.') ?>
        </p>
    </a>

    <!-- Total Transaksi -->
    <a href="<?= base_url('transaksi') ?>" class="black-card black-card-hover rounded-2xl p-5 block">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-lg">
                🛒
            </div>
            <span class="text-[11px] font-semibold px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-400/20">
                Order
            </span>
        </div>
        <p class="text-xs text-zinc-400 font-medium">Total Transaksi</p>
        <p class="text-2xl md:text-3xl font-extrabold text-white mt-1 tabular-nums">
            <?= number_format((int) ($total_transaksi ?? 0), 0, ',', '.') ?>
        </p>
    </a>

    <!-- Total Penjualan -->
    <a href="<?= base_url('laporan') ?>" class="black-card black-card-hover rounded-2xl p-5 block">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-lg">
                💳
            </div>
            <span class="text-[11px] font-semibold px-3 py-1 rounded-full bg-zinc-700/40 text-zinc-200 border border-white/15">
                Omzet
            </span>
        </div>
        <p class="text-xs text-zinc-400 font-medium">Total Penjualan</p>
        <p class="text-2xl md:text-3xl font-extrabold text-emerald-400 mt-1 tabular-nums">
            Rp <?= number_format((float) ($total_penjualan ?? 0), 0, ',', '.') ?>
        </p>
    </a>
</div>

<!-- Sales Activity Chart -->
<div class="black-card rounded-2xl p-6 mb-7">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h4 class="text-base md:text-lg font-bold text-white tracking-tight">Sales Activity</h4>
            <p class="text-xs text-zinc-400 mt-0.5">Tren penjualan 7 hari terakhir</p>
        </div>
        <span class="text-xs font-semibold px-3.5 py-1.5 rounded-full bg-white/[0.06] text-zinc-200 border border-white/10">
            Mingguan
        </span>
    </div>

    <div class="relative h-64 w-full">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<!-- Ringkasan Kategori Kantin -->
<div class="black-card rounded-2xl p-6">
    <div class="flex items-center justify-between gap-3 mb-4">
        <div>
            <h4 class="text-base font-bold text-white tracking-tight">Ringkasan Kategori Kantin</h4>
            <p class="text-xs text-zinc-400 mt-0.5">Daftar kategori aktif yang tersedia di sistem</p>
        </div>
        <a href="<?= base_url('kategori') ?>" class="text-xs font-semibold text-zinc-300 hover:text-white transition">
            Kelola Kategori →
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php if (! empty($kategoriList)): ?>
            <?php foreach ($kategoriList as $kat): ?>
                <div class="black-subcard p-4 rounded-2xl flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-11 h-11 rounded-xl bg-white/[0.05] border border-white/10 flex items-center justify-center text-xl shrink-0">
                            <?= esc($kat['ikon'] ?? '🍽️') ?>
                        </div>
                        <div class="truncate">
                            <p class="text-sm font-bold text-white truncate"><?= esc($kat['nama_kategori'] ?? '-') ?></p>
                            <p class="text-xs text-zinc-400">Kategori Kantin</p>
                        </div>
                    </div>
                    <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-400/20 shrink-0">
                        ● <?= esc($kat['status'] ?? 'Aktif') ?>
                    </span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-xs text-zinc-400 col-span-full py-4 text-center">Belum ada data kategori.</p>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function () {
        const canvas = document.getElementById('salesChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 250);
        gradient.addColorStop(0, 'rgba(255, 255, 255, 0.24)');
        gradient.addColorStop(1, 'rgba(255, 255, 255, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($chartLabels) ?>,
                datasets: [{
                    label: 'Penjualan',
                    data: <?= json_encode($chartValues) ?>,
                    borderColor: '#f4f4f5',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#090a0f',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#090a0f',
                        titleColor: '#ffffff',
                        bodyColor: '#e4e4e7',
                        borderColor: 'rgba(255, 255, 255, 0.16)',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function (context) {
                                const val = Number(context.raw || 0);
                                return 'Omzet: Rp ' + val.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.06)' },
                        ticks: { color: '#a1a1aa', font: { size: 12 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.06)' },
                        ticks: {
                            color: '#a1a1aa',
                            font: { size: 11 },
                            callback: function (value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    })();
</script>
<?= $this->endSection() ?>