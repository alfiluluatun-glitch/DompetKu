
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Pemasukan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>{{ $title }}</h2>

<table>
    <tr>
        <th>No</th>
        <th>Id</th>
        <th>Status</th>
        <th>Jenis</th>
        <th>Nominal</th>
        <th>Catatan</th>
        <th>Dibuat Pada</th>
    </tr>

    @foreach ($datas as $data)
    <tr>
        <td>{{ $loop->iteration }}</td>

        <td>
            MSK-{{ str_pad($data->id, 5, '0', STR_PAD_LEFT) }}
        </td>

        <td>
            {{ $data->status == 1 ? 'Lunas' : 'Belum Lunas' }}
        </td>

        <td>{{ $data->jenis }}</td>

        <td>Rp. {{ number_format($data->nominal, 0, ',', '.') }}</td>

        <td>{{ $data->catatan }}</td>

        <td>{{ $data->created_at }}</td>
    </tr>
    @endforeach

    <tr>
        <td colspan="6" style="text-align: right;">
            Total Transaksi:
        </td>
        <td>
            Rp. {{ number_format($total, 0, ',', '.') }}
        </td>
    </tr>

</table>

</body>
</html>
