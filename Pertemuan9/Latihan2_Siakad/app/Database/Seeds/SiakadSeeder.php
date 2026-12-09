<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiakadSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            ['name' => 'Admin Akademik', 'email' => 'admin@siakad.test', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dr. Hendra Wijaya', 'email' => 'dosen@siakad.test', 'password' => password_hash('dosen123', PASSWORD_DEFAULT), 'role' => 'dosen', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Rafi Aqila Maulana', 'email' => 'mhs@siakad.test', 'password' => password_hash('mhs123', PASSWORD_DEFAULT), 'role' => 'mahasiswa', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('dosen')->insertBatch([
            ['nidn' => '0012088501', 'nama' => 'Dr. Hendra Wijaya, M.Kom.', 'bidang' => 'Rekayasa Perangkat Lunak', 'email' => 'hendra@siakad.test', 'created_at' => $now, 'updated_at' => $now],
            ['nidn' => '0024058902', 'nama' => 'Siti Rahmawati, S.T., M.T.', 'bidang' => 'Sistem Informasi & Basis Data', 'email' => 'siti@siakad.test', 'created_at' => $now, 'updated_at' => $now],
            ['nidn' => '0015119003', 'nama' => 'Bagus Santoso, M.Cs.', 'bidang' => 'Kecerdasan Buatan', 'email' => 'bagus@siakad.test', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('mahasiswa')->insertBatch([
            ['nim' => '5025241165', 'nama' => 'Rafi Aqila Maulana', 'prodi' => 'Teknik Informatika', 'angkatan' => 2024, 'email' => 'mhs@siakad.test', 'created_at' => $now, 'updated_at' => $now],
            ['nim' => '5025241102', 'nama' => 'Nadia Azzahra', 'prodi' => 'Teknik Informatika', 'angkatan' => 2024, 'email' => 'nadia@siakad.test', 'created_at' => $now, 'updated_at' => $now],
            ['nim' => '5026241044', 'nama' => 'Dimas Pratama', 'prodi' => 'Sistem Informasi', 'angkatan' => 2024, 'email' => 'dimas@siakad.test', 'created_at' => $now, 'updated_at' => $now],
            ['nim' => '5025241088', 'nama' => 'Aulia Rahman', 'prodi' => 'Teknik Informatika', 'angkatan' => 2024, 'email' => 'aulia@siakad.test', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('matakuliah')->insertBatch([
            ['kode_mk' => 'IF2401', 'nama_mk' => 'Pemrograman Berbasis Kerangka Kerja', 'sks' => 3, 'semester' => 5, 'dosen_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_mk' => 'IF2402', 'nama_mk' => 'Manajemen Basis Data', 'sks' => 3, 'semester' => 4, 'dosen_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['kode_mk' => 'IF2403', 'nama_mk' => 'Pembelajaran Mesin', 'sks' => 3, 'semester' => 5, 'dosen_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['kode_mk' => 'IF2404', 'nama_mk' => 'Pemrograman Web Lanjut', 'sks' => 3, 'semester' => 5, 'dosen_id' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('krs')->insertBatch([
            ['mahasiswa_id' => 1, 'matakuliah_id' => 1, 'tahun_akademik' => '2026/2027 Ganjil', 'nilai_huruf' => 'A',  'nilai_angka' => 4.00, 'created_at' => $now, 'updated_at' => $now],
            ['mahasiswa_id' => 1, 'matakuliah_id' => 2, 'tahun_akademik' => '2026/2027 Ganjil', 'nilai_huruf' => 'AB', 'nilai_angka' => 3.50, 'created_at' => $now, 'updated_at' => $now],
            ['mahasiswa_id' => 1, 'matakuliah_id' => 3, 'tahun_akademik' => '2026/2027 Ganjil', 'nilai_huruf' => 'A',  'nilai_angka' => 4.00, 'created_at' => $now, 'updated_at' => $now],
            ['mahasiswa_id' => 2, 'matakuliah_id' => 1, 'tahun_akademik' => '2026/2027 Ganjil', 'nilai_huruf' => 'A',  'nilai_angka' => 4.00, 'created_at' => $now, 'updated_at' => $now],
            ['mahasiswa_id' => 3, 'matakuliah_id' => 2, 'tahun_akademik' => '2026/2027 Ganjil', 'nilai_huruf' => 'B',  'nilai_angka' => 3.00, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
