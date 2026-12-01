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
                <span class="text-[11px] font-semibold text-slate-400">Klik pesanan untuk melihat detail &amp; catatan</span>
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
                            <th class="py-3 px-4 text-right">Total</th>
                            <th class="py-3 px-4 text-center rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs font-semibold text-slate-700">
                        @forelse ($orders as $order)
                            @php
                                $orderPayload = [
                                    'id'          => $order->id,
                                    'pickup_code' => $order->pickup_code ?? '-',
                                    'customer'    => $order->user->name ?? 'Murid',
                                    'status'      => $order->status,
                                    'notes'       => $order->notes,
                                    'total_price' => (int) $order->total_price,
                                    'created_at'  => $order->created_at ? $order->created_at->toIso8601String() : null,
                                    'items'       => $order->items->map(fn ($i) => [
                                        'name'     => $i->menu->name ?? 'Menu',
                                        'quantity' => (int) $i->quantity,
                                        'price'    => (int) $i->price,
                                        'subtotal' => (int) $i->price * (int) $i->quantity,
                                    ])->values(),
                                ];
                            @endphp
                            <tr onclick='openOrderModal(@json($orderPayload))'
                                class="hover:bg-rose-50/50 transition cursor-pointer group">
                                <td class="py-3 px-4 font-bold text-slate-900">#ORD-{{ $order->id }}</td>
                                <td class="py-3 px-4 font-black tracking-wider text-[#59142b]">{{ $order->pickup_code ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $order->user->name ?? 'Murid' }}</td>
                                <td class="py-3 px-4 max-w-xs truncate">
                                    {{ $order->items->map(fn ($i) => ($i->menu->name ?? 'Menu') . ' x' . $i->quantity)->implode(', ') }}
                                    @if ($order->notes)
                                        <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#f5efe9] text-[#59142b] border border-[#59142b]/20">
                                            Ada Catatan
                                        </span>
                                    @endif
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
                                <td class="py-3 px-4 text-center">
                                    <button type="button"
                                        class="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-[#f5efe9] text-[#59142b] group-hover:bg-[#59142b] group-hover:text-white transition cursor-pointer">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Detail Pesanan -->
    <div id="orderDetailModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-100 overflow-hidden animate-fadeIn">
            <!-- Header Modal -->
            <div class="bg-[#59142b] text-white px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/75 font-semibold">Detail Pesanan</p>
                    <h3 id="modalOrderId" class="text-lg font-black tracking-wide">#ORD-0</h3>
                </div>
                <button type="button" onclick="closeOrderModal()"
                    class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center font-bold text-sm transition cursor-pointer">
                    ✕
                </button>
            </div>

            <!-- Body Modal -->
            <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">
                <!-- Info Utama -->
                <div class="grid grid-cols-2 gap-3 bg-[#f5efe9] p-4 rounded-2xl border border-[#59142b]/15">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Nama Siswa</span>
                        <span id="modalCustomer" class="text-xs font-extrabold text-slate-900">-</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Kode Ambil</span>
                        <span id="modalPickupCode" class="text-sm font-black tracking-widest text-[#59142b]">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Waktu Pesan</span>
                        <span id="modalCreatedAt" class="text-xs font-semibold text-slate-700 block">-</span>
                        <span id="modalElapsedTime" class="text-[11px] font-bold text-[#59142b] block mt-0.5">-</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Status</span>
                        <span id="modalStatus" class="inline-block mt-0.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold">-</span>
                    </div>
                </div>

                <!-- Catatan / Notes -->
                <div class="space-y-1.5">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 block">Catatan Pesanan (Notes)</span>
                    <div id="modalNotesBox" class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-3.5 text-xs text-slate-800 font-medium">
                        <p id="modalNotes" class="whitespace-pre-line">-</p>
                    </div>
                </div>

                <!-- Rincian Menu -->
                <div class="space-y-2">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 block">Rincian Menu</span>
                    <div id="modalItemsList" class="divide-y divide-slate-100 border border-slate-100 rounded-2xl px-4">
                        <!-- Diisi via JS -->
                    </div>
                </div>

                <!-- Total -->
                <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                    <span class="text-xs font-bold text-slate-500 uppercase">Total Pembayaran</span>
                    <span id="modalTotal" class="text-lg font-black text-[#59142b]">Rp0</span>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeOrderModal()"
                    class="px-5 py-2.5 rounded-xl bg-[#59142b] hover:bg-[#430f20] text-white text-xs font-bold transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('orderDetailModal');
    let activeOrderTimestamp = null;
    let timeTickerInterval = null;

    function formatRupiah(amount) {
        return 'Rp' + Number(amount || 0).toLocaleString('id-ID');
    }

    function formatElapsed(isoString) {
        if (!isoString) return '';
        const orderTime = new Date(isoString).getTime();
        if (Number.isNaN(orderTime)) return '';

        const diffSec = Math.max(0, Math.floor((Date.now() - orderTime) / 1000));
        if (diffSec < 60) return `Baru saja (${diffSec}d lalu)`;

        const diffMin = Math.floor(diffSec / 60);
        if (diffMin < 60) return `${diffMin} menit lalu`;

        const diffHours = Math.floor(diffMin / 60);
        const remMin = diffMin % 60;
        return remMin > 0 ? `${diffHours} jam ${remMin} menit lalu` : `${diffHours} jam lalu`;
    }

    function refreshOrderTime() {
        const createdAtEl = document.getElementById('modalCreatedAt');
        const elapsedEl = document.getElementById('modalElapsedTime');

        if (!activeOrderTimestamp) {
            createdAtEl.textContent = '-';
            elapsedEl.textContent = '';
            return;
        }

        const dateObj = new Date(activeOrderTimestamp);
        createdAtEl.textContent = dateObj.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
        elapsedEl.textContent = formatElapsed(activeOrderTimestamp);
    }

    function openOrderModal(order) {
        document.getElementById('modalOrderId').textContent = '#ORD-' + order.id;
        document.getElementById('modalCustomer').textContent = order.customer;
        document.getElementById('modalPickupCode').textContent = order.pickup_code;
        document.getElementById('modalTotal').textContent = formatRupiah(order.total_price);

        activeOrderTimestamp = order.created_at || null;
        refreshOrderTime();
        clearInterval(timeTickerInterval);
        timeTickerInterval = setInterval(refreshOrderTime, 1000);

        const statusEl = document.getElementById('modalStatus');
        statusEl.textContent = String(order.status || '').toUpperCase();
        statusEl.className = 'inline-block mt-0.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold ' +
            (order.status === 'completed'
                ? 'bg-emerald-100 text-emerald-800'
                : (order.status === 'processing' ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800'));

        const notesEl = document.getElementById('modalNotes');
        const notesBox = document.getElementById('modalNotesBox');
        if (order.notes && order.notes.trim() !== '') {
            notesEl.textContent = order.notes;
            notesEl.classList.remove('italic', 'text-slate-400');
            notesBox.className = 'bg-[#f5efe9] border border-[#59142b]/20 rounded-2xl p-3.5 text-xs text-slate-800 font-semibold';
        } else {
            notesEl.textContent = 'Tidak ada catatan dari pembeli.';
            notesEl.classList.add('italic', 'text-slate-400');
            notesBox.className = 'bg-slate-50 border border-slate-200/70 rounded-2xl p-3.5 text-xs text-slate-400';
        }

        const itemsList = document.getElementById('modalItemsList');
        itemsList.innerHTML = '';
        (order.items || []).forEach(item => {
            const row = document.createElement('div');
            row.className = 'py-3 flex items-center justify-between text-xs';
            row.innerHTML = `
                <div>
                    <p class="font-bold text-slate-800">${item.name}</p>
                    <p class="text-[11px] text-slate-400">${item.quantity} x ${formatRupiah(item.price)}</p>
                </div>
                <span class="font-extrabold text-slate-900">${formatRupiah(item.subtotal)}</span>
            `;
            itemsList.appendChild(row);
        });

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeOrderModal() {
        clearInterval(timeTickerInterval);
        activeOrderTimestamp = null;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeOrderModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeOrderModal();
        }
    });
</script>
@endpush