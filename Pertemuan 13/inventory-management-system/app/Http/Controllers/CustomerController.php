<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $customers = Customer::when($q !== '', fn($qry) => $qry->where('name', 'like', "%{$q}%"))->latest()->get();
        return view('customers.index', compact('customers', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'address' => 'required|string|max:255',
            'email'   => 'required|email|max:120',
            'phone'   => 'required|string|max:30',
        ]);
        Customer::create($data);
        return back()->with('success', 'Customer berhasil ditambahkan.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return back()->with('success', 'Customer dihapus.');
    }
}
