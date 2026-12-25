
@extends('template')

@section('content')
<div class="container-fluid">

    {{-- Judul halaman --}}
    <h1 class="h3 mb-2 text-gray-800">Pengeluaran</h1>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Pesan error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">

        {{-- Header --}}
        <div class="card-header py-3">
            <div class="row align-items-center">

                <div class="col-md-7 col-lg-9 col-sm-6">
                    <h3 class="m-0 font-weight-bold text-primary">
                        Pengeluaran
                    </h3>
                </div>

                <div class="col">
                    <a href="{{ route('pengeluaran.create') }}"
                       class="btn btn-success">
                        Tambah Data
                    </a>

                   <a href="{{ url('/cetakpengeluaran') }}" class="btn btn-success">
    <i class="fas fa-print"></i> Cetak Data
</a>
                </div>

            </div>
        </div>

        {{-- Isi tabel --}}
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
                        @forelse($pengeluarans as $index => $item)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            {{-- ID --}}
                            <td>
                                KLR-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}
                            </td>

                            {{-- Status --}}
                            <td>{{ $item->status }}</td>

                            {{-- Jenis --}}
                            <td>{{ $item->nama_transaksi ?? $item->jenis }}</td>

                            {{-- Nominal --}}
                            <td>{{ $item->nominal }}</td>

                            {{-- Catatan --}}
                            <td>{{ $item->catatan ?? '-' }}</td>

                            {{-- File --}}
                            <td>
                                @if($item->file)
                                    <a href="{{ asset('storage/'.$item->file) }}"
                                       target="_blank">
                                        {{ basename($item->file) }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Tanggal --}}
                            <td>
                                {{ $item->created_at
                                    ? \Carbon\Carbon::parse($item->created_at)->format('Y-m-d H:i:s')
                                    : '-' }}
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <a href="{{ route('pengeluaran.edit', $item->id) }}"
                                   class="btn btn-primary btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('pengeluaran.destroy', $item->id) }}"
                                      method="POST"
                                      style="display:inline-block;"
                                      onsubmit="return confirm('Yakin ingin menghapus data KLR-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                No data available in table
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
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
