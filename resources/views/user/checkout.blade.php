@extends('layouts.app')

@section('content')
    <div class="space-y-6 max-w-6xl mx-auto pb-10">

        <div class="space-y-1">
            <div class="flex items-center gap-3">
                <a href="{{ route('catalog') }}"
                    class="w-9 h-9 rounded-full bg-[#59142b] text-white flex items-center justify-center hover:opacity-90 transition shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </a>
                <h1 class="text-2xl font-bold text-[#59142b]">Pembayaran</h1>
            </div>
            <p class="text-sm text-slate-500 pl-12">Tinjau detail pesanan Anda dan pilih waktu pengambilan.</p>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            @csrf

            <!-- Left Column -->
            <div class="lg:col-span-7 flex flex-col h-full space-y-6">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4 flex-1 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                            <h2 class="text-base font-bold text-slate-800">Detail Pesanan</h2>
                        </div>

                        @foreach ($cartItems as $item)
                            <div class="flex items-start justify-between gap-4 py-2 border-b border-slate-100 last:border-0">
                                <div class="flex items-start gap-3.5">
                                    <img src="{{ $item->menu->image_url ?? asset('images/Geprek.png') }}" alt="{{ $item->menu->name }}"
                                        class="w-16 h-16 rounded-xl object-cover shrink-0 bg-slate-100">
                                    <div class="pt-0.5">
                                        <h3 class="text-base font-bold text-slate-800 leading-tight">{{ $item->menu->name }}</h3>
                                        @if ($item->note)
                                            <p class="text-xs text-slate-500 mt-1">{{ $item->note }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-1 shrink-0">
                                    <span class="text-sm font-bold text-slate-900">
                                        Rp{{ number_format((int) $item->menu->price * $item->quantity, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs font-semibold text-slate-500">x{{ $item->quantity }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-3 shrink-0">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <h2 class="text-base font-bold text-slate-800">Notes</h2>
                        <span id="notesCounter" class="text-[11px] font-semibold text-slate-400">0/150</span>
                    </div>
                    <textarea id="notesInput" name="notes" rows="3" maxlength="150" placeholder="Tambahkan catatan khusus untuk pesanan Anda..."
                        class="w-full text-sm p-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#59142b] resize-none">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Right Column -->
            <div class="lg:col-span-5 flex flex-col h-full space-y-6">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4 shrink-0">
                    <h2 class="text-base font-bold text-slate-800 pb-2 border-b border-slate-100">Waktu Pengambilan</h2>

                    <div class="grid grid-cols-2 gap-3">
                        @php
                            $pickupTimes = [
                                'before_class' => 'Sebelum masuk',
                                'break_1'      => 'Istirahat pertama',
                                'break_2'      => 'Istirahat kedua',
                                'after_school' => 'Setelah pulang sekolah',
                            ];
                        @endphp

                        @foreach ($pickupTimes as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="pickup_time" value="{{ $value }}" class="peer hidden"
                                    @checked(old('pickup_time', 'before_class') === $value)>
                                <div class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl transition duration-200 bg-[#ba798c]/30 text-slate-700 hover:bg-[#ba798c]/50 peer-checked:bg-[#59142b] peer-checked:text-white peer-checked:shadow-sm">
                                    <span class="text-xs font-semibold text-center">{{ $label }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4 flex-1 flex flex-col justify-between">
                    <div class="space-y-4">
                        <h2 class="text-base font-bold text-slate-800 pb-2 border-b border-slate-100">Ringkasan</h2>

                        <div class="space-y-2 text-xs">
                            @foreach ($cartItems as $item)
                                <div class="flex justify-between text-slate-600">
                                    <span>{{ $item->menu->name }} (x{{ $item->quantity }})</span>
                                    <span class="font-semibold text-slate-800">
                                        Rp{{ number_format((int) $item->menu->price * $item->quantity, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-700">Total Pembayaran</span>
                            <span class="text-base font-extrabold text-[#59142b]">
                                Rp{{ number_format($totalPrice, 0, ',', '.') }}
                            </span>
                        </div>

                        <button type="submit"
                            class="w-full bg-[#59142b] hover:bg-[#430f20] text-white font-semibold py-3 px-4 rounded-xl shadow-md transition text-sm cursor-pointer">
                            Pesan Sekarang
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notesInput = document.getElementById('notesInput');
            const notesCounter = document.getElementById('notesCounter');
            if (notesInput && notesCounter) {
                const updateCounter = () => {
                    notesCounter.textContent = `${notesInput.value.length}/150`;
                };
                updateCounter();
                notesInput.addEventListener('input', updateCounter);
            }
        });
    </script>
@endsection