@extends('layouts.admin')

@section('content')
    <main class="max-w-6xl mx-auto w-full px-6 py-8 space-y-6 flex-grow">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h1 class="text-2xl font-black text-slate-900">Dashboard Penjual</h1>

            <!-- Form Verifikasi Kode Ambil -->
            <form action="{{ route('orders.verify_code') }}" method="POST" class="flex items-center gap-2">
                @csrf
                <input type="text" name="pickup_code" required maxlength="10" placeholder="Masukkan kode ambil..."
                    class="px-4 py-2.5 text-xs font-bold uppercase tracking-widest bg-white border border-slate-300 rounded-xl focus:outline-none focus:border-[#59142b]">
                <button type="submit"
                    class="bg-[#59142b] hover:bg-[#430f20] text-white text-xs font-bold px-4 py-2.5 rounded-xl transition cursor-pointer">
                    Verifikasi &amp; Selesai
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 text-xs font-semibold p-4 rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-100 border border-rose-300 text-rose-800 text-xs font-semibold p-4 rounded-2xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div
                class="bg-gradient-to-r from-rose-100/60 to-rose-50/40 p-5 rounded-2xl border border-rose-100/80 flex items-center gap-4">
                <div
                    class="w-12 h-12 bg-[#59142b] text-white rounded-xl flex items-center justify-center font-bold shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500">Total Pesanan Hari Ini</p>
                    <h3 class="text-2xl font-black text-slate-900">{{ $todayOrdersCount }}</h3>
                </div>
            </div>

            <div
                class="bg-gradient-to-r from-rose-100/60 to-rose-50/40 p-5 rounded-2xl border border-rose-100/80 flex items-center gap-4">
                <div
                    class="w-12 h-12 bg-[#59142b] text-white rounded-xl flex items-center justify-center font-bold shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500">Total Pendapatan Hari Ini</p>
                    <h3 class="text-2xl font-black text-slate-900">Rp{{ number_format((int) $todayRevenue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-[#59142b] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <h2 id="chartTitle" class="text-base font-extrabold text-slate-900">Penjualan 7 Hari Terakhir</h2>
                </div>

                <select id="chartFilter"
                    class="bg-rose-50/60 border border-rose-100 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-xl focus:outline-none cursor-pointer">
                    <option value="today">Hari ini</option>
                    <option value="7days" selected>7 Hari Terakhir</option>
                    <option value="1month">1 Bulan Terakhir</option>
                </select>
            </div>

            <div class="h-64 relative w-full">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Table Pesanan Terbaru -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-[#59142b] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <h2 class="text-base font-extrabold text-slate-900">Pesanan Terbaru</h2>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-2">
                    <thead>
                        <tr class="bg-rose-100/50 text-[11px] font-extrabold text-slate-700">
                            <th class="py-3 px-4 rounded-l-xl">No. Pesanan</th>
                            <th class="py-3 px-4">Kode Ambil</th>
                            <th class="py-3 px-4">Nama Siswa</th>
                            <th class="py-3 px-4">Menu</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right rounded-r-xl">Total</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs font-semibold text-slate-700">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3 px-4 font-bold text-slate-900">#ORD-{{ $order->id }}</td>
                                <td class="py-3 px-4 font-black tracking-wider text-[#59142b]">{{ $order->pickup_code ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $order->user->name ?? 'Murid' }}</td>
                                <td class="py-3 px-4">
                                    {{ $order->items->map(fn ($i) => ($i->menu->name ?? 'Menu') . ' x' . $i->quantity)->implode(', ') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold
                                        {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($order->status === 'processing' ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-bold text-slate-900">
                                    Rp{{ number_format((int) $order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection