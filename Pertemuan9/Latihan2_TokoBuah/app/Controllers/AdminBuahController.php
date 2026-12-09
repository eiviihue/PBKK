<?php
namespace App\Controllers;
use App\Models\{BuahModel, PesananModel};

class AdminBuahController extends BaseController
{
    public function index()
    {
        return view('admin/buah', [
            'title'  => 'Admin Toko Buah - Kelola Produk & Pesanan',
            'buah'   => (new BuahModel())->orderBy('id', 'DESC')->findAll(),
            'orders' => (new PesananModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_buah' => 'required|min_length[3]',
            'kategori'  => 'required',
            'harga'     => 'required|integer',
            'stok'      => 'required|integer',
            'gambar'    => 'permit_empty|uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $imageName = 'apel.png';
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/buah';
            if (! is_dir($dir)) mkdir($dir, 0775, true);
            $imageName = $file->getRandomName();
            $file->move($dir, $imageName);
        }

        (new BuahModel())->insert([
            'nama_buah' => $this->request->getPost('nama_buah'),
            'kategori'  => $this->request->getPost('kategori'),
            'harga'     => (int) $this->request->getPost('harga'),
            'satuan'    => $this->request->getPost('satuan') ?: 'kg',
            'stok'      => (int) $this->request->getPost('stok'),
            'gambar'    => $imageName,
            'deskripsi' => $this->request->getPost('deskripsi'),
        ]);
        return redirect()->to('/admin/buah')->with('success', 'Buah baru berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        (new BuahModel())->delete($id);
        return redirect()->to('/admin/buah')->with('success', 'Produk buah dihapus.');
    }

    public function updateOrderStatus(int $id)
    {
        (new PesananModel())->update($id, ['status' => $this->request->getPost('status')]);
        return redirect()->to('/admin/buah')->with('success', 'Status pesanan diperbarui.');
    }
}
