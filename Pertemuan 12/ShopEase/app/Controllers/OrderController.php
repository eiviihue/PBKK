<?php
namespace App\Controllers;
use App\Models\{CartItemModel, CartModel, OrderItemModel, OrderModel, PaymentModel, ProductModel, ShipmentModel, UserModel};

class OrderController extends BaseController
{
    public function checkout()
    {
        $userId = (int) session()->get('id_user');
        $cart   = (new CartModel())->where('user_id', $userId)->first();
        $items  = $cart ? (new CartItemModel())
            ->select('cart_items.*, products.name, products.price, products.stock')
            ->join('products', 'products.id_product = cart_items.product_id')
            ->where('cart_items.cart_id', $cart['id'])
            ->findAll() : [];

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja masih kosong.');
        }

        $subtotal = 0;
        foreach ($items as $it) {
            $subtotal += ((float) $it['price'] * (int) $it['quantity']);
        }
        $shipping = 15000;

        return view('frontend/checkout', [
            'title'    => 'Checkout Pesanan - ShopEase',
            'user'     => (new UserModel())->find($userId),
            'items'    => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total'    => $subtotal + $shipping,
        ]);
    }

    public function placeOrder()
    {
        $userId = (int) session()->get('id_user');
        $rules = [
            'recipient_name' => 'required|min_length[3]',
            'phone'          => 'required|min_length[6]',
            'address'        => 'required|min_length[5]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $cart = (new CartModel())->where('user_id', $userId)->first();
        if (! $cart) return redirect()->to('/cart');

        $cartItemModel = new CartItemModel();
        $items = $cartItemModel->where('cart_id', $cart['id'])->findAll();
        if (empty($items)) return redirect()->to('/cart')->with('error', 'Keranjang kosong.');

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $productModel = new ProductModel();
            $subtotal = 0;
            $verified = [];

            foreach ($items as $it) {
                $p = $productModel->where('status', 'tersedia')->find($it['product_id']);
                if (! $p || (int) $p['stock'] < (int) $it['quantity']) {
                    throw new \RuntimeException('Stok tidak mencukupi untuk produk ' . ($p['name'] ?? 'terpilih'));
                }
                $lineSub = (float) $p['price'] * (int) $it['quantity'];
                $subtotal += $lineSub;
                $verified[] = ['product' => $p, 'qty' => (int) $it['quantity'], 'subtotal' => $lineSub];
            }

            $shipping = 15000;
            $total    = $subtotal + $shipping;
            $orderNo  = 'SE-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

            $orderModel = new OrderModel();
            $orderId = $orderModel->insert([
                'user_id'        => $userId,
                'order_number'   => $orderNo,
                'recipient_name' => $this->request->getPost('recipient_name'),
                'phone'          => $this->request->getPost('phone'),
                'address'        => $this->request->getPost('address'),
                'subtotal'       => $subtotal,
                'shipping_cost'  => $shipping,
                'total'          => $total,
                'order_status'   => 'pending_payment',
            ]);

            $orderItemModel = new OrderItemModel();
            foreach ($verified as $v) {
                $orderItemModel->insert([
                    'order_id'     => $orderId,
                    'product_id'   => $v['product']['id_product'],
                    'product_name' => $v['product']['name'],
                    'price'        => $v['product']['price'],
                    'quantity'     => $v['qty'],
                    'subtotal'     => $v['subtotal'],
                ]);
                $productModel->update($v['product']['id_product'], [
                    'stock' => (int) $v['product']['stock'] - $v['qty'],
                ]);
            }

            (new PaymentModel())->insert([
                'order_id'       => $orderId,
                'method'         => $this->request->getPost('payment_method') ?: 'Transfer Bank',
                'amount'         => $total,
                'payment_status' => 'unpaid',
            ]);

            (new ShipmentModel())->insert([
                'order_id'        => $orderId,
                'shipment_status' => 'pending',
            ]);

            $cartItemModel->where('cart_id', $cart['id'])->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $db->transCommit();
            return redirect()->to('/orders/' . $orderId)->with('success', 'Pesanan ' . $orderNo . ' berhasil dibuat! Silakan unggah bukti pembayaran.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->to('/cart')->with('error', $e->getMessage());
        }
    }

    public function history()
    {
        $userId = (int) session()->get('id_user');
        $orders = (new OrderModel())
            ->select('orders.*, payments.payment_status, shipments.shipment_status, shipments.tracking_number')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->join('shipments', 'shipments.order_id = orders.id', 'left')
            ->where('orders.user_id', $userId)
            ->orderBy('orders.id', 'DESC')
            ->findAll();

        return view('frontend/orders', [
            'title'  => 'Riwayat Pesanan Saya - ShopEase',
            'orders' => $orders,
        ]);
    }

    public function detail(int $orderId)
    {
        $userId = (int) session()->get('id_user');
        $order  = (new OrderModel())->where(['id' => $orderId, 'user_id' => $userId])->first();
        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan atau bukan milik Anda.');
        }

        return view('frontend/order_detail', [
            'title'    => 'Detail Pesanan ' . $order['order_number'],
            'order'    => $order,
            'items'    => (new OrderItemModel())->where('order_id', $orderId)->findAll(),
            'payment'  => (new PaymentModel())->where('order_id', $orderId)->first(),
            'shipment' => (new ShipmentModel())->where('order_id', $orderId)->first(),
        ]);
    }

    public function uploadPayment(int $orderId)
    {
        $userId = (int) session()->get('id_user');
        $order  = (new OrderModel())->where(['id' => $orderId, 'user_id' => $userId])->first();
        if (! $order) return redirect()->to('/orders');

        $rules = [
            'proof' => 'uploaded[proof]|max_size[proof,2048]|is_image[proof]|mime_in[proof,image/jpg,image/jpeg,image/png,image/webp]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $file = $this->request->getFile('proof');
        $dir  = FCPATH . 'uploads/payments';
        if (! is_dir($dir)) mkdir($dir, 0775, true);
        $name = $file->getRandomName();
        $file->move($dir, $name);

        (new PaymentModel())->where('order_id', $orderId)->set([
            'proof_file'     => $name,
            'payment_status' => 'submitted',
        ])->update();

        (new OrderModel())->update($orderId, ['order_status' => 'waiting_verification']);
        return redirect()->to('/orders/' . $orderId)->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi.');
    }
}
