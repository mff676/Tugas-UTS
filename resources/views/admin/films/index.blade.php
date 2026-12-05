@extends('layouts.admin')

@section('title', 'Kelola Film')
@section('page_title', 'Kelola Film')

@section('actions')
    <a href="{{ route('admin.films.create') }}"
       class="bg-rose-600 hover:bg-rose-500 shadow-lg shadow-rose-600/30 px-5 py-2.5 rounded-xl text-sm font-bold">
        <i class="fa-solid fa-plus mr-1"></i> Tambah Film
    </a>
@endsection

@section('content')
    <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-[11px] tracking-wider text-slate-400 bg-slate-900/50">
                    <tr>
                        <th class="px-6 py-3">FILM</th>
                        <th class="px-6 py-3">GENRE</th>
                        <th class="px-6 py-3">DURASI</th>
                        <th class="px-6 py-3">RATING</th>
                        <th class="px-6 py-3">STATUS</th>
                        <th class="px-6 py-3 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse ($films as $film)
                        <tr class="hover:bg-slate-800/60">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($film->poster_src)
                                        <img src="{{ $film->poster_src }}" alt="{{ $film->title }}" class="w-10 h-14 rounded-lg object-cover border border-slate-700">
                                    @else
                                        <span class="w-10 h-14 rounded-lg bg-gradient-to-br from-rose-900/60 to-slate-900 border border-slate-700 flex items-center justify-center text-slate-300">
                                            <i class="fa-solid fa-film"></i>
                                        </span>
                                    @endif
                                    <div>
                                        <p class="font-bold">{{ $film->title }}</p>
                                        <p class="text-xs text-slate-400">{{ \Illuminate\Support\Str::limit($film->synopsis, 40) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-300">{{ $film->genre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-slate-300">{{ $film->duration_minutes }} Menit</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded bg-slate-900 border border-slate-700 text-xs font-bold">{{ $film->age_rating }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($film->status === 'now_playing')
                                    <span class="whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Now Playing</span>
                                @else
                                    <span class="whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/30">Coming Soon</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.films.edit', $film) }}"
                                       class="px-3 py-1.5 rounded-lg bg-sky-500/15 text-sky-400 text-xs font-semibold hover:bg-sky-500/25">
                                        <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                                    </a>
                                    <form action="{{ route('admin.films.destroy', $film) }}" method="POST"
                                          onsubmit="return confirm('Hapus film &quot;{{ addslashes($film->title) }}&quot;? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/15 text-rose-400 text-xs font-semibold hover:bg-rose-500/25">
                                            <i class="fa-solid fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Belum ada film. Klik "Tambah Film" untuk memulai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $films->links('vendor.pagination.admin') }}
    </div>
@endsection
