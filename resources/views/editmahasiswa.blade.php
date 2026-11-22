@extends('layouts.backend')

@section('content')

<div class="container mt-4">

    <h3>Edit Data Mahasiswa</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Data gagal disimpan!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama" class="form-control"
                value="{{ old('nama', $data->nama) }}" required>
        </div>

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control"
                value="{{ old('nim', $data->nim) }}" required>
        </div>

        <div class="mb-3">
            <label>Program Studi</label>
            <input type="text" name="prodi" class="form-control"
                value="{{ old('prodi', $data->prodi) }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ old('email', $data->email) }}" required>
        </div>

        <div class="mb-3">
            <label>No. HP</label>
            <input type="text" name="nohp" class="form-control"
                value="{{ old('nohp', $data->nohp) }}" required>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan Perubahan
        </button>

        <a href="/datamahasiswa" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
