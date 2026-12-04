<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | GarasiDrive</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f6f8;
            color: #222;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 20px 0;
        }

        .card {
            flex: 1;
            min-width: 220px;
            padding: 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        a, button {
            display: inline-block;
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-manage {
            background: #0d6efd;
            color: white;
        }

        .btn-logout {
            background: #dc3545;
            color: white;
        }

        .menu {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1>Dashboard Admin GarasiDrive</h1>
    <p>Selamat datang di halaman administrator GarasiDrive.</p>

    <div class="cards">
        <div class="card">
            <h3>Jumlah Produk/Layanan</h3>
            <p><strong>{{ $jumlahStartup }}</strong> data</p>
        </div>

        <div class="card">
            <h3>Profil Perusahaan</h3>
            <p><strong>{{ $jumlahProfil }}</strong> data</p>
        </div>

        <div class="card">
            <h3>Artikel dan Berita</h3>
            <p><strong>{{ $jumlahArtikel }}</strong> data</p>
        </div>
    </div>

    <h2>Menu Pengelolaan</h2>
    <div class="menu">
        <a href="{{ route('admin.startups.index') }}" class="btn-manage">
            Kelola Produk/Layanan
        </a>

        <a href="{{ route('admin.company-profiles.index') }}" class="btn-manage">
            Kelola Profil Perusahaan
        </a>

        <a href="{{ route('admin.articles.index') }}" class="btn-manage">
            Kelola Artikel
        </a>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
</body>
</html>