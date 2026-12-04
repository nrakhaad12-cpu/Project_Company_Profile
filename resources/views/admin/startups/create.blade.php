<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Startup</title>
</head>
<body>
    <h1>Tambah Startup</h1>

    <p>
        <a href="{{ route('admin.startups.index') }}">Kembali ke Daftar Startup</a>
    </p>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.startups.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <p>
            <label for="nama">Nama Startup</label><br>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
        </p>

        <p>
            <label for="deskripsi">Deskripsi</label><br>
            <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi') }}</textarea>
        </p>

        <p>
            <label for="kategori">Kategori</label><br>
            <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}" required>
        </p>

        <p>
            <label for="kota">Kota</label><br>
            <input type="text" id="kota" name="kota" value="{{ old('kota') }}" required>
        </p>

        <p>
            <label for="website">Website (opsional)</label><br>
            <input type="url" id="website" name="website" value="{{ old('website') }}">
        </p>

        <p>
            <label for="email">Email (opsional)</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </p>

        <p>
            <label for="logo">Logo Startup (opsional)</label><br>
            <input type="file" id="logo" name="logo" accept="image/*">
        </p>

        <button type="submit">Simpan Startup</button>
    </form>
</body>
</html>