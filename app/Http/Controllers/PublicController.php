<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        if ($request->category || $request->title) {
            $travel = Travel::where('title', 'like', '%'.$request->title.'%')
            ->orWhereHas('categories', function($q) use($request) {
                $q->where('categories.id', $request->category);
            })
            ->get();
        } else {
            $travel = Travel::all();
        }
        return view('list-mobil', ['travel' => $travel, 'categories'=>$categories]);
    }
}
