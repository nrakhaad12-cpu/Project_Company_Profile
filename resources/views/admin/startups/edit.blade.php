<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Startup</title>
</head>
<body>
    <h1>Edit Startup</h1>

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

    <form action="{{ route('admin.startups.update', $startup->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>
            <label for="nama">Nama Startup</label><br>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $startup->nama) }}" required>
        </p>

        <p>
            <label for="deskripsi">Deskripsi</label><br>
            <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $startup->deskripsi) }}</textarea>
        </p>

        <p>
            <label for="kategori">Kategori</label><br>
            <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $startup->kategori) }}" required>
        </p>

        <p>
            <label for="kota">Kota</label><br>
            <input type="text" id="kota" name="kota" value="{{ old('kota', $startup->kota) }}" required>
        </p>

        <p>
            <label for="website">Website (opsional)</label><br>
            <input type="url" id="website" name="website" value="{{ old('website', $startup->website) }}">
        </p>

        <p>
            <label for="email">Email (opsional)</label><br>
            <input type="email" id="email" name="email" value="{{ old('email', $startup->email) }}">
        </p>

        @if ($startup->logo)
            <p>
                Logo saat ini:<br>
                <img src="{{ asset('storage/' . $startup->logo) }}" alt="Logo {{ $startup->nama }}" width="120">
            </p>
        @endif

        <p>
            <label for="logo">Ganti Logo Startup (opsional)</label><br>
            <input type="file" id="logo" name="logo" accept="image/*">
        </p>

        <button type="submit">Simpan Perubahan</button>
    </form>
</body>
</html>