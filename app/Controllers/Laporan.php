<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;

class Laporan extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $kategoriModel  = new KategoriModel();
        $produkModel    = new ProdukModel();
        $transaksiModel = new TransaksiModel();

        // Cek apakah ada tabel detail transaksi; jika tidak, ambil dari tabel transaksi
        $tabelDetail = null;
        foreach (['detail_transaksi', 'transaksi_detail', 'detail_penjualan'] as $kandidat) {
            if ($db->tableExists($kandidat)) {
                $tabelDetail = $kandidat;
                break;
            }
        }

        $rawRows = [];
        if ($tabelDetail !== null) {
            $builder = $db->table($tabelDetail . ' d');
            if ($db->tableExists('transaksi')) {
                $builder->join('transaksi t', 't.id = d.transaksi_id', 'left');
            }
            if ($db->tableExists('produk')) {
                $builder->join('produk p', 'p.id = d.produk_id', 'left');
            }
            if ($db->tableExists('kategori')) {
                $builder->join('kategori k', 'k.id = p.kategori_id', 'left');
            }
            $rawRows = $builder->select('d.*')->get()->getResultArray();
        }

        if (empty($rawRows) && $db->tableExists('transaksi')) {
            $builder = $db->table('transaksi t');
            if ($db->tableExists('produk')) {
                $builder->join('produk p', 'p.id = t.produk_id', 'left');
            }
            if ($db->tableExists('kategori')) {
                $builder->join('kategori k', 'k.id = p.kategori_id', 'left');
            }
            $rawRows = $builder->select('t.*')->get()->getResultArray();
        }

        $rekap = [];
        $totalPenjualan = 0;

        foreach ($rawRows as $r) {
            $jumlah   = (int) ($r['jumlah'] ?? $r['qty'] ?? $r['kuantitas'] ?? 1);
            $harga    = (float) ($r['harga'] ?? $r['harga_satuan'] ?? 0);
            $subtotal = (float) ($r['subtotal'] ?? $r['total_harga'] ?? $r['total_bayar'] ?? $r['total'] ?? ($jumlah * $harga));

            $totalPenjualan += $subtotal;

            $rekap[] = [
                'id_transaksi'  => $r['transaksi_id'] ?? $r['id_transaksi'] ?? $r['id'] ?? 0,
                'tanggal'       => $r['tanggal'] ?? $r['tgl_transaksi'] ?? $r['created_at'] ?? '-',
                'nama_produk'   => $r['nama_produk'] ?? $r['produk'] ?? '-',
                'nama_kategori' => $r['nama_kategori'] ?? $r['kategori'] ?? '-',
                'jumlah'        => $jumlah,
                'subtotal'      => $subtotal,
            ];
        }

        return view('laporan/index', [
            'total_kategori'  => $kategoriModel->countAllResults(),
            'total_produk'    => $produkModel->countAllResults(),
            'total_transaksi' => $transaksiModel->countAllResults(),
            'total_penjualan' => $totalPenjualan,
            'rekap'           => $rekap,
        ]);
    }
}