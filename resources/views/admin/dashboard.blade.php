@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    {{-- Kartu statistik --}}
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
        <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-5">
            <div class="flex justify-between items-start">
                <p class="text-[11px] font-bold tracking-wider text-slate-400">TOTAL FILM AKTIF</p>
                <span class="w-9 h-9 rounded-lg bg-rose-500/15 text-rose-400 flex items-center justify-center"><i class="fa-solid fa-film"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold">{{ $totalFilm }} Film</p>
            <p class="text-xs text-emerald-400 mt-1"><i class="fa-solid fa-arrow-trend-up"></i> {{ $filmTayang }} sedang tayang</p>
        </div>

        <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-5">
            <div class="flex justify-between items-start">
                <p class="text-[11px] font-bold tracking-wider text-slate-400">TIKET TERJUAL</p>
                <span class="w-9 h-9 rounded-lg bg-amber-500/15 text-amber-400 flex items-center justify-center"><i class="fa-solid fa-ticket"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold">{{ number_format($tiketTerjual, 0, ',', '.') }} Tiket</p>
            <p class="text-xs text-slate-400 mt-1">Dari {{ $totalTransaksi }} transaksi</p>
        </div>

        <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-5">
            <div class="flex justify-between items-start">
                <p class="text-[11px] font-bold tracking-wider text-slate-400">TOTAL PENDAPATAN</p>
                <span class="w-9 h-9 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center"><i class="fa-solid fa-wallet"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-amber-400">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
            @if (! is_null($pertumbuhan))
                <p class="text-xs mt-1 {{ $pertumbuhan >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                    {{ $pertumbuhan >= 0 ? '+' : '' }}{{ $pertumbuhan }}% dibanding minggu lalu
                </p>
            @else
                <p class="text-xs text-slate-400 mt-1">Belum ada pembanding minggu lalu</p>
            @endif
        </div>

        <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-5">
            <div class="flex justify-between items-start">
                <p class="text-[11px] font-bold tracking-wider text-slate-400">TOTAL USER</p>
                <span class="w-9 h-9 rounded-lg bg-sky-500/15 text-sky-400 flex items-center justify-center"><i class="fa-solid fa-users"></i></span>
            </div>
            <p class="mt-3 text-2xl font-extrabold">{{ $totalUser }} User</p>
            <p class="text-xs text-slate-400 mt-1">{{ $totalAdmin }} Admin, {{ $totalCustomer }} Customer</p>
        </div>
    </div>

    {{-- Transaksi terbaru --}}
    <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700/60">
            <h2 class="font-bold">5 Transaksi Terbaru</h2>
            <a href="{{ route('admin.reports') }}" class="text-xs font-semibold text-amber-400 hover:underline">Lihat Semua Laporan →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-[11px] tracking-wider text-slate-400 bg-slate-900/50">
                    <tr>
                        <th class="px-6 py-3">KODE BOOKING</th>
                        <th class="px-6 py-3">CUSTOMER</th>
                        <th class="px-6 py-3">FILM &amp; STUDIO</th>
                        <th class="px-6 py-3">KURSI</th>
                        <th class="px-6 py-3">TOTAL</th>
                        <th class="px-6 py-3">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse ($transaksiTerbaru as $b)
                        <tr class="hover:bg-slate-800/60">
                            <td class="px-6 py-4 font-semibold text-amber-400 text-xs whitespace-nowrap">{{ $b->booking_code }}</td>
                            <td class="px-6 py-4">{{ $b->user->name }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold">{{ $b->schedule->film->title }}</p>
                                <p class="text-xs text-slate-400">{{ $b->schedule->studio->studio_name }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $b->total_seats }} ({{ $b->seats->pluck('seat_number')->join(', ') }})</td>
                            <td class="px-6 py-4 font-bold whitespace-nowrap">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Paid</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection