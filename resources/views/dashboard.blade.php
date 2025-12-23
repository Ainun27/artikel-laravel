@extends('layout')

@section('content')
    <div class="container mt-5">
        <div class="mb-5">
            <h1 class="display-3 fw-bold text-dark">Halo, <span class="text-primary">{{ auth()->user()->name }}</span>!</h1>
            <p class="fs-4 text-muted">Selamat datang di sistem artikel sederhana.</p>
        </div>

        <div class="row g-4">
            <!-- Artikel Publish -->
            <div class="col-md-4">
                <div class="card border-0 shadow-lg p-4" style="background-color: #e9f7ef; min-height: 180px;">
                    <div class="card-body text-center">
                        <h4 class="card-title text-success mb-3 fw-semibold">📝 Artikel Publish</h4>
                        <h1 class="fw-bold display-4 text-success">{{ $jumlahArtikelPublish }}</h1>
                    </div>
                </div>
            </div>

            <!-- Artikel Belum Publish -->
            <div class="col-md-4">
                <div class="card border-0 shadow-lg p-4" style="background-color: #fff9e6; min-height: 180px;">
                    <div class="card-body text-center">
                        <h4 class="card-title text-warning mb-3 fw-semibold">⏳ Artikel Belum Publish</h4>
                        <h1 class="fw-bold display-4 text-warning">{{ $jumlahArtikelBelumPublish }}</h1>
                    </div>
                </div>
            </div>

            <!-- Jumlah Kategori -->
            <div class="col-md-4">
                <div class="card border-0 shadow-lg p-4" style="background-color: #e6f0ff; min-height: 180px;">
                    <div class="card-body text-center">
                        <h4 class="card-title text-primary mb-3 fw-semibold">📂 Jumlah Kategori</h4>
                        <h1 class="fw-bold display-4 text-primary">{{ $jumlahKategori }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
