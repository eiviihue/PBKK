<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $day1 = date('Y-m-d 10:15:00', strtotime('-2 days'));
        $day2 = date('Y-m-d 14:30:00', strtotime('-1 day'));
        $now  = date('Y-m-d H:i:s');

        $this->db->table('orders')->insertBatch([
            [
                'user_id' => 3, 'order_number' => 'SE-20261201-0001',
                'recipient_name' => 'Rafi Customer', 'phone' => '081234567890',
                'address' => 'Jl. Teknik Kimia ITS, Surabaya',
                'subtotal' => 549000, 'shipping_cost' => 15000, 'total' => 564000,
                'order_status' => 'completed', 'created_at' => $day1, 'updated_at' => $day1,
            ],
            [
                'user_id' => 4, 'order_number' => 'SE-20261201-0002',
                'recipient_name' => 'Siti Pelanggan', 'phone' => '085612345678',
                'address' => 'Jl. Dharmawangsa No. 12, Surabaya',
                'subtotal' => 749000, 'shipping_cost' => 15000, 'total' => 764000,
                'order_status' => 'shipped', 'created_at' => $day2, 'updated_at' => $day2,
            ],
        ]);

        $this->db->table('order_items')->insertBatch([
            ['order_id' => 1, 'product_id' => 2, 'product_name' => 'Smart Watch Series 5', 'price' => 549000, 'quantity' => 1, 'subtotal' => 549000],
            ['order_id' => 2, 'product_id' => 1, 'product_name' => 'Wireless Headphone Pro', 'price' => 399000, 'quantity' => 1, 'subtotal' => 399000],
            ['order_id' => 2, 'product_id' => 4, 'product_name' => 'Sneakers Casual Urban', 'price' => 350000, 'quantity' => 1, 'subtotal' => 350000],
        ]);

        $this->db->table('payments')->insertBatch([
            ['order_id' => 1, 'method' => 'Transfer BCA', 'amount' => 564000, 'proof_file' => 'proof_demo.png', 'payment_status' => 'verified', 'verified_by' => 1, 'verified_at' => $day1],
            ['order_id' => 2, 'method' => 'Transfer Mandiri', 'amount' => 764000, 'proof_file' => 'proof_demo.png', 'payment_status' => 'verified', 'verified_by' => 1, 'verified_at' => $now],
        ]);

        $this->db->table('shipments')->insertBatch([
            ['order_id' => 1, 'courier' => 'JNE Express', 'tracking_number' => 'JNE10029384', 'shipment_status' => 'delivered', 'shipped_at' => $day1, 'delivered_at' => $day2],
            ['order_id' => 2, 'courier' => 'SiCepat REG', 'tracking_number' => 'SCP99812233', 'shipment_status' => 'shipped', 'shipped_at' => $now, 'delivered_at' => null],
        ]);
    }
}
