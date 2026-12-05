@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')

@section('content')
    {{-- Filter (dikirim lewat GET supaya hasilnya bisa di-bookmark / dicetak) --}}
    <form method="GET" action="{{ route('admin.reports') }}"
          class="no-print grid md:grid-cols-4 gap-4 items-end bg-slate-800/60 border border-slate-700/60 rounded-2xl p-5 mb-6">
        <div>
            <label for="from" class="block text-xs text-slate-400 mb-1">Dari Tanggal</label>
            <input type="date" id="from" name="from" value="{{ $from }}"
                   class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm focus:outline-none focus:border-rose-500">
        </div>
        <div>
            <label for="to" class="block text-xs text-slate-400 mb-1">Sampai Tanggal</label>
            <input type="date" id="to" name="to" value="{{ $to }}"
                   class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm focus:outline-none focus:border-rose-500">
        </div>
        <div>
            <label for="film_id" class="block text-xs text-slate-400 mb-1">Filter Film</label>
            <select id="film_id" name="film_id"
                    class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm focus:outline-none focus:border-rose-500">
                <option value="">Semua Film</option>
                @foreach ($films as $film)
                    <option value="{{ $film->id }}" @selected((string) $filmId === (string) $film->id)>{{ $film->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-sm font-bold">Terapkan</button>
            <a href="{{ route('admin.reports') }}" class="px-4 py-2.5 rounded-xl border border-slate-600 text-sm font-semibold hover:bg-slate-800">Reset</a>
        </div>
        @if ($errors->any())
            <div class="md:col-span-4 text-rose-400 text-xs">
                @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
            </div>
        @endif
    </form>

    {{-- Judul khusus saat dicetak --}}
    <div class="hidden print:block mb-4">
        <h1 class="text-xl font-bold">Laporan Penjualan CineTix</h1>
        <p class="text-sm">Periode {{ $from }} s/d {{ $to }}</p>
    </div>

    {{-- Ringkasan --}}
    <div class="grid sm:grid-cols-2 gap-5 mb-6">
        <div class="print-card bg-slate-800/60 border border-slate-700/60 rounded-2xl p-5">
            <p class="text-[11px] font-bold tracking-wider text-slate-400">TOTAL TIKET TERJUAL (TERFILTER)</p>
            <p class="mt-2 text-3xl font-extrabold">{{ number_format($totalTiket, 0, ',', '.') }} Tiket</p>
        </div>
        <div class="print-card bg-slate-800/60 border border-slate-700/60 rounded-2xl p-5">
            <p class="text-[11px] font-bold tracking-wider text-slate-400">TOTAL PENDAPATAN (TERFILTER)</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-400">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Tabel laporan --}}
    <div class="print-card bg-slate-800/60 border border-slate-700/60 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-[11px] tracking-wider text-slate-400 bg-slate-900/50">
                    <tr>
                        <th class="px-6 py-3">TANGGAL</th>
                        <th class="px-6 py-3">KODE BOOKING</th>
                        <th class="px-6 py-3">CUSTOMER</th>
                        <th class="px-6 py-3">JUDUL FILM</th>
                        <th class="px-6 py-3">JUMLAH KURSI</th>
                        <th class="px-6 py-3 text-right">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse ($bookings as $b)
                        <tr>
                            <td class="px-6 py-3.5 whitespace-nowrap">{{ $b->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-3.5 text-amber-400 text-xs whitespace-nowrap">{{ $b->booking_code }}</td>
                            <td class="px-6 py-3.5 font-semibold">{{ $b->user->name }}</td>
                            <td class="px-6 py-3.5">{{ $b->schedule->film->title }}</td>
                            <td class="px-6 py-3.5 whitespace-nowrap">{{ $b->total_seats }} Kursi</td>
                            <td class="px-6 py-3.5 text-right font-bold whitespace-nowrap">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Tidak ada transaksi pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="no-print flex justify-end mt-5">
        <button type="button" onclick="window.print()"
                class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-900 text-sm font-bold">
            <i class="fa-solid fa-file-pdf mr-1"></i> Export PDF / Print
        </button>
    </div>
@endsection
