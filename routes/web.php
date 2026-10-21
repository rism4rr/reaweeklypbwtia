
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;

Route::get('/', function () {
    return view('home');
});

Route::get('/profile', function () {
    return view('profile', [
        'name' => 'Risma',
        'nim' => '12342520025',
        'prodi' => 'Teknologi Informasi',
        'gambar' => 'images/foto.jpg'
    ]);
});

Route::get('/kontak', function () {
    return view('kontak');
});

// Halaman berita
Route::get('/berita', [BeritaController::class, 'tampilberita']);

// Halaman detail berita
Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);
