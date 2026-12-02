@extends('layouts.backend')

@section('content')

<div class="container mt-4">

    <h3 class="mb-3">Data Mahasiswa</h3>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('mahasiswa.create') }}"
       class="btn btn-success mt-3">
        Tambah +
    </a>

    <table class="table table-bordered table-striped mt-3">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($datas as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if ($data->foto)
                            <img src="{{ asset('foto/' . $data->foto) }}"
                                 width="60"
                                 height="60"
                                 style="object-fit: cover; border-radius: 50%;">
                        @else
                            Belum ada foto
                        @endif
                    </td>

                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->nim }}</td>
                    <td>{{ $data->prodi }}</td>
                    <td>{{ $data->email }}</td>
                    <td>{{ $data->nohp }}</td>

                    <td>
                        <a href="{{ route('mahasiswa.edit', $data->id) }}"
                           class="btn btn-primary btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('mahasiswa.destroy', $data->id) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Belum ada data mahasiswa.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>

@endsection
