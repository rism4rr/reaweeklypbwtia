
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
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


Route::get('/berita', [BeritaController::class, 'tampilberita']);


Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);


Route::get('/datamahasiswa', [MahasiswaController::class, 'index'])
    ->name('datamhs');

// Halaman Tambah Mahasiswa
Route::get('/tambahmahasiswa', [MahasiswaController::class, 'create'])
    ->name('mahasiswa.create');

// Proses Simpan Data Mahasiswa
Route::post('/tambahmahasiswa', [MahasiswaController::class, 'store'])
    ->name('mahasiswa.store');

// Halaman Edit Mahasiswa
Route::get('/editmahasiswa/{id}', [MahasiswaController::class, 'edit'])
    ->name('mahasiswa.edit');

// Proses Update Mahasiswa
Route::put('/editmahasiswa/{id}', [MahasiswaController::class, 'update'])
    ->name('mahasiswa.update');

// Proses Hapus Mahasiswa
Route::delete('/hapusmahasiswa/{id}', [MahasiswaController::class, 'destroy'])
    ->name('mahasiswa.destroy');
