<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $orders = Order::with(['user', 'items.menu'])
            ->latest()
            ->take(10)
            ->get();

        $todayOrdersCount = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');

        // 1. Data Chart: Hari Ini (per 2 jam dari 06:00 - 18:00 jam operasional sekolah)
        $todayLabels = [];
        $todayValues = [];
        for ($hour = 6; $hour <= 18; $hour += 2) {
            $start = today()->setHour($hour)->setMinute(0)->setSecond(0);
            $end = today()->setHour($hour + 1)->setMinute(59)->setSecond(59);

            $todayLabels[] = sprintf('%02d:00', $hour);
            $todayValues[] = (int) Order::whereBetween('created_at', [$start, $end])
                ->where('status', '!=', 'cancelled')
                ->sum('total_price');
        }

        // 2. Data Chart: 7 Hari Terakhir
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $sevenDaysLabels = [];
        $sevenDaysValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $sevenDaysLabels[] = [$dayNames[$date->dayOfWeek], $date->translatedFormat('j M')];
            $sevenDaysValues[] = (int) Order::whereDate('created_at', $date)
                ->where('status', '!=', 'cancelled')
                ->sum('total_price');
        }

        // 3. Data Chart: 1 Bulan Terakhir (30 hari)
        $monthLabels = [];
        $monthValues = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $monthLabels[] = $date->translatedFormat('j M');
            $monthValues[] = (int) Order::whereDate('created_at', $date)
                ->where('status', '!=', 'cancelled')
                ->sum('total_price');
        }

        $chartData = [
            'today' => [
                'title'  => 'Penjualan Hari Ini',
                'labels' => $todayLabels,
                'values' => $todayValues,
            ],
            '7days' => [
                'title'  => 'Penjualan 7 Hari Terakhir',
                'labels' => $sevenDaysLabels,
                'values' => $sevenDaysValues,
            ],
            '1month' => [
                'title'  => 'Penjualan 1 Bulan Terakhir',
                'labels' => $monthLabels,
                'values' => $monthValues,
            ],
        ];

        return view('admin.dashboard', compact('orders', 'todayOrdersCount', 'todayRevenue', 'chartData'));
    }
}