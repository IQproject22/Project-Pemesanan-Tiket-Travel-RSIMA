@extends('layout.mainlayout')
@section('title', 'Tambah Data Category Mobil')

@section('content')
    <h1>Tambah Data Kategori Mobil</h1>
    <div class="mt-5 w-25">

        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>
                    @if ($error == 'The name field is required.')
                        Nama mobil harus diisi.
                    @elseif ($error == 'The name has already been taken.')
                        Nama mobil sudah digunakan.
                    @else
                        {{ $error }}
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif

        {{-- @if ($erros->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ( $errors->all() as $error )
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif --}}
        <form action="categories-tambahdata" method="post">
            @csrf
            <div>
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" class="form-control" name="name" placeholder="nama mobil">
            </div>
            <div class="mt-3">
                <a href="/categories" class="btn btn-primary">KEMBALI</a>
                <button class="btn btn-success" type="submit">SIMPAN</button>
            </div>
        </form>
    </div>
@endsection
