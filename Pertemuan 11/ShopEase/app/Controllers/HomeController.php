<?php
namespace App\Controllers;
use App\Models\{CategoryModel, ProductModel};

class HomeController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $products = $productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id_category = products.id_category')
            ->where('products.status', 'tersedia')
            ->orderBy('products.id_product', 'DESC')
            ->findAll(8);

        return view('frontend/home', [
            'title'      => 'ShopEase - Online Store',
            'categories' => (new CategoryModel())->findAll(),
            'products'   => $products,
        ]);
    }

    public function about()
    {
        return view('frontend/about', ['title' => 'Tentang ShopEase']);
    }

    public function contact()
    {
        return view('frontend/contact', ['title' => 'Hubungi ShopEase']);
    }
}
