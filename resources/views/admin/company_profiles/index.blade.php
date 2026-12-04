<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Perusahaan - GarasiDrive</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        h1 { margin-top: 0; }
        a, button { display: inline-block; padding: 9px 14px; border: 0; border-radius: 5px; text-decoration: none; cursor: pointer; }
        .primary { background: #172554; color: white; }
        .edit { background: #facc15; color: #111827; }
        .delete { background: #dc2626; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; }
        .success { background: #dcfce7; padding: 12px; margin: 15px 0; border-radius: 5px; }
        .actions { display: flex; gap: 8px; align-items: center; }
    </style>
</head>
<body>
<div class="container">
    <h1>Profil Perusahaan GarasiDrive</h1>

    <a class="primary" href="{{ route('admin.company-profiles.create') }}">+ Tambah Profil</a>
    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($profiles->isEmpty())
        <p>Belum ada data profil perusahaan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama Perusahaan</th>
                    <th>Tentang</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($profiles as $profile)
                    <tr>
                        <td>{{ $profile->nama_perusahaan }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($profile->tentang, 120) }}</td>
                        <td>
                            {{ $profile->telepon }}<br>
                            {{ $profile->email }}
                        </td>
                        <td>
                            <div class="actions">
                                <a class="edit" href="{{ route('admin.company-profiles.edit', $profile) }}">Edit</a>

                                <form action="{{ route('admin.company-profiles.destroy', $profile) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus profil ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
</body>
</html>