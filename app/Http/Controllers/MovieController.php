<?php

namespace App\Http\Controllers;

use App\Services\MovieService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MovieController extends Controller
{
    public function __construct(private MovieService $movieService) {}

    /**
     * Tampilkan daftar movie populer dengan pencarian.
     */
    public function index()
    {
        $movies = $this->movieService->getMoviesWithSearch(request('search'));
        return view('homepage', compact('movies'));
    }

    /**
     * Tampilkan detail satu movie.
     */
    public function detail($id)
    {
        $movie = $this->movieService->findMovie($id);
        return view('detail', compact('movie'));
    }

    /**
     * Tampilkan form tambah movie baru.
     */
    public function create()
    {
        $categories = $this->movieService->getAllCategories();
        return view('input', compact('categories'));
    }

    /**
     * Simpan movie baru ke database.
     */
    public function store(Request $request)
    {
        try {
            $this->movieService->createMovie($request->all(), $request->file('foto_sampul'));
        } catch (ValidationException $e) {
            return redirect('movies/create')
                ->withErrors($e->validator)
                ->withInput();
        }

        return redirect('/')->with('success', 'Data berhasil disimpan');
    }

    /**
     * Tampilkan tabel seluruh data movie untuk admin.
     */
    public function data()
    {
        $movies = $this->movieService->getMoviesWithSearch(null, 10);
        return view('data-movies', compact('movies'));
    }

    /**
     * Tampilkan form edit movie (renamed dari form_edit → edit).
     */
    public function edit($id)
    {
        $movie      = $this->movieService->findMovie($id);
        $categories = $this->movieService->getAllCategories();
        return view('form-edit', compact('movie', 'categories'));
    }

    /**
     * Perbarui data movie di database.
     */
    public function update(Request $request, $id)
    {
        try {
            $this->movieService->updateMovie($id, $request->all(), $request->file('foto_sampul'));
        } catch (ValidationException $e) {
            return redirect("/movies/edit/{$id}")
                ->withErrors($e->validator)
                ->withInput();
        }

        return redirect('/movies/data')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Hapus movie dan foto sampulnya dari database dan storage.
     */
    public function destroy($id)
    {
        $this->movieService->deleteMovie($id);
        return redirect('/movies/data')->with('success', 'Data berhasil dihapus');
    }
}
