@extends('layout.mainlayout')
@section('title', 'Dashboard')
@section('content')
<style>
    .card-link {
        color: inherit;
        text-decoration: none;
    }
</style>
<h1>Selamat Datang Admin </h1>

<div class="row mt-5">
    <div class="col-lg-4">
        <a href="/travels" class="card-link">
            <div class="card-data travels">
                <div class="row">
                    <div class="col-6"><i class="bi bi-car-front-fill"></i></div>
                    <div class="col-6 d-flex flex-column justify-content-center align-items-end">
                        <div class="card-desc">Mobil</div>
                        <div class="card-count">{{ $travel_count }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-4">
        <a href="/categories" class="card-link">
            <div class="card-data categories">
                <div class="row">
                    <div class="col-6"><i class="bi bi-list-ul"></i></div>
                    <div class="col-6 d-flex flex-column justify-content-center align-items-end">
                        <div class="card-desc">Kategories</div>
                        <div class="card-count">{{ $category_count }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-4">
        <a href="/user" class="card-link">
            <div class="card-data user">
                <div class="row">
                    <div class="col-6"><i class="bi bi-people-fill"></i></div>
                    <div class="col-6 d-flex flex-column justify-content-center align-items-end">
                        <div class="card-desc">User</div>
                        <div class="card-count">{{ $user_count }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

@endsection
