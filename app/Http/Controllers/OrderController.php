<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.menu')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'processing'])
            ->latest()
            ->get();

        return view('user.orders', compact('orders'));
    }

    public function checkout()
    {
        $cartItems = Cart::with('menu')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('catalog')->with('error', 'Keranjang lo masih kosong.');
        }

        $totalPrice = $cartItems->sum(fn ($item) => (int) $item->menu->price * $item->quantity);

        return view('user.checkout', compact('cartItems', 'totalPrice'));
    }

    public function store(Request $request)
    {
        $userId = auth()->id();
        $cartItems = Cart::with('menu')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('catalog')->with('error', 'Keranjang lo kosong.');
        }

        DB::transaction(function () use ($userId, $cartItems) {
            $totalPrice = $cartItems->sum(fn ($item) => (int) $item->menu->price * $item->quantity);

            $order = Order::create([
                'user_id'     => $userId,
                'total_price' => $totalPrice,
                'status'      => 'pending',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id'  => $item->menu_id,
                    'quantity' => $item->quantity,
                    'price'    => $item->menu->price,
                ]);
            }

            Cart::where('user_id', $userId)->delete();
        });

        return redirect()->route('orders')->with('success', 'Pesanan berhasil dibuat!');
    }
}