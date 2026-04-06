@extends('layout.mainlayout')
 @section('title','List Deleted Travel')


 @section('content')
 <h1 class="text-center">LIST MOBIL TERHAPUS  </h1>
 <div class="mt-5 d-flex justify-content-end">
    <a href="/travels" class="btn btn-secondary ">Kembali</a>
     @if (session('status'))
     <div class="alert alert-success"> {{ session('status') }}</div>
     @endif
 </div>
 <div class="my-5">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nopol</th>
                <th>Nama</th>
                <th>Supir</th>
                <th>Aksi</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($deletedTravel as $item )
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->mobil_code }}</td>
                     <td>{{ $item->title }}</td>
                    <td>{{ $item->supir }}</td>
                    <td>
                        <a href="travel-restore/{{ $item->slug }}" class="btn btn-success sm">Pulihkan</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
 </div>

 @endsection
