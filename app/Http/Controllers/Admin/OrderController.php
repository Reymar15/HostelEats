<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Support\AdminSampleData;

class OrderController extends Controller
{
    public function index()
    {
        $orders = AdminSampleData::collection('orders');

        return view('admin.orders.index', compact('orders'));
    }

    public function show(int $order)
    {
        $order = AdminSampleData::find('orders', $order);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, int $order): RedirectResponse
    {
        return back()->with('success', 'Order updated successfully.');
    }

    public function destroy(int $order): RedirectResponse
    {
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    }
}
