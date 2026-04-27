<?php

namespace App\Http\Controllers;

use App\Services\MovieService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MovieController extends Controller
{
    public function __construct(private MovieService $movieService) {}

    public function index()
    {
        $movies = $this->movieService->getMoviesWithSearch(request('search'));
        return view('homepage', compact('movies'));
    }

    public function detail($id)
    {
        $movie = $this->movieService->findMovie($id);
        return view('detail', compact('movie'));
    }

    public function create()
    {
        $categories = $this->movieService->getAllCategories();
        return view('input', compact('categories'));
    }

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

    public function data()
    {
        $movies = $this->movieService->getMoviesWithSearch(null, 10);
        return view('data-movies', compact('movies'));
    }

    public function form_edit($id)
    {
        $movie      = $this->movieService->findMovie($id);
        $categories = $this->movieService->getAllCategories();
        return view('form-edit', compact('movie', 'categories'));
    }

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

    public function delete($id)
    {
        $this->movieService->deleteMovie($id);
        return redirect('/movies/data')->with('success', 'Data berhasil dihapus');
    }
}
