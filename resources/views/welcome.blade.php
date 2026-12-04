
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartLokal - Direktori Startup Indonesia</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #1e293b;
            background: #f8fafc;
        }
        header {
            background: #0f766e;
            color: white;
            padding: 22px 7%;
        }
        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .hero {
            background: #ccfbf1;
            padding: 55px 7%;
        }
        .hero h1 {
            font-size: 38px;
            margin: 0 0 12px;
            color: #115e59;
        }
        .hero p { line-height: 1.7; }
        main { padding: 30px 7%; }
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }
        input, select, button {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }
        input { flex: 1; min-width: 180px; }
        button {
            background: #0f766e;
            color: white;
            border: none;
            cursor: pointer;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 10px #0f172a0a;
        }
        .category {
            display: inline-block;
            background: #ccfbf1;
            color: #115e59;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .card h3 { margin-bottom: 8px; }
        .card p { line-height: 1.6; color: #475569; }
        .detail {
            color: #0f766e;
            font-weight: bold;
            text-decoration: none;
        }
        .empty {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('startups.index') }}">StartLokal.</a>
        <span style="float:right">Direktori Startup Lokal</span>
    </header>

    <section class="hero">
        <h1>Temukan Startup Lokal Indonesia</h1>
        <p>
            Jelajahi berbagai startup lokal dan kenali inovasi
            digital dari berbagai bidang di Indonesia.
        </p>
    </section>

    <main>
        <h2>Daftar Startup</h2>
        <p>Temukan startup berdasarkan nama, deskripsi, kota, atau kategori.</p>

        <form class="filters" action="{{ route('startups.index') }}" method="GET">
            <input
                type="search"
                name="q"
                placeholder="Cari nama startup, deskripsi, atau kota..."
                value="{{ request('q') }}"
            >

            <select name="kategori">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori }}"
                        {{ request('kategori') === $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Cari</button>
            <a href="{{ route('startups.index') }}"
               style="padding:12px;color:#0f766e;text-decoration:none">
                Reset
            </a>
        </form>

        <div class="grid">
            @forelse ($startups as $startup)
                <article class="card">
                    <span class="category">{{ $startup->kategori }}</span>
                    <h3>{{ $startup->nama }}</h3>
                    <p>📍 {{ $startup->kota }}</p>
                    <p>
                        {{ \Illuminate\Support\Str::limit($startup->deskripsi, 120) }}
                    </p>
                    <a class="detail"
                       href="{{ route('startups.show', $startup->slug) }}">
                        Lihat Detail →
                    </a>
                </article>
            @empty
                <div class="empty">
                    Data startup tidak ditemukan. Coba kata kunci atau kategori lain.
                </div>
            @endforelse
        </div>
    </main>

    <footer>
        &copy; {{ date('Y') }} StartLokal — Direktori Startup Lokal Indonesia
    </footer>
</body>
</html>

