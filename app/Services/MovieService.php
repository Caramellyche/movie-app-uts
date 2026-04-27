<?php

namespace App\Services;

use App\Models\Movie;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MovieService
{
    /**
     * Ambil daftar movie terbaru dengan fitur pencarian dan pagination.
     */
    public function getMoviesWithSearch(?string $search, int $perPage = 6)
    {
        $query = Movie::latest();

        if ($search) {
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhere('sinopsis', 'like', "%{$search}%");
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Ambil semua kategori untuk dropdown form.
     */
    public function getAllCategories()
    {
        return Category::all();
    }

    /**
     * Cari movie berdasarkan ID.
     */
    public function findMovie(string $id): Movie
    {
        return Movie::findOrFail($id);
    }

    /**
     * Simpan movie baru ke database beserta foto sampul.
     */
    public function createMovie(array $data, UploadedFile $photo): Movie
    {
        $validator = Validator::make($data, [
            'id'          => ['required', 'string', 'max:255', Rule::unique('movies', 'id')],
            'judul'       => 'required|string|max:255',
            'category_id' => 'required|integer',
            'sinopsis'    => 'required|string',
            'tahun'       => 'required|integer',
            'pemain'      => 'required|string',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $fileName = $this->savePhoto($photo);

        return Movie::create([
            'id'          => $data['id'],
            'judul'       => $data['judul'],
            'category_id' => $data['category_id'],
            'sinopsis'    => $data['sinopsis'],
            'tahun'       => $data['tahun'],
            'pemain'      => $data['pemain'],
            'foto_sampul' => $fileName,
        ]);
    }

    /**
     * Perbarui data movie beserta foto sampul (opsional).
     */
    public function updateMovie(string $id, array $data, ?UploadedFile $photo): Movie
    {
        $validator = Validator::make($data, [
            'judul'       => 'required|string|max:255',
            'category_id' => 'required|integer',
            'sinopsis'    => 'required|string',
            'tahun'       => 'required|integer',
            'pemain'      => 'required|string',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $movie = Movie::findOrFail($id);

        $updateData = [
            'judul'       => $data['judul'],
            'sinopsis'    => $data['sinopsis'],
            'category_id' => $data['category_id'],
            'tahun'       => $data['tahun'],
            'pemain'      => $data['pemain'],
        ];

        if ($photo) {
            $this->deleteOldPhoto($movie->foto_sampul);
            $updateData['foto_sampul'] = $this->savePhoto($photo);
        }

        $movie->update($updateData);

        return $movie;
    }

    /**
     * Hapus movie beserta foto sampulnya dari storage.
     */
    public function deleteMovie(string $id): void
    {
        $movie = Movie::findOrFail($id);
        $this->deleteOldPhoto($movie->foto_sampul);
        $movie->delete();
    }

    /**
     * Simpan foto sampul ke folder public/images dan kembalikan nama file-nya.
     */
    private function savePhoto(UploadedFile $photo): string
    {
        $fileName = Str::uuid()->toString() . '.jpg';
        $photo->move(public_path('images'), $fileName);

        return $fileName;
    }

    /**
     * Hapus foto lama dari storage jika file tersebut ada.
     */
    private function deleteOldPhoto(?string $fileName): void
    {
        if ($fileName && File::exists(public_path("images/{$fileName}"))) {
            File::delete(public_path("images/{$fileName}"));
        }
    }
}
