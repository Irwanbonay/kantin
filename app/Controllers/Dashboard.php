<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // 1. Ambil daftar kategori jika tabel 'kategori' ada
        $kategoriList  = [];
        $totalKategori = 0;

        if ($db->tableExists('kategori')) {
            $rawKategori   = $db->table('kategori')->get()->getResultArray();
            $totalKategori = count($rawKategori);

            foreach ($rawKategori as $row) {
                $kategoriList[] = [
                    'nama_kategori' => $row['nama_kategori'] ?? $row['nama'] ?? '-',
                    'ikon'          => $row['ikon'] ?? $row['icon'] ?? '🍽️',
                    'status'        => $row['status'] ?? 'Aktif',
                ];
            }
        }

        // 2. Hitung total produk jika tabel 'produk' ada
        $totalProduk = 0;
        if ($db->tableExists('produk')) {
            $totalProduk = (int) $db->table('produk')->countAll();
        }

        // 3. Ambil transaksi & hitung total penjualan + tren 7 hari terakhir
        $totalTransaksi = 0;
        $totalPenjualan = 0.0;
        $salesByDate    = [];

        if ($db->tableExists('transaksi')) {
            $allTrx         = $db->table('transaksi')->get()->getResultArray();
            $totalTransaksi = count($allTrx);

            foreach ($allTrx as $trx) {
                $nominal = (float) (
                    $trx['total_harga']
                    ?? $trx['total_bayar']
                    ?? $trx['subtotal']
                    ?? $trx['total']
                    ?? $trx['harga']
                    ?? 0
                );

                $rawDate = $trx['tanggal'] ?? $trx['tgl_transaksi'] ?? $trx['created_at'] ?? '';
                $totalPenjualan += $nominal;

                if (! empty($rawDate)) {
                    $ts = strtotime((string) $rawDate);
                    if ($ts !== false) {
                        $tglKey = date('Y-m-d', $ts);
                        $salesByDate[$tglKey] = ($salesByDate[$tglKey] ?? 0.0) + $nominal;
                    }
                }
            }
        }

        // Fallback ke tabel detail jika total penjualan masih 0 namun ada transaksi
        if ($totalPenjualan <= 0 && $totalTransaksi > 0) {
            foreach (['detail_transaksi', 'transaksi_detail', 'detail_penjualan'] as $tabelDetail) {
                if ($db->tableExists($tabelDetail)) {
                    $detailRows = $db->table($tabelDetail)->get()->getResultArray();
                    foreach ($detailRows as $d) {
                        $sub = (float) ($d['subtotal'] ?? $d['total_harga'] ?? $d['total'] ?? 0);
                        $totalPenjualan += $sub;

                        $dDate = $d['tanggal'] ?? $d['created_at'] ?? '';
                        if (! empty($dDate)) {
                            $ts = strtotime((string) $dDate);
                            if ($ts !== false) {
                                $tglKey = date('Y-m-d', $ts);
                                $salesByDate[$tglKey] = ($salesByDate[$tglKey] ?? 0.0) + $sub;
                            }
                        }
                    }
                    break;
                }
            }
        }

        // 4. Susun 7 hari terakhir (Sen - Min / H-6 s.d. hari ini)
        $hariIndo = [
            'Mon' => 'Sen',
            'Tue' => 'Sel',
            'Wed' => 'Rab',
            'Thu' => 'Kam',
            'Fri' => 'Jum',
            'Sat' => 'Sab',
            'Sun' => 'Min',
        ];

        $chartLabels = [];
        $chartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $ts      = strtotime("-{$i} days");
            $tglKey  = date('Y-m-d', $ts);
            $hariEng = date('D', $ts);

            $chartLabels[] = $hariIndo[$hariEng] ?? $hariEng;
            $chartValues[] = (float) ($salesByDate[$tglKey] ?? 0.0);
        }

        return view('dashboard/index', [
            'title'           => 'Dashboard',
            'total_kategori'  => $totalKategori,
            'total_produk'    => $totalProduk,
            'total_transaksi' => $totalTransaksi,
            'total_penjualan' => $totalPenjualan,
            'chart_labels'    => $chartLabels,
            'chart_values'    => $chartValues,
            'kategori_list'   => $kategoriList,
        ]);
    }
}