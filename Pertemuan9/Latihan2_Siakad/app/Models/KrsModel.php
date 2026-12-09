<?php
namespace App\Models;
use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table = 'krs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['mahasiswa_id', 'matakuliah_id', 'tahun_akademik', 'nilai_huruf', 'nilai_angka'];
    protected $useTimestamps = true;
}
