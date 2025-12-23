<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda - Website Artikel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Header -->
    <header class="top-header">
        <div class="container">
            <div class="logo">
                <h1>Website Artikel</h1>
            </div>
            <div class="menu-toggle" onclick="toggleMenu()">☰</div>
            <nav id="main-menu">
                <a href="/">Home</a>
                <a href="{{ route('login') }}">Login</a>
                <!--<a href="/auth/register">Register</a>-->
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="konten">
        <h2>Daftar Artikel</h2>

        @if($artikels->count())
            @foreach($artikels as $artikel)
                <div class="artikel-card">
                    <img src="{{ $artikel->gambar }}" alt="Gambar Artikel" style="width:100%; height:auto; object-fit:cover; border-radius:8px; margin-bottom:10px;">
                    <h3>{{ $artikel->judul }}</h3>
                    <small><i>Kategori: {{ $artikel->kategori->nama_kategori ?? '-' }}</i></small>
                    <p>{{ \Illuminate\Support\Str::limit($artikel->isi, 150) }}</p>
                    <a href="{{ route('artikel.detail', $artikel->id) }}">Baca Selengkapnya</a>
                </div>
            @endforeach
        @else
            <p>Belum ada artikel yang tersedia.</p>
        @endif
    </main>

    <!-- Footer -->
    <footer>
        © 2025 - Universitas Pelita Bangsa
    </footer>

    <!-- JS untuk Toggle Menu -->
    <script>
        function toggleMenu() {
            const menu = document.getElementById('main-menu');
            menu.classList.toggle('show');
        }
    </script>

</body>
</html>