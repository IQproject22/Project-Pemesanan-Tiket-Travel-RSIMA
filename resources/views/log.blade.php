@extends('layout.mainlayout')
@section('title', 'Log Pesanan User')

@section('content')
    <h1 class="text-center">List Pesanan</h1>

    <div class="my-5">
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama Penumpang</th>
                    <th>Alamat Penjumputan</th>
                    <th>Tanggal Pemesanan</th>
                    <th>Jam penjemputan</th>
                    <th>Mobil</th>
                    <th>Harga</th>
                    <th>Jumlah Tiket</th>
                    <th>Total Harga</th>
                    <!-- Tambahkan kolom lainnya sesuai kebutuhan -->
                </tr>
            </thead>
            <tbody>
                @foreach ($log as $item)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->user->username }}</td>
                        <td>{{ $item->penjumputan }}</td>
                        <td>{{ $item->tanggal }}</td>
                        <td>{{ $item->jam }}</td>
                        <td>{{ $item->travel->title }}</td>
                        <td>{{ $item->harga }}</td>
                        <td>{{ $item->jumlahtiket }}</td>
                        <td>{{ $item->total }}</td>
                        <!-- Tambahkan kolom lainnya sesuai kebutuhan -->
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
