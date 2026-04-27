<?php

namespace App\Services;

use App\Interfaces\MovieRepositoryInterface;
use App\Interfaces\CategoryRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MovieService
{
    public function __construct(
        private MovieRepositoryInterface    $movieRepository,
        private CategoryRepositoryInterface $categoryRepository
    ) {}

    /**
     * Ambil daftar movie terbaru dengan fitur pencarian dan pagination.
     *
     * @param  string|null $searchKeyword Kata kunci pencarian judul/sinopsis
     * @param  int         $perPage       Jumlah item per halaman
     */
    public function getMoviesWithSearch(?string $searchKeyword, int $perPage = 6)
    {
        return $this->movieRepository->getLatestPaginated($searchKeyword, $perPage);
    }

    /**
     * Ambil semua kategori untuk dropdown form.
     */
    public function getAllCategories()
    {
        return $this->categoryRepository->getAllCategories();
    }

    /**
     * Cari movie berdasarkan ID atau lempar exception jika tidak ditemukan.
     */
    public function findMovie(string $id)
    {
        return $this->movieRepository->findById($id);
    }

    /**
     * Validasi, simpan foto, lalu buat record movie baru.
     *
     * @throws ValidationException
     */
    public function createMovie(array $data, UploadedFile $photo)
    {
        $this->validateMovieData($data, [
            'id' => ['required', 'string', 'max:255', Rule::unique('movies', 'id')],
            ...$this->getBaseValidationRules(),
        ]);

        return $this->movieRepository->create([
            'id'          => $data['id'],
            'judul'       => $data['judul'],
            'category_id' => $data['category_id'],
            'sinopsis'    => $data['sinopsis'],
            'tahun'       => $data['tahun'],
            'pemain'      => $data['pemain'],
            'foto_sampul' => $this->savePhoto($photo),
        ]);
    }

    /**
     * Validasi lalu perbarui data movie; ganti foto sampul jika ada file baru.
     *
     * @throws ValidationException
     */
    public function updateMovie(string $id, array $data, ?UploadedFile $photo)
    {
        $this->validateMovieData($data, $this->getBaseValidationRules());

        $updateData = [
            'judul'       => $data['judul'],
            'sinopsis'    => $data['sinopsis'],
            'category_id' => $data['category_id'],
            'tahun'       => $data['tahun'],
            'pemain'      => $data['pemain'],
        ];

        if ($photo) {
            $movie = $this->movieRepository->findById($id);
            $this->deleteOldPhoto($movie->foto_sampul);
            $updateData['foto_sampul'] = $this->savePhoto($photo);
        }

        $this->movieRepository->update($id, $updateData);

        return $this->movieRepository->findById($id);
    }

    /**
     * Hapus movie beserta foto sampulnya dari storage.
     */
    public function deleteMovie(string $id): void
    {
        $movie = $this->movieRepository->findById($id);
        $this->deleteOldPhoto($movie->foto_sampul);
        $this->movieRepository->delete($id);
    }

    /**
     * Aturan validasi dasar yang digunakan pada form create maupun update.
     */
    private function getBaseValidationRules(): array
    {
        return [
            'judul'       => 'required|string|max:255',
            'category_id' => 'required|integer',
            'sinopsis'    => 'required|string',
            'tahun'       => 'required|integer',
            'pemain'      => 'required|string',
        ];
    }

    /**
     * Jalankan validasi dan lempar ValidationException bila gagal.
     *
     * @throws ValidationException
     */
    private function validateMovieData(array $data, array $rules): void
    {
        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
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
