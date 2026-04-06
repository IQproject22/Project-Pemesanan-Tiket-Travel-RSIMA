@extends('layout.mainlayout')
@section('title', 'Dashboard')


@section('content')
    <h1>List Mobil</h1>

    <div class="my-5 d-flex justify-content-end">
        <a href="travel-tambahdata" class="btn btn-primary me-3"><i class="bi bi-plus-circle"></i>Tambah Data</a>
        <a href="travel-deleted" class="btn btn-secondary"><i class="bi bi-trash"></i> Yang dihapus</a>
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
                    <th>Nopol</th> <!-- nopol atau di db mobil_code -->
                    <th>Nama</th> <!-- nama atau di db title -->
                    <th>Supir</th>
                    <th>Kategori</th>
                    <th>Harga Tiket</th>
                    <th>Status</th> <!-- ready/off -->
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($travels as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->mobil_code }}</td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->supir }}</td>
                        <td>
                            @foreach ($item->categories as $category)
                                {{ $category->name }} <br>
                            @endforeach
                        </td>
                        <td>{{ $item->harga }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <a href="/travel-edit/{{ $item->slug }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="/travel-delete/{{ $item->slug }}" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
