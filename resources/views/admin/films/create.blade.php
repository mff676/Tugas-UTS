@extends('layouts.admin')

@section('title', 'Tambah Film')
@section('page_title', 'Tambah Film')

@section('content')
    <form action="{{ route('admin.films.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-6">
        @csrf
        @include('admin.films._form')

        <div class="flex justify-between mt-6 pt-5 border-t border-slate-700/60">
            <a href="{{ route('admin.films.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-600 text-sm font-semibold hover:bg-slate-800">Kembali</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-sm font-bold">Simpan</button>
        </div>
    </form>
@endsection