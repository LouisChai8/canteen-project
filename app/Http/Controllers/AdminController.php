<?php

namespace App\Http\Controllers;

use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        $orders = Order::with(['user', 'items.menu'])
            ->latest()
            ->take(10)
            ->get();

        $todayOrdersCount = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');

        return view('admin.dashboard', compact('orders', 'todayOrdersCount', 'todayRevenue'));
    }
}