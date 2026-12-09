<?php

namespace App\Controllers;

use App\Models\BarangModel;

class BarangController extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $keyword     = trim((string) $this->request->getGet('q'));

        if ($keyword !== '') {
            $barangModel->groupStart()
                ->like('kode_barang', $keyword)
                ->orLike('nama_barang', $keyword)
                ->orLike('kategori', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'   => 'Manajemen Data Barang',
            'barang'  => $barangModel->orderBy('id', 'DESC')->findAll(),
            'keyword' => $keyword,
        ];

        return view('barang/index', $data);
    }

    public function create()
    {
        return view('barang/create', ['title' => 'Tambah Barang Baru']);
    }

    public function store()
    {
        $rules = [
            'kode_barang' => 'required|min_length[3]|max_length[30]|is_unique[barang.kode_barang]',
            'nama_barang' => 'required|min_length[3]|max_length[150]',
            'kategori'    => 'required|max_length[80]',
            'harga'       => 'required|integer|greater_than_equal_to[0]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
            'gambar'      => 'permit_empty|uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = null;
        $file      = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/barang';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $imageName = $file->getRandomName();
            $file->move($uploadDir, $imageName);
        }

        $barangModel = new BarangModel();
        $barangModel->insert([
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => (int) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'gambar'      => $imageName,
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/barang')->with('success', 'Data barang berhasil ditambahkan!');
    }

    public function edit(int $id)
    {
        $barangModel = new BarangModel();
        $item        = $barangModel->find($id);

        if (! $item) {
            return redirect()->to('/barang')->with('error', 'Data barang tidak ditemukan.');
        }

        return view('barang/edit', [
            'title' => 'Edit Data Barang',
            'item'  => $item,
        ]);
    }

    public function update(int $id)
    {
        $barangModel = new BarangModel();
        $item        = $barangModel->find($id);

        if (! $item) {
            return redirect()->to('/barang')->with('error', 'Data barang tidak ditemukan.');
        }

        $rules = [
            'kode_barang' => "required|min_length[3]|max_length[30]|is_unique[barang.kode_barang,id,{$id}]",
            'nama_barang' => 'required|min_length[3]|max_length[150]',
            'kategori'    => 'required|max_length[80]',
            'harga'       => 'required|integer|greater_than_equal_to[0]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
            'gambar'      => 'permit_empty|uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $item['gambar'];
        $file      = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/barang';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            if (! empty($imageName) && is_file($uploadDir . '/' . $imageName)) {
                @unlink($uploadDir . '/' . $imageName);
            }
            $imageName = $newName;
        }

        $barangModel->update($id, [
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori'    => $this->request->getPost('kategori'),
            'harga'       => (int) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'gambar'      => $imageName,
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/barang')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        $barangModel = new BarangModel();
        $item        = $barangModel->find($id);

        if ($item) {
            if (! empty($item['gambar'])) {
                $path = FCPATH . 'uploads/barang/' . $item['gambar'];
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            $barangModel->delete($id);
        }

        return redirect()->to('/barang')->with('success', 'Data barang berhasil dihapus!');
    }
}
