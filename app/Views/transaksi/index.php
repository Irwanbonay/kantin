<?= $this->extend('layouts/main') ?>

<?php
$page_heading  = 'Transaksi';
$page_subtitle = 'Catat Transaksi & Detail Produk Kantin';
?>

<?= $this->section('content') ?>
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="card-surface rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-500/15 border border-emerald-400/25 flex items-center justify-center text-emerald-300 text-xl">
            🛒
        </div>
        <div>
            <p class="text-xs text-slate-400">Total Transaksi</p>
            <p class="text-2xl font-bold text-white mt-0.5"><?= (int) $total_transaksi ?></p>
        </div>
    </div>

    <div class="card-surface rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-indigo-500/15 border border-indigo-400/25 flex items-center justify-center text-indigo-300 text-xl">
            📦
        </div>
        <div>
            <p class="text-xs text-slate-400">Jumlah Item Terjual</p>
            <p class="text-2xl font-bold text-white mt-0.5"><?= (int) $total_item ?></p>
        </div>
    </div>

    <div class="card-surface rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-purple-500/15 border border-purple-400/25 flex items-center justify-center text-purple-300 text-xl">
            💳
        </div>
        <div>
            <p class="text-xs text-slate-400">Total Penjualan</p>
            <p class="text-2xl font-bold text-white mt-0.5">Rp <?= number_format((float) $total_omzet, 0, ',', '.') ?></p>
        </div>
    </div>
</div>

<!-- Form & History -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Input Transaksi -->
    <div class="card-surface rounded-2xl p-6 h-fit">
        <h3 class="text-base font-semibold text-white mb-4">Input Transaksi Baru</h3>

        <form method="POST" action="<?= base_url('transaksi/store') ?>" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">ID Pengguna</label>
                <input type="text" name="id_pengguna" value="admin" required
                    class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Produk</label>
                <select name="id_produk" id="pilihProduk" onchange="hitungTotal()" required
                    class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                    <?php foreach ($produk as $p): ?>
                        <?php
                        $pid = $p['idproduk'] ?? ($p[$pk_produk] ?? ($p['id'] ?? 0));
                        $hargaP = (float) ($p['harga'] ?? ($p['harga_jual'] ?? 0));
                        ?>
                        <option value="<?= (int) $pid ?>" data-harga="<?= $hargaP ?>">
                            <?= esc($p['nama_produk'] ?? 'Produk') ?> (Rp <?= number_format($hargaP, 0, ',', '.') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Jumlah</label>
                <input type="number" name="jumlah" id="inputJumlah" min="1" value="1" oninput="hitungTotal()" required
                    class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div class="p-3.5 rounded-xl bg-[#13162a] border border-[#2a3058] flex items-center justify-between">
                <span class="text-xs text-slate-400">Total Bayar</span>
                <span id="estimasiTotal" class="text-base font-bold text-emerald-400">Rp 0</span>
            </div>

            <button type="submit"
                class="w-full py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-sm font-semibold text-white shadow-lg transition cursor-pointer">
                + Simpan Transaksi
            </button>
        </form>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="lg:col-span-2 card-surface rounded-2xl p-6">
        <h3 class="text-base font-semibold text-white mb-5">Riwayat Transaksi</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#2a3058] text-xs font-semibold text-slate-300">
                        <th class="py-3 px-3">ID</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Pengguna</th>
                        <th class="py-3 px-3">Detail Item</th>
                        <th class="py-3 px-3">Total</th>
                        <th class="py-3 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#222746] text-sm">
                    <?php if (!empty($transaksi)): ?>
                        <?php foreach ($transaksi as $t): ?>
                            <?php $tid = $t['id_transaksi'] ?? ($t['id'] ?? 0); ?>
                            <tr class="hover:bg-[#202544]/70 transition">
                                <td class="py-3.5 px-3 text-indigo-300 font-medium">#<?= (int) $tid ?></td>
                                <td class="py-3.5 px-3 text-slate-300 text-xs"><?= esc($t['tanggal'] ?? '-') ?></td>
                                <td class="py-3.5 px-3 text-slate-200"><?= esc($t['id_pengguna'] ?? '-') ?></td>
                                <td class="py-3.5 px-3 text-slate-300 text-xs"><?= esc($t['ringkasan_produk'] ?? '-') ?></td>
                                <td class="py-3.5 px-3 text-emerald-300 font-semibold">Rp <?= number_format((float) ($t['total'] ?? ($t['total_harga'] ?? 0)), 0, ',', '.') ?></td>
                                <td class="py-3.5 px-3">
                                    <a href="<?= base_url('transaksi/delete/' . $tid) ?>"
                                        onclick="return confirm('Hapus transaksi ini?')"
                                        class="w-8 h-8 rounded-lg bg-[#222746] hover:bg-rose-600/30 border border-[#343b66] text-rose-400 inline-flex items-center justify-center transition" title="Hapus">
                                        🗑️
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 text-xs">Belum ada transaksi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function hitungTotal() {
        const select = document.getElementById('pilihProduk');
        if (!select || select.options.length === 0) return;
        const jumlah = parseInt(document.getElementById('inputJumlah').value || 1, 10);
        const opt    = select.options[select.selectedIndex];
        const harga  = opt ? parseFloat(opt.dataset.harga || 0) : 0;
        const total  = harga * Math.max(1, jumlah);
        document.getElementById('estimasiTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }
    hitungTotal();
</script>
<?= $this->endSection() ?>