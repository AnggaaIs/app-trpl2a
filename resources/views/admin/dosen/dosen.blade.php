@extends('layouts.admin')

@section('title', 'Data Dosen')

@section('content')
    <h1 class="h3 mb-4">Daftar Dosen</h1>
    <a href="{{ route('admin.dosen.create') }}" class="btn btn-primary mb-4">Tambah Dosen</a>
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
                    <td>{{ $dosen->prodi->nama_prodi ?? '-' }}</td>
                    <td>{{ $dosen->alamat }}</td>
                    <td>
                        <form action="{{ route('admin.dosen.destroy', $dosen) }}" method="post" class="d-inline">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</button>
                        </form>
                        <a href="{{ route('admin.dosen.edit', $dosen) }}" class="btn btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $dosens->links() }}
    </div>
@endsection
