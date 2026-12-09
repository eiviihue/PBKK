<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product};
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $products = Product::with('category')
            ->when($q !== '', fn($qry) => $qry->where('name', 'like', "%{$q}%"))
            ->latest()->get();
        $categories = Category::orderBy('name')->get();
        return view('products.index', compact('products', 'categories', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:150',
            'price'       => 'required|integer|min:0',
            'qty'         => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $name);
            $data['image'] = $name;
        } else {
            $data['image'] = 'laptop.png';
        }

        Product::create($data);
        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk dihapus.');
    }
}
