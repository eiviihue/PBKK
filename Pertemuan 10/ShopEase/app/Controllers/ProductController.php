<?php
namespace App\Controllers;
use App\Models\{CategoryModel, ProductModel};

class ProductController extends BaseController
{
    public function catalog()
    {
        $model = new ProductModel();
        $q     = trim((string) $this->request->getGet('q'));
        $catId = (int) $this->request->getGet('category');

        $model->select('products.*, categories.name AS category_name')
              ->join('categories', 'categories.id_category = products.id_category')
              ->where('products.status', 'tersedia');

        if ($q !== '') $model->like('products.name', $q);
        if ($catId > 0) $model->where('products.id_category', $catId);

        return view('frontend/catalog', [
            'title'      => 'Katalog Produk ShopEase',
            'products'   => $model->paginate(8),
            'pager'      => $model->pager,
            'categories' => (new CategoryModel())->findAll(),
            'q'          => $q,
            'catId'      => $catId,
        ]);
    }

    public function detail(int $id)
    {
        $product = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id_category = products.id_category')
            ->find($id);
        if (! $product) return redirect()->to('/catalog');
        return view('frontend/detail', ['title' => $product['name'], 'product' => $product]);
    }

    public function index()
    {
        $products = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id_category = products.id_category')
            ->orderBy('products.id_product', 'DESC')
            ->findAll();
        return view('admin/products/index', ['title' => 'Manajemen Produk - ShopEase', 'products' => $products]);
    }

    public function create()
    {
        return view('admin/products/create', [
            'title'      => 'Tambah Produk',
            'categories' => (new CategoryModel())->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]',
            'id_category' => 'required|integer',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'image'       => 'permit_empty|uploaded[image]|max_size[image,2048]|is_image[image]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $imageName = 'headphone.png';
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/products';
            if (! is_dir($dir)) mkdir($dir, 0775, true);
            $imageName = $file->getRandomName();
            $file->move($dir, $imageName);
        }

        $name = (string) $this->request->getPost('name');
        (new ProductModel())->insert([
            'id_category' => (int) $this->request->getPost('id_category'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . time(),
            'description' => $this->request->getPost('description'),
            'price'       => (float) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => $this->request->getPost('status') ?: 'tersedia',
        ]);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        (new ProductModel())->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk dihapus.');
    }
}
