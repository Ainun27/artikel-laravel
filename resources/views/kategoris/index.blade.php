@extends('layout')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/artikel.css') }}">
@endpush

@section('content')
<div class="artikel-header">
    <h2 class="artikel-title">Daftar Kategori</h2>
    <a href="{{ route('kategoris.create') }}" class="btn-tambah">
        + Tambah Kategori
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($kategoris->count())
    <div class="table-wrapper">
        <table class="table-artikel">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategoris as $kategori)
                <tr>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td>
                        <a href="{{ route('kategoris.edit', $kategori->id) }}"
                           class="action-link action-edit">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('kategoris.destroy', $kategori->id) }}"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="action-link action-delete">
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
    <p>Belum ada kategori yang ditambahkan.</p>
@endif
@endsection
