@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-20">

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

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-[#59142b]">Pesanan Saya</h2>
            <p class="text-xs text-slate-500">Tunjukkan kode pengambilan ke penjaga kantin saat ambil pesanan.</p>
        </div>
    </div>

    @if ($orders->isEmpty())
        <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center space-y-3">
            <h3 class="font-bold text-slate-800 text-base">Tidak Ada Pesanan Aktif</h3>
            <p class="text-xs text-slate-400 max-w-xs mx-auto">Belum ada pesanan baru yang sedang diproses.</p>
            <a href="{{ route('catalog') }}" class="inline-block mt-2 bg-[#59142b] text-white text-xs font-bold px-6 py-3 rounded-2xl shadow-sm hover:opacity-90 transition">
                Pesan Makanan Sekarang
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">ID Pesanan</span>
                            <span class="text-xs font-extrabold text-slate-800">#ORD-{{ $order->id }}</span>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <div class="bg-[#f5efe9] border border-[#59142b]/25 px-3.5 py-1.5 rounded-xl text-center">
                                <span class="text-[9px] font-bold uppercase tracking-wider text-[#59142b]/75 block">Kode Ambil</span>
                                <span class="text-sm font-black tracking-widest text-[#59142b]">{{ $order->pickup_code }}</span>
                            </div>

                            <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $order->status === 'processing' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $order->status === 'processing' ? 'Sedang Disiapkan' : 'Menunggu Konfirmasi' }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach ($order->items as $item)
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden shrink-0">
                                        <img src="{{ $item->menu->image_url ?? asset('images/Geprek.png') }}" alt="{{ $item->menu->name }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800">
                                            {{ $item->menu->name }} <span class="text-[#59142b]">x{{ $item->quantity }}</span>
                                        </p>
                                    </div>
                                </div>
                                <span class="font-bold text-slate-700">
                                    Rp{{ number_format((int) $item->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @if ($order->notes)
                        <div class="bg-[#f5efe9] border border-[#59142b]/15 rounded-xl px-3.5 py-2.5 text-xs">
                            <span class="font-bold text-[#59142b]">Catatan:</span>
                            <span class="text-slate-700">{{ $order->notes }}</span>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase block font-semibold">Total Pembayaran</span>
                            <span class="text-sm font-extrabold text-[#59142b]">
                                Rp{{ number_format((int) $order->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection