<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customers;
use App\Models\Orders;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customers::with('orders')->get();
        return view('customers.index', compact('customers'));
    }

    public function show(string $id)
    {
        $customers = Customers::with('orders')->findOrFail($id);
        return view('customers.show', compact('customers'));
    }

    public function create()
    {
        $orders = Orders::all();
        return view('customers.create', compact('orders'));
    }

    public function store (Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email',
            'phone'     => 'required|string',
            'address'   => 'required|string|max:255',
        ]);

        Customers::create($request->all());
        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil didaftarkan!');
    }

    public function edit(string $id)
    {
        $customers = Customers::findOrFail($id);
        $orders = Orders::all();
        return view('customers.edit', compact('customers', 'orders'));
    }

    public function update(Request $request, string $id)
    {
        $customers = Customers::findOrFail($id);

        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email',
            'phone'     => 'required|string',
            'address'   => 'required|string|max:255',
        ]);

        Customers::update($request->all());
        return redirect()->route('customers.index')
            ->with('success', 'Data Pelanggan berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $customers = Customers::findOrFail($id);
        $customers->delete();
        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus!');
    }
}
