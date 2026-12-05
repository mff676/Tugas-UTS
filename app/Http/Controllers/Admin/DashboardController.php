<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Film;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Hanya transaksi berstatus "paid" yang dihitung sebagai penjualan
        $paid = fn () => Booking::where('status', 'paid');

        $totalFilm  = Film::count();
        $filmTayang = Film::where('status', 'now_playing')->count();

        $tiketTerjual   = (int) $paid()->sum('total_seats');
        $totalTransaksi = $paid()->count();
        $pendapatan     = (int) $paid()->sum('total_price');

        // Perbandingan pendapatan 7 hari terakhir vs 7 hari sebelumnya
        $mingguIni = (int) $paid()->where('created_at', '>=', now()->subDays(7))->sum('total_price');
        $mingguLalu = (int) $paid()
            ->whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])
            ->sum('total_price');
        $pertumbuhan = $mingguLalu > 0
            ? round((($mingguIni - $mingguLalu) / $mingguLalu) * 100)
            : null;

        $totalUser     = User::count();
        $totalAdmin    = User::where('role', 'admin')->count();
        $totalCustomer = $totalUser - $totalAdmin;

        // 5 transaksi terbaru (eager loading supaya tidak N+1 query)
        $transaksiTerbaru = Booking::with(['user', 'schedule.film', 'schedule.studio', 'seats'])
            ->where('status', 'paid')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalFilm', 'filmTayang', 'tiketTerjual', 'totalTransaksi', 'pendapatan',
            'pertumbuhan', 'totalUser', 'totalAdmin', 'totalCustomer', 'transaksiTerbaru'
        ));
    }
}
