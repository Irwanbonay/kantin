<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Transaksi extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function getProdukPk(): string
    {
        $fields = $this->db->getFieldNames('produk');
        if (in_array('idproduk', $fields)) {
            return 'idproduk';
        }
        return in_array('id_produk', $fields) ? 'id_produk' : 'id';
    }

    private function getTransaksiPk(): string
    {
        if (! $this->db->tableExists('transaksi')) {
            return 'id_transaksi';
        }
        $fields = $this->db->getFieldNames('transaksi');
        if (in_array('id_transaksi', $fields)) {
            return 'id_transaksi';
        }
        return in_array('idtransaksi', $fields) ? 'idtransaksi' : 'id';
    }

    private function getDetailFkTransaksi(): ?string
    {
        if (! $this->db->tableExists('detail_transaksi')) {
            return null;
        }
        $fields = $this->db->getFieldNames('detail_transaksi');
        foreach (['id_transaksi', 'idtransaksi', 'transaksi_id'] as $col) {
            if (in_array($col, $fields)) {
                return $col;
            }
        }
        return null;
    }

    private function getDetailFkProduk(): ?string
    {
        if (! $this->db->tableExists('detail_transaksi')) {
            return null;
        }
        $fields = $this->db->getFieldNames('detail_transaksi');
        foreach (['id_produk', 'idproduk', 'produk_id'] as $col) {
            if (in_array($col, $fields)) {
                return $col;
            }
        }
        return null;
    }

    public function index()
    {
        $pkProduk = $this->getProdukPk();
        $pkTrx    = $this->getTransaksiPk();
        $fkTrx    = $this->getDetailFkTransaksi();
        $fkProd   = $this->getDetailFkProduk();

        $produk = $this->db->table('produk')
            ->select("*, {$pkProduk} as idproduk")
            ->get()
            ->getResultArray();

        $transaksi  = [];
        $totalOmzet = 0;
        $totalItem  = 0;

        if ($this->db->tableExists('transaksi')) {
            $tFields = $this->db->getFieldNames('transaksi');
            $kolomTotal = in_array('total', $tFields) ? 'total' : (in_array('total_harga', $tFields) ? 'total_harga' : null);

            $builder = $this->db->table('transaksi t');
            if ($this->db->tableExists('detail_transaksi') && $fkTrx && $fkProd) {
                $dFields = $this->db->getFieldNames('detail_transaksi');
                $kolomJml = in_array('jumlah', $dFields) ? 'jumlah' : (in_array('qty', $dFields) ? 'qty' : null);

                if ($kolomJml) {
                    $builder->select("t.*, t.{$pkTrx} as id_transaksi, COALESCE(SUM(dt.{$kolomJml}), 0) as total_item, GROUP_CONCAT(CONCAT(p.nama_produk, ' (x', dt.{$kolomJml}, ')') SEPARATOR ', ') as ringkasan_produk");
                } else {
                    $builder->select("t.*, t.{$pkTrx} as id_transaksi, COUNT(dt.{$fkTrx}) as total_item, GROUP_CONCAT(p.nama_produk SEPARATOR ', ') as ringkasan_produk");
                }
                $builder->join('detail_transaksi dt', "dt.{$fkTrx} = t.{$pkTrx}", 'left');
                $builder->join('produk p', "p.{$pkProduk} = dt.{$fkProd}", 'left');
                $builder->groupBy("t.{$pkTrx}");
            } else {
                $builder->select("t.*, t.{$pkTrx} as id_transaksi, 0 as total_item, '-' as ringkasan_produk");
            }

            $builder->orderBy("t.{$pkTrx}", 'DESC');
            $transaksi = $builder->get()->getResultArray();

            foreach ($transaksi as $row) {
                $valTotal = $kolomTotal ? ($row[$kolomTotal] ?? 0) : ($row['total'] ?? ($row['total_harga'] ?? 0));
                $totalOmzet += (float) $valTotal;
                $totalItem  += (int) ($row['total_item'] ?? 0);
            }
        }

        $data = [
            'title'           => 'Transaksi',
            'active_menu'     => 'transaksi',
            'pk_produk'       => $pkProduk,
            'produk'          => $produk,
            'transaksi'       => $transaksi,
            'total_transaksi' => count($transaksi),
            'total_item'      => $totalItem,
            'total_omzet'     => $totalOmzet,
        ];

        return view('transaksi/index', $data);
    }

    public function store()
    {
        if (! $this->db->tableExists('transaksi')) {
            return redirect()->to('/transaksi')->with('success', 'Tabel transaksi belum ada di database.');
        }

        $pkProduk = $this->getProdukPk();
        $pkTrx    = $this->getTransaksiPk();
        $fkTrx    = $this->getDetailFkTransaksi();
        $fkProd   = $this->getDetailFkProduk();

        $idProduk   = (int) $this->request->getPost('id_produk');
        $jumlah     = max(1, (int) $this->request->getPost('jumlah'));
        $idPengguna = trim((string) $this->request->getPost('id_pengguna')) ?: 'admin';

        $prod  = $this->db->table('produk')->where($pkProduk, $idProduk)->get()->getRowArray();
        $harga = (float) ($prod['harga'] ?? ($prod['harga_jual'] ?? 0));
        $total = $harga * $jumlah;

        $tFields = $this->db->getFieldNames('transaksi');
        $trxData = [];
        if (in_array('tanggal', $tFields)) {
            $trxData['tanggal'] = date('Y-m-d H:i:s');
        } elseif (in_array('tanggal_transaksi', $tFields)) {
            $trxData['tanggal_transaksi'] = date('Y-m-d H:i:s');
        }

        if (in_array('total', $tFields)) {
            $trxData['total'] = $total;
        } elseif (in_array('total_harga', $tFields)) {
            $trxData['total_harga'] = $total;
        }

        if (in_array('id_pengguna', $tFields)) {
            $trxData['id_pengguna'] = $idPengguna;
        }

        $this->db->transStart();
        $this->db->table('transaksi')->insert($trxData);
        $idTransaksi = $this->db->insertID();

        if ($this->db->tableExists('detail_transaksi') && $fkTrx && $fkProd) {
            $dFields = $this->db->getFieldNames('detail_transaksi');
            $detailData = [
                $fkTrx  => $idTransaksi,
                $fkProd => $idProduk,
            ];
            if (in_array('jumlah', $dFields)) {
                $detailData['jumlah'] = $jumlah;
            } elseif (in_array('qty', $dFields)) {
                $detailData['qty'] = $jumlah;
            }
            $this->db->table('detail_transaksi')->insert($detailData);
        }
        $this->db->transComplete();

        return redirect()->to('/transaksi')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function delete($id)
    {
        $pkTrx = $this->getTransaksiPk();
        $fkTrx = $this->getDetailFkTransaksi();

        $this->db->transStart();
        if ($this->db->tableExists('detail_transaksi') && $fkTrx) {
            $this->db->table('detail_transaksi')->where($fkTrx, $id)->delete();
        }
        if ($this->db->tableExists('transaksi')) {
            $this->db->table('transaksi')->where($pkTrx, $id)->delete();
        }
        $this->db->transComplete();

        return redirect()->to('/transaksi')->with('success', 'Transaksi berhasil dihapus.');
    }
}