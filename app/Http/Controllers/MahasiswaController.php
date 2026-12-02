<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // Menampilkan data mahasiswa
    public function index()
    {
        $datas = DB::table('mahasiswas')->get();

        return view('mahasiswa', compact('datas'));
    }

    // Halaman tambah mahasiswa
    public function create()
    {
        return view('tambahmahasiswa');
    }

    // Menyimpan data mahasiswa
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim',
            'prodi' => 'required',
            'email' => 'required|email|unique:mahasiswas,email',
            'nohp' => 'required',
            'foto' => 'required|string',
        ]);

        DB::table('mahasiswas')->insert([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'email' => $request->email,
            'nohp' => $request->nohp,
            'foto' => $request->foto,
        ]);

        return redirect()->route('datamhs')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    // Halaman edit mahasiswa
    public function edit($id)
    {
        $data = DB::table('mahasiswas')
            ->where('id', $id)
            ->first();

        if (!$data) {
            abort(404);
        }

        return view('editmahasiswa', compact('data'));
    }

    // Memperbarui data mahasiswa
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim,' . $id,
            'prodi' => 'required',
            'email' => 'required|email|unique:mahasiswas,email,' . $id,
            'nohp' => 'required',
            'foto' => 'required|string',
        ]);

        $data = DB::table('mahasiswas')
            ->where('id', $id)
            ->first();

        if (!$data) {
            abort(404);
        }

        DB::table('mahasiswas')
            ->where('id', $id)
            ->update([
                'nama' => $request->nama,
                'nim' => $request->nim,
                'prodi' => $request->prodi,
                'email' => $request->email,
                'nohp' => $request->nohp,
                'foto' => $request->foto,
            ]);

        return redirect()->route('datamhs')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // Menghapus data mahasiswa
    public function destroy($id)
    {
        $data = DB::table('mahasiswas')
            ->where('id', $id)
            ->first();

        if (!$data) {
            abort(404);
        }

        DB::table('mahasiswas')
            ->where('id', $id)
            ->delete();

        return redirect()->route('datamhs')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
