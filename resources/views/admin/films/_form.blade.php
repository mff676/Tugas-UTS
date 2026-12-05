{{-- Form dipakai bersama oleh halaman Tambah & Ubah. $film = null saat tambah. --}}
@php
    $f = $film ?? null;
    $input = 'w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-700 focus:outline-none focus:border-rose-500 text-sm';
@endphp

<div class="grid md:grid-cols-2 gap-5">
    <div class="space-y-5">
        <div>
            <label for="title" class="block text-sm mb-1 text-slate-300">Judul Film</label>
            <input type="text" id="title" name="title" value="{{ old('title', $f->title ?? '') }}" maxlength="150" class="{{ $input }}" placeholder="Judul film">
            @error('title') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="genre" class="block text-sm mb-1 text-slate-300">Genre</label>
            <input type="text" id="genre" name="genre" value="{{ old('genre', $f->genre ?? '') }}" maxlength="100" class="{{ $input }}" placeholder="Contoh: Sci-Fi, Action">
            @error('genre') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="duration_minutes" class="block text-sm mb-1 text-slate-300">Durasi (menit)</label>
            <input type="number" id="duration_minutes" name="duration_minutes" min="1" max="600" value="{{ old('duration_minutes', $f->duration_minutes ?? '') }}" class="{{ $input }}" placeholder="120">
            @error('duration_minutes') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="space-y-5">
        <div>
            <label for="age_rating" class="block text-sm mb-1 text-slate-300">Rating Usia</label>
            <select id="age_rating" name="age_rating" class="{{ $input }}">
                <option value="">Pilih rating</option>
                @foreach (['SU', '13+', '17+', '21+'] as $r)
                    <option value="{{ $r }}" @selected(old('age_rating', $f->age_rating ?? '') === $r)>{{ $r }}</option>
                @endforeach
            </select>
            @error('age_rating') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="block text-sm mb-1 text-slate-300">Status Tayang</label>
            <select id="status" name="status" class="{{ $input }}">
                <option value="">Pilih status</option>
                <option value="now_playing" @selected(old('status', $f->status ?? '') === 'now_playing')>Now Playing</option>
                <option value="coming_soon" @selected(old('status', $f->status ?? '') === 'coming_soon')>Coming Soon</option>
            </select>
            @error('status') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="poster" class="block text-sm mb-1 text-slate-300">Poster (JPG/PNG/WEBP, maks 2 MB)</label>
            <input type="file" id="poster" name="poster" accept="image/*" class="{{ $input }} file:mr-3 file:px-3 file:py-1 file:rounded-lg file:border-0 file:bg-slate-700 file:text-slate-100">
            @error('poster') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
            @if ($f && $f->poster_src)
                <div class="mt-3 flex items-center gap-3">
                    <img src="{{ $f->poster_src }}" alt="Poster saat ini" class="w-16 h-24 rounded-lg object-cover border border-slate-700">
                    <p class="text-xs text-slate-400">Poster saat ini. Pilih file baru untuk menggantinya.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="mt-5">
    <label for="synopsis" class="block text-sm mb-1 text-slate-300">Sinopsis</label>
    <textarea id="synopsis" name="synopsis" rows="5" class="{{ $input }}" placeholder="Ringkasan cerita film">{{ old('synopsis', $f->synopsis ?? '') }}</textarea>
    @error('synopsis') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
</div>
