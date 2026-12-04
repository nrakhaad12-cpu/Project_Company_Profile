<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GarasiDrive | Solusi Otomotif Anda</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
            color: #222;
            background: #f5f7fa;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        header {
            background: #111827;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #f97316;
        }

        nav {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            font-size: 14px;
        }

        nav a:hover {
            color: #f97316;
        }

        .hero {
            min-height: 430px;
            padding: 90px 7%;
            color: white;
            background: linear-gradient(120deg, #111827, #374151);
            display: flex;
            align-items: center;
        }

        .hero-content {
            max-width: 700px;
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 55px);
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 28px;
            color: #e5e7eb;
        }

        .button {
            display: inline-block;
            background: #f97316;
            color: white;
            padding: 12px 22px;
            border-radius: 6px;
            font-weight: bold;
        }

        .button:hover {
            background: #ea580c;
        }

        section {
            padding: 65px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-heading h2 {
            font-size: 32px;
            color: #111827;
            margin-bottom: 8px;
        }

        .section-heading p {
            color: #6b7280;
        }

        .about {
            background: white;
        }

        .about-content {
            max-width: 900px;
            margin: auto;
            text-align: center;
        }

        .about-content p {
            margin-bottom: 15px;
            color: #4b5563;
        }

        .vision-mission {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 25px;
            text-align: left;
        }

        .info-box {
            background: #f9fafb;
            border-left: 4px solid #f97316;
            padding: 22px;
            border-radius: 6px;
        }

        .info-box h3 {
            margin-bottom: 10px;
            color: #111827;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }

        .card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #e5e7eb;
        }

        .card-body {
            padding: 22px;
        }

        .card h3 {
            color: #111827;
            margin-bottom: 8px;
        }

        .category {
            display: inline-block;
            font-size: 12px;
            background: #fff7ed;
            color: #c2410c;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 12px;
        }

        .card p {
            color: #6b7280;
            font-size: 14px;
        }

        .empty-message {
            grid-column: 1 / -1;
            text-align: center;
            background: white;
            padding: 25px;
            border-radius: 8px;
            color: #6b7280;
        }

        .contact {
            background: #111827;
            color: white;
        }

        .contact .section-heading h2 {
            color: white;
        }

        .contact .section-heading p {
            color: #d1d5db;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .contact-item {
            background: #1f2937;
            padding: 22px;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }

        .contact-item h3 {
            color: #f97316;
            margin-bottom: 8px;
        }

        footer {
            background: #030712;
            color: #9ca3af;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            nav {
                gap: 14px;
            }

            .hero {
                padding-top: 65px;
                padding-bottom: 65px;
            }

            section {
                padding: 45px 6%;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="{{ route('startups.index') }}" class="logo">GarasiDrive</a>

    <nav>
        <a href="#beranda">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#layanan">Layanan</a>
        <a href="#artikel">Artikel</a>
        <a href="#kontak">Kontak</a>
    </nav>
</header>

<main>
    <section class="hero" id="beranda">
        <div class="hero-content">
            <h1>Solusi Otomotif untuk Perjalanan Anda</h1>
            <p>
                GarasiDrive hadir untuk membantu Anda menemukan informasi dan
                layanan otomotif yang sesuai dengan kebutuhan.
            </p>
            <a href="#layanan" class="button">Lihat Layanan</a>
        </div>
    </section>

    <section class="about" id="tentang">
        <div class="section-heading">
            <h2>Tentang Kami</h2>
            <p>Mengenal GarasiDrive lebih dekat</p>
        </div>

        <div class="about-content">
            @if ($profile)
                <h3>{{ $profile->nama_perusahaan }}</h3>

                <p>
                    {{ $profile->tentang ?: 'Informasi perusahaan akan segera diperbarui.' }}
                </p>

                @if ($profile->visi || $profile->misi)
                    <div class="vision-mission">
                        @if ($profile->visi)
                            <div class="info-box">
                                <h3>Visi</h3>
                                <p>{{ $profile->visi }}</p>
                            </div>
                        @endif

                        @if ($profile->misi)
                            <div class="info-box">
                                <h3>Misi</h3>
                                <p>{{ $profile->misi }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            @else
                <h3>GarasiDrive</h3>
                <p>
                    GarasiDrive merupakan platform company profile di bidang
                    otomotif yang menyediakan informasi produk dan layanan
                    untuk membantu kebutuhan kendaraan Anda.
                </p>
            @endif
        </div>
    </section>

    <section id="layanan">
        <div class="section-heading">
            <h2>Produk dan Layanan</h2>
            <p>Informasi produk dan layanan otomotif dari GarasiDrive</p>
        </div>

        <div class="card-grid">
            @forelse ($startups as $startup)
                <article class="card">
                    @if ($startup->logo)
                        <img
                            class="card-image"
                            src="{{ asset('storage/' . $startup->logo) }}"
                            alt="{{ $startup->nama }}"
                        >
                    @else
                        <div class="card-image"></div>
                    @endif

                    <div class="card-body">
                        @if ($startup->kategori)
                            <span class="category">{{ $startup->kategori }}</span>
                        @endif

                        <h3>{{ $startup->nama }}</h3>
                        <p>{{ $startup->deskripsi }}</p>

                        @if ($startup->kota)
                            <p style="margin-top: 10px;">
                                <strong>Lokasi:</strong> {{ $startup->kota }}
                            </p>
                        @endif

                        @if ($startup->website)
                            <p style="margin-top: 8px;">
                                <a href="{{ $startup->website }}" target="_blank" rel="noopener">
                                    Kunjungi website
                                </a>
                            </p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty-message">
                    Belum ada produk atau layanan yang ditambahkan.
                </div>
            @endforelse
        </div>
    </section>

    <section id="artikel" class="about">
        <div class="section-heading">
            <h2>Artikel Terbaru</h2>
            <p>Berita dan informasi terbaru dari GarasiDrive</p>
        </div>

        <div class="card-grid">
            @forelse ($articles as $article)
                <article class="card">
                    @if ($article->gambar)
                        <img
                            class="card-image"
                            src="{{ asset('storage/' . $article->gambar) }}"
                            alt="{{ $article->judul }}"
                        >
                    @endif

                    <div class="card-body">
                        <h3>{{ $article->judul }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->isi), 180) }}</p>
                    </div>
                </article>
            @empty
                <div class="empty-message">
                    Belum ada artikel yang diterbitkan.
                </div>
            @endforelse
        </div>
    </section>

    <section class="contact" id="kontak">
        <div class="section-heading">
            <h2>Hubungi Kami</h2>
            <p>Silakan hubungi GarasiDrive untuk informasi lebih lanjut</p>
        </div>

        <div class="contact-grid">
            <div class="contact-item">
                <h3>Alamat</h3>
                <p>
                    {{ $profile?->alamat ?: 'Informasi alamat belum tersedia.' }}
                </p>
            </div>

            <div class="contact-item">
                <h3>Telepon</h3>
                <p>
                    {{ $profile?->telepon ?: 'Informasi telepon belum tersedia.' }}
                </p>
            </div>

            <div class="contact-item">
                <h3>Email</h3>
                <p>
                    @if ($profile?->email)
                        <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                    @else
                        Informasi email belum tersedia.
                    @endif
                </p>
            </div>

            <div class="contact-item">
                <h3>Website</h3>
                <p>
                    @if ($profile?->website)
                        <a href="{{ $profile->website }}" target="_blank" rel="noopener">
                            {{ $profile->website }}
                        </a>
                    @else
                        Informasi website belum tersedia.
                    @endif
                </p>
            </div>
        </div>
    </section>
</main>

<footer>
    &copy; {{ date('Y') }} GarasiDrive. Seluruh hak cipta dilindungi.
</footer>

</body>
</html>