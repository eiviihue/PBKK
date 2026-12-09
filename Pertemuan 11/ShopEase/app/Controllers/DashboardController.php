<?php
namespace App\Controllers;
use App\Models\{CategoryModel, ProductModel, UserModel};

class DashboardController extends BaseController
{
    public function admin()
    {
        return view('dashboard/admin', [
            'title'         => 'Dashboard Administrator - ShopEase',
            'totalUsers'    => (new UserModel())->countAllResults(),
            'totalProducts' => (new ProductModel())->countAllResults(),
            'totalCats'     => (new CategoryModel())->countAllResults(),
        ]);
    }

    public function operator()
    {
        return view('dashboard/operator', [
            'title'         => 'Dashboard Operator - ShopEase',
            'totalProducts' => (new ProductModel())->countAllResults(),
        ]);
    }

    public function customer()
    {
        return view('dashboard/customer', [
            'title'    => 'Dashboard Customer - ShopEase',
            'products' => (new ProductModel())->orderBy('id_product', 'DESC')->findAll(4),
        ]);
    }
}
