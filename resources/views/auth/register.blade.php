<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SEMAT Kantin Sekolah</title>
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

        .anim-form-left {
            animation: slideFromLeft 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .anim-panel-right {
            animation: slideFromRight 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .page-leaving-right .anim-form-left {
            opacity: 0;
            transform: translateX(-36px);
            transition: all 0.32s cubic-bezier(0.4, 0, 1, 1);
        }

        .page-leaving-right .anim-panel-right {
            opacity: 0;
            transform: translateX(36px);
            transition: all 0.32s cubic-bezier(0.4, 0, 1, 1);
        }
    </style>
</head>

<body id="authBody"
    class="min-h-screen bg-[#f5efe9] text-stone-800 antialiased selection:bg-[#59142b] selection:text-white overflow-x-hidden">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        <!-- Kiri: Form Putih & Input -->
        <div
            class="anim-form-left lg:col-span-6 xl:col-span-5 flex flex-col justify-between p-6 sm:p-10 xl:p-12 bg-[#fffdfb]">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <a href="{{ route('login') }}" data-auth-nav
                    class="flex items-center gap-2 text-[#59142b] font-black tracking-tight text-lg">
                    <span
                        class="w-8 h-8 rounded-lg bg-[#59142b] text-amber-300 flex items-center justify-center text-sm">S</span>
                    <span>SEMAT</span>
                </a>
                <a href="{{ route('login') }}" data-auth-nav
                    class="text-xs font-bold px-4 py-2 rounded-full border border-[#59142b]/25 text-[#59142b] hover:bg-[#59142b] hover:text-white transition">
                    Masuk Akun
                </a>
            </div>

            <!-- Main Form -->
            <div class="my-auto py-8 max-w-md w-full mx-auto space-y-6">
                <div class="space-y-1.5">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#9e3b5b]">Member Baru Kantin
                    </p>
                    <h1 class="text-3xl font-black text-stone-900 tracking-tight">Buat Akun Baru</h1>
                    <p class="text-xs text-stone-500">Daftar sebagai murid buat mulai memesan makanan di kantin SEMAT.
                    </p>
                </div>

                <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="space-y-1">
                        <label for="name" class="block text-xs font-bold text-stone-700">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                            placeholder="Nama lengkap"
                            class="w-full px-4 py-3 text-xs sm:text-sm bg-[#f7f2ed] border border-stone-200/90 rounded-2xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-[#59142b] focus:ring-4 focus:ring-[#59142b]/10 transition">
                        @error('name')
                            <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1">
                            <label for="username" class="block text-xs font-bold text-stone-700">NIS</label>
                            <input id="username" type="text" name="username" value="{{ old('username') }}"
                                placeholder="NIS"
                                class="w-full px-4 py-3 text-xs sm:text-sm bg-[#f7f2ed] border border-stone-200/90 rounded-2xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-[#59142b] focus:ring-4 focus:ring-[#59142b]/10 transition">
                            @error('username')
                                <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label for="kelas" class="block text-xs font-bold text-stone-700">Kelas</label>
                            <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" placeholder="Kelas"
                                class="w-full px-4 py-3 text-xs sm:text-sm bg-[#f7f2ed] border border-stone-200/90 rounded-2xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-[#59142b] focus:ring-4 focus:ring-[#59142b]/10 transition">
                            @error('kelas')
                                <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="email" class="block text-xs font-bold text-stone-700">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            placeholder="Email"
                            class="w-full px-4 py-3 text-xs sm:text-sm bg-[#f7f2ed] border border-stone-200/90 rounded-2xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-[#59142b] focus:ring-4 focus:ring-[#59142b]/10 transition">
                        @error('email')
                            <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1">
                            <label for="password" class="block text-xs font-bold text-stone-700">Password</label>
                            <input id="password" type="password" name="password" required placeholder="Password"
                                class="w-full px-4 py-3 text-xs sm:text-sm bg-[#f7f2ed] border border-stone-200/90 rounded-2xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-[#59142b] focus:ring-4 focus:ring-[#59142b]/10 transition">
                            @error('password')
                                <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label for="password_confirmation" class="block text-xs font-bold text-stone-700">Konfirmasi
                                Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                placeholder="Konfirmasi Password"
                                class="w-full px-4 py-3 text-xs sm:text-sm bg-[#f7f2ed] border border-stone-200/90 rounded-2xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-[#59142b] focus:ring-4 focus:ring-[#59142b]/10 transition">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#59142b] hover:bg-[#430d1f] active:scale-[0.99] text-white font-bold py-3.5 px-6 rounded-2xl text-sm tracking-wide shadow-lg shadow-[#59142b]/20 transition flex items-center justify-center gap-2 cursor-pointer mt-2">
                        <span>Daftar Akun</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <div class="text-center text-xs text-stone-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" data-auth-nav
                        class="font-extrabold text-[#59142b] underline underline-offset-4 hover:text-[#3d0b1d]">
                        Masuk di sini
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center lg:text-left text-[11px] text-stone-400">
                SEMAT Canteen System &bull; Kelompok 4 PL
            </div>
        </div>

        <!-- Kanan: Panel Maroon & Gambar -->
        <div
            class="anim-panel-right hidden lg:flex lg:col-span-6 xl:col-span-7 relative bg-[#59142b] text-white p-12 flex-col justify-between overflow-hidden">
            <img src="{{ asset('images/auth-hero-register.png') }}" alt="Suasana Kantin SEMAT"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-35 mix-blend-luminosity">
            <div class="absolute inset-0 bg-gradient-to-bl from-[#3d0b1d]/90 via-[#59142b]/80 to-[#290612]/95"></div>

            <div class="relative z-10 flex items-center justify-between">
                <div
                    class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-md border border-white/15 px-4 py-2 rounded-full">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>
                    <span class="text-xs font-bold tracking-widest uppercase">SEMAT &bull; Kantin</span>
                </div>
                <span class="text-xs text-rose-100/75 font-medium">Daftar Sekali, Jajan Berkali - kali!</span>
            </div>

            <div class="relative z-10 my-auto max-w-xl space-y-6">
                <h2 class="text-4xl xl:text-5xl font-black tracking-tight leading-[1.1]">
                    Satu akun buat jajan anti ribet.
                </h2>
                <p class="text-sm text-rose-100/80 leading-relaxed max-w-md">
                    Dari makanan berat, cemilan, sampai minuman dingin. Semua gampang dipilih pesanannya.
                </p>

                <div class="grid grid-cols-3 gap-3 max-w-md pt-1">
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3.5">
                        <p class="text-lg font-black text-amber-300">01</p>
                        <p class="text-xs font-bold mt-0.5">Pilih Menu</p>
                        <p class="text-[11px] text-rose-100/70">Cek katalog &amp; catatan</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3.5">
                        <p class="text-lg font-black text-amber-300">02</p>
                        <p class="text-xs font-bold mt-0.5">Checkout</p>
                        <p class="text-[11px] text-rose-100/70">Ringkas &amp; jelas</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3.5">
                        <p class="text-lg font-black text-amber-300">03</p>
                        <p class="text-xs font-bold mt-0.5">Ambil</p>
                        <p class="text-[11px] text-rose-100/70">Nggak perlu antri lama</p>
                    </div>
                </div>
            </div>

            <div
                class="relative z-10 flex items-center justify-between text-xs text-rose-100/65 pt-4 border-t border-white/10">
                <span>SEMAT Kantin Sekolah</span>
                <span>Untuk Semua Warga Sekolah</span>
            </div>
        </div>

    </div>

    <script>
        document.querySelectorAll('[data-auth-nav]').forEach(link => {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                e.preventDefault();
                document.getElementById('authBody').classList.add('page-leaving-right');
                setTimeout(() => {
                    window.location.href = href;
                }, 280);
            });
        });
    </script>
</body>

</html>