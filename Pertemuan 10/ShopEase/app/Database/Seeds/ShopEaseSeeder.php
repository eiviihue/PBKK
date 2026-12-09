<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ShopEaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            ['name' => 'Admin ShopEase', 'email' => 'admin@shopease.test', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'phone' => '0811111111', 'address' => 'Surabaya', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Operator Toko', 'email' => 'operator@shopease.test', 'password' => password_hash('operator123', PASSWORD_DEFAULT), 'role' => 'operator', 'phone' => '0822222222', 'address' => 'Surabaya', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Rafi Customer', 'email' => 'customer@shopease.test', 'password' => password_hash('customer123', PASSWORD_DEFAULT), 'role' => 'customer', 'phone' => '081234567890', 'address' => 'Jl. Teknik Kimia ITS, Surabaya', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Siti Pelanggan', 'email' => 'siti@shopease.test', 'password' => password_hash('customer123', PASSWORD_DEFAULT), 'role' => 'customer', 'phone' => '085612345678', 'address' => 'Jl. Dharmawangsa No. 12, Surabaya', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('categories')->insertBatch([
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Perangkat elektronik, audio, dan gadget harian.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Pakaian, sepatu, dan perlengkapan gaya modern.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'description' => 'Jam tangan, tas, dan aksesoris pendukung aktivitas.', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Perlengkapan Kerja', 'slug' => 'perlengkapan-kerja', 'description' => 'Peralatan produktivitas dan meja kerja.', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $products = [
            [1, 'Wireless Headphone Pro', 'wireless-headphone-pro', 'Headphone Bluetooth Active Noise Cancelling dengan baterai 40 jam.', 399000, 20, 'headphone.png'],
            [1, 'Smart Watch Series 5', 'smart-watch-series-5', 'Jam tangan pintar layar AMOLED tahan air dan sensor detak jantung.', 549000, 15, 'smartwatch.png'],
            [1, 'Speaker Bluetooth Mini', 'speaker-bluetooth-mini', 'Speaker portabel bass mantap untuk ruangan dan perjalanan.', 245000, 25, 'speaker.png'],
            [2, 'Sneakers Casual Urban', 'sneakers-casual-urban', 'Sepatu sneakers ringan nyaman dipakai kuliah maupun santai.', 350000, 18, 'sneakers.png'],
            [2, 'Jaket Hoodie Fleece', 'jaket-hoodie-fleece', 'Hoodie katun fleece tebal dan lembut warna navy.', 225000, 30, 'hoodie.png'],
            [2, 'Kemeja Flanel Kotak', 'kemeja-flanel-kotak', 'Kemeja flanel kasual bahan adem cocok untuk harian.', 175000, 22, 'kemeja.png'],
            [3, 'Tas Ransel Laptop 15"', 'tas-ransel-laptop-15', 'Backpack anti-air dengan kompartemen laptop 15.6 inch.', 289000, 16, 'ransel.png'],
            [3, 'Kacamata Anti Radiasi', 'kacamata-anti-radiasi', 'Lensa blue-light filter untuk kenyamanan di depan layar.', 120000, 40, 'kacamata.png'],
            [3, 'Dompet Kulit Minimalis', 'dompet-kulit-minimalis', 'Dompet lipat slim bahan kulit sintetis premium.', 95000, 35, 'dompet.png'],
            [4, 'Keyboard Mechanical 75%', 'keyboard-mechanical-75', 'Keyboard mekanikal ringkas switch tactile nyaman mengetik.', 620000, 12, 'keyboard.png'],
            [4, 'Mouse Wireless Silent', 'mouse-wireless-silent', 'Mouse nirkabel klik senyap presisi tinggi 2400 DPI.', 149000, 28, 'mouse.png'],
            [4, 'Laptop Stand Aluminium', 'laptop-stand-aluminium', 'Penyangga laptop ergonomis lipat bahan aluminium kokoh.', 135000, 32, 'stand.png'],
        ];

        foreach ($products as $idx => $p) {
            $this->db->table('products')->insert([
                'id_category' => $p[0],
                'name'        => $p[1],
                'slug'        => $p[2],
                'description' => $p[3],
                'price'       => $p[4],
                'stock'       => $p[5],
                'image'       => $p[6],
                'status'      => 'tersedia',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $this->db->table('product_images')->insert([
                'id_product' => $idx + 1,
                'image'      => $p[6],
                'is_primary' => 1,
                'created_at' => $now,
            ]);
        }
    }
}
