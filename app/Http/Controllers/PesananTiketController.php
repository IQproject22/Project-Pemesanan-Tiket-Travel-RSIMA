<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Travel; // Sesuaikan dengan nama model Travel yang Anda gunakan
use App\Models\Pesananuser; // Sesuaikan dengan nama model Pemesanan yang Anda gunakan

class PesananTiketController extends Controller
{
public function create()
{
    $mobilList = Travel::pluck('title', 'id');
    return view('pemesanan.create', compact('mobilList'));
}

public function getHarga($travelId)
{
    $harga = Travel::find($travelId)->harga;
    return response()->json(['harga' => $harga]);
}

public function store(Request $request)
{
    $request->validate([
        'travel_id' => 'required',
        'jumlahtiket' => 'required|numeric|min:1',
    ]);
    $user = Auth::user(); // Mendapatkan pengguna yang sedang login


    $travel = Travel::find($request->travel_id);
    $harga = $travel->harga;
    $total = $harga * $request->jumlahtiket;

    Pesananuser::create([
        'penjumputan'=> $request->penjumputan,
        'travel_id' => $request->travel_id,
        'harga' => $harga,
        'jumlahtiket' => $request->jumlahtiket,
        'total' => $total,
        'user_id'=>$user->id,
        'tanggal'=>$request->tanggal,
        'jam'=>$request->jam,
    ]);

    return redirect()->route('pemesanan.create')->with('success', 'Pemesanan berhasil!');
}
}



