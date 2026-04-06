@extends('layout.mainlayout')
@section('title', 'Pemesanan')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .form-container {
        margin: 50px auto;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    label {
        display: block;
        margin-top: 10px;
    }

    input,
    select {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        margin-bottom: 10px;
        box-sizing: border-box;
    }

    button {
        background-color: #4caf50;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background-color: #45a049;
    }
</style>

{{-- <div class="col-12 col-md-8 offset-md-2 col-lg-6 offset-md-3 form-container"> --}}
<div class="col-12 col-md-8 offset-md-2 col-lg-6 offset-md-3">
    <h1 class="mb-5">Pemesanan</h1>
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('pemesanan.store') }}" method="post">
        @csrf
        <label for="penjumputan">Alamat Penjumputan</label>
        <input type="text" name="penjumputan" id="penjumputan" required>
        <label for="jumlahtiket">Jumlah Tiket:</label>
        <input type="number" name="jumlahtiket" id="jumlahtiket" min="1" required>

        <label for="tanggal">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" required>
        <label for="jam">Jam</label>
        <input type="time" name="jam" id="jam" required>

        <label for="travel_id">Mobil:</label>
        <select name="travel_id" id="travel_id" onchange="getHarga(this.value)">
            <option value="" disabled selected>Pilih Mobil</option>
            @foreach($mobilList as $id => $nama)
            <option value="{{ $id }}">{{ $nama }}</option>
            @endforeach
        </select>

        <label for="harga">Harga:</label>
        <input type="text" name="harga" id="harga" readonly>

        <label for="total">Total:</label>
        <input type="text" name="total" id="total" readonly>

        <button type="submit">Submit</button>
    </form>
</div>

<script>
    function getHarga(travelId) {
        $.ajax({
            url: '/get-harga/' + travelId,
            type: 'GET',
            success: function (response) {
                $('#harga').val(response.harga);
                updateTotal();
            }
        });
    }

    function updateTotal() {
        var harga = parseFloat($('#harga').val());
        var jumlahtiket = parseFloat($('#jumlahtiket').val());
        var total = harga * jumlahtiket;
        $('#total').val(total.toFixed(2));
    }
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#travel_id').select2();
    });
</script>
@endsection


{{-- jika menggunakan api maps --}}

{{-- @extends('layout.mainlayout')
@section('title', 'Pemesanan')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
    .form-container {
        margin: 50px auto;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    label {
        display: block;
        margin-top: 10px;
    }

    input,
    select {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        margin-bottom: 10px;
        box-sizing: border-box;
    }

    button {
        background-color: #4caf50;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background-color: #45a049;
    }

    #map {
        height: 400px;
        margin-top: 20px;
    }
</style>

<div class="col-12 col-md-8 offset-md-2 col-lg-6 offset-md-3">
    <h1 class="mb-5">Pemesanan</h1>
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('pemesanan.store') }}" method="post">
        @csrf
        <label for="penjumputan">Alamat Penjumputan</label>
        <input type="text" name="penjumputan" id="penjumputan" required>
        <label for="jumlahtiket">Jumlah Tiket:</label>
        <input type="number" name="jumlahtiket" id="jumlahtiket" min="1" required>

        <label for="tanggal">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" required>
        <label for="jam">Jam</label>
        <input type="time" name="jam" id="jam" required>

        <label for="travel_id">Mobil:</label>
        <select name="travel_id" id="travel_id" onchange="getHarga(this.value)">
            <option value="" disabled selected>Pilih Mobil</option>
            @foreach($mobilList as $id => $nama)
            <option value="{{ $id }}">{{ $nama }}</option>
            @endforeach
        </select>

        <label for="harga">Harga:</label>
        <input type="text" name="harga" id="harga" readonly>

        <label for="total">Total:</label>
        <input type="text" name="total" id="total" readonly>

        <button type="submit">Submit</button>
    </form>

    <!-- Peta untuk menampilkan rute -->
    <div id="map"></div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    $(document).ready(function() {
        $('#travel_id').select2();

        // Inisialisasi peta dengan Leaflet
        var map = L.map('map').setView([-6.2088, 106.8456], 12); // Default posisi peta (Jakarta)

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Variabel untuk marker dan alamat
        var marker;
        var alamatPenjumputan = $("#penjumputan");

        // Fungsi untuk melakukan reverse geocoding
        function reverseGeocode(lat, lng) {
            var url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`;

            $.get(url, function(data) {
                if (data && data.address) {
                    var alamat = data.address.road + ', ' + data.address.city + ', ' + data.address.country;
                    alamatPenjumputan.val(alamat); // Update kolom alamat
                }
            });
        }

        // Menangani klik pada peta untuk mengambil koordinat dan update alamat
        map.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            // Tambahkan marker pada titik yang diklik
            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng]).addTo(map);
            }

            // Lakukan reverse geocoding untuk mendapatkan alamat
            reverseGeocode(lat, lng);
        });
    });

    function getHarga(travelId) {
        $.ajax({
            url: '/get-harga/' + travelId,
            type: 'GET',
            success: function (response) {
                $('#harga').val(response.harga);
                updateTotal();
            }
        });
    }

    function updateTotal() {
        var harga = parseFloat($('#harga').val());
        var jumlahtiket = parseFloat($('#jumlahtiket').val());
        var total = harga * jumlahtiket;
        $('#total').val(total.toFixed(2));
    }
</script>
@endsection --}}
