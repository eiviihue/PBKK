<?php
namespace App\Controllers;
use App\Models\{BuahModel, PesananDetailModel, PesananModel};

class CartController extends BaseController
{
    public function index()
    {
        $cart = session()->get('cart') ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }
        return view('toko/cart', [
            'title' => 'Keranjang Belanja - FreshFruit',
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    public function add()
    {
        $id  = (int) $this->request->getPost('buah_id');
        $qty = max(1, (int) $this->request->getPost('qty'));
        $buah = (new BuahModel())->find($id);
        if (! $buah || (int) $buah['stok'] < $qty) {
            return redirect()->back()->with('error', 'Stok buah tidak mencukupi.');
        }

        $cart = session()->get('cart') ?? [];
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'id'        => $buah['id'],
                'nama_buah' => $buah['nama_buah'],
                'harga'     => (int) $buah['harga'],
                'satuan'    => $buah['satuan'],
                'gambar'    => $buah['gambar'],
                'qty'       => $qty,
            ];
        }
        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', $buah['nama_buah'] . ' ditambahkan ke keranjang!');
    }

    public function remove(int $id)
    {
        $cart = session()->get('cart') ?? [];
        unset($cart[$id]);
        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang kosong.');
        }

        $penerima = trim((string) $this->request->getPost('nama_penerima'));
        $alamat   = trim((string) $this->request->getPost('alamat'));
        if ($penerima === '' || $alamat === '') {
            return redirect()->back()->with('error', 'Nama penerima dan alamat wajib diisi.');
        }

        $buahModel   = new BuahModel();
        $pesananModel = new PesananModel();
        $detailModel = new PesananDetailModel();

        $total = 0;
        $verifiedItems = [];
        foreach ($cart as $c) {
            $b = $buahModel->find($c['id']);
            if (! $b || (int) $b['stok'] < $c['qty']) {
                return redirect()->to('/cart')->with('error', 'Stok tidak mencukupi untuk ' . ($c['nama_buah']));
            }
            $sub = (int) $b['harga'] * (int) $c['qty'];
            $total += $sub;
            $verifiedItems[] = ['buah' => $b, 'qty' => (int) $c['qty'], 'subtotal' => $sub];
        }

        $pesananId = $pesananModel->insert([
            'user_id'       => session()->get('user_id'),
            'kode_order'    => 'FRT-' . date('YmdHis'),
            'nama_penerima' => $penerima,
            'alamat'        => $alamat,
            'total_harga'   => $total,
            'status'        => 'Diproses',
        ]);

        foreach ($verifiedItems as $vi) {
            $detailModel->insert([
                'pesanan_id' => $pesananId,
                'buah_id'    => $vi['buah']['id'],
                'nama_buah'  => $vi['buah']['nama_buah'],
                'harga'      => (int) $vi['buah']['harga'],
                'qty'        => $vi['qty'],
                'subtotal'   => $vi['subtotal'],
            ]);
            $buahModel->update($vi['buah']['id'], ['stok' => (int) $vi['buah']['stok'] - $vi['qty']]);
        }

        session()->remove('cart');
        return redirect()->to('/orders')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function orders()
    {
        $pesanan = (new PesananModel())
            ->where('user_id', session()->get('user_id'))
            ->orderBy('id', 'DESC')
            ->findAll();
        return view('toko/orders', ['title' => 'Riwayat Pesanan Saya', 'orders' => $pesanan]);
    }
}
