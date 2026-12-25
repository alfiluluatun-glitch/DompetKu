<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\JenisTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDF;
use Maatwebsite\Excel\Facades\Excel;

class TransaksiController extends Controller
{
    // Menampilkan data pemasukan dan pengeluaran
    public function index($tipe)
    {
        $tampilan = ($tipe == 1 ? 'pemasukan' : 'pengeluaran');

        $jenis = JenisTransaksi::all();
        $id = Auth::id();

        $data = Transaksi::join(
            'jenis_transaksi',
            'jenis_transaksi.id',
            '=',
            'transaksi.jenis_id'
        )
        ->where('transaksi.user_id', $id)
        ->where('tipe_transaksi', $tipe)
        ->orderBy('created_at', 'desc')
        ->get([
            'transaksi.*',
            'jenis_transaksi.nama_transaksi'
        ]);

        return view($tampilan, [
            'jenis' => $jenis,
            'data' => $data
        ]);
    }

    // Memanggil halaman edit pemasukan
    public function editPemasukanPage($id)
    {
        $jenises = JenisTransaksi::all(); 
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            // PERBAIKAN: Redirect ke /pemasukan jika data tidak ditemukan
            return redirect('/pemasukan')
                ->withErrors('Data Not Found!');
        }

        return view('edit-pemasukan', [
            'jenises' => $jenises, 
            'transaksi' => $transaksi
        ]);
    }

    // Proses edit pemasukan
    public function editPemasukan(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'jenis_id' => 'required|integer',
            'status' => 'required|integer',
            'nominal' => 'required|integer',
            'catatan' => 'required',
            'fileDokumen' => 'sometimes|mimes:jpg,png,jpeg,pdf,docx|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect('/edit-pemasukan/' . $id)
                ->withInput()
                ->withErrors($validator);
        }

        $transaksi = Transaksi::find($id);

        if ($transaksi) {
            $transaksi->status = $request->status;
            $transaksi->jenis_id = $request->jenis_id;
            $transaksi->nominal = $request->nominal;
            $transaksi->catatan = $request->catatan;

            if ($request->hasFile('fileDokumen')) {

                if ($transaksi->file) {
                    File::delete('uploads/' . $transaksi->file);
                }

                $fileName = time() . '.' . $request->file('fileDokumen')->extension();
                $request->file('fileDokumen')->move(public_path('uploads'), $fileName);
                
                $transaksi->file = $fileName;
            }

            $transaksi->save();

            // PERBAIKAN: Redirect ke /pemasukan setelah berhasil edit
            return redirect('/pemasukan')
                ->with('success', 'Jenis Transaksi updated successfully.');

        } else {
            return redirect('/edit-pemasukan/' . $id)
                ->withInput()
                ->withErrors('Data not found!');
        }
    }

    /**
     * Proses delete data pemasukan
     * 
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse|mixed
     */
    public function deletePemasukan(Request $request, $id)
    {
        $transaksi = Transaksi::find($id);
        
        if ($transaksi) {
            if ($transaksi->file) {
                File::delete('uploads/' . $transaksi->file);
            }
            
            // kode untuk hapus data
            $transaksi->delete();
            
            // PERBAIKAN: Redirect ke /pemasukan setelah berhasil hapus
            return redirect('/pemasukan')
                ->with('success', 'Transaksi Deleted successfully.');
        } else {
            // PERBAIKAN: Redirect ke /pemasukan jika data tidak ditemukan
            return redirect('/pemasukan')
                ->with('error', 'Transaksi not found.');
        }
    }

public function cetakPdfPemasukan()
{
    $transaksi = DB::table('pemasukan')
        ->orderBy('created_at', 'desc')
        ->get();

    $total = DB::table('pemasukan')
        ->sum('nominal');

    $pdf = PDF::loadView('halamanpdf', [
        'datas' => $transaksi,
        'title' => 'pemasukan',
        'total' => $total
    ]);

    return $pdf->download('pemasukan.pdf');
}
public function cetakPdfPengeluaran()
{
    $transaksi = DB::table('pengeluaran')
        ->orderBy('created_at', 'desc')
        ->get();

    $total = DB::table('pengeluaran')
        ->sum('nominal');

    $pdf = PDF::loadView('halamanpdf', [
        'datas' => $transaksi,
        'title' => 'pengeluaran',
        'total' => $total
    ]);

    return $pdf->download('pengeluaran.pdf');
}
}