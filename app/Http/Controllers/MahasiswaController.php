<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // Menampilkan semua data mahasiswa
    public function index()
    {
        $datas = DB::table('mahasiswas')->get();

        return view('mahasiswa', compact('datas'));
    }

    // Menampilkan halaman tambah mahasiswa
    public function create()
    {
        return view('tambahmahasiswa');
    }

    // Menyimpan data mahasiswa
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'email' => 'required|email|unique:mahasiswas,email',
            'nohp' => 'required',
        ]);

        DB::table('mahasiswas')->insert([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'email' => $request->email,
            'nohp' => $request->nohp,
        ]);

        return redirect('/datamahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    // Menampilkan halaman edit mahasiswa
    public function edit($id)
    {
        $data = DB::table('mahasiswas')->where('id', $id)->first();

        if (!$data) {
            abort(404);
        }

        return view('editmahasiswa', compact('data'));
    }

    // Menyimpan perubahan data mahasiswa
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'email' => 'required|email|unique:mahasiswas,email,' . $id,
            'nohp' => 'required',
        ]);

        DB::table('mahasiswas')->where('id', $id)->update([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'email' => $request->email,
            'nohp' => $request->nohp,
        ]);

        return redirect('/datamahasiswa')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // Menghapus data mahasiswa
    public function destroy($id)
    {
        DB::table('mahasiswas')->where('id', $id)->delete();

        return redirect('/datamahasiswa')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
