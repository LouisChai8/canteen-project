<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function generatePickupCode(): string
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

        do {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (Order::where('pickup_code', $code)->exists());

        return $code;
    }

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

        $pickupCode = $this->generatePickupCode();

        DB::transaction(function () use ($userId, $cartItems, $pickupCode) {
            $totalPrice = $cartItems->sum(fn ($item) => (int) $item->menu->price * $item->quantity);

            $order = Order::create([
                'user_id'     => $userId,
                'total_price' => $totalPrice,
                'status'      => 'pending',
                'pickup_code' => $pickupCode,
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

        return redirect()->route('orders')->with('success', "Pesanan dibuat! Kode Ambil: {$pickupCode}");
    }

    public function completeByCode(Request $request)
    {
        $request->validate([
            'pickup_code' => 'required|string',
        ]);

        $code = strtoupper(trim($request->pickup_code));

        $order = Order::where('pickup_code', $code)
            ->whereIn('status', ['pending', 'processing'])
            ->first();

        if (!$order) {
            return back()->with('error', 'Kode pengambilan tidak ditemukan atau pesanan sudah selesai.');
        }

        $order->update(['status' => 'completed']);

        return back()->with('success', "Pesanan #ORD-{$order->id} dengan kode (Kode: {$code}) berhasil diterima!");
    }
}