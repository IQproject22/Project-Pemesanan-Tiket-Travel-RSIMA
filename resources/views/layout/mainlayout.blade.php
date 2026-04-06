<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Travel Rsima | @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">

</head>
<body>
    <div class="main d-flex flex-column justify-content-between">
        <nav class="navbar navbar-dark navbar-expand-lg bg-secondary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Travel Rsima</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>

        <div class="body-content h-100">
            <div class="row g-0 h-100">
                <div class="sidebar col-lg-2 collapse d-lg-block" id="navbarTogglerDemo02">
                    @if (Auth::user())
                        @if (Auth::user()->role_id == 1)
                            <a href="/dashboard" @if (request()->route()->uri =='dashboard') class="active" @endif>
                                <i class="bi bi-speedometer"></i> Dashboard
                            </a>
                            <a href="/travels" @if (request()->route()->uri =='travels' || request()->route()->uri =='travel-tambahdata' || request()->route()->uri =='travels-deleted' || request()->route()->uri =='travel-edit/{slug}' || request()->route()->uri =='delete/{slug}' || request()->route()->uri =='travel-deleted' ) class="active" @endif>
                                <i class="bi bi-car-front-fill"></i> Mobil
                            </a>
                            <a href="/categories" @if (request()->route()->uri =='categories'|| request()->route()->uri =='categories-tambahdata' || request()->route()->uri =='categories-deleted' || request()->route()->uri =='EDIT/{slug}' || request()->route()->uri =='delete/{slug}' ) class="active" @endif><i class="bi bi-card-list"></i>
                                Kategori
                            </a>
                            <a href="/user" @if (request()->route()->uri =='user' || request()->route()->uri =='registered-users' || request()->route()->uri =='user-detail/{slug}'|| request()->route()->uri =='user-delete/{slug}' || request()->route()->uri =='user-deletes' ) class="active" @endif>
                                <i class="bi bi-people-fill"></i> Users
                            </a>
                            <a href="/log" @if (request()->route()->uri =='log') class="active" @endif><i class="bi bi-list-task"></i>Log</a>
                            {{-- <a href="/travel-pemesanan" @if (request()->route()->uri =='travel-pemesanan') class="active" @endif>
                               <i class="bi bi-cart-fill"></i> Pemesanan
                            </a> --}}
                            <a href="/logout"><i class="bi bi-box-arrow-left"></i> Logout</a>
                        @else
                            <a href="/profile" @if (request()->route()->uri =='profile') class="active" @endif>
                                <i class="bi bi-person-circle"></i> Profile
                            </a>
                            <a href="/pemesanan/create">
                                <i class="bi bi-plus-circle"></i> Pemesanan
                            </a>
                            <a href="/" @if (request()->route()->uri =='/') class="active" @endif>
                                <i class="bi bi-car-front-fill"></i> Mobil
                            </a>
                            <a href="/logout">
                                <i class="bi bi-box-arrow-left"></i> Logout
                            </a>
                        @endif
                    @else
                        <a href="/logout">
                            <i class="bi bi-person-circle"></i> Login
                        </a>
                    @endif
                </div>
                <div class="content p-5 col-lg-10">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    </script>

</body>

</html>
