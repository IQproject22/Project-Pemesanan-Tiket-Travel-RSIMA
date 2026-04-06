@extends('layout.mainlayout')
@section('title', 'Tambah Data Mobil')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <h1>Tambah Data Mobil</h1>
    <div class="mt-5 w-50">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>
                            @if ($error == 'The name field is required.')
                                No polisi harus diisi.
                            @elseif ($error == 'The name has already been taken.')
                                No polisi sudah digunakan.
                            @else
                                {{ $error }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="travel-tambahdata" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="nopol" class="form-label">Nopol (No Polisi)</label>
                <input type="text" id="nopol" class="form-control" name="mobil_code" placeholder="Masukkan No Polisi"
                    value="{{ old('mobil_code') }}">
                <small class="form-text text-muted">Contoh: "B1234CD"</small>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Nama Mobil</label>
                <input type="text" id="title" class="form-control" name="title" placeholder="Masukkan Nama Mobil"
                    value="{{ old('title') }}">
            </div>

            <div class="mb-3">
                <label for="supir" class="form-label">Supir</label>
                <input type="text" id="supir" class="form-control" name="supir" placeholder="Masukkan Nama Supir"
                    value="{{ old('supir') }}">
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Gambar</label>
                <input type="file" name="image" class="form-control">
                <small class="form-text text-muted">Unggah gambar mobil.</small>
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Kategori</label>
                <select name="categories[]" id="category" class="form-control select-multiple" multiple>
                    @foreach ($categories as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Pilih kategori mobil (bisa lebih dari satu).</small>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" id="harga" class="form-control" name="harga" placeholder="harga"
                    value="{{ old('harga') }}">
            </div>
            <div class="mb-3">
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="Ready" {{ old('status', $defaultStatus) === 'Ready' ? 'selected' : '' }}>Ready
                        </option>
                        <option value="Off" {{ old('status', $defaultStatus) === 'Off' ? 'selected' : '' }}>Off</option>
                    </select>
                </div>

            </div>
            <div class="mt-3">
                <a href="/travels" class="btn btn-primary">KEMBALI</a>
                <button class="btn btn-success" type="submit">SIMPAN</button>
            </div>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select-multiple').select2();
        });
    </script>
@endsection
