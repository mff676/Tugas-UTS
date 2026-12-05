@extends('layouts.admin')

@section('title', 'Ubah Film')
@section('page_title', 'Ubah Film')

@section('content')
    <form action="{{ route('admin.films.update', $film) }}" method="POST" enctype="multipart/form-data"
          class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-6">
        @csrf
        @method('PUT')
        @include('admin.films._form', ['film' => $film])

        <div class="flex justify-between mt-6 pt-5 border-t border-slate-700/60">
            <a href="{{ route('admin.films.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-600 text-sm font-semibold hover:bg-slate-800">Kembali</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-sm font-bold">Update</button>
        </div>
    </form>
@endsection