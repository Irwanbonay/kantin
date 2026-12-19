<?= $this->extend('layouts/main') ?>

<?php
$page_heading  = 'Data Produk';
$page_subtitle = 'Kelola Produk Kantin Sesuai Kategori';
?>

<?= $this->section('content') ?>
<!-- Filter & Action Bar -->
<div class="card-surface rounded-2xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-wrap items-center gap-3 flex-1 min-w-[260px]">
        <div class="relative w-72">
            <span class="absolute left-3.5 top-2.5 text-slate-400 text-sm">🔍</span>
            <input type="text" id="searchProduk" onkeyup="filterProduk()" placeholder="Cari produk..."
                class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl pl-9 pr-4 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-indigo-500">
        </div>

        <select id="filterKategori" onchange="filterProduk()"
            class="bg-[#13162a] border border-[#2a3058] rounded-xl px-3.5 py-2 text-sm text-slate-300 focus:outline-none focus:border-indigo-500">
            <option value="">Semua Kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= esc(strtolower($k['nama_kategori'])) ?>"><?= esc($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="button" onclick="openProdukModal('add')"
        class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-medium text-sm px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-500/25 transition cursor-pointer">
        + Tambah Produk
    </button>
</div>

<!-- Summary Card -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="card-surface rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-indigo-500/15 border border-indigo-400/25 flex items-center justify-center text-indigo-300 text-xl">
            📦
        </div>
        <div>
            <p class="text-xs text-slate-400">Total Produk</p>
            <p class="text-2xl font-bold text-white mt-0.5"><?= (int) $total_produk ?></p>
        </div>
    </div>

    <div class="card-surface rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-purple-500/15 border border-purple-400/25 flex items-center justify-center text-purple-300 text-xl">
            🏷️
        </div>
        <div>
            <p class="text-xs text-slate-400">Jumlah Kategori</p>
            <p class="text-2xl font-bold text-white mt-0.5"><?= count($kategori) ?></p>
        </div>
    </div>
</div>

<!-- Table Produk -->
<div class="card-surface rounded-2xl p-6">
    <h3 class="text-base font-semibold text-white mb-5">Daftar Produk</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse" id="produkTable">
            <thead>
                <tr class="border-b border-[#2a3058] text-xs font-semibold text-slate-300">
                    <th class="py-3.5 px-4">No</th>
                    <th class="py-3.5 px-4">ID Produk</th>
                    <th class="py-3.5 px-4">Nama Produk</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4">Harga</th>
                    <th class="py-3.5 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#222746] text-sm">
                <?php $no = 1; foreach ($produk as $p): ?>
                <tr class="hover:bg-[#202544]/70 transition produk-row" data-kategori="<?= esc(strtolower($p['nama_kategori'] ?? '')) ?>">
                    <td class="py-4 px-4 text-slate-300"><?= $no++ ?></td>
                    <td class="py-4 px-4 text-indigo-300 font-medium">#<?= (int) $p['idproduk'] ?></td>
                    <td class="py-4 px-4 font-medium text-white nama-produk"><?= esc($p['nama_produk']) ?></td>
                    <td class="py-4 px-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-indigo-500/15 text-indigo-300 border border-indigo-400/25">
                            <?= esc($p['nama_kategori'] ?? '-') ?>
                        </span>
                    </td>
                    <td class="py-4 px-4 text-emerald-300 font-semibold">Rp <?= number_format((float) $p['harga'], 0, ',', '.') ?></td>
                    <td class="py-4 px-4">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick='openProdukModal("edit", <?= htmlspecialchars(json_encode($p), ENT_QUOTES, "UTF-8") ?>)'
                                class="w-8 h-8 rounded-lg bg-[#222746] hover:bg-indigo-600/30 border border-[#343b66] text-indigo-400 flex items-center justify-center transition cursor-pointer" title="Edit">
                                ✏️
                            </button>
                            <a href="<?= base_url('produk/delete/' . $p['idproduk']) ?>"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                class="w-8 h-8 rounded-lg bg-[#222746] hover:bg-rose-600/30 border border-[#343b66] text-rose-400 flex items-center justify-center transition" title="Hapus">
                                🗑️
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Produk -->
<div id="produkModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="card-surface rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-5">
            <h3 id="produkModalTitle" class="text-lg font-bold text-white">Tambah Produk</h3>
            <button type="button" onclick="closeProdukModal()" class="text-slate-400 hover:text-white text-xl cursor-pointer">&times;</button>
        </div>

        <form id="produkForm" method="POST" action="<?= base_url('produk/store') ?>" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Nama Produk</label>
                <input type="text" name="nama_produk" id="inputNamaProduk" required placeholder="Contoh: Nasi Goreng"
                    class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Kategori</label>
                <select name="id_kategori" id="inputKategoriProduk" required
                    class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= (int) $k['idkategori'] ?>"><?= esc($k['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Harga (Rp)</label>
                <input type="number" step="0.01" name="harga" id="inputHargaProduk" required min="0" placeholder="15000"
                    class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeProdukModal()"
                    class="px-4 py-2 rounded-xl border border-[#2a3058] text-sm text-slate-300 hover:bg-[#222746] cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 text-sm font-medium text-white shadow-lg cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function openProdukModal(mode, data = null) {
        const modal = document.getElementById('produkModal');
        const form  = document.getElementById('produkForm');
        const title = document.getElementById('produkModalTitle');

        if (mode === 'edit' && data) {
            title.innerText = 'Edit Produk';
            form.action = '<?= base_url('produk/update/') ?>' + data.idproduk;
            document.getElementById('inputNamaProduk').value = data.nama_produk || '';
            document.getElementById('inputKategoriProduk').value = data.id_kategori || '';
            document.getElementById('inputHargaProduk').value = data.harga || 0;
        } else {
            title.innerText = 'Tambah Produk';
            form.action = '<?= base_url('produk/store') ?>';
            form.reset();
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProdukModal() {
        const modal = document.getElementById('produkModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function filterProduk() {
        const q   = document.getElementById('searchProduk').value.toLowerCase();
        const kat = document.getElementById('filterKategori').value.toLowerCase();
        document.querySelectorAll('.produk-row').forEach(row => {
            const nama   = row.querySelector('.nama-produk').innerText.toLowerCase();
            const rowKat = (row.dataset.kategori || '').toLowerCase();
            row.style.display = (nama.includes(q) && (kat === '' || rowKat === kat)) ? '' : 'none';
        });
    }
</script>
<?= $this->endSection() ?>