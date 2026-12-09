<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            [
                'name'       => 'Administrator',
                'email'      => 'admin@pbkk.test',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Staff Gudang',
                'email'      => 'user@pbkk.test',
                'password'   => password_hash('user123', PASSWORD_DEFAULT),
                'role'       => 'user',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $this->db->table('barang')->insertBatch([
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Laptop Asus Vivobook 14',
                'kategori'    => 'Elektronik',
                'harga'       => 8500000,
                'stok'        => 12,
                'gambar'      => 'laptop.png',
                'deskripsi'   => 'Laptop ringan untuk mahasiswa dan pengembangan perangkat lunak.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Keyboard Mechanical Keychron',
                'kategori'    => 'Aksesoris',
                'harga'       => 1250000,
                'stok'        => 25,
                'gambar'      => 'keyboard.png',
                'deskripsi'   => 'Keyboard mechanical wireless hot-swappable RGB.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Monitor LG 24 Inch IPS',
                'kategori'    => 'Elektronik',
                'harga'       => 2100000,
                'stok'        => 8,
                'gambar'      => 'monitor.png',
                'deskripsi'   => 'Monitor Full HD IPS bezel tipis dengan refresh rate 75Hz.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Mouse Logitech MX Master',
                'kategori'    => 'Aksesoris',
                'harga'       => 1450000,
                'stok'        => 18,
                'gambar'      => 'mouse.png',
                'deskripsi'   => 'Mouse ergonomis wireless dengan scroll wheel MagSpeed.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }
}
