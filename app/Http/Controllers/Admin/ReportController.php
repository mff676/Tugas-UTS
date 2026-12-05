<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Film;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from'    => ['nullable', 'date'],
            'to'      => ['nullable', 'date', 'after_or_equal:from'],
            'film_id' => ['nullable', 'exists:films,id'],
        ], [
            'from.date'         => 'Format tanggal awal tidak valid.',
            'to.date'           => 'Format tanggal akhir tidak valid.',
            'to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            'film_id.exists'    => 'Film yang dipilih tidak ditemukan.',
        ]);

        // Default filter: bulan berjalan
        $from   = $request->input('from', now()->startOfMonth()->toDateString());
        $to     = $request->input('to', now()->endOfMonth()->toDateString());
        $filmId = $request->input('film_id');

        $query = Booking::with(['user', 'schedule.film'])
            ->where('status', 'paid')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        if ($filmId) {
            $query->whereHas('schedule', fn ($q) => $q->where('film_id', $filmId));
        }

        $bookings = $query->latest()->get();

        $totalTiket       = $bookings->sum('total_seats');
        $totalPendapatan  = $bookings->sum('total_price');
        $films            = Film::orderBy('title')->get(['id', 'title']);

        return view('admin.reports.index', compact(
            'bookings', 'films', 'from', 'to', 'filmId', 'totalTiket', 'totalPendapatan'
        ));
    }
}