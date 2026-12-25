<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisTransaksi;
use App\Helper\Helper;

class JenisTransaksiController extends Controller
{
    // Menampilkan data jenis transaksi
    public function index()
    {
        $data = JenisTransaksi::all();

        return view('jenis', ['datas' => $data]);
    }

    // Menambahkan jenis transaksi
    public function addJenisTransaksi(Request $request)
    {
        $request->validate([
            'nama_transaksi' => 'required|string|max:20',
        ]);

        $jenis_id = Helper::IDGenerator(
            JenisTransaksi::class,
            'jenis_id',
            5,
            'JN'
        );

        JenisTransaksi::create([
            'nama_transaksi' => $request->nama_transaksi,
            'jenis_id' => $jenis_id,
        ]);

        return redirect('/jenis')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    // Menampilkan halaman edit jenis transaksi
    public function editJenisTransaksiPage($id)
    {
        $data = JenisTransaksi::find($id);

        if (!$data) {
            return redirect('/jenis')
                ->with('error', 'Data tidak ditemukan.');
        }

        return view('edit-jenis', [
            'jenisTransaksi' => $data,
        ]);
    }

    // Memproses perubahan jenis transaksi
    public function editJenisTransaksi(Request $request, $id)
    {
        $request->validate([
            'nama_transaksi' => 'required|string|max:20',
        ]);

        $data = JenisTransaksi::find($id);

        if (!$data) {
            return redirect('/jenis')
                ->with('error', 'Data tidak ditemukan.');
        }

        $data->nama_transaksi = $request->nama_transaksi;
        $data->save();

        return redirect('/jenis')
            ->with('success', 'Data berhasil diperbarui.');
    }

    // Menghapus jenis transaksi
    public function deleteJenisTransaksi(Request $request, $id)
    {
        $jenisTransaksi = JenisTransaksi::find($id);

        if ($jenisTransaksi) {
            $jenisTransaksi->delete();

            return redirect('/jenis')
                ->with('success', 'Jenis transaksi berhasil dihapus.');
        }

        return redirect('/jenis')
            ->with('error', 'Jenis transaksi tidak ditemukan.');
    }

    // Menampilkan halaman edit pemasukan (kosong)
    public function editPemasukanPage()
    {
        return view('edit_pemasukan');
    }

    // Menampilkan halaman edit pengeluaran (kosong)
    public function editPengeluaranPage()
    {
        return view('edit_pengeluaran');
    }
}
