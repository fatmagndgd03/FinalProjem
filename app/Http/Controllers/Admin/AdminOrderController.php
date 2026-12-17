<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items'])->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Hazırlanıyor,Kargoda,Teslim Edildi,İptal Edildi'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', '#' . $order->order_number . ' numaralı siparişin durumu güncellendi.');
    }
}
