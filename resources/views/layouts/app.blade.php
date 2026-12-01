<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEMAT - Kantin Sekolah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f8f6f6] text-slate-800 font-sans flex flex-col min-h-screen">

    @php
        $userId = auth()->id();
        $hasCart = $userId ? \App\Models\Cart::where('user_id', $userId)->exists() : false;
        $hasActiveOrder = $userId
            ? \App\Models\Order::where('user_id', $userId)->whereIn('status', ['pending', 'processing'])->exists()
            : false;
    @endphp

    <!-- Header -->
    <header
        class="relative bg-gradient-to-r from-[#56021F] via-[#59142b] to-[#D17D98] text-white px-8 py-3 flex items-center justify-between sticky top-0 z-50 shadow-md">

        <a href="{{ route('catalog') }}" class="text-xl font-bold tracking-wider">SEMAT</a>

        <nav class="hidden md:flex items-center gap-8 text-sm font-medium absolute left-1/2 -translate-x-1/2">
            <a href="{{ route('catalog') }}"
                class="pb-1 transition {{ request()->routeIs('catalog') ? 'text-white border-b-2 border-white font-semibold' : 'text-white/85 hover:text-pink-200' }}">
                Katalog
            </a>

            @if ($hasActiveOrder)
                <a href="{{ route('orders') }}"
                    class="pb-1 transition {{ request()->routeIs('orders') ? 'text-white border-b-2 border-white font-semibold' : 'text-white/85 hover:text-pink-200' }}">
                    Pesanan Saya
                </a>
            @else
                <span class="pb-1 opacity-45 cursor-not-allowed select-none" title="Belum ada pesanan aktif">Pesanan Saya</span>
            @endif

            @if ($hasCart)
                <a href="{{ route('checkout') }}"
                    class="pb-1 transition {{ request()->routeIs('checkout') ? 'text-white border-b-2 border-white font-semibold' : 'text-white/85 hover:text-pink-200' }}">
                    Pembayaran
                </a>
            @else
                <span class="pb-1 opacity-45 cursor-not-allowed select-none" title="Keranjang masih kosong">Pembayaran</span>
            @endif
        </nav>

        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-slate-300 overflow-hidden border border-white/50">
                <img src="{{ asset('images/Profile.png') }}" alt="Profile" class="w-full h-full object-cover">
            </div>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="bg-rose-900/60 hover:bg-rose-900 text-white text-xs font-semibold px-3 py-2 rounded-lg transition cursor-pointer"
                    title="Keluar Akun">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#7d3248] text-white px-8 py-4 mt-auto flex justify-between items-center text-xs">
        <span class="font-bold tracking-wider text-sm">SEMAT</span>
        <span class="opacity-80">©2026 SEMAT Kelompok 4</span>
    </footer>

</body>

</html>