<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Travel;
use Illuminate\Http\Request;
use App\Models\Pemesananlogs;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
     public function profile()
    {
         $user = Auth::user();
        $log = Pemesananlogs::with(['user', 'travel'])->where('user_id', Auth::user()->id)->get();
        return view('profile', ['log' => $log, 'user' => $user]);
    }

    public function index()
    {
        $users = User::where('role_id', 2)->where('status', 'active')->get();
        return view('user' , ['users' => $users]);
    }

    public function registeredUser()
    {
        $registeredUser = User::where('status' , 'inactive')->where('role_id', 2)->get();
        return view('user-registered', ['registeredUser' => $registeredUser ]);
    }

    public function show($slug)
    {
        $user = User::where('slug', $slug)->first();
         $log = Pemesananlogs::with(['user', 'travel'])->where('user_id', $user->id)->get();
        return view('userdetail', ['user' => $user, 'log'=>$log]);
    }

    public function approve($slug)
    {
        $user = User::where('slug' , $slug)->first();
        $user->status = 'active';
        $user->save();
         return redirect('user-detail/'.$slug)->with('status','User Berhasil Diapprove');
    }

    public function delete($slug)
    {
        $user = User::where('slug', $slug)->first();
        return view('user-delete', ['user' => $user]);
    }

    public function destroy($slug)
    {
         $user = User::where('slug', $slug)->first();
         $user->delete();
           return redirect('user')->with('status','User Berhasil Di Hapus');

    }

    public function deletesr()
    {
        $deletesr = User::onlyTrashed()->get();
        return view('userlistdeletes', ['deletesr' => $deletesr]);
    }

    public function restore($slug)
    {
        $user = User::withTrashed()->where('slug', $slug)->first();
        $user->restore();
         return redirect('user')->with('status','User Berhasil Di Pulihkan');

    }



}
