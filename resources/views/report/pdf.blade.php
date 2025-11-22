<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>Laporan Hasil Tes Covid-19</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Tanggal Tes</th>
            <th>Hasil</th>
            <th>Keterangan</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($results as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->patient->nama_pasien ?? '-' }}</td>

            <td>{{ $r->tanggal_tes }}</td>
            <td>{{ $r->hasil_tes }}</td>
            <td>{{ $r->keterangan ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
