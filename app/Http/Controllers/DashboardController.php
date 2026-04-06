<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Travel;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $travelCount = Travel::count();
        $categoryCount = Category::count();
        $userCount = User::count();
        return view('dashboard', ['travel_count' => $travelCount, 'category_count' => $categoryCount, 'user_count' => $userCount]);
    }
}
