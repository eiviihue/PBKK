<?php

namespace App\Http\Controllers;

use App\Models\{Category, Customer, Product, ProductPurchase, ProductSale, Supplier, User};

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalUsers'     => User::count(),
            'totalCategories'=> Category::count(),
            'totalProducts'  => Product::count(),
            'totalSuppliers' => Supplier::count(),
            'totalCustomers' => Customer::count(),
            'totalPurchases' => ProductPurchase::count(),
            'totalSales'     => ProductSale::count(),
            'totalStock'     => Product::sum('qty'),
            'recentSales'    => ProductSale::with(['product', 'customer'])->latest()->take(5)->get(),
            'recentPurchases'=> ProductPurchase::with(['product', 'supplier'])->latest()->take(5)->get(),
        ]);
    }
}
