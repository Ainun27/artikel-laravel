@extends('layout')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/artikel.css') }}">
@endpush

@section('content')
<div class="artikel-header">
    <h2 class="artikel-title">Daftar Artikel</h2>
    <a href="{{ route('artikels.create') }}" class="btn-tambah">+ Tambah Artikel</a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($artikels->count())
    <div class="table-wrapper">
        <table class="table-artikel">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($artikels as $artikel)
                    <tr>
                        <td>{{ $artikel->judul }}</td>
                        <td>{{ $artikel->kategori->nama_kategori ?? 'Tanpa Kategori' }}</td>
                        <td>
                            <span class="status {{ $artikel->status ? 'status-public' : 'status-draft' }}">
                                {{ $artikel->status ? 'Publik' : 'Draft' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('artikels.edit', $artikel->id) }}" class="action-link action-edit">Edit</a>
                            <form method="POST"
                                  action="{{ route('artikels.destroy', $artikel->id) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-link action-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p>Belum ada artikel yang ditambahkan.</p>
@endif
@endsection
