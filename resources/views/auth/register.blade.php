@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto bg-slate-900 border border-slate-800 rounded-xl p-6 mt-6">
    <h1 class="text-2xl font-bold mb-1">Daftar Akun Customer</h1>
    <p class="text-slate-400 text-sm mb-6">Buat akun untuk mulai memesan tiket bioskop.</p>

    <form action="{{ url('/register') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm mb-1 text-slate-300">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full px-3 py-2 rounded bg-slate-800 border border-slate-700">
            @error('name') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm mb-1 text-slate-300">Username</label>
            <input type="text" name="username" value="{{ old('username') }}"
                   class="w-full px-3 py-2 rounded bg-slate-800 border border-slate-700">
            @error('username') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm mb-1 text-slate-300">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full px-3 py-2 rounded bg-slate-800 border border-slate-700">
            @error('email') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm mb-1 text-slate-300">Password</label>
            <input type="password" name="password"
                   class="w-full px-3 py-2 rounded bg-slate-800 border border-slate-700">
            @error('password') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm mb-1 text-slate-300">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   class="w-full px-3 py-2 rounded bg-slate-800 border border-slate-700">
        </div>

        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 py-2 rounded font-semibold">
            Daftar
        </button>
    </form>
</div>
@endsection