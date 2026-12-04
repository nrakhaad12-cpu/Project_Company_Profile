<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk dan Layanan | GarasiDrive</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f6f8; color: #222; }
        h1 { margin-bottom: 8px; }
        .actions { margin: 20px 0; display: flex; gap: 10px; flex-wrap: wrap; }
        a, button { display: inline-block; padding: 9px 13px; text-decoration: none; border: 0; border-radius: 5px; cursor: pointer; font-size: 14px; }
        .btn-add { background: #198754; color: white; }
        .btn-dashboard { background: #343a40; color: white; }
        .btn-edit { background: #0d6efd; color: white; }
        .btn-delete { background: #dc3545; color: white; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #202b3c; color: white; }
        .gambar { width: 65px; height: 55px; object-fit: contain; }
        .success { padding: 12px; margin-bottom: 15px; background: #d1e7dd; color: #0f5132; border-radius: 4px; }
        .aksi { display: flex; gap: 6px; align-items: center; }
        .aksi form { margin: 0; }
    </style>
</head>
<body>
    <h1>GarasiDrive</h1>
    <p>Kelola Produk dan Layanan</p>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="actions">
        <a href="{{ route('admin.startups.create') }}" class="btn-add">+ Tambah Produk/Layanan</a>
        <a href="{{ route('admin.dashboard') }}" class="btn-dashboard">Dashboard</a>
        <a href="{{ route('admin.startups.laporan') }}" class="btn-dashboard">Cetak Laporan PDF</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Gambar</th>
                <th>Nama Produk/Layanan</th>
                <th>Kategori</th>
                <th>Lokasi</th>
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
                            <img src="{{ asset('storage/' . $startup->logo) }}"
                                 alt="{{ $startup->nama }}" class="gambar">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $startup->nama }}</td>
                    <td>{{ $startup->kategori }}</td>
                    <td>{{ $startup->kota }}</td>
                    <td>{{ $startup->email ?? '-' }}</td>
                    <td>
                        <div class="aksi">
                            <a href="{{ route('admin.startups.edit', $startup->id) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('admin.startups.destroy', $startup->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus produk/layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada produk atau layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>