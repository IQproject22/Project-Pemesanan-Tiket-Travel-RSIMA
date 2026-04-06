@extends('layout.mainlayout')
 @section('title','List Deletes User')

 @section('content')
 <h1>List User Yang Terhapus</h1>
 <div style="text-align: right;">
  <a href="/user" class="btn btn-primary">Kembali</a>
</div>


 <div class="mt-5">
     @if (session('status'))
     <div class="alert alert-success"> {{ session('status') }}</div>
     @endif
 </div>

 <div class="my-5">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Phone</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                @foreach ( $deletesr as $item )
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->username }}</td>
                    <td>
                        @if ($item->phone)
                            {{ $item->phone }}
                        @else
                             -
                        @endif
                    </td>
                    <td>
                        <a href="/user-restore/{{ $item->slug }}" class="btn btn-success">Pulihkan </a>
                    </td>
                </tr>
                @endforeach

            </tr>
        </tbody>
    </table>
 </div>

 @endsection
