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

    public function history()
    {
        $histories = [
            [
                'order_id' => '#ORD-20260909-08',
                'date' => '09 Sep 2026 • 10:15 WIB',
                'status' => 'Selesai',
                'total' => 18000,
                'items' => [
                    [
                        'name' => 'Ayam Geprek',
                        'qty' => 1,
                        'note' => 'Level Pedas 2',
                        'price' => 10000,
                        'image' => 'images/Geprek.png'
                    ],
                    [
                        'name' => 'Thai Tea',
                        'qty' => 1,
                        'note' => 'Normal Ice',
                        'price' => 8000,
                        'image' => 'images/Thai.png'
                    ],
                ]
            ],
            [
                'order_id' => '#ORD-20260905-02',
                'date' => '05 Sep 2026 • 12:30 WIB',
                'status' => 'Dibatalkan',
                'total' => 20000,
                'items' => [
                    [
                        'name' => 'Kentang Goreng',
                        'qty' => 2,
                        'note' => '-',
                        'price' => 20000,
                        'image' => 'images/Fries.png'
                    ],
                ]
            ],
        ];

        return view('user.history', compact('histories'));
    }
}