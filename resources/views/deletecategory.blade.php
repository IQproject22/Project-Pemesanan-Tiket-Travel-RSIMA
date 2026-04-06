@extends('layout.mainlayout')
 @section('title','Delete Category')


 @section('content')
 <h2>Apakakah anda yakin akan mengapus {{ $category->name }} dari list ? </h2>
 <div class="mt-5">
    <a href="/categories-delete/{{ $category->slug }}" class="btn btn-danger me-5">Ya</a>
    <a href="/categories" class="btn btn-info">Tidak</a>
 </div>



 @endsection
