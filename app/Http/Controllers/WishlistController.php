<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\WishlistImport;

class WishlistController extends Controller
{
    // Menampilkan data Wishlist
    public function index()
    {
        $wishlist = Wishlist::all();

        return view('wishlist', [
            'datas' => $wishlist
        ]);
    }

    // Upload dan import Excel
    public function upload(Request $request)
    {
        $request->validate([
            'fileExcel' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(
            new WishlistImport,
            $request->file('fileExcel')
        );

        return redirect('/wishlist')
            ->with('success', 'Data Wishlist berhasil diimport!');
    }
}
