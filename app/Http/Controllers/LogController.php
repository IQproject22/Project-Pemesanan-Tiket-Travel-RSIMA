<?php

namespace App\Http\Controllers;

use App\Models\Pesananuser;
use Illuminate\Http\Request;


class LogController extends Controller
{
     public function index()
    {
        $log = Pesananuser::with('user')->get();
        return view('log', ['log' => $log]);
    }

}
