<?php
namespace App\Models;
use CodeIgniter\Model;

class BuahModel extends Model
{
    protected $table = 'buah';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_buah', 'kategori', 'harga', 'satuan', 'stok', 'gambar', 'deskripsi'];
    protected $useTimestamps = true;
}
