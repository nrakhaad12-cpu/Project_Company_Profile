<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Startup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
        }

        h1 {
            margin-bottom: 20px;
        }

        .actions {
            margin-bottom: 20px;
        }

        a, button {
            display: inline-block;
            padding: 8px 12px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-add {
            background: #198754;
            color: white;
        }

        .btn-dashboard {
            background: #6c757d;
            color: white;
        }

        .btn-edit {
            background: #0d6efd;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #343a40;
            color: white;
        }

        .logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .success {
            padding: 12px;
            margin-bottom: 15px;
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 4px;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .action-buttons form {
            margin: 0;
        }
    </style>
</head>
<body>

    <h1>Kelola Data Startup</h1>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="actions">
        <a href="{{ route('admin.startups.create') }}" class="btn-add">
            + Tambah Startup
        </a>

        <a href="{{ route('admin.dashboard') }}" class="btn-dashboard">
            Kembali ke Dashboard
        </a>
        <a href="{{ route('admin.startups.laporan') }}" class="btn-dashboard">
    Cetak Laporan PDF
</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Logo</th>
                <th>Nama Startup</th>
                <th>Kategori</th>
                <th>Kota</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($startups as $startup)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if ($startup->logo)
                            <img
                                src="{{ asset('storage/' . $startup->logo) }}"
                                alt="Logo {{ $startup->nama }}"
                                class="logo"
                            >
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $startup->nama }}</td>
                    <td>{{ $startup->kategori }}</td>
                    <td>{{ $startup->kota }}</td>
                    <td>{{ $startup->email ?? '-' }}</td>

                    <td>
                        <div class="action-buttons">
                            <a
                                href="{{ route('admin.startups.edit', $startup->id) }}"
                                class="btn-edit"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.startups.destroy', $startup->id) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data startup ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data startup.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>