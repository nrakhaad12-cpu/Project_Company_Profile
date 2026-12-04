<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - GarasiDrive</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; }
        .container { max-width: 850px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        label { display: block; margin: 16px 0 6px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 5px; }
        textarea { min-height: 100px; resize: vertical; }
        button, a { display: inline-block; padding: 10px 15px; border: 0; border-radius: 5px; text-decoration: none; cursor: pointer; }
        button { background: #172554; color: white; margin-top: 20px; }
        a { background: #e2e8f0; color: #111827; }
        .errors { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Profil Perusahaan</h1>
    <a href="{{ route('admin.company-profiles.index') }}">Kembali</a>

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

    <form action="{{ route('admin.company-profiles.update', $companyProfile) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nama_perusahaan">Nama Perusahaan *</label>
        <input id="nama_perusahaan" name="nama_perusahaan"
               value="{{ old('nama_perusahaan', $companyProfile->nama_perusahaan) }}" required>

        <label for="tentang">Tentang Perusahaan *</label>
        <textarea id="tentang" name="tentang" required>{{ old('tentang', $companyProfile->tentang) }}</textarea>

        <label for="visi">Visi</label>
        <textarea id="visi" name="visi">{{ old('visi', $companyProfile->visi) }}</textarea>

        <label for="misi">Misi</label>
        <textarea id="misi" name="misi">{{ old('misi', $companyProfile->misi) }}</textarea>

        <label for="alamat">Alamat</label>
        <input id="alamat" name="alamat" value="{{ old('alamat', $companyProfile->alamat) }}">

        <label for="telepon">Telepon</label>
        <input id="telepon" name="telepon" value="{{ old('telepon', $companyProfile->telepon) }}">

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $companyProfile->email) }}">

        <label for="website">Website (sertakan https://)</label>
        <input id="website" type="url" name="website" value="{{ old('website', $companyProfile->website) }}">

        <button type="submit">Perbarui Profil</button>
    </form>
</div>
</body>
</html>