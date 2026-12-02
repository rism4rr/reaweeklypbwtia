@extends('layouts.backend')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4">
                        Tambah Data Mahasiswa
                    </h3>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('mahasiswa.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Mahasiswa</label>
                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="{{ old('nama') }}"
                                   placeholder="Masukkan nama mahasiswa"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text"
                                   name="nim"
                                   class="form-control"
                                   value="{{ old('nim') }}"
                                   placeholder="Masukkan NIM"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <input type="text"
                                   name="prodi"
                                   class="form-control"
                                   value="{{ old('prodi') }}"
                                   placeholder="Masukkan program studi"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email') }}"
                                   placeholder="Masukkan email"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text"
                                   name="nohp"
                                   class="form-control"
                                   value="{{ old('nohp') }}"
                                   placeholder="Masukkan nomor HP"
                                   required>
                        </div>

                        <div class="mb-3">
    <label class="form-label">Foto Mahasiswa</label>
    <input type="text"
           name="foto"
           class="form-control"
           required>
</div>

                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success">
                                Submit
                            </button>

                            <a href="{{ route('datamhs') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
