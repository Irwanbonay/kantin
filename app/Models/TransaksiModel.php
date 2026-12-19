<?php
namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $allowedFields = [
        'tanggal',
        'total_harga',
        'bayar',
        'kembalian'
    ];

    protected $useTimestamps = false;
}
