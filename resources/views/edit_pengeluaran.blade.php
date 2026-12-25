
@extends('template')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4">Edit Pengeluaran</h1>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('pengeluaran.update', $pengeluaran->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Status</label>
                    <input type="text" name="status"
                           class="form-control"
                           value="{{ $pengeluaran->status }}" required>
                </div>

                <div class="form-group">
                    <label>Jenis Pengeluaran</label>
                    <input type="text" name="jenis"
                           class="form-control"
                           value="{{ $pengeluaran->jenis }}" required>
                </div>

                <div class="form-group">
                    <label>Nominal</label>
                    <input type="number" name="nominal"
                           class="form-control"
                           value="{{ $pengeluaran->nominal }}"
                           min="0" required>
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="catatan"
                              class="form-control">{{ $pengeluaran->catatan }}</textarea>
                </div>

                <div class="form-group">
                    <label>File</label>
                    <input type="file" name="file"
                           class="form-control">

                    @if($pengeluaran->file)
                        <small>File saat ini: {{ $pengeluaran->file }}</small>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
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
