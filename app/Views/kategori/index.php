<?= $this->extend('layouts/main') ?>

<?php
$page_heading  = 'Kategori';
$page_subtitle = 'Kelola Kategori Produk Kantin';
?>

<?= $this->section('content') ?>
<!-- Search & Action Bar -->
<div class="card-surface rounded-2xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
    <div class="relative w-72">
        <span class="absolute left-3.5 top-2.5 text-slate-400 text-sm">🔍</span>
        <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari kategori..."
            class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl pl-9 pr-4 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-indigo-500">
    </div>

    <button type="button" onclick="openModal('add')"
        class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-medium text-sm px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-500/25 transition cursor-pointer">
        + Tambah Kategori
    </button>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="card-surface rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-blue-500/15 border border-blue-500/30 flex items-center justify-center text-blue-400 text-xl">
            🏷️
        </div>
        <div>
            <p class="text-xs text-slate-400">Total Kategori</p>
            <p class="text-2xl font-bold text-white mt-0.5"><?= (int) $total_kategori ?></p>
        </div>
    </div>

    <div class="card-surface rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 text-xl">
            🛡️
        </div>
        <div>
            <p class="text-xs text-slate-400">Kategori Aktif</p>
            <p class="text-2xl font-bold text-white mt-0.5"><?= (int) $kategori_aktif ?></p>
        </div>
    </div>

    <div class="card-surface rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-purple-500/15 border border-purple-500/30 flex items-center justify-center text-purple-400 text-xl">
            📦
        </div>
        <div>
            <p class="text-xs text-slate-400">Produk Terkait</p>
            <p class="text-2xl font-bold text-white mt-0.5"><?= (int) $produk_terkait ?></p>
        </div>
    </div>
</div>

<!-- Table Section -->
<div class="card-surface rounded-2xl p-6">
    <h3 class="text-base font-semibold text-white mb-5">Daftar Kategori</h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse" id="kategoriTable">
            <thead>
                <tr class="border-b border-[#2a3058] text-xs font-semibold text-slate-300">
                    <th class="py-3.5 px-4">No</th>
                    <th class="py-3.5 px-4">ID Kategori</th>
                    <th class="py-3.5 px-4">Nama Kategori</th>
                    <th class="py-3.5 px-4">Ikon</th>
                    <th class="py-3.5 px-4">Jumlah Produk</th>
                    <th class="py-3.5 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#222746] text-sm">
                <?php
                $no = 1;
                $icons = ['makanan' => '🍛', 'minuman' => '🥤', 'cemilan' => '🍪', 'snack' => '🍪'];
                foreach ($kategori as $row):
                    $ikon = $icons[strtolower(trim($row['nama_kategori']))] ?? '🍽️';
                ?>
                <tr class="hover:bg-[#202544]/70 transition kategori-row">
                    <td class="py-4 px-4 text-slate-300"><?= $no++ ?></td>
                    <td class="py-4 px-4 text-indigo-300 font-medium">#<?= (int) $row['idkategori'] ?></td>
                    <td class="py-4 px-4 font-medium text-white nama-kategori"><?= esc($row['nama_kategori']) ?></td>
                    <td class="py-4 px-4 text-2xl"><?= $ikon ?></td>
                    <td class="py-4 px-4 text-slate-300"><?= (int) $row['jumlah_produk'] ?> Produk</td>
                    <td class="py-4 px-4">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick='openModal("edit", <?= htmlspecialchars(json_encode($row), ENT_QUOTES, "UTF-8") ?>)'
                                class="w-8 h-8 rounded-lg bg-[#222746] hover:bg-indigo-600/30 border border-[#343b66] text-indigo-400 flex items-center justify-center transition cursor-pointer" title="Edit">
                                ✏️
                            </button>
                            <a href="<?= base_url('kategori/delete/' . $row['idkategori']) ?>"
                                onclick="return confirm('Yakin ingin menghapus kategori ini?')"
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

<!-- Modal Tambah / Edit Kategori -->
<div id="kategoriModal" class="fixed inset-0 bg-black/65 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="card-surface rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-5">
            <h3 id="modalTitle" class="text-lg font-bold text-white">Tambah Kategori</h3>
            <button type="button" onclick="closeModal()" class="text-slate-400 hover:text-white text-xl cursor-pointer">&times;</button>
        </div>

        <form id="kategoriForm" method="POST" action="<?= base_url('kategori/store') ?>" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="inputNama" required placeholder="Contoh: Makanan"
                    class="w-full bg-[#13162a] border border-[#2a3058] rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeModal()"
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
    function openModal(mode, data = null) {
        const modal = document.getElementById('kategoriModal');
        const form  = document.getElementById('kategoriForm');
        const title = document.getElementById('modalTitle');

        if (mode === 'edit' && data) {
            title.innerText = 'Edit Kategori';
            form.action = '<?= base_url('kategori/update/') ?>' + data.idkategori;
            document.getElementById('inputNama').value = data.nama_kategori || '';
        } else {
            title.innerText = 'Tambah Kategori';
            form.action = '<?= base_url('kategori/store') ?>';
            form.reset();
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('kategoriModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('.kategori-row').forEach(row => {
            const nama = row.querySelector('.nama-kategori').innerText.toLowerCase();
            row.style.display = nama.includes(search) ? '' : 'none';
        });
    }
</script>
<?= $this->endSection() ?>