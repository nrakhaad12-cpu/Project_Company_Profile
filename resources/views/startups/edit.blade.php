
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Startup - StartLokal</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f5f8f6;
            color: #24352c;
        }

        .container {
            max-width: 700px;
            margin: 20px auto;
            padding: 30px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        h1 { color: #176b45; }

        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd8cf;
            border-radius: 7px;
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button, .back {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            background: #176b45;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        .back {
            margin-left: 8px;
            background: #64746a;
        }

        .error {
            color: #b42318;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Edit Data Startup</h1>
        <p>Perbarui informasi startup yang dipilih.</p>

        <form action="{{ route('startups.update', $startup->slug) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nama">Nama Startup</label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama', $startup->nama) }}"
                required
            >
            @error('nama')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="deskripsi">Deskripsi</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                required
            >{{ old('deskripsi', $startup->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                @foreach (['Teknologi', 'E-Commerce', 'Agritech', 'Edutech', 'Fintech', 'Kesehatan', 'Lainnya'] as $kategori)
                    <option
                        value="{{ $kategori }}"
                        {{ old('kategori', $startup->kategori) === $kategori ? 'selected' : '' }}
                    >
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="kota">Kota</label>
            <input
                type="text"
                id="kota"
                name="kota"
                value="{{ old('kota', $startup->kota) }}"
                required
            >
            @error('kota')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="website">Website (opsional)</label>
            <input
                type="url"
                id="website"
                name="website"
                value="{{ old('website', $startup->website) }}"
            >
            @error('website')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="email">Email (opsional)</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $startup->email) }}"
            >
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('startups.show', $startup->slug) }}" class="back">
                Batal
            </a>
        </form>
    </main>
</body>
</html>
