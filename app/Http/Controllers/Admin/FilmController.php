<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class FilmController extends Controller
{
    // READ: daftar film
    public function index()
    {
        $films = Film::latest('id')->paginate(10);

        return view('admin.films.index', compact('films'));
    }

    // Form tambah film
    public function create()
    {
        return view('admin.films.create');
    }

    // CREATE: simpan film baru
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $data = Arr::except($data, ['poster']);
        if ($request->hasFile('poster')) {
            $data['poster_url'] = $this->simpanPoster($request->file('poster'));
        }

        Film::create($data);

        return redirect()->route('admin.films.index')
            ->with('success', 'Film "' . $data['title'] . '" berhasil ditambahkan.');
    }

    // Form ubah film ($film otomatis diambil dari ID di URL: route model binding)
    public function edit(Film $film)
    {
        return view('admin.films.edit', compact('film'));
    }

    // UPDATE: simpan perubahan film
    public function update(Request $request, Film $film)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $data = Arr::except($data, ['poster']);
        if ($request->hasFile('poster')) {
            $this->hapusPoster($film->poster_url);               // buang poster lama
            $data['poster_url'] = $this->simpanPoster($request->file('poster'));
        }

        $film->update($data);

        return redirect()->route('admin.films.index')
            ->with('success', 'Film "' . $film->title . '" berhasil diperbarui.');
    }

    // DELETE: hapus film
    public function destroy(Film $film)
    {
        // Film yang jadwalnya sudah punya booking tidak boleh dihapus
        // (foreign key di tabel bookings bersifat RESTRICT).
        $sudahDipesan = Booking::whereHas('schedule', fn ($q) => $q->where('film_id', $film->id))->exists();

        if ($sudahDipesan) {
            return redirect()->route('admin.films.index')
                ->with('error', 'Film "' . $film->title . '" tidak bisa dihapus karena sudah memiliki transaksi booking. Ubah statusnya saja.');
        }

        $this->hapusPoster($film->poster_url);
        $film->delete();

        return redirect()->route('admin.films.index')
            ->with('success', 'Film "' . $film->title . '" berhasil dihapus.');
    }

    /* ---------------- helper privat ---------------- */

    private function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:150'],
            'genre'            => ['required', 'string', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'age_rating'       => ['required', Rule::in(['SU', '13+', '17+', '21+'])],
            'status'           => ['required', Rule::in(['now_playing', 'coming_soon'])],
            'synopsis'         => ['required', 'string'],
            'poster'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'title.required'            => 'Judul film wajib diisi.',
            'title.max'                 => 'Judul film maksimal 150 karakter.',
            'genre.required'            => 'Genre wajib diisi.',
            'duration_minutes.required' => 'Durasi wajib diisi.',
            'duration_minutes.integer'  => 'Durasi harus berupa angka (menit).',
            'duration_minutes.min'      => 'Durasi minimal 1 menit.',
            'duration_minutes.max'      => 'Durasi maksimal 600 menit.',
            'age_rating.required'       => 'Rating usia wajib dipilih.',
            'age_rating.in'             => 'Rating usia tidak valid.',
            'status.required'           => 'Status tayang wajib dipilih.',
            'status.in'                 => 'Status tayang tidak valid.',
            'synopsis.required'         => 'Sinopsis wajib diisi.',
            'poster.image'              => 'File poster harus berupa gambar.',
            'poster.mimes'              => 'Poster harus berformat JPG, PNG, atau WEBP.',
            'poster.max'                => 'Ukuran poster maksimal 2 MB.',
        ];
    }

    private function simpanPoster(UploadedFile $file): string
    {
        $nama = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/posters'), $nama);

        return $nama;
    }

    private function hapusPoster(?string $nama): void
    {
        if (! $nama) {
            return;
        }

        $path = public_path('uploads/posters/' . basename($nama));
        if (is_file($path)) {
            unlink($path);
        }
    }
}
