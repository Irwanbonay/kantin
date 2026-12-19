<?= $this->extend('layouts/main') ?>

<?php
$page_heading  = 'Laporan';
$page_subtitle = 'Rekapitulasi Transaksi & Detail Produk Kantin';
?>

<?= $this->section('content') ?>
<style>
    @media print {
        body,
        .card-surface {
            background: #ffffff !important;
            color: #000000 !important;
            box-shadow: none !important;
        }

        .no-print,
        aside,
        nav,
        header,
        .sidebar {
            display: none !important;
        }

        .text-white,
        .text-slate-300,
        .text-slate-400,
        .text-indigo-300,
        .text-emerald-300 {
            color: #000000 !important;
        }

        table,
        th,
        td {
            border-color: #cbd5e1 !important;
        }
    }
</style>

<!-- Top Action -->
<div class="card-surface rounded-2xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-sm font-semibold text-white">Laporan Penjualan Kantin</p>
        <p class="text-xs text-slate-400">Diperbarui pada <?= date('d M Y, H:i') ?></p>
    </div>
    <button type="button" onclick="window.print()"
        class="no-print bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-medium text-sm px-5 py-2.5 rounded-xl shadow-lg transition cursor-pointer">
        🖨️ Cetak Laporan
    </button>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="card-surface rounded-2xl p-5">
        <p class="text-xs text-slate-400">Total Kategori</p>
        <p class="text-2xl font-bold text-white mt-1"><?= (int) ($total_kategori ?? 0) ?></p>
    </div>

    <div class="card-surface rounded-2xl p-5">
        <p class="text-xs text-slate-400">Total Produk</p>
        <p class="text-2xl font-bold text-white mt-1"><?= (int) ($total_produk ?? 0) ?></p>
    </div>

    <div class="card-surface rounded-2xl p-5">
        <p class="text-xs text-slate-400">Total Transaksi</p>
        <p class="text-2xl font-bold text-white mt-1"><?= (int) ($total_transaksi ?? 0) ?></p>
    </div>

    <div class="card-surface rounded-2xl p-5">
        <p class="text-xs text-slate-400">Total Penjualan</p>
        <p class="text-2xl font-bold text-emerald-300 mt-1">Rp <?= number_format((float) ($total_penjualan ?? 0), 0, ',', '.') ?></p>
    </div>
</div>

<!-- Tabel Rekap Detail -->
<div class="card-surface rounded-2xl p-6">
    <h3 class="text-base font-semibold text-white mb-5">Rekap Detail Transaksi</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#2a3058] text-xs font-semibold text-slate-300">
                    <th class="py-3 px-4">No</th>
                    <th class="py-3 px-4">ID Trx</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Produk</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Jumlah</th>
                    <th class="py-3 px-4">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#222746] text-sm">
                <?php if (!empty($rekap)): ?>
                    <?php $no = 1; $grandTotal = 0; foreach ($rekap as $r): ?>
                        <?php
                            $jml = (int) ($r['jumlah'] ?? 0);
                            $sub = (float) ($r['subtotal'] ?? 0);
                            $grandTotal += $sub;
                        ?>
                        <tr class="hover:bg-[#202544]/70 transition">
                            <td class="py-3.5 px-4 text-slate-300"><?= $no++ ?></td>
                            <td class="py-3.5 px-4 text-indigo-300 font-medium">#<?= esc($r['id_transaksi'] ?? '-') ?></td>
                            <td class="py-3.5 px-4 text-slate-300 text-xs"><?= esc($r['tanggal'] ?? '-') ?></td>
                            <td class="py-3.5 px-4 text-white font-medium"><?= esc($r['nama_produk'] ?? '-') ?></td>
                            <td class="py-3.5 px-4 text-slate-300"><?= esc($r['nama_kategori'] ?? '-') ?></td>
                            <td class="py-3.5 px-4 text-slate-300"><?= $jml ?></td>
                            <td class="py-3.5 px-4 text-emerald-300 font-semibold">Rp <?= number_format($sub, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="border-t-2 border-[#2a3058] font-bold text-white">
                        <td colspan="6" class="py-3.5 px-4 text-right">Total Keseluruhan</td>
                        <td class="py-3.5 px-4 text-emerald-300">Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400 text-xs">Belum ada data detail transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>