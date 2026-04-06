@extends('layout.mainlayout')
 @section('title','Delete Travel')


 @section('content')
 <h2>Apakakah anda yakin akan mengapus {{ $travel->title }} dari list ? </h2>
 <div class="mt-5">
    <a href="/travel-destroy/{{ $travel->slug }}" class="btn btn-danger me-5">Ya</a>
    <a href="/travels" class="btn btn-info">Tidak</a>
 </div>



 @endsection
