<?php
namespace App\Models;
use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'kode_order', 'nama_penerima', 'alamat', 'total_harga', 'status'];
    protected $useTimestamps = true;
}
