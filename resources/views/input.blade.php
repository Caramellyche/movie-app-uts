@extends('layout.template')
@section('title', 'Input Data Movie')
@section('content')

    <a href="/movies/data" class="btn btn-primary mt-4">List Movie</a>
    <h2 class="mb-4 mt-2">Tambah Movie Baru</h2>

    @include('partials._alert')

    <form action="/movies/store" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="id" class="form-label">ID Film:</label>
            <input type="text" class="form-control @error('id') is-invalid @enderror"
                   id="id" name="id" value="{{ old('id') }}" required>
            @error('id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @include('partials._movie-form-fields')

        <div class="mb-3">
            <label for="foto_sampul" class="form-label">Foto Sampul:</label>
            <input type="file" class="form-control @error('foto_sampul') is-invalid @enderror"
                   id="foto_sampul" name="foto_sampul" required>
            @error('foto_sampul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>

@endsection