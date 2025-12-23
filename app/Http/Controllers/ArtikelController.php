<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index()
{
    $artikels = Artikel::with('kategori')->latest()->get();
    return view('artikels.index', compact('artikels'));
}

    public function kategori()
{
    return $this->belongsTo(Kategori::class, 'id_kategori');
}

    public function create()
    {
        $kategoris = Kategori::all();
        return view('artikels.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'gambar' => 'nullable|url',
            'status' => 'boolean',
            'id_kategori' => 'required|exists:kategoris,id',
        ]);

        Artikel::create($request->all());

        return redirect()->route('artikels.index')->with('success', 'Artikel berhasil ditambahkan');
    }

    public function show(Artikel $artikel)
    {
        return view('artikels.show', compact('artikel'));
    }

    public function edit(Artikel $artikel)
    {
        $kategoris = Kategori::all();
        return view('artikels.edit', compact('artikel', 'kategoris'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'gambar' => 'nullable|url',
            'status' => 'boolean',
            'id_kategori' => 'required|exists:kategoris,id',
        ]);

        $artikel->update($request->all());

        return redirect()->route('artikels.index')->with('success', 'Artikel berhasil diperbarui');
    }

    public function destroy(Artikel $artikel)
    {
        $artikel->delete();
        return redirect()->route('artikels.index')->with('success', 'Artikel berhasil dihapus');
    }

    public function home()
{
    $artikels = Artikel::with('kategori')->where('status', true)->latest()->get();
    return view('home', compact('artikels'));
}

public function detail($id)
{
    $artikel = Artikel::with('kategori')->findOrFail($id);
    return view('artikels.detail', compact('artikel'));
}


}