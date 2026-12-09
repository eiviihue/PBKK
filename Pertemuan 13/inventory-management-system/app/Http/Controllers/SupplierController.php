<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $suppliers = Supplier::when($q !== '', fn($qry) => $qry->where('name', 'like', "%{$q}%"))->latest()->get();
        return view('suppliers.index', compact('suppliers', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'address' => 'required|string|max:255',
            'email'   => 'required|email|max:120',
            'phone'   => 'required|string|max:30',
        ]);
        Supplier::create($data);
        return back()->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success', 'Supplier dihapus.');
    }
}
