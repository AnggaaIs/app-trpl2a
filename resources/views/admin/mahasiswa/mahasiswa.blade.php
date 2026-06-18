@extends('layouts.admin')

@section('title', 'Data Mahasiswa')

@section('content')
    <h1 class="h3 mb-4">Daftar Mahasiswa</h1>
    <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-primary mb-4">Tambah Mahasiswa</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NO</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tgl Lahir</th>
                <th>Alamat</th>
                <th>IPK</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswas as $mahasiswa)
                <tr>
                    <td>{{ $loop->iteration + ($mahasiswas->currentPage() - 1) * $mahasiswas->perPage() }}</td>
                    <td>{{ $mahasiswa->nim }}</td>
                    <td>{{ $mahasiswa->nama }}</td>
                    <td>{{ $mahasiswa->tempat_lahir }}</td>
                    <td>{{ $mahasiswa->tanggal_lahir }}</td>
                    <td>{{ $mahasiswa->alamat }}</td>
                    <td>{{ $mahasiswa->ipk }}</td>
                    <td>{{ $mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                    <td>
                        <form action="{{ route('admin.mahasiswa.destroy', $mahasiswa) }}" method="post" class="d-inline">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah anda yakin ingin menghapus?')">Delete</button>
                        </form>
                        <a href="{{ route('admin.mahasiswa.edit', $mahasiswa) }}" class="btn btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $mahasiswas->links() }}
    </div>
@endsection
