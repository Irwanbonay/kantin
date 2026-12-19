<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Kategori extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function getPrimaryKey(): string
    {
        $fields = $this->db->getFieldNames('kategori');
        if (in_array('idkategori', $fields)) {
            return 'idkategori';
        }
        return in_array('id_kategori', $fields) ? 'id_kategori' : 'id';
    }

    private function getProdukFk(): string
    {
        $fields = $this->db->getFieldNames('produk');
        if (in_array('id_kategori', $fields)) {
            return 'id_kategori';
        }
        return in_array('idkategori', $fields) ? 'idkategori' : 'kategori_id';
    }

    private function getProdukPk(): string
    {
        $fields = $this->db->getFieldNames('produk');
        if (in_array('idproduk', $fields)) {
            return 'idproduk';
        }
        return in_array('id_produk', $fields) ? 'id_produk' : 'id';
    }

    public function index()
    {
        $pkKat  = $this->getPrimaryKey();
        $fkProd = $this->getProdukFk();
        $pkProd = $this->getProdukPk();

        $builder = $this->db->table('kategori k');
        $builder->select("k.*, k.{$pkKat} as idkategori, COUNT(p.{$pkProd}) as jumlah_produk");
        $builder->join('produk p', "p.{$fkProd} = k.{$pkKat}", 'left');
        $builder->groupBy("k.{$pkKat}");
        $builder->orderBy("k.{$pkKat}", 'ASC');
        $kategori = $builder->get()->getResultArray();

        $totalKategori = count($kategori);
        $produkTerkait = $this->db->table('produk')->countAllResults();

        $data = [
            'title'          => 'Kategori',
            'active_menu'    => 'kategori',
            'kategori'       => $kategori,
            'total_kategori' => $totalKategori,
            'kategori_aktif' => $totalKategori,
            'produk_terkait' => $produkTerkait,
        ];

        return view('kategori/index', $data);
    }

    public function store()
    {
        $this->db->table('kategori')->insert([
            'nama_kategori' => trim((string) $this->request->getPost('nama_kategori')),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update($id)
    {
        $pkKat = $this->getPrimaryKey();
        $this->db->table('kategori')->where($pkKat, $id)->update([
            'nama_kategori' => trim((string) $this->request->getPost('nama_kategori')),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $pkKat = $this->getPrimaryKey();
        $this->db->table('kategori')->where($pkKat, $id)->delete();
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}