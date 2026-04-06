@extends('layout.mainlayout')
@section('title', 'Profile')

@section('content')
    <div class="mt-5">
        <h1>Profil Pengguna</h1>
        <div class=" d-flex justify-content-end">
        <a href="{{ url("/user") }}" class="btn btn-primary mt-3">Kembali</a>
    </div>
        <div class="my-5 w-50">
            <div class="mb-3">
                <label for="" class="form-label">Username</label>
                <input type="text" class="form-control" readonly value="{{ $user->username }}">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">No Phone</label>
                <input type="text" class="form-control" readonly value="{{ $user->phone }}">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Alamat</label>
                <textarea name="" id="" cols="30" rows="5" class="form-control" style="resize: none">{{ $user->addres }}</textarea>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Status</label>
                <input type="text" class="form-control" readonly value="{{ $user->status }}">
            </div>
        </div>
        @if ($user->status != 'active')
            <form method="POST" action="{{ url('user-approve/' . $user->slug) }}">
                @csrf
                <button type="submit" class="btn btn-success">Approve User</button>
            </form>
        @endif
    </div>

@endsection
