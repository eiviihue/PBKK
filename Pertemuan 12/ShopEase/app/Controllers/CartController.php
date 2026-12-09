<?php
namespace App\Controllers;
use App\Models\{CartItemModel, CartModel, ProductModel};

class CartController extends BaseController
{
    private function getOrCreateCart(int $userId): array
    {
        $cartModel = new CartModel();
        $cart = $cartModel->where('user_id', $userId)->first();
        if (! $cart) {
            $id = $cartModel->insert(['user_id' => $userId, 'created_at' => date('Y-m-d H:i:s')]);
            $cart = $cartModel->find($id);
        }
        return $cart;
    }

    public function index()
    {
        $userId = (int) session()->get('id_user');
        $cart   = $this->getOrCreateCart($userId);

        $items = (new CartItemModel())
            ->select('cart_items.*, products.name, products.price, products.stock, products.image')
            ->join('products', 'products.id_product = cart_items.product_id')
            ->where('cart_items.cart_id', $cart['id'])
            ->findAll();

        $total = 0;
        foreach ($items as $item) {
            $total += ((float) $item['price'] * (int) $item['quantity']);
        }

        return view('frontend/cart', [
            'title' => 'Keranjang Belanja - ShopEase',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add()
    {
        $userId    = (int) session()->get('id_user');
        $productId = (int) $this->request->getPost('product_id');
        $qty       = max(1, (int) $this->request->getPost('quantity'));

        $product = (new ProductModel())->where('status', 'tersedia')->find($productId);
        if (! $product || (int) $product['stock'] < $qty) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart = $this->getOrCreateCart($userId);
        $itemModel = new CartItemModel();
        $existing  = $itemModel->where(['cart_id' => $cart['id'], 'product_id' => $productId])->first();

        if ($existing) {
            $newQty = min((int) $product['stock'], (int) $existing['quantity'] + $qty);
            $itemModel->update($existing['id'], ['quantity' => $newQty]);
        } else {
            $itemModel->insert([
                'cart_id'    => $cart['id'],
                'product_id' => $productId,
                'quantity'   => $qty,
            ]);
        }

        return redirect()->to('/cart')->with('success', $product['name'] . ' ditambahkan ke keranjang.');
    }

    public function update(int $itemId)
    {
        $qty = max(1, (int) $this->request->getPost('quantity'));
        $itemModel = new CartItemModel();
        $item = $itemModel->find($itemId);
        if ($item) {
            $product = (new ProductModel())->find($item['product_id']);
            if ($product && $qty <= (int) $product['stock']) {
                $itemModel->update($itemId, ['quantity' => $qty]);
            }
        }
        return redirect()->to('/cart')->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function remove(int $itemId)
    {
        (new CartItemModel())->delete($itemId);
        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
    }
}
