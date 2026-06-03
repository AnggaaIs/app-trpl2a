@extends('layouts.main')

@section('content')
    <h1 class="display-1">Daftar Dosen Jurusan TI</h1>
    <a href="dosen/create" class="btn btn-primary mb-4">Tambah Dosen</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NO</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No Telp</th>
                <th>Prodi</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dosens as $dosen)
                <tr>
                    <td>{{ $loop->iteration + ($dosens->currentPage() - 1) * $dosens->perPage() }}</td>
                    <td>{{ $dosen->nik }}</td>
                    <td>{{ $dosen->nama }}</td>
                    <td>{{ $dosen->email }}</td>
                    <td>{{ $dosen->no_telp }}</td>
                    <td>{{ $dosen->prodi }}</td>
                    <td>{{ $dosen->alamat }}</td>
                    {{-- delete and edit action --}}
                    <td>
                        <form action="/dosen/{{ $dosen->id }}" method="post" class="d-inline">
                            @csrf
                            @method('delete')

                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</button>

                        </form>
                        <a href="/dosen/{{ $dosen->id }}/edit" class="btn btn-warning">Edit</a>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $dosens->links() }}
    </div>
@endsection
