@extends('layout.mainlayout')
@section('title', 'Edit Data Mobil')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <h1>Edit Data Mobil</h1>
    <div class="mt-5 w-25">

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

        {{-- @if ($erros->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif --}}
        <form action="/travel-edit/{{ $travel->slug }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="nopol" class="form-label">Nopol</label>
                <input type="text" id="nopol" class="form-control" name="mobil_code" placeholder="No Polisi"
                    value="{{ $travel->mobil_code }}">
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" id="title" class="form-control" name="title" placeholder="Nama Mobil"
                    value="{{ $travel->title }}">
            </div>

            <div class="mb-3">
                <label for="supir" class="form-label">Supir</label>
                <input type="text" id="supir" class="form-control" name="supir" placeholder="Nama Mobil"
                    value="{{ $travel->supir }}">
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3">
                <label for="currentImage" class="form-label" style="display: block">Current Image</label>
                @if ($travel->cover != '')
                    <img src="{{ asset('storage/cover/' . $travel->cover) }}" alt="" width="300px">
                @else
                    <img src="{{ asset('images/not found.jpg') }}" alt="" width="300px">
                @endif

            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select name="categories[]" id="category" class="form-control select-multiple" multiple>
                    @foreach ($categories as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="currentCategory" class="form-label">Current Category</label>
                <ul>
                    @foreach ($travel->categories as $category)
                        <li>{{ $category->name }}</li>
                    @endforeach
                </ul>

            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" id="harga" class="form-control" name="harga" placeholder="Harga"
                    value="{{ $travel->harga }}">
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="Ready" {{ old('status', $travel->status) === 'Ready' ? 'selected' : '' }}>Ready
                    </option>
                    <option value="Off" {{ old('status', $travel->status) === 'Off' ? 'selected' : '' }}>Off</option>
                </select>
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
