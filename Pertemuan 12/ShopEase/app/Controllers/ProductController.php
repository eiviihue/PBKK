<?php
namespace App\Controllers;
use App\Models\{CategoryModel, ProductImageModel, ProductModel};

class ProductController extends BaseController
{
    public function catalog()
    {
        $model = new ProductModel();
        $q     = trim((string) $this->request->getGet('q'));
        $catId = (int) $this->request->getGet('category');
        $sort  = (string) $this->request->getGet('sort');

        $model->select('products.*, categories.name AS category_name')
              ->join('categories', 'categories.id_category = products.id_category')
              ->where('products.status', 'tersedia');

        if ($q !== '') $model->like('products.name', $q);
        if ($catId > 0) $model->where('products.id_category', $catId);

        match ($sort) {
            'termurah' => $model->orderBy('products.price', 'ASC'),
            'termahal' => $model->orderBy('products.price', 'DESC'),
            default    => $model->orderBy('products.id_product', 'DESC'),
        };

        return view('frontend/catalog', [
            'title'      => 'Katalog Produk ShopEase',
            'products'   => $model->paginate(8),
            'pager'      => $model->pager,
            'categories' => (new CategoryModel())->findAll(),
            'q'          => $q,
            'catId'      => $catId,
            'sort'       => $sort,
        ]);
    }

    public function detail(int $id)
    {
        $product = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id_category = products.id_category')
            ->find($id);
        if (! $product) return redirect()->to('/catalog');

        $images = (new ProductImageModel())->where('id_product', $id)->findAll();
        return view('frontend/detail', [
            'title'   => $product['name'],
            'product' => $product,
            'images'  => $images,
        ]);
    }

    public function index()
    {
        $model = new ProductModel();
        $q     = trim((string) $this->request->getGet('q'));
        $catId = (int) $this->request->getGet('category');

        $model->select('products.*, categories.name AS category_name')
              ->join('categories', 'categories.id_category = products.id_category');
        if ($q !== '') $model->like('products.name', $q);
        if ($catId > 0) $model->where('products.id_category', $catId);

        return view('admin/products/index', [
            'title'      => 'Product Management - ShopEase',
            'products'   => $model->orderBy('products.id_product', 'DESC')->findAll(),
            'categories' => (new CategoryModel())->findAll(),
            'q'          => $q,
            'catId'      => $catId,
        ]);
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
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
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
        $productModel = new ProductModel();
        $productId = $productModel->insert([
            'id_category' => (int) $this->request->getPost('id_category'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . time(),
            'description' => $this->request->getPost('description'),
            'price'       => (float) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => $this->request->getPost('status') ?: 'tersedia',
        ]);

        (new ProductImageModel())->insert([
            'id_product' => $productId,
            'image'      => $imageName,
            'is_primary' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = (new ProductModel())->find($id);
        if (! $product) return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');

        return view('admin/products/edit', [
            'title'      => 'Edit Produk - ShopEase',
            'product'    => $product,
            'categories' => (new CategoryModel())->findAll(),
            'images'     => (new ProductImageModel())->where('id_product', $id)->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if (! $product) return redirect()->to('/admin/products');

        $rules = [
            'name'        => 'required|min_length[3]',
            'id_category' => 'required|integer',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $imageName = $product['image'];
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/products';
            if (! is_dir($dir)) mkdir($dir, 0775, true);
            $imageName = $file->getRandomName();
            $file->move($dir, $imageName);
            (new ProductImageModel())->insert([
                'id_product' => $id,
                'image'      => $imageName,
                'is_primary' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $productModel->update($id, [
            'id_category' => (int) $this->request->getPost('id_category'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => (float) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => $this->request->getPost('status') ?: 'tersedia',
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new ProductModel())->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk dihapus.');
    }
}
