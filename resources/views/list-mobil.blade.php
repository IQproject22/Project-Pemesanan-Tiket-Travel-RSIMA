@extends('layout.mainlayout')
@section('title', 'Dashboard')

@section('page-name', 'dashboard')

@section('content')

    <form action="" method="get">
        <div class="row">
            <div class="col-12 col-sm-6">
                <select name="category" id="category" class="form-control">
                    <option value="">Select Category</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6">
                <div class="input-group mb-3">
                    <input type="text" name="title" class="form-control" placeholder="Search">
                    <button class="btn btn-primary" type="submit">SEARCH</button>
                </div>
            </div>
        </div>
    </form>

    <div class="my-5">
        <div class="row">
            @foreach ($travel as $item)
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="card h-100">
                        <img src="{{ $item->cover != null ? asset('storage/cover/' . $item->cover) : asset('images/not found.jpg') }}"
                            class="card-img-top" draggable="false">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->title }}</h5>
                            <h6 class="card-title">{{ $item->mobil_code }}</h6>
                            <h6 class="card-title">{{ $item->supir}}</h6>

                            {{-- <p class="card-text">PENJELASAN</p> --}}
                            <P
                                class="card-text text-end fw-bold {{ $item->status == 'Ready' ? 'text-success' : 'text-danger' }}">
                                {{ $item->status }}</P>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
