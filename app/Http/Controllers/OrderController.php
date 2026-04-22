<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customers;
use App\Models\Orders;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Orders::with('customers')->get();
        return view('orders.index', compact('orders'));
    }

    public function show(string $id)
    {
        $orders = Orders::with('customers')->findOrFail($id);
        return view('orders.show', compact('orders'));
    }

    public function create()
    {
        $customers = Customers::all();
        return view('orders.create', compact('customers'));
    }

    public function store (Request $request)
    {
        $request->validate([
            'order_date'    => 'required|date',
            'total_price'   => 'required|string|max:255',
            'status'        => 'required|in:Proses,Selesai',
            'customer_id'   => 'required|exists:customers,id',
        ]);

        Orders::create($request->all());
        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $orders = Orders::findOrFail($id);
        $customers = Customers::all();
        return view('orders.edit', compact('orders', 'customers'));
    }

    public function update(Request $request, string $id)
    {
        $orders = Orders::findOrFail($id);

        $request->validate([
            'order_date'    => 'required|date',
            'total_price'   => 'required|string|max:255',
            'status'        => 'required|in:Proses,Selesai',
            'customer_id'   => 'required|exists:customers,id',
        ]);

        Orders::update($request->all());
        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $orders = Orders::findOrFail($id);
        $orders->delete();
        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }
}
