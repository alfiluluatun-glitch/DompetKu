@extends('template')

@section('content')
<div class="container-fluid">

    {{-- Judul halaman --}}
    <h1 class="h3 mb-2 text-gray-800">Pemasukan</h1>

    {{-- Menampilkan pesan sukses jika berhasil simpan/hapus --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Menampilkan pesan error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

<div class="card-header py-3">
    <div class="row align-items-center">

        <div class="col-md-7 col-lg-9 col-sm-6">
            <h3 class="m-0 font-weight-bold text-primary">
                Pemasukan
            </h3>
        </div>

        <div class="col">
            <a class="btn btn-success"
               data-toggle="modal"
               data-target="#addModal">
                Tambah Data
            </a>

            <a class="btn btn-primary" href="/cetakpemasukan">
                <i class="fas fa-print"></i> Cetak Data
            </a>
        </div>

    </div>
</div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable"
                       width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Id</th>
                            <th>Status</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Catatan</th>
                            <th>File</th>
                            <th>Dibuat Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- LOOPING DATA DARI DATABASE --}}
                        @forelse ($pemasukans as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                
                                {{-- 1. UBAH FORMAT ID JADI MSK-00001 --}}
                                <td>MSK-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</td>
                                
                                {{-- 2. STATUS ANGKA SAJA --}}
                                <td>{{ $item->status }}</td>
                                
                                {{-- 3. JENIS (Pastikan Controller mengirim 'nama_transaksi' atau ganti jadi $item->jenis_id) --}}
                                <td>{{ $item->nama_transaksi ?? $item->jenis }}</td>
                                
                                {{-- 4. NOMINAL TANPA RP DAN TITIK --}}
                                <td>{{ $item->nominal }}</td>
                                
                                <td>{{ $item->catatan ?? '-' }}</td>
                                
                                {{-- 5. FILE HANYA NAMA FILENYA --}}
                                <td>
                                    @if($item->file)
                                        <a href="{{ asset('storage/' . $item->file) }}" target="_blank">
                                            {{ basename($item->file) }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                
                                {{-- 6. FORMAT TANGGAL --}}
                                <td>{{ $item->created_at->format('Y-m-d H:i:s') }}</td>
                                
                                {{-- KOLOM AKSI --}}
                                <td>
                                    <a href="/pemasukan/edit/{{ $item->id }}" class="btn btn-primary btn-sm">Edit</a>

                                    <form action="/delete-pemasukan/{{ $item->id }}" method="POST"
                                          style="display: inline-block;"
                                          onsubmit="return confirm('Are you sure you want to delete MSK-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }} ??');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" value="{{ $item->id }}" name="id" />
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align: center;">No data available in table</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Data --}}
<div class="modal fade" id="addModal" tabindex="-1" role="dialog"
     aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form action="/pemasukan" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">
                        Tambah Data
                    </h5>
                    <button type="button" class="close"
                            data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="jenis">Jenis</label>
                        {{-- Sesuaikan value dengan ID jenis di database Anda --}}
                        <select name="jenis_id" id="jenis" class="form-control" required>
                            <option value="Kebutuhan Listrik">Kebutuhan Listrik</option>
                            <option value="Kebutuhan Air">Kebutuhan Air</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label><br>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio"
                                   name="status" id="status1"
                                   value="1" required>
                            <label class="form-check-label" for="status1">
                                1 (Lunas)
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio"
                                   name="status" id="status2"
                                   value="0">
                            <label class="form-check-label" for="status2">
                                0 (Belum Lunas)
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nominal">Nominal</label>
                        <input type="number" name="nominal" id="nominal"
                               class="form-control" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan</label>
                        <textarea name="catatan" id="catatan"
                                  class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="file">File</label>
                        <input type="file" name="file" id="file"
                               class="form-control-file">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>
                    <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">
                        Close
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('template/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('template/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

<script>
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });
</script>
@endsection