@extends('layout.mainlayout')
@section('title', 'User')

@section('content')
    <h1>List User</h1>

    <div class="mt-5 d-flex justify-content-end">
        <a href="/registered-users" class="btn btn-primary me-3"><i class="bi bi-person-lines-fill"></i>List New User</a>
        <a href="/user-deletes" class="btn btn-secondary"><i class="bi bi-trash"></i>List User Delete</a>
    </div>

    <div class="mt-5">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
    </div>

    <div class="my-5">
        <table class="table">
            <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Username</th>
                <th>Phone</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($users as $item)
                <tr class="text-center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->username }}</td>
                    <td>
                        @if ($item->phone)
                            {{ $item->phone }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->addres }}</td>
                    <td>
                        <a href="/user-detail/{{ $item->slug }}" class="btn btn-info btn-sm">
                            <i class="bi bi-info-circle"></i> Detail
                        </a>
                        <a href="/user-delete/{{ $item->slug }}" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
