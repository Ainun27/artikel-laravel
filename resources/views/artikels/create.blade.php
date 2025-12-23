@extends('layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-10 col-xl-9"> {{-- <== DI SINI biar lebar & center --}}
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="mb-0 fw-semibold">
                        📝 Tambah Artikel
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('artikels.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Artikel</label>
                            <input type="text" name="judul" id="judul" class="form-control rounded-3" placeholder="Masukkan judul artikel" required>
                        </div>

                        <div class="mb-3">
                            <label for="isi" class="form-label">Isi Artikel</label>
                            <textarea name="isi" id="isi" class="form-control rounded-3" rows="5" placeholder="Tulis isi artikel..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">URL Gambar</label>
                            <input type="url" name="gambar" id="gambar" class="form-control rounded-3" placeholder="https://contoh.com/gambar.jpg">
                        </div>

                        <div class="mb-3">
                            <label for="id_kategori" class="form-label">Kategori Artikel</label>
                            <select name="id_kategori" id="id_kategori" class="form-select rounded-3" required>
                                <option selected disabled>-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="status" name="status" value="1">
                            <label class="form-check-label" for="status">Tampilkan di publik</label>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4 rounded-3">
                                <i class="bi bi-check-circle me-1"></i> Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
