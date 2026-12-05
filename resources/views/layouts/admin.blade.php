<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | CineTix Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] } } } }
    </script>
    <style>
        /* Saat dicetak: sembunyikan sidebar/tombol, ubah ke tampilan terang */
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; color: #000 !important; }
            .print-reset { margin: 0 !important; padding: 0 !important; }
            .print-card { background: #fff !important; border-color: #ccc !important; }
            .print-card, .print-card * { color: #000 !important; }
        }
    </style>
</head>
<body class="bg-[#0b1120] text-slate-100 font-sans antialiased min-h-screen">

@php
    $menu = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'fa-chart-pie',           'label' => 'Dashboard'],
        ['route' => 'admin.films.index', 'pattern' => 'admin.films.*', 'icon' => 'fa-film',                'label' => 'Kelola Film'],
        ['route' => 'admin.reports',   'pattern' => 'admin.reports',   'icon' => 'fa-file-invoice-dollar', 'label' => 'Laporan Penjualan'],
    ];
@endphp

{{-- Sidebar (desktop) --}}
<aside class="no-print hidden md:flex fixed inset-y-0 left-0 w-64 flex-col bg-slate-900 border-r border-slate-800">
    <div class="px-5 py-5 flex items-center gap-3 border-b border-slate-800">
        <span class="w-9 h-9 rounded-lg bg-rose-600 flex items-center justify-center shadow-lg shadow-rose-600/30">
            <i class="fa-solid fa-ticket text-white text-sm"></i>
        </span>
        <div class="leading-tight">
            <p class="font-extrabold text-lg">Cine<span class="text-rose-500">Tix</span></p>
            <p class="text-[10px] font-bold tracking-widest text-amber-400">ADMIN PANEL</p>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-2">
        @foreach ($menu as $item)
            @php $aktif = request()->routeIs($item['pattern']); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                      {{ $aktif ? 'bg-rose-600 text-white shadow-lg shadow-rose-600/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-slate-800 space-y-1 text-sm font-medium">
        <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-300 hover:bg-slate-800">
            <i class="fa-solid fa-globe w-5 text-center text-sky-400"></i> Kembali ke Web Publik
        </a>
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-rose-400 hover:bg-slate-800 text-left">
                <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- Navbar atas (mobile) --}}
<header class="no-print md:hidden bg-slate-900 border-b border-slate-800 px-4 py-3">
    <div class="flex items-center justify-between mb-2">
        <p class="font-extrabold">Cine<span class="text-rose-500">Tix</span> <span class="text-[10px] text-amber-400 tracking-widest">ADMIN</span></p>
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button class="text-rose-400 text-sm"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </div>
    <div class="flex gap-2 overflow-x-auto text-xs font-semibold">
        @foreach ($menu as $item)
            <a href="{{ route($item['route']) }}"
               class="whitespace-nowrap px-3 py-1.5 rounded-lg {{ request()->routeIs($item['pattern']) ? 'bg-rose-600' : 'bg-slate-800 text-slate-300' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>
</header>

{{-- Area konten --}}
<div class="md:ml-64 print-reset min-h-screen flex flex-col">
    <main class="flex-1 p-6 lg:p-8">
        <div class="flex items-center justify-between mb-6 no-print">
            <div>
                <h1 class="text-2xl font-extrabold">@yield('page_title', 'Dashboard')</h1>
                <p class="text-sm text-slate-400">Halo, {{ Auth::user()->name }}</p>
            </div>
            @yield('actions')
        </div>

        @if (session('success'))
            <div class="no-print mb-4 p-3 rounded-xl bg-emerald-900/50 border border-emerald-600 text-emerald-200 text-sm">
                <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="no-print mb-4 p-3 rounded-xl bg-rose-900/50 border border-rose-600 text-rose-200 text-sm">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer identitas wajib UTS --}}
    <footer class="border-t border-slate-800 py-4 text-center text-xs text-slate-400">
        <p>© 2026 CineTix | NIM: [ISI NIM] - Nama: [ISI NAMA] - Kelas: [ISI KELAS]</p>
    </footer>
</div>

</body>
</html>
