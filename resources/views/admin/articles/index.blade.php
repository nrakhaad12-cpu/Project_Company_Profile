<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - GarasiDrive</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        a, button { display: inline-block; padding: 9px 14px; border: 0; border-radius: 5px; text-decoration: none; cursor: pointer; }
        .primary { background: #172554; color: white; }
        .edit { background: #facc15; color: #111827; }
        .delete { background: #dc2626; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; }
        .success { background: #dcfce7; padding: 12px; margin: 15px 0; border-radius: 5px; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .thumbnail { width: 90px; height: 65px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Artikel dan Berita GarasiDrive</h1>

    <a class="primary" href="{{ route('admin.articles.create') }}">+ Tambah Artikel</a>
    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($articles->isEmpty())
        <p>Belum ada artikel.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Isi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr>
                        <td>
                            @if ($article->gambar)
                                <img class="thumbnail"
                                     src="{{ asset('storage/' . $article->gambar) }}"
                                     alt="Gambar artikel">
                            @else
                                Tidak ada gambar
                            @endif
                        </td>
                        <td>{{ $article->judul }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($article->isi, 100) }}</td>
                        <td>
                            <div class="actions">
                                <a class="edit" href="{{ route('admin.articles.edit', $article) }}">Edit</a>

                                <form action="{{ route('admin.articles.destroy', $article) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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