<?php
namespace App\Controllers;
use App\Models\{CategoryModel, ProductModel};

class CategoryController extends BaseController
{
    public function index()
    {
        return view('admin/categories/index', [
            'title'      => 'Manajemen Kategori - ShopEase',
            'categories' => (new CategoryModel())->orderBy('id_category', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/categories/create', ['title' => 'Tambah Kategori']);
    }

    public function store()
    {
        if (! $this->validate(['name' => 'required|min_length[3]'])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $name = (string) $this->request->getPost('name');
        (new CategoryModel())->insert([
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
        ]);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = (new CategoryModel())->find($id);
        if (! $category) return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        return view('admin/categories/edit', ['title' => 'Edit Kategori', 'category' => $category]);
    }

    public function update(int $id)
    {
        if (! $this->validate(['name' => 'required|min_length[3]'])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $name = (string) $this->request->getPost('name');
        (new CategoryModel())->update($id, [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
        ]);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $used = (new ProductModel())->where('id_category', $id)->countAllResults();
        if ($used > 0) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }
        (new CategoryModel())->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori dihapus.');
    }
}
