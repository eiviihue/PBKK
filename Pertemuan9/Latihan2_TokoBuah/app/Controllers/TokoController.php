<?php
namespace App\Controllers;
use App\Models\BuahModel;

class TokoController extends BaseController
{
    public function index()
    {
        $model    = new BuahModel();
        $q        = trim((string) $this->request->getGet('q'));
        $kategori = trim((string) $this->request->getGet('kategori'));

        if ($q !== '') {
            $model->like('nama_buah', $q);
        }
        if ($kategori !== '') {
            $model->where('kategori', $kategori);
        }

        return view('toko/index', [
            'title'    => 'FreshFruit - Toko Buah Online',
            'buah'     => $model->orderBy('id', 'ASC')->findAll(),
            'q'        => $q,
            'kategori' => $kategori,
        ]);
    }

    public function detail(int $id)
    {
        $item = (new BuahModel())->find($id);
        if (! $item) {
            return redirect()->to('/')->with('error', 'Produk buah tidak ditemukan.');
        }
        return view('toko/detail', ['title' => $item['nama_buah'], 'item' => $item]);
    }
}
