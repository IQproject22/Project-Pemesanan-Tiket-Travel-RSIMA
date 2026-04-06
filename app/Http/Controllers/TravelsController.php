<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use App\Models\Category;
use Illuminate\Http\Request;

class TravelsController extends Controller
{
    public function index()
    {
        $travels = Travel::all();
        return view('travel', ['travels' => $travels]);
    }

    public function tambah()
{
    $categories = Category::all();
    $defaultStatus = 'Ready'; // Sesuaikan dengan nilai default yang diinginkan
    return view('traveltambahdata', ['categories' => $categories, 'defaultStatus' => $defaultStatus]);
}


    public function store(Request $request)
    {
         $validate = $request->validate ([
            'mobil_code' => 'required|unique:travel|max:255',
            'title' => 'required|max:255',
            'status'=>'required|max:255',
            'supir'=>'required|max:255',
            'harga'=>'required',



        ]);

        $newName = '' ;
        if($request->file('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();
            $newName = $request->title.'-'.now()->timestamp.'.'.$extension;
            $request->file('image')->storeAs('cover', $newName);
        }

        $request['cover'] = $newName;
        $travel = Travel::create($request->all());
        $travel->categories()->sync($request->categories);
        return redirect('travels')->with('status','Data Berhasil Ditambahkan');
    }

    public function edit($slug)
{
    $travel = Travel::where('slug', $slug)->first();
    $categories = Category::all();
    return view('traveledit', ['categories' => $categories, 'travel' => $travel]);
}


    public function update(Request $request, $slug)
{
    $travel = Travel::where('slug', $slug)->first();

    if ($request->file('image')) {
        $extension = $request->file('image')->getClientOriginalExtension();
        $newName = $request->title.'-'.now()->timestamp.'.'.$extension;
        $request->file('image')->storeAs('cover', $newName);
        $request['cover'] = $newName;
    }

    $validate = $request->validate([
        'mobil_code' => 'required|unique:travel,mobil_code,'.$travel->id.'|max:255',
        'title' => 'required|max:255',
        'status' => 'required|max:255',
        'supir' => 'required|max:255',
        'harga' => 'required|max:255',
    ]);

    $travel->update([
        'mobil_code' => $request->input('mobil_code'),
        'title' => $request->input('title'),
        'status' => $request->input('status'),
        'supir' => $request->input('supir'),
        'harga' => $request->input('harga'),

        // ... tambahkan atribut lainnya yang perlu diupdate
    ]);

    if ($request->categories) {
        $travel->categories()->sync($request->categories);
    }

    return redirect('travels')->with('status', 'Data Berhasil Diubah');
}

    public function delete($slug)
    {
        $travel = Travel::where('slug', $slug)->first();
        return view('traveldelete', ['travel' => $travel]);
    }
    public function destroy($slug)
    {
        $travel = Travel::where('slug',$slug)->first();
         $travel->delete();
         return redirect('travels')->with('status','Data Berhasil Di Hapus');

    }

    public function deleted()
    {
        $deletedTravel = Travel::onlyTrashed()->get();
        return view('travellistdeleted' , ['deletedTravel' => $deletedTravel]);

    }

    public function restore($slug)
    {
        $travel = Travel::withTrashed()->where('slug',$slug)->first();
        $travel->restore();
         return redirect('travels')->with('status','Data Berhasil Di Pulihkan');


    }

}
