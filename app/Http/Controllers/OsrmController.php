<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OsrmController extends Controller
{
    public function getRoute(Request $request)
    {
        // Pastikan kamu mendapatkan koordinat dari request atau nilai default
        $start = $request->start ?? [-6.2088, 106.8456]; // Koordinat titik awal
        $end = $request->end ?? [-6.3211, 106.8597];   // Koordinat titik tujuan

        // Ambil rute dari OSRM API menggunakan HTTP Client Laravel
        $response = Http::get(env('OSRM_API_URL') . "{$start[1]},{$start[0]};{$end[1]},{$end[0]}?overview=full");

        // Periksa apakah response berhasil
        if ($response->successful()) {
            // Mengembalikan response sebagai JSON
            return response()->json($response->json());
        } else {
            // Mengembalikan error jika gagal
            return response()->json(['error' => 'Route could not be fetched'], 400);
        }
    }
}
