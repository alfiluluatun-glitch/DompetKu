
@extends('template')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Pengeluaran</h1>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('pengeluaran.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label>Status</label>
                    <input type="text" name="status"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Jenis</label>
                    <input type="text" name="jenis"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nominal</label>
                    <input type="number" name="nominal"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="catatan"
                              class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <label>File</label>
                    <input type="file" name="file"
                           class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('pengeluaran.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
