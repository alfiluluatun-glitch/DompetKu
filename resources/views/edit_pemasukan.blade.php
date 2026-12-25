@extends('template')

@section('content')
    {{-- Custom Alert --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="card-body">
                Error : {{ $errors->first() }}
            </div>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    {{-- / Custom Alert --}}

    <h1 class="h3 mb-4 text-gray-800">Edit Pemasukan</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Edit Data MSK-{{ str_pad($pemasukan->id, 5, '0', STR_PAD_LEFT) }}
            </h6>
        </div>

        <div class="card-body">
            <form action="/edit-pemasukan/{{ $pemasukan->id }}" enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Jenis</label><br>
                    <select class="form-control" id="jenis" name="jenis" required>
                        <option value="Kebutuhan Listrik" {{ $pemasukan->jenis == 'Kebutuhan Listrik' ? 'selected' : '' }}>Kebutuhan Listrik</option>
                        <option value="Kebutuhan Air" {{ $pemasukan->jenis == 'Kebutuhan Air' ? 'selected' : '' }}>Kebutuhan Air</option>
                        <option value="Jenis 1" {{ $pemasukan->jenis == 'Jenis 1' ? 'selected' : '' }}>Jenis 1</option>
                        <option value="Jenis 2" {{ $pemasukan->jenis == 'Jenis 2' ? 'selected' : '' }}>Jenis 2</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="lunas" 
                               {{ $pemasukan->status == 1 ? 'checked' : '' }} value="1">
                        <label class="form-check-label" for="lunas">1 (Lunas)</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="status" id="belumLunas" 
                               {{ $pemasukan->status == 0 ? 'checked' : '' }} value="0">
                        <label class="form-check-label" for="belumLunas">0 (Belum Lunas)</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nominal">Nominal</label>
                    <input type="number" class="form-control" value="{{ $pemasukan->nominal }}" id="nominal" name="nominal" required>
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan</label>
                    <textarea class="form-control" id="catatan" name="catatan" rows="3">{{ $pemasukan->catatan }}</textarea>
                </div>

                <div class="form-group">
                    <label for="file">File Baru</label>
                    <input type="file" class="form-control-file" id="file" name="file" accept=".jpg,.png,.jpeg,.pdf">
                    <br>
                    @if($pemasukan->file)
                        <a href="{{ asset('storage/' . $pemasukan->file) }}" target="_blank">
                            File Sebelumnya : {{ basename($pemasukan->file) }}
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Update</button>

            </form>
        </div>

        <div class="card-footer">
            <a href="/pemasukan" class="btn btn-secondary">Back</a>
        </div>
    </div>
@endsection