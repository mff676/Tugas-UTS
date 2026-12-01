@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-slate-900 border border-slate-800 rounded-xl p-6 mt-10">
    <h1 class="text-2xl font-bold mb-1">Masuk ke CineTix</h1>
    <p class="text-slate-400 text-sm mb-6">Gunakan akun Admin atau Customer Anda.</p>

    <form action="{{ url('/login') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm mb-1 text-slate-300">Username</label>
            <input type="text" name="username" value="{{ old('username') }}"
                   class="w-full px-3 py-2 rounded bg-slate-800 border border-slate-700 focus:outline-none focus:border-rose-500"
                   placeholder="Masukkan username">
            @error('username')
                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm mb-1 text-slate-300">Password</label>
            <input type="password" name="password"
                   class="w-full px-3 py-2 rounded bg-slate-800 border border-slate-700 focus:outline-none focus:border-rose-500"
                   placeholder="Masukkan password">
            @error('password')
                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 py-2 rounded font-semibold">
            Masuk
        </button>
    </form>

    <p class="text-center text-sm text-slate-400 mt-4">
        Belum punya akun? <a href="{{ url('/register') }}" class="text-rose-400 hover:underline">Daftar di sini</a>
    </p>
</div>
@endsection