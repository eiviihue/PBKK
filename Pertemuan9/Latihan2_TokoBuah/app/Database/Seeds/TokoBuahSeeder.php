<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TokoBuahSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            ['name' => 'Admin Toko Buah', 'email' => 'admin@tokobuah.test', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pelanggan Segar', 'email' => 'customer@tokobuah.test', 'password' => password_hash('user123', PASSWORD_DEFAULT), 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('buah')->insertBatch([
            ['nama_buah' => 'Apel Fuji Premium', 'kategori' => 'Buah Impor', 'harga' => 45000, 'satuan' => 'kg', 'stok' => 30, 'gambar' => 'apel.png', 'deskripsi' => 'Apel Fuji manis renyah langsung dari kebun pilihan.', 'created_at' => $now, 'updated_at' => $now],
            ['nama_buah' => 'Mangga Harum Manis', 'kategori' => 'Buah Lokal', 'harga' => 28000, 'satuan' => 'kg', 'stok' => 45, 'gambar' => 'mangga.png', 'deskripsi' => 'Mangga Probolinggo matang pohon, wangi dan manis.', 'created_at' => $now, 'updated_at' => $now],
            ['nama_buah' => 'Jeruk Sunkist Segar', 'kategori' => 'Buah Impor', 'harga' => 38000, 'satuan' => 'kg', 'stok' => 25, 'gambar' => 'jeruk.png', 'deskripsi' => 'Jeruk kaya vitamin C cocok untuk jus maupun santap langsung.', 'created_at' => $now, 'updated_at' => $now],
            ['nama_buah' => 'Anggur Merah Seedless', 'kategori' => 'Buah Impor', 'harga' => 65000, 'satuan' => 'kg', 'stok' => 18, 'gambar' => 'anggur.png', 'deskripsi' => 'Anggur merah tanpa biji, manis segar.', 'created_at' => $now, 'updated_at' => $now],
            ['nama_buah' => 'Semangka Merah Manis', 'kategori' => 'Buah Lokal', 'harga' => 18000, 'satuan' => 'kg', 'stok' => 40, 'gambar' => 'semangka.png', 'deskripsi' => 'Semangka merah berair segar, panen harian.', 'created_at' => $now, 'updated_at' => $now],
            ['nama_buah' => 'Parcel Buah Keluarga', 'kategori' => 'Paket Parcel', 'harga' => 185000, 'satuan' => 'paket', 'stok' => 12, 'gambar' => 'parcel.png', 'deskripsi' => 'Kombinasi apel, jeruk, anggur, dan pir kemasan eksklusif.', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
