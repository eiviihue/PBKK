<?php

namespace Database\Seeders;

use App\Models\{Category, Customer, Product, ProductPurchase, ProductSale, Supplier, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin IMS',
            'email'    => 'admin@ims.test',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
        User::create([
            'name'     => 'Staff Gudang',
            'email'    => 'staff@ims.test',
            'password' => Hash::make('staff123'),
            'role'     => 'staff',
        ]);

        $cat1 = Category::create(['name' => 'Electronics', 'description' => 'Perangkat elektronik dan komputer']);
        $cat2 = Category::create(['name' => 'Office Supplies', 'description' => 'Perlengkapan kantor dan ruang kerja']);
        $cat3 = Category::create(['name' => 'Networking', 'description' => 'Router, switch, dan kabel jaringan']);

        $sup1 = Supplier::create(['name' => 'PT Nusantara Tech', 'address' => 'Jl. Basuki Rahmat 10, Surabaya', 'email' => 'sales@nusantaratech.id', 'phone' => '031-5551234']);
        $sup2 = Supplier::create(['name' => 'CV Mitra Jaya', 'address' => 'Jl. Raya Darmo 45, Surabaya', 'email' => 'order@mitrajaya.id', 'phone' => '031-5559876']);

        $cust1 = Customer::create(['name' => 'Departemen Teknik Informatika', 'address' => 'Kampus ITS Sukolilo, Surabaya', 'email' => 'if@its.ac.id', 'phone' => '081234567001']);
        $cust2 = Customer::create(['name' => 'PT Karya Mandiri', 'address' => 'Jl. HR Muhammad 88, Surabaya', 'email' => 'procurement@karyamandiri.id', 'phone' => '081234567002']);

        $p1 = Product::create(['category_id' => $cat1->id, 'name' => 'ThinkPad L14 Laptop', 'price' => 12500000, 'qty' => 15, 'image' => 'laptop.png']);
        $p2 = Product::create(['category_id' => $cat1->id, 'name' => 'Dell 24" IPS Monitor', 'price' => 2400000, 'qty' => 22, 'image' => 'monitor.png']);
        $p3 = Product::create(['category_id' => $cat2->id, 'name' => 'Ergonomic Office Chair', 'price' => 1850000, 'qty' => 10, 'image' => 'chair.png']);
        $p4 = Product::create(['category_id' => $cat3->id, 'name' => 'MikroTik Gigabit Router', 'price' => 950000, 'qty' => 28, 'image' => 'router.png']);

        ProductPurchase::create(['product_id' => $p1->id, 'supplier_id' => $sup1->id, 'qty' => 10, 'date' => date('Y-m-d', strtotime('-3 days'))]);
        ProductPurchase::create(['product_id' => $p4->id, 'supplier_id' => $sup2->id, 'qty' => 20, 'date' => date('Y-m-d', strtotime('-2 days'))]);

        ProductSale::create(['product_id' => $p1->id, 'customer_id' => $cust1->id, 'qty' => 3, 'date' => date('Y-m-d', strtotime('-1 day'))]);
        ProductSale::create(['product_id' => $p2->id, 'customer_id' => $cust2->id, 'qty' => 5, 'date' => date('Y-m-d')]);
    }
}
