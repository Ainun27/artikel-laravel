<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Artikel - {{ $artikel->judul }}</title>
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <!-- HEADER -->
    <header class="top-header">
        <div class="container">
            <div class="logo">
                <h1>MyArtikel</h1>
            </div>
            <nav class="main-menu">
                <a href="/">Home</a>
                <a href="{{ route('login') }}">Login</a>
                <a href="/auth/register">Register</a>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="container content">
        <article class="detail-article">
            <h2>{{ $artikel->judul }}</h2>

            <p><strong>Dibuat pada:</strong> {{ $artikel->created_at->format('d M Y H:i') }}</p>
            <p><strong>Terakhir diperbarui:</strong> {{ $artikel->updated_at->format('d M Y H:i') }}</p>

            @if ($artikel->gambar)
                <div class="gambar-wrapper">
                    <img src="{{ $artikel->gambar }}" alt="Gambar Artikel" class="gambar-artikel">
                </div>
            @endif

            <p><strong></strong></p>
            <div class="isi-artikel">
                {!! nl2br(e($artikel->isi)) !!}
            </div>

            <a href="/" class="kembali">← Kembali ke Beranda</a>
        </article>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            &copy; {{ date('Y') }} MyArtikel. All rights reserved.
        </div>
    </footer>
</body>
</html>