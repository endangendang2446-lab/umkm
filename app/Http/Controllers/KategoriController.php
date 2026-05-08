<?php

namespace App\Http\Controllers;

use App\Models\Kategori;

class kategoricontroller extends Controller
{
    //
    public function index()
    {
        return view('kategori');
    }

    public function admin()
    {
        //dd($query);

        $query = Kategori::all();

        return view('admin-kategori', compact('query'));
    }
}
