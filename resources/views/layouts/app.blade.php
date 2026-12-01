<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CineTix') - Web Booking Bioskop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center">
        <a href="{{ url('/') }}" class="text-xl font-bold text-rose-500">CineTix</a>
        <div class="flex items-center gap-4 text-sm">
            @auth
                <span class="text-slate-300">Halo, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->role }})</span>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ url('/admin/dashboard') }}" class="text-amber-400 hover:underline">Dashboard Admin</a>
                @endif
                <form action="{{ url('/logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-slate-800 hover:bg-slate-700 px-3 py-1.5 rounded text-rose-400">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ url('/login') }}" class="hover:text-rose-400">Login</a>
                <a href="{{ url('/register') }}" class="bg-rose-600 hover:bg-rose-700 px-4 py-1.5 rounded font-medium">Register</a>
            @endauth
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="flex-grow container mx-auto px-6 py-8">
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-emerald-900/60 border border-emerald-600 text-emerald-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded bg-rose-900/60 border border-rose-600 text-rose-200 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer Wajib UTS --}}
    <footer class="bg-slate-900 border-t border-slate-800 py-4 text-center text-xs text-slate-400">
        <p>© 2026 CineTix | NIM: [ISI NIM] - Nama: [ISI NAMA] - Kelas: [ISI KELAS]</p>
    </footer>

</body>
</html>