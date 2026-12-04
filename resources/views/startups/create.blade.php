<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Startup - StartLokal</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #24352c;
        }

        .container {
            max-width: 650px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            color: #176b45;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccd5cf;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #c62828;
            font-size: 14px;
            margin-top: 5px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
        }

        button, .back {
            padding: 11px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font: inherit;
            cursor: pointer;
        }

        button {
            background: #176b45;
            color: white;
        }

        .back {
            background: #e8eee9;
            color: #24352c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Startup</h1>
        <p>Masukkan informasi startup lokal yang ingin didaftarkan.</p>

        @if ($errors->any())
            <div class="error">
                <p>Mohon periksa kembali data yang dimasukkan.</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('startups.store') }}" method="POST">
            @csrf

            <label for="nama">Nama Startup *</label>
            <input type="text" id="nama" name="nama"
                   value="{{ old('nama') }}" required>

            <label for="deskripsi">Deskripsi *</label>
            <textarea id="deskripsi" name="deskripsi"
                      required>{{ old('deskripsi') }}</textarea>

            <label for="kategori">Kategori *</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih kategori --</option>
                @foreach (['Teknologi', 'E-Commerce', 'Agritech', 'Edutech', 'Fintech', 'Healthtech'] as $kategori)
                    <option value="{{ $kategori }}"
                        @selected(old('kategori') === $kategori)>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>

            <label for="kota">Kota *</label>
            <input type="text" id="kota" name="kota"
                   value="{{ old('kota') }}" required>

            <label for="website">Website (opsional)</label>
            <input type="url" id="website" name="website"
                   value="{{ old('website') }}"
                   placeholder="https://contoh.com">

            <label for="email">Email (opsional)</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="kontak@contoh.com">

            <div class="actions">
                <button type="submit">Simpan Startup</button>
                <a href="{{ route('startups.index') }}" class="back">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</body>
</html>
