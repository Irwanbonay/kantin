<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Produk extends BaseController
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

    private function getProdukFk(): string
    {
        $fields = $this->db->getFieldNames('produk');
        if (in_array('id_kategori', $fields)) {
            return 'id_kategori';
        }
        return in_array('idkategori', $fields) ? 'idkategori' : 'kategori_id';
    }

    private function getKategoriPk(): string
    {
        $fields = $this->db->getFieldNames('kategori');
        if (in_array('idkategori', $fields)) {
            return 'idkategori';
        }
        return in_array('id_kategori', $fields) ? 'id_kategori' : 'id';
    }

    public function index()
    {
        $pkProd = $this->getProdukPk();
        $fkProd = $this->getProdukFk();
        $pkKat  = $this->getKategoriPk();

        $builder = $this->db->table('produk p');
        $builder->select("p.*, p.{$pkProd} as idproduk, p.{$fkProd} as id_kategori, k.nama_kategori");
        $builder->join('kategori k', "k.{$pkKat} = p.{$fkProd}", 'left');
        $builder->orderBy("p.{$pkProd}", 'DESC');
        $produk = $builder->get()->getResultArray();

        $kategori = $this->db->table('kategori')
            ->select("*, {$pkKat} as idkategori")
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title'        => 'Data Produk',
            'active_menu'  => 'produk',
            'produk'       => $produk,
            'kategori'     => $kategori,
            'total_produk' => count($produk),
        ];

        return view('produk/index', $data);
    }

    public function store()
    {
        $fkProd = $this->getProdukFk();
        $this->db->table('produk')->insert([
            $fkProd       => (int) $this->request->getPost('id_kategori'),
            'nama_produk' => trim((string) $this->request->getPost('nama_produk')),
            'harga'       => (float) $this->request->getPost('harga'),
        ]);

        return redirect()->to('/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update($id)
    {
        $pkProd = $this->getProdukPk();
        $fkProd = $this->getProdukFk();
        $this->db->table('produk')->where($pkProd, $id)->update([
            $fkProd       => (int) $this->request->getPost('id_kategori'),
            'nama_produk' => trim((string) $this->request->getPost('nama_produk')),
            'harga'       => (float) $this->request->getPost('harga'),
        ]);

        return redirect()->to('/produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $pkProd = $this->getProdukPk();
        $this->db->table('produk')->where($pkProd, $id)->delete();
        return redirect()->to('/produk')->with('success', 'Produk berhasil dihapus.');
    }
}