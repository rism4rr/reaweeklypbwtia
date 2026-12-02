@extends('layouts.backend')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4">
                        Edit Data Mahasiswa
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

                    <form action="{{ route('mahasiswa.update', $data->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Mahasiswa</label>
                            <input type="text" name="nama"
                                   class="form-control"
                                   value="{{ old('nama', $data->nama) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text" name="nim"
                                   class="form-control"
                                   value="{{ old('nim', $data->nim) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <input type="text" name="prodi"
                                   class="form-control"
                                   value="{{ old('prodi', $data->prodi) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   value="{{ old('email', $data->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="nohp"
                                   class="form-control"
                                   value="{{ old('nohp', $data->nohp) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label><br>

                            @if ($data->foto && file_exists(public_path('foto/' . $data->foto)))
                                <img src="{{ asset('foto/' . $data->foto) }}"
                                     width="100" height="100"
                                     style="object-fit: cover; border-radius: 10px;">
                            @else
                                <p class="text-muted">Belum ada foto</p>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ganti Foto (Opsional)</label>
                            <input type="text" name="foto"
                                   class="form-control"
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                Update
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
