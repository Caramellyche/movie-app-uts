@extends('layout.template')
@section('title', 'Edit Movie')
@section('content')

    <h2 class="mb-4">Edit Movie</h2>

    @include('partials._alert')

    <form action="{{ route('movies.update', ['movie' => $movie->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="id" class="form-label">ID Film:</label>
            <input type="text" class="form-control" id="id" name="id"
                   value="{{ $movie->id }}" disabled>
        </div>

        @include('partials._movie-form-fields')

        <div class="mb-3">
            <label class="form-label">Foto Sebelumnya:</label>
            <div>
                <img src="/images/{{ $movie->foto_sampul }}" class="img-thumbnail"
                     alt="{{ $movie->judul }}" width="100px">
            </div>
        </div>

        <div class="mb-3">
            <label for="foto_sampul" class="form-label">Foto Sampul Baru (opsional):</label>
            <input type="file" class="form-control @error('foto_sampul') is-invalid @enderror"
                   id="foto_sampul" name="foto_sampul">
            @error('foto_sampul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/movies/data" class="btn btn-secondary ms-2">Batal</a>
        </div>
    </form>

@endsection
