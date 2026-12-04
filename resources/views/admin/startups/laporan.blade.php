<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Startup</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2>Laporan Data Startup Lokal</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Startup</th>
                <th>Kategori</th>
                <th>Kota</th>
                <th>Website</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($startups as $startup)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $startup->nama }}</td>
                    <td>{{ $startup->kategori }}</td>
                    <td>{{ $startup->kota }}</td>
                    <td>{{ $startup->website ?? '-' }}</td>
                    <td>{{ $startup->email ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data startup.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>