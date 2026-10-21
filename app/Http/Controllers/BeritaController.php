<?php
namespace App\Http\Controllers;

use App\Models\Berita;

class BeritaController extends Controller
{
    public function tampilberita()
    {
        $beritas = Berita::all();

        return view('berita', [
            'title' => 'Berita',
            'beritas' => $beritas
        ]);
    }

    public function tampilberitatunggal($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();

        return view('beritatunggal', [
            'title' => $berita->judul,
            'singelnews' => $berita
        ]);
    }
}
