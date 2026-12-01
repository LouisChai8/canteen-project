<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Penjual - SEMAT' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-[#f8f6f7] font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- Header Navbar -->
    <header class="bg-[#59142b] text-white px-8 py-4 flex items-center justify-between shadow-md relative">
        <div class="text-xl font-black tracking-wider z-10">SEMAT</div>

        <nav class="absolute inset-0 flex items-center justify-center space-x-8 text-xs font-semibold pointer-events-none">
            <a href="{{ route('admin.dashboard') }}"
                class="text-white border-b-2 border-white pb-1 pointer-events-auto">Dashboard</a>
        </nav>

        <div class="flex items-center space-x-4 z-10">
            <div class="w-9 h-9 rounded-full border-2 border-white/80 overflow-hidden shadow-sm">
                <img src="{{ asset('images/profile2.png') }}" alt="Profile Admin" class="w-full h-full object-cover">
            </div>

            <!-- Tombol Logout Admin -->
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="bg-rose-900/60 hover:bg-rose-900 text-white text-xs font-bold px-3 py-2 rounded-xl transition cursor-pointer"
                    title="Keluar Akun">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <!-- Content Injector -->
    @yield('content')

    <!-- Footer -->
    <footer class="bg-[#59142b] text-white px-8 py-3 flex items-center justify-between text-xs font-semibold mt-8">
        <div class="tracking-wider">SEMAT</div>
        <div class="text-white/70">©2026 SEMAT Kelompok 4</div>
    </footer>

    <!-- Script Init Chart.js -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartElem = document.getElementById('salesChart');
            if (chartElem) {
                const ctx = chartElem.getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 250);
                gradient.addColorStop(0, 'rgba(89, 20, 43, 0.25)');
                gradient.addColorStop(1, 'rgba(89, 20, 43, 0.0)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: [
                            ['Sen', '1 Sep'],
                            ['Sel', '2 Sep'],
                            ['Rab', '3 Sep'],
                            ['Kam', '4 Sep'],
                            ['Jum', '5 Sep'],
                            ['Sab', '6 Sep'],
                            ['Min', '7 Sep'],
                            ['Sen', '8 Sep']
                        ],
                        datasets: [{
                            data: [210000, 320000, 290000, 460000, 320000, 465000, 350000, 620000],
                            borderColor: '#59142b',
                            borderWidth: 2,
                            backgroundColor: gradient,
                            fill: true,
                            tension: 0.3,
                            pointBackgroundColor: '#59142b',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 800000,
                                ticks: {
                                    stepSize: 200000,
                                    callback: function (value) {
                                        return value === 0 ? '0' : (value / 1000) + 'K';
                                    },
                                    font: { size: 11, weight: 'bold' },
                                    color: '#64748b'
                                },
                                grid: { color: '#f1f5f9' }
                            },
                            x: {
                                ticks: {
                                    font: { size: 11, weight: 'bold' },
                                    color: '#64748b'
                                },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>

</html>