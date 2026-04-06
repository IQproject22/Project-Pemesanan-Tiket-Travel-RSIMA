<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');

    }

     public function register()
    {
        return view('register');

    }

    public function authenticating(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        //apakah login valid

        if (Auth::attempt($credentials)) {
            //apakah user status = active
            if(Auth::user()->status != 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                Session::flash('status', 'failed');
                Session::flash('message', 'Saat ini akun anda belum diaktifkan oleh admin,mohon untuk bersabar :)');
                return redirect('/login');

            }
            $request->session()->regenerate();
            if(Auth::user()->role_id == 1) {
                return redirect('dashboard');
            }

              if(Auth::user()->role_id == 2) {
                return redirect('profile');
            }
        }

        Session::flash('status', 'failed');
        Session::flash('message', 'Login Gagal');
        return redirect('/login');


    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');

    }

    public function registerProcess(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users|max:255',
            'password' => 'required|max:255',
            'phone' => 'max:255',
            'addres'=> 'required',
        ]);
        $request['password'] = Hash::make($request->password);
        $user =  User::create($request->all());

         Session::flash('status', 'success');
        Session::flash('message', 'Registrasi berhasil harap menunggu verifikasi dari admin :)');

        return redirect('register');
    }
}
