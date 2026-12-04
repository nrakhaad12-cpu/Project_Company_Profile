<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
        }

        .card {
            display: inline-block;
            padding: 20px;
            margin: 15px 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        a, button {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 4px;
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
    </style>
</head>
<body>

    <h1>Dashboard Admin</h1>

    <p>Selamat datang di halaman admin Direktori Startup Lokal.</p>

    <div class="card">
        <h3>Jumlah Data Startup</h3>
        <p><strong>{{ $jumlahStartup }}</strong> startup</p>
    </div>

    <p>
        <a href="{{ route('admin.startups.index') }}" class="btn-manage">
            Kelola Data Startup
        </a>
    </p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>

</body>
</html>