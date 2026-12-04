<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel - GarasiDrive</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; }
        .container { max-width: 850px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        label { display: block; margin: 16px 0 6px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 5px; }
        textarea { min-height: 180px; resize: vertical; }
        button, a { display: inline-block; padding: 10px 15px; border: 0; border-radius: 5px; text-decoration: none; cursor: pointer; }
        button { background: #172554; color: white; margin-top: 20px; }
        a { background: #e2e8f0; color: #111827; }
        .errors { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 5px; }
        .thumbnail { display: block; max-width: 220px; margin-top: 10px; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Artikel</h1>
    <a href="{{ route('admin.articles.index') }}">Kembali</a>

    @if ($errors->any())
        <div class="errors">
            <strong>Periksa kembali isian berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="judul">Judul Artikel *</label>
        <input id="judul" name="judul" value="{{ old('judul', $article->judul) }}" required>

        <label for="isi">Isi Artikel *</label>
        <textarea id="isi" name="isi" required>{{ old('isi', $article->isi) }}</textarea>

        @if ($article->gambar)
            <label>Gambar Saat Ini</label>
            <img class="thumbnail" src="{{ asset('storage/' . $article->gambar) }}" alt="Gambar artikel saat ini">
        @endif

        <label for="gambar">Ganti Gambar (opsional; maksimal 2 MB)</label>
        <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

        <button type="submit">Perbarui Artikel</button>
    </form>
</div>
</body>
</html>