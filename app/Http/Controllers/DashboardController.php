<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Kategori;

class DashboardController extends Controller
{

public function index()
{
    $jumlahArtikelPublish = Artikel::where('status', 1)->count();
    $jumlahArtikelBelumPublish = Artikel::where('status', 0)->count();
    $jumlahKategori = Kategori::count();

    // Ambil data jumlah artikel per kategori
    $artikelPerKategori = Kategori::withCount('artikels')->get();

    return view('dashboard', compact(
        'jumlahArtikelPublish',
        'jumlahArtikelBelumPublish',
        'jumlahKategori',
        'artikelPerKategori'
    ));
}
}