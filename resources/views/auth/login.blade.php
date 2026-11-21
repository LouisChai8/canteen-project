<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SEMAT Kantin Sekolah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes slideFromLeft {
            0% {
                opacity: 0;
                transform: translateX(-36px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideFromRight {
            0% {
                opacity: 0;
                transform: translateX(36px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .anim-panel-left {
            animation: slideFromLeft 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .anim-form-right {
            animation: slideFromRight 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .page-leaving-left .anim-panel-left {
            opacity: 0;
            transform: translateX(-36px);
            transition: all 0.32s cubic-bezier(0.4, 0, 1, 1);
        }

        .page-leaving-left .anim-form-right {
            opacity: 0;
            transform: translateX(36px);
            transition: all 0.32s cubic-bezier(0.4, 0, 1, 1);
        }
    </style>
</head>

<body id="authBody" class="min-h-screen bg-[#f5efe9] text-stone-800 antialiased selection:bg-[#59142b] selection:text-white overflow-x-hidden">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        <!-- Kiri: Panel Maroon & Gambar -->
        <div class="anim-panel-left hidden lg:flex lg:col-span-6 xl:col-span-7 relative bg-[#59142b] text-white p-12 flex-col justify-between overflow-hidden">
            <img src="{{ asset('images/auth-hero-login.png') }}" alt="Menu Kantin SEMAT"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-35 mix-blend-luminosity">
            <div class="absolute inset-0 bg-gradient-to-br from-[#3d0b1d]/90 via-[#59142b]/80 to-[#290612]/95"></div>

            <!-- Top Bar -->
            <div class="relative z-10 flex items-center justify-between">
                <div class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-md border border-white/15 px-4 py-2 rounded-full">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>
                    <span class="text-xs font-bold tracking-widest uppercase">SEMAT &bull; Kantin</span>
                </div>
                <span class="text-xs text-rose-100/75 font-medium">Jam Istirahat Siap Pesan</span>
            </div>

            <!-- Center Copy + Highlight Card -->
            <div class="relative z-10 my-auto max-w-xl space-y-6">
                <h1 class="text-4xl xl:text-5xl font-black tracking-tight leading-[1.1]">
                    Jajan di kantin SEMAT.
                </h1>
                <p class="text-sm text-rose-100/80 leading-relaxed max-w-md">
                    Pilih menu favorit kalian dari kelas, atur catatan pesanan, lalu ambil pas waktunya tiba. Simpel, cepat, dan anti antri panjang.
                </p>

                <div class="bg-[#fffaf5] text-stone-800 rounded-2xl p-4 shadow-2xl border border-amber-200/60 max-w-md flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-[#59142b] text-amber-300 flex items-center justify-center font-black text-lg shrink-0">
                        #1
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#59142b]">Best Seller di Kantin SEMAT</p>
                        <p class="text-sm font-extrabold text-stone-900">Nasi Ayam Geprek &bull; Es Matcha Latte</p>
                        <p class="text-[11px] text-stone-500">Siap disiapkan setiap hari di SEMAT</p>
                    </div>
                </div>
            </div>

            <!-- Bottom -->
            <div class="relative z-10 flex items-center justify-between text-xs text-rose-100/65 pt-4 border-t border-white/10">
                <span>SEMAT Kantin Sekolah</span>
                <span>Pesan Menu Tanpa Antri</span>
            </div>
        </div>

        <!-- Kanan: Form Putih -->
        <div class="anim-form-right lg:col-span-6 xl:col-span-5 flex flex-col justify-between p-6 sm:p-10 xl:p-14 bg-[#fffdfb]">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <a href="{{ route('login') }}" class="flex items-center gap-2 text-[#59142b] font-black tracking-tight text-lg">
                    <span class="w-8 h-8 rounded-lg bg-[#59142b] text-amber-300 flex items-center justify-center text-sm">S</span>
                    <span>SEMAT</span>
                </a>
                <a href="{{ route('register') }}" data-auth-nav
                    class="text-xs font-bold px-4 py-2 rounded-full border border-[#59142b]/25 text-[#59142b] hover:bg-[#59142b] hover:text-white transition">
                    Buat Akun
                </a>
            </div>

            <!-- Main Form -->
            <div class="my-auto py-10 max-w-md w-full mx-auto space-y-7">
                <div class="space-y-1.5">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#9e3b5b]">Selamat Datang Kembali</p>
                    <h2 class="text-3xl font-black text-stone-900 tracking-tight">Masuk ke Akun kalian</h2>
                    <p class="text-xs text-stone-500">Masukkan email dan password yang udah terdaftar buat mulai jajan.</p>
                </div>

                @if (session('success'))
                    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->has('login'))
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
                        {{ $errors->first('login') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-bold text-stone-700">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="contoh@murid.com"
                            class="w-full px-4 py-3.5 text-sm bg-[#f7f2ed] border border-stone-200/90 rounded-2xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-[#59142b] focus:ring-4 focus:ring-[#59142b]/10 transition">
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-xs font-bold text-stone-700">Password</label>
                        <input id="password" type="password" name="password" required
                            placeholder="Masukkan Password"
                            class="w-full px-4 py-3.5 text-sm bg-[#f7f2ed] border border-stone-200/90 rounded-2xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-[#59142b] focus:ring-4 focus:ring-[#59142b]/10 transition">
                    </div>

                    <button type="submit"
                        class="w-full bg-[#59142b] hover:bg-[#430d1f] active:scale-[0.99] text-white font-bold py-3.5 px-6 rounded-2xl text-sm tracking-wide shadow-lg shadow-[#59142b]/20 transition flex items-center justify-center gap-2 cursor-pointer">
                        <span>Masuk Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <div class="pt-2 text-center text-xs text-stone-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" data-auth-nav
                        class="font-extrabold text-[#59142b] underline underline-offset-4 hover:text-[#3d0b1d]">
                        Daftar di sini
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center lg:text-left text-[11px] text-stone-400">
                SEMAT Canteen System &bull; Kelompok 4 PL
            </div>
        </div>

    </div>

    <script>
        document.querySelectorAll('[data-auth-nav]').forEach(link => {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                e.preventDefault();
                document.getElementById('authBody').classList.add('page-leaving-left');
                setTimeout(() => {
                    window.location.href = href;
                }, 280);
            });
        });
    </script>
</body>

</html>