<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Travel;
use Illuminate\Http\Request;
use App\Models\Pemesananlogs;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PemesananController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', 2)->where('status', '!=', 'inactive')->get();
        $travels = Travel::all();
        return view('pemesanan',['users'=> $users, 'travels' => $travels]);
    }

    public function store(Request $request)
    {
        $request['tanggal_pemesanan'] = Carbon::now()->ToDateString();
        $request['return_date'] = Carbon::now()->addDay(2)->ToDateString(); //digunakan jika maks hari unutuk bayar
        $travel = Travel::findOrFail($request->travel_id)->only('status');
        if($travel['status'] != 'READY') {
            Session::flash('message', 'Mobil Yang Anda Pesan Saat Ini Sedang Di Perjalanan' );
            Session::flash('alert-class', 'alert-danger');
            return redirect('travel-pemesanan');
        }

        else {
            $count = Pemesananlogs::where('user_id', $request->user_id)->where('actual_return_date', null)
            ->count();

            if($count >= 2) {
                Session::flash('message', 'Anda Hanya Bisa Memesan Maksimal 2 Mobil' );
            Session::flash('alert-class', 'alert-danger');
            return redirect('travel-pemesanan');

            }
            else{
                 try {
                DB::beginTransaction();
                Pemesananlogs::create($request->all());

                $travel = Travel::findOrFail($request->travel_id);
                $travel->status = 'OFF';
                $travel->save();
                DB::commit();

            Session::flash('message', 'Mobil Berhasil Di Pesan' );
            Session::flash('alert-class', 'alert-success');
            return redirect('travel-pemesanan');

            } catch (\Trowable $th) {
                DB::rollBack();
            }

            }

        }

    }
}
