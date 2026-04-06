@extends('layout.mainlayout')
 @section('title','List Deleted Category')


 @section('content')
 <h1>List Kategori Hapus  </h1>
 <div class="mt-5 d-flex justify-content-end">
    <a href="/categories" class="btn btn-secondary ">Kembali</a>
     @if (session('status'))
     <div class="alert alert-success"> {{ session('status') }}</div>
     @endif
 </div>
 <div class="my-5">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mobil</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($deletedCategory as $item )
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>
                        <a href="restore/{{ $item->slug }}">Pulihkan</a>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
 </div>

 @endsection
