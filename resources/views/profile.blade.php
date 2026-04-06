@extends('layout.mainlayout')
@section('title', 'Profile')

@section('content')
    <div class="mt-5">
        <h1>Profile</h1>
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
                <textarea name="" id="" cols="30" rows="5" class="form-control"
                    style="resize: none">{{ $user->addres }}</textarea>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Status</label>
                <input type="text" class="form-control" readonly value="{{ $user->status }}">
            </div>
        </div>

        {{-- <h2>Riwayat Pemesanan</h2>
        @if ($log->count() > 0)
            <ul>
                @foreach ($log as $item)
                    <li>{{ $item->travel->name }} - {{ $item->created_at }}</li>
                @endforeach
            </ul>
        @else
            <p>Tidak ada riwayat pemesanan.</p>
        @endif
    </div> --}}
@endsection
