<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk/Layanan | GarasiDrive</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; margin: 30px; color: #222; }
        .container { max-width: 700px; margin: auto; background: white; padding: 25px; border-radius: 8px; }
        label { display: block; margin: 15px 0 6px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; box-sizing: border-box; }
        textarea { min-height: 120px; }
        button, a { display: inline-block; padding: 10px 14px; border: 0; border-radius: 5px; text-decoration: none; cursor: pointer; }
        button { background: #0d6efd; color: white; margin-top: 18px; }
        a { background: #343a40; color: white; }
        .errors { color: #b02a37; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Produk/Layanan</h1>
    <p><a href="{{ route('admin.startups.index') }}">Kembali ke Daftar</a></p>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.startups.update', $startup->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="nama">Nama Produk/Layanan</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $startup->nama) }}" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $startup->deskripsi) }}</textarea>

        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $startup->kategori) }}" required>

        <label for="kota">Lokasi Layanan</label>
        <input type="text" id="kota" name="kota" value="{{ old('kota', $startup->kota) }}" required>

        <label for="website">Website (opsional)</label>
        <input type="url" id="website" name="website" value="{{ old('website', $startup->website) }}">

        <label for="email">Email (opsional)</label>
        <input type="email" id="email" name="email" value="{{ old('email', $startup->email) }}">

        @if ($startup->logo)
            <p>Gambar saat ini:</p>
            <img src="{{ asset('storage/' . $startup->logo) }}" alt="Gambar {{ $startup->nama }}" width="140">
        @endif

        <label for="logo">Ganti Gambar (opsional)</label>
        <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp">

        <button type="submit">Simpan Perubahan</button>
    </form>
</div>
</body>
</html>