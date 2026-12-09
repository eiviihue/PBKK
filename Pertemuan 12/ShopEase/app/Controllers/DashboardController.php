<?php
namespace App\Controllers;
use App\Models\{CategoryModel, OrderModel, PaymentModel, ProductModel, UserModel};

class DashboardController extends BaseController
{
    public function admin()
    {
        $orderModel = new OrderModel();
        $paidStatuses = ['processing', 'shipped', 'completed'];

        $totalSales = 0;
        foreach ($orderModel->whereIn('order_status', $paidStatuses)->findAll() as $o) {
            $totalSales += (float) $o['total'];
        }

        // Daily sales aggregation for Chart.js
        $db = \Config\Database::connect();
        $dailyRows = $db->table('orders')
            ->select("SUBSTR(created_at, 1, 10) AS tanggal, SUM(total) AS penjualan, COUNT(*) AS jumlah_transaksi")
            ->whereIn('order_status', $paidStatuses)
            ->groupBy("SUBSTR(created_at, 1, 10)")
            ->orderBy('tanggal', 'ASC')
            ->get()
            ->getResultArray();

        $recentOrders = (new OrderModel())
            ->select('orders.*, payments.payment_status')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->orderBy('orders.id', 'DESC')
            ->findAll(6);

        return view('dashboard/admin', [
            'title'          => 'Dashboard Administrator - ShopEase',
            'totalProducts'  => (new ProductModel())->countAllResults(),
            'totalCats'      => (new CategoryModel())->countAllResults(),
            'totalCustomers' => (new UserModel())->where('role', 'customer')->countAllResults(),
            'totalOrders'    => (new OrderModel())->countAllResults(),
            'totalSales'     => $totalSales,
            'pendingOrders'  => (new OrderModel())->whereIn('order_status', ['pending_payment', 'waiting_verification'])->countAllResults(),
            'pendingVerify'  => (new PaymentModel())->where('payment_status', 'submitted')->countAllResults(),
            'dailyRows'      => $dailyRows,
            'recentOrders'   => $recentOrders,
        ]);
    }

    public function operator()
    {
        return view('dashboard/operator', [
            'title'         => 'Dashboard Operator - ShopEase',
            'totalProducts' => (new ProductModel())->countAllResults(),
            'totalOrders'   => (new OrderModel())->countAllResults(),
            'pendingVerify' => (new PaymentModel())->where('payment_status', 'submitted')->countAllResults(),
        ]);
    }

    public function customer()
    {
        $userId = (int) session()->get('id_user');
        return view('dashboard/customer', [
            'title'    => 'Dashboard Customer - ShopEase',
            'products' => (new ProductModel())->orderBy('id_product', 'DESC')->findAll(4),
            'orders'   => (new OrderModel())->where('user_id', $userId)->orderBy('id', 'DESC')->findAll(4),
        ]);
    }
}
