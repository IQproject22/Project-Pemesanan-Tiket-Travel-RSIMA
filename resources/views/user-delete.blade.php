@extends('layout.mainlayout')
 @section('title','Delete User')


 @section('content')
 <h2>Apakakah anda yakin akan mengapus {{ $user->username }} dari list user ? </h2>
 <div class="mt-5">
    <a href="/user-destroy/{{ $user->slug }}" class="btn btn-danger me-5">Ya</a>
    <a href="/user" class="btn btn-info">Tidak</a>
 </div>



 @endsection
