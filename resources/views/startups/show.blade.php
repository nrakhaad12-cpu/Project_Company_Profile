
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $startup->nama }} - StartLokal</title>
    <style>
        body {
            margin: 0;
            padding: 30px 7%;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }
        .back { color: #0f766e; text-decoration: none; }
        .content {
            max-width: 760px;
            margin: 25px auto;
            padding: 30px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }
        .category {
            color: #115e59;
            background: #ccfbf1;
            padding: 7px 12px;
            border-radius: 20px;
        }
        h1 { margin-top: 25px; }
        p { line-height: 1.8; }
        .label { font-weight: bold; }
    </style>
</head>
<body>
    <a class="back" href="{{ route('startups.index') }}">
        ← Kembali ke Daftar Startup
    </a>

    <article class="content">
        <span class="category">{{ $startup->kategori }}</span>
        <h1>{{ $startup->nama }}</h1>

        <p>
            <span class="label">Kota:</span>
            {{ $startup->kota }}
        </p>

        <p>
            <span class="label">Deskripsi:</span><br>
            {{ $startup->deskripsi }}
        </p>

        @if ($startup->website)
            <p>
                <span class="label">Website:</span>
                <a href="{{ $startup->website }}" target="_blank" rel="noopener noreferrer">
                    {{ $startup->website }}
                </a>
            </p>
        @endif

        @if ($startup->email)
            <p>
                <span class="label">Email:</span>
                {{ $startup->email }}
            </p>
        @endif
    </article>
</body>
</html>

