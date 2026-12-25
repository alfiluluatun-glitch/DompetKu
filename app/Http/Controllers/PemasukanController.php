<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;
use Illuminate\Support\Facades\Auth; 

class PemasukanController extends Controller
{
    // Menampilkan daftar pemasukan
    public function index()
    {
        $pemasukans = Pemasukan::latest()->get();
        return view('pemasukan', compact('pemasukans'));
    }

    // Menyimpan data pemasukan baru
    public function store(Request $request)
    {
        $request->validate([
            'jenis_id' => 'required', 
            'status'   => 'required',
            'nominal'  => 'required|numeric',
            'catatan'  => 'nullable|string',
            'file'     => 'nullable|file|mimes:pdf,jpg,jpeg,png,sql,xlsx|max:2048', 
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('pemasukan', 'public');
        }

        Pemasukan::create([
            'jenis'    => $request->jenis_id, 
            'status'   => $request->status,
            'nominal'  => $request->nominal,
            'catatan'  => $request->catatan,
            'file'     => $filePath,
        ]);

        return redirect('/pemasukan')->with('success', 'Data pemasukan berhasil ditambahkan!');
    }

    // ==========================================
    // TAMBAHAN UNTUK FUNGSI EDIT DAN UPDATE
    // ==========================================

    // 1. Menampilkan halaman edit
    public function edit($id)
    {
        $pemasukan = Pemasukan::find($id);

        if (!$pemasukan) {
            return redirect('/pemasukan')->with('error', 'Data tidak ditemukan!');
        }

        // Sesuaikan nama view dengan nama file Anda (pakai _ atau -)
        return view('edit_pemasukan', compact('pemasukan')); 
    }

    // 2. Menyimpan data hasil edit
    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis'    => 'required', 
            'status'   => 'required',
            'nominal'  => 'required|numeric',
            'catatan'  => 'nullable|string',
            'file'     => 'nullable|file|mimes:pdf,jpg,jpeg,png,sql,xlsx|max:2048', 
        ]);

        $pemasukan = Pemasukan::find($id);

        if ($pemasukan) {
            $pemasukan->jenis   = $request->jenis;
            $pemasukan->status  = $request->status;
            $pemasukan->nominal = $request->nominal;
            $pemasukan->catatan = $request->catatan;

            // Jika user mengupload file baru
            if ($request->hasFile('file')) {
                // Hapus file lama jika ada
                if ($pemasukan->file && file_exists(storage_path('app/public/' . $pemasukan->file))) {
                    unlink(storage_path('app/public/' . $pemasukan->file));
                }
                
                $filePath = $request->file('file')->store('pemasukan', 'public');
                $pemasukan->file = $filePath;
            }

            $pemasukan->save();

            return redirect('/pemasukan')->with('success', 'Data pemasukan berhasil diupdate!');
        }

        return redirect('/pemasukan')->with('error', 'Gagal mengupdate data.');
    }
}