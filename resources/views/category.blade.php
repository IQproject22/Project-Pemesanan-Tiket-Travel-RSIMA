@extends('layout.mainlayout')
@section('title', 'Category')

@section('content')
    <h1>List kategori Mobil</h1>

    <div class="mt-5 d-flex justify-content-end">
        <a href="categories-tambahdata" class="btn btn-primary me-3"><i class="bi bi-plus-circle"></i>Tambah Data</a>
        <a href="categories-deleted" class="btn btn-secondary"><i class="bi bi-trash"></i> Yang dihapus</a>
    </div>
    <div class="mt-5">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
    </div>
    <div class="my-5">
        <table class="table">
            <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($categories as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>
                        <a href="EDIT/{{ $item->slug }}" class="btn btn-warning btn-sm">
                           <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <a href="delete/{{ $item->slug }}" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
