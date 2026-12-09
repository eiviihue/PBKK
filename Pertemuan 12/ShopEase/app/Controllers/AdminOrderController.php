<?php
namespace App\Controllers;
use App\Models\{OrderItemModel, OrderModel, PaymentModel, ShipmentModel};

class AdminOrderController extends BaseController
{
    public function index()
    {
        $orders = (new OrderModel())
            ->select('orders.*, payments.payment_status, payments.proof_file, shipments.courier, shipments.tracking_number, shipments.shipment_status')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->join('shipments', 'shipments.order_id = orders.id', 'left')
            ->orderBy('orders.id', 'DESC')
            ->findAll();

        return view('admin/orders/index', [
            'title'  => 'Manajemen Pesanan, Pembayaran & Pengiriman',
            'orders' => $orders,
        ]);
    }

    public function detail(int $orderId)
    {
        $order = (new OrderModel())->find($orderId);
        if (! $order) return redirect()->to('/admin/orders');

        return view('admin/orders/detail', [
            'title'    => 'Kelola Pesanan ' . $order['order_number'],
            'order'    => $order,
            'items'    => (new OrderItemModel())->where('order_id', $orderId)->findAll(),
            'payment'  => (new PaymentModel())->where('order_id', $orderId)->first(),
            'shipment' => (new ShipmentModel())->where('order_id', $orderId)->first(),
        ]);
    }

    public function verifyPayment(int $orderId)
    {
        $action = (string) $this->request->getPost('action');
        $adminId = (int) session()->get('id_user');

        if ($action === 'approve') {
            (new PaymentModel())->where('order_id', $orderId)->set([
                'payment_status' => 'verified',
                'verified_by'    => $adminId,
                'verified_at'    => date('Y-m-d H:i:s'),
            ])->update();
            (new OrderModel())->update($orderId, ['order_status' => 'processing']);
            return redirect()->back()->with('success', 'Pembayaran diverifikasi! Pesanan siap diproses.');
        }

        (new PaymentModel())->where('order_id', $orderId)->set([
            'payment_status' => 'rejected',
            'verified_by'    => $adminId,
            'verified_at'    => date('Y-m-d H:i:s'),
        ])->update();
        (new OrderModel())->update($orderId, ['order_status' => 'pending_payment']);
        return redirect()->back()->with('error', 'Bukti pembayaran ditolak.');
    }

    public function updateShipment(int $orderId)
    {
        $courier = trim((string) $this->request->getPost('courier'));
        $resi    = trim((string) $this->request->getPost('tracking_number'));
        $status  = (string) $this->request->getPost('shipment_status');

        (new ShipmentModel())->where('order_id', $orderId)->set([
            'courier'         => $courier,
            'tracking_number' => $resi,
            'shipment_status' => $status,
            'shipped_at'      => $status === 'shipped' ? date('Y-m-d H:i:s') : null,
            'delivered_at'    => $status === 'delivered' ? date('Y-m-d H:i:s') : null,
        ])->update();

        $orderStatus = $status === 'delivered' ? 'completed' : ($status === 'shipped' ? 'shipped' : 'processing');
        (new OrderModel())->update($orderId, ['order_status' => $orderStatus]);

        return redirect()->back()->with('success', 'Informasi pengiriman & nomor resi berhasil disimpan.');
    }
}
