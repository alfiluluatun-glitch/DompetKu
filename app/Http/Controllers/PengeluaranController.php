<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengeluaranController extends Controller
{
    // Menampilkan data pengeluaran
    public function index()
    {
        $pengeluarans = DB::table('pengeluaran')
            ->orderByDesc('id')
            ->get();

        return view('pengeluaran', compact('pengeluarans'));
    }

    // Menampilkan halaman tambah
    public function create()
    {
        return view('tambah-pengeluaran');
    }

    // Menyimpan data pengeluaran
    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'nominal' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
            'file' => 'nullable|file|max:2048',
        ]);

        $namaFile = null;

        if ($request->hasFile('file')) {
            $namaFile = $request->file('file')
                ->store('pengeluaran', 'public');
        }

        DB::table('pengeluaran')->insert([
            'status' => $request->status,
            'jenis' => $request->jenis,
            'nominal' => $request->nominal,
            'catatan' => $request->catatan,
            'file' => $namaFile,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil ditambahkan!');
    }

    // Menampilkan halaman edit
    public function edit($id)
    {
        $pengeluaran = DB::table('pengeluaran')
            ->where('id', $id)
            ->first();

        if (!$pengeluaran) {
            return redirect()->route('pengeluaran.index')
                ->with('error', 'Data tidak ditemukan!');
        }

        return view('edit_pengeluaran', compact('pengeluaran'));
    }

    // Memperbarui data
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'nominal' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
            'file' => 'nullable|file|max:2048',
        ]);

        $pengeluaran = DB::table('pengeluaran')
            ->where('id', $id)
            ->first();

        if (!$pengeluaran) {
            return redirect()->route('pengeluaran.index')
                ->with('error', 'Data tidak ditemukan!');
        }

        $namaFile = $pengeluaran->file;

        if ($request->hasFile('file')) {
            if ($namaFile) {
                Storage::disk('public')->delete($namaFile);
            }

            $namaFile = $request->file('file')
                ->store('pengeluaran', 'public');
        }

        DB::table('pengeluaran')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'jenis' => $request->jenis,
                'nominal' => $request->nominal,
                'catatan' => $request->catatan,
                'file' => $namaFile,
                'updated_at' => now(),
            ]);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy($id)
    {
        $pengeluaran = DB::table('pengeluaran')
            ->where('id', $id)
            ->first();

        if (!$pengeluaran) {
            return redirect()->route('pengeluaran.index')
                ->with('error', 'Data tidak ditemukan!');
        }

        if ($pengeluaran->file) {
            Storage::disk('public')->delete($pengeluaran->file);
        }

        DB::table('pengeluaran')
            ->where('id', $id)
            ->delete();

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil dihapus!');
    }
}
