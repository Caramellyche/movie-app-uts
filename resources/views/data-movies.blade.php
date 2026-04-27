@extends('layout.template')

@section('title', 'Data Movie')

@section('content')

@include('partials._alert')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Data Movie</h1>
    <a href="/movies/create" class="btn btn-primary">+ Tambah Movie</a>
</div>

<table class="table table-hover">
    <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Judul</th>
            <th scope="col">Kategori</th>
            <th scope="col">Tahun</th>
            <th scope="col">Pemain</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($movies as $movie)
        <tr>
            <th scope="row">{{ $loop->iteration }}</th>
            <td>{{ $movie->judul }}</td>
            <td>{{ $movie->category->nama_kategori }}</td>
            <td>{{ $movie->tahun }}</td>
            <td>{{ $movie->pemain }}</td>
            <td class="text-nowrap">
                <a href="/movies/edit/{{ $movie->id }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('movies.delete', ['id' => $movie->id]) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $movies->links() }}
</div>

@endsection
