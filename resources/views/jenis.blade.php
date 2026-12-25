@extends('template')

@section('content')

<div class="card shadow mb-4">

    {{-- Card Header --}}
    <div class="card-header py-3">
        <div class="row align-items-center">
            <div class="col-md-10">
                <h3 class="m-0 font-weight-bold text-primary">
                    Jenis Transaksi
                </h3>
            </div>

            <div class="col">
                <button class="btn btn-success"
                        type="button"
                        data-toggle="modal"
                        data-target="#addModal">
                    Tambah Data
                </button>
            </div>
        </div>
    </div>

    {{-- Card Body --}}
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered"
                   id="dataTable"
                   width="100%"
                   cellspacing="0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Id</th>
                        <th>Nama</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($datas as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->jenis_id ?? $data->id }}</td>
                        <td>{{ $data->nama_transaksi }}</td>
                        <td>{{ $data->created_at }}</td>
                        <td>{{ $data->updated_at }}</td>

                        <td>
                            {{-- Tombol Edit --}}
                            <a href="{{ url('/jenis/edit/' . $data->id) }}"
                               class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            {{-- Form Delete --}}
                            <form
                                action="{{ url('/delete-jenis/' . $data->id) }}"
                                method="POST"
                                style="display: inline-block;"
                                onsubmit="return confirm('Yakin ingin menghapus jenis transaksi ini?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>

{{-- Modal Tambah Data --}}
<div class="modal fade"
     id="addModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="addModalLabel"
     aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">
                    Tambah Data Jenis Transaksi
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form action="{{ url('/add-jenis') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nama_transaksi">
                            Nama Transaksi
                        </label>

                        <input type="text"
                               class="form-control"
                               id="nama_transaksi"
                               name="nama_transaksi"
                               placeholder="Masukkan nama transaksi"
                               maxlength="20"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@section('script')

<script src="{{ asset('template/vendor/datatables/jquery.dataTables.min.js') }}"></script>

<script src="{{ asset('template/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

<script src="{{ asset('template/js/demo/datatables-demo.js') }}"></script>

@endsection
