@extends('layouts.backend')

@section('content')

<div class="container mt-4">

    <h3>Tambah Data Mahasiswa</h3>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Mahasiswa</label>
            <input type="text" name="nama" class="form-control"
                   placeholder="Masukkan nama mahasiswa" required>
        </div>

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control"
                   placeholder="Masukkan NIM" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Program Studi</label>
            <input type="text" name="prodi" class="form-control"
                   placeholder="Masukkan program studi" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   placeholder="Masukkan email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input type="text" name="nohp" class="form-control"
                   placeholder="Masukkan nomor HP" required>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="/datamahasiswa" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
